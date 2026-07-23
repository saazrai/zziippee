<?php

namespace App\Services;

use App\Exam\Support\OptionShuffler;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\Concept;
use App\Models\Objective;
use App\Models\Question;
use App\Models\Topic;

class AdaptivePracticeService
{
    public function __construct(
        private readonly QuestionPoolService $pool,
        private readonly ConceptMasteryService $conceptMastery,
    ) {}

    /**
     * Compute max/min question bounds based on objective breadth (topics + concepts).
     *
     * @return array{max: int, min: int}
     */
    public function computeBounds(Objective $objective): array
    {
        $topicCount = Topic::where('objective_id', $objective->id)->count();
        $conceptCount = Concept::whereHas(
            'topics',
            fn ($q) => $q->where('objective_id', $objective->id)
        )->count();

        $breadth = $topicCount + (int) floor($conceptCount / 2);
        $max = max(8, min(20, (int) ceil($breadth * 1.5)));
        $min = max(4, (int) ceil($max / 2));

        return ['max' => $max, 'min' => $min];
    }

    /**
     * Pick the first adaptive question, starting at medium difficulty (3).
     */
    public function firstQuestion(Objective $objective, int $userId): ?Question
    {
        return $this->questionAtDifficulty($objective->id, 3, [], $userId);
    }

    /**
     * Format a question safely for client consumption without leaking correct options or justifications.
     *
     * @return array<string, mixed>
     */
    public function formatQuestionForClient(Question $question, bool $includeDifficulty = false): array
    {
        $shuffled = OptionShuffler::shuffle(
            $question->id,
            is_array($question->options) ? $question->options : [],
            is_array($question->justifications) ? $question->justifications : []
        );

        $data = [
            'id' => $question->id,
            'content' => $question->content,
            'options' => $shuffled['options'],
            'expected_selection_count' => max(1, count(is_array($question->correct_options) ? $question->correct_options : [])),
            'type' => $question->type ? ['id' => $question->type->id, 'name' => $question->type->name] : null,
        ];

        if ($includeDifficulty) {
            $data['difficulty_id'] = (int) ($question->difficulty_id ?? 3);
        }

        return $data;
    }

    /**
     * Finalize an adaptive practice session, updating the assessment status and recomputing learner proficiency.
     *
     * @param  array<string, mixed>  $metadata
     * @param  array{level: int, label: string}  $mastery
     */
    public function completeAdaptivePractice(
        Assessment $assessment,
        array $metadata,
        array $mastery,
        float $score,
        int $totalAnswered,
        int $totalCorrect
    ): void {
        $metadata['mastery_level'] = $mastery['level'];
        $metadata['mastery_label'] = $mastery['label'];
        $metadata['current_question_id'] = null;

        $assessment->update([
            'status' => 'completed',
            'answered_questions' => $totalAnswered,
            'correct_answers' => $totalCorrect,
            'total_questions' => $totalAnswered,
            'score' => $score,
            'completed_at' => now(),
            'metadata' => $metadata,
        ]);

        app(LearnerProficiencyService::class)->recomputeForObjective(
            (int) $assessment->user_id,
            (int) $assessment->product_id,
            (int) $metadata['objective_id'],
            (string) $assessment->id,
            $score,
        );
    }

    /**
     * Record one answer within an adaptive practice session: persist the updated
     * question/difficulty/result history, then either select the next question or
     * complete the assessment (recording mastery internally and the score-derived
     * proficiency band for display). Shared by the web and mobile API controllers —
     * only response shaping (Inertia vs JSON, which fields to reveal) stays in each.
     *
     * $objective may be passed when the caller already has it (avoids a redundant
     * lookup); otherwise it's loaded from $metadata['objective_id'] only when needed.
     *
     * @param  array<string, mixed>  $metadata
     * @return array{
     *     is_done: bool,
     *     next_question: ?Question,
     *     next_difficulty: ?int,
     *     adaptive_progress: array<string, int>,
     *     score: ?float,
     *     mastery: ?array{level: int, label: string},
     *     proficiency: ?array{level: int, label: string, color: array<string, mixed>},
     * }
     */
    public function recordAnswer(
        Assessment $assessment,
        array $metadata,
        Question $question,
        bool $isCorrect,
        ?Objective $objective = null,
    ): array {
        $questionDifficulty = (int) ($question->difficulty_id ?? 3);

        $questionIds = array_values($metadata['question_ids'] ?? []);
        $questionIds[] = $question->id;
        $difficultyHistory = array_values($metadata['difficulty_history'] ?? []);
        $difficultyHistory[] = $questionDifficulty;
        $resultHistory = array_values($metadata['result_history'] ?? []);
        $resultHistory[] = $isCorrect;

        $updatedMetadata = array_merge($metadata, [
            'question_ids' => $questionIds,
            'difficulty_history' => $difficultyHistory,
            'result_history' => $resultHistory,
        ]);

        $isDone = $this->isDone($updatedMetadata);
        $nextQuestion = null;

        if (! $isDone) {
            $objective ??= Objective::findOrFail($metadata['objective_id']);
            $nextQuestion = $this->nextQuestion($objective, $updatedMetadata, $isCorrect, (int) $assessment->user_id);
            if ($nextQuestion === null) {
                $isDone = true;
            }
        }

        if ($isDone) {
            $mastery = $this->computeMastery($updatedMetadata);
            $totalAnswered = count($questionIds);
            $totalCorrect = count(array_filter($resultHistory));
            $score = $this->scorePercentage($totalCorrect, $totalAnswered);

            $this->completeAdaptivePractice($assessment, $updatedMetadata, $mastery, $score, $totalAnswered, $totalCorrect);

            return [
                'is_done' => true,
                'next_question' => null,
                'next_difficulty' => null,
                'adaptive_progress' => [
                    'answered' => $totalAnswered,
                    'estimatedTotal' => (int) ($updatedMetadata['max_questions'] ?? 10),
                    'currentDifficulty' => $questionDifficulty,
                    'minQuestions' => (int) ($updatedMetadata['min_questions'] ?? 5),
                ],
                'score' => $score,
                'mastery' => $mastery,
                'proficiency' => app(LearnerProficiencyService::class)->bandForScore($score),
            ];
        }

        $nextDifficulty = (int) ($nextQuestion->difficulty_id ?? 3);
        $updatedMetadata['current_question_id'] = $nextQuestion->id;
        $updatedMetadata['current_difficulty'] = $nextDifficulty;

        $assessment->update(['metadata' => $updatedMetadata]);

        return [
            'is_done' => false,
            'next_question' => $nextQuestion,
            'next_difficulty' => $nextDifficulty,
            'adaptive_progress' => [
                'answered' => count($questionIds),
                'estimatedTotal' => (int) ($updatedMetadata['max_questions'] ?? 10),
                'currentDifficulty' => $nextDifficulty,
                'minQuestions' => (int) ($updatedMetadata['min_questions'] ?? 5),
            ],
            'score' => null,
            'mastery' => null,
            'proficiency' => null,
        ];
    }

    /**
     * Assemble review rows (content, shuffled options, correct answer, and the
     * learner's own response) for a completed assessment's question set. Shared by
     * every review endpoint (web objective review, API objective adaptive/linear
     * review branches) so they never drift apart.
     *
     * @param  int[]  $questionIds
     * @return array<int, array<string, mixed>>
     */
    public function buildReviewQuestions(array $questionIds, string $assessmentId): array
    {
        $questions = Question::whereIn('id', $questionIds)
            ->with(['type:id,name'])
            ->get()
            ->keyBy('id');

        $responses = AssessmentResponse::where('assessment_id', $assessmentId)
            ->get()
            ->keyBy('questionable_id');

        return collect($questionIds)
            ->map(fn ($id) => $questions[$id] ?? null)
            ->filter()
            ->map(function ($q) use ($responses) {
                $response = $responses[$q->id] ?? null;
                $shuffled = OptionShuffler::shuffle(
                    $q->id,
                    is_array($q->options) ? $q->options : [],
                    is_array($q->justifications) ? $q->justifications : []
                );

                return [
                    'id' => $q->id,
                    'content' => $q->content,
                    'options' => $shuffled['options'],
                    'correct_options' => $q->correct_options ?? [],
                    'justifications' => $shuffled['justifications'],
                    'type' => $q->type ? ['id' => $q->type->id, 'name' => $q->type->name] : null,
                    'selected_options' => $response ? ($response->selected_options ?? []) : [],
                    'is_correct' => $response ? $response->is_correct : null,
                    'answered' => $response !== null,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Canonical score formula for a completed practice assessment: percent correct,
     * rounded to 2 decimals, safe against division by zero. Shared by every place
     * that finalizes an assessment (adaptive and linear, web and mobile) so the
     * number feeding LearnerProficiencyService::bandForScore() is computed
     * identically everywhere.
     */
    public function scorePercentage(int $correct, int $total): float
    {
        return $total > 0 ? round(($correct / $total) * 100, 2) : 0.0;
    }

    /**
     * Finalize a linear (bulk-submit) practice assessment: grade every answered
     * question against its correct_options, persist AssessmentResponse rows, then
     * mark the assessment completed with the resulting score. Shared by every
     * linear practice-quiz endpoint that submits a full answer batch at once (web
     * objective, web domain) — the mobile API finalizes differently, since answers
     * are already recorded one-by-one via saveAnswer() there, so it only tallies
     * and scores rather than grading a batch.
     *
     * @param  array<int, array{question_id: int, selected_options: array<int, string>}>  $answers
     */
    public function finalizeLinearAssessment(Assessment $assessment, array $answers): void
    {
        $questionIds = $assessment->metadata['question_ids'] ?? [];
        $questionIdSet = array_flip($questionIds);
        $questions = Question::whereIn('id', $questionIds)->get()->keyBy('id');

        foreach ($answers as $answer) {
            $questionId = (int) $answer['question_id'];
            if (! isset($questionIdSet[$questionId])) {
                continue;
            }
            $question = $questions[$questionId] ?? null;
            if (! $question) {
                continue;
            }

            $selectedOptions = $answer['selected_options'];
            $correctOptions = $question->correct_options ?? [];
            $isCorrect = ! empty($selectedOptions)
                && empty(array_diff($selectedOptions, $correctOptions))
                && empty(array_diff($correctOptions, $selectedOptions));

            AssessmentResponse::updateOrCreate(
                [
                    'assessment_id' => $assessment->id,
                    'questionable_type' => Question::class,
                    'questionable_id' => $questionId,
                ],
                [
                    'selected_options' => $selectedOptions,
                    'is_correct' => $isCorrect,
                    'answered_at' => now(),
                ]
            );
        }

        $totalAnswered = AssessmentResponse::where('assessment_id', $assessment->id)->count();
        $totalCorrect = AssessmentResponse::where('assessment_id', $assessment->id)->where('is_correct', true)->count();

        $assessment->update([
            'status' => 'completed',
            'answered_questions' => $totalAnswered,
            'correct_answers' => $totalCorrect,
            'score' => $this->scorePercentage($totalCorrect, (int) $assessment->total_questions),
            'completed_at' => now(),
        ]);
    }

    /**
     * Pick the next question based on the last answer and current adaptive state.
     *
     * @param  array<string, mixed>  $adaptiveState
     */
    public function nextQuestion(Objective $objective, array $adaptiveState, bool $lastCorrect, int $userId): ?Question
    {
        $currentDifficulty = (int) ($adaptiveState['current_difficulty'] ?? 3);
        $nextDifficulty = $lastCorrect
            ? min(5, $currentDifficulty + 1)
            : max(1, $currentDifficulty - 1);

        $excludeIds = array_values(array_filter(
            $adaptiveState['question_ids'] ?? [],
            fn ($id) => is_int($id) && $id > 0
        ));

        return $this->questionAtDifficulty($objective->id, $nextDifficulty, $excludeIds, $userId);
    }

    /**
     * Determine if the adaptive quiz should stop.
     *
     * @param  array<string, mixed>  $adaptiveState
     */
    public function isDone(array $adaptiveState): bool
    {
        $answered = count($adaptiveState['question_ids'] ?? []);
        $max = (int) ($adaptiveState['max_questions'] ?? 10);

        if ($answered >= $max) {
            return true;
        }

        $min = (int) ($adaptiveState['min_questions'] ?? 5);
        if ($answered >= $min && $this->convergenceReached($adaptiveState)) {
            return true;
        }

        return false;
    }

    /**
     * Detect convergence: consistent performance has been established.
     *
     * Stops early when:
     * - 2 consecutive correct at difficulty 5 (expert mastery)
     * - 2 consecutive incorrect at difficulty 1 (floor confirmed)
     * - 3 consecutive all correct or all incorrect (trend convergence)
     *
     * @param  array<string, mixed>  $adaptiveState
     */
    public function convergenceReached(array $adaptiveState): bool
    {
        $results = array_values($adaptiveState['result_history'] ?? []);
        $difficulties = array_values($adaptiveState['difficulty_history'] ?? []);
        $n = min(count($results), count($difficulties));

        if ($n < 2) {
            return false;
        }

        $lastTwoDiff = array_slice($difficulties, -2);
        $lastTwoRes = array_slice($results, -2);

        if ($lastTwoDiff === [5, 5] && $lastTwoRes === [true, true]) {
            return true;
        }

        if ($lastTwoDiff === [1, 1] && $lastTwoRes === [false, false]) {
            return true;
        }

        if ($n >= 3) {
            $lastThree = array_slice($results, -3);
            if ($lastThree === [true, true, true] || $lastThree === [false, false, false]) {
                return true;
            }
        }

        return false;
    }

    /**
     * Compute the learner's mastery level from the adaptive session history.
     *
     * @param  array<string, mixed>  $adaptiveState
     * @return array{level: int, label: string}
     */
    public function computeMastery(array $adaptiveState): array
    {
        $results = array_values($adaptiveState['result_history'] ?? []);
        $difficulties = array_values($adaptiveState['difficulty_history'] ?? []);
        $n = min(count($results), count($difficulties));

        if ($n === 0) {
            return ['level' => 3, 'label' => 'Developing'];
        }

        // Last 3 at the same difficulty level → use that as the result
        if ($n >= 3) {
            $lastDiffs = array_slice($difficulties, -3);
            $lastRes = array_slice($results, -3);
            if (count(array_unique($lastDiffs)) === 1) {
                $level = (int) $lastDiffs[0];
                if ($lastRes === [true, true, true]) {
                    return $this->labelForLevel($level);
                }
                if ($lastRes === [false, false, false] && $level === 1) {
                    return ['level' => 1, 'label' => 'Needs Foundation'];
                }
            }
        }

        // Fallback: highest level where accuracy ≥ 66%
        $byLevel = [];
        for ($i = 0; $i < $n; $i++) {
            $d = (int) ($difficulties[$i] ?? 3);
            $byLevel[$d][] = (bool) ($results[$i] ?? false);
        }

        for ($level = 5; $level >= 1; $level--) {
            if (! isset($byLevel[$level])) {
                continue;
            }
            $attempts = count($byLevel[$level]);
            $correct = count(array_filter($byLevel[$level]));
            if ($attempts > 0 && ($correct / $attempts) >= 0.66) {
                return $this->labelForLevel($level);
            }
        }

        // No level met 66% — step down one from highest level with any correct answers
        for ($level = 5; $level >= 1; $level--) {
            if (isset($byLevel[$level]) && array_sum(array_map(fn ($v) => $v ? 1 : 0, $byLevel[$level])) > 0) {
                return $this->labelForLevel(max(1, $level - 1));
            }
        }

        return ['level' => 1, 'label' => 'Needs Foundation'];
    }

    /**
     * @return array{level: int, label: string}
     */
    private function labelForLevel(int $level): array
    {
        return match ($level) {
            5 => ['level' => 5, 'label' => 'Expert'],
            4 => ['level' => 4, 'label' => 'Advanced'],
            3 => ['level' => 3, 'label' => 'Proficient'],
            2 => ['level' => 2, 'label' => 'Developing'],
            default => ['level' => 1, 'label' => 'Needs Foundation'],
        };
    }

    /**
     * Find a question at the target difficulty, cascading to adjacent levels if needed.
     * Candidates at each level are weighted toward concepts the learner is weaker at
     * (see docs/plans/2026-07-24-concept-weakness-adaptive-selection-design.md), not
     * picked uniformly.
     *
     * @param  int[]  $excludeIds
     */
    private function questionAtDifficulty(int $objectiveId, int $targetDifficulty, array $excludeIds, int $userId): ?Question
    {
        $weakness = $this->conceptMastery->weaknessScoresForUser($userId, $objectiveId);
        $defaultWeight = $this->conceptMastery->conceptWeakness([]);

        foreach ($this->cascadeOrder($targetDifficulty) as $difficulty) {
            $id = $this->pool->weightedIdForObjectiveAtDifficulty($objectiveId, $difficulty, $excludeIds, $weakness, $defaultWeight);
            if ($id !== null) {
                return Question::with(['type:id,name'])->find($id);
            }
        }

        return null;
    }

    /**
     * Build cascade search order: target first, then ±1, ±2, etc.
     *
     * @return int[]
     */
    private function cascadeOrder(int $target): array
    {
        $order = [$target];
        for ($offset = 1; $offset <= 4; $offset++) {
            if ($target + $offset <= 5) {
                $order[] = $target + $offset;
            }
            if ($target - $offset >= 1) {
                $order[] = $target - $offset;
            }
        }

        return $order;
    }
}
