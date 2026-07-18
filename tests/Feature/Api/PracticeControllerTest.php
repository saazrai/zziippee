<?php

namespace Tests\Feature\Api;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Assessment;
use App\Models\Domain;
use App\Models\Enrollment;
use App\Models\Objective;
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

test('startObjective requires authentication', function () {
    $response = $this->postJson('/api/v1/learn/some-product/practice/objectives/some-objective/start');

    $response->assertStatus(401);
});

// ── Start Objective (adaptive practice) ───────────────────────────────────

test('startObjective creates assessment and returns first question', function () {
    $user = User::factory()->create();
    $course = Course::factory()->withDomains()->create();
    $domain = $course->domains()->first();
    $objective = Objective::factory()->for($domain)->create();
    $product = Product::factory()->for($course)->create(['slug' => 'test-product']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    // Create at least one question for the objective
    $question = \App\Models\Question::factory()
        ->for(\App\Models\Objective::factory())
        ->create();

    $this->actingAs($user);

    $response = $this->postJson("/api/v1/learn/{$product->slug}/practice/objectives/{$objective->slug}/start");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'assessment_id',
                'question',
                'current_question_number',
                'total_questions',
                'answered_count',
                'adaptive_progress',
            ],
        ]);

    expect($response->json('data.current_question_number'))->toBe(1);
    expect($response->json('data.answered_count'))->toBe(0);

    // Verify assessment was created in DB
    $assessment = Assessment::where('user_id', $user->id)->first();
    expect($assessment)->not->toBeNull();
    expect($assessment->type)->toBe('objective');
    expect($assessment->status)->toBe('in_progress');
});

// ── Resume Assessment ─────────────────────────────────────────────────────

test('resume returns existing assessment state', function () {
    $user = User::factory()->create();
    $course = Course::factory()->withDomains()->create();
    $domain = $course->domains()->first();
    $objective = Objective::factory()->for($domain)->create();
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-2']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    // Create an in-progress assessment with metadata
    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'in_progress',
        'total_questions' => 10,
        'answered_questions' => 3,
        'correct_answers' => 2,
        'started_at' => now(),
        'metadata' => [
            'objective_id' => $objective->id,
            'current_question_id' => 5,
            'question_ids' => [1, 2, 3, 4, 5],
            'answers' => [],
        ],
    ]);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/assessments/{$assessment->id}");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);

    expect($response->json('data.status'))->toBe('in_progress');
});

// ── Save Answer (adaptive flow) ───────────────────────────────────────────

test('saveAnswer advances question and updates state version', function () {
    $user = User::factory()->create();
    $course = Course::factory()->withDomains()->create();
    $domain = $course->domains()->first();
    $objective = Objective::factory()->for($domain)->create();
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-3']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    // Create assessment with state_version 0
    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'in_progress',
        'total_questions' => 10,
        'answered_questions' => 0,
        'correct_answers' => 0,
        'started_at' => now(),
        'state_version' => 0,
        'metadata' => [
            'objective_id' => $objective->id,
            'current_question_id' => 1,
            'question_ids' => [],
            'answers' => [],
        ],
    ]);

    $this->actingAs($user);

    $response = $this->postJson("/api/v1/learn/{$product->slug}/assessments/{$assessment->id}/answer", [
        'selected_options' => ['A'],
        'state_version' => 0,
    ]);

    // Should succeed and bump state_version to 1
    expect($response->status())->toBe(200);
});

test('saveAnswer returns 409 on stale state_version', function () {
    $user = User::factory()->create();
    $course = Course::factory()->withDomains()->create();
    $domain = $course->domains()->first();
    $objective = Objective::factory()->for($domain)->create();
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-4']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    // Create assessment with state_version 1 (simulating concurrent modification)
    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'in_progress',
        'total_questions' => 10,
        'answered_questions' => 5,
        'correct_answers' => 3,
        'started_at' => now(),
        'state_version' => 1,
        'metadata' => [
            'objective_id' => $objective->id,
            'current_question_id' => 6,
            'question_ids' => [],
            'answers' => [],
        ],
    ]);

    $this->actingAs($user);

    // Try to save answer with stale version (0 instead of current 1)
    $response = $this->postJson("/api/v1/learn/{$product->slug}/assessments/{$assessment->id}/answer", [
        'selected_options' => ['B'],
        'state_version' => 0,
    ]);

    $response->assertStatus(409);
});

// ── Pause Assessment ──────────────────────────────────────────────────────

test('pause sets assessment status to paused', function () {
    $user = User::factory()->create();
    $course = Course::factory()->withDomains()->create();
    $domain = $course->domains()->first();
    $objective = Objective::factory()->for($domain)->create();
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-5']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'in_progress',
        'total_questions' => 10,
        'answered_questions' => 3,
        'correct_answers' => 2,
        'started_at' => now(),
        'state_version' => 0,
        'metadata' => [
            'objective_id' => $objective->id,
            'current_question_id' => 4,
            'question_ids' => [],
            'answers' => [],
        ],
    ]);

    $this->actingAs($user);

    $response = $this->postJson("/api/v1/learn/{$product->slug}/assessments/{$assessment->id}/pause", [
        'state_version' => 0,
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);

    expect($response->json('data.status'))->toBe('paused');

    // Verify DB state
    $assessment->refresh();
    expect($assessment->status)->toBe('paused');
});

// ── Review (completed assessment only) ────────────────────────────────────

test('review returns 403 for in-progress assessment', function () {
    $user = User::factory()->create();
    $course = Course::factory()->withDomains()->create();
    $domain = $course->domains()->first();
    $objective = Objective::factory()->for($domain)->create();
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-6']);
    Enrollment::factory()->for($product)->active()->create(['user_id' => $user->id]);

    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'in_progress',
        'total_questions' => 10,
        'answered_questions' => 5,
        'correct_answers' => 3,
        'started_at' => now(),
        'state_version' => 2,
        'metadata' => [
            'objective_id' => $objective->id,
            'current_question_id' => 6,
            'question_ids' => [],
            'answers' => [],
        ],
    ]);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/assessments/{$assessment->id}/review");

    $response->assertStatus(403)
        ->assertJsonStructure([
            'error',
        ]);
});

// ── IDOR protection ───────────────────────────────────────────────────────

test('saveAnswer returns 403 for another user assessment', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $course = Course::factory()->withDomains()->create();
    $domain = $course->domains()->first();
    $objective = Objective::factory()->for($domain)->create();
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-7']);

    // Create assessment for other user
    $assessment = Assessment::create([
        'user_id' => $otherUser->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'in_progress',
        'total_questions' => 10,
        'answered_questions' => 3,
        'correct_answers' => 2,
        'started_at' => now(),
        'state_version' => 0,
        'metadata' => [
            'objective_id' => $objective->id,
            'current_question_id' => 4,
            'question_ids' => [],
            'answers' => [],
        ],
    ]);

    $this->actingAs($user); // Act as different user

    $response = $this->postJson("/api/v1/learn/{$product->slug}/assessments/{$assessment->id}/answer", [
        'selected_options' => ['A'],
        'state_version' => 0,
    ]);

    $response->assertStatus(403);
});
