<?php

namespace Tests\Feature\Api;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PaymentGatewaySetting;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);

    // Register throttle:api rate limiter for tests (Laravel default 60/min)
    RateLimiter::for('api', function () {
        return Limit::perMinute(60);
    });
});

// ── Unauthenticated access ────────────────────────────────────────────────

test('orders index requires authentication', function () {
    $response = $this->getJson('/api/v1/orders');

    $response->assertStatus(401);
});

// ── List Orders ───────────────────────────────────────────────────────────

test('index returns paginated orders for authenticated user', function () {
    $user = User::factory()->create();
    Order::factory()->for($user)->count(3)->create();

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/orders');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'orders',
                'pagination' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ],
            ],
        ]);

    expect($response->json('data.orders'))->toHaveCount(3);
    expect($response->json('data.pagination.total'))->toBe(3);
});

// ── Create Order (free checkout) ──────────────────────────────────────────

test('store creates order with free gateway when total is zero', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $product = Product::factory()->for($course)->create(['slug' => 'free-product']);

    $price = ProductPrice::create([
        'product_id' => $product->id,
        'price' => 0,
        'currency_code' => 'USD',
        'is_active' => true,
    ]);

    $this->actingAs($user);

    $response = $this->postJson('/api/v1/orders', [
        'product_ids' => [$product->id],
        'product_price_ids' => [$price->id],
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
    $product = Product::factory()->create(['slug' => 'test-product-order-show']);
    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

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
    $product = Product::factory()->create(['slug' => 'test-product-order-idor']);
    $order = Order::factory()->paid()->create(['user_id' => $otherUser->id]);
    OrderItem::factory()->for($product)->for($order)->create();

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

    // Create some gateway settings with proper field names
    PaymentGatewaySetting::create(['gateway' => 'razorpay', 'is_enabled' => true]);
    PaymentGatewaySetting::create(['gateway' => 'stripe', 'is_enabled' => true]);
    PaymentGatewaySetting::create(['gateway' => 'paypal', 'is_enabled' => false]);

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

    // Create a product and order for other user
    $product = Product::factory()->create(['slug' => 'test-product-payment']);
    $order = Order::factory()->paid()->create(['user_id' => $otherUser->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    // Create a payment for other user (simulating Razorpay) - use gateway_order_id for lookup
    Payment::factory()
        ->for($order)
        ->create([
            'payment_gateway' => 'razorpay',
            'gateway_payment_id' => 'some_payment_id',
            'gateway_order_id' => 'some_order_id', // This is what the controller looks up for Razorpay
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
