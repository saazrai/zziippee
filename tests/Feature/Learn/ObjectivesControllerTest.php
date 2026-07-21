<?php

namespace Tests\Feature\Learn;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\Course;
use App\Models\DifficultyLevel;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
});

test('quiz page for adaptive assessment does not leak correct_options or justifications', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create(['slug' => 'obj-slug-1']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-web-leak-1']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $difficulty = DifficultyLevel::factory()->create(['difficulty_score' => 3]);
    $question = Question::factory()->create([
        'correct_options' => ['A'],
        'justifications' => ['A' => 'Because A is right.'],
        'difficulty_id' => $difficulty->id,
    ]);
    $question->objectives()->attach($objective);

    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'in_progress',
        'total_questions' => 10,
        'answered_questions' => 0,
        'correct_answers' => 0,
        'started_at' => now(),
        'metadata' => [
            'objective_id' => $objective->id,
            'adaptive' => true,
            'current_question_id' => $question->id,
            'question_ids' => [],
            'max_questions' => 10,
            'min_questions' => 5,
        ],
    ]);

    $this->actingAs($user);

    $response = $this->get(route('learn.objectives.test.quiz', [$product->slug, $objective->slug, $assessment->id]));

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('learn/objectives/Quiz')
        ->has('question')
        ->missing('question.correct_options')
        ->missing('question.justifications')
    );
});

test('saveAnswer for adaptive assessment does not leak correct_options or justifications on next_question', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create(['slug' => 'obj-slug-2']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-web-leak-2']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $difficulty = DifficultyLevel::factory()->create(['difficulty_score' => 3]);
    $currentQuestion = Question::factory()->create(['correct_options' => ['A'], 'difficulty_id' => $difficulty->id]);
    $currentQuestion->objectives()->attach($objective);

    $nextQuestion = Question::factory()->create([
        'correct_options' => ['B'],
        'justifications' => ['B' => 'Because B is right.'],
        'difficulty_id' => $difficulty->id,
    ]);
    $nextQuestion->objectives()->attach($objective);

    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'in_progress',
        'total_questions' => 10,
        'answered_questions' => 0,
        'correct_answers' => 0,
        'started_at' => now(),
        'metadata' => [
            'objective_id' => $objective->id,
            'adaptive' => true,
            'current_question_id' => $currentQuestion->id,
            'question_ids' => [],
            'current_difficulty' => 3,
            'difficulty_history' => [],
            'result_history' => [],
            'max_questions' => 10,
            'min_questions' => 5,
        ],
    ]);

    $this->actingAs($user);

    $response = $this->postJson(route('learn.objectives.test.answer', [$product->slug, $objective->slug, $assessment->id]), [
        'question_id' => $currentQuestion->id,
        'selected_options' => ['A'],
    ]);

    $response->assertOk();
    $response->assertJsonMissingPath('next_question.correct_options')
        ->assertJsonMissingPath('next_question.justifications');
});

test('saveAnswer reveals correct_options and justifications for the just-answered adaptive question', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create(['slug' => 'obj-slug-3']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-web-reveal-1']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $difficulty = DifficultyLevel::factory()->create(['difficulty_score' => 3]);
    $currentQuestion = Question::factory()->create([
        'options' => ['A', 'B'],
        'correct_options' => ['A'],
        'justifications' => ['A' => 'Because A is right.', 'B' => 'B is wrong because...'],
        'difficulty_id' => $difficulty->id,
    ]);
    $currentQuestion->objectives()->attach($objective);

    // A second question in the same objective so AdaptivePracticeService has
    // something to advance to instead of finishing the session immediately.
    $nextQuestionSource = Question::factory()->create(['correct_options' => ['C']]);
    $nextQuestionSource->objectives()->attach($objective);

    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'in_progress',
        'total_questions' => 10,
        'answered_questions' => 0,
        'correct_answers' => 0,
        'started_at' => now(),
        'metadata' => [
            'objective_id' => $objective->id,
            'adaptive' => true,
            'current_question_id' => $currentQuestion->id,
            'question_ids' => [],
            'current_difficulty' => 3,
            'difficulty_history' => [],
            'result_history' => [],
            'max_questions' => 10,
            'min_questions' => 5,
        ],
    ]);

    $this->actingAs($user);

    $response = $this->postJson(route('learn.objectives.test.answer', [$product->slug, $objective->slug, $assessment->id]), [
        'question_id' => $currentQuestion->id,
        'selected_options' => ['A'],
    ]);

    $response->assertOk()
        ->assertJsonPath('is_done', false)
        ->assertJsonPath('correct_options', ['A'])
        ->assertJsonCount(2, 'justifications');
});

test('saveAnswer reveals correct_options and justifications for the final adaptive question too', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create(['slug' => 'obj-slug-4']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-web-reveal-final']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $difficulty = DifficultyLevel::factory()->create(['difficulty_score' => 3]);
    $currentQuestion = Question::factory()->create([
        'options' => ['A', 'B'],
        'correct_options' => ['A'],
        'justifications' => ['A' => 'Because A is right.', 'B' => 'B is wrong because...'],
        'difficulty_id' => $difficulty->id,
    ]);
    $currentQuestion->objectives()->attach($objective);

    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'in_progress',
        'total_questions' => 1,
        'answered_questions' => 0,
        'correct_answers' => 0,
        'started_at' => now(),
        'metadata' => [
            'objective_id' => $objective->id,
            'adaptive' => true,
            'current_question_id' => $currentQuestion->id,
            'question_ids' => [],
            'current_difficulty' => 3,
            'difficulty_history' => [],
            'result_history' => [],
            'max_questions' => 1,
            'min_questions' => 1,
        ],
    ]);

    $this->actingAs($user);

    $response = $this->postJson(route('learn.objectives.test.answer', [$product->slug, $objective->slug, $assessment->id]), [
        'question_id' => $currentQuestion->id,
        'selected_options' => ['A'],
    ]);

    $response->assertOk()
        ->assertJsonPath('is_done', true)
        ->assertJsonPath('correct_options', ['A'])
        ->assertJsonCount(2, 'justifications');
});

test('attempts page lists every attempt for the objective newest first with summary stats', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create(['slug' => 'obj-attempts-1']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-attempts-1']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $baseAttempt = [
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'answered_questions' => 10,
        'correct_answers' => 0,
        'metadata' => ['objective_id' => $objective->id, 'question_ids' => []],
    ];

    $oldest = createAssessmentAt($baseAttempt + [
        'status' => 'completed',
        'total_questions' => 10,
        'score' => 60,
        'started_at' => now()->subDays(3),
        'completed_at' => now()->subDays(3),
    ], now()->subDays(3));
    $middle = createAssessmentAt($baseAttempt + [
        'status' => 'completed',
        'total_questions' => 10,
        'score' => 80,
        'started_at' => now()->subDays(2),
        'completed_at' => now()->subDays(2),
    ], now()->subDays(2));
    $newestCompleted = createAssessmentAt($baseAttempt + [
        'status' => 'completed',
        'total_questions' => 10,
        'score' => 90,
        'started_at' => now()->subDay(),
        'completed_at' => now()->subDay(),
    ], now()->subDay());
    $inProgress = createAssessmentAt($baseAttempt + [
        'status' => 'in_progress',
        'total_questions' => 10,
        'score' => null,
        'started_at' => now(),
    ], now());

    $this->actingAs($user);

    $response = $this->get(route('learn.objectives.test.attempts', [$product->slug, $objective->slug]));

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('learn/objectives/Attempts')
        ->has('attempts', 4)
        ->where('attempts.0.id', $inProgress->id)
        ->where('attempts.0.can_resume', true)
        ->where('attempts.1.id', $newestCompleted->id)
        ->where('attempts.2.id', $middle->id)
        ->where('attempts.3.id', $oldest->id)
        ->where('summary.count', 3)
        ->where('summary.bestScore', fn ($score) => (float) $score === 90.0)
        ->where('summary.latestScore', fn ($score) => (float) $score === 90.0)
        ->where('summary.averageScore', 76.7)
        ->where('summary.hasPrevious', true)
    );
});

test('attempts page does not leak another users assessments for the same objective', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create(['slug' => 'obj-attempts-2']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-attempts-2']);

    $owner = User::factory()->create();
    $order = Order::factory()->paid()->create(['user_id' => $owner->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $otherUser = User::factory()->create();
    Assessment::create([
        'user_id' => $otherUser->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'completed',
        'total_questions' => 10,
        'answered_questions' => 10,
        'correct_answers' => 10,
        'score' => 100,
        'started_at' => now(),
        'completed_at' => now(),
        'metadata' => ['objective_id' => $objective->id, 'question_ids' => []],
    ]);

    $this->actingAs($owner);

    $response = $this->get(route('learn.objectives.test.attempts', [$product->slug, $objective->slug]));

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('learn/objectives/Attempts')
        ->has('attempts', 0)
        ->where('summary.count', 0)
        ->where('summary.hasPrevious', false)
    );
});

test('saveAnswer returns a score-derived proficiency band when the adaptive assessment completes', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create(['slug' => 'obj-slug-complete']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-web-complete']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $difficulty = DifficultyLevel::factory()->create(['difficulty_score' => 3]);
    $question = Question::factory()->create(['correct_options' => ['A'], 'difficulty_id' => $difficulty->id]);
    $question->objectives()->attach($objective);

    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'in_progress',
        'total_questions' => 1,
        'answered_questions' => 0,
        'correct_answers' => 0,
        'started_at' => now(),
        'metadata' => [
            'objective_id' => $objective->id,
            'adaptive' => true,
            'current_question_id' => $question->id,
            'question_ids' => [],
            'current_difficulty' => 3,
            'difficulty_history' => [],
            'result_history' => [],
            'max_questions' => 1,
            'min_questions' => 1,
        ],
    ]);

    $this->actingAs($user);

    $response = $this->postJson(route('learn.objectives.test.answer', [$product->slug, $objective->slug, $assessment->id]), [
        'question_id' => $question->id,
        'selected_options' => ['A'],
    ]);

    $response->assertOk()
        ->assertJsonPath('is_done', true)
        ->assertJsonPath('proficiency.level', 6)
        ->assertJsonPath('proficiency.label', 'Expert');
});

test('review page shows the score-derived proficiency band and question review rows for a completed adaptive assessment', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create(['slug' => 'obj-slug-review']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-web-review']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $question = Question::factory()->create([
        'options' => ['A', 'B'],
        'correct_options' => ['A'],
        'justifications' => ['A' => 'Because A is right.', 'B' => 'B is wrong.'],
    ]);
    $question->objectives()->attach($objective);

    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'completed',
        'total_questions' => 1,
        'answered_questions' => 1,
        'correct_answers' => 1,
        'score' => 100,
        'started_at' => now(),
        'completed_at' => now(),
        'metadata' => [
            'objective_id' => $objective->id,
            'adaptive' => true,
            'question_ids' => [$question->id],
            'difficulty_history' => [3],
            'result_history' => [true],
        ],
    ]);

    AssessmentResponse::create([
        'assessment_id' => $assessment->id,
        'questionable_type' => Question::class,
        'questionable_id' => $question->id,
        'selected_options' => ['A'],
        'is_correct' => true,
        'answered_at' => now(),
    ]);

    $this->actingAs($user);

    $response = $this->get(route('learn.objectives.test.review', [$product->slug, $objective->slug, $assessment->id]));

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('learn/objectives/Review')
        ->where('assessment.proficiency_level', 6)
        ->where('assessment.proficiency_label', 'Expert')
        ->where('assessment.proficiency_color.light.text', '#2563EB')
        ->where('assessment.proficiency_color.dark.text', '#60A5FA')
        ->has('questions', 1)
        ->where('questions.0.id', $question->id)
        ->where('questions.0.correct_options', ['A'])
        ->where('questions.0.is_correct', true)
        ->where('questions.0.answered', true)
    );
});

test('submit grades every answer against correct_options and finalizes the assessment score', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create(['slug' => 'obj-slug-submit']);
    $product = Product::factory()->for($course)->create(['slug' => 'test-web-submit']);

    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    OrderItem::factory()->for($product)->for($order)->create();

    $correctQuestion = Question::factory()->create(['correct_options' => ['A']]);
    $wrongQuestion = Question::factory()->create(['correct_options' => ['B']]);

    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'in_progress',
        'total_questions' => 2,
        'answered_questions' => 0,
        'correct_answers' => 0,
        'started_at' => now(),
        'metadata' => ['objective_id' => $objective->id, 'question_ids' => [$correctQuestion->id, $wrongQuestion->id]],
    ]);

    $this->actingAs($user);

    $response = $this->post(route('learn.objectives.test.submit', [$product->slug, $objective->slug, $assessment->id]), [
        'answers' => [
            ['question_id' => $correctQuestion->id, 'selected_options' => ['A']],
            ['question_id' => $wrongQuestion->id, 'selected_options' => ['A']],
        ],
    ]);

    $response->assertRedirect(route('learn.objectives.test.review', [$product->slug, $objective->slug, $assessment->id]));

    $assessment->refresh();
    expect($assessment->status)->toBe('completed');
    expect($assessment->answered_questions)->toBe(2);
    expect($assessment->correct_answers)->toBe(1);
    expect((float) $assessment->score)->toBe(50.0);
    expect($assessment->completed_at)->not->toBeNull();
});
