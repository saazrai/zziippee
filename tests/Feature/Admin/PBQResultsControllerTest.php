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

test('unauthenticated users cannot access PBQ results', function () {
    $attempt = PBQAttempt::factory()->graded()->create();

    $response = $this->getJson(route('pbq.attempts.results', $attempt->id));

    $response->assertStatus(401);
});

test('users can view their own graded PBQ results', function () {
    $attempt = PBQAttempt::factory()->graded()->create([
        'user_id' => $this->regularUser->id,
    ]);

    $response = $this->actingAs($this->regularUser)
        ->getJson(route('pbq.attempts.results', $attempt->id));

    $response->assertStatus(200);
    $response->assertJson([
        'result' => [
            'score' => 85,
            'total' => 100,
        ],
    ]);
});

test('users cannot view results of attempts they do not own', function () {
    $otherUser = User::factory()->create();
    $attempt = PBQAttempt::factory()->graded()->create([
        'user_id' => $otherUser->id,
    ]);

    $response = $this->actingAs($this->regularUser)
        ->getJson(route('pbq.attempts.results', $attempt->id));

    $response->assertStatus(404);
});

test('users cannot view results of in-progress attempts', function () {
    $attempt = PBQAttempt::factory()->inProgress()->create([
        'user_id' => $this->regularUser->id,
    ]);

    $response = $this->actingAs($this->regularUser)
        ->getJson(route('pbq.attempts.results', $attempt->id));

    $response->assertStatus(400);
    $response->assertJson([
        'error' => 'Attempt not yet submitted.',
    ]);
});

test('users cannot view results of submitted but ungraded attempts', function () {
    $attempt = PBQAttempt::factory()->submitted()->create([
        'user_id' => $this->regularUser->id,
    ]);

    $response = $this->actingAs($this->regularUser)
        ->getJson(route('pbq.attempts.results', $attempt->id));

    $response->assertStatus(400);
    $response->assertJson([
        'error' => 'Results not yet available.',
    ]);
});

test('admin can view all PBQ results', function () {
    PBQAttempt::factory()->count(5)->graded()->create();

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbq-results.index'));

    $response->assertStatus(200);
    $response->assertJsonCount(5, 'results');
});

test('admin can view single PBQ result details', function () {
    $attempt = PBQAttempt::factory()->graded()->create();

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbq-results.show', $attempt->id));

    $response->assertStatus(200);
    $response->assertJson([
        'result' => [
            'id' => $attempt->id,
            'score' => 85,
        ],
    ]);
});

test('admin can filter PBQ results by user', function () {
    PBQAttempt::factory()->count(3)->graded()->create([
        'user_id' => $this->regularUser->id,
    ]);

    PBQAttempt::factory()->count(2)->graded()->create();

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbq-results.index', ['user_id' => $this->regularUser->id]));

    $response->assertStatus(200);
    $response->assertJsonCount(3, 'results');
});

test('admin can filter PBQ results by PBQ', function () {
    $pbq1 = PBQ::factory()->create();
    $pbq2 = PBQ::factory()->create();

    PBQAttempt::factory()->count(3)->graded()->create([
        'pbq_id' => $pbq1->id,
    ]);

    PBQAttempt::factory()->count(2)->graded()->create([
        'pbq_id' => $pbq2->id,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbq-results.index', ['pbq_id' => $pbq1->id]));

    $response->assertStatus(200);
    $response->assertJsonCount(3, 'results');
});

test('admin can filter PBQ results by score range', function () {
    PBQAttempt::factory()->count(3)->graded()->create([
        'score' => 90,
    ]);

    PBQAttempt::factory()->count(2)->graded()->create([
        'score' => 60,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbq-results.index', [
            'min_score' => 70,
            'max_score' => 100,
        ]));

    $response->assertStatus(200);
    $response->assertJsonCount(3, 'results');
});

test('admin can sort PBQ results by score', function () {
    PBQAttempt::factory()->create([
        'score' => 50,
    ]);

    PBQAttempt::factory()->create([
        'score' => 90,
    ]);

    PBQAttempt::factory()->create([
        'score' => 75,
    ]);

    // Sort descending
    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbq-results.index', ['sort' => 'score_desc']));

    $response->assertStatus(200);
    $scores = collect((array) $response->json('results'))->pluck('score')->toArray();
    expect($scores)->toEqual([90, 75, 50]);
});

test('user can view their PBQ results summary', function () {
    PBQAttempt::factory()->count(3)->graded()->create([
        'user_id' => $this->regularUser->id,
    ]);

    $response = $this->actingAs($this->regularUser)
        ->getJson(route('pbq.attempts.my-results'));

    $response->assertStatus(200);
    $response->assertJson([
        'total_attempts' => 3,
    ]);
});

test('user results summary includes average score', function () {
    PBQAttempt::factory()->graded()->create([
        'user_id' => $this->regularUser->id,
        'score' => 80,
    ]);

    PBQAttempt::factory()->graded()->create([
        'user_id' => $this->regularUser->id,
        'score' => 90,
    ]);

    PBQAttempt::factory()->graded()->create([
        'user_id' => $this->regularUser->id,
        'score' => 70,
    ]);

    $response = $this->actingAs($this->regularUser)
        ->getJson(route('pbq.attempts.my-results'));

    $response->assertStatus(200);
    expect($response->json('average_score'))->toEqual(80);
});

test('user results summary includes best score per PBQ', function () {
    $pbq1 = PBQ::factory()->create();

    PBQAttempt::factory()->graded()->create([
        'user_id' => $this->regularUser->id,
        'pbq_id' => $pbq1->id,
        'score' => 70,
    ]);

    PBQAttempt::factory()->graded()->create([
        'user_id' => $this->regularUser->id,
        'pbq_id' => $pbq1->id,
        'score' => 85,
    ]);

    $response = $this->actingAs($this->regularUser)
        ->getJson(route('pbq.attempts.my-results'));

    $response->assertStatus(200);

    $pbq1Result = collect((array) $response->json('results'))->firstWhere('pbq_id', $pbq1->id);
    expect($pbq1Result['best_score'])->toEqual(85);
});

test('admin can view PBQ results with component breakdown', function () {
    $attempt = PBQAttempt::factory()->create([
        'score' => 75,
        'total' => 100,
        'correct' => 7,
        'incorrect' => 3,
        'component_details' => [
            [
                'component_id' => 'comp_1',
                'component_label' => 'Question 1',
                'is_correct' => true,
                'score' => 10,
            ],
            [
                'component_id' => 'comp_2',
                'component_label' => 'Question 2',
                'is_correct' => false,
                'score' => 5,
            ],
        ],
    ]);

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.pbq-results.show', $attempt->id));

    $response->assertStatus(200);
    $response->assertJsonFragment([
        'component_id' => 'comp_1',
        'is_correct' => true,
    ]);
});

test('admin can mark attempt as reviewed', function () {
    $attempt = PBQAttempt::factory()->graded()->create();

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.pbq-results.review', $attempt->id));

    $response->assertJson([
        'success' => true,
        'message' => 'Attempt marked as reviewed.',
    ]);

    $attempt->refresh();
    expect($attempt->status)->toEqual('reviewed');
    expect($attempt->reviewed_at)->not->toBeNull();
});
