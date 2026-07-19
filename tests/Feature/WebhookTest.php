<?php

namespace Tests\Feature;

use App\Jobs\ProcessPaymentWebhookJob;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['services.razorpay.webhook_secret' => 'whsec_test_123456']);
    config(['services.stripe.webhook_secret' => 'whsec_stripe_test_123456']);
});

test('razorpay webhook verifies signature and processes job', function () {
    $body = json_encode(['id' => 'order_123', 'entity' => 'order']);
    $signature = hash_hmac('sha256', $body, 'whsec_test_123456');

    Payment::create([
        'webhook_event_id' => 'order_123',
        'amount' => 1000,
        'currency' => 'USD',
        'status' => 'pending',
    ]);

    Bus::fake(ProcessPaymentWebhookJob::class);

    $response = $this->postJson(route('webhooks.razorpay'), [
        'id' => 'order_123',
    ], [
        'X-Razorpay-Signature' => $signature,
    ]);

    $response->assertStatus(200);
    $response->assertJson(['message' => 'OK']);

    Bus::assertDispatched(ProcessPaymentWebhookJob::class, function ($job) {
        return $job->gateway === 'razorpay' && $job->eventId === 'order_123';
    });
});

test('razorpay webhook rejects invalid signature', function () {
    $body = json_encode(['id' => 'order_123']);
    $invalidSignature = 'whsec_invalid_signature';

    $response = $this->postJson(route('webhooks.razorpay'), [
        'id' => 'order_123',
    ], [
        'X-Razorpay-Signature' => $invalidSignature,
    ]);

    $response->assertStatus(401);
    $response->assertSee('Unauthorized');

    Log::assertLogged(function ($log) {
        return $log->message === 'Razorpay webhook: signature mismatch.';
    });
});

test('razorpay webhook rejects already processed events', function () {
    $body = json_encode(['id' => 'order_456']);
    $signature = hash_hmac('sha256', $body, 'whsec_test_123456');

    Payment::create([
        'webhook_event_id' => 'order_456',
        'amount' => 2000,
        'currency' => 'USD',
        'status' => 'pending',
    ]);

    $response = $this->postJson(route('webhooks.razorpay'), [
        'id' => 'order_456',
    ], [
        'X-Razorpay-Signature' => $signature,
    ]);

    $response->assertStatus(200);
    $response->assertJson(['message' => 'Already processed']);

    Bus::assertNotDispatched(ProcessPaymentWebhookJob::class);
});

test('razorpay webhook without signature returns unauthorized', function () {
    $response = $this->postJson(route('webhooks.razorpay'), [
        'id' => 'order_789',
    ]);

    $response->assertStatus(401);
});

test('stripe webhook verifies signature and processes job', function () {
    $body = json_encode(['id' => 'evt_stripe_123', 'type' => 'payment_intent.succeeded']);
    $sigHeader = 'stripe_sig_test_123';

    Payment::create([
        'webhook_event_id' => 'evt_stripe_123',
        'amount' => 1000,
        'currency' => 'USD',
        'status' => 'pending',
    ]);

    Bus::fake(ProcessPaymentWebhookJob::class);

    $response = $this->postJson(route('webhooks.stripe'), $body, [
        'Stripe-Signature' => $sigHeader,
    ]);

    $response->assertStatus(200);
    $response->assertJson(['message' => 'OK']);

    Bus::assertDispatched(ProcessPaymentWebhookJob::class, function ($job) {
        return $job->gateway === 'stripe' && $job->eventId === 'evt_stripe_123';
    });
});

test('stripe webhook rejects invalid signature', function () {
    $body = json_encode(['id' => 'evt_stripe_456']);
    $invalidSigHeader = 'stripe_sig_invalid';

    Log::fake();

    $response = $this->postJson(route('webhooks.stripe'), $body, [
        'Stripe-Signature' => $invalidSigHeader,
    ]);

    $response->assertStatus(401);
    $response->assertSee('Unauthorized');

    Log::assertLogged(function ($log) {
        return str_contains($log->message, 'Stripe webhook: signature mismatch');
    });
});

test('stripe webhook rejects already processed events', function () {
    $body = json_encode(['id' => 'evt_stripe_789', 'type' => 'payment_intent.succeeded']);

    Payment::create([
        'webhook_event_id' => 'evt_stripe_789',
        'amount' => 2000,
        'currency' => 'USD',
        'status' => 'pending',
    ]);

    Bus::fake();

    $response = $this->postJson(route('webhooks.stripe'), $body, [
        'Stripe-Signature' => 'stripe_sig_valid',
    ]);

    $response->assertStatus(200);
    $response->assertJson(['message' => 'Already processed']);

    Bus::assertNotDispatched(ProcessPaymentWebhookJob::class);
});

test('stripe webhook without signature header returns unauthorized', function () {
    $response = $this->postJson(route('webhooks.stripe'), [
        'id' => 'evt_stripe_no_sig',
    ]);

    $response->assertStatus(401);
});

test('stripe webhook handles empty body', function () {
    $response = $this->postJson(route('webhooks.stripe'), '');

    $response->assertStatus(401);
});
