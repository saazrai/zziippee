<?php

use App\Jobs\ProcessPaymentWebhookJob;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// ASVS V14.2.4 regression guard: raw Razorpay webhook payloads carry card
// fingerprints, email, and phone under payload.payment.entity.* — these must
// not land unredacted in Payment::response_data.

test('razorpay payment.captured webhook redacts PII nested inside the payload before storing response_data', function () {
    $order = Order::factory()->create(['total_amount' => 100.00, 'currency_code' => 'USD']);
    $payment = Payment::factory()->create([
        'order_id' => $order->id,
        'gateway_order_id' => 'order_rzp_test123',
        'payment_gateway' => 'razorpay',
        'response_data' => [],
    ]);

    $payload = [
        'event' => 'payment.captured',
        'payload' => [
            'payment' => [
                'entity' => [
                    'id' => 'pay_rzp_test123',
                    'order_id' => 'order_rzp_test123',
                    'amount' => 10000, // paise
                    'currency' => 'USD',
                    'email' => 'customer@example.com',
                    'contact' => '+919999999999',
                    'card' => [
                        'last4' => '1111',
                        'network' => 'Visa',
                    ],
                ],
            ],
        ],
    ];

    (new ProcessPaymentWebhookJob('razorpay', $payload, 'evt_test123'))
        ->handle(app(OrderService::class));

    $responseData = $payment->fresh()->response_data;

    expect($responseData['payload']['payment']['entity']['email'])->toBe('[REDACTED]')
        ->and($responseData['payload']['payment']['entity']['contact'])->toBe('[REDACTED]')
        ->and($responseData['payload']['payment']['entity']['card'])->toBe('[REDACTED]')
        // Non-sensitive fields survive untouched.
        ->and($responseData['payload']['payment']['entity']['id'])->toBe('pay_rzp_test123')
        ->and($responseData['event'])->toBe('payment.captured');
});
