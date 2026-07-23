<?php

use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\Concept;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Product;
use App\Models\Question;
use App\Models\Topic;
use App\Models\User;
use App\Services\ConceptMasteryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

/** @return array{objective: Objective, topic: Topic, conceptA: Concept, conceptB: Concept} */
function setupObjectiveWithTwoConcepts(): array
{
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create();
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $conceptA = Concept::factory()->create();
    $conceptB = Concept::factory()->create();
    $topic->concepts()->attach([$conceptA->id, $conceptB->id]);

    return compact('objective', 'topic', 'conceptA', 'conceptB');
}

function recordSessionResponse(User $user, Product $product, Objective $objective, Question $question, bool $isCorrect, Carbon $answeredAt): void
{
    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'completed',
        'total_questions' => 1,
        'answered_questions' => 1,
        'correct_answers' => $isCorrect ? 1 : 0,
        'started_at' => $answeredAt,
        'completed_at' => $answeredAt,
        'metadata' => ['objective_id' => $objective->id, 'question_ids' => [$question->id]],
    ]);

    AssessmentResponse::create([
        'assessment_id' => $assessment->id,
        'questionable_type' => Question::class,
        'questionable_id' => $question->id,
        'selected_options' => ['A'],
        'is_correct' => $isCorrect,
        'answered_at' => $answeredAt,
    ]);
}

test('weaknessScoresForUser ranks a concept missed across two sessions higher than one answered correctly', function () {
    ['objective' => $objective, 'conceptA' => $conceptA, 'conceptB' => $conceptB] = setupObjectiveWithTwoConcepts();
    $user = User::factory()->create();
    $product = Product::factory()->create();

    $questionA = Question::factory()->create();
    $questionA->concepts()->attach($conceptA->id);
    $questionB = Question::factory()->create();
    $questionB->concepts()->attach($conceptB->id);

    // Concept A: missed in two separate past sessions.
    recordSessionResponse($user, $product, $objective, $questionA, false, now()->subDays(3));
    recordSessionResponse($user, $product, $objective, $questionA, false, now()->subDay());

    // Concept B: answered correctly in two separate past sessions.
    recordSessionResponse($user, $product, $objective, $questionB, true, now()->subDays(3));
    recordSessionResponse($user, $product, $objective, $questionB, true, now()->subDay());

    $scores = app(ConceptMasteryService::class)->weaknessScoresForUser($user->id, $objective->id);

    expect($scores[$conceptA->id])->toBeGreaterThan($scores[$conceptB->id]);
});

test('weaknessScoresForUser gives an unseen concept the cold-start neutral score', function () {
    ['objective' => $objective, 'conceptA' => $conceptA] = setupObjectiveWithTwoConcepts();
    $user = User::factory()->create();

    $scores = app(ConceptMasteryService::class)->weaknessScoresForUser($user->id, $objective->id);

    expect(round($scores[$conceptA->id], 6))->toBe(0.3);
});

test('weaknessScoresForUser ignores presented-but-unanswered response rows', function () {
    ['objective' => $objective, 'conceptA' => $conceptA] = setupObjectiveWithTwoConcepts();
    $user = User::factory()->create();
    $product = Product::factory()->create();

    $questionA = Question::factory()->create();
    $questionA->concepts()->attach($conceptA->id);

    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'in_progress',
        'total_questions' => 1,
        'answered_questions' => 0,
        'correct_answers' => 0,
        'started_at' => now(),
        'metadata' => ['objective_id' => $objective->id, 'question_ids' => []],
    ]);

    // Presented but never answered: is_correct defaults to false, answered_at stays null.
    AssessmentResponse::create([
        'assessment_id' => $assessment->id,
        'questionable_type' => Question::class,
        'questionable_id' => $questionA->id,
        'started_at' => now(),
    ]);

    $scores = app(ConceptMasteryService::class)->weaknessScoresForUser($user->id, $objective->id);

    // Must still read as cold-start (unseen), not as a wrong attempt.
    expect(round($scores[$conceptA->id], 6))->toBe(0.3);
});

test('weaknessScoresForUser only scores concepts mapped to the given objective', function () {
    ['objective' => $objective, 'conceptA' => $conceptA] = setupObjectiveWithTwoConcepts();
    $otherConcept = Concept::factory()->create();
    $user = User::factory()->create();

    $scores = app(ConceptMasteryService::class)->weaknessScoresForUser($user->id, $objective->id);

    expect($scores)->toHaveKey($conceptA->id);
    expect($scores)->not->toHaveKey($otherConcept->id);
});
