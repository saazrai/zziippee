<?php

namespace Tests\Feature\Api;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentGatewaySetting;
use App\Models\Product;
use App\Models\ProductPrice;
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

test('api orders index returns paginated orders for authenticated user', function () {
    $user = User::factory()->create();
    Order::factory()->for($user)->count(2)->create();

    $response = $this->actingAs($user)->getJson('/api/orders');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'orders' => [
                'data',
                'current_page',
                'total',
            ],
        ]);

    expect($response->json('orders.total'))->toBe(2);
});

test('api orders store creates order with free gateway when total is zero', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $product = Product::factory()->for($course)->create(['slug' => 'api-free-product']);

    $price = ProductPrice::create([
        'product_id' => $product->id,
        'price' => 0,
        'currency_code' => 'USD',
        'is_active' => true,
    ]);

    $response = $this->actingAs($user)->postJson('/api/orders', [
        'product_ids' => [$product->id],
        'product_price_ids' => [$price->id],
        'gateway' => 'free',
        'billing_details' => [
            'name' => $user->name,
            'email' => $user->email,
        ],
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'free',
            'order',
        ]);

    expect($response->json('success'))->toBeTrue();
});

test('api orders show returns order for owner and blocks IDOR', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $product = Product::factory()->create(['slug' => 'test-product-api-show']);
    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $response = $this->actingAs($user)->getJson("/api/orders/{$order->id}");
    $response->assertStatus(200)
        ->assertJsonStructure(['order']);

    $responseIdor = $this->actingAs($otherUser)->getJson("/api/orders/{$order->id}");
    $responseIdor->assertStatus(403);
});

test('api payments gateways returns enabled gateways', function () {
    $user = User::factory()->create();

    PaymentGatewaySetting::create(['gateway' => 'razorpay', 'is_enabled' => true]);
    PaymentGatewaySetting::create(['gateway' => 'stripe', 'is_enabled' => true]);

    $response = $this->actingAs($user)->getJson('/api/payments/gateways');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'enabled',
            'default',
        ]);

    expect($response->json('enabled'))->toContain('razorpay', 'stripe');
});
