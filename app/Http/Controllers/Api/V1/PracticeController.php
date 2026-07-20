<?php

namespace App\Http\Controllers\Api\V1;

use App\Exam\Support\OptionShuffler;
use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Product;
use App\Models\Question;
use App\Services\AdaptivePracticeService;
use App\Services\LearnerProficiencyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PracticeController extends Controller
{
    /**
     * Start an adaptive practice session for an objective.
     */
    public function startObjective(Request $request, string $productSlug, Objective $objective): JsonResponse
    {
        $product = Product::where('slug', $productSlug)->firstOrFail();

        $adaptiveService = app(AdaptivePracticeService::class);
        $bounds = $adaptiveService->computeBounds($objective);
        $firstQuestion = $adaptiveService->firstQuestion($objective);

        if ($firstQuestion === null) {
            return response()->json([
                'error' => 'No questions available for this objective yet.',
            ], 422);
        }

        $assessment = Assessment::create([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
            'type' => 'objective',
            'status' => 'in_progress',
            'total_questions' => $bounds['max'],
            'answered_questions' => 0,
            'correct_answers' => 0,
            'started_at' => now(),
            'metadata' => [
                'objective_id' => $objective->id,
                'objective_slug' => $objective->slug,
                'adaptive' => true,
                'current_question_id' => $firstQuestion->id,
                'question_ids' => [],
                'current_difficulty' => (int) ($firstQuestion->difficulty_id ?? 3),
                'difficulty_history' => [],
                'result_history' => [],
                'max_questions' => $bounds['max'],
                'min_questions' => $bounds['min'],
                'mastery_level' => null,
                'mastery_label' => null,
            ],
        ]);

        return response()->json([
            'data' => [
                'assessment_id' => $assessment->id,
                'question' => $this->formatAdaptiveQuestion($firstQuestion),
                'current_question_number' => 1,
                'total_questions' => (int) ($bounds['max']),
                'answered_count' => 0,
                'adaptive_progress' => [
                    'estimatedTotal' => (int) ($bounds['max']),
                    'minQuestions' => (int) ($bounds['min']),
                    'currentDifficulty' => (int) ($firstQuestion->difficulty_id ?? 3),
                ],
            ],
        ]);
    }

    /**
     * Start a domain test with linear question flow.
     */
    public function startDomain(Request $request, string $productSlug, Domain $domain): JsonResponse
    {
        $product = Product::where('slug', $productSlug)->firstOrFail();

        $questionIds = $domain->resolvedQuestions()
            ->published()
            ->pluck('questions.id')
            ->shuffle()
            ->values()
            ->all();

        if (empty($questionIds)) {
            return response()->json([
                'error' => 'No questions available for this domain yet.',
            ], 422);
        }

        $assessment = Assessment::create([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
            'type' => 'domain',
            'status' => 'in_progress',
            'total_questions' => count($questionIds),
            'answered_questions' => 0,
            'correct_answers' => 0,
            'started_at' => now(),
            'metadata' => [
                'domain_id' => $domain->id,
                'domain_slug' => $domain->slug,
                'question_ids' => $questionIds,
            ],
        ]);

        $questionsMap = Question::whereIn('id', $questionIds)
            ->with(['type:id,name'])
            ->get()
            ->keyBy('id');

        $questionsList = collect($questionIds)
            ->map(fn ($id) => $questionsMap[$id] ?? null)
            ->filter()
            ->map(function ($q) {
                $shuffled = OptionShuffler::shuffle(
                    $q->id,
                    is_array($q->options) ? $q->options : [],
                    []
                );

                return [
                    'id' => $q->id,
                    'content' => $q->content,
                    'options' => $shuffled['options'],
                    'expected_selection_count' => max(1, count(is_array($q->correct_options) ? $q->correct_options : [])),
                    'type' => $q->type ? ['id' => $q->type->id, 'name' => $q->type->name] : null,
                ];
            })
            ->values()
            ->all();

        if (empty($questionsList)) {
            return response()->json([
                'error' => 'First question not found.',
            ], 500);
        }

        return response()->json([
            'data' => [
                'assessment_id' => $assessment->id,
                'question' => $questionsList[0],
                'questions' => $questionsList,
                'current_question_number' => 1,
                'total_questions' => count($questionIds),
                'answered_count' => 0,
                'progress' => [
                    'current_question_number' => 1,
                    'total_questions' => count($questionIds),
                    'answered_count' => 0,
                ],
            ],
        ]);
    }

    /**
     * Resume an in-progress assessment and return current state.
     */
    public function resume(Request $request): JsonResponse
    {
        $assessmentId = $request->route('assessment');
        $assessment = Assessment::findOrFail($assessmentId);

        // Verify ownership
        if ((int) $assessment->user_id !== (int) $request->user()->id) {
            return response()->json([
                'error' => 'Forbidden.',
            ], 403);
        }

        if ($assessment->status === 'completed') {
            return response()->json([
                'data' => [
                    'assessment_id' => $assessment->id,
                    'kind' => $assessment->type,
                    'status' => 'completed',
                    'redirect_to' => 'review',
                ],
            ]);
        }

        // Resume from pause: snapshot accumulated time, then restart the clock
        if ($assessment->status === 'paused') {
            $elapsedSeconds = (int) $assessment->duration_seconds;
            $assessment->update(['status' => 'in_progress', 'started_at' => now(), 'paused_at' => null]);
        } else {
            $secondsSinceStart = $assessment->started_at
                ? max(0, now()->timestamp - $assessment->started_at->timestamp)
                : 0;
            $elapsedSeconds = (int) $assessment->duration_seconds + $secondsSinceStart;
        }

        $metadata = is_array($assessment->metadata) ? $assessment->metadata : [];
        $isAdaptive = (bool) ($metadata['adaptive'] ?? false);

        if ($isAdaptive) {
            // Adaptive practice: return current question from metadata
            $currentQuestionId = (int) ($metadata['current_question_id'] ?? 0);
            if ($currentQuestionId === 0) {
                return response()->json([
                    'error' => 'Assessment state is invalid.',
                ], 422);
            }

            $question = Question::with(['type:id,name'])->find($currentQuestionId);
            if (! $question) {
                return response()->json([
                    'error' => 'Current question not found.',
                ], 404);
            }

            $answeredCount = count($metadata['question_ids'] ?? []);
            $totalQuestions = (int) ($metadata['max_questions'] ?? 10);

            return response()->json([
                'data' => [
                    'assessment_id' => $assessment->id,
                    'kind' => $assessment->type,
                    'status' => 'in_progress',
                    'question' => $this->formatAdaptiveQuestion($question),
                    'current_question_number' => $answeredCount + 1,
                    'total_questions' => $totalQuestions,
                    'answered_count' => $answeredCount,
                    'elapsed_seconds' => $elapsedSeconds,
                    'progress' => [
                        'current_question_number' => $answeredCount + 1,
                        'total_questions' => $totalQuestions,
                        'answered_count' => $answeredCount,
                    ],
                    'adaptive_progress' => [
                        'estimatedTotal' => $totalQuestions,
                        'currentDifficulty' => (int) ($metadata['current_difficulty'] ?? 3),
                        'minQuestions' => (int) ($metadata['min_questions'] ?? 5),
                    ],
                ],
            ]);
        }

        // Linear practice: return next unanswered question
        $questionIds = $metadata['question_ids'] ?? [];
        if (empty($questionIds)) {
            return response()->json([
                'error' => 'No questions in assessment.',
            ], 422);
        }

        // Find first unanswered question
        $savedResponses = AssessmentResponse::where('assessment_id', $assessment->id)
            ->get(['questionable_id'])
            ->pluck('questionable_id')
            ->all();

        $nextQuestionId = null;
        foreach ($questionIds as $qid) {
            if (! in_array($qid, $savedResponses)) {
                $nextQuestionId = $qid;
                break;
            }
        }

        // If all answered, return last question or indicate completion
        if ($nextQuestionId === null) {
            $nextQuestionId = end($questionIds);
        }

        $question = Question::with(['type:id,name'])->find($nextQuestionId);
        if (! $question) {
            return response()->json([
                'error' => 'Question not found.',
            ], 404);
        }

        $shuffled = OptionShuffler::shuffle(
            $question->id,
            is_array($question->options) ? $question->options : [],
            []
        );

        $answeredCount = count($savedResponses);
        $totalQuestions = count($questionIds);

        return response()->json([
            'data' => [
                'assessment_id' => $assessment->id,
                'kind' => $assessment->type,
                'status' => 'in_progress',
                'question' => [
                    'id' => $question->id,
                    'content' => $question->content,
                    'options' => $shuffled['options'],
                    'expected_selection_count' => max(1, count(is_array($question->correct_options) ? $question->correct_options : [])),
                    'type' => $question->type ? ['id' => $question->type->id, 'name' => $question->type->name] : null,
                ],
                'current_question_number' => $answeredCount + 1,
                'total_questions' => $totalQuestions,
                'answered_count' => $answeredCount,
                'elapsed_seconds' => $elapsedSeconds,
                'progress' => [
                    'current_question_number' => $answeredCount + 1,
                    'total_questions' => $totalQuestions,
                    'answered_count' => $answeredCount,
                ],
            ],
        ]);
    }

    /**
     * Finalize and submit an assessment.
     */
    public function submit(Request $request): JsonResponse
    {
        $assessmentId = $request->route('assessment');
        $assessment = Assessment::findOrFail($assessmentId);

        // Verify ownership
        if ((int) $assessment->user_id !== (int) $request->user()->id) {
            return response()->json([
                'error' => 'Forbidden.',
            ], 403);
        }

        if ($assessment->status !== 'completed') {
            $responses = AssessmentResponse::where('assessment_id', $assessment->id)->get();
            if ($responses->isNotEmpty()) {
                $answeredCount = $responses->count();
                $correctCount = $responses->where('is_correct', true)->count();
            } else {
                $answeredCount = (int) $assessment->answered_questions;
                $correctCount = (int) $assessment->correct_answers;
            }
            $totalQuestions = (int) ($assessment->total_questions > 0 ? $assessment->total_questions : max($answeredCount, 1));
            $score = round(($correctCount / $totalQuestions) * 100, 2);

            $assessment->update([
                'status' => 'completed',
                'completed_at' => now(),
                'score' => $score,
                'answered_questions' => $answeredCount,
                'correct_answers' => $correctCount,
            ]);
        }

        return response()->json([
            'data' => [
                'assessment_id' => $assessment->id,
                'status' => 'completed',
                'score' => (float) $assessment->score,
                'correct_answers' => (int) $assessment->correct_answers,
                'total_questions' => (int) $assessment->total_questions,
            ],
        ]);
    }

    /**
     * Save an answer for the current question in an assessment.
     */
    public function saveAnswer(Request $request): JsonResponse
    {
        $assessmentId = $request->route('assessment');
        $assessment = Assessment::findOrFail($assessmentId);

        // Verify ownership
        if ((int) $assessment->user_id !== (int) $request->user()->id) {
            return response()->json([
                'error' => 'Forbidden.',
            ], 403);
        }

        abort_if($assessment->status === 'completed', 422, 'Assessment already completed.');

        $validated = $request->validate([
            'question_id' => ['required', 'integer'],
            'selected_options' => ['present', 'array'],
            'question_elapsed_seconds' => ['nullable', 'integer', 'min:0'],
        ]);

        $questionId = (int) $validated['question_id'];
        $selectedOptions = $validated['selected_options'];
        $questionElapsed = isset($validated['question_elapsed_seconds'])
            ? max(0, (int) $validated['question_elapsed_seconds'])
            : null;

        $question = Question::find($questionId);
        abort_unless($question, 404);

        $correctOptions = $question->correct_options ?? [];
        $isCorrect = ! empty($selectedOptions)
            && empty(array_diff($selectedOptions, $correctOptions))
            && empty(array_diff($correctOptions, $selectedOptions));

        $metadata = is_array($assessment->metadata) ? $assessment->metadata : [];
        $answeredAt = now();

        AssessmentResponse::updateOrCreate(
            [
                'assessment_id' => $assessment->id,
                'questionable_type' => Question::class,
                'questionable_id' => $questionId,
            ],
            [
                'selected_options' => $selectedOptions,
                'is_correct' => $isCorrect,
                'answered_at' => $answeredAt,
                'started_at' => $questionElapsed !== null
                    ? $answeredAt->clone()->subSeconds($questionElapsed)
                    : null,
            ]
        );

        if ((bool) ($metadata['adaptive'] ?? false)) {
            // Adaptive practice flow
            abort_unless((int) ($metadata['current_question_id'] ?? 0) === $questionId, 422);

            return $this->processAdaptiveAnswer($assessment, $metadata, $question, $isCorrect);
        }

        // Linear practice flow
        $questionIds = $metadata['question_ids'] ?? [];
        abort_unless(in_array($questionId, $questionIds), 422);

        return response()->json([
            'data' => [
                'saved' => true,
                'is_correct' => $isCorrect,
            ],
        ]);
    }

    /**
     * Pause an in-progress assessment.
     */
    public function pause(Request $request): JsonResponse
    {
        $assessmentId = $request->route('assessment');
        $assessment = Assessment::findOrFail($assessmentId);

        // Verify ownership
        if ((int) $assessment->user_id !== (int) $request->user()->id) {
            return response()->json([
                'error' => 'Forbidden.',
            ], 403);
        }

        abort_if($assessment->status === 'completed', 422, 'Assessment already completed.');

        $elapsed = max(0, (int) $request->input('elapsed_seconds', 0));
        $assessment->update([
            'status' => 'paused',
            'duration_seconds' => $elapsed,
            'paused_at' => now(),
        ]);

        return response()->json([
            'data' => [
                'status' => 'paused',
                'assessment_id' => $assessment->id,
                'state_version' => (int) $assessment->state_version,
            ],
        ]);
    }

    /**
     * Review a completed assessment with answer key.
     */
    public function review(Request $request): JsonResponse
    {
        $assessmentId = $request->route('assessment');
        $assessment = Assessment::findOrFail($assessmentId);

        // Verify ownership
        if ((int) $assessment->user_id !== (int) $request->user()->id) {
            return response()->json([
                'error' => 'Forbidden.',
            ], 403);
        }

        if ($assessment->status !== 'completed') {
            return response()->json([
                'error' => 'Assessment not yet completed. Cannot review.',
            ], 422);
        }

        $metadata = is_array($assessment->metadata) ? $assessment->metadata : [];
        $isAdaptive = (bool) ($metadata['adaptive'] ?? false);
        $proficiency = $isAdaptive && $assessment->score !== null
            ? app(LearnerProficiencyService::class)->bandForScore((float) $assessment->score)
            : null;

        if ($isAdaptive) {
            // Adaptive practice: review all answered questions
            $questionIds = $metadata['question_ids'] ?? [];
            $questions = Question::whereIn('id', $questionIds)
                ->with(['type:id,name'])
                ->get()
                ->keyBy('id');

            $responses = AssessmentResponse::where('assessment_id', $assessment->id)
                ->get()
                ->keyBy('questionable_id');

            $reviewQuestions = collect($questionIds)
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

            return response()->json([
                'data' => [
                    'assessment_id' => $assessment->id,
                    'status' => $assessment->status,
                    'score' => $assessment->score,
                    'total_questions' => $assessment->total_questions,
                    'correct_answers' => $assessment->correct_answers,
                    'answered_questions' => $assessment->answered_questions,
                    'completed_at' => $assessment->completed_at,
                    'mastery_label' => $metadata['mastery_label'] ?? null,
                    'mastery_level' => $metadata['mastery_level'] ?? null,
                    'proficiency_label' => $proficiency['label'] ?? null,
                    'proficiency_level' => $proficiency['level'] ?? null,
                    'difficulty_history' => $metadata['difficulty_history'] ?? [],
                    'result_history' => $metadata['result_history'] ?? [],
                    'questions' => $reviewQuestions,
                ],
            ]);
        }

        // Linear practice: review all questions
        $questionIds = $metadata['question_ids'] ?? [];
        $questions = Question::whereIn('id', $questionIds)
            ->with(['type:id,name'])
            ->get()
            ->keyBy('id');

        $responses = AssessmentResponse::where('assessment_id', $assessment->id)
            ->get()
            ->keyBy('questionable_id');

        $reviewQuestions = collect($questionIds)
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

        return response()->json([
            'data' => [
                'assessment_id' => $assessment->id,
                'status' => $assessment->status,
                'score' => $assessment->score,
                'total_questions' => $assessment->total_questions,
                'correct_answers' => $assessment->correct_answers,
                'answered_questions' => $assessment->answered_questions,
                'completed_at' => $assessment->completed_at,
                'questions' => $reviewQuestions,
            ],
        ]);
    }

    /**
     * Process an adaptive practice answer and return next question or completion.
     *
     * @param  array<string, mixed>  $metadata
     */
    private function processAdaptiveAnswer(
        Assessment $assessment,
        array $metadata,
        Question $question,
        bool $isCorrect
    ): JsonResponse {
        $adaptiveService = app(AdaptivePracticeService::class);

        $questionId = $question->id;
        $questionDifficulty = (int) ($question->difficulty_id ?? 3);

        $questionIds = array_values($metadata['question_ids'] ?? []);
        $questionIds[] = $questionId;
        $difficultyHistory = array_values($metadata['difficulty_history'] ?? []);
        $difficultyHistory[] = $questionDifficulty;
        $resultHistory = array_values($metadata['result_history'] ?? []);
        $resultHistory[] = $isCorrect;

        $updatedMetadata = array_merge($metadata, [
            'question_ids' => $questionIds,
            'difficulty_history' => $difficultyHistory,
            'result_history' => $resultHistory,
        ]);

        $isDone = $adaptiveService->isDone($updatedMetadata);
        $nextQuestion = null;

        if (! $isDone) {
            $nextQuestion = $adaptiveService->nextQuestion(
                // Need to load objective from metadata
                Objective::findOrFail($metadata['objective_id']),
                $updatedMetadata,
                $isCorrect
            );
            if ($nextQuestion === null) {
                $isDone = true;
            }
        }

        if ($isDone) {
            $mastery = $adaptiveService->computeMastery($updatedMetadata);
            $totalAnswered = count($questionIds);
            $totalCorrect = count(array_filter($resultHistory));
            $score = $totalAnswered > 0 ? round(($totalCorrect / $totalAnswered) * 100, 2) : 0.0;

            $adaptiveService->completeAdaptivePractice(
                $assessment,
                $updatedMetadata,
                $mastery,
                $score,
                $totalAnswered,
                $totalCorrect
            );

            // Reveal for the just-answered (final) question, same as the non-done branch
            // below — the learner still needs to see it before leaving the quiz runner.
            $shuffled = OptionShuffler::shuffle(
                $question->id,
                is_array($question->options) ? $question->options : [],
                is_array($question->justifications) ? $question->justifications : []
            );

            $proficiency = app(LearnerProficiencyService::class)->bandForScore($score);

            return response()->json([
                'data' => [
                    'saved' => true,
                    'is_correct' => $isCorrect,
                    'correct_options' => $question->correct_options ?? [],
                    'justifications' => $shuffled['justifications'],
                    'is_done' => true,
                    'mastery' => $mastery,
                    'proficiency' => $proficiency,
                    'score' => $score,
                    'adaptive_progress' => [
                        'answered' => $totalAnswered,
                        'estimatedTotal' => (int) ($updatedMetadata['max_questions'] ?? 10),
                        'currentDifficulty' => $questionDifficulty,
                        'minQuestions' => (int) ($updatedMetadata['min_questions'] ?? 5),
                    ],
                ],
            ]);
        }

        $nextDifficulty = (int) ($nextQuestion->difficulty_id ?? 3);
        $updatedMetadata['current_question_id'] = $nextQuestion->id;
        $updatedMetadata['current_difficulty'] = $nextDifficulty;

        $assessment->update(['metadata' => $updatedMetadata]);

        // Reveal is for the question just answered, not the next (unanswered)
        // one — formatAdaptiveQuestion() deliberately withholds the answer key
        // for $nextQuestion so it isn't leaked before the learner sees it.
        $shuffled = OptionShuffler::shuffle(
            $question->id,
            is_array($question->options) ? $question->options : [],
            is_array($question->justifications) ? $question->justifications : []
        );

        return response()->json([
            'data' => [
                'saved' => true,
                'is_correct' => $isCorrect,
                'correct_options' => $question->correct_options ?? [],
                'justifications' => $shuffled['justifications'],
                'is_done' => false,
                'next_question' => $this->formatAdaptiveQuestion($nextQuestion),
                'adaptive_progress' => [
                    'answered' => count($questionIds),
                    'estimatedTotal' => (int) ($updatedMetadata['max_questions'] ?? 10),
                    'currentDifficulty' => $nextDifficulty,
                    'minQuestions' => (int) ($updatedMetadata['min_questions'] ?? 5),
                ],
            ],
        ]);
    }

    /**
     * Format an adaptive question for API response.
     *
     * @return array<string, mixed>
     */
    private function formatAdaptiveQuestion(Question $question): array
    {
        return app(AdaptivePracticeService::class)->formatQuestionForClient($question, true);
    }
}
