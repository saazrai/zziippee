<?php

namespace Tests\Feature\Api;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Order;
use App\Models\PaymentGatewaySetting;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
});

// ── Unauthenticated access ────────────────────────────────────────────────

test('orders index requires authentication', function () {
    $response = $this->getJson('/api/v1/orders');

    $response->assertStatus(401);
});

// ── List Orders ───────────────────────────────────────────────────────────

test('index returns paginated orders for authenticated user', function () {
    $user = User::factory()->create();

    // Create some orders for this user
    Order::factory()->count(3)->for(Product::factory())->create(['user_id' => $user->id]);

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/orders');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);

    expect($response->json('data.orders'))->toHaveCount(3);
});

// ── Create Order (free checkout) ──────────────────────────────────────────

test('store creates order with free gateway when total is zero', function () {
    $user = User::factory()->create();
    $product = Product::factory()->for(\App\Models\Course::factory())->create(['slug' => 'free-product']);

    // Create a price plan for the product (id=1 assumed)
    \App\Models\ProductPrice::factory()
        ->for($product)
        ->active()
        ->create(['id' => 1]);

    $this->actingAs($user);

    $response = $this->postJson('/api/v1/orders', [
        'product_ids' => [$product->id],
        'product_price_ids' => [1],
        'gateway' => 'free',
        'billing_details' => [
            'name' => $user->name,
            'email' => $user->email,
        ],
    ]);

    // Free checkout should succeed (order status becomes paid)
    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);
});

test('store returns 422 for missing product_ids', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = $this->postJson('/api/v1/orders', [
        'product_price_ids' => [1],
        'gateway' => 'free',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors('product_ids');
});

// ── Show Order (IDOR protection) ──────────────────────────────────────────

test('show returns order details for owner', function () {
    $user = User::factory()->create();
    $order = Order::factory()->for(Product::factory())->create(['user_id' => $user->id]);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/orders/{$order->id}");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);

    expect($response->json('data.id'))->toBe($order->id);
});

test('show returns 403 for another user order (IDOR protection)', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $order = Order::factory()->for(Product::factory())->create(['user_id' => $otherUser->id]);

    $this->actingAs($user); // Act as different user

    $response = $this->getJson("/api/v1/orders/{$order->id}");

    $response->assertStatus(403)
        ->assertJsonStructure([
            'error',
        ]);
});

// ── Payment Gateways ──────────────────────────────────────────────────────

test('gateways returns enabled payment gateways', function () {
    $user = User::factory()->create();

    // Create some enabled gateway settings
    PaymentGatewaySetting::factory()->enabled()->create(['gateway' => 'razorpay']);
    PaymentGatewaySetting::factory()->enabled()->create(['gateway' => 'stripe']);
    PaymentGatewaySetting::factory()->disabled()->create(['gateway' => 'paypal']);

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/payments/gateways');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);

    expect($response->json('data.enabled'))->toContain('razorpay');
    expect($response->json('data.enabled'))->toContain('stripe');
    expect($response->json('data.enabled'))->not->toContain('paypal');
});

// ── Verify Payment ────────────────────────────────────────────────────────

test('verify returns 401 when not authenticated', function () {
    $response = $this->postJson('/api/v1/payments/verify', [
        'gateway' => 'razorpay',
        'gateway_payment_id' => 'some_payment_id',
        'gateway_order_id' => 'some_order_id',
        'gateway_signature' => 'some_signature',
    ]);

    $response->assertStatus(401);
});

test('verify returns 404 when payment not found for gateway', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = $this->postJson('/api/v1/payments/verify', [
        'gateway' => 'razorpay',
        'gateway_payment_id' => 'nonexistent_payment',
        'gateway_order_id' => 'nonexistent_order',
        'gateway_signature' => 'invalid_signature',
    ]);

    $response->assertStatus(404)
        ->assertJsonStructure([
            'error',
        ]);
});

test('verify returns 403 for another user payment verification', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    // Create a payment for other user (simulating Razorpay)
    $payment = \App\Models\Payment::factory()
        ->for(Order::factory()->for(Product::factory())->create(['user_id' => $otherUser->id]))
        ->create([
            'payment_gateway' => 'razorpay',
            'gateway_payment_id' => 'some_payment_id',
            'status' => 'pending',
        ]);

    $this->actingAs($user); // Act as different user

    $response = $this->postJson('/api/v1/payments/verify', [
        'gateway' => 'razorpay',
        'gateway_payment_id' => 'some_payment_id',
        'gateway_order_id' => 'some_order_id',
        'gateway_signature' => 'some_signature',
    ]);

    $response->assertStatus(403);
});
