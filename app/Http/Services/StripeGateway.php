<?php

namespace App\Http\Services;

use App\Contracts\PaymentGatewayInterface;
use App\Helpers\PIIRedaction;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentGatewaySetting;
use Exception;
use Illuminate\Support\Facades\Log;
use Stripe\StripeClient;

class StripeGateway implements PaymentGatewayInterface
{
    /**
     * @var StripeClient
     */
    protected $stripe;

    protected PaymentGatewaySetting $settings;

    public function __construct()
    {
        $this->settings = PaymentGatewaySetting::forGateway('stripe');

        $secret = $this->settings->credential('secret') ?? config('services.stripe.secret');

        if (empty($secret)) {
            throw new Exception('Stripe secret key is not configured');
        }

        $this->stripe = new StripeClient([
            'api_key' => $secret,
            'stripe_version' => '2023-10-16',
        ]);
    }

    public function createOrder(Order $order): array
    {
        try {
            // Create Stripe payment intent
            $paymentIntent = $this->stripe->paymentIntents->create([
                'amount' => (int) ($order->total_amount * 100),
                'currency' => strtolower($order->currency_code),
                'metadata' => [
                    'order_id' => (string) $order->id,
                    'user_id' => (string) $order->user_id,
                    'order_number' => (string) $order->order_number,
                ],
            ]);

            // Create payment record
            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_gateway' => 'stripe',
                'gateway_payment_id' => $paymentIntent->id,
                'amount' => $order->total_amount,
                'currency_code' => $order->currency_code,
                'status' => 'created',
                'response_data' => $this->sanitizePaymentResponse($paymentIntent->toArray()),
            ]);

            return [
                'success' => true,
                'data' => [
                    'clientSecret' => $paymentIntent->client_secret,
                    'paymentIntentId' => $paymentIntent->id,
                    'amount' => (int) ($order->total_amount * 100),
                    'currency' => strtolower($order->currency_code),
                    'name' => config('app.name'),
                    'description' => "Order #{$order->order_number}",
                ],
            ];
        } catch (Exception $e) {
            Log::error('Stripe payment intent creation failed', [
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
            $paymentIntentId = $paymentDetails['payment_intent_id'] ?? null;

            if (! $paymentIntentId) {
                return false;
            }

            $paymentIntent = $this->stripe->paymentIntents->retrieve($paymentIntentId);

            // Verify payment status
            if ($paymentIntent->status !== 'succeeded') {
                return false;
            }

            // Update payment record
            $payment = Payment::where('gateway_payment_id', $paymentIntentId)->first();
            if ($payment) {
                $payment->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                    'response_data' => $this->sanitizePaymentResponse($paymentIntent->toArray()),
                ]);
            }

            return true;
        } catch (Exception $e) {
            Log::error('Stripe payment verification failed', [
                'payment_intent_id' => $paymentIntentId,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public function getPaymentDetails(string $paymentId): ?array
    {
        try {
            $paymentIntent = $this->stripe->paymentIntents->retrieve($paymentId);

            return $paymentIntent->toArray();
        } catch (Exception $e) {
            Log::error('Stripe payment details fetch failed', [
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

            $refundAmount = $amount ? (int) ($amount * 100) : (int) ($payment->amount * 100);

            $refund = $this->stripe->refunds->create([
                'payment_intent' => $payment->gateway_payment_id,
                'amount' => $refundAmount,
            ]);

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
            Log::error('Stripe refund initiation failed', [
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
        return 'stripe';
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
