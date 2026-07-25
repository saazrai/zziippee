<?php

namespace Tests\Feature\Admin;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\PBQ;
use App\Models\PBQAttempt;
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
    ]);

    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage pbqs']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['manage pbqs']);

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

test('unauthenticated users cannot create PBQ attempts', function () {
    $pbq = PBQ::factory()->published()->create();

    $response = $this->postJson(route('pbq.attempts.start', $pbq->id));

    $response->assertStatus(401);
});

test('users can start a new PBQ attempt in practice mode', function () {
    $pbq = PBQ::factory()->published()->create();

    $response = $this->actingAs($this->regularUser)
        ->postJson(route('pbq.attempts.start', $pbq->id), [
            'mode' => 'practice',
        ]);

    $response->assertStatus(200);
    $response->assertJson([
        'success' => true,
        'attempt' => [
            'mode' => 'practice',
            'status' => 'in_progress',
        ],
    ]);

    $this->assertDatabaseHas('pbq_attempts', [
        'user_id' => $this->regularUser->id,
        'pbq_id' => $pbq->id,
        'status' => 'in_progress',
    ]);
});

test('users can start a new PBQ attempt in exam mode', function () {
    $pbq = PBQ::factory()->published()->create();

    $response = $this->actingAs($this->regularUser)
        ->postJson(route('pbq.attempts.start', $pbq->id), [
            'mode' => 'exam',
            'time_limit' => 3600,
        ]);

    $response->assertStatus(200);
    $response->assertJson([
        'attempt' => [
            'mode' => 'exam',
        ],
    ]);

    $attempt = PBQAttempt::latest()->first();
    expect($attempt->mode)->toEqual('exam');
    expect($attempt->time_remaining)->toEqual(3600);
});

test('users cannot start attempt on draft PBQ', function () {
    $pbq = PBQ::factory()->draft()->create();

    $response = $this->actingAs($this->regularUser)
        ->postJson(route('pbq.attempts.start', $pbq->id));

    $response->assertStatus(404);
});

test('users cannot start attempt on archived PBQ', function () {
    $pbq = PBQ::factory()->archived()->create();

    $response = $this->actingAs($this->regularUser)
        ->postJson(route('pbq.attempts.start', $pbq->id));

    $response->assertStatus(404);
});

test('users can save answers during PBQ attempt', function () {
    $pbq = PBQ::factory()->published()->create();
    $attempt = PBQAttempt::factory()->inProgress()->create([
        'user_id' => $this->regularUser->id,
        'pbq_id' => $pbq->id,
    ]);

    $answers = [
        'comp_1' => ['answer1', 'answer2'],
        'comp_2' => 'single_answer',
    ];

    $response = $this->actingAs($this->regularUser)
        ->postJson(route('pbq.attempts.answer', $attempt->id), [
            'answers' => $answers,
        ]);

    $response->assertStatus(200);
    $response->assertJson([
        'success' => true,
    ]);

    $attempt->refresh();
    expect($attempt->answers)->toBeArray();
    expect($attempt->answers['comp_1'])->toEqual(['answer1', 'answer2']);
});

test('users cannot save answers for attempts they do not own', function () {
    $pbq = PBQ::factory()->published()->create();
    $otherUser = User::factory()->create();
    $attempt = PBQAttempt::factory()->inProgress()->create([
        'user_id' => $otherUser->id,
        'pbq_id' => $pbq->id,
    ]);

    $response = $this->actingAs($this->regularUser)
        ->postJson(route('pbq.attempts.answer', $attempt->id), [
            'answers' => ['comp_1' => 'answer'],
        ]);

    $response->assertStatus(404);
});

test('users can submit completed PBQ attempt', function () {
    $pbq = PBQ::factory()->published()->create();
    $attempt = PBQAttempt::factory()->inProgress()->create([
        'user_id' => $this->regularUser->id,
        'pbq_id' => $pbq->id,
        'answers' => [
            'comp_1' => ['correct_answer'],
        ],
    ]);

    $response = $this->actingAs($this->regularUser)
        ->postJson(route('pbq.attempts.submit', $attempt->id));

    $response->assertStatus(200);
    $response->assertJson([
        'success' => true,
        'message' => 'Attempt submitted successfully.',
    ]);

    $attempt->refresh();
    expect($attempt->status)->toEqual('submitted');
    expect($attempt->submitted_at)->not->toBeNull();
});

test('users cannot submit attempt they do not own', function () {
    $pbq = PBQ::factory()->published()->create();
    $otherUser = User::factory()->create();
    $attempt = PBQAttempt::factory()->inProgress()->create([
        'user_id' => $otherUser->id,
        'pbq_id' => $pbq->id,
    ]);

    $response = $this->actingAs($this->regularUser)
        ->postJson(route('pbq.attempts.submit', $attempt->id));

    $response->assertStatus(404);
});

test('users cannot submit already submitted attempt', function () {
    $pbq = PBQ::factory()->published()->create();
    $attempt = PBQAttempt::factory()->submitted()->create([
        'user_id' => $this->regularUser->id,
        'pbq_id' => $pbq->id,
    ]);

    $response = $this->actingAs($this->regularUser)
        ->postJson(route('pbq.attempts.submit', $attempt->id));

    $response->assertStatus(400);
    $response->assertJson([
        'error' => 'Attempt already submitted.',
    ]);
});

test('users can get their in-progress attempts', function () {
    $pbq = PBQ::factory()->published()->create();
    PBQAttempt::factory()->inProgress()->create([
        'user_id' => $this->regularUser->id,
        'pbq_id' => $pbq->id,
    ]);

    $response = $this->actingAs($this->regularUser)
        ->getJson(route('pbq.attempts.my-attempts'));

    $response->assertStatus(200);
    $response->assertJsonCount(1, 'attempts');
});

test('admin can view all PBQ attempts', function () {
    PBQAttempt::factory()->count(3)->create();

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbq-attempts.index'));

    $response->assertStatus(200);
    $response->assertJsonCount(3, 'attempts');
});

test('admin can view single PBQ attempt details', function () {
    $attempt = PBQAttempt::factory()->graded()->create();

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbq-attempts.show', $attempt->id));

    $response->assertStatus(200);
    $response->assertJson([
        'attempt' => [
            'id' => $attempt->id,
            'score' => 85,
        ],
    ]);
});
