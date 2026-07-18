<?php

use App\Models\Course;
use App\Models\Domain;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    \Illuminate\Support\Facades\RateLimiter::for('api', function () {
        return \Illuminate\Cache\RateLimiting\Limit::perMinute(60);
    });
});

test('debug domainDetail 500 error', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create(['slug' => 'test-domain']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-domain-detail']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $this->actingAs($user);
    $response = $this->getJson("/api/v1/learn/{$product->slug}/domains/{$domain->slug}");

    expect($response->status())->toBe(200, "Status: {$response->status()}, Body: " . substr($response->getContent(), 0, 500));
});

test('debug objectiveDetail 404 error', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create(['slug' => 'test-domain-obj']);
    $objective = \App\Models\Objective::factory()->for($domain)->create(['slug' => 'test-objective-debug']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-obj-detail']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $this->actingAs($user);
    $response = $this->getJson("/api/v1/learn/{$product->slug}/domains/{$domain->slug}/objectives/{$objective->slug}");

    expect($response->status())->toBe(200, "Status: {$response->status()}, Body: " . substr($response->getContent(), 0, 500));
});
