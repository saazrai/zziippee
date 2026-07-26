<?php

namespace App\Http\Services;

use App\Contracts\PaymentGatewayInterface;
use App\Helpers\PIIRedaction;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentGatewaySetting;
use Exception;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;

class RazorpayGateway implements PaymentGatewayInterface
{
    /**
     * @var Api
     */
    protected $api;

    protected PaymentGatewaySetting $settings;

    public function __construct()
    {
        $this->settings = PaymentGatewaySetting::forGateway('razorpay');

        $keyId = $this->settings->credential('key_id') ?? config('services.razorpay.key_id');
        $keySecret = $this->settings->credential('key_secret') ?? config('services.razorpay.key_secret');

        $this->api = new Api($keyId, $keySecret);
    }

    public function createOrder(Order $order): array
    {
        try {
            $orderData = [
                'receipt' => $order->order_number,
                'amount' => $order->total_amount * 100,
                'currency' => strtoupper($order->currency_code),
                'notes' => [
                    'order_id' => $order->id,
                    'user_id' => $order->user_id,
                ],
            ];

            $razorpayOrder = $this->api->order->create($orderData);

            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_gateway' => 'razorpay',
                'gateway_order_id' => $razorpayOrder->id,
                'amount' => $order->total_amount,
                'currency_code' => $order->currency_code,
                'status' => 'pending',
            ]);

            return [
                'success' => true,
                'data' => [
                    'key' => $this->settings->credential('key_id') ?? config('services.razorpay.key_id'),
                    'amount' => $order->total_amount * 100,
                    'currency' => $order->currency_code,
                    'name' => config('app.name'),
                    'description' => "Order #{$order->order_number}",
                    'order_id' => $razorpayOrder->id,
                    'prefill' => [
                        'name' => data_get($order->billing_details, 'name', ''),
                        'email' => data_get($order->billing_details, 'email', ''),
                        'contact' => data_get($order->billing_details, 'phone', ''),
                    ],
                ],
            ];
        } catch (Exception $e) {
            Log::error('Razorpay order creation failed', [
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
            $attributes = [
                'razorpay_order_id' => $paymentDetails['razorpay_order_id'],
                'razorpay_payment_id' => $paymentDetails['razorpay_payment_id'],
                'razorpay_signature' => $paymentDetails['razorpay_signature'],
            ];

            $this->api->utility->verifyPaymentSignature($attributes);

            $razorpayPayment = $this->api->payment->fetch($paymentDetails['razorpay_payment_id']);

            $payment = Payment::where('gateway_order_id', $paymentDetails['razorpay_order_id'])->first();
            if ($payment) {
                $payment->update([
                    'gateway_payment_id' => $paymentDetails['razorpay_payment_id'],
                    'gateway_signature' => $paymentDetails['razorpay_signature'],
                    'status' => 'paid',
                    'paid_at' => now(),
                    'response_data' => $this->sanitizePaymentResponse($razorpayPayment->toArray()),
                ]);
            }

            return true;
        } catch (Exception $e) {
            Log::error('Razorpay payment verification failed', [
                'gateway_order_id' => $paymentDetails['razorpay_order_id'] ?? null,
                'gateway_payment_id' => $paymentDetails['razorpay_payment_id'] ?? null,
                'error' => $e->getMessage(),
            ]);

            if (isset($payment)) {
                $payment->update([
                    'status' => 'failed',
                    'response_data' => [
                        'error' => $e->getMessage(),
                    ],
                ]);
            }

            return false;
        }
    }

    public function getPaymentDetails(string $paymentId): ?array
    {
        try {
            $payment = $this->api->payment->fetch($paymentId);

            return $payment->toArray();
        } catch (Exception $e) {
            Log::error('Razorpay payment details fetch failed', [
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

            $refundData = [
                'payment_id' => $payment->gateway_payment_id,
                'amount' => $amount ? $amount * 100 : $payment->amount * 100,
                'speed' => 'normal',
            ];

            $refund = $this->api->refund->create($refundData);

            $payment->update([
                'status' => 'refunded',
                'response_data' => array_merge(
                    $this->sanitizePaymentResponse($payment->response_data ?? []),
                    [
                        'refund' => $this->sanitizePaymentResponse($refund->toArray()),
                    ]),
            ]);

            return [
                'success' => true,
                'refund' => $refund,
            ];
        } catch (Exception $e) {
            Log::error('Razorpay refund initiation failed', [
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
        return 'razorpay';
    }

    /**
     * Sanitize payment response data to remove sensitive PII before logging/storage.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function sanitizePaymentResponse(array $data): array
    {
        return PIIRedaction::redactPaymentData($data);
    }
}
