<?php

use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Register throttle:api rate limiter for tests (Laravel default 60/min)
    RateLimiter::for('api', function () {
        return Limit::perMinute(60);
    });
});

test('debug courseHome access', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-debug']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    $item = OrderItem::factory()->for($product)->for($order)->create();

    // Check if hasAccessToProduct works
    expect($user->hasAccessToProduct($product))->toBeTrue('User should have access to product');

    $this->actingAs($user);
    $response = $this->getJson("/api/v1/learn/{$product->slug}");

    // Assert 200 status - this will fail with clear message if not 200
    $response->assertStatus(200);
});
