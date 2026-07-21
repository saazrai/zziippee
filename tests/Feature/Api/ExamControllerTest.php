<?php

namespace Tests\Feature\Api;

use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\Domain;
use App\Models\ExamSetting;
use App\Models\ExamType;
use App\Models\Objective;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Question;
use App\Models\QuestionType;
use App\Models\Topic;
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

/** @param  array<string, mixed>  $configuration */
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

/** @param  array<string, mixed>  $overrides */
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

    // Must be a real 409 with state_version in the body — not a 422 that
    // silently drops the payload (ApiResponse::unprocessable() only ever
    // took a message string). Mobile's conflict-resync logic only triggers
    // on 409.
    $response->assertStatus(409);
    expect($response->json('state_version'))->toBe($actualStateVersion);
});

test('submitAnswer does not double-process when an idempotency_key is replayed at the correct state_version', function () {
    $product = Product::factory()->create();
    $examSetting = createExamSetting($product);
    $user = apiExamEnrolledUser($product);

    $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);
    // Question must be reachable from the course via the domain hierarchy
    // the exam engine's selection query actually walks (App\Exam\Engines\
    // LinearPracticeEngine::startAttempt) — a bare course_id column on
    // Question isn't enough, or the engine falls back to a mock question
    // and silently skips scoring/answered_questions bookkeeping.
    $domain = Domain::factory()->for($product->course)->create();
    $objective = Objective::factory()->for($domain)->create();
    Question::factory()->count(5)->create(['status' => 'published'])
        ->each(fn ($question) => $question->objectives()->attach($objective));

    $startResponse = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$examSetting->id}/start");
    $assessmentId = $startResponse->json('data.assessment_id');
    $stateVersion = $startResponse->json('data.state_version');
    $questionId = $startResponse->json('data.question.id');
    $key = (string) Str::uuid();

    $first = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$assessmentId}/submit-answer", [
        'question_id' => $questionId,
        'selected_options' => ['A'],
        'duration' => 30,
        'state_version' => $stateVersion,
        'idempotency_key' => $key,
    ]);
    $first->assertStatus(200);
    $newStateVersion = $first->json('data.state_version');
    expect($newStateVersion)->toBe($stateVersion + 1);

    // Replay the same idempotency_key at the now-current state_version —
    // must be recognized as a duplicate and short-circuited, not
    // reprocessed (which would double-advance current_index/answered_count).
    $replay = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$assessmentId}/submit-answer", [
        'question_id' => $questionId,
        'selected_options' => ['A'],
        'duration' => 30,
        'state_version' => $newStateVersion,
        'idempotency_key' => $key,
    ]);

    $replay->assertStatus(200);
    expect($replay->json('data.duplicate'))->toBeTrue();
    expect($replay->json('data.state_version'))->toBe($newStateVersion);
    expect(Assessment::find($assessmentId)->answered_questions)->toBe(1);
});

test('index, start, and resume return the real resolved exam policy, not a hardcoded empty array', function () {
    $product = Product::factory()->create();
    $examType = createExamType(['policy' => ['allow_skip' => true, 'allow_backtrack' => true]]);
    $examSetting = createExamSetting($product, ['exam_type_id' => $examType->id]);
    $user = apiExamEnrolledUser($product);

    $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);
    Question::factory()->count(50)->create([
        'course_id' => $product->course_id,
        'status' => 'published',
    ]);

    $indexResponse = $this->withToken($user)->getJson("/api/v1/learn/{$product->slug}/exams");
    expect($indexResponse->json('data.policy.allow_skip'))->toBeTrue();
    expect($indexResponse->json('data.policy.allow_backtrack'))->toBeTrue();

    $startResponse = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$examSetting->id}/start");
    expect($startResponse->json('data.policy.allow_skip'))->toBeTrue();

    $assessmentId = $startResponse->json('data.assessment_id');
    $resumeResponse = $this->withToken($user)->getJson("/api/v1/learn/{$product->slug}/exams/{$assessmentId}");
    expect($resumeResponse->json('data.policy.allow_skip'))->toBeTrue();
});

test('submitAnswer force-finalizes an expired exam without requiring a prior resume call', function () {
    $product = Product::factory()->create();
    $examSetting = createExamSetting($product, ['duration_minutes' => 30]);
    $user = apiExamEnrolledUser($product);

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
    $questionId = $startResponse->json('data.question.id');

    // Force the attempt past its wall-clock deadline without ever calling
    // GET /resume, which is the only place the expiry check used to run.
    Assessment::where('id', $assessmentId)->update(['started_at' => now()->subMinutes(31)]);

    $response = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$assessmentId}/submit-answer", [
        'question_id' => $questionId,
        'selected_options' => ['A'],
        'duration' => 30,
        'state_version' => $stateVersion,
        'idempotency_key' => (string) Str::uuid(),
    ]);

    $response->assertStatus(200);
    expect($response->json('data.completed'))->toBeTrue();
    expect(Assessment::find($assessmentId)->status)->toBe('completed');
});

test('submitAnswer enters review-gate instead of finalizing when allow_review_before_submit is enabled', function () {
    $product = Product::factory()->create();
    $examType = createExamType(['policy' => ['allow_review_before_submit' => true]]);
    $examSetting = createExamSetting($product, ['exam_type_id' => $examType->id, 'question_count' => 2]);
    $user = apiExamEnrolledUser($product);

    $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);
    Question::factory()->count(10)->create([
        'course_id' => $product->course_id,
        'status' => 'published',
    ]);

    $startResponse = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$examSetting->id}/start");
    $assessmentId = $startResponse->json('data.assessment_id');
    $totalQuestions = $startResponse->json('data.totalQuestions');
    $stateVersion = $startResponse->json('data.state_version');
    $questionId = $startResponse->json('data.question.id');

    $response = null;
    for ($i = 0; $i < $totalQuestions; $i++) {
        $response = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$assessmentId}/submit-answer", [
            'question_id' => $questionId,
            'selected_options' => ['A'],
            'duration' => 10,
            'state_version' => $stateVersion,
            'idempotency_key' => (string) Str::uuid(),
        ]);
        $stateVersion = $response->json('data.state_version');
        $questionId = $response->json('data.question.id') ?? $questionId;
    }

    $response->assertStatus(200);
    expect($response->json('data.completed'))->toBeFalse();
    expect($response->json('data.review_ready'))->toBeTrue();
    expect(Assessment::find($assessmentId)->status)->toBe('in_progress');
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

// ── Mobile shape compatibility (snake_case & exam_type) ───────────────────

test('exam endpoints return snake_case fields and exam_type object to match mobile expectations', function () {
    $product = Product::factory()->create();
    $examSetting = createExamSetting($product);
    $user = apiExamEnrolledUser($product);

    Question::factory()->count(2)->create([
        'course_id' => $product->course_id,
        'status' => 'published',
    ]);

    // Test index (GET /exams)
    $response = $this->actingAs($user)->getJson("/api/v1/learn/{$product->slug}/exams");
    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'id',
                'exam_type' => ['id', 'name', 'code', 'description'],
                'question_count',
                'duration_minutes',
                'passing_percentage',
                'can_take_exam',
            ],
        ]);

    // Test start (POST /exams/{id}/start)
    $startResponse = $this->actingAs($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$examSetting->id}/start");
    $startResponse->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'assessment_id',
                'current_question_number',
                'total_questions',
                'answered_count',
            ],
        ]);

    $assessmentId = $startResponse->json('data.assessment_id');

    // Test resume (GET /exams/{assessment})
    $resumeResponse = $this->actingAs($user)->getJson("/api/v1/learn/{$product->slug}/exams/{$assessmentId}");
    $resumeResponse->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'assessment_id',
                'current_question_number',
                'total_questions',
                'answered_count',
            ],
        ]);
});

test('pause computes and persists duration_seconds on mobile API attempt', function () {
    $product = Product::factory()->create();
    $examSetting = createExamSetting($product);
    $user = apiExamEnrolledUser($product);

    $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);
    Question::factory()->count(10)->create([
        'course_id' => $product->course_id,
        'status' => 'published',
    ]);

    $startResponse = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$examSetting->id}/start");
    $assessmentId = $startResponse->json('data.assessment_id');
    $stateVersion = $startResponse->json('data.state_version');

    $assessment = Assessment::find($assessmentId);
    $assessment->update(['started_at' => now()->subSeconds(125)]);

    $pauseResponse = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$assessmentId}/pause", [
        'state_version' => $stateVersion,
    ]);

    expect($pauseResponse->status())->toBe(200);
    $assessment->refresh();
    expect((int) $assessment->duration_seconds)->toBeGreaterThanOrEqual(125);
});

test('submitAnswer extends question pool in weighted selection mode on mobile API attempt', function () {
    $product = Product::factory()->create();
    $examSetting = createExamSetting($product);
    $user = apiExamEnrolledUser($product);

    $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $domain = Domain::factory()->create(['course_id' => $product->course_id, 'weight_percentage' => 100]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $type = QuestionType::factory()->create();

    $q1 = Question::query()->create([
        'uuid' => (string) Str::uuid(),
        'hash' => hash('sha256', 'q1-'.Str::random(12)),
        'type_id' => $type->id,
        'content' => 'Question 1',
        'options' => ['A' => 'Opt A', 'B' => 'Opt B'],
        'correct_options' => ['A'],
        'justifications' => ['Because A'],
        'settings' => [],
        'status' => 'published',
    ]);
    $q1->topics()->attach($topic->id);

    $q2 = Question::query()->create([
        'uuid' => (string) Str::uuid(),
        'hash' => hash('sha256', 'q2-'.Str::random(12)),
        'type_id' => $type->id,
        'content' => 'Question 2',
        'options' => ['A' => 'Opt A', 'B' => 'Opt B'],
        'correct_options' => ['A'],
        'justifications' => ['Because A'],
        'settings' => [],
        'status' => 'published',
    ]);
    $q2->topics()->attach($topic->id);

    $assessment = Assessment::query()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'exam_setting_id' => $examSetting->id,
        'type' => 'exam',
        'status' => 'in_progress',
        'state_version' => 0,
        'started_at' => now(),
        'metadata' => [
            'exam_state' => [
                'assessment_id' => '1',
                'exam_setting_id' => (int) $examSetting->id,
                'question_ids' => [$q1->id],
                'current_index' => 0,
                'answers' => [],
                'total_elapsed' => 0,
                'policy' => [],
                'target_question_count' => 2,
                'use_weighted_selection' => true,
                'weighted_domains' => [
                    ['id' => $domain->id, 'weight' => 100],
                ],
                'exam_pool_only' => false,
                'state_version' => 0,
                'idempotency_keys' => [],
            ],
        ],
    ]);
    $assessment->update(['metadata' => ['exam_state' => array_merge($assessment->metadata['exam_state'], ['assessment_id' => (string) $assessment->id])]]);

    $response = $this->withToken($user)->postJson("/api/v1/learn/{$product->slug}/exams/{$assessment->id}/submit-answer", [
        'question_id' => $q1->id,
        'selected_options' => ['A'],
        'duration' => 10,
        'state_version' => 0,
        'idempotency_key' => (string) Str::uuid(),
    ]);

    expect($response->status())->toBe(200);
    $assessment->refresh();
    $stateData = $assessment->metadata['exam_state'] ?? [];
    expect($stateData['question_ids'] ?? [])->toHaveCount(2)
        ->and($stateData['question_ids'][1])->toBe($q2->id);
});

test('results counts a question once per domain even when it maps to multiple topics under that domain', function () {
    $product = Product::factory()->create();
    $user = apiExamEnrolledUser($product);

    $domain = Domain::factory()->create(['course_id' => $product->course_id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topicA = Topic::factory()->create(['objective_id' => $objective->id]);
    $topicB = Topic::factory()->create(['objective_id' => $objective->id]);
    $type = QuestionType::factory()->create();

    $multiTopicQuestion = Question::query()->create([
        'uuid' => (string) Str::uuid(),
        'hash' => hash('sha256', 'multi-'.Str::random(12)),
        'type_id' => $type->id,
        'content' => 'Multi-topic question',
        'options' => ['A' => 'Opt A', 'B' => 'Opt B'],
        'correct_options' => ['A'],
        'justifications' => ['Because A'],
        'settings' => [],
        'status' => 'published',
    ]);
    $multiTopicQuestion->topics()->attach([$topicA->id, $topicB->id]);

    $singleTopicQuestion = Question::query()->create([
        'uuid' => (string) Str::uuid(),
        'hash' => hash('sha256', 'single-'.Str::random(12)),
        'type_id' => $type->id,
        'content' => 'Single-topic question',
        'options' => ['A' => 'Opt A', 'B' => 'Opt B'],
        'correct_options' => ['A'],
        'justifications' => ['Because A'],
        'settings' => [],
        'status' => 'published',
    ]);
    $singleTopicQuestion->topics()->attach($topicA->id);

    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'exam',
        'status' => 'completed',
        'total_questions' => 2,
        'answered_questions' => 2,
        'correct_answers' => 1,
        'score' => 50,
        'started_at' => now(),
        'completed_at' => now(),
        'metadata' => ['question_ids' => [$multiTopicQuestion->id, $singleTopicQuestion->id]],
    ]);

    AssessmentResponse::create([
        'assessment_id' => $assessment->id,
        'questionable_type' => Question::class,
        'questionable_id' => $multiTopicQuestion->id,
        'selected_options' => ['A'],
        'is_correct' => true,
        'answered_at' => now(),
    ]);
    AssessmentResponse::create([
        'assessment_id' => $assessment->id,
        'questionable_type' => Question::class,
        'questionable_id' => $singleTopicQuestion->id,
        'selected_options' => ['B'],
        'is_correct' => false,
        'answered_at' => now(),
    ]);

    $response = $this->actingAs($user)->getJson("/api/v1/learn/{$product->slug}/exams/{$assessment->id}/results");

    $response->assertOk();
    $domains = collect((array) $response->json('data.summary.domains'));
    $entry = $domains->firstWhere('id', $domain->id);

    expect($entry)->not->toBeNull();
    expect($entry['total'])->toBe(2);
    expect($entry['correct'])->toBe(1);
    expect((float) $entry['accuracy'])->toBe(50.0);
});
