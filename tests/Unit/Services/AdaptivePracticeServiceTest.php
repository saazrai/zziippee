<?php

use App\Models\Assessment;
use App\Models\Objective;
use App\Models\Product;
use App\Models\Question;
use App\Models\User;
use App\Services\AdaptivePracticeService;
use App\Services\ConceptMasteryService;
use App\Services\QuestionPoolService;

beforeEach(function (): void {
    $this->pool = $this->mock(QuestionPoolService::class);
    $this->conceptMastery = $this->mock(ConceptMasteryService::class);

    $this->service = new AdaptivePracticeService(
        pool: $this->pool,
        conceptMastery: $this->conceptMastery,
    );
});

test('firstQuestion resolves weakness scores for the real user/objective and forwards them to the weighted picker', function () {
    $objective = Objective::factory()->create();
    $userId = 42;
    $weakness = [7 => 0.9, 8 => 0.1];
    $defaultWeight = 0.3;

    $this->conceptMastery->shouldReceive('weaknessScoresForUser')
        ->once()
        ->with($userId, $objective->id)
        ->andReturn($weakness);
    $this->conceptMastery->shouldReceive('conceptWeakness')
        ->once()
        ->with([])
        ->andReturn($defaultWeight);

    $this->pool->shouldReceive('weightedIdForObjectiveAtDifficulty')
        ->once()
        ->with($objective->id, 3, [], $weakness, $defaultWeight)
        ->andReturn(999999); // no such question row — Question::find() resolves to null, which is fine; we're only asserting the wiring/arguments here.

    $result = $this->service->firstQuestion($objective, $userId);

    expect($result)->toBeNull();
});

test('nextQuestion resolves weakness scores for the given userId, not any id embedded in adaptive state', function () {
    $objective = Objective::factory()->create();
    $userId = 99;
    $weakness = [3 => 0.6];
    $defaultWeight = 0.3;

    $this->conceptMastery->shouldReceive('weaknessScoresForUser')
        ->once()
        ->with($userId, $objective->id)
        ->andReturn($weakness);
    $this->conceptMastery->shouldReceive('conceptWeakness')
        ->once()
        ->with([])
        ->andReturn($defaultWeight);

    // Correct answer at difficulty 3 should step up to 4, and already-asked
    // question 55 should be excluded from the next candidate set.
    $this->pool->shouldReceive('weightedIdForObjectiveAtDifficulty')
        ->once()
        ->with($objective->id, 4, [55], $weakness, $defaultWeight)
        ->andReturn(999999); // no such question row — Question::find() resolves to null, which is fine; we're only asserting the wiring/arguments here.

    $result = $this->service->nextQuestion(
        $objective,
        ['current_difficulty' => 3, 'question_ids' => [55]],
        true,
        $userId,
    );

    expect($result)->toBeNull();
});

test('recordAnswer derives the userId from the assessment, not a caller-supplied argument, for its internal nextQuestion call', function () {
    $objective = Objective::factory()->create();
    $user = User::factory()->create();
    $product = Product::factory()->create();
    $question = Question::factory()->create();
    $followUpQuestion = Question::factory()->create();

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
            'current_difficulty' => 3,
            'question_ids' => [],
            'difficulty_history' => [],
            'result_history' => [],
            'max_questions' => 10,
            'min_questions' => 5,
        ],
    ]);

    $this->conceptMastery->shouldReceive('weaknessScoresForUser')
        ->once()
        ->with($user->id, $objective->id)
        ->andReturn([]);
    $this->conceptMastery->shouldReceive('conceptWeakness')
        ->once()
        ->with([])
        ->andReturn(0.3);

    $this->pool->shouldReceive('weightedIdForObjectiveAtDifficulty')
        ->once()
        ->andReturn($followUpQuestion->id);

    $result = $this->service->recordAnswer($assessment, $assessment->metadata, $question, true, $objective);

    expect($result['is_done'])->toBeFalse();
    expect($result['next_question']->id)->toBe($followUpQuestion->id);
});
