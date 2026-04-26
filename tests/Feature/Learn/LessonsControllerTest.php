<?php

namespace Tests\Feature\Learn;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Domain;
use App\Models\Lesson;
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

function lessonsEnrolledUser(Product $product): User
{
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $order = Order::factory()->create(['user_id' => $user->id, 'status' => 'paid']);
    OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $product->id]);

    return $user;
}

test('guest is redirected to login when visiting lessons index', function () {
    $product = Product::factory()->create();

    $response = $this->get(route('learn.lessons.index', $product->slug));

    $response->assertRedirect(route('login'));
});

test('unenrolled user cannot access lessons index', function () {
    $product = Product::factory()->create();
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    $response = $this->actingAs($user)->get(route('learn.lessons.index', $product->slug));

    $response->assertRedirect();
    $response->assertSessionHas('error');
});

test('enrolled user can access lessons index', function () {
    $product = Product::factory()->create();
    $user = lessonsEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.lessons.index', $product->slug));

    $response->assertOk();
});

test('lessons index returns correct inertia component and props', function () {
    $product = Product::factory()->create();
    $user = lessonsEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.lessons.index', $product->slug));

    $response->assertInertia(fn ($page) => $page
        ->component('learn/Lessons/Index')
        ->has('product.id')
        ->has('product.name')
        ->has('product.slug')
        ->has('course.id')
        ->has('course.name')
        ->has('course.code')
        ->has('course.domains')
        ->has('latestAssessments')
    );
});

test('lessons index course outline groups lessons by domain', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    Lesson::factory()->count(3)->create(['domain_id' => $domain->id]);
    $user = lessonsEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.lessons.index', $product->slug));

    $response->assertInertia(fn ($page) => $page
        ->has('course.domains.0.lessons', 3)
    );
});
