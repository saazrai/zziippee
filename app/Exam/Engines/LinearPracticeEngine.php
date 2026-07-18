<?php

namespace App\Exam\Engines;

use App\Exam\Contracts\ExamEngineInterface;
use App\Exam\DTO\ExamState;
use App\Exam\Support\OptionShuffler;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\ExamSetting;
use App\Models\Product;
use App\Models\Question;
use App\Models\User;
use App\Services\ExamPolicyResolver;
use App\Services\ExamQuestionSelectionService;
use App\Services\ExamScoringService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LinearPracticeEngine implements ExamEngineInterface
{
    public function __construct(
        private readonly ExamPolicyResolver $policyResolver,
        private readonly ExamScoringService $scoringService,
        private readonly ExamQuestionSelectionService $selectionService,
    ) {}

    public function startAttempt(ExamSetting $setting, User $user, Product $product, bool $examOnly = false): ExamState
    {
        $limit = max(1, (int) $setting->question_count);
        $weightedDomains = $this->selectionService->weightedDomainsForCourse((int) $product->course_id);
        $useWeightedSelection = $limit <= 100 && ! empty($weightedDomains);
        $questionIds = $useWeightedSelection
            ? $this->selectionService->selectWeightedQuestionIds((int) $product->course_id, $weightedDomains, $limit, $examOnly)
            : Question::query()
                ->where('status', 'published')
                ->when(! $examOnly, fn ($q) => $q->where('is_exam', false))
                ->where(function ($q) use ($product) {
                    $q->whereHas('concepts.topics.objective.domain', fn ($q) => $q->where('course_id', $product->course_id))
                        ->orWhereHas('topics.objective.domain', fn ($q) => $q->where('course_id', $product->course_id))
                        ->orWhereHas('objectives.domain', fn ($q) => $q->where('course_id', $product->course_id))
                        ->orWhereHas('domains', fn ($q) => $q->where('course_id', $product->course_id));
                })
                ->inRandomOrder()
                ->limit($limit)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all();

        $mockQuestion = null;
        if (count($questionIds) === 0) {
            $questionIds = [0];
            $mockQuestion = $this->fallbackQuestion();
        }

        $payload = [
            'uuid' => (string) Str::uuid(),
            'user_id' => $user->id,
            'product_id' => $product->id,
            'exam_setting_id' => $setting->id,
            'type' => 'exam',
            'status' => 'in_progress',
            'total_questions' => count($questionIds),
            'answered_questions' => 0,
            'correct_answers' => 0,
            'duration_seconds' => 0,
            'max_duration_seconds' => max(1, (int) $setting->duration_minutes) * 60,
            'started_at' => now(),
        ];
        if (Schema::hasColumn('assessments', 'state_version')) {
            $payload['state_version'] = 0;
        }
        $attempt = Assessment::query()->create($payload);

        return new ExamState(
            assessmentId: (string) $attempt->id,
            examSettingId: (int) $setting->id,
            questionIds: $questionIds,
            currentIndex: 0,
            answers: [],
            totalElapsed: 0,
            policy: $this->policyResolver->resolve($setting),
            mockQuestion: $mockQuestion,
            targetQuestionCount: max(1, count($questionIds)),
            useWeightedSelection: $useWeightedSelection,
            weightedDomains: $weightedDomains,
            examPoolOnly: $examOnly,
            stateVersion: 0,
            idempotencyKeys: [],
        );
    }

    public function resumeAttempt(Assessment $attempt, Product $product): ?ExamState
    {
        $metadata = is_array($attempt->metadata) ? $attempt->metadata : [];
        $state = is_array($metadata['exam_state'] ?? null) ? $metadata['exam_state'] : null;
        if (is_array($state) && ! empty($state['question_ids'])) {
            $state['assessment_id'] = (string) $attempt->id;
            $state['exam_setting_id'] = (int) ($state['exam_setting_id'] ?? $attempt->exam_setting_id ?? 0);
            $state['state_version'] = (int) ($state['state_version'] ?? $attempt->state_version ?? 0);

            return ExamState::fromSessionArray($state);
        }

        $responses = AssessmentResponse::query()
            ->where('assessment_id', $attempt->id)
            ->where('questionable_type', Question::class)
            ->orderBy('id')
            ->get();
        $answeredIds = $responses
            ->pluck('questionable_id')
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0)
            ->values()
            ->all();
        $remainingCount = max(0, (int) $attempt->total_questions - count($answeredIds));
        $remainingIds = [];
        if ($remainingCount > 0) {
            $query = Question::query()
                ->where('status', 'published')
                ->where(function ($q) use ($product) {
                    $q->whereHas('concepts.topics.objective.domain', fn ($q) => $q->where('course_id', $product->course_id))
                        ->orWhereHas('topics.objective.domain', fn ($q) => $q->where('course_id', $product->course_id))
                        ->orWhereHas('objectives.domain', fn ($q) => $q->where('course_id', $product->course_id))
                        ->orWhereHas('domains', fn ($q) => $q->where('course_id', $product->course_id));
                });
            if (! empty($answeredIds)) {
                $query->whereNotIn('id', $answeredIds);
            }
            $remainingIds = $query->inRandomOrder()->limit($remainingCount)->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
        }
        $questionIds = array_values(array_merge($answeredIds, $remainingIds));
        if (count($questionIds) === 0) {
            $questionIds = [0];
        }

        return new ExamState(
            assessmentId: (string) $attempt->id,
            examSettingId: (int) ($attempt->exam_setting_id ?? 0),
            questionIds: $questionIds,
            currentIndex: min(count($answeredIds), count($questionIds)),
            answers: $responses->map(fn (AssessmentResponse $r) => [
                'question_id' => (int) $r->questionable_id,
                'selected_options' => $r->selected_options ?? [],
                'is_correct' => (bool) $r->is_correct,
            ])->values()->all(),
            totalElapsed: (int) ($attempt->duration_seconds ?? 0),
            policy: $attempt->examSetting ? $this->policyResolver->resolve($attempt->examSetting) : [],
            mockQuestion: null,
            targetQuestionCount: max(1, (int) $attempt->total_questions),
            useWeightedSelection: false,
            weightedDomains: [],
            stateVersion: (int) ($attempt->state_version ?? 0),
            idempotencyKeys: [],
        );
    }

    public function nextQuestion(ExamState $state): ?array
    {
        $questionId = $state->questionIds[$state->currentIndex] ?? null;
        if ($questionId === null || $questionId === 0) {
            return null;
        }

        $question = Question::query()->with(['type:id,name', 'difficulty:id,name', 'bloom:id,name'])->find($questionId);
        if (! $question) {
            return null;
        }

        $shuffled = OptionShuffler::shuffle(
            $question->id,
            is_array($question->options) ? $question->options : [],
            []
        );

        return [
            'id' => $question->id,
            'content' => $question->content,
            'type_id' => $question->type_id,
            'type' => $question->type ? ['id' => $question->type->id, 'name' => $question->type->name] : null,
            'difficulty' => $question->difficulty ? ['id' => $question->difficulty->id, 'name' => $question->difficulty->name] : null,
            'bloom' => $question->bloom ? ['id' => $question->bloom->id, 'name' => $question->bloom->name] : null,
            'topics' => [],
            'options' => $shuffled['options'],
            'expected_selection_count' => max(1, count(is_array($question->correct_options) ? $question->correct_options : [])),
        ];
    }

    public function submitResponse(ExamState $state, array $response): ExamState
    {
        $currentQuestionId = $state->questionIds[$state->currentIndex] ?? null;
        if ($currentQuestionId === null) {
            return $state;
        }

        $selectedOptions = $response['selected_options'] ?? null;
        $selected = is_array($selectedOptions) ? $selectedOptions : [$selectedOptions];
        $isEmptySelection = is_array($selectedOptions)
            ? count(array_filter($selectedOptions, fn ($value) => $value !== null && $value !== '')) === 0
            : ($selectedOptions === null || $selectedOptions === '');

        $assessment = Assessment::query()->find($state->assessmentId);
        $setting = $state->examSettingId > 0 ? ExamSetting::query()->find($state->examSettingId) : null;

        $question = $currentQuestionId === 0 ? null : Question::query()->find($currentQuestionId);
        $correct = $currentQuestionId === 0
            ? []
            : (is_array($question?->correct_options) ? $question->correct_options : []);
        $scored = $this->scoringService->scoreQuestion($selected, $correct);

        if ($assessment && $currentQuestionId !== 0) {
            AssessmentResponse::query()->updateOrCreate(
                [
                    'assessment_id' => $assessment->id,
                    'questionable_type' => Question::class,
                    'questionable_id' => $currentQuestionId,
                ],
                [
                    'selected_options' => $selectedOptions,
                    'is_correct' => $scored['is_correct'],
                    'partial_score' => $scored['partial_score'],
                    'response_time_seconds' => (int) ($response['duration'] ?? 0),
                    'is_flagged' => false,
                    'is_skipped' => $isEmptySelection,
                    'metadata' => ['response_id' => $response['response_id'] ?? null],
                    'answered_at' => now(),
                ]
            );

            $answeredCount = AssessmentResponse::query()->where('assessment_id', $assessment->id)->count();
            $correctCount = AssessmentResponse::query()
                ->where('assessment_id', $assessment->id)
                ->where('is_correct', true)
                ->count();
            $partialTotal = (float) AssessmentResponse::query()
                ->where('assessment_id', $assessment->id)
                ->sum('partial_score');
            $summary = $this->scoringService->summarizeAttempt(
                $partialTotal,
                (int) $assessment->total_questions,
                (float) ($setting ? $setting->passing_percentage : 0)
            );

            $assessment->update([
                'answered_questions' => $answeredCount,
                'correct_answers' => $correctCount,
                'duration_seconds' => max((int) $assessment->duration_seconds, (int) $state->totalElapsed + (int) ($response['duration'] ?? 0)),
                'score' => $summary['scaled_score'],
                'metadata' => array_merge(is_array($assessment->metadata) ? $assessment->metadata : [], [
                    'scoring' => [
                        'raw_score' => $summary['raw_score'],
                        'scaled_score' => $summary['scaled_score'],
                        'pass_decision' => $summary['pass_decision'],
                    ],
                ]),
            ]);
        }

        $answers = $state->answers;
        $answers[] = [
            'question_id' => $currentQuestionId,
            'selected_options' => $selectedOptions,
            'is_correct' => $scored['is_correct'],
        ];

        return new ExamState(
            assessmentId: $state->assessmentId,
            examSettingId: $state->examSettingId,
            questionIds: $state->questionIds,
            currentIndex: $state->currentIndex + 1,
            answers: array_values($answers),
            totalElapsed: $state->totalElapsed + (int) ($response['duration'] ?? 0),
            policy: $state->policy,
            mockQuestion: $state->mockQuestion,
            targetQuestionCount: $state->targetQuestionCount,
            useWeightedSelection: $state->useWeightedSelection,
            weightedDomains: $state->weightedDomains,
            stateVersion: $state->stateVersion + 1,
            idempotencyKeys: $state->idempotencyKeys,
        );
    }

    public function updateReviewedResponse(ExamState $state, array $response): ExamState
    {
        $submittedQuestionId = (int) ($response['question_id'] ?? 0);
        $reviewIndex = isset($response['review_index']) ? (int) $response['review_index'] : null;
        $responseIndex = isset($response['response_id']) ? ((int) $response['response_id'] - 1) : null;
        $currentIndex = $state->currentIndex;
        $reviewableQuestionIds = array_slice($state->questionIds, 0, max(0, $currentIndex));
        $targetAnswerIndex = null;

        if ($reviewIndex !== null
            && $reviewIndex >= 0
            && $reviewIndex < $currentIndex
            && (int) ($state->questionIds[$reviewIndex] ?? 0) === $submittedQuestionId) {
            $targetAnswerIndex = $reviewIndex;
        } elseif ($responseIndex !== null
            && $responseIndex >= 0
            && $responseIndex < $currentIndex
            && (int) ($state->questionIds[$responseIndex] ?? 0) === $submittedQuestionId) {
            $targetAnswerIndex = $responseIndex;
        } else {
            foreach ($reviewableQuestionIds as $idx => $qid) {
                if ((int) $qid === $submittedQuestionId) {
                    $targetAnswerIndex = $idx;
                    break;
                }
            }
        }

        if ($targetAnswerIndex === null) {
            return $state;
        }

        $selectedOptions = $response['selected_options'] ?? null;
        $selected = is_array($selectedOptions) ? $selectedOptions : [$selectedOptions];
        $isEmptySelection = is_array($selectedOptions)
            ? count(array_filter($selectedOptions, fn ($value) => $value !== null && $value !== '')) === 0
            : ($selectedOptions === null || $selectedOptions === '');

        $assessment = Assessment::query()->find($state->assessmentId);
        $question = $submittedQuestionId === 0 ? null : Question::query()->find($submittedQuestionId);
        $correct = $submittedQuestionId === 0
            ? []
            : (is_array($question?->correct_options) ? $question->correct_options : []);
        $scored = $this->scoringService->scoreQuestion($selected, $correct);

        if ($assessment && $submittedQuestionId !== 0) {
            AssessmentResponse::query()->updateOrCreate(
                [
                    'assessment_id' => $assessment->id,
                    'questionable_type' => Question::class,
                    'questionable_id' => $submittedQuestionId,
                ],
                [
                    'selected_options' => $selectedOptions,
                    'is_correct' => $scored['is_correct'],
                    'partial_score' => $scored['partial_score'],
                    'is_flagged' => false,
                    'is_skipped' => $isEmptySelection,
                    'metadata' => ['response_id' => $response['response_id'] ?? null],
                    'answered_at' => now(),
                ]
            );
        }

        $answers = $state->answers;
        if (isset($answers[$targetAnswerIndex])) {
            $answers[$targetAnswerIndex]['selected_options'] = $selectedOptions;
            $answers[$targetAnswerIndex]['is_correct'] = $scored['is_correct'];
        }

        return new ExamState(
            assessmentId: $state->assessmentId,
            examSettingId: $state->examSettingId,
            questionIds: $state->questionIds,
            currentIndex: $state->currentIndex,
            answers: array_values($answers),
            totalElapsed: $state->totalElapsed,
            policy: $state->policy,
            mockQuestion: $state->mockQuestion,
            targetQuestionCount: $state->targetQuestionCount,
            useWeightedSelection: $state->useWeightedSelection,
            weightedDomains: $state->weightedDomains,
            stateVersion: $state->stateVersion + 1,
            idempotencyKeys: $state->idempotencyKeys,
        );
    }

    public function finalize(ExamState $state): array
    {
        $assessment = Assessment::query()->find($state->assessmentId);
        if ($assessment) {
            $updates = [
                'status' => 'completed',
                'completed_at' => now(),
                'duration_seconds' => max((int) $assessment->duration_seconds, (int) $state->totalElapsed),
            ];
            if (Schema::hasColumn('assessments', 'state_version')) {
                $updates['state_version'] = max((int) $assessment->state_version, (int) $state->stateVersion);
            }
            $assessment->update($updates);
        }

        return [
            'assessment_id' => $state->assessmentId,
            'completed' => true,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function fallbackQuestion(): array
    {
        return [
            'id' => 0,
            'content' => 'Question bank is empty for this course. Select the option below to complete this sample exam run.',
            'type_id' => 1,
            'type' => ['id' => 1, 'name' => 'Single Choice'],
            'difficulty' => ['id' => 0, 'name' => 'N/A'],
            'bloom' => ['id' => 0, 'name' => 'N/A'],
            'topics' => [],
            'options' => [
                'A' => 'Acknowledge',
                'B' => 'Skip',
                'C' => 'Retry',
                'D' => 'Cancel',
            ],
            'correct_options' => ['A'],
            'expected_selection_count' => 1,
        ];
    }
}
