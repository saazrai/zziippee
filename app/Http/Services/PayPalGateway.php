<?php

namespace App\Http\Services;

use App\Contracts\PaymentGatewayInterface;
use App\Helpers\PIIRedaction;
use App\Models\Order;
use App\Models\Payment;
use Exception;
use Illuminate\Support\Facades\Log;
use PayPal\Api\Amount;
use PayPal\Api\PayerPayment;
use PayPal\Api\Refund;
use PayPal\Rest\ApiClient;

class PayPalGateway implements PaymentGatewayInterface
{
    /** @var ApiClient|mixed */
    protected $client;

    public function __construct()
    {
        $mode = config('services.paypal.mode', 'sandbox');
        /** @phpstan-ignore class.notFound */
        $this->client = new ApiClient([
            'mode' => $mode,
            'client_id' => config('services.paypal.client_id'),
            'client_secret' => config('services.paypal.secret'),
        ]);
    }

    public function createOrder(Order $order): array
    {
        try {
            // Create PayPal order
            $paypalOrder = $this->client->createOrder([
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'amount' => [
                        'currency_code' => strtoupper($order->currency_code),
                        'value' => $order->total_amount,
                    ],
                    'reference_id' => $order->id,
                    'description' => "Order #{$order->order_number}",
                ]],
                'application_context' => [
                    'return_url' => route('paypal.return'),
                    'cancel_url' => route('paypal.cancel'),
                ],
            ]);

            // Create payment record
            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_gateway' => 'paypal',
                'gateway_order_id' => $paypalOrder->id,
                'amount' => $order->total_amount,
                'currency_code' => $order->currency_code,
                'status' => 'created',
                'response_data' => PIIRedaction::redactNestedData($paypalOrder->toArray(), [
                    'email_address', 'given_name', 'surname', 'name',
                    'payer_id', 'address_line_1', 'address_line_2',
                    'admin_area_1', 'admin_area_2', 'postal_code', 'phone',
                ]),
            ]);

            return [
                'success' => true,
                'data' => [
                    'orderId' => $paypalOrder->id,
                    'orderUrl' => $paypalOrder->links[array_search('approve', array_column($paypalOrder->links, 'rel'))]['href'],
                    'name' => config('app.name'),
                    'description' => "Order #{$order->order_number}",
                ],
            ];
        } catch (Exception $e) {
            Log::error('PayPal order creation failed', [
                'order_id' => $order->id ?? null,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Payment initialization failed',
            ];
        }
    }

    public function verifyPayment(array $paymentDetails): bool
    {
        try {
            $orderId = $paymentDetails['order_id'] ?? null;
            $paymentId = $paymentDetails['payment_id'] ?? null;

            if (! $orderId && ! $paymentId) {
                return false;
            }

            // Fetch the order from PayPal
            if ($orderId) {
                $paypalOrder = $this->client->getOrder($orderId);
            } else {
                $paypalOrder = null;
            }

            // Verify payment capture
            if ($paymentId) {
                $captureData = $this->client->execute(
                    /** @phpstan-ignore-next-line class.notFound */
                    new PayerPayment([
                        'payer_id' => $paymentDetails['payer_id'] ?? '',
                    ]),
                    /** @phpstan-ignore-next-line class.notFound */
                    new \PayPal\Api\Order($orderId),
                    ['PATCH' => [[
                        'op' => 'replace',
                        'path' => '/transactions/0/amount',
                        'value' => ['currency' => 'USD', 'value' => '100.00'],
                    ]]]
                );
            }

            // Update payment record
            $payment = Payment::where('gateway_order_id', $orderId)->first();
            if ($payment) {
                $payment->update([
                    'gateway_payment_id' => $paymentId ?? $paymentId,
                    'status' => 'captured',
                    'paid_at' => now(),
                    'response_data' => PIIRedaction::redactNestedData($paypalOrder ? $paypalOrder->toArray() : [], [
                        'email_address', 'given_name', 'surname', 'name',
                        'payer_id', 'address_line_1', 'address_line_2',
                        'admin_area_1', 'admin_area_2', 'postal_code', 'phone',
                    ]),
                ]);

                // Mark order as completed
                $order = $payment->order;
                if ($order) {
                    $order->update(['status' => 'completed']);
                }
            }

            return true;
        } catch (Exception $e) {
            Log::error('PayPal payment verification failed', [
                'gateway_order_id' => $paymentDetails['order_id'] ?? null,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public function getPaymentDetails(string $paymentId): ?array
    {
        try {
            $payment = $this->client->getOrder($paymentId);

            return $payment->toArray();
        } catch (Exception $e) {
            Log::error('PayPal payment details fetch failed', [
                'payment_id' => $paymentId,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function refund(Order $order, ?float $amount = null): array
    {
        try {
            $payment = $order->payment;
            if (! $payment) {
                return [
                    'success' => false,
                    'message' => 'Payment not found',
                ];
            }

            $refundAmount = $amount ?? $payment->amount;

            // Create refund
            /** @phpstan-ignore class.notFound */
            $refund = new Refund([
                'amount' => /** @phpstan-ignore class.notFound */ new Amount([
                    'currency' => $payment->currency_code,
                    'total' => $refundAmount,
                ]),
                'description' => "Refund for Order #{$order->order_number}",
            ]);

            $capturedPayment = $this->client->execute(
                /** @phpstan-ignore-next-line class.notFound */
                new PayerPayment([
                    'payer_id' => $payment->response_data['payer']['payer_id'] ?? '',
                ]),
                /** @phpstan-ignore-next-line class.notFound */
                new \PayPal\Api\Order($payment->gateway_order_id),
                ['PATCH' => [[
                    'op' => 'replace',
                    'path' => '/transactions/0/refund',
                    /** @phpstan-ignore-next-line class.notFound */
                    'value' => $refund->toArray(),
                ]]]
            );

            $payment->update([
                'status' => 'refunded',
                'response_data' => array_merge(
                    PIIRedaction::redactNestedData($payment->response_data ?? [], [
                        'email_address', 'phone', 'address', 'name', 'payer',
                    ]),
                    [
                        'refund' => PIIRedaction::redactNestedData($capturedPayment->toArray(), [
                            'email_address', 'phone', 'address', 'name', 'payer',
                        ]),
                    ]),
            ]);

            return [
                'success' => true,
                'refund' => $capturedPayment,
            ];
        } catch (Exception $e) {
            Log::error('PayPal refund initiation failed', [
                'order_id' => $order->id,
                'amount' => $amount,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Refund initiation failed',
            ];
        }
    }

    public function getGatewayName(): string
    {
        return 'paypal';
    }
}
