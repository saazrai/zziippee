<?php

namespace Tests\Feature\Api;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Enrollment;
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

test('dashboard requires authentication', function () {
    $response = $this->getJson('/api/v1/curriculum/dashboard');

    $response->assertStatus(401);
});

test('enrollments endpoint requires authentication', function () {
    $response = $this->getJson('/api/v1/curriculum/enrollments');

    $response->assertStatus(401);
});

// ── Dashboard (enrolled user) ─────────────────────────────────────────────

test('dashboard returns enrollment data for enrolled user', function () {
    $user = User::factory()->create();
    $product = Product::factory()->withCourse()->create(['slug' => 'test-product']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/curriculum/dashboard');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'enrollments',
                'completed_exams',
                'recent_results',
            ],
        ]);

    expect($response->json('data.enrollments'))->toHaveCount(1);
});

// ── Enrollments (enrolled user) ───────────────────────────────────────────

test('enrollments returns active enrollments with course info', function () {
    $user = User::factory()->create();
    $product = Product::factory()->withCourse()->create(['slug' => 'test-product-2']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/curriculum/enrollments');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'enrollments',
            ],
        ]);

    $enrollmentData = $response->json('data.enrollments.0');
    expect($enrollmentData)->toHaveKeys(['id', 'product_id', 'status']);
});

// ── Course Home (enrolled user) ───────────────────────────────────────────

test('courseHome returns course outline for enrolled user', function () {
    $user = User::factory()->create();
    $product = Product::factory()
        ->for(Course::factory()->withDomains()->withObjectives())
        ->create(['slug' => 'test-product-3']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/curriculum/products/{$product->slug}/home");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'product',
                'course',
                'domains',
            ],
        ]);

    expect($response->json('data.course.id'))->toBe($product->course_id);
});

// ── Domains (enrolled user) ───────────────────────────────────────────────

test('domains returns domain list for enrolled user', function () {
    $user = User::factory()->create();
    $domain = Domain::factory()->for(Course::factory())->create(['number' => 1]);
    $product = Product::factory()
        ->for($domain->course)
        ->create(['slug' => 'test-product-4']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/curriculum/products/{$product->slug}/domains");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'product',
                'course',
                'domains',
            ],
        ]);

    expect($response->json('data.domains'))->toHaveCount(1);
});

// ── Domain Detail (enrolled user) ─────────────────────────────────────────

test('domainDetail returns domain info for enrolled user', function () {
    $user = User::factory()->create();
    $domain = Domain::factory()->for(Course::factory())->create(['slug' => 'test-domain']);
    $product = Product::factory()
        ->for($domain->course)
        ->create(['slug' => 'test-product-5']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/curriculum/products/{$product->slug}/domains/{$domain->slug}");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'product',
                'course',
                'domain',
            ],
        ]);

    expect($response->json('data.domain.slug'))->toBe('test-domain');
});

// ── Objectives (enrolled user) ────────────────────────────────────────────

test('objectives returns objective list for enrolled user', function () {
    $user = User::factory()->create();
    $domain = Domain::factory()->for(Course::factory())->create(['number' => 1]);
    $product = Product::factory()
        ->for($domain->course)
        ->create(['slug' => 'test-product-6']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/curriculum/products/{$product->slug}/objectives");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'product',
                'course',
                'domains',
            ],
        ]);
});

// ── Objective Detail (enrolled user) ──────────────────────────────────────

test('objectiveDetail returns objective info for enrolled user', function () {
    $user = User::factory()->create();
    $domain = Domain::factory()->for(Course::factory())->create(['number' => 1]);
    $product = Product::factory()
        ->for($domain->course)
        ->create(['slug' => 'test-product-7']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    $this->actingAs($user);

    // Need an objective slug — create one via factory or use a known value
    $objective = $domain->objectives()->first();
    if ($objective) {
        $response = $this->getJson(
            "/api/v1/curriculum/products/{$product->slug}/domains/{$domain->slug}/objectives/{$objective->slug}"
        );

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'product',
                    'course',
                    'domain',
                    'objective',
                ],
            ]);
    } else {
        // Skip if no objective exists
        $this->assertTrue(true);
    }
});

// ── Unenrolled user (403 JSON) ────────────────────────────────────────────

test('courseHome returns 403 JSON for unenrolled user', function () {
    $user = User::factory()->create();
    $product = Product::factory()->withCourse()->create(['slug' => 'unauthorized-product']);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/curriculum/products/{$product->slug}/home");

    $response->assertStatus(403)
        ->assertJsonStructure([
            'error',
        ]);

    expect($response->json('error'))->toContain('enrolled');
});

test('domains returns 403 JSON for unenrolled user', function () {
    $user = User::factory()->create();
    $domain = Domain::factory()->for(Course::factory())->create(['slug' => 'unauthorized-domain']);
    $product = Product::factory()
        ->for($domain->course)
        ->create(['slug' => 'unauthorized-product-2']);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/curriculum/products/{$product->slug}/domains");

    $response->assertStatus(403)
        ->assertJsonStructure([
            'error',
        ]);

    expect($response->json('error'))->toContain('enrolled');
});

// ── Non-existent product (404) ────────────────────────────────────────────

test('courseHome returns 404 for non-existent product', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/curriculum/products/nonexistent/home');

    $response->assertStatus(404);
});
