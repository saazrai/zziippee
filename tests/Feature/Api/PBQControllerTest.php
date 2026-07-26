<?php

namespace Tests\Feature\Api;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\PBQ;
use App\Models\PBQAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
});

// ── Index ─────────────────────────────────────────────────────────────────────

test('index returns paginated list of active pbqs', function () {
    PBQ::factory()->published()->count(3)->create();
    PBQ::factory()->create(['is_published' => false]);

    $response = $this->getJson(route('api.pbqs.index'));

    $response->assertOk();
    $response->assertJsonStructure(['pbqs', 'total', 'page', 'per_page', 'last_page']);
    $response->assertJsonPath('total', 3);
});

test('index can filter pbqs by status', function () {
    PBQ::factory()->published()->count(2)->create();
    PBQ::factory()->create(['status' => 'archived', 'is_published' => false]);

    $response = $this->getJson(route('api.pbqs.index', ['status' => 'archived']));

    $response->assertOk();
    $response->assertJsonPath('total', 1);
});

test('index only reads filters from the query string, not the request body', function () {
    // ASVS V15.3.7: filters must come from $request->query(), not the merged
    // query+body input bag, so a POST-body value can't masquerade as a filter
    // on an endpoint that only expects query-string parameters.
    PBQ::factory()->published()->create(['status' => 'archived', 'is_published' => false]);
    PBQ::factory()->published()->count(2)->create();

    $response = $this->json('GET', route('api.pbqs.index'), ['status' => 'archived']);

    $response->assertOk();
    $response->assertJsonPath('total', 2); // body 'status' must be ignored; falls back to ->active()
});

// ── Show ──────────────────────────────────────────────────────────────────────

test('show returns a published pbq by slug', function () {
    $pbq = PBQ::factory()->published()->create(['slug' => 'my-test-pbq']);

    $response = $this->getJson(route('api.pbqs.show', 'my-test-pbq'));

    $response->assertOk();
    $response->assertJsonStructure(['pbq', 'metadata']);
    $response->assertJsonPath('pbq.slug', 'my-test-pbq');
});

test('show returns 404 for unpublished pbq', function () {
    PBQ::factory()->create(['slug' => 'draft-pbq', 'is_published' => false]);

    $response = $this->getJson(route('api.pbqs.show', 'draft-pbq'));

    $response->assertNotFound();
});

test('show returns metadata with estimated time', function () {
    $pbq = PBQ::factory()->published()->create([
        'slug' => 'timed-pbq',
        'metadata' => ['estimated_time_minutes' => 20],
    ]);

    $response = $this->getJson(route('api.pbqs.show', $pbq->slug));

    $response->assertOk();
    $response->assertJsonPath('metadata.estimatedTime', '20 minutes');
});

// ── Submit ────────────────────────────────────────────────────────────────────

test('authenticated user can submit answers for a pbq', function () {
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $pbq = PBQ::factory()->published()->create([
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'correct_answers' => ['answer'],
                'scorable' => true,
            ],
        ],
        'constraints' => ['unique_options' => false],
    ]);

    $response = $this->actingAs($user)->postJson(route('api.pbqs.submit', $pbq->slug), [
        'answers' => ['comp_1' => ['answer']],
    ]);

    $response->assertOk();
    $response->assertJson(['success' => true]);
    $response->assertJsonStructure(['result' => ['score', 'total', 'correct', 'incorrect', 'breakdown', 'message']]);
});

test('submit rejects duplicate option values when unique options constraint is set', function () {
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $pbq = PBQ::factory()->published()->create([
        'constraints' => ['unique_options' => true],
    ]);

    $response = $this->actingAs($user)->postJson(route('api.pbqs.submit', $pbq->slug), [
        'answers' => [
            'comp_1' => ['opt_a'],
            'comp_2' => ['opt_a'],
        ],
    ]);

    $response->assertUnprocessable();
    $response->assertJson(['error' => 'Validation failed']);
});

// ── Attempts ──────────────────────────────────────────────────────────────────

test('authenticated user can see their own attempt history', function () {
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $pbq = PBQ::factory()->published()->create(['slug' => 'attempt-pbq']);
    PBQAttempt::factory()->for($user)->count(2)->create(['pbq_id' => $pbq->id]);

    $response = $this->actingAs($user)->getJson(route('api.pbqs.attempts', $pbq->slug));

    $response->assertOk();
    $response->assertJsonPath('total', 2);
});

test('non-admin user only sees their own attempts', function () {
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $other = User::factory()->create(['is_active' => true]);
    $pbq = PBQ::factory()->published()->create(['slug' => 'shared-pbq']);

    PBQAttempt::factory()->for($user)->create(['pbq_id' => $pbq->id]);
    PBQAttempt::factory()->for($other)->create(['pbq_id' => $pbq->id]);

    $response = $this->actingAs($user)->getJson(route('api.pbqs.attempts', $pbq->slug));

    $response->assertOk();
    $response->assertJsonPath('total', 1);
});

test('admin user can see all attempts for a pbq', function () {
    $admin = User::factory()->create(['is_active' => true]);
    $adminRole = Role::create(['name' => 'admin']);
    $admin->assignRole($adminRole);

    $user = User::factory()->create(['is_active' => true]);
    $pbq = PBQ::factory()->published()->create(['slug' => 'admin-pbq']);

    PBQAttempt::factory()->for($admin)->create(['pbq_id' => $pbq->id]);
    PBQAttempt::factory()->for($user)->create(['pbq_id' => $pbq->id]);

    $response = $this->actingAs($admin)->getJson(route('api.pbqs.attempts', $pbq->slug));

    $response->assertOk();
    $response->assertJsonPath('total', 2);
});

// ── User Attempts ─────────────────────────────────────────────────────────────

test('authenticated user can retrieve all their attempts across pbqs', function () {
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $pbqA = PBQ::factory()->published()->create();
    $pbqB = PBQ::factory()->published()->create();

    PBQAttempt::factory()->for($user)->create(['pbq_id' => $pbqA->id]);
    PBQAttempt::factory()->for($user)->create(['pbq_id' => $pbqB->id]);

    $response = $this->actingAs($user)->getJson(route('api.pbqs.user-attempts'));

    $response->assertOk();
    $response->assertJsonPath('total', 2);
});

test('unauthenticated user cannot retrieve user attempts', function () {
    $response = $this->getJson(route('api.pbqs.user-attempts'));

    $response->assertUnauthorized();
});
