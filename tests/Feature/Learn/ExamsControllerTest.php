<?php

namespace Tests\Feature\Learn;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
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
use Inertia\Testing\AssertableInertia;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
});

function examEnrolledUser(Product $product): User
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

/** @param  array<string, mixed>  $examTypeConfiguration */
function createExamSettingForProduct(Product $product, int $questionCount = 100, array $examTypeConfiguration = []): ExamSetting
{
    return ExamSetting::query()->create([
        'course_id' => $product->course_id,
        'exam_type_id' => createExamType($examTypeConfiguration)->id,
        'question_count' => $questionCount,
        'duration_minutes' => 60,
        'passing_percentage' => 70,
        'max_attempts' => 3,
        'cooldown_minutes' => 0,
        'randomize_questions' => true,
        'randomize_answers' => true,
        'show_results' => true,
        'show_correct_answers' => false,
        'allow_review' => true,
        'is_active' => true,
    ]);
}

function createPublishedQuestionForTopic(Topic $topic, string $suffix): Question
{
    $type = QuestionType::factory()->create();

    $question = Question::query()->create([
        'uuid' => (string) Str::uuid(),
        'hash' => hash('sha256', "q-{$suffix}-".Str::random(12)),
        'type_id' => $type->id,
        'content' => "Question {$suffix}",
        'options' => ['A' => 'Option A', 'B' => 'Option B'],
        'correct_options' => ['A'],
        'justifications' => ['Because A is correct'],
        'settings' => [],
        'status' => 'published',
    ]);

    $question->topics()->attach($topic->id);

    return $question;
}

test('guest is redirected to login when visiting exams index', function () {
    $product = Product::factory()->create();

    $response = $this->get(route('learn.exams.index', $product->slug));

    $response->assertRedirect(route('login'));
});

test('unenrolled user cannot access exams index', function () {
    $product = Product::factory()->create();
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    $response = $this->actingAs($user)->get(route('learn.exams.index', $product->slug));

    $response->assertRedirect();
    $response->assertSessionHas('error');
});

test('enrolled user can access exams index', function () {
    $product = Product::factory()->create();
    $user = examEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.exams.index', $product->slug));

    $response->assertOk();
});

test('exams index returns correct inertia component and props', function () {
    $product = Product::factory()->create();
    $user = examEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.exams.index', $product->slug));

    $response->assertInertia(fn ($page) => $page
        ->component('learn/exams/Index')
        ->has('product.id')
        ->has('product.name')
        ->has('product.slug')
        ->has('course.id')
        ->has('course.name')
        ->has('course.code')
        ->has('examSettings')
        ->has('userExams')
    );
});

test('attempts page returns full history unlike the capped index list', function () {
    $product = Product::factory()->create();
    $user = examEnrolledUser($product);

    $attemptIds = [];
    for ($i = 0; $i < 12; $i++) {
        $assessment = createAssessmentAt([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'type' => 'exam',
            'status' => 'completed',
            'total_questions' => 10,
            'answered_questions' => 10,
            'correct_answers' => 7,
            'score' => 70,
            'started_at' => now()->subDays(12 - $i),
            'completed_at' => now()->subDays(12 - $i),
        ], now()->subDays(12 - $i));
        $attemptIds[] = $assessment->id;
    }

    $indexResponse = $this->actingAs($user)->get(route('learn.exams.index', $product->slug));
    $indexResponse->assertInertia(fn ($page) => $page->has('userExams', 10));

    $attemptsResponse = $this->get(route('learn.exams.attempts', $product->slug));

    $attemptsResponse->assertOk();
    $attemptsResponse->assertInertia(fn ($page) => $page
        ->component('learn/exams/Attempts')
        ->has('attempts', 12)
        ->where('attempts.0.id', end($attemptIds))
        ->has('historicalSummary')
    );
});

test('exam settings defaults to can take exam true', function () {
    $product = Product::factory()->create();
    $user = examEnrolledUser($product);
    createExamSettingForProduct($product);

    $response = $this->actingAs($user)->get(route('learn.exams.index', $product->slug));

    $response->assertInertia(fn ($page) => $page
        ->where('examSettings.canTakeExam', true)
        ->where('examSettings.cooldownEndsAt', null)
    );
});

test('submit answer rejects empty selection when skip is disabled by exam policy', function () {
    $product = Product::factory()->create();
    $user = examEnrolledUser($product);
    $examSetting = createExamSettingForProduct($product, 1, [
        'navigation_allowed' => false,
        'allow_backtrack' => false,
        'can_review_skip_questions' => false,
        'show_question_palette' => false,
    ]);

    $domain = Domain::factory()->create(['course_id' => $product->course_id, 'weight_percentage' => 100]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $question = createPublishedQuestionForTopic($topic, 'skip-disabled');

    $this->actingAs($user)->post(route('learn.exams.start', [$product->slug, $examSetting->id]));
    $state = session("learn_exam_state_{$product->id}");

    $response = $this->actingAs($user)->postJson(route('exam.submitAnswer', [$product->slug, $state['assessment_id']]), [
        'response_id' => 1,
        'question_id' => $question->id,
        'selected_options' => [],
        'duration' => 5,
        'state_version' => 0,
        'idempotency_key' => 'skip-disabled-1',
    ]);

    $response->assertStatus(422)
        ->assertJsonPath('message', 'Skipping questions is disabled for this exam type.');
});

test('submit answer accepts empty selection when skip is enabled by exam policy', function () {
    $product = Product::factory()->create();
    $user = examEnrolledUser($product);
    $examSetting = createExamSettingForProduct($product, 1, [
        'navigation_allowed' => true,
        'allow_backtrack' => true,
        'can_review_skip_questions' => true,
        'show_question_palette' => true,
    ]);

    $domain = Domain::factory()->create(['course_id' => $product->course_id, 'weight_percentage' => 100]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $question = createPublishedQuestionForTopic($topic, 'skip-enabled');

    $this->actingAs($user)->post(route('learn.exams.start', [$product->slug, $examSetting->id]));
    $state = session("learn_exam_state_{$product->id}");

    $response = $this->actingAs($user)->postJson(route('exam.submitAnswer', [$product->slug, $state['assessment_id']]), [
        'response_id' => 1,
        'question_id' => $question->id,
        'selected_options' => [],
        'duration' => 5,
        'state_version' => 0,
        'idempotency_key' => 'skip-enabled-1',
    ]);

    $response->assertOk()
        ->assertJsonPath('completed', false)
        ->assertJsonPath('review_ready', true);
});

test('weighted mode picks next question from weighted domain when question count is 100 or below', function () {
    $product = Product::factory()->create();
    $user = examEnrolledUser($product);
    $examSetting = createExamSettingForProduct($product, 100);

    $weightedDomain = Domain::factory()->create([
        'course_id' => $product->course_id,
        'weight_percentage' => 100,
    ]);
    $objective = Objective::factory()->create(['domain_id' => $weightedDomain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $question = createPublishedQuestionForTopic($topic, 'weighted-domain');

    $this->actingAs($user)->post(route('learn.exams.start', [$product->slug, $examSetting->id]))
        ->assertRedirect(route('learn.exams.take', $product->slug));

    $state = session("learn_exam_state_{$product->id}");
    expect($state)->not->toBeNull();
    expect($state['use_weighted_selection'])->toBeTrue();
    expect($state['target_question_count'])->toBe(1);
    expect($state['question_ids'])->toHaveCount(1);
    expect($state['question_ids'][0])->toBe($question->id);
});

test('weighted mode falls back to any course question when weighted domain has none and question count is 100 or below', function () {
    $product = Product::factory()->create();
    $user = examEnrolledUser($product);
    $examSetting = createExamSettingForProduct($product, 100);

    Domain::factory()->create([
        'course_id' => $product->course_id,
        'weight_percentage' => 100,
    ]);

    $fallbackDomain = Domain::factory()->create([
        'course_id' => $product->course_id,
        'weight_percentage' => 0,
    ]);
    $fallbackObjective = Objective::factory()->create(['domain_id' => $fallbackDomain->id]);
    $fallbackTopic = Topic::factory()->create(['objective_id' => $fallbackObjective->id]);
    $fallbackQuestion = createPublishedQuestionForTopic($fallbackTopic, 'fallback');

    $this->actingAs($user)->post(route('learn.exams.start', [$product->slug, $examSetting->id]))
        ->assertRedirect(route('learn.exams.take', $product->slug));

    $state = session("learn_exam_state_{$product->id}");
    expect($state)->not->toBeNull();
    expect($state['use_weighted_selection'])->toBeTrue();
    expect($state['question_ids'])->toHaveCount(1);
    expect($state['question_ids'][0])->toBe($fallbackQuestion->id);
});

test('weighted mode is not used when question count is above 100', function () {
    $product = Product::factory()->create();
    $user = examEnrolledUser($product);
    $examSetting = createExamSettingForProduct($product, 101);

    $domain = Domain::factory()->create([
        'course_id' => $product->course_id,
        'weight_percentage' => 100,
    ]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    createPublishedQuestionForTopic($topic, 'q1');
    createPublishedQuestionForTopic($topic, 'q2');

    $this->actingAs($user)->post(route('learn.exams.start', [$product->slug, $examSetting->id]))
        ->assertRedirect(route('learn.exams.take', $product->slug));

    $state = session("learn_exam_state_{$product->id}");
    expect($state)->not->toBeNull();
    expect($state['use_weighted_selection'])->toBeFalse();
    expect($state['question_ids'])->toHaveCount(2);
});

test('weighted mode allocates approximate per-domain counts from total questions', function () {
    $product = Product::factory()->create();
    $user = examEnrolledUser($product);
    $examSetting = createExamSettingForProduct($product, 25);

    $domainA = Domain::factory()->create([
        'course_id' => $product->course_id,
        'weight_percentage' => 60,
    ]);
    $domainB = Domain::factory()->create([
        'course_id' => $product->course_id,
        'weight_percentage' => 40,
    ]);
    $objectiveA = Objective::factory()->create(['domain_id' => $domainA->id]);
    $objectiveB = Objective::factory()->create(['domain_id' => $domainB->id]);
    $topicA = Topic::factory()->create(['objective_id' => $objectiveA->id]);
    $topicB = Topic::factory()->create(['objective_id' => $objectiveB->id]);

    for ($i = 1; $i <= 30; $i++) {
        createPublishedQuestionForTopic($topicA, "a-{$i}");
        createPublishedQuestionForTopic($topicB, "b-{$i}");
    }

    $this->actingAs($user)->post(route('learn.exams.start', [$product->slug, $examSetting->id]))
        ->assertRedirect(route('learn.exams.take', $product->slug));

    $state = session("learn_exam_state_{$product->id}");
    expect($state)->not->toBeNull();
    expect($state['use_weighted_selection'])->toBeTrue();
    expect($state['question_ids'])->toHaveCount(25);

    $domainCounts = ['a' => 0, 'b' => 0];
    foreach ($state['question_ids'] as $questionId) {
        $question = Question::query()->with('topics.objective')->find($questionId);
        $domainId = $question?->topics->first()?->objective?->domain_id;
        if ($domainId === $domainA->id) {
            $domainCounts['a']++;
        } elseif ($domainId === $domainB->id) {
            $domainCounts['b']++;
        }
    }

    // 25 questions with 60/40 weights => 15 and 10 by largest-remainder allocation.
    expect($domainCounts['a'])->toBe(15);
    expect($domainCounts['b'])->toBe(10);
});

test('results counts a question once per domain even when it maps to multiple topics under that domain', function () {
    $product = Product::factory()->create();
    $user = examEnrolledUser($product);
    $course = $product->course;

    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create();
    $topicA = Topic::factory()->for($objective)->create();
    $topicB = Topic::factory()->for($objective)->create();

    // Multi-topic question: attached to both topics under the same objective/domain.
    $multiTopicQuestion = createPublishedQuestionForTopic($topicA, 'multi');
    $multiTopicQuestion->topics()->attach($topicB->id);

    $singleTopicQuestion = createPublishedQuestionForTopic($topicA, 'single');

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

    $response = $this->actingAs($user)->get(route('learn.exams.results', [$product->slug, $assessment->id]));

    $response->assertOk();
    $response->assertInertia(function (AssertableInertia $page) use ($domain) {
        $page->component('learn/exams/Report');
        $domains = collect((array) $page->toArray()['props']['summary']['domains']['performance']);
        $entry = $domains->firstWhere('id', $domain->id);
        expect($entry)->not->toBeNull();
        expect($entry['total'])->toBe(2);
        expect($entry['correct'])->toBe(1);
        expect((float) $entry['accuracy'])->toBe(50.0);
    });
});
