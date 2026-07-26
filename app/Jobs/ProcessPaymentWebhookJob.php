<?php

namespace App\Jobs;

use App\Enums\PaymentStatus;
use App\Helpers\PIIRedaction;
use App\Models\Payment;
use App\Services\OrderService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessPaymentWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 10;

    /** @param  array<string, mixed>  $payload */
    public function __construct(
        private readonly string $gateway,
        private readonly array $payload,
        private readonly ?string $eventId,
    ) {}

    public function handle(OrderService $orderService): void
    {
        Log::channel('payments')->info('Webhook job processing', [
            'gateway' => $this->gateway,
            'event_id' => $this->eventId,
            'event' => $this->payload['event'] ?? $this->payload['type'] ?? 'unknown',
        ]);

        match ($this->gateway) {
            'razorpay' => $this->handleRazorpay($orderService),
            'stripe' => $this->handleStripe($orderService),
            default => Log::warning('Unknown gateway in webhook job', ['gateway' => $this->gateway]),
        };
    }

    private function handleRazorpay(OrderService $orderService): void
    {
        $event = $this->payload['event'] ?? null;

        if ($event === 'payment.captured') {
            $entity = $this->payload['payload']['payment']['entity'] ?? [];
            $rzpPaymentId = $entity['id'] ?? null;
            $rzpOrderId = $entity['order_id'] ?? null;

            if (! $rzpPaymentId || ! $rzpOrderId) {
                Log::error('Razorpay webhook: missing payment/order ID in payload.');

                return;
            }

            $payment = Payment::where('gateway_order_id', $rzpOrderId)->with('order')->first();
            if (! $payment || ! $payment->order) {
                Log::error('Razorpay webhook: no payment record found', ['gateway_order_id' => $rzpOrderId]);

                return;
            }

            $gatewayAmount = ((int) ($entity['amount'] ?? 0)) / 100;
            $gatewayCurrency = strtoupper((string) ($entity['currency'] ?? ''));
            $expectedAmount = (float) $payment->order->total_amount;
            $expectedCurrency = strtoupper((string) $payment->order->currency_code);

            if (abs($gatewayAmount - $expectedAmount) > 0.01 || $gatewayCurrency !== $expectedCurrency) {
                Log::error('Razorpay amount/currency mismatch', [
                    'order_id' => $payment->order_id,
                    'gateway_amount' => $gatewayAmount,
                    'expected_amount' => $expectedAmount,
                    'gateway_currency' => $gatewayCurrency,
                    'expected_currency' => $expectedCurrency,
                ]);

                return;
            }

            $payment->update([
                'gateway_payment_id' => $rzpPaymentId,
                'status' => PaymentStatus::Captured,
                'paid_at' => now(),
                'webhook_event_id' => $this->eventId,
                'webhook_processed_at' => now(),
                // ASVS V14.2.4: raw gateway webhook payloads carry card/billing PII
                // nested under payload.payment.entity.* — redactPaymentData() only
                // checks top-level keys, so this needs the recursive variant.
                'response_data' => array_merge(
                    $payment->response_data ?? [],
                    PIIRedaction::redactNestedData($this->payload, ['card', 'cvc', 'email', 'contact', 'vpa', 'bank', 'wallet', 'name', 'address'])
                ),
            ]);

            $orderService->handlePaymentConfirmed($payment->order);
        }

        if ($event === 'refund.created') {
            $rzpPaymentId = $this->payload['payload']['refund']['entity']['payment_id'] ?? null;
            $refundAmount = ((int) ($this->payload['payload']['refund']['entity']['amount'] ?? 0)) / 100;

            $payment = Payment::where('gateway_payment_id', $rzpPaymentId)->with('order')->first();
            if (! $payment || ! $payment->order) {
                return;
            }

            $payment->update([
                'webhook_event_id' => $this->eventId,
                'webhook_processed_at' => now(),
            ]);

            $orderService->processRefund($payment->order, $refundAmount > 0 ? $refundAmount : null);
        }
    }

    private function handleStripe(OrderService $orderService): void
    {
        $type = $this->payload['type'] ?? null;

        if ($type === 'payment_intent.succeeded') {
            $intent = $this->payload['data']['object'] ?? [];
            $payment = Payment::where('gateway_payment_id', $intent['id'] ?? null)->with('order')->first();
            if (! $payment || ! $payment->order) {
                return;
            }

            $gatewayAmount = ((int) ($intent['amount_received'] ?? 0)) / 100;
            $gatewayCurrency = strtoupper((string) ($intent['currency'] ?? ''));
            $expectedAmount = (float) $payment->order->total_amount;
            $expectedCurrency = strtoupper((string) $payment->order->currency_code);

            if (abs($gatewayAmount - $expectedAmount) > 0.01 || $gatewayCurrency !== $expectedCurrency) {
                Log::error('Stripe amount/currency mismatch', [
                    'order_id' => $payment->order_id,
                    'gateway_amount' => $gatewayAmount,
                    'expected_amount' => $expectedAmount,
                    'gateway_currency' => $gatewayCurrency,
                    'expected_currency' => $expectedCurrency,
                ]);

                return;
            }

            $payment->update([
                'status' => PaymentStatus::Captured,
                'paid_at' => now(),
                'webhook_event_id' => $this->eventId,
                'webhook_processed_at' => now(),
            ]);

            $orderService->handlePaymentConfirmed($payment->order);
        }

        if ($type === 'charge.refunded') {
            $charge = $this->payload['data']['object'] ?? [];
            $paymentIntent = $charge['payment_intent'] ?? null;

            $payment = Payment::where('gateway_payment_id', $paymentIntent)->with('order')->first();
            if (! $payment || ! $payment->order) {
                return;
            }

            $refundAmount = ((int) ($charge['amount_refunded'] ?? 0)) / 100;
            $payment->update([
                'webhook_event_id' => $this->eventId,
                'webhook_processed_at' => now(),
            ]);

            $orderService->processRefund($payment->order, $refundAmount > 0 ? $refundAmount : null);
        }
    }
}
