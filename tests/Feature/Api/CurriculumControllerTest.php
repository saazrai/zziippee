<?php

namespace Tests\Feature\Api;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Assessment;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use App\Services\LearnerProficiencyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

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
    $response = $this->getJson('/api/v1/dashboard');

    $response->assertStatus(401);
});

test('enrollments endpoint requires authentication', function () {
    $response = $this->getJson('/api/v1/enrollments');

    $response->assertStatus(401);
});

// ── Dashboard (paid user) ─────────────────────────────────────────────────

test('dashboard returns enrollment data for paid user', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $product = Product::factory()->for($course)->create(['slug' => 'test-product']);

    // Create a paid order with item to grant access
    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/dashboard');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);
});

// ── Enrollments (paid user) ───────────────────────────────────────────────

test('enrollments returns active enrollments with course info', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-2']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/enrollments');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);
});

// ── Course Home (paid user) ───────────────────────────────────────────────

test('courseHome returns course outline for paid user', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-3']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);
});

test('courseHome returns product types ordered by sort_order, excluding inactive ones', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-types']);

    $practiceQuiz = ProductType::factory()->create(['name' => 'Practice Quiz', 'slug' => 'practice-quiz']);
    $studyNotes = ProductType::factory()->create(['name' => 'Study Notes', 'slug' => 'study-notes']);
    $inactive = ProductType::factory()->inactive()->create(['name' => 'Retired Type', 'slug' => 'retired-type']);

    // Attach out of alphabetical order to prove sort_order (not insertion order) wins.
    $product->productTypes()->attach($studyNotes->id, ['sort_order' => 2]);
    $product->productTypes()->attach($practiceQuiz->id, ['sort_order' => 1]);
    $product->productTypes()->attach($inactive->id, ['sort_order' => 3]);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'product' => [
                    'types' => [
                        '*' => ['id', 'name', 'slug'],
                    ],
                ],
            ],
        ]);

    $types = $response->json('data.product.types');
    expect($types)->toHaveCount(2)
        ->and(array_column($types, 'slug'))->toBe(['practice-quiz', 'study-notes'])
        ->and(array_column($types, 'slug'))->not->toContain('retired-type');
});

test('courseHome includes course-level proficiency for the current user', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create();
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-proficiency']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    // Mirrors what PracticeController::saveAnswer does on adaptive completion —
    // recomputeForObjective cascades up to the domain and course scopes too.
    app(LearnerProficiencyService::class)->recomputeForObjective(
        $user->id, $product->id, $objective->id, (string) Str::uuid(), 82.0,
    );

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}");

    $response->assertStatus(200);

    $proficiency = $response->json('data.proficiency');
    expect($proficiency)->toHaveKey("course:{$course->id}")
        ->and($proficiency["course:{$course->id}"]['proficiency_label'])->toBe('Advanced')
        ->and((float) $proficiency["course:{$course->id}"]['proficiency_score'])->toBe(82.0);
});

// ── Domains (paid user) ───────────────────────────────────────────────────

test('domains returns domain list for paid user', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domains = Domain::factory()->count(3)->for($course)->create();
    Objective::factory()->for($domains->first())->create(['name' => 'Test Objective', 'slug' => 'test-objective']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-4']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/domains");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'domains' => [
                    '*' => [
                        'id',
                        'name',
                        'slug',
                        'questions_count',
                        'lessons',
                        'objectives' => [
                            '*' => ['id', 'number', 'code', 'name', 'slug', 'questions_count'],
                        ],
                    ],
                ],
            ],
        ]);

    expect($response->json('data.domains'))->toHaveCount(3);
});

// ── Domain Detail (paid user) ─────────────────────────────────────────────

test('domainDetail returns domain info for paid user', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create(['slug' => 'test-domain']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-5']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/domains/{$domain->id}");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);

    expect($response->json('data.domain.slug'))->toBe('test-domain');
});

test('domainDetail also resolves the domain by slug', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create(['slug' => 'test-domain-by-slug']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-5-slug']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/domains/{$domain->slug}");

    $response->assertStatus(200);
    expect($response->json('data.domain.slug'))->toBe('test-domain-by-slug');
});

// ── Objectives (paid user) ────────────────────────────────────────────────

test('objectives returns objective list for paid user', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    Domain::factory()->for($course)->create();
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-6']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/objectives");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);
});

test('objectives includes per-objective proficiency for the current user', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create(['number' => '1.1']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-obj-proficiency']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    app(LearnerProficiencyService::class)->recomputeForObjective(
        $user->id, $product->id, $objective->id, (string) Str::uuid(), 55.0,
    );

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/objectives");

    $response->assertStatus(200);

    $proficiency = $response->json('data.proficiency');
    expect($proficiency)->toHaveKey("objective:{$objective->id}")
        ->and($proficiency["objective:{$objective->id}"]['proficiency_label'])->toBe('Emerging')
        ->and($proficiency["objective:{$objective->id}"]['proficiency_color']['light']['text'])->toBe('#EF4444')
        ->and($proficiency["objective:{$objective->id}"]['proficiency_color']['dark']['text'])->toBe('#F87171');
});

// ── Objective Detail (paid user) ──────────────────────────────────────────

test('objectiveDetail returns objective info for paid user', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create(['slug' => 'test-domain-obj']);
    $objective = Objective::factory()->for($domain)->create(['slug' => 'test-objective']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-7']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $this->actingAs($user);

    $response = $this->getJson(
        "/api/v1/learn/{$product->slug}/objectives/{$objective->id}"
    );

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
        ]);

    expect($response->json('data.objective.slug'))->toBe('test-objective');
});

test('objectiveDetail also resolves the objective by slug', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create(['slug' => 'test-domain-obj-slug']);
    $objective = Objective::factory()->for($domain)->create(['slug' => 'test-objective-by-slug']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-7-slug']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $this->actingAs($user);

    $response = $this->getJson(
        "/api/v1/learn/{$product->slug}/objectives/{$objective->slug}"
    );

    $response->assertStatus(200);
    expect($response->json('data.objective.slug'))->toBe('test-objective-by-slug');
});

test('objectiveAttempts lists every attempt, newest first, including one still in progress', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create(['slug' => 'test-objective-attempts']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-product-attempts']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $completed = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'completed',
        'score' => 60,
        'total_questions' => 5,
        'metadata' => ['objective_id' => $objective->id],
    ]);
    $completed->newQuery()->where('id', $completed->id)->update(['created_at' => now()->subHour()]);

    $resumable = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'in_progress',
        'total_questions' => 8,
        'metadata' => ['objective_id' => $objective->id],
    ]);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/objectives/{$objective->slug}/attempts");

    $response->assertStatus(200);
    expect($response->json('data.attempts'))->toHaveCount(2)
        ->and($response->json('data.attempts.0.id'))->toBe($resumable->id)
        ->and($response->json('data.attempts.0.can_resume'))->toBeTrue()
        ->and($response->json('data.summary.count'))->toBe(1);
});

// ── Unpaid user (403 JSON with message key) ───────────────────────────────

test('courseHome returns 403 JSON for unpaid user', function () {
    $user = User::factory()->create();
    $product = Product::factory()->for(Course::factory())->create(['slug' => 'unauthorized-product']);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}");

    $response->assertStatus(403)
        ->assertJsonStructure([
            'message',
        ]);
});

test('domains returns 403 JSON for unpaid user', function () {
    $user = User::factory()->create();
    $product = Product::factory()->for(Course::factory())->create(['slug' => 'unauthorized-product-2']);

    $this->actingAs($user);

    $response = $this->getJson("/api/v1/learn/{$product->slug}/domains");

    $response->assertStatus(403)
        ->assertJsonStructure([
            'message',
        ]);
});

// ── Non-existent product (returns 404 after middleware check) ─────────────

test('courseHome returns 404 for non-existent product', function () {
    $user = User::factory()->create();

    // Create paid access to a different product so middleware passes
    $course = Course::factory()->create();
    $otherProduct = Product::factory()->for($course)->create(['slug' => 'other-product']);
    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($otherProduct)->for($order)->create();

    $this->actingAs($user);

    $response = $this->getJson('/api/v1/learn/nonexistent');

    $response->assertStatus(404);
});
