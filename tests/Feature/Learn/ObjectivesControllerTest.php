<?php

namespace Tests\Feature\Learn;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Assessment;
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
