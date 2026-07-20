<?php

namespace App\Http\Controllers\Learn;

use App\Exam\DTO\ExamState;
use App\Exam\Engines\LinearPracticeEngine;
use App\Exam\Factories\ExamEngineFactory;
use App\Exam\Support\OptionShuffler;
use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\ExamSetting;
use App\Models\Product;
use App\Models\Question;
use App\Services\ExamAccessService;
use App\Services\ExamPolicyResolver;
use App\Services\ExamSessionManager;
use App\Services\ExamSessionService;
use App\Services\ExamStateGuardService;
use App\Services\ExamStatePersistenceService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class ExamsController extends Controller
{
    /**
     * Row cap on the raw attempts list returned to the frontend, independent of how many
     * exams a user has taken over time.
     */
    private const MAX_ATTEMPT_ROWS = 100;

    /**
     * How many of the most recent completed exams to pull full (eager-loaded) response
     * data for when building the domain/topic/objective/bloom breakdown. Score-only stats
     * (count/average/best/latest/trend) are computed from the full history separately and
     * don't need this eager load, so this bound only affects "current strengths/weaknesses,"
     * which is a recency-weighted signal anyway.
     */
    private const HISTORICAL_BREAKDOWN_LIMIT = 20;

    public function __construct(
        private readonly ExamPolicyResolver $policyResolver,
        private readonly ExamStatePersistenceService $statePersistence,
        private readonly ExamSessionService $sessionService,
        private readonly ExamAccessService $examAccess,
    ) {}

    /**
     * Display exams for a product
     */
    public function index(Product $product, ExamSessionManager $sessionManager): Response
    {
        $course = $product->course()->firstOrFail();
        $sessionState = $sessionManager->load($product)?->toSessionArray();
        $userExams = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();
        $inProgressAttempt = $userExams->first(fn (Assessment $attempt) => $this->isAttemptResumable($attempt));
        $exam = ExamSetting::with('examType')
            ->where('course_id', $course->id)
            ->where('is_active', true)
            ->first();
        $policy = $exam ? $this->policyResolver->resolve($exam) : [];
        $accessState = $exam ? $this->buildExamAccessState($exam, $userExams, $inProgressAttempt) : [
            'canTakeExam' => false,
            'cooldownEndsAt' => null,
        ];
        $historicalSummary = $this->getHistoricalSummary($product);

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
            'cooldownMinutes' => $exam->cooldown_minutes,
            'policy' => $policy,
        ] : null;

        $routeMap = [
            'study-notes' => 'learn.study-notes.index',
            'lesson' => 'learn.lessons.index',
            'practice-quiz' => 'learn.objectives.index',
            'exam' => 'learn.exams.index',
            'flashcards' => 'learn.resources.flashcards',
            'videos' => 'learn.resources.videos',
            'resources' => 'learn.resources.index',
            'activities' => null,
        ];

        $types = $product->productTypes()
            ->where('is_active', true)
            ->orderBy('product_product_type.sort_order', 'asc')
            ->orderBy('product_types.name', 'asc')
            ->get()
            ->map(fn ($type) => [
                'id' => $type->id,
                'name' => $type->name,
                'slug' => $type->slug,
                'route' => $routeMap[$type->slug] ?? null,
            ])
            ->values()
            ->all();

        return Inertia::render('learn/exams/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug, 'types' => $types],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'examSettings' => $examSettings,
            'historicalSummary' => $historicalSummary,
            'userExams' => $userExams->map(fn ($attempt) => [
                'id' => $attempt->id,
                'status' => $attempt->status,
                'score' => (float) ($attempt->score ?? 0),
                'correct_answers' => (int) ($attempt->correct_answers ?? 0),
                'total_questions' => (int) ($attempt->total_questions ?? 0),
                'duration' => (int) ($attempt->duration_seconds ?? 0),
                'created_at' => optional($attempt->created_at)->toIso8601String(),
                'can_resume' => $this->isAttemptResumable($attempt),
            ])->values()->all(),
        ]);
    }

    public function attempts(Product $product): Response
    {
        $course = $product->course()->firstOrFail();
        $userExams = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->orderByDesc('created_at')
            ->limit(self::MAX_ATTEMPT_ROWS)
            ->get();
        $historicalSummary = $this->getHistoricalSummary($product);

        return Inertia::render('learn/exams/Attempts', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'historicalSummary' => $historicalSummary,
            'attempts' => $userExams->map(fn ($attempt) => [
                'id' => $attempt->id,
                'status' => $attempt->status,
                'score' => (float) ($attempt->score ?? 0),
                'correct_answers' => (int) ($attempt->correct_answers ?? 0),
                'total_questions' => (int) ($attempt->total_questions ?? 0),
                'duration' => (int) ($attempt->duration_seconds ?? 0),
                'created_at' => optional($attempt->created_at)->toIso8601String(),
                'can_resume' => $this->isAttemptResumable($attempt),
            ])->values()->all(),
        ]);
    }

    public function start(
        Product $product,
        ExamSetting $examSetting,
        ExamSessionManager $sessionManager,
        ExamEngineFactory $engineFactory
    ): RedirectResponse {
        $course = $product->course()->firstOrFail();
        if ($examSetting->course_id !== $course->id || ! $examSetting->is_active) {
            return redirect()->route('learn.exams.index', $product->slug);
        }

        $recentAttempts = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->latest('id')
            ->limit(20)
            ->get();
        $inProgressAttempt = $recentAttempts
            ->where('status', 'in_progress')
            ->first(fn (Assessment $attempt) => $this->isAttemptResumable($attempt));

        if ($inProgressAttempt) {
            return redirect()->route('learn.exams.resume', [$product->slug, $inProgressAttempt->id]);
        }
        $accessState = $this->buildExamAccessState($examSetting, $recentAttempts, null);
        if (! $accessState['canTakeExam']) {
            return redirect()->route('learn.exams.index', $product->slug);
        }
        $engine = $engineFactory->forSetting($examSetting);
        $state = $engine->startAttempt($examSetting, auth()->user(), $product);
        $sessionManager->persist($product, $state);
        $this->statePersistence->syncAssessmentState($state->assessmentId, auth()->id(), $state->toSessionArray());

        return redirect()->route('learn.exams.take', $product->slug);
    }

    public function resume(
        Product $product,
        $assessment,
        ExamSessionManager $sessionManager,
        ExamEngineFactory $engineFactory
    ): RedirectResponse {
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

        $sessionState = $sessionManager->load($product)?->toSessionArray();
        if (is_array($sessionState) && ($sessionState['assessment_id'] ?? '') === (string) $attempt->id) {
            return redirect()->route('learn.exams.take', $product->slug);
        }

        $setting = $attempt->examSetting ?: ExamSetting::query()->with('examType')->find((int) $attempt->exam_setting_id);
        if (! $setting) {
            return redirect()->route('learn.exams.index', $product->slug);
        }
        $engine = $engineFactory->forSetting($setting);
        $resume = $engine->resumeAttempt($attempt, $product);
        if (! $resume) {
            return redirect()->route('learn.exams.index', $product->slug);
        }
        $resumeState = $resume->toSessionArray();
        $resumeState['policy'] = $this->policyResolver->resolveFromState($resumeState, $setting);
        $resume = ExamState::fromSessionArray($resumeState);

        $sessionManager->persist($product, $resume);
        $this->statePersistence->syncAssessmentState($attempt->id, (int) auth()->id(), $resume->toSessionArray());

        return redirect()->route('learn.exams.take', $product->slug);
    }

    public function take(Product $product, ExamSessionManager $sessionManager): RedirectResponse|Response
    {
        $state = $sessionManager->load($product)?->toSessionArray();
        if (! $state || empty($state['question_ids'])) {
            return redirect()->route('learn.exams.index', $product->slug);
        }

        $course = $product->course()->firstOrFail();
        $assessmentAttempt = ($state['assessment_id'] ?? '') !== ''
            ? Assessment::query()->find($state['assessment_id'])
            : null;

        // A session without a resolvable attempt (legacy/corrupted payload) can never
        // submit: its action URLs would fail the whereUuid route constraints before any
        // controller cleanup runs. Clear it so the user can resume or start fresh.
        if (! $assessmentAttempt) {
            $sessionManager->clear($product);

            return redirect()->route('learn.exams.index', $product->slug);
        }
        $examSetting = isset($state['exam_setting_id']) ? ExamSetting::query()->with('examType')->find((int) $state['exam_setting_id']) : null;
        $policy = $this->policyResolver->resolveFromState($state, $examSetting);
        $durationLimitSeconds = $this->resolveDurationLimitSeconds($state, $assessmentAttempt);

        if ($this->isAssessmentExpired($assessmentAttempt, (int) ($state['total_elapsed'] ?? 0), $durationLimitSeconds)) {
            $this->finalizeAssessment($assessmentAttempt, (int) ($state['total_elapsed'] ?? 0));
            $sessionManager->clear($product);

            return redirect()->route('learn.exams.results', [$product->slug, $assessmentAttempt->id]);
        }

        $currentIndex = (int) ($state['current_index'] ?? 0);
        $questionId = $state['question_ids'][$currentIndex] ?? null;
        if ($questionId === null) {
            return redirect()->route('learn.exams.results', [$product->slug, $assessmentAttempt->id]);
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
            'assessment' => ['id' => (string) $assessmentAttempt->id],
            'response' => ['id' => $currentIndex + 1],
            'question' => $question,
            'progress' => (($assessmentAttempt?->total_questions ?? 0) > 0)
                ? ($currentIndex / $assessmentAttempt->total_questions) * 100
                : 0,
            'currentQuestionNumber' => $currentIndex + 1,
            'totalQuestions' => (int) ($assessmentAttempt?->total_questions ?? count($state['question_ids'])),
            'answeredCount' => count($state['answers'] ?? []),
            'initialTimeElapsed' => (int) ($state['total_elapsed'] ?? 0),
            'stateVersion' => (int) ($state['state_version'] ?? 0),
            'previouslyAnsweredQuestions' => $previouslyAnsweredQuestions,
            'durationLimit' => $durationLimitSeconds,
            'policy' => $policy,
        ]);
    }

    public function submitAnswer(
        Request $request,
        Product $product,
        string $assessment,
        ExamSessionManager $sessionManager,
        ExamEngineFactory $engineFactory,
        ExamStateGuardService $stateGuard
    ): JsonResponse {
        $state = $sessionManager->load($product)?->toSessionArray();
        if (! $state) {
            return response()->json(['message' => 'Exam session not found.'], 422);
        }

        // Attempts are always created by start(); a session whose assessment_id is
        // missing (or a legacy non-UUID value normalized away by ExamState) cannot
        // match the client's attempt, so it falls through to the mismatch handling.
        if (($state['assessment_id'] ?? '') !== $assessment) {
            $this->logExamIntegrityEvent('assessment_session_mismatch', $product, $assessment, [
                'state_assessment_id' => (string) ($state['assessment_id'] ?? ''),
            ]);
            $sessionManager->clear($product);

            return response()->json(['message' => 'Exam session mismatch. Refresh and retry.'], 422);
        }

        $assessmentAttempt = Assessment::query()->find($state['assessment_id']);
        $examSetting = isset($state['exam_setting_id']) ? ExamSetting::query()->with('examType')->find((int) $state['exam_setting_id']) : null;
        $policy = $this->policyResolver->resolveFromState($state, $examSetting);
        $durationLimitSeconds = $this->resolveDurationLimitSeconds($state, $assessmentAttempt);
        if ($this->isAssessmentExpired($assessmentAttempt, (int) ($state['total_elapsed'] ?? 0), $durationLimitSeconds)) {
            if ($assessmentAttempt) {
                $this->finalizeAssessment($assessmentAttempt, (int) ($state['total_elapsed'] ?? 0));
            }

            $sessionManager->clear($product);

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
            'state_version' => ['required', 'integer', 'min:0'],
            'idempotency_key' => ['required', 'string', 'max:120'],
        ]);
        $clientStateVersion = (int) $validated['state_version'];
        $serverStateVersion = (int) ($state['state_version'] ?? 0);
        if ($clientStateVersion !== $serverStateVersion) {
            $this->logExamIntegrityEvent('stale_state_version', $product, $assessment, [
                'client_state_version' => $clientStateVersion,
                'server_state_version' => $serverStateVersion,
            ]);

            return response()->json([
                'message' => 'Exam state is out of date. Refresh to continue safely.',
                'state_version' => $serverStateVersion,
            ], 409);
        }
        if ($stateGuard->isDuplicateIdempotencyKey($state, (string) $validated['idempotency_key'])) {
            return response()->json([
                'duplicate' => true,
                'state_version' => $serverStateVersion,
            ]);
        }
        $state = $stateGuard->registerIdempotencyKey($state, (string) $validated['idempotency_key']);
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
            $reviewIndex = isset($validated['review_index']) ? (int) $validated['review_index'] : null;
            if ($reviewIndex !== null && $reviewIndex >= $currentIndex) {
                return response()->json(['message' => 'Invalid review index for current exam state.'], 422);
            }
            $engine = $examSetting ? $engineFactory->forSetting($examSetting) : app(LinearPracticeEngine::class);
            $engineState = ExamState::fromSessionArray($state);
            $updatedState = $engine->updateReviewedResponse($engineState, [
                'response_id' => $validated['response_id'] ?? null,
                'review_index' => $validated['review_index'] ?? null,
                'question_id' => $submittedQuestionId,
                'selected_options' => $validated['selected_options'] ?? [],
            ]);
            if ($updatedState->stateVersion === $engineState->stateVersion) {
                return response()->json(['message' => 'Unable to update this answer in current exam state.'], 422);
            }
            $state = $updatedState->toSessionArray();
            $sessionManager->persist($product, ExamState::fromSessionArray($state));
            $this->statePersistence->syncAssessmentState($state['assessment_id'], (int) auth()->id(), $state);

            return response()->json([
                'updated' => true,
                'currentQuestionNumber' => $currentIndex + 1,
                'answeredCount' => count($state['answers'] ?? []),
                'state_version' => (int) ($state['state_version'] ?? 0),
            ]);
        }

        if ($isEmptySelection && ! (bool) ($policy['allow_skip'] ?? false)) {
            return response()->json(['message' => 'Skipping questions is disabled for this exam type.'], 422);
        }

        $engine = $examSetting ? $engineFactory->forSetting($examSetting) : app(LinearPracticeEngine::class);
        $engineState = ExamState::fromSessionArray($state);
        $engineState = $engine->submitResponse($engineState, [
            'selected_options' => $validated['selected_options'] ?? [],
            'duration' => (int) ($validated['duration'] ?? 0),
            'response_id' => $validated['response_id'] ?? null,
        ]);
        $state = $engineState->toSessionArray();

        $this->sessionService->extendQuestionPoolIfNeeded((int) $product->course_id, $state);
        $targetQuestionCount = (int) ($state['target_question_count'] ?? count($state['question_ids'] ?? []));
        $isWeightedSelection = (bool) ($state['use_weighted_selection'] ?? false);

        $sessionManager->persist($product, ExamState::fromSessionArray($state));
        $this->statePersistence->syncAssessmentState($state['assessment_id'], (int) auth()->id(), $state);
        $isDone = $state['current_index'] >= count($state['question_ids']);
        if ($isWeightedSelection) {
            $isDone = $isDone || $state['current_index'] >= $targetQuestionCount;
        }
        if ($isDone) {
            if ((bool) ($policy['allow_review_before_submit'] ?? false)) {
                $lastIndex = max(0, count($state['question_ids']) - 1);
                $state['current_index'] = $lastIndex;
                $state = $stateGuard->bumpStateVersion($state);
                $sessionManager->persist($product, ExamState::fromSessionArray($state));
                $this->statePersistence->syncAssessmentState($state['assessment_id'], (int) auth()->id(), $state);

                $reviewQuestionId = $state['question_ids'][$lastIndex] ?? null;
                $reviewQuestion = $reviewQuestionId === 0
                    ? ($state['mock_question'] ?? null)
                    : $this->loadQuestion((int) $reviewQuestionId);

                return response()->json([
                    'completed' => false,
                    'review_ready' => true,
                    'question' => $reviewQuestion,
                    'response' => ['id' => $lastIndex + 1],
                    'progress' => 100,
                    'currentQuestionNumber' => $lastIndex + 1,
                    'totalQuestions' => (int) ($assessmentAttempt?->total_questions ?? count($state['question_ids'])),
                    'answeredCount' => (int) ($assessmentAttempt?->answered_questions ?? count($state['answers'])),
                    'state_version' => (int) ($state['state_version'] ?? 0),
                ]);
            }

            if (isset($assessmentAttempt) && $assessmentAttempt) {
                $engine->finalize(ExamState::fromSessionArray($state));
            }

            return response()->json([
                'completed' => true,
                'redirect' => route('learn.exams.results', [$product->slug, $assessment]),
            ]);
        }

        $nextQuestion = $engine->nextQuestion(ExamState::fromSessionArray($state));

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
            'state_version' => (int) ($state['state_version'] ?? 0),
        ]);
    }

    public function pause(Product $product, string $assessment): JsonResponse
    {
        $validated = request()->validate([
            'state_version' => ['required', 'integer', 'min:0'],
            'idempotency_key' => ['required', 'string', 'max:120'],
        ]);
        $attempt = Assessment::query()
            ->where('id', $assessment)
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->first();

        if (! $attempt) {
            $this->logExamIntegrityEvent('pause_not_found', $product, $assessment);

            return response()->json(['message' => 'Assessment not found.'], 404);
        }
        $serverStateVersion = Schema::hasColumn('assessments', 'state_version')
            ? (int) ($attempt->state_version ?? 0)
            : (int) $validated['state_version'];
        if ((int) $validated['state_version'] !== $serverStateVersion) {
            $this->logExamIntegrityEvent('pause_stale_state_version', $product, $assessment, [
                'client_state_version' => (int) $validated['state_version'],
                'server_state_version' => $serverStateVersion,
            ]);

            return response()->json([
                'message' => 'Exam state is out of date. Refresh to continue safely.',
                'state_version' => $serverStateVersion,
            ], 409);
        }

        $authoritativeDuration = max(
            (int) ($attempt->duration_seconds ?? 0),
            $this->computeAuthoritativeElapsedSeconds($attempt)
        );

        $updates = [
            'status' => 'paused',
            'paused_at' => now(),
            'duration_seconds' => $authoritativeDuration,
        ];
        if (Schema::hasColumn('assessments', 'state_version')) {
            $updates['state_version'] = (int) $attempt->state_version + 1;
        }
        $attempt->update($updates);
        $this->logExamIntegrityEvent('assessment_paused', $product, $assessment, [
            'duration_seconds' => $authoritativeDuration,
        ]);

        return response()->json([
            'status' => 'paused',
            'assessment' => $assessment,
            'state_version' => Schema::hasColumn('assessments', 'state_version')
                ? (int) $attempt->state_version
                : (int) $validated['state_version'],
        ]);
    }

    public function end(Product $product, string $assessment): JsonResponse
    {
        $validated = request()->validate([
            'state_version' => ['required', 'integer', 'min:0'],
            'idempotency_key' => ['required', 'string', 'max:120'],
        ]);
        $attempt = Assessment::query()
            ->where('id', $assessment)
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->first();

        if (! $attempt) {
            $this->logExamIntegrityEvent('end_not_found', $product, $assessment);

            return response()->json(['message' => 'Assessment not found.'], 404);
        }
        $serverStateVersion = Schema::hasColumn('assessments', 'state_version')
            ? (int) ($attempt->state_version ?? 0)
            : (int) $validated['state_version'];
        if ((int) $validated['state_version'] !== $serverStateVersion) {
            $this->logExamIntegrityEvent('end_stale_state_version', $product, $assessment, [
                'client_state_version' => (int) $validated['state_version'],
                'server_state_version' => $serverStateVersion,
            ]);

            return response()->json([
                'message' => 'Exam state is out of date. Refresh to continue safely.',
                'state_version' => $serverStateVersion,
            ], 409);
        }

        $authoritativeDuration = max(
            (int) ($attempt->duration_seconds ?? 0),
            $this->computeAuthoritativeElapsedSeconds($attempt)
        );

        $updates = [
            'status' => 'completed',
            'completed_at' => now(),
            'duration_seconds' => $authoritativeDuration,
        ];
        if (Schema::hasColumn('assessments', 'state_version')) {
            $updates['state_version'] = (int) $attempt->state_version + 1;
        }
        $attempt->update($updates);
        $this->logExamIntegrityEvent('assessment_ended', $product, $assessment, [
            'duration_seconds' => $authoritativeDuration,
        ]);

        return response()->json([
            'completed' => true,
            'redirect' => route('learn.exams.results', [$product->slug, $assessment]),
            'state_version' => Schema::hasColumn('assessments', 'state_version')
                ? (int) $attempt->state_version
                : (int) $validated['state_version'],
        ]);
    }

    public function heartbeat(
        Request $request,
        Product $product,
        string $assessment,
        ExamSessionManager $sessionManager
    ): JsonResponse {
        $validated = $request->validate([
            'elapsed' => ['required', 'integer', 'min:0'],
        ]);

        $attempt = Assessment::query()
            ->where('id', $assessment)
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->first();

        if (! $attempt) {
            $this->logExamIntegrityEvent('heartbeat_not_found', $product, $assessment);

            return response()->json(['message' => 'Assessment not found.'], 404);
        }

        $authoritativeElapsed = max(
            (int) $validated['elapsed'],
            $this->computeAuthoritativeElapsedSeconds($attempt)
        );
        $safeElapsed = max(0, (int) $authoritativeElapsed);

        $attempt->update([
            'duration_seconds' => max((int) $attempt->duration_seconds, $safeElapsed),
        ]);

        $state = $sessionManager->load($product)?->toSessionArray();
        if (is_array($state) && ($state['assessment_id'] ?? '') === (string) $attempt->id) {
            $state['total_elapsed'] = max((int) ($state['total_elapsed'] ?? 0), $safeElapsed);
            $sessionManager->persist($product, ExamState::fromSessionArray($state));
            $this->statePersistence->syncAssessmentState($attempt->id, (int) auth()->id(), $state);
        }

        return response()->json(['ok' => true]);
    }

    public function results(Product $product, string $exam, ExamSessionManager $sessionManager): RedirectResponse|Response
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

        // Only clear the session that belongs to this assessment — viewing an old
        // result must not wipe a different in-progress attempt for the same product.
        $sessionState = $sessionManager->load($product)?->toSessionArray();
        if (($sessionState['assessment_id'] ?? '') === (string) $assessment->id) {
            $sessionManager->clear($product);
        }

        EloquentCollection::make(
            $assessment->assessmentResponses
                ->pluck('questionable')
                ->filter(fn ($questionable) => $questionable instanceof Question)
                ->values()
        )->loadMissing('concepts.topics.objective.domain', 'topics.objective.domain');
        $summaries = $this->buildPerformanceSummaries($assessment->assessmentResponses);
        $advancedAnalytics = $this->buildAdvancedAnalytics($assessment->assessmentResponses);
        $historicalSummary = $this->getHistoricalSummary($product);

        $routeMap = [
            'study-notes' => 'learn.study-notes.index',
            'lesson' => 'learn.lessons.index',
            'practice-quiz' => 'learn.objectives.index',
            'exam' => 'learn.exams.index',
            'flashcards' => 'learn.resources.flashcards',
            'videos' => 'learn.resources.videos',
            'resources' => 'learn.resources.index',
            'activities' => null,
        ];
        $types = $product->productTypes()
            ->where('is_active', true)
            ->orderBy('product_product_type.sort_order', 'asc')
            ->orderBy('product_types.name', 'asc')
            ->get()
            ->map(fn ($type) => [
                'id' => $type->id,
                'name' => $type->name,
                'slug' => $type->slug,
                'route' => $routeMap[$type->slug] ?? null,
            ])
            ->values()
            ->all();

        $policy = $this->resolvePolicyFromAssessment($assessment);

        return Inertia::render('learn/exams/Report', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug, 'types' => $types],
            'can_review' => (bool) ($policy['allow_review_after_submit'] ?? false),
            'passing_percentage' => (float) ($assessment->examSetting?->passing_percentage ?? 70.0),
            'exam_type_name' => $assessment->examSetting?->examType?->name,
            'assessment' => [
                'id' => $assessment->id,
                'status' => $assessment->status,
                'score' => (float) ($assessment->score ?? 0),
                'correct_answers' => (int) ($assessment->correct_answers ?? 0),
                'total_questions' => (int) ($assessment->total_questions ?? 0),
                'answered_questions' => (int) ($assessment->answered_questions ?? 0),
                'duration_seconds' => (int) ($assessment->duration_seconds ?? 0),
                'started_at' => optional($assessment->started_at)->toIso8601String(),
                'completed_at' => optional($assessment->completed_at)->toIso8601String(),
            ],
            'summary' => $summaries,
            'advancedAnalytics' => $advancedAnalytics,
            'historicalSummary' => $historicalSummary,
            'actionPlan' => $this->buildActionPlan($assessment->assessmentResponses),
        ]);
    }

    /**
     * Group missed questions by domain -> objective so the report can link
     * each gap straight to its practice quiz. A question may map to several
     * topics; it is counted once per objective (and once per domain).
     */
    private function buildActionPlan(Collection $responses): array
    {
        $domains = [];

        foreach ($responses as $response) {
            $question = $response->questionable;
            if (! $question instanceof Question) {
                continue;
            }

            $objectiveEntries = [];
            foreach ($question->allTopics() as $topic) {
                $objective = $topic->objective;
                $domain = $objective?->domain;
                if (! $objective || ! $domain) {
                    continue;
                }

                $objectiveKey = (string) $objective->id;
                $objectiveEntries[$objectiveKey] ??= ['objective' => $objective, 'domain' => $domain, 'topics' => []];
                $objectiveEntries[$objectiveKey]['topics'][(string) $topic->id] = $topic;
            }

            $countedDomains = [];
            foreach ($objectiveEntries as $objectiveKey => $entry) {
                $domain = $entry['domain'];
                $domainKey = (string) $domain->id;
                $domains[$domainKey] ??= [
                    'id' => $domain->id,
                    'name' => $domain->name,
                    'total' => 0,
                    'correct' => 0,
                    'objectives' => [],
                ];
                if (! isset($countedDomains[$domainKey])) {
                    $countedDomains[$domainKey] = true;
                    $domains[$domainKey]['total']++;
                    if ($response->is_correct) {
                        $domains[$domainKey]['correct']++;
                    }
                }

                $objective = $entry['objective'];
                $domains[$domainKey]['objectives'][$objectiveKey] ??= [
                    'id' => $objective->id,
                    'number' => $objective->number,
                    'name' => $objective->name,
                    'slug' => $objective->slug,
                    'total' => 0,
                    'correct' => 0,
                    'missedTopics' => [],
                ];
                $domains[$domainKey]['objectives'][$objectiveKey]['total']++;
                if ($response->is_correct) {
                    $domains[$domainKey]['objectives'][$objectiveKey]['correct']++;
                } else {
                    foreach ($entry['topics'] as $topicKey => $topic) {
                        $domains[$domainKey]['objectives'][$objectiveKey]['missedTopics'][$topicKey] = [
                            'name' => $topic->name,
                            'slug' => $topic->slug,
                        ];
                    }
                }
            }
        }

        return collect($domains)
            ->map(function (array $domain) {
                $objectives = collect($domain['objectives'])
                    ->filter(fn (array $objective) => $objective['correct'] < $objective['total'])
                    ->map(fn (array $objective) => [
                        ...$objective,
                        'accuracy' => (int) round(($objective['correct'] / $objective['total']) * 100),
                        'missedTopics' => array_values($objective['missedTopics']),
                    ])
                    ->sortBy([['accuracy', 'asc'], ['total', 'desc']])
                    ->values()
                    ->all();

                return [
                    'id' => $domain['id'],
                    'name' => $domain['name'],
                    'total' => $domain['total'],
                    'correct' => $domain['correct'],
                    'accuracy' => $domain['total'] > 0 ? (int) round(($domain['correct'] / $domain['total']) * 100) : 0,
                    'objectives' => $objectives,
                ];
            })
            ->filter(fn (array $domain) => count($domain['objectives']) > 0)
            ->sortBy('accuracy')
            ->values()
            ->all();
    }

    public function review(Product $product, string $exam): RedirectResponse|Response
    {
        $assessment = Assessment::query()
            ->with(['assessmentResponses' => fn ($q) => $q->orderBy('id')->with(['questionable.type', 'questionable.difficulty', 'questionable.bloom', 'questionable.concepts.topics', 'questionable.topics']), 'examSetting.examType'])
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
                    'question' => (function () use ($question): array {
                        $shuffled = OptionShuffler::shuffle(
                            $question->id,
                            is_array($question->options) ? $question->options : [],
                            is_array($question->justifications) ? $question->justifications : []
                        );

                        return [
                            'id' => $question->id,
                            'content' => $question->content,
                            'type_id' => $question->type_id,
                            'type' => $question->type ? ['id' => $question->type->id, 'name' => $question->type->name] : null,
                            'difficulty' => $question->difficulty ? ['id' => $question->difficulty->id, 'name' => $question->difficulty->name] : null,
                            'bloom' => $question->bloom ? ['id' => $question->bloom->id, 'name' => $question->bloom->name] : null,
                            'topics' => $question->allTopics()->map(fn ($t) => ['id' => $t->id, 'name' => $t->name])->values()->all(),
                            'options' => $shuffled['options'],
                            'correct_options' => $question->correct_options ?? [],
                            'justifications' => $shuffled['justifications'],
                            'explanation' => implode("\n\n", array_filter(
                                $shuffled['justifications'],
                                fn ($j) => is_string($j) && trim($j) !== ''
                            )),
                        ];
                    })(),
                ];
            })
            ->values()
            ->all();

        return Inertia::render('learn/exams/Review', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'assessment' => [
                'id' => $assessment->id,
                'responses' => $responses,
            ],
        ]);
    }

    private function loadQuestion(int $questionId): ?array
    {
        $question = Cache::remember("exam:question:{$questionId}", 1800, function () use ($questionId) {
            return Question::query()
                ->with(['type:id,name', 'difficulty:id,name', 'bloom:id,name'])
                ->find($questionId);
        });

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

    /**
     * Builds the exam historical summary shared by index() and attempts(). Score-level
     * stats (count/average/best/latest/improvement/trend) are computed from every completed
     * exam via a lightweight column-only query. The domain/topic/objective/bloom breakdown
     * needs full response data to compute, so it's bounded to the most recent
     * HISTORICAL_BREAKDOWN_LIMIT completed exams instead of eager-loading the user's entire
     * history — a user with hundreds of completed exams would otherwise trigger a query
     * pulling thousands of response rows through several joined relations on every page load.
     */
    private function getHistoricalSummary(Product $product): array
    {
        $scoreAssessments = Assessment::query()
            ->select(['id', 'score', 'completed_at'])
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->where('status', 'completed')
            ->orderBy('created_at')
            ->get();

        $breakdownAssessments = Assessment::query()
            ->with(['assessmentResponses' => fn ($q) => $q
                ->where('questionable_type', Question::class)
                ->orderBy('id')
                ->with([
                    'questionable.concepts.topics.objective.domain',
                    'questionable.topics.objective.domain',
                ]),
            ])
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->where('status', 'completed')
            ->orderByDesc('created_at')
            ->limit(self::HISTORICAL_BREAKDOWN_LIMIT)
            ->get();

        return $this->buildHistoricalSummary($scoreAssessments, $breakdownAssessments);
    }

    /**
     * @param  Collection<int, Assessment>  $scoreAssessments  Every completed exam, oldest to newest, score-only columns.
     * @param  Collection<int, Assessment>  $breakdownAssessments  Most recent completed exams with response data eager-loaded.
     */
    private function buildHistoricalSummary(Collection $scoreAssessments, Collection $breakdownAssessments): array
    {
        $attempts = $scoreAssessments->count();
        $hasPrevious = $attempts > 1;
        $scores = $scoreAssessments->map(fn ($assessment) => (float) ($assessment->score ?? 0))->values();
        $averageScore = $attempts > 0 ? round($scores->avg(), 1) : 0.0;
        $bestScore = $attempts > 0 ? round($scores->max(), 1) : 0.0;
        $latestAssessment = $scoreAssessments->last();
        $latestScore = $latestAssessment ? round((float) ($latestAssessment->score ?? 0), 1) : 0.0;
        $lastThreeAverage = $scores->take(-3)->avg();
        $firstThreeAverage = $scores->take(3)->avg();
        $improvement = ($lastThreeAverage !== null && $firstThreeAverage !== null)
            ? round($lastThreeAverage - $firstThreeAverage, 1)
            : 0.0;

        $allResponses = $breakdownAssessments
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

        $trend = $scoreAssessments->map(fn ($assessment) => [
            'id' => (string) $assessment->id,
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
                'blooms' => [
                    'strengths' => array_values($overall['blooms']['strengths'] ?? []),
                    'weaknesses' => array_values($overall['blooms']['weaknesses'] ?? []),
                ],
            ],
            'recommendations' => array_values(array_slice(array_unique($recommendations), 0, 4)),
        ];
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
        return $this->sessionService->isAssessmentExpired($assessment, $sessionElapsedSeconds, $durationLimitSeconds);
    }

    private function finalizeAssessment(Assessment $assessment, int $elapsedSeconds): void
    {
        $authoritativeDuration = max(
            (int) $assessment->duration_seconds,
            $elapsedSeconds,
            $this->sessionService->computeAuthoritativeElapsedSeconds($assessment)
        );

        $assessment->update([
            'status' => 'completed',
            'completed_at' => now(),
            'duration_seconds' => $authoritativeDuration,
        ]);
    }

    private function resolvePolicyFromAssessment(Assessment $assessment): array
    {
        $metadata = is_array($assessment->metadata) ? $assessment->metadata : [];
        $state = is_array($metadata['exam_state'] ?? null) ? $metadata['exam_state'] : [];

        return $this->policyResolver->resolveFromState($state, $assessment->examSetting);
    }

    private function buildExamAccessState(ExamSetting $exam, Collection $attempts, ?Assessment $inProgressAttempt): array
    {
        return $this->examAccess->forAttempts($exam, $attempts, $inProgressAttempt);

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

    private function isAttemptResumable(Assessment $attempt): bool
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
                ->where(function ($q) use ($course) {
                    $q->whereHas('concepts.topics.objective.domain', fn ($q) => $q->where('course_id', $course->id))
                        ->orWhereHas('topics.objective.domain', fn ($q) => $q->where('course_id', $course->id))
                        ->orWhereHas('objectives.domain', fn ($q) => $q->where('course_id', $course->id))
                        ->orWhereHas('domains', fn ($q) => $q->where('course_id', $course->id));
                });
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
        $policy = $examSetting ? $this->policyResolver->resolve($examSetting) : [];

        $answers = $responses->map(fn (AssessmentResponse $response) => [
            'question_id' => (int) $response->questionable_id,
            'selected_options' => $response->selected_options ?? [],
            'is_correct' => (bool) $response->is_correct,
        ])->values()->all();

        return [
            'assessment_id' => (string) $attempt->id,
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
            'state_version' => (int) ($attempt->state_version ?? 0),
            'idempotency_keys' => [],
        ];
    }

    private function buildPerformanceSummaries(Collection $responses): array
    {
        $topicStats = [];
        $objectiveStats = [];
        $domainStats = [];
        $bloomStats = [];

        foreach ($responses as $response) {
            $question = $response->questionable;
            if (! $question instanceof Question) {
                continue;
            }

            // A question's topics can share an objective/domain; count each question
            // once per objective and once per domain so accuracy here matches
            // buildActionPlan (topics are already unique per question via allTopics()).
            $countedObjectives = [];
            $countedDomains = [];
            foreach ($question->allTopics() as $topic) {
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
                if ($objective) {
                    $objectiveKey = (string) $objective->id;
                    if (! isset($objectiveStats[$objectiveKey])) {
                        $objectiveStats[$objectiveKey] = [
                            'id' => $objective->id,
                            'name' => $objective->name,
                            'total' => 0,
                            'correct' => 0,
                        ];
                    }

                    if (! isset($countedObjectives[$objectiveKey])) {
                        $countedObjectives[$objectiveKey] = true;
                        $objectiveStats[$objectiveKey]['total']++;
                        if ($response->is_correct) {
                            $objectiveStats[$objectiveKey]['correct']++;
                        }
                    }
                }

                $domain = $objective?->domain;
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

                    if (! isset($countedDomains[$domainKey])) {
                        $countedDomains[$domainKey] = true;
                        $domainStats[$domainKey]['total']++;
                        if ($response->is_correct) {
                            $domainStats[$domainKey]['correct']++;
                        }
                    }
                }
            }

            $bloom = $question->bloom;
            if ($bloom) {
                $bloomKey = (string) $bloom->id;
                if (! isset($bloomStats[$bloomKey])) {
                    $bloomStats[$bloomKey] = [
                        'id' => $bloom->id,
                        'name' => $bloom->name,
                        'total' => 0,
                        'correct' => 0,
                    ];
                }
                $bloomStats[$bloomKey]['total']++;
                if ($response->is_correct) {
                    $bloomStats[$bloomKey]['correct']++;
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
        $blooms = $normalize($bloomStats);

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
            'blooms' => [
                'performance' => $blooms->sortByDesc('accuracy')->values()->all(),
                'strengths' => $blooms->sortByDesc('accuracy')->take(3)->values()->all(),
                'weaknesses' => $blooms->sortBy('accuracy')->take(3)->values()->all(),
            ],
        ];
    }

    private function buildAdvancedAnalytics(Collection $responses): array
    {
        $questionResponses = $responses
            ->filter(fn ($response) => $response->questionable instanceof Question)
            ->values();

        $correct = $questionResponses->where('is_correct', true)->values();
        $incorrect = $questionResponses->where('is_correct', false)->values();
        $avgCorrectTime = $correct->avg('response_time_seconds');
        $avgIncorrectTime = $incorrect->avg('response_time_seconds');

        $confidenceSignals = [
            'high_confidence_wrong' => $questionResponses
                ->filter(fn ($r) => ! $r->is_correct && (int) ($r->response_time_seconds ?? 0) < 20)
                ->count(),
            'low_confidence_correct' => $questionResponses
                ->filter(fn ($r) => $r->is_correct && (int) ($r->response_time_seconds ?? 0) > 90)
                ->count(),
        ];

        return [
            'time_analysis' => [
                'avg_correct_seconds' => (int) round((float) ($avgCorrectTime ?? 0)),
                'avg_incorrect_seconds' => (int) round((float) ($avgIncorrectTime ?? 0)),
            ],
            'confidence_signals' => $confidenceSignals,
        ];
    }

    private function computeAuthoritativeElapsedSeconds(Assessment $attempt): int
    {
        if (! $attempt->started_at) {
            return max(0, (int) ($attempt->duration_seconds ?? 0));
        }

        $startedTimestamp = (int) $attempt->started_at->getTimestamp();
        $nowTimestamp = now()->getTimestamp();
        $elapsedSeconds = abs($nowTimestamp - $startedTimestamp);

        return max(0, $elapsedSeconds);
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function logExamIntegrityEvent(string $event, Product $product, string $assessmentId, array $context = []): void
    {
        Log::channel('security')->warning('exam_integrity_event', array_merge([
            'event' => $event,
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'assessment_id' => $assessmentId,
        ], $context));
    }
}
