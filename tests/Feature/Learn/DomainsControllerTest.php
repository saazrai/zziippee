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

function domainsEnrolledUser(Product $product): User
{
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $order = Order::factory()->create(['user_id' => $user->id, 'status' => 'paid']);
    OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $product->id]);

    return $user;
}

test('guest is redirected to login when visiting domains index', function () {
    $product = Product::factory()->create();

    $response = $this->get(route('learn.domains.index', $product->slug));

    $response->assertRedirect(route('login'));
});

test('unenrolled user cannot access domains index', function () {
    $product = Product::factory()->create();
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    $response = $this->actingAs($user)->get(route('learn.domains.index', $product->slug));

    $response->assertRedirect();
    $response->assertSessionHas('error');
});

test('enrolled user can access domains index', function () {
    $product = Product::factory()->create();
    $user = domainsEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.domains.index', $product->slug));

    $response->assertOk();
});

test('domains index returns correct inertia component and props', function () {
    $product = Product::factory()->create();
    $user = domainsEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.domains.index', $product->slug));

    $response->assertInertia(fn ($page) => $page
        ->component('learn/domains/Index')
        ->has('product.id')
        ->has('product.name')
        ->has('product.slug')
        ->has('course.id')
        ->has('course.name')
        ->has('course.code')
        ->has('domains')
        ->has('latestAssessments')
    );
});

test('domains index lists all domains for the product course', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    Domain::factory()->count(4)->create(['course_id' => $course->id]);
    $user = domainsEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.domains.index', $product->slug));

    $response->assertInertia(fn ($page) => $page
        ->has('domains', 4)
    );
});

test('domain entries contain expected fields', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    Domain::factory()->create(['course_id' => $course->id]);
    $user = domainsEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.domains.index', $product->slug));

    $response->assertInertia(fn ($page) => $page
        ->has('domains.0.id')
        ->has('domains.0.number')
        ->has('domains.0.name')
        ->has('domains.0.slug')
        ->has('domains.0.lessons')
    );
});
