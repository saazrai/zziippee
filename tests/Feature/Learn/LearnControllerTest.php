<?php

namespace Tests\Feature\Learn;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Domain;
use App\Models\Order;
use App\Models\OrderItem;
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

function enrolledUser(Product $product): User
{
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $order = Order::factory()->create(['user_id' => $user->id, 'status' => 'paid']);
    OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $product->id]);

    return $user;
}

test('guest is redirected to login when visiting learn home', function () {
    $product = Product::factory()->create();

    $response = $this->get(route('learn.product', $product->slug));

    $response->assertRedirect(route('login'));
});

test('authenticated user without enrollment is redirected to product page', function () {
    $product = Product::factory()->create();
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    $response = $this->actingAs($user)->get(route('learn.product', $product->slug));

    $response->assertRedirect();
    $response->assertSessionHas('error');
});

test('enrolled user can access learn home', function () {
    $product = Product::factory()->create();
    $user = enrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.product', $product->slug));

    $response->assertOk();
});

test('learn home returns correct inertia props', function () {
    $product = Product::factory()->create();
    $user = enrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.product', $product->slug));

    $response->assertInertia(fn ($page) => $page
        ->component('learn/ProductHome')
        ->has('course')
        ->has('product')
        ->has('progress')
        ->has('stats')
    );
});

test('learn home product prop contains id name slug and types', function () {
    $product = Product::factory()->create();
    $user = enrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.product', $product->slug));

    $response->assertInertia(fn ($page) => $page
        ->has('product.id')
        ->has('product.name')
        ->has('product.slug')
        ->has('product.types')
    );
});

test('learn home stats contains domain and content counts', function () {
    $product = Product::factory()->create();
    $user = enrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.product', $product->slug));

    $response->assertInertia(fn ($page) => $page
        ->has('stats.totalDomains')
        ->has('stats.totalStudyNotes')
        ->has('stats.totalFlashcards')
        ->has('stats.totalVideos')
    );
});

test('learn home course outline includes domains when they exist', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    Domain::factory()->count(3)->create(['course_id' => $course->id]);
    $user = enrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.product', $product->slug));

    $response->assertInertia(fn ($page) => $page
        ->has('course.domains', 3)
    );
});

test('non-existent product slug returns 404', function () {
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    $response = $this->actingAs($user)->get('/learn/does-not-exist');

    $response->assertNotFound();
});
