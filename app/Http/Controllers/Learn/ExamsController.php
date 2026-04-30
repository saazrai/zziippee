<?php

namespace App\Http\Controllers\Learn;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\Domain;
use App\Models\ExamSetting;
use App\Models\Product;
use App\Models\Question;
use App\Services\ExamPolicyResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ExamsController extends Controller
{
    private function sessionKey(Product $product): string
    {
        return "learn_exam_state_{$product->id}";
    }

    /**
     * Display exams for a product
     */
    public function index(Product $product): Response
    {
        $course = $product->course()->firstOrFail();
        $sessionState = session($this->sessionKey($product));
        $userExams = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();
        $inProgressAttempt = $userExams->first(fn (Assessment $attempt) => $this->isAttemptResumable($attempt, $sessionState));
        $exam = ExamSetting::with('examType')
            ->where('course_id', $course->id)
            ->where('is_active', true)
            ->first();
        $policy = $exam ? app(ExamPolicyResolver::class)->resolve($exam) : [];
        $accessState = $exam ? $this->buildExamAccessState($exam, $userExams, $inProgressAttempt) : [
            'canTakeExam' => false,
            'cooldownEndsAt' => null,
        ];
        $historicalAssessments = Assessment::query()
            ->with(['assessmentResponses' => fn ($q) => $q
                ->where('questionable_type', Question::class)
                ->orderBy('id')
                ->with('questionable.topics.objective', 'questionable.topics.domain'),
            ])
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->where('status', 'completed')
            ->orderBy('created_at')
            ->get();
        $historicalSummary = $this->buildHistoricalSummary($historicalAssessments);

        $examSettings = $exam ? [
            'id' => $exam->id,
            'examType' => ['name' => $exam->examType?->name],
            'description' => null,
            'questionCount' => $exam->question_count,
            'duration' => $exam->duration_minutes,
            'durationForHumans' => $exam->duration_for_humans,
            'passingScore' => $exam->passing_percentage,
            'maxAttempts' => $exam->max_attempts,
            'attemptCount' => $userExams->count(),
            'hasUnlimitedAttempts' => $exam->has_unlimited_attempts,
            'cooldownEndsAt' => $accessState['cooldownEndsAt'],
            'canTakeExam' => $accessState['canTakeExam'],
            'hasInProgressAttempt' => (bool) $inProgressAttempt,
            'inProgressAssessmentId' => $inProgressAttempt?->id,
            'randomizeQuestions' => $exam->randomize_questions,
            'randomizeAnswers' => $exam->randomize_answers,
            'showResults' => $exam->show_results,
            'showCorrectAnswers' => $exam->show_correct_answers,
            'allowReview' => $exam->allow_review,
            'cooldownMinutes' => $exam->cooldown_minutes,
            'policy' => $policy,
        ] : null;

        return Inertia::render('learn/Exams/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'examSettings' => $examSettings,
            'historicalSummary' => $historicalSummary,
            'userExams' => $userExams->map(fn ($attempt) => [
                'id' => $attempt->id,
                'uuid' => $attempt->uuid,
                'status' => $attempt->status,
                'score' => (float) ($attempt->score ?? 0),
                'correct_answers' => (int) ($attempt->correct_answers ?? 0),
                'total_questions' => (int) ($attempt->total_questions ?? 0),
                'duration' => (int) ($attempt->duration_seconds ?? 0),
                'created_at' => optional($attempt->created_at)->toIso8601String(),
                'can_resume' => $this->isAttemptResumable($attempt, $sessionState),
            ])->values()->all(),
        ]);
    }

    public function start(Product $product, ExamSetting $examSetting): RedirectResponse
    {
        $course = $product->course()->firstOrFail();
        if ($examSetting->course_id !== $course->id || ! $examSetting->is_active) {
            return redirect()->route('learn.exams.index', $product->slug);
        }

        $sessionState = session($this->sessionKey($product));
        $recentAttempts = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->latest('id')
            ->limit(20)
            ->get();
        $inProgressAttempt = $recentAttempts
            ->where('status', 'in_progress')
            ->first(fn (Assessment $attempt) => $this->isAttemptResumable($attempt, $sessionState));

        if ($inProgressAttempt) {
            return redirect()->route('learn.exams.resume', [$product->slug, $inProgressAttempt->id]);
        }
        $accessState = $this->buildExamAccessState($examSetting, $recentAttempts, null);
        if (! $accessState['canTakeExam']) {
            return redirect()->route('learn.exams.index', $product->slug);
        }
        $policy = app(ExamPolicyResolver::class)->resolve($examSetting);

        $limit = max(1, (int) $examSetting->question_count);
        $weightedDomains = $this->weightedDomainsForCourse($course->id);
        $useWeightedSelection = $limit <= 100 && ! empty($weightedDomains);

        if ($useWeightedSelection) {
            $questions = $this->selectWeightedQuestionIds($course->id, $weightedDomains, $limit);
        } else {
            $questions = Question::query()
                ->where('status', 'published')
                ->whereHas('topics.domain', fn ($q) => $q->where('course_id', $course->id))
                ->inRandomOrder()
                ->limit($limit)
                ->pluck('id')
                ->values()
                ->all();
        }

        $mockQuestion = null;
        $assessmentTotalQuestions = count($questions);
        if (count($questions) === 0) {
            $questions = [0];
            $mockQuestion = $this->fallbackQuestion();
            $assessmentTotalQuestions = 1;
        }

        $state = [
            'assessment_id' => $this->createAssessmentAttempt($product, $examSetting->id, $assessmentTotalQuestions),
            'exam_setting_id' => $examSetting->id,
            'policy' => $policy,
            'question_ids' => $questions,
            'target_question_count' => count($questions),
            'use_weighted_selection' => $useWeightedSelection,
            'weighted_domains' => $weightedDomains,
            'mock_question' => $mockQuestion,
            'current_index' => 0,
            'answers' => [],
            'total_elapsed' => 0,
        ];
        session()->put($this->sessionKey($product), $state);
        $this->syncAssessmentState((int) $state['assessment_id'], $state);

        return redirect()->route('learn.exams.take', $product->slug);
    }

    public function resume(Product $product, int $assessment): RedirectResponse
    {
        $attempt = Assessment::query()
            ->where('id', $assessment)
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->where('status', 'in_progress')
            ->first();

        if (! $attempt) {
            return redirect()->route('learn.exams.index', $product->slug);
        }

        $sessionState = session($this->sessionKey($product));
        if (is_array($sessionState) && (int) ($sessionState['assessment_id'] ?? 0) === (int) $attempt->id) {
            return redirect()->route('learn.exams.take', $product->slug);
        }

        $metadata = is_array($attempt->metadata) ? $attempt->metadata : [];
        $resumeState = is_array($metadata['exam_state'] ?? null) ? $metadata['exam_state'] : null;
        if (! $resumeState || empty($resumeState['question_ids'])) {
            $resumeState = $this->rebuildExamStateFromAttempt($product, $attempt);
            if (! $resumeState) {
                return redirect()->route('learn.exams.index', $product->slug);
            }
        }

        $resumeState['assessment_id'] = $attempt->id;
        $resumeState['exam_setting_id'] = $resumeState['exam_setting_id'] ?? $attempt->exam_setting_id;
        $resumeState['answers'] = is_array($resumeState['answers'] ?? null) ? $resumeState['answers'] : [];
        $resumeState['current_index'] = (int) ($resumeState['current_index'] ?? count($resumeState['answers']));
        $resumeState['total_elapsed'] = (int) ($resumeState['total_elapsed'] ?? (int) ($attempt->duration_seconds ?? 0));
        $examSetting = $resumeState['exam_setting_id']
            ? ExamSetting::query()->with('examType')->find((int) $resumeState['exam_setting_id'])
            : null;
        $resumeState['policy'] = $this->resolvePolicyFromState($resumeState, $examSetting);

        session()->put($this->sessionKey($product), $resumeState);
        $this->syncAssessmentState($attempt->id, $resumeState);

        return redirect()->route('learn.exams.take', $product->slug);
    }

    public function take(Product $product): RedirectResponse|Response
    {
        $state = session($this->sessionKey($product));
        if (! $state || empty($state['question_ids'])) {
            return redirect()->route('learn.exams.index', $product->slug);
        }

        $course = $product->course()->firstOrFail();
        $assessmentAttempt = isset($state['assessment_id'])
            ? Assessment::query()->find((int) $state['assessment_id'])
            : null;
        $examSetting = isset($state['exam_setting_id']) ? ExamSetting::query()->with('examType')->find((int) $state['exam_setting_id']) : null;
        $policy = $this->resolvePolicyFromState($state, $examSetting);
        $durationLimitSeconds = $this->resolveDurationLimitSeconds($state, $assessmentAttempt);

        if ($this->isAssessmentExpired($assessmentAttempt, (int) ($state['total_elapsed'] ?? 0), $durationLimitSeconds)) {
            if ($assessmentAttempt) {
                $this->finalizeAssessment($assessmentAttempt, (int) ($state['total_elapsed'] ?? 0));
            }
            session()->forget($this->sessionKey($product));

            return redirect()->route('learn.exams.results', [$product->slug, (int) ($state['assessment_id'] ?? 0)]);
        }

        $currentIndex = (int) ($state['current_index'] ?? 0);
        $questionId = $state['question_ids'][$currentIndex] ?? null;
        if ($questionId === null) {
            return redirect()->route('learn.exams.results', [$product->slug, $state['exam_setting_id'] ?? 0]);
        }

        $question = ($questionId === 0)
            ? ($state['mock_question'] ?? null)
            : $this->loadQuestion($questionId);
        if (! $question) {
            return redirect()->route('learn.exams.index', $product->slug);
        }

        $answers = is_array($state['answers'] ?? null) ? $state['answers'] : [];
        $previouslyAnsweredQuestions = [];
        foreach ($answers as $index => $answer) {
            $answeredQuestionId = $state['question_ids'][$index] ?? null;
            if ($answeredQuestionId === null) {
                continue;
            }

            $answeredQuestion = $answeredQuestionId === 0
                ? ($state['mock_question'] ?? null)
                : $this->loadQuestion((int) $answeredQuestionId);

            if (! $answeredQuestion) {
                continue;
            }

            $previouslyAnsweredQuestions[] = [
                'question' => $answeredQuestion,
                'response' => ['id' => $index + 1],
                'selectedOptions' => $answer['selected_options'] ?? [],
                'duration' => 0,
                'questionNumber' => $index + 1,
                'progress' => (($assessmentAttempt?->total_questions ?? 0) > 0)
                    ? ($index / $assessmentAttempt->total_questions) * 100
                    : 0,
                'timestamp' => now()->toIso8601String(),
                'isAnswered' => true,
            ];
        }

        return Inertia::render('learn/exams/Exam', [
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'assessment' => ['id' => (int) ($state['assessment_id'] ?? 0)],
            'response' => ['id' => $currentIndex + 1],
            'question' => $question,
            'progress' => (($assessmentAttempt?->total_questions ?? 0) > 0)
                ? ($currentIndex / $assessmentAttempt->total_questions) * 100
                : 0,
            'currentQuestionNumber' => $currentIndex + 1,
            'totalQuestions' => (int) ($assessmentAttempt?->total_questions ?? count($state['question_ids'])),
            'answeredCount' => count($state['answers'] ?? []),
            'initialTimeElapsed' => (int) ($state['total_elapsed'] ?? 0),
            'previouslyAnsweredQuestions' => $previouslyAnsweredQuestions,
            'durationLimit' => $durationLimitSeconds,
            'policy' => $policy,
        ]);
    }

    public function submitAnswer(Request $request, Product $product, int $assessment): JsonResponse
    {
        $state = session($this->sessionKey($product));
        if (! $state) {
            return response()->json(['message' => 'Exam session not found.'], 422);
        }

        if (! isset($state['assessment_id'])) {
            $state['assessment_id'] = $this->createAssessmentAttempt(
                $product,
                (int) ($state['exam_setting_id'] ?? 0),
                count($state['question_ids'] ?? [])
            );
            session()->put($this->sessionKey($product), $state);
        }

        if ((int) ($state['assessment_id'] ?? 0) !== $assessment) {
            return response()->json(['message' => 'Exam session mismatch. Refresh and retry.'], 422);
        }

        $assessmentAttempt = Assessment::query()->find((int) $state['assessment_id']);
        $examSetting = isset($state['exam_setting_id']) ? ExamSetting::query()->with('examType')->find((int) $state['exam_setting_id']) : null;
        $policy = $this->resolvePolicyFromState($state, $examSetting);
        $durationLimitSeconds = $this->resolveDurationLimitSeconds($state, $assessmentAttempt);
        if ($this->isAssessmentExpired($assessmentAttempt, (int) ($state['total_elapsed'] ?? 0), $durationLimitSeconds)) {
            if ($assessmentAttempt) {
                $this->finalizeAssessment($assessmentAttempt, (int) ($state['total_elapsed'] ?? 0));
            }

            session()->forget($this->sessionKey($product));

            return response()->json([
                'completed' => true,
                'redirect' => route('learn.exams.results', [$product->slug, $assessment]),
            ]);
        }

        $validated = $request->validate([
            'question_id' => ['required', 'integer'],
            'response_id' => ['nullable', 'integer', 'min:1'],
            'review_index' => ['nullable', 'integer', 'min:0'],
            'selected_options' => ['nullable'],
            'duration' => ['nullable', 'integer', 'min:0'],
        ]);
        $selectedOptions = $validated['selected_options'] ?? [];
        $isEmptySelection = is_array($selectedOptions)
            ? count(array_filter($selectedOptions, fn ($value) => $value !== null && $value !== '')) === 0
            : ($selectedOptions === null || $selectedOptions === '');

        $currentIndex = (int) ($state['current_index'] ?? 0);
        $currentQuestionId = $state['question_ids'][$currentIndex] ?? null;
        $submittedQuestionId = (int) $validated['question_id'];
        if ($currentQuestionId === null) {
            return response()->json(['completed' => true, 'redirect' => route('learn.exams.results', [$product->slug, $assessment])]);
        }

        // Review mode update: resubmit an already answered question without advancing exam index.
        if ($submittedQuestionId !== (int) $currentQuestionId) {
            if (! (bool) ($policy['allow_backtrack'] ?? false)) {
                return response()->json(['message' => 'Review navigation is disabled for this exam type.'], 422);
            }
            if ($isEmptySelection && ! (bool) ($policy['allow_skip'] ?? false)) {
                return response()->json(['message' => 'Skipping questions is disabled for this exam type.'], 422);
            }
            $responseIndex = isset($validated['response_id']) ? ((int) $validated['response_id'] - 1) : null;
            $reviewIndex = isset($validated['review_index']) ? (int) $validated['review_index'] : null;
            $reviewableQuestionIds = array_slice($state['question_ids'] ?? [], 0, max(0, $currentIndex));
            $targetAnswerIndex = null;

            if ($reviewIndex !== null
                && $reviewIndex >= 0
                && $reviewIndex < $currentIndex
                && (int) ($state['question_ids'][$reviewIndex] ?? 0) === $submittedQuestionId) {
                $targetAnswerIndex = $reviewIndex;
            } elseif ($responseIndex !== null
                && $responseIndex >= 0
                && $responseIndex < $currentIndex
                && (int) ($state['question_ids'][$responseIndex] ?? 0) === $submittedQuestionId) {
                $targetAnswerIndex = $responseIndex;
            } else {
                foreach ($reviewableQuestionIds as $idx => $qid) {
                    if ((int) $qid === $submittedQuestionId) {
                        $targetAnswerIndex = $idx;
                    }
                }
            }

            if ($targetAnswerIndex === null) {
                return response()->json(['message' => 'Unable to update this answer in current exam state.'], 422);
            }

            $reviewQuestion = $submittedQuestionId === 0 ? null : Question::query()->find($submittedQuestionId);
            $selected = $validated['selected_options'] ?? [];
            $selected = is_array($selected) ? $selected : [$selected];
            $correct = $submittedQuestionId === 0
                ? (is_array($state['mock_question']['correct_options'] ?? null) ? $state['mock_question']['correct_options'] : [])
                : (is_array($reviewQuestion?->correct_options) ? $reviewQuestion->correct_options : []);
            sort($selected);
            sort($correct);
            $isCorrect = $selected === $correct;

            $answers = $state['answers'] ?? [];
            if (! isset($answers[$targetAnswerIndex])) {
                return response()->json(['message' => 'Answer history is out of sync. Please refresh and retry.'], 422);
            }

            $answers[$targetAnswerIndex]['selected_options'] = $validated['selected_options'] ?? [];
            $answers[$targetAnswerIndex]['is_correct'] = $isCorrect;
            $state['answers'] = array_values($answers);
            session()->put($this->sessionKey($product), $state);
            $this->syncAssessmentState((int) $state['assessment_id'], $state);

            if ($assessmentAttempt && $submittedQuestionId !== 0) {
                AssessmentResponse::query()->updateOrCreate(
                    [
                        'assessment_id' => $assessmentAttempt->id,
                        'questionable_type' => Question::class,
                        'questionable_id' => $submittedQuestionId,
                    ],
                    [
                        'selected_options' => $validated['selected_options'] ?? [],
                        'is_correct' => $isCorrect,
                        'partial_score' => $isCorrect ? 100 : 0,
                        'is_flagged' => false,
                        'is_skipped' => $isEmptySelection,
                        'metadata' => ['response_id' => $validated['response_id'] ?? null],
                        'answered_at' => now(),
                    ]
                );

                $answeredCount = AssessmentResponse::query()->where('assessment_id', $assessmentAttempt->id)->count();
                $correctCount = AssessmentResponse::query()
                    ->where('assessment_id', $assessmentAttempt->id)
                    ->where('is_correct', true)
                    ->count();
                $score = $answeredCount > 0 ? round(($correctCount / max(1, $assessmentAttempt->total_questions)) * 100, 2) : 0;

                $assessmentAttempt->update([
                    'answered_questions' => $answeredCount,
                    'correct_answers' => $correctCount,
                    'score' => $score,
                ]);
            }

            return response()->json([
                'updated' => true,
                'currentQuestionNumber' => $currentIndex + 1,
                'answeredCount' => count($state['answers'] ?? []),
            ]);
        }

        if ($isEmptySelection && ! (bool) ($policy['allow_skip'] ?? false)) {
            return response()->json(['message' => 'Skipping questions is disabled for this exam type.'], 422);
        }

        $question = $currentQuestionId === 0 ? null : Question::query()->find($currentQuestionId);
        $selected = $validated['selected_options'] ?? [];
        $selected = is_array($selected) ? $selected : [$selected];
        $correct = $currentQuestionId === 0
            ? (is_array($state['mock_question']['correct_options'] ?? null) ? $state['mock_question']['correct_options'] : [])
            : (is_array($question?->correct_options) ? $question->correct_options : []);
        sort($selected);
        sort($correct);
        $isCorrect = $selected === $correct;

        $answers = $state['answers'] ?? [];
        $answers[] = [
            'question_id' => $currentQuestionId,
            'selected_options' => $validated['selected_options'] ?? [],
            'is_correct' => $isCorrect,
        ];
        $state['answers'] = $answers;
        $state['total_elapsed'] = (int) ($state['total_elapsed'] ?? 0) + (int) ($validated['duration'] ?? 0);
        $state['current_index'] = $currentIndex + 1;

        $targetQuestionCount = (int) ($state['target_question_count'] ?? count($state['question_ids'] ?? []));
        $isWeightedSelection = (bool) ($state['use_weighted_selection'] ?? false);
        if ($isWeightedSelection
            && $state['current_index'] >= count($state['question_ids'] ?? [])
            && $state['current_index'] < $targetQuestionCount) {
            $weightedDomains = is_array($state['weighted_domains'] ?? null)
                ? $state['weighted_domains']
                : $this->weightedDomainsForCourse((int) $product->course_id);
            $askedQuestionIds = array_values(array_filter(
                $state['question_ids'] ?? [],
                fn ($id) => is_int($id) && $id > 0
            ));
            $nextQuestionId = $this->selectNextWeightedQuestionId((int) $product->course_id, $weightedDomains, $askedQuestionIds);
            if ($nextQuestionId !== null) {
                $state['question_ids'][] = $nextQuestionId;
                $state['weighted_domains'] = $weightedDomains;
            }
        }

        session()->put($this->sessionKey($product), $state);
        $this->syncAssessmentState((int) $state['assessment_id'], $state);
        if ($assessmentAttempt && $currentQuestionId !== 0) {
            AssessmentResponse::query()->updateOrCreate(
                [
                    'assessment_id' => $assessmentAttempt->id,
                    'questionable_type' => Question::class,
                    'questionable_id' => $currentQuestionId,
                ],
                [
                    'selected_options' => $validated['selected_options'] ?? [],
                    'is_correct' => $isCorrect,
                    'partial_score' => $isCorrect ? 100 : 0,
                    'response_time_seconds' => (int) ($validated['duration'] ?? 0),
                    'is_flagged' => false,
                    'is_skipped' => $isEmptySelection,
                    'metadata' => ['response_id' => $validated['response_id'] ?? null],
                    'answered_at' => now(),
                ]
            );

            $answeredCount = AssessmentResponse::query()->where('assessment_id', $assessmentAttempt->id)->count();
            $correctCount = AssessmentResponse::query()
                ->where('assessment_id', $assessmentAttempt->id)
                ->where('is_correct', true)
                ->count();
            $score = $answeredCount > 0 ? round(($correctCount / max(1, $assessmentAttempt->total_questions)) * 100, 2) : 0;

            $assessmentAttempt->update([
                'answered_questions' => $answeredCount,
                'correct_answers' => $correctCount,
                'duration_seconds' => (int) ($state['total_elapsed'] ?? 0),
                'score' => $score,
            ]);
        }

        $isDone = $state['current_index'] >= count($state['question_ids']);
        if ($isWeightedSelection) {
            $isDone = $isDone || $state['current_index'] >= $targetQuestionCount;
        }
        if ($isDone) {
            if (isset($assessmentAttempt) && $assessmentAttempt) {
                $assessmentAttempt->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);
            }

            return response()->json([
                'completed' => true,
                'redirect' => route('learn.exams.results', [$product->slug, $assessment]),
            ]);
        }

        $nextQuestionId = $state['question_ids'][$state['current_index']];
        $nextQuestion = ($nextQuestionId === 0)
            ? ($state['mock_question'] ?? null)
            : $this->loadQuestion($nextQuestionId);

        return response()->json([
            'completed' => false,
            'question' => $nextQuestion,
            'response' => ['id' => $state['current_index'] + 1],
            'progress' => (($assessmentAttempt?->total_questions ?? 0) > 0)
                ? ($state['current_index'] / $assessmentAttempt->total_questions) * 100
                : 0,
            'currentQuestionNumber' => $state['current_index'] + 1,
            'totalQuestions' => (int) ($assessmentAttempt?->total_questions ?? count($state['question_ids'])),
            'answeredCount' => (int) ($assessmentAttempt?->answered_questions ?? count($state['answers'])),
        ]);
    }

    public function pause(Product $product, int $assessment): JsonResponse
    {
        $totalTime = (int) request()->input('total_time', 0);
        Assessment::query()
            ->where('id', $assessment)
            ->where('user_id', auth()->id())
            ->update([
                'status' => 'paused',
                'paused_at' => now(),
                'duration_seconds' => $totalTime > 0 ? $totalTime : 0,
            ]);

        return response()->json(['status' => 'paused', 'assessment' => $assessment]);
    }

    public function end(Product $product, int $assessment): JsonResponse
    {
        $totalTime = (int) request()->input('total_time', 0);
        Assessment::query()
            ->where('id', $assessment)
            ->where('user_id', auth()->id())
            ->update([
                'status' => 'completed',
                'completed_at' => now(),
                'duration_seconds' => $totalTime > 0 ? $totalTime : 0,
            ]);

        return response()->json([
            'completed' => true,
            'redirect' => route('learn.exams.results', [$product->slug, $assessment]),
        ]);
    }

    public function results(Product $product, int $exam): RedirectResponse|Response
    {
        $assessment = Assessment::query()
            ->with(['assessmentResponses' => fn ($q) => $q->orderBy('id')->with('questionable'), 'examSetting.examType'])
            ->where('id', $exam)
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();
        if (! $assessment) {
            return redirect()->route('learn.exams.index', $product->slug);
        }
        if (! (bool) ($assessment->examSetting?->show_results ?? true)) {
            return redirect()->route('learn.exams.index', $product->slug);
        }

        $state = session($this->sessionKey($product));
        if ($state && (int) ($state['assessment_id'] ?? 0) === $assessment->id) {
            session()->forget($this->sessionKey($product));
        }

        foreach ($assessment->assessmentResponses as $response) {
            if ($response->questionable instanceof Question) {
                $response->questionable->loadMissing('topics.objective', 'topics.domain');
            }
        }
        $summaries = $this->buildPerformanceSummaries($assessment->assessmentResponses);
        $historicalAssessments = Assessment::query()
            ->with(['assessmentResponses' => fn ($q) => $q
                ->where('questionable_type', Question::class)
                ->orderBy('id')
                ->with('questionable.topics.objective', 'questionable.topics.domain'),
            ])
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->where('status', 'completed')
            ->orderBy('created_at')
            ->get();
        $historicalSummary = $this->buildHistoricalSummary($historicalAssessments);

        return Inertia::render('learn/exams/Report', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'assessment' => [
                'id' => $assessment->id,
                'uuid' => $assessment->uuid,
                'status' => $assessment->status,
                'score' => (float) ($assessment->score ?? 0),
                'correct_answers' => (int) ($assessment->correct_answers ?? 0),
                'total_questions' => (int) ($assessment->total_questions ?? 0),
                'answered_questions' => (int) ($assessment->answered_questions ?? 0),
                'duration_seconds' => (int) ($assessment->duration_seconds ?? 0),
                'started_at' => optional($assessment->started_at)->toIso8601String(),
                'completed_at' => optional($assessment->completed_at)->toIso8601String(),
                'responses' => $assessment->assessmentResponses->map(function ($response) {
                    $question = $response->questionable;

                    return [
                        'id' => $response->id,
                        'question_id' => $response->questionable_id,
                        'question' => $question?->content,
                        'selected_options' => $response->selected_options ?? [],
                        'is_correct' => (bool) $response->is_correct,
                        'response_time_seconds' => (int) ($response->response_time_seconds ?? 0),
                        'answered_at' => optional($response->answered_at)->toIso8601String(),
                    ];
                })->values()->all(),
            ],
            'summary' => $summaries,
            'historicalSummary' => $historicalSummary,
        ]);
    }

    public function review(Product $product, int $exam): RedirectResponse|Response
    {
        $assessment = Assessment::query()
            ->with(['assessmentResponses' => fn ($q) => $q->orderBy('id')->with('questionable.type', 'questionable.difficulty', 'questionable.bloom', 'questionable.topics'), 'examSetting.examType'])
            ->where('id', $exam)
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if (! $assessment) {
            return redirect()->route('learn.exams.index', $product->slug);
        }
        $policy = $this->resolvePolicyFromAssessment($assessment);
        if (! (bool) ($policy['allow_review_after_submit'] ?? false)) {
            return redirect()->route('learn.exams.results', [$product->slug, $assessment->id]);
        }

        $responses = $assessment->assessmentResponses
            ->filter(fn ($response) => $response->questionable instanceof Question)
            ->map(function ($response) {
                /** @var Question $question */
                $question = $response->questionable;

                return [
                    'id' => $response->id,
                    'question_id' => $question->id,
                    'selected_options' => $response->selected_options ?? [],
                    'duration' => (int) ($response->response_time_seconds ?? 0),
                    'is_correct' => (bool) $response->is_correct,
                    'question' => [
                        'id' => $question->id,
                        'content' => $question->content,
                        'type_id' => $question->type_id,
                        'type' => $question->type ? ['id' => $question->type->id, 'name' => $question->type->name] : null,
                        'difficulty' => $question->difficulty ? ['id' => $question->difficulty->id, 'name' => $question->difficulty->name] : null,
                        'bloom' => $question->bloom ? ['id' => $question->bloom->id, 'name' => $question->bloom->name] : null,
                        'topics' => $question->topics->map(fn ($t) => ['id' => $t->id, 'name' => $t->name])->values()->all(),
                        'options' => $question->options ?? [],
                        'correct_options' => $question->correct_options ?? [],
                        'justifications' => $question->justifications ?? [],
                        'explanation' => is_array($question->justifications)
                            ? implode("\n\n", array_filter($question->justifications, fn ($j) => is_string($j) && trim($j) !== ''))
                            : null,
                    ],
                ];
            })
            ->values()
            ->all();

        return Inertia::render('learn/exams/Review', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'assessment' => [
                'id' => $assessment->id,
                'uuid' => $assessment->uuid,
                'responses' => $responses,
            ],
        ]);
    }

    private function loadQuestion(int $questionId): ?array
    {
        $question = Question::query()
            ->with(['type:id,name', 'difficulty:id,name', 'bloom:id,name', 'topics:id,name'])
            ->find($questionId);

        if (! $question) {
            return null;
        }

        return [
            'id' => $question->id,
            'content' => $question->content,
            'type_id' => $question->type_id,
            'type' => $question->type ? ['id' => $question->type->id, 'name' => $question->type->name] : null,
            'difficulty' => $question->difficulty ? ['id' => $question->difficulty->id, 'name' => $question->difficulty->name] : null,
            'bloom' => $question->bloom ? ['id' => $question->bloom->id, 'name' => $question->bloom->name] : null,
            'topics' => $question->topics->map(fn ($t) => ['id' => $t->id, 'name' => $t->name])->values()->all(),
            'options' => $question->options,
            'correct_options' => $question->correct_options,
        ];
    }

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
        ];
    }

    /**
     * @return array<int, array{id:int, weight:int}>
     */
    private function weightedDomainsForCourse(int $courseId): array
    {
        return Domain::query()
            ->where('course_id', $courseId)
            ->where('weight_percentage', '>', 0)
            ->get(['id', 'weight_percentage'])
            ->map(fn (Domain $domain) => [
                'id' => (int) $domain->id,
                'weight' => max(1, (int) $domain->weight_percentage),
            ])
            ->values()
            ->all();
    }

    /**
     * Build approximate per-domain allocation by largest remainder and sample randomly.
     *
     * @return array<int>
     */
    private function selectWeightedQuestionIds(int $courseId, array $weightedDomains, int $limit): array
    {
        $quotas = $this->buildDomainQuotas($weightedDomains, $limit);
        $selected = [];

        foreach ($quotas as $quota) {
            $domainId = (int) ($quota['id'] ?? 0);
            $count = max(0, (int) ($quota['count'] ?? 0));
            for ($i = 0; $i < $count; $i++) {
                $questionId = $this->selectRandomQuestionIdForDomain($domainId, $selected);
                if ($questionId === null) {
                    break;
                }
                $selected[] = $questionId;
            }
        }

        while (count($selected) < $limit) {
            $questionId = $this->selectRandomCourseQuestionId($courseId, $selected);
            if ($questionId === null) {
                break;
            }
            $selected[] = $questionId;
        }

        return $selected;
    }

    /**
     * @return array<int, array{id:int, count:int}>
     */
    private function buildDomainQuotas(array $weightedDomains, int $limit): array
    {
        $limit = max(0, $limit);
        $totalWeight = array_reduce($weightedDomains, function (int $carry, array $domain) {
            return $carry + max(1, (int) ($domain['weight'] ?? 0));
        }, 0);

        if ($limit === 0 || $totalWeight <= 0) {
            return [];
        }

        $allocations = [];
        $assigned = 0;
        foreach ($weightedDomains as $domain) {
            $weight = max(1, (int) ($domain['weight'] ?? 0));
            $raw = ($limit * $weight) / $totalWeight;
            $base = (int) floor($raw);
            $assigned += $base;
            $allocations[] = [
                'id' => (int) ($domain['id'] ?? 0),
                'count' => $base,
                'remainder' => $raw - $base,
            ];
        }

        $remaining = $limit - $assigned;
        usort($allocations, function (array $a, array $b) {
            if ($a['remainder'] === $b['remainder']) {
                return $a['id'] <=> $b['id'];
            }

            return $b['remainder'] <=> $a['remainder'];
        });

        for ($i = 0; $i < $remaining; $i++) {
            $index = $i % max(1, count($allocations));
            $allocations[$index]['count']++;
        }

        return collect($allocations)
            ->map(fn (array $allocation) => [
                'id' => (int) $allocation['id'],
                'count' => (int) $allocation['count'],
            ])
            ->values()
            ->all();
    }

    private function selectRandomQuestionIdForDomain(int $domainId, array $excludedQuestionIds): ?int
    {
        $query = Question::query()
            ->where('status', 'published')
            ->whereHas('topics', fn ($q) => $q->where('domain_id', $domainId));
        if (! empty($excludedQuestionIds)) {
            $query->whereNotIn('id', $excludedQuestionIds);
        }

        $questionId = $query->inRandomOrder()->value('id');

        return $questionId ? (int) $questionId : null;
    }

    /**
     * Select next question by weighted domain, fallback to any random course question.
     */
    private function selectNextWeightedQuestionId(int $courseId, array $weightedDomains, array $excludedQuestionIds): ?int
    {
        if (empty($weightedDomains)) {
            return $this->selectRandomCourseQuestionId($courseId, $excludedQuestionIds);
        }

        $pickedDomainId = $this->pickDomainByWeight($weightedDomains);
        if ($pickedDomainId !== null) {
            $query = Question::query()
                ->where('status', 'published')
                ->whereHas('topics', fn ($q) => $q->where('domain_id', $pickedDomainId));
            if (! empty($excludedQuestionIds)) {
                $query->whereNotIn('id', $excludedQuestionIds);
            }
            $domainQuestionId = $query->inRandomOrder()->value('id');
            if ($domainQuestionId) {
                return (int) $domainQuestionId;
            }
        }

        return $this->selectRandomCourseQuestionId($courseId, $excludedQuestionIds);
    }

    private function selectRandomCourseQuestionId(int $courseId, array $excludedQuestionIds): ?int
    {
        $query = Question::query()
            ->where('status', 'published')
            ->whereHas('topics.domain', fn ($q) => $q->where('course_id', $courseId));
        if (! empty($excludedQuestionIds)) {
            $query->whereNotIn('id', $excludedQuestionIds);
        }

        $questionId = $query->inRandomOrder()->value('id');

        return $questionId ? (int) $questionId : null;
    }

    private function pickDomainByWeight(array $weightedDomains): ?int
    {
        $totalWeight = 0;
        foreach ($weightedDomains as $domain) {
            $totalWeight += max(1, (int) ($domain['weight'] ?? 0));
        }

        if ($totalWeight <= 0) {
            return null;
        }

        $needle = random_int(1, $totalWeight);
        $cumulative = 0;
        foreach ($weightedDomains as $domain) {
            $cumulative += max(1, (int) ($domain['weight'] ?? 0));
            if ($needle <= $cumulative) {
                return (int) ($domain['id'] ?? 0);
            }
        }

        return (int) ($weightedDomains[array_key_last($weightedDomains)]['id'] ?? 0) ?: null;
    }

    private function buildHistoricalSummary(Collection $assessments): array
    {
        $attempts = $assessments->count();
        $hasPrevious = $attempts > 1;
        $scores = $assessments->map(fn ($assessment) => (float) ($assessment->score ?? 0))->values();
        $averageScore = $attempts > 0 ? round($scores->avg(), 1) : 0.0;
        $bestScore = $attempts > 0 ? round($scores->max(), 1) : 0.0;
        $latestAssessment = $assessments->last();
        $latestScore = $latestAssessment ? round((float) ($latestAssessment->score ?? 0), 1) : 0.0;
        $lastThreeAverage = $scores->take(-3)->avg();
        $firstThreeAverage = $scores->take(3)->avg();
        $improvement = ($lastThreeAverage !== null && $firstThreeAverage !== null)
            ? round($lastThreeAverage - $firstThreeAverage, 1)
            : 0.0;

        $allResponses = $assessments
            ->flatMap(fn ($assessment) => $assessment->assessmentResponses)
            ->filter(fn ($response) => $response->questionable instanceof Question)
            ->values();
        $overall = $this->buildPerformanceSummaries($allResponses);
        $domainsPerformance = collect($overall['domains']['performance'] ?? [])->values();
        $domainStrengths = $domainsPerformance->take(3)->values()->all();
        $domainWeaknesses = $domainsPerformance->sortBy('accuracy')->take(3)->values()->all();

        $recommendations = [];
        foreach ($domainWeaknesses as $weakness) {
            $recommendations[] = sprintf(
                'Focus on %s: accuracy is %s%% (%d/%d correct). Review this domain and reattempt related quizzes.',
                $weakness['name'] ?? 'domain',
                $weakness['accuracy'] ?? 0,
                $weakness['correct'] ?? 0,
                $weakness['total'] ?? 0
            );
        }
        foreach (collect($overall['objectives']['weaknesses'] ?? [])->take(2) as $objectiveWeakness) {
            $recommendations[] = sprintf(
                'Target objective %s with focused revision; current accuracy is %s%%.',
                $objectiveWeakness['name'] ?? 'objective',
                $objectiveWeakness['accuracy'] ?? 0
            );
        }

        $trend = $assessments->map(fn ($assessment) => [
            'id' => (int) $assessment->id,
            'score' => round((float) ($assessment->score ?? 0), 1),
            'completed_at' => optional($assessment->completed_at)->toIso8601String(),
        ])->values()->all();

        return [
            'attempts' => $attempts,
            'hasPrevious' => $hasPrevious,
            'averageScore' => $averageScore,
            'bestScore' => $bestScore,
            'latestScore' => $latestScore,
            'scoreImprovement' => $improvement,
            'trend' => $trend,
            'overall' => [
                'domains' => [
                    'strengths' => $domainStrengths,
                    'weaknesses' => $domainWeaknesses,
                ],
                'topics' => [
                    'strengths' => array_values($overall['topics']['strengths'] ?? []),
                    'weaknesses' => array_values($overall['topics']['weaknesses'] ?? []),
                ],
                'objectives' => [
                    'strengths' => array_values($overall['objectives']['strengths'] ?? []),
                    'weaknesses' => array_values($overall['objectives']['weaknesses'] ?? []),
                ],
            ],
            'recommendations' => array_values(array_slice(array_unique($recommendations), 0, 4)),
        ];
    }

    private function createAssessmentAttempt(Product $product, int $examSettingId, int $totalQuestions): int
    {
        $maxDurationSeconds = ((int) (ExamSetting::query()->find($examSettingId)?->duration_minutes ?? 60)) * 60;

        return Assessment::query()->create([
            'uuid' => (string) Str::uuid(),
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'exam_setting_id' => $examSettingId > 0 ? $examSettingId : null,
            'type' => 'exam',
            'status' => 'in_progress',
            'total_questions' => max(1, $totalQuestions),
            'answered_questions' => 0,
            'correct_answers' => 0,
            'duration_seconds' => 0,
            'max_duration_seconds' => $maxDurationSeconds,
            'started_at' => now(),
        ])->id;
    }

    private function resolveDurationLimitSeconds(array $state, ?Assessment $assessment): int
    {
        if ($assessment && (int) ($assessment->max_duration_seconds ?? 0) > 0) {
            return (int) $assessment->max_duration_seconds;
        }

        return ((int) (ExamSetting::query()->find($state['exam_setting_id'])?->duration_minutes ?? 60)) * 60;
    }

    private function isAssessmentExpired(?Assessment $assessment, int $sessionElapsedSeconds, int $durationLimitSeconds): bool
    {
        if ($durationLimitSeconds <= 0) {
            return false;
        }

        if ($sessionElapsedSeconds >= $durationLimitSeconds) {
            return true;
        }

        if ($assessment?->started_at) {
            return now()->diffInSeconds($assessment->started_at) >= $durationLimitSeconds;
        }

        return false;
    }

    private function finalizeAssessment(Assessment $assessment, int $elapsedSeconds): void
    {
        $assessment->update([
            'status' => 'completed',
            'completed_at' => now(),
            'duration_seconds' => max((int) $assessment->duration_seconds, $elapsedSeconds),
        ]);
    }

    private function syncAssessmentState(int $assessmentId, array $state): void
    {
        if ($assessmentId <= 0) {
            return;
        }

        $snapshot = [
            'exam_setting_id' => (int) ($state['exam_setting_id'] ?? 0),
            'policy' => is_array($state['policy'] ?? null) ? $state['policy'] : [],
            'question_ids' => array_values($state['question_ids'] ?? []),
            'target_question_count' => (int) ($state['target_question_count'] ?? count($state['question_ids'] ?? [])),
            'use_weighted_selection' => (bool) ($state['use_weighted_selection'] ?? false),
            'weighted_domains' => is_array($state['weighted_domains'] ?? null) ? $state['weighted_domains'] : [],
            'mock_question' => $state['mock_question'] ?? null,
            'current_index' => (int) ($state['current_index'] ?? 0),
            'answers' => array_values($state['answers'] ?? []),
            'total_elapsed' => (int) ($state['total_elapsed'] ?? 0),
        ];

        Assessment::query()
            ->where('id', $assessmentId)
            ->where('user_id', auth()->id())
            ->update([
                'metadata' => ['exam_state' => $snapshot],
                'duration_seconds' => (int) ($state['total_elapsed'] ?? 0),
            ]);
    }

    private function resolvePolicyFromState(array $state, ?ExamSetting $setting): array
    {
        $statePolicy = is_array($state['policy'] ?? null) ? $state['policy'] : [];
        $defaultPolicy = [
            'allow_skip' => false,
            'allow_backtrack' => false,
            'allow_mark_for_review' => false,
            'allow_review_before_submit' => false,
            'allow_review_after_submit' => false,
            'adaptive_mode' => false,
            'navigation_mode' => 'linear_locked',
        ];

        if ($setting) {
            // Keep persisted state policy for backward compatibility, but always let
            // latest setting policy override it so admin policy toggles apply immediately.
            return array_merge(
                $defaultPolicy,
                $statePolicy,
                app(ExamPolicyResolver::class)->resolve($setting)
            );
        }

        return array_merge($defaultPolicy, $statePolicy);
    }

    private function resolvePolicyFromAssessment(Assessment $assessment): array
    {
        $metadata = is_array($assessment->metadata) ? $assessment->metadata : [];
        $state = is_array($metadata['exam_state'] ?? null) ? $metadata['exam_state'] : [];

        return $this->resolvePolicyFromState($state, $assessment->examSetting);
    }

    private function buildExamAccessState(ExamSetting $exam, Collection $attempts, ?Assessment $inProgressAttempt): array
    {
        if (! $exam->is_available) {
            return ['canTakeExam' => false, 'cooldownEndsAt' => null];
        }

        if ($inProgressAttempt) {
            return ['canTakeExam' => true, 'cooldownEndsAt' => null];
        }

        $completedAttempts = $attempts->where('status', 'completed');
        if (! $exam->has_unlimited_attempts && $completedAttempts->count() >= $exam->max_attempts) {
            return ['canTakeExam' => false, 'cooldownEndsAt' => null];
        }

        $latestCompleted = $completedAttempts->sortByDesc('completed_at')->first();
        if ($latestCompleted && $exam->cooldown_minutes > 0 && $latestCompleted->completed_at) {
            $cooldownEndsAt = $latestCompleted->completed_at->copy()->addMinutes($exam->cooldown_minutes);
            if (now()->lt($cooldownEndsAt)) {
                return [
                    'canTakeExam' => false,
                    'cooldownEndsAt' => $cooldownEndsAt->toIso8601String(),
                ];
            }
        }

        return ['canTakeExam' => true, 'cooldownEndsAt' => null];
    }

    private function isAttemptResumable(Assessment $attempt, mixed $sessionState): bool
    {
        return $attempt->status === 'in_progress';
    }

    private function rebuildExamStateFromAttempt(Product $product, Assessment $attempt): ?array
    {
        $course = $product->course()->first();
        if (! $course) {
            return null;
        }

        $responses = AssessmentResponse::query()
            ->where('assessment_id', $attempt->id)
            ->where('questionable_type', Question::class)
            ->orderBy('id')
            ->get();

        $answeredQuestionIds = $responses
            ->pluck('questionable_id')
            ->filter(fn ($id) => (int) $id > 0)
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        $totalQuestions = max(1, (int) ($attempt->total_questions ?? 1));
        $remainingCount = max(0, $totalQuestions - count($answeredQuestionIds));
        $remainingQuestionIds = [];

        if ($remainingCount > 0) {
            $query = Question::query()
                ->where('status', 'published')
                ->whereHas('topics.domain', fn ($q) => $q->where('course_id', $course->id));
            if (! empty($answeredQuestionIds)) {
                $query->whereNotIn('id', $answeredQuestionIds);
            }
            $remainingQuestionIds = $query->inRandomOrder()->limit($remainingCount)->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
        }

        $questionIds = array_values(array_merge($answeredQuestionIds, $remainingQuestionIds));
        $mockQuestion = null;
        if (count($questionIds) === 0) {
            $questionIds = [0];
            $mockQuestion = $this->fallbackQuestion();
        }
        $examSetting = $attempt->exam_setting_id
            ? ExamSetting::query()->with('examType')->find((int) $attempt->exam_setting_id)
            : null;
        $policy = $examSetting ? app(ExamPolicyResolver::class)->resolve($examSetting) : [];

        $answers = $responses->map(fn (AssessmentResponse $response) => [
            'question_id' => (int) $response->questionable_id,
            'selected_options' => $response->selected_options ?? [],
            'is_correct' => (bool) $response->is_correct,
        ])->values()->all();

        return [
            'assessment_id' => (int) $attempt->id,
            'exam_setting_id' => (int) ($attempt->exam_setting_id ?? 0),
            'policy' => $policy,
            'question_ids' => $questionIds,
            'target_question_count' => max($totalQuestions, count($questionIds)),
            'use_weighted_selection' => false,
            'weighted_domains' => [],
            'mock_question' => $mockQuestion,
            'current_index' => min(count($answers), count($questionIds)),
            'answers' => $answers,
            'total_elapsed' => (int) ($attempt->duration_seconds ?? 0),
        ];
    }

    private function buildPerformanceSummaries(Collection $responses): array
    {
        $topicStats = [];
        $objectiveStats = [];
        $domainStats = [];

        foreach ($responses as $response) {
            $question = $response->questionable;
            if (! $question instanceof Question) {
                continue;
            }

            foreach ($question->topics as $topic) {
                $topicKey = (string) $topic->id;
                if (! isset($topicStats[$topicKey])) {
                    $topicStats[$topicKey] = [
                        'id' => $topic->id,
                        'name' => $topic->name,
                        'total' => 0,
                        'correct' => 0,
                    ];
                }

                $topicStats[$topicKey]['total']++;
                if ($response->is_correct) {
                    $topicStats[$topicKey]['correct']++;
                }

                $objective = $topic->objective;
                if (! $objective) {
                    // keep processing domain stats even if objective is missing
                } else {
                    $objectiveKey = (string) $objective->id;
                    if (! isset($objectiveStats[$objectiveKey])) {
                        $objectiveStats[$objectiveKey] = [
                            'id' => $objective->id,
                            'name' => $objective->name,
                            'total' => 0,
                            'correct' => 0,
                        ];
                    }

                    $objectiveStats[$objectiveKey]['total']++;
                    if ($response->is_correct) {
                        $objectiveStats[$objectiveKey]['correct']++;
                    }
                }

                $domain = $topic->domain;
                if ($domain) {
                    $domainKey = (string) $domain->id;
                    if (! isset($domainStats[$domainKey])) {
                        $domainStats[$domainKey] = [
                            'id' => $domain->id,
                            'name' => $domain->name,
                            'total' => 0,
                            'correct' => 0,
                        ];
                    }

                    $domainStats[$domainKey]['total']++;
                    if ($response->is_correct) {
                        $domainStats[$domainKey]['correct']++;
                    }
                }
            }
        }

        $normalize = function (array $stats): Collection {
            return collect($stats)->map(function ($item) {
                $accuracy = $item['total'] > 0
                    ? round(($item['correct'] / $item['total']) * 100, 1)
                    : 0.0;

                return [
                    ...$item,
                    'accuracy' => $accuracy,
                ];
            });
        };

        $topics = $normalize($topicStats);
        $objectives = $normalize($objectiveStats);
        $domains = $normalize($domainStats);

        return [
            'domains' => [
                'performance' => $domains->sortByDesc('accuracy')->values()->all(),
            ],
            'topics' => [
                'strengths' => $topics->sortByDesc('accuracy')->take(5)->values()->all(),
                'weaknesses' => $topics->sortBy('accuracy')->take(5)->values()->all(),
            ],
            'objectives' => [
                'strengths' => $objectives->sortByDesc('accuracy')->take(5)->values()->all(),
                'weaknesses' => $objectives->sortBy('accuracy')->take(5)->values()->all(),
            ],
        ];
    }
}
