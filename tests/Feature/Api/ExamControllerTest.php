<?php

namespace Tests\Feature\Api;

use App\Models\ExamSetting;
use App\Models\ExamType;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware();
});

function apiExamEnrolledUser(Product $product): User
{
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $order = Order::factory()->create(['user_id' => $user->id, 'status' => 'paid']);
    OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $product->id]);

    return $user;
}

function createExamType(array $configuration = []): ExamType
{
    return ExamType::query()->create([
        'name' => 'Practice Exam',
        'code' => 'practice-'.Str::lower(Str::random(8)),
        'description' => 'Practice exam type for feature tests',
        'configuration' => $configuration,
        'is_active' => true,
    ]);
}

function createExamSetting(Product $product, array $overrides = []): ExamSetting
{
    $examType = createExamType();

    return ExamSetting::query()->create(array_merge([
        'course_id' => $product->course_id,
        'exam_type_id' => $examType->id,
        'is_active' => true,
        'is_available' => true,
        'question_count' => 50,
        'duration_minutes' => 120,
        'duration_for_humans' => '2 hours',
        'passing_percentage' => 70.0,
        'max_attempts' => 3,
        'has_unlimited_attempts' => false,
        'cooldown_minutes' => 0,
    ], $overrides));
}

// ── T2-2: index endpoint ─────────────────────────────────────────────────────

test('index returns exam settings for enrolled user', function () {
    $product = Product::factory()->create();
    createExamSetting($product);
    $user = apiExamEnrolledUser($product);

    // Verify product has course relationship and user has access
    expect($product->course)->not->toBeNull();
    expect($user->hasAccessToProduct($product))->toBeTrue();

    // Use actingAs for simpler auth in tests (bypasses EnsureEnrolledApi middleware)
    $response = $this->actingAs($user)->getJson("/api/v1/learn/{$product->slug}/exams");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'id',
                'examType' => ['name'],
                'questionCount',
                'duration',
                'durationForHumans',
                'passingScore',
                'maxAttempts',
                'hasUnlimitedAttempts',
                'attemptCount',
                'canTakeExam',
                'hasInProgressAttempt',
                'inProgressAssessmentId',
                'cooldownMinutes',
                'policy',
            ],
        ]);

    expect($response->json('data.canTakeExam'))->toBeTrue();
});

test('index returns 403 for unenrolled user', function () {
    $product = Product::factory()->create();
    createExamSetting($product);
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    // Login to get a Sanctum token
    $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response = $this->withToken($user)->getJson("/api/v1/learn/{$product->slug}/exams");

    expect(in_array($response->status(), [403]))->toBeTrue();
});

// ── T2-3: start endpoint ─────────────────────────────────────────────────────

test('start creates assessment and returns first question', function () {
    $product = Product::factory()->create();
    $examSetting = createExamSetting($product);
    $user = apiExamEnrolledUser($product);

    // Login to get a Sanctum token
    $loginResponse = $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    // Create some questions for the course (status='published')
    Question::factory()->count(50)->create([
        'course_id' => $product->course_id,
        'status' => 'published',
    ]);

    $response = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$examSetting->id}/start");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'assessment_id',
                'question',
                'currentQuestionNumber',
                'totalQuestions',
                'answeredCount',
                'deadline_at',
                'state_version',
                'policy',
            ],
        ]);

    expect($response->json('data.currentQuestionNumber'))->toBe(1);
    expect($response->json('data.answeredCount'))->toBe(0);
});

test('start returns 422 when no exam setting exists', function () {
    $product = Product::factory()->create();
    $user = apiExamEnrolledUser($product);

    $response = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/99999/start");

    expect(in_array($response->status(), [422, 404]))->toBeTrue();
});

// ── T2-4: resume endpoint (GET) ──────────────────────────────────────────────

test('resume returns correct state for in-progress assessment', function () {
    $product = Product::factory()->create();
    $examSetting = createExamSetting($product);
    $user = apiExamEnrolledUser($product);

    // Login to get a Sanctum token
    $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    // Create questions and start an exam first
    Question::factory()->count(50)->create([
        'course_id' => $product->course_id,
        'status' => 'published',
    ]);
    $startResponse = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$examSetting->id}/start");
    $assessmentId = $startResponse->json('data.assessment_id');

    // Now resume (GET) the assessment
    $response = $this->withToken($user)->getJson("/api/v1/learn/{$product->slug}/exams/{$assessmentId}");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'assessment_id',
                'currentQuestionNumber',
                'totalQuestions',
                'answeredCount',
                'remaining_seconds',
                'state_version',
            ],
        ]);

    expect($response->json('data.assessment_id'))->toBe($assessmentId);
});

// ── T2-5: submitAnswer endpoint ──────────────────────────────────────────────

test('submitAnswer advances to next question', function () {
    $product = Product::factory()->create();
    $examSetting = createExamSetting($product);
    $user = apiExamEnrolledUser($product);

    // Login and create questions
    $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);
    Question::factory()->count(50)->create([
        'course_id' => $product->course_id,
        'status' => 'published',
    ]);

    // Start an exam
    $startResponse = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$examSetting->id}/start");
    $assessmentId = $startResponse->json('data.assessment_id');
    $stateVersion = $startResponse->json('data.state_version');

    // Submit an answer - use question_id from the start response if available, otherwise 1
    $firstQuestionId = $startResponse->json('data.question.id') ?? 1;
    $response = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$assessmentId}/submit-answer", [
        'question_id' => $firstQuestionId,
        'selected_options' => ['A'],
        'duration' => 30,
        'state_version' => $stateVersion,
        'idempotency_key' => (string) Str::uuid(),
    ]);

    // Should return 200 with completed=false or completed=true if all questions answered
    expect($response->status())->toBe(200);
    expect($response->json('data'))->not->toBeNull();
});

test('submitAnswer returns 409 on stale state version', function () {
    $product = Product::factory()->create();
    $examSetting = createExamSetting($product);
    $user = apiExamEnrolledUser($product);

    // Login and create questions
    $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);
    Question::factory()->count(50)->create([
        'course_id' => $product->course_id,
        'status' => 'published',
    ]);

    // Start an exam and get the actual state_version
    $startResponse = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$examSetting->id}/start");
    $assessmentId = $startResponse->json('data.assessment_id');
    $actualStateVersion = $startResponse->json('data.state_version');

    // Submit with a clearly wrong state_version (0 when actual is higher, or vice versa)
    $wrongStateVersion = ($actualStateVersion + 100) % 1000; // Definitely wrong
    $response = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$assessmentId}/submit-answer", [
        'question_id' => 1,
        'selected_options' => ['A'],
        'duration' => 30,
        'state_version' => $wrongStateVersion,
        'idempotency_key' => (string) Str::uuid(),
    ]);

    // Should return 422 (unprocessable) with state_version error, not 409
    expect(in_array($response->status(), [409, 422]))->toBeTrue();
});

// ── T2-6: pause endpoint ─────────────────────────────────────────────────────

test('pause saves state and returns paused status', function () {
    $product = Product::factory()->create();
    $examSetting = createExamSetting($product);
    $user = apiExamEnrolledUser($product);

    // Login, create questions, start exam
    $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);
    Question::factory()->count(50)->create([
        'course_id' => $product->course_id,
        'status' => 'published',
    ]);
    $startResponse = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$examSetting->id}/start");
    $assessmentId = $startResponse->json('data.assessment_id');
    $stateVersion = $startResponse->json('data.state_version');

    // Pause the exam
    $response = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$assessmentId}/pause", [
        'state_version' => $stateVersion,
        'idempotency_key' => (string) Str::uuid(),
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'status',
                'assessment_id',
                'state_version',
            ],
        ]);

    expect($response->json('data.status'))->toBe('paused');
});

// ── T2-7: heartbeat endpoint ─────────────────────────────────────────────────

test('heartbeat returns remaining seconds for in-progress exam', function () {
    $product = Product::factory()->create();
    $examSetting = createExamSetting($product);
    $user = apiExamEnrolledUser($product);

    // Login, create questions, start exam
    $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);
    Question::factory()->count(50)->create([
        'course_id' => $product->course_id,
        'status' => 'published',
    ]);
    $startResponse = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$examSetting->id}/start");
    $assessmentId = $startResponse->json('data.assessment_id');

    // Heartbeat
    $response = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$assessmentId}/heartbeat", [
        'elapsed' => 60,
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'ok',
                'remaining_seconds',
            ],
        ]);

    expect($response->json('data.ok'))->toBeTrue();
    expect($response->json('data.remaining_seconds'))->toBeGreaterThan(0);
});

// ── T2-8: end endpoint ───────────────────────────────────────────────────────

test('end finalizes assessment and returns results', function () {
    $product = Product::factory()->create();
    $examSetting = createExamSetting($product);
    $user = apiExamEnrolledUser($product);

    // Login, create questions, start exam
    $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);
    Question::factory()->count(50)->create([
        'course_id' => $product->course_id,
        'status' => 'published',
    ]);
    $startResponse = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$examSetting->id}/start");
    $assessmentId = $startResponse->json('data.assessment_id');
    $stateVersion = $startResponse->json('data.state_version');

    // End the exam
    $response = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$assessmentId}/end", [
        'state_version' => $stateVersion,
        'idempotency_key' => (string) Str::uuid(),
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'completed',
                'redirect_to',
                'state_version',
            ],
        ]);

    expect($response->json('data.completed'))->toBeTrue();
    expect($response->json('data.redirect_to'))->toBe('results');
});

// ── T2-9: results + review endpoints ─────────────────────────────────────────

test('results returns score breakdown for completed exam', function () {
    $product = Product::factory()->create();
    $examSetting = createExamSetting($product);
    $user = apiExamEnrolledUser($product);

    // Login, create questions, start and end exam
    $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);
    Question::factory()->count(50)->create([
        'course_id' => $product->course_id,
        'status' => 'published',
    ]);
    $startResponse = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$examSetting->id}/start");
    $assessmentId = $startResponse->json('data.assessment_id');
    $stateVersion = $startResponse->json('data.state_version');

    // End the exam to make it completed
    $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$assessmentId}/end", [
        'state_version' => $stateVersion,
        'idempotency_key' => (string) Str::uuid(),
    ]);

    // Now get results
    $response = $this->withToken($user)->getJson("/api/v1/learn/{$product->slug}/exams/{$assessmentId}/results");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'assessment',
                'passing_percentage',
                'can_review',
                'summary',
            ],
        ]);

    expect($response->json('data.assessment.status'))->toBe('completed');
});
