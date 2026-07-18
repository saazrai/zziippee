<?php

namespace Tests\Feature\Api;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Assessment;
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

// ══════════════════════════════════════════════════════════════════════════
// StatsController Tests
// ══════════════════════════════════════════════════════════════════════════

test('stats index requires authentication', function () {
    $response = $this->getJson('/api/v1/me/stats');

    $response->assertStatus(401);
});

test('stats index returns aggregate learning stats', function () {
    $user = User::factory()->create();

    // Create some completed assessments for the user
    Assessment::factory()->count(3)
        ->for(Product::factory())
        ->completed()
        ->create(['user_id' => $user->id, 'type' => 'exam']);

    Assessment::factory()->count(2)
        ->for(Product::factory())
        ->completed()
        ->create(['user_id' => $user->id, 'type' => 'objective']);

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/me/stats');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);

    expect($response->json('data.assessments.exams_completed'))->toBe(3);
    expect($response->json('data.assessments.objectives_completed'))->toBe(2);
});

test('notifications returns empty array with coming soon message', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/me/notifications');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
            'message',
        ]);

    expect($response->json('data'))->toBeEmpty();
    expect($response->json('message'))->toContain('coming soon');
});

// ══════════════════════════════════════════════════════════════════════════
// StudyController Tests
// ══════════════════════════════════════════════════════════════════════════

test('study notes index requires authentication', function () {
    $product = Product::factory()->for(Course::factory())->create(['slug' => 'test-product']);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/study-notes");

    $response->assertStatus(401);
});

test('study notes show requires authentication', function () {
    $product = Product::factory()->for(Course::factory())->create(['slug' => 'test-product']);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/study-notes/some-topic");

    $response->assertStatus(401);
});

test('study notes show returns sanitized content (script tags stripped)', function () {
    $user = User::factory()->create();
    $course = Course::factory()->withDomains()->create();
    $domain = $course->domains()->first();
    $objective = Objective::factory()->for($domain)->create();
    $topic = \App\Models\Topic::factory()->for($objective)->create();

    $product = Product::factory()->for($course)->create(['slug' => 'test-product-2']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    // Create a study note with malicious HTML content
    $studyNote = \App\Models\StudyNote::factory()
        ->for($topic)
        ->create([
            'title' => 'Test Study Note',
        ]);

    $block = \App\Models\StudyNoteBlock::factory()
        ->for($studyNote)
        ->create([
            'type' => 'content',
            'sort_order' => 1,
            'content' => [
                'html' => '<p>Safe content</p><script>alert("XSS")</script><img onerror="alert(1)" src=x>',
            ],
        ]);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/study-notes/{$topic->slug}");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);

    // Verify script tags are removed from response
    $htmlContent = $response->json('data.studyNote.blocks.0.content.html');
    expect($htmlContent)->not->toContain('<script>');
    expect($htmlContent)->not->toContain('onerror=');
    expect($htmlContent)->toContain('<p>Safe content</p>');
});

test('study notes index returns empty array when no notes exist', function () {
    $user = User::factory()->create();
    $product = Product::factory()->for(Course::factory())->create(['slug' => 'empty-product']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/study-notes");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);

    expect($response->json('data.notes'))->toBeEmpty();
});

test('flashcards endpoint requires authentication', function () {
    $product = Product::factory()->for(Course::factory())->create(['slug' => 'test-product']);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/flashcards");

    $response->assertStatus(401);
});

test('videos endpoint requires authentication', function () {
    $product = Product::factory()->for(Course::factory())->create(['slug' => 'test-product']);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/videos");

    $response->assertStatus(401);
});

test('study plan requires enrollment', function () {
    $user = User::factory()->create();
    $product = Product::factory()->for(Course::factory())->create(['slug' => 'unauthorized-product']);

    $this->actingAs($user); // Not enrolled

    $response = $this->getJson("/api/v1/learn/{$product->slug}/study-plan");

    $response->assertStatus(403)
        ->assertJsonStructure([
            'error',
        ]);
});

test('study plan returns basic structure for enrolled user', function () {
    $user = User::factory()->create();
    $product = Product::factory()
        ->for(Course::factory()->withDomains())
        ->create(['slug' => 'planned-product']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/study-plan");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);

    expect($response->json('data.total_domains'))->toBeGreaterThan(0);
});
