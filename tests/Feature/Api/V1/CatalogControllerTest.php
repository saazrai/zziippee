<?php

namespace Tests\Feature\Api\V1;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductType;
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

    RateLimiter::for('api', function () {
        return Limit::perMinute(60);
    });
});

// ── Unauthenticated access ────────────────────────────────────────────────

test('catalog index requires authentication', function () {
    $response = $this->getJson('/api/v1/products');

    $response->assertStatus(401);
});

test('catalog show requires authentication', function () {
    $product = Product::factory()->create(['slug' => 'unauth-product']);

    $response = $this->getJson("/api/v1/products/{$product->slug}");

    $response->assertStatus(401);
});

// ── List ───────────────────────────────────────────────────────────────────

test('index lists active products with vendor and prices', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $product = Product::factory()->for($course)->create(['slug' => 'catalog-list-product']);
    ProductPrice::create([
        'product_id' => $product->id,
        'price' => 149,
        'currency_code' => 'USD',
        'is_active' => true,
    ]);

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/products');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                ['id', 'name', 'slug', 'status', 'vendor' => ['name', 'code'], 'prices', 'is_free', 'has_access'],
            ],
            'pagination' => ['total', 'count', 'per_page', 'current_page'],
        ]);

    $product = collect((array) $response->json('data'))->firstWhere('slug', 'catalog-list-product');
    expect($product['is_free'])->toBeFalse();
    expect($product['has_access'])->toBeFalse();
    expect($product['vendor']['name'])->toBe($course->vendor->name);
});

test('index excludes inactive products', function () {
    $user = User::factory()->create();
    Product::factory()->create(['slug' => 'inactive-catalog-product', 'is_active' => false]);

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/products');

    $slugs = collect((array) $response->json('data'))->pluck('slug');
    expect($slugs)->not->toContain('inactive-catalog-product');
});

test('index flags a zero-priced product as free', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['slug' => 'free-catalog-product']);
    ProductPrice::create([
        'product_id' => $product->id,
        'price' => 0,
        'currency_code' => 'USD',
        'is_active' => true,
    ]);

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/products');

    $found = collect((array) $response->json('data'))->firstWhere('slug', 'free-catalog-product');
    expect($found['is_free'])->toBeTrue();
});

test('index flags has_access true when user has a paid order for the product', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['slug' => 'purchased-catalog-product']);
    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/products');

    $found = collect((array) $response->json('data'))->firstWhere('slug', 'purchased-catalog-product');
    expect($found['has_access'])->toBeTrue();
});

// ── Show ───────────────────────────────────────────────────────────────────

test('show returns product detail with description', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['slug' => 'catalog-detail-product', 'description' => 'Full detail text.']);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/products/{$product->slug}");

    $response->assertStatus(200)
        ->assertJsonStructure(['data' => ['id', 'slug', 'description', 'prices', 'is_free', 'has_access']]);

    expect($response->json('data.description'))->toBe('Full detail text.');
});

test('show returns active product types, excluding inactive ones', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['slug' => 'catalog-types-product']);
    $practice = ProductType::factory()->create(['name' => 'Practice', 'slug' => 'practice-quiz']);
    $exam = ProductType::factory()->create(['name' => 'Exam', 'slug' => 'exam']);
    $hidden = ProductType::factory()->inactive()->create(['name' => 'Hidden Mode', 'slug' => 'hidden-mode']);
    $product->productTypes()->attach([$practice->id => ['sort_order' => 1], $exam->id => ['sort_order' => 2], $hidden->id => ['sort_order' => 3]]);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/products/{$product->slug}");

    $response->assertStatus(200)
        ->assertJsonStructure(['data' => ['product_types' => [['id', 'name', 'slug']]]]);

    $types = collect((array) $response->json('data.product_types'))->pluck('slug');
    expect($types)->toContain('practice-quiz', 'exam');
    expect($types)->not->toContain('hidden-mode');
});

test('show returns 404 for inactive product', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['slug' => 'inactive-detail-product', 'is_active' => false]);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/products/{$product->slug}");

    $response->assertStatus(404);
});

test('show returns 404 for unknown slug', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/products/does-not-exist');

    $response->assertStatus(404);
});
