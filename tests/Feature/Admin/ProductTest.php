<?php

namespace Tests\Feature\Admin;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Http\Middleware\EnforceConsentForAnalyticsAndMarketing;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
        EnforceConsentForAnalyticsAndMarketing::class,
    ]);

    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage products']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['access admin panel', 'manage products']);

    $this->adminUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $this->adminUser->assignRole('admin');

    $this->userRole = Role::create(['name' => 'user']);
    $this->regularUser = User::factory()->create(['is_active' => true]);
    $this->regularUser->assignRole('user');
});

test('unauthenticated users are redirected to login', function () {
    $response = $this->get(route('admin.products.index'));

    $response->assertRedirect(route('login'));
});

test('non-admin users are forbidden', function () {
    $response = $this->actingAs($this->regularUser)
        ->get(route('admin.products.index'));

    $response->assertStatus(404);
});

test('admin users can access products index page', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.products.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('products'));
});

test('admin users can filter products by search', function () {
    $course = Course::factory()->create();
    $product = Product::factory()->create([
        'course_id' => $course->id,
        'name' => 'PHP Course Product',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.products.index', ['search' => 'PHP']));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('filters.search', 'PHP'));
});

test('admin users can filter products by status', function () {
    $product = Product::factory()->create(['is_active' => true]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.products.index', ['status' => 'active']));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('filters.status', 'active'));
});

test('admin users can create product with prices', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.products.store'), [
            'course_id' => $course->id,
            'name' => 'Test Product',
            'short_description' => 'Test description',
            'description' => 'Full description',
            'starts_at' => now()->toDateString(),
            'ends_at' => now()->addDays(30)->toDateString(),
            'duration_days' => 30,
            'access_type' => 'lifetime',
            'is_active' => true,
            'prices' => [
                [
                    'currency_code' => 'USD',
                    'plan' => 'subscription',
                    'duration' => 12,
                    'price' => 99.99,
                    'discount_percent' => 10,
                ],
                [
                    'currency_code' => 'EUR',
                    'plan' => 'subscription',
                    'duration' => 12,
                    'price' => 89.99,
                ],
            ],
        ]);

    $response->assertRedirect(route('admin.products.index'));
    $response->assertSessionHas('success');

    $product = Product::where('slug', 'test-product')->first();
    expect($product)->not->toBeNull();
    expect($product->name)->toEqual('Test Product');
    expect($product->course_id)->toEqual($course->id);
    expect($product->access_type)->toEqual('lifetime');

    $prices = ProductPrice::where('product_id', $product->id)->get();
    expect($prices)->toHaveCount(2);
    expect($prices->first()->currency_code)->toEqual('USD');
    expect($prices->first()->price)->toEqual(99.99);
});

test('product creation validates required fields', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.products.store'), [
            'name' => 'Test Product',
        ]);

    $response->assertSessionHasErrors(['course_id']);
});

test('product creation validates course exists', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.products.store'), [
            'course_id' => 9999,
            'name' => 'Test Product',
        ]);

    $response->assertSessionHasErrors(['course_id' => 'exists']);
});

test('product creation validates ends_at is after starts_at', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.products.store'), [
            'course_id' => $course->id,
            'name' => 'Test Product',
            'starts_at' => now()->addDays(10)->toDateString(),
            'ends_at' => now()->addDays(5)->toDateString(),
            'access_type' => 'lifetime',
        ]);

    $response->assertSessionHasErrors(['ends_at' => 'after_or_equal']);
});

test('product creation validates duration_days is minimum 1', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.products.store'), [
            'course_id' => $course->id,
            'name' => 'Test Product',
            'duration_days' => 0,
            'access_type' => 'lifetime',
        ]);

    $response->assertSessionHasErrors(['duration_days' => 'min']);
});

test('product creation validates access_type is valid', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.products.store'), [
            'course_id' => $course->id,
            'name' => 'Test Product',
            'access_type' => 'invalid_type',
        ]);

    $response->assertSessionHasErrors(['access_type' => 'in']);
});

test('product creation validates price currency code is 3 characters', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.products.store'), [
            'course_id' => $course->id,
            'name' => 'Test Product',
            'access_type' => 'lifetime',
            'prices' => [
                [
                    'currency_code' => 'US',
                    'plan' => 'subscription',
                    'price' => 99.99,
                ],
            ],
        ]);

    $response->assertSessionHasErrors(['prices.*.currency_code' => 'size']);
});

test('product creation validates price is numeric and minimum 0', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.products.store'), [
            'course_id' => $course->id,
            'name' => 'Test Product',
            'access_type' => 'lifetime',
            'prices' => [
                [
                    'currency_code' => 'USD',
                    'plan' => 'subscription',
                    'price' => 'invalid',
                ],
            ],
        ]);

    $response->assertSessionHasErrors(['prices.*.price' => 'numeric']);
});

test('product creation validates discount_percent is 0-100', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.products.store'), [
            'course_id' => $course->id,
            'name' => 'Test Product',
            'access_type' => 'lifetime',
            'prices' => [
                [
                    'currency_code' => 'USD',
                    'plan' => 'subscription',
                    'price' => 99.99,
                    'discount_percent' => 150,
                ],
            ],
        ]);

    $response->assertSessionHasErrors(['prices.*.discount_percent' => 'max']);
});

test('product creation validates no duplicate plans', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.products.store'), [
            'course_id' => $course->id,
            'name' => 'Test Product',
            'access_type' => 'lifetime',
            'prices' => [
                [
                    'currency_code' => 'USD',
                    'plan' => 'subscription',
                    'duration' => 12,
                    'price' => 99.99,
                ],
                [
                    'currency_code' => 'USD',
                    'plan' => 'subscription',
                    'duration' => 12,
                    'price' => 199.99,
                ],
            ],
        ]);

    $response->assertSessionHasErrors('prices');
});

test('admin users can update product', function () {
    $course = Course::factory()->create();
    $product = Product::factory()->create([
        'course_id' => $course->id,
        'name' => 'Old Product',
        'access_type' => 'lifetime',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.products.update', $product->slug), [
            'course_id' => $course->id,
            'name' => 'Updated Product',
            'short_description' => 'Updated description',
            'starts_at' => now()->toDateString(),
            'ends_at' => now()->addDays(60)->toDateString(),
            'duration_days' => 60,
            'access_type' => 'subscription',
            'is_active' => false,
            'prices' => [
                [
                    'currency_code' => 'USD',
                    'plan' => 'subscription',
                    'duration' => 24,
                    'price' => 149.99,
                ],
            ],
        ]);

    $response->assertRedirect(route('admin.products.show', $product->slug));
    $response->assertSessionHas('success');

    $product->refresh();
    expect($product->name)->toEqual('Updated Product');
    expect($product->access_type)->toEqual('subscription');
    expect($product->is_active)->toBeFalse();
});

test('admin users can toggle product status', function () {
    $product = Product::factory()->create(['is_active' => true]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.products.toggle', $product->slug));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $product->refresh();
    expect($product->is_active)->toBeFalse();
});

test('cannot delete product with enrollments', function () {
    $course = Course::factory()->create();
    $user = User::factory()->create();
    $product = Product::factory()->create([
        'course_id' => $course->id,
    ]);
    $enrollment = Enrollment::factory()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'status' => 'active',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.products.destroy', $product->slug));

    $response->assertRedirect();
    $response->assertSessionHas('error');
    expect($product->fresh())->not->toBeNull();
});

test('admin users can delete product without enrollments', function () {
    $product = Product::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.products.destroy', $product->slug));

    $response->assertRedirect(route('admin.products.index'));
    $response->assertSessionHas('success');
    expect($product->fresh())->toBeNull();
});

test('admin users can view single product details', function () {
    $product = Product::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.products.show', $product->slug));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('product'));
});

test('admin users can see create form', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.products.create'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('courses'));
});

test('admin users can see edit form', function () {
    $product = Product::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.products.edit', $product->slug));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('product'));
});

test('product status attribute returns coming_soon when starts_at is in future', function () {
    $product = Product::factory()->create([
        'starts_at' => now()->addDays(10),
        'ends_at' => now()->addDays(30),
    ]);

    expect($product->status)->toEqual('coming_soon');
});

test('product status attribute returns closed when ends_at is in past', function () {
    $product = Product::factory()->create([
        'starts_at' => now()->addDays(-30),
        'ends_at' => now()->addDays(-10),
    ]);

    expect($product->status)->toEqual('closed');
});

test('product status attribute returns available when within date range', function () {
    $product = Product::factory()->create([
        'starts_at' => now()->subDays(10),
        'ends_at' => now()->addDays(10),
    ]);

    expect($product->status)->toEqual('available');
});

test('product index shows statistics', function () {
    $activeProduct = Product::factory()->create(['is_active' => true]);
    $inactiveProduct = Product::factory()->create(['is_active' => false]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.products.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('stats.total', 2)
        ->has('stats.active', 1)
        ->has('stats.inactive', 1)
    );
});
