<?php

namespace Tests\Feature\Api;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\PBQ;
use App\Models\PBQAttempt;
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

// ── Store (start session) ─────────────────────────────────────────────────────

test('guest cannot start a pbq session', function () {
    $pbq = PBQ::factory()->published()->create();

    $response = $this->postJson(route('api.pbq-sessions.store'), [
        'pbq_id' => $pbq->slug,
        'mode' => 'practice',
    ]);

    $response->assertUnauthorized();
});

test('authenticated user can start a practice session', function () {
    $user = User::factory()->create(['is_active' => true]);
    $pbq = PBQ::factory()->published()->create();

    $response = $this->actingAs($user)->postJson(route('api.pbq-sessions.store'), [
        'pbq_id' => $pbq->slug,
        'mode' => 'practice',
    ]);

    $response->assertCreated();
    $response->assertJson(['success' => true]);
    $response->assertJsonPath('session.mode', 'practice');
    $response->assertJsonPath('session.status', 'active');

    $this->assertDatabaseHas('pbq_attempts', [
        'user_id' => $user->id,
        'pbq_id' => $pbq->id,
        'status' => 'active',
        'mode' => 'practice',
    ]);
});

test('exam mode session is created with time limit', function () {
    $user = User::factory()->create(['is_active' => true]);
    $pbq = PBQ::factory()->published()->create([
        'metadata' => ['estimated_time_minutes' => 10],
    ]);

    $response = $this->actingAs($user)->postJson(route('api.pbq-sessions.store'), [
        'pbq_id' => $pbq->slug,
        'mode' => 'exam',
    ]);

    $response->assertCreated();
    $response->assertJsonPath('session.mode', 'exam');

    $attempt = PBQAttempt::where('user_id', $user->id)->first();
    expect($attempt->time_remaining)->toBe(600);
    expect($attempt->expires_at)->not->toBeNull();
});

test('unpublished pbq returns 404 in non-preview mode', function () {
    $user = User::factory()->create(['is_active' => true]);
    $pbq = PBQ::factory()->create(['is_published' => false]);

    $response = $this->actingAs($user)->postJson(route('api.pbq-sessions.store'), [
        'pbq_id' => $pbq->slug,
        'mode' => 'practice',
    ]);

    $response->assertNotFound();
});

test('preview mode allows access to unpublished pbq', function () {
    $user = User::factory()->create(['is_active' => true]);
    $pbq = PBQ::factory()->create(['is_published' => false]);

    $response = $this->actingAs($user)->postJson(route('api.pbq-sessions.store'), [
        'pbq_id' => $pbq->slug,
        'mode' => 'preview',
    ]);

    $response->assertCreated();
});

test('session store validates mode field', function () {
    $user = User::factory()->create(['is_active' => true]);
    $pbq = PBQ::factory()->published()->create();

    $response = $this->actingAs($user)->postJson(route('api.pbq-sessions.store'), [
        'pbq_id' => $pbq->slug,
        'mode' => 'invalid_mode',
    ]);

    $response->assertUnprocessable();
    $response->assertJsonValidationErrors(['mode']);
});

// ── Show (load session) ───────────────────────────────────────────────────────

test('user can load their own pbq session', function () {
    $user = User::factory()->create(['is_active' => true]);
    $attempt = PBQAttempt::factory()->for($user)->create(['status' => 'active']);

    $response = $this->actingAs($user)->getJson(route('api.pbq-sessions.show', $attempt->id));

    $response->assertOk();
    $response->assertJson(['success' => true]);
    $response->assertJsonPath('session.id', $attempt->id);
});

test('user cannot load another users session', function () {
    $user = User::factory()->create(['is_active' => true]);
    $other = User::factory()->create(['is_active' => true]);
    $attempt = PBQAttempt::factory()->for($other)->create(['status' => 'active']);

    $response = $this->actingAs($user)->getJson(route('api.pbq-sessions.show', $attempt->id));

    $response->assertForbidden();
});

test('expired exam session returns 410', function () {
    $user = User::factory()->create(['is_active' => true]);
    $attempt = PBQAttempt::factory()->for($user)->create([
        'mode' => 'exam',
        'status' => 'active',
        'expires_at' => now()->subMinutes(5),
    ]);

    $response = $this->actingAs($user)->getJson(route('api.pbq-sessions.show', $attempt->id));

    $response->assertStatus(410);

    $this->assertDatabaseHas('pbq_attempts', [
        'id' => $attempt->id,
        'status' => 'expired',
    ]);
});

// ── Update Progress (auto-save) ───────────────────────────────────────────────

test('user can save session progress', function () {
    $user = User::factory()->create(['is_active' => true]);
    $attempt = PBQAttempt::factory()->for($user)->create(['status' => 'active']);

    $response = $this->actingAs($user)->patchJson(
        route('api.pbq-sessions.progress', $attempt->id),
        [
            'answers' => ['comp_1' => ['answer_a']],
            'current_step' => 1,
            'time_remaining' => 540,
        ]
    );

    $response->assertOk();
    $response->assertJson(['success' => true]);
    $response->assertJsonStructure(['last_saved_at']);

    $attempt->refresh();
    expect($attempt->answers)->toEqual(['comp_1' => ['answer_a']]);
    expect($attempt->current_step)->toBe(1);
    expect($attempt->time_remaining)->toBe(540);
});

test('user cannot save another users session progress', function () {
    $user = User::factory()->create(['is_active' => true]);
    $other = User::factory()->create(['is_active' => true]);
    $attempt = PBQAttempt::factory()->for($other)->create(['status' => 'active']);

    $response = $this->actingAs($user)->patchJson(
        route('api.pbq-sessions.progress', $attempt->id),
        ['answers' => []]
    );

    $response->assertForbidden();
});

// ── Submit ────────────────────────────────────────────────────────────────────

test('user can submit a session for scoring', function () {
    $user = User::factory()->create(['is_active' => true]);
    $pbq = PBQ::factory()->published()->create([
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'correct_answers' => ['correct_answer'],
                'scorable' => true,
            ],
        ],
    ]);
    $attempt = PBQAttempt::factory()->for($user)->create([
        'pbq_id' => $pbq->id,
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->postJson(
        route('api.pbq-sessions.submit', $attempt->id),
        ['answers' => ['comp_1' => ['correct_answer']]]
    );

    $response->assertOk();
    $response->assertJson(['success' => true]);
    $response->assertJsonStructure(['result' => ['score', 'total', 'correct', 'incorrect', 'breakdown', 'message']]);

    $this->assertDatabaseHas('pbq_attempts', [
        'id' => $attempt->id,
        'status' => 'submitted',
    ]);
});

test('submitting an already submitted session returns 422', function () {
    $user = User::factory()->create(['is_active' => true]);
    $pbq = PBQ::factory()->published()->create();
    $attempt = PBQAttempt::factory()->for($user)->create([
        'pbq_id' => $pbq->id,
        'status' => 'submitted',
    ]);

    $response = $this->actingAs($user)->postJson(
        route('api.pbq-sessions.submit', $attempt->id),
        ['answers' => []]
    );

    $response->assertUnprocessable();
});

test('user cannot submit another users session', function () {
    $user = User::factory()->create(['is_active' => true]);
    $other = User::factory()->create(['is_active' => true]);
    $pbq = PBQ::factory()->published()->create();
    $attempt = PBQAttempt::factory()->for($other)->create([
        'pbq_id' => $pbq->id,
        'status' => 'active',
    ]);

    $response = $this->actingAs($user)->postJson(
        route('api.pbq-sessions.submit', $attempt->id),
        ['answers' => []]
    );

    $response->assertForbidden();
});
