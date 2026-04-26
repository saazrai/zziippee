<?php

namespace Tests\Feature\Api;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Http\Services\PaymentGatewayManager;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
});

test('guest cannot call payment verify endpoint', function () {
    $response = $this->postJson('/api/payments/verify', [
        'gateway' => 'stripe',
        'gateway_payment_id' => 'pi_test123',
    ]);

    $response->assertUnauthorized();
});

test('payment verify requires gateway field', function () {
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    $response = $this->actingAs($user)->postJson('/api/payments/verify', [
        'gateway_payment_id' => 'pi_test123',
    ]);

    $response->assertUnprocessable();
    $response->assertJsonValidationErrors(['gateway']);
});

test('payment verify requires gateway_payment_id', function () {
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    $response = $this->actingAs($user)->postJson('/api/payments/verify', [
        'gateway' => 'stripe',
    ]);

    $response->assertUnprocessable();
    $response->assertJsonValidationErrors(['gateway_payment_id']);
});

test('razorpay verify requires gateway_order_id and gateway_signature', function () {
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    $response = $this->actingAs($user)->postJson('/api/payments/verify', [
        'gateway' => 'razorpay',
        'gateway_payment_id' => 'pay_test123',
    ]);

    $response->assertUnprocessable();
    $response->assertJsonValidationErrors(['gateway_order_id', 'gateway_signature']);
});

test('returns 404 when payment record does not exist', function () {
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    $this->mock(PaymentGatewayManager::class);

    $response = $this->actingAs($user)->postJson('/api/payments/verify', [
        'gateway' => 'stripe',
        'gateway_payment_id' => 'pi_nonexistent',
    ]);

    $response->assertNotFound();
    $response->assertJson(['success' => false]);
});

test('returns 403 when payment belongs to a different user', function () {
    $owner = User::factory()->create(['is_active' => true]);
    $attacker = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    $order = Order::factory()->for($owner)->create(['status' => 'pending']);
    $payment = Payment::factory()->create([
        'order_id' => $order->id,
        'payment_gateway' => 'stripe',
        'gateway_payment_id' => 'pi_test123',
    ]);

    $response = $this->actingAs($attacker)->postJson('/api/payments/verify', [
        'gateway' => 'stripe',
        'gateway_payment_id' => $payment->gateway_payment_id,
    ]);

    $response->assertForbidden();
    $response->assertJson(['success' => false]);
});

test('returns 422 when gateway verification fails', function () {
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    $order = Order::factory()->for($user)->create(['status' => 'pending']);
    $payment = Payment::factory()->create([
        'order_id' => $order->id,
        'payment_gateway' => 'stripe',
        'gateway_payment_id' => 'pi_invalid',
    ]);

    $this->mock(PaymentGatewayManager::class, function ($mock) {
        $mock->shouldReceive('verifyPayment')->andReturn(false);
    });

    $response = $this->actingAs($user)->postJson('/api/payments/verify', [
        'gateway' => 'stripe',
        'gateway_payment_id' => $payment->gateway_payment_id,
    ]);

    $response->assertUnprocessable();
    $response->assertJson(['success' => false]);
});

test('returns 200 and order on successful stripe payment verification', function () {
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    $order = Order::factory()->for($user)->create(['status' => 'pending']);
    $payment = Payment::factory()->create([
        'order_id' => $order->id,
        'payment_gateway' => 'stripe',
        'gateway_payment_id' => 'pi_success123',
    ]);

    $this->mock(PaymentGatewayManager::class, function ($mock) {
        $mock->shouldReceive('verifyPayment')->once()->andReturn(true);
    });

    $this->mock(OrderService::class, function ($mock) {
        $mock->shouldReceive('handlePaymentConfirmed')->once();
    });

    $response = $this->actingAs($user)->postJson('/api/payments/verify', [
        'gateway' => 'stripe',
        'gateway_payment_id' => $payment->gateway_payment_id,
    ]);

    $response->assertOk();
    $response->assertJson(['success' => true]);
    $response->assertJsonStructure(['success', 'order']);
});

test('returns 200 on successful razorpay payment verification', function () {
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    $order = Order::factory()->for($user)->create(['status' => 'pending']);
    $payment = Payment::factory()->create([
        'order_id' => $order->id,
        'payment_gateway' => 'razorpay',
        'gateway_order_id' => 'order_razor123',
        'gateway_payment_id' => 'pay_razor456',
    ]);

    $this->mock(PaymentGatewayManager::class, function ($mock) {
        $mock->shouldReceive('verifyPayment')->once()->andReturn(true);
    });

    $this->mock(OrderService::class, function ($mock) {
        $mock->shouldReceive('handlePaymentConfirmed')->once();
    });

    $response = $this->actingAs($user)->postJson('/api/payments/verify', [
        'gateway' => 'razorpay',
        'gateway_order_id' => $payment->gateway_order_id,
        'gateway_payment_id' => $payment->gateway_payment_id,
        'gateway_signature' => 'valid_signature',
    ]);

    $response->assertOk();
    $response->assertJson(['success' => true]);
});
