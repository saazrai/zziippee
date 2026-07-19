<?php

namespace App\Http\Controllers\Api\V1;

use App\Exam\DTO\ExamState;
use App\Exam\Factories\ExamEngineFactory;
use App\Exam\Support\OptionShuffler;
use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\ExamSetting;
use App\Models\Product;
use App\Models\Question;
use App\Services\ExamAccessService;
use App\Services\ExamPolicyResolver;
use App\Services\ExamSessionService;
use App\Services\ExamStateGuardService;
use App\Services\ExamStatePersistenceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ExamController extends Controller
{
    public function __construct(
        private readonly ExamSessionService $examSessionService,
        private readonly ExamAccessService $examAccess,
    ) {}

    /**
     * List exam settings for a product with policy flags, attempt counts, cooldowns.
     */
    public function index(Request $request, ExamPolicyResolver $policyResolver): JsonResponse
    {
        // Resolve product from route (may be slug string if middleware skipped)
        $productSlug = $request->route('product');
        $product = is_string($productSlug)
            ? Product::where('slug', $productSlug)->firstOrFail()
            : $productSlug;

        // Verify enrollment
        if (! $request->user()->hasAccessToProduct($product)) {
            return ApiResponse::forbidden('You must be enrolled in this course to access exams.');
        }

        $course = $product->course()->firstOrFail();

        // Get active exam settings for the course
        $exam = ExamSetting::with('examType')
            ->where('course_id', $course->id)
            ->where('is_active', true)
            ->first();

        if (! $exam) {
            return ApiResponse::success(null, 'No exams available.');
        }

        // Get user's exam attempts
        $userExams = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Check for in-progress attempt
        $inProgressAttempt = $userExams->first(function ($attempt) {
            return $attempt->status === 'in_progress';
        });

        // Resolve access state
        $policy = $this->buildExamAccessState($exam, $userExams, $inProgressAttempt);

        $examTypeData = [
            'id' => $exam->examType?->id ?? null,
            'name' => $exam->examType?->name ?? null,
            'code' => $exam->examType?->code ?? null,
            'description' => $exam->examType?->description ?? null,
        ];

        return ApiResponse::success([
            'id' => $exam->id,
            'examType' => $examTypeData,
            'exam_type' => $examTypeData,
            'description' => null,
            'questionCount' => (int) $exam->question_count,
            'question_count' => (int) $exam->question_count,
            'duration' => (int) $exam->duration_minutes,
            'duration_minutes' => (int) $exam->duration_minutes,
            'durationForHumans' => $exam->duration_for_humans,
            'duration_for_humans' => $exam->duration_for_humans,
            'passingScore' => (float) $exam->passing_percentage,
            'passing_percentage' => (float) $exam->passing_percentage,
            'maxAttempts' => (int) $exam->max_attempts,
            'max_attempts' => (int) $exam->max_attempts,
            'attemptCount' => $userExams->count(),
            'attempt_count' => $userExams->count(),
            'hasUnlimitedAttempts' => (bool) $exam->has_unlimited_attempts,
            'has_unlimited_attempts' => (bool) $exam->has_unlimited_attempts,
            'cooldownEndsAt' => $policy['cooldownEndsAt'],
            'cooldown_ends_at' => $policy['cooldownEndsAt'],
            'canTakeExam' => $policy['canTakeExam'],
            'can_take_exam' => $policy['canTakeExam'],
            'hasInProgressAttempt' => (bool) $inProgressAttempt,
            'has_in_progress_attempt' => (bool) $inProgressAttempt,
            'inProgressAssessmentId' => $inProgressAttempt?->id,
            'in_progress_assessment_id' => $inProgressAttempt?->id,
            'cooldownMinutes' => (int) $exam->cooldown_minutes,
            'cooldown_minutes' => (int) $exam->cooldown_minutes,
            'policy' => $policyResolver->resolve($exam),
        ]);
    }

    /**
     * Build exam access state based on attempts and cooldowns.
     */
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

    /**
     * Start a new exam attempt or resume an existing in-progress one.
     */
    public function start(Request $request, ExamEngineFactory $engineFactory): JsonResponse
    {
        // Resolve product from route (may be slug string if middleware skipped)
        $productSlug = $request->route('product');
        $product = is_string($productSlug)
            ? Product::where('slug', $productSlug)->firstOrFail()
            : $productSlug;

        $examSettingId = $request->route('examSetting');
        $examSetting = ExamSetting::with('examType')->find($examSettingId);

        if (! $examSetting || $examSetting->course_id !== $product->course_id || ! $examSetting->is_active) {
            return ApiResponse::unprocessable('Invalid exam setting.');
        }

        // Check for existing in-progress attempt
        $recentAttempts = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->latest('id')
            ->limit(20)
            ->get();

        $inProgressAttempt = $recentAttempts->first(function ($attempt) {
            return $attempt->status === 'in_progress';
        });

        if ($inProgressAttempt) {
            // Return existing in-progress attempt instead of creating new one
            $resumeState = $this->loadAssessmentState($inProgressAttempt);
            if (! $resumeState) {
                return ApiResponse::unprocessable('Cannot resume this exam attempt.');
            }

            return ApiResponse::success([
                'assessment_id' => (string) $inProgressAttempt->id,
                'question' => null, // Will be loaded by resume endpoint
                'currentQuestionNumber' => (int) ($resumeState['current_index'] ?? 0) + 1,
                'current_question_number' => (int) ($resumeState['current_index'] ?? 0) + 1,
                'totalQuestions' => (int) ($resumeState['target_question_count'] ?? count($resumeState['question_ids'] ?? [])),
                'total_questions' => (int) ($resumeState['target_question_count'] ?? count($resumeState['question_ids'] ?? [])),
                'answeredCount' => count($resumeState['answers'] ?? []),
                'answered_count' => count($resumeState['answers'] ?? []),
                'deadline_at' => $this->computeDeadlineAt($inProgressAttempt, $examSetting),
                'duration_limit_seconds' => (int) ($examSetting->duration_minutes * 60),
                'state_version' => (int) $inProgressAttempt->state_version,
                'policy' => $resumeState['policy'] ?? [],
            ]);
        }

        // Check access restrictions
        $accessState = $this->buildExamAccessState($examSetting, $recentAttempts, null);
        if (! $accessState['canTakeExam']) {
            return ApiResponse::conflict('You cannot take this exam right now. Please wait for cooldown or complete previous attempts.');
        }

        // Create new assessment
        $assessment = Assessment::query()->create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'exam_setting_id' => $examSetting->id,
            'type' => 'exam',
            'status' => 'in_progress',
            'state_version' => 0,
            'started_at' => now(),
        ]);

        // Initialize exam state via engine
        $engine = $engineFactory->forSetting($examSetting);
        $state = $engine->startAttempt($examSetting, auth()->user(), $product);

        // Persist initial state to DB metadata
        app(ExamStatePersistenceService::class)->syncAssessmentState(
            (string) $assessment->id,
            auth()->id(),
            $state->toSessionArray()
        );

        // Load first question
        $firstQuestionId = $state->questionIds[0] ?? 0;
        $firstQuestion = $this->loadQuestion($firstQuestionId);

        return ApiResponse::success([
            'assessment_id' => (string) $assessment->id,
            'question' => $firstQuestion,
            'currentQuestionNumber' => 1,
            'current_question_number' => 1,
            'totalQuestions' => count($state->questionIds),
            'total_questions' => count($state->questionIds),
            'answeredCount' => 0,
            'answered_count' => 0,
            'deadline_at' => $this->computeDeadlineAt($assessment, $examSetting),
            'duration_limit_seconds' => (int) ($examSetting->duration_minutes * 60),
            'state_version' => 0,
            'policy' => $state->policy,
        ]);
    }

    /**
     * Load exam state from Assessment metadata.
     */
    private function loadAssessmentState(Assessment $assessment): ?array
    {
        $metadata = is_array($assessment->metadata) ? $assessment->metadata : [];
        $stateData = is_array($metadata['exam_state'] ?? null) ? $metadata['exam_state'] : [];

        return empty($stateData['question_ids']) ? null : $stateData;
    }

    /**
     * Compute deadline timestamp for an exam assessment.
     */
    private function computeDeadlineAt(Assessment $assessment, ExamSetting $examSetting): string
    {
        if ($assessment->started_at) {
            return $assessment->started_at->copy()->addMinutes($examSetting->duration_minutes)->toIso8601String();
        }

        return now()->addMinutes($examSetting->duration_minutes)->toIso8601String();
    }

    /**
     * Load a question with cached options.
     */
    private function loadQuestion(int $questionId): ?array
    {
        if ($questionId === 0) {
            return null;
        }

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

    /**
     * Resume an in-progress exam assessment (GET).
     */
    public function resume(Request $request, ExamEngineFactory $engineFactory): JsonResponse
    {
        // Resolve product from route
        $productSlug = $request->route('product');
        $product = is_string($productSlug)
            ? Product::where('slug', $productSlug)->firstOrFail()
            : $productSlug;

        $assessmentId = $request->route('assessment');
        $assessment = Assessment::query()
            ->where('id', $assessmentId)
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->first();

        if (! $assessment) {
            return ApiResponse::notFound('Assessment');
        }

        // Check if assessment is expired
        $examSetting = ExamSetting::with('examType')->find($assessment->exam_setting_id);
        if ($this->isAssessmentExpired($assessment, $examSetting)) {
            $this->finalizeAssessment($assessment);

            return ApiResponse::success([
                'completed' => true,
                'redirect_to' => 'results',
                'assessment_id' => (string) $assessment->id,
                'state_version' => (int) $assessment->state_version,
            ]);
        }

        // Load state from metadata
        $stateData = $this->loadAssessmentState($assessment);
        if (! $stateData) {
            return ApiResponse::unprocessable('Cannot resume this exam attempt.');
        }

        $currentIndex = (int) ($stateData['current_index'] ?? 0);
        $questionIds = $stateData['question_ids'] ?? [];
        $totalQuestions = (int) ($assessment->total_questions ?: ($stateData['target_question_count'] ?? count($questionIds)));
        $answeredCount = count($stateData['answers'] ?? []);

        // Load current question
        $currentQuestionId = $questionIds[$currentIndex] ?? 0;
        $currentQuestion = $this->loadQuestion($currentQuestionId);

        $limitSeconds = $examSetting ? (int) ($examSetting->duration_minutes * 60) : 0;
        $elapsedSeconds = $this->examSessionService->computeAuthoritativeElapsedSeconds($assessment);
        $remainingSeconds = max(0, $limitSeconds - $elapsedSeconds);

        return ApiResponse::success([
            'assessment_id' => (string) $assessment->id,
            'question' => $currentQuestion,
            'currentQuestionNumber' => $currentIndex + 1,
            'current_question_number' => $currentIndex + 1,
            'totalQuestions' => $totalQuestions,
            'total_questions' => $totalQuestions,
            'answeredCount' => $answeredCount,
            'answered_count' => $answeredCount,
            'remaining_seconds' => $remainingSeconds,
            'state_version' => (int) $assessment->state_version,
            'policy' => $stateData['policy'] ?? [],
        ]);
    }

    /**
     * Check if an assessment has expired based on duration.
     */
    private function isAssessmentExpired(Assessment $assessment, ExamSetting $examSetting): bool
    {
        $stateData = $this->loadAssessmentState($assessment) ?? [];
        $sessionElapsed = max(
            (int) ($stateData['total_elapsed'] ?? 0),
            $this->examSessionService->computeAuthoritativeElapsedSeconds($assessment)
        );

        return $this->examSessionService->isExpiredForSetting($assessment, $examSetting, $sessionElapsed);
    }

    /**
     * Finalize an assessment as completed.
     */
    private function finalizeAssessment(Assessment $assessment): void
    {
        $authoritativeDuration = max(
            (int) ($assessment->duration_seconds ?? 0),
            $this->examSessionService->computeAuthoritativeElapsedSeconds($assessment)
        );

        $assessment->update([
            'status' => 'completed',
            'completed_at' => now(),
            'duration_seconds' => $authoritativeDuration,
        ]);
    }

    /**
     * Submit an answer for the current question.
     */
    public function submitAnswer(Request $request, ExamEngineFactory $engineFactory, ExamStateGuardService $stateGuard): JsonResponse
    {
        // Resolve product from route
        $productSlug = $request->route('product');
        $product = is_string($productSlug)
            ? Product::where('slug', $productSlug)->firstOrFail()
            : $productSlug;

        $assessmentId = $request->route('assessment');
        $assessment = Assessment::query()
            ->where('id', $assessmentId)
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->first();

        if (! $assessment) {
            return ApiResponse::notFound('Assessment');
        }

        $examSetting = ExamSetting::with('examType')->find($assessment->exam_setting_id);
        if (! $examSetting) {
            return ApiResponse::unprocessable('Invalid exam setting.');
        }

        // Wall-clock expiry — checked on every submit, not just resume, so a
        // client that avoids the resume GET can't keep answering past the
        // deadline (docs/08-exam-spec.md §8.6).
        if ($this->isAssessmentExpired($assessment, $examSetting)) {
            $this->finalizeAssessment($assessment);

            return ApiResponse::success([
                'completed' => true,
                'redirect_to' => 'results',
                'state_version' => (int) $assessment->state_version,
            ]);
        }

        $stateData = $this->loadAssessmentState($assessment);
        if (! $stateData) {
            return ApiResponse::unprocessable('Cannot resume this exam attempt.');
        }

        // Validate state_version
        $clientStateVersion = (int) ($request->input('state_version', 0));
        $serverStateVersion = (int) $assessment->state_version;

        if ($clientStateVersion !== $serverStateVersion) {
            return ApiResponse::conflict('Exam state is out of date. Refresh to continue safely.', [
                'state_version' => $serverStateVersion,
            ]);
        }

        // Check idempotency key
        $idempotencyKey = (string) ($request->input('idempotency_key', ''));
        if ($idempotencyKey !== '' && $stateGuard->isDuplicateIdempotencyKey($stateData, $idempotencyKey)) {
            return ApiResponse::success([
                'duplicate' => true,
                'state_version' => $serverStateVersion,
            ]);
        }

        $engine = $engineFactory->forSetting($examSetting);

        // Create ExamState DTO and submit response
        $engineState = ExamState::fromSessionArray([
            'assessment_id' => (string) $assessment->id,
            'exam_setting_id' => (int) $examSetting->id,
            'question_ids' => $stateData['question_ids'] ?? [],
            'current_index' => (int) ($stateData['current_index'] ?? 0),
            'answers' => $stateData['answers'] ?? [],
            'total_elapsed' => (int) ($stateData['total_elapsed'] ?? 0),
            'policy' => $stateData['policy'] ?? [],
            'mock_question' => $stateData['mock_question'] ?? null,
            'target_question_count' => (int) ($stateData['target_question_count'] ?? count($stateData['question_ids'] ?? [])),
            'use_weighted_selection' => (bool) ($stateData['use_weighted_selection'] ?? false),
            'weighted_domains' => is_array($stateData['weighted_domains'] ?? null) ? $stateData['weighted_domains'] : [],
            'exam_pool_only' => (bool) ($stateData['exam_pool_only'] ?? false),
            'state_version' => $serverStateVersion,
            'idempotency_keys' => $stateData['idempotency_keys'] ?? [],
        ]);

        // Submit response
        $engineState = $engine->submitResponse($engineState, [
            'selected_options' => $request->input('selected_options', []),
            'duration' => (int) ($request->input('duration', 0)),
            'response_id' => $request->input('response_id'),
        ]);

        $newStateVersion = $serverStateVersion + 1;
        $newState = $engineState->toSessionArray();
        $this->examSessionService->extendQuestionPoolIfNeeded((int) $product->course_id, $newState);
        $engineState = ExamState::fromSessionArray($newState);
        $newState['state_version'] = $newStateVersion;
        if ($idempotencyKey !== '') {
            $newState = $stateGuard->registerIdempotencyKey($newState, $idempotencyKey);
        }

        $policy = $stateData['policy'] ?? [];
        $isDone = $engineState->currentIndex >= count($engineState->questionIds);

        // Review-gate: park on the last question instead of finalizing, so
        // the client can let the learner revisit answers before the real
        // submit (mirrors ExamsController::submitAnswer's web behavior).
        if ($isDone && (bool) ($policy['allow_review_before_submit'] ?? false)) {
            $lastIndex = max(0, count($engineState->questionIds) - 1);
            $newState['current_index'] = $lastIndex;

            $assessment->update([
                'state_version' => $newStateVersion,
                'metadata' => ['exam_state' => $newState],
            ]);

            $reviewQuestionId = $engineState->questionIds[$lastIndex] ?? 0;
            $reviewQuestion = $this->loadQuestion($reviewQuestionId);
            $totalQuestions = (int) ($assessment->total_questions ?: ($newState['target_question_count'] ?? count($engineState->questionIds)));

            return ApiResponse::success([
                'completed' => false,
                'review_ready' => true,
                'question' => $reviewQuestion,
                'currentQuestionNumber' => $lastIndex + 1,
                'current_question_number' => $lastIndex + 1,
                'totalQuestions' => $totalQuestions,
                'total_questions' => $totalQuestions,
                'answeredCount' => count($engineState->answers),
                'answered_count' => count($engineState->answers),
                'state_version' => $newStateVersion,
            ]);
        }

        $assessment->update([
            'state_version' => $newStateVersion,
            'metadata' => ['exam_state' => $newState],
        ]);

        if ($isDone) {
            $this->finalizeAssessment($assessment);

            return ApiResponse::success([
                'completed' => true,
                'redirect_to' => 'results',
                'state_version' => $newStateVersion,
            ]);
        }

        // Load next question
        $nextQuestionId = $engineState->questionIds[$engineState->currentIndex] ?? 0;
        $nextQuestion = $this->loadQuestion($nextQuestionId);
        $totalQuestions = (int) ($assessment->total_questions ?: ($newState['target_question_count'] ?? count($engineState->questionIds)));

        return ApiResponse::success([
            'completed' => false,
            'question' => $nextQuestion,
            'currentQuestionNumber' => $engineState->currentIndex + 1,
            'current_question_number' => $engineState->currentIndex + 1,
            'totalQuestions' => $totalQuestions,
            'total_questions' => $totalQuestions,
            'answeredCount' => count($engineState->answers),
            'answered_count' => count($engineState->answers),
            'state_version' => $newStateVersion,
        ]);
    }

    /**
     * Pause an in-progress exam assessment.
     */
    public function pause(Request $request): JsonResponse
    {
        // Resolve product from route
        $productSlug = $request->route('product');
        $product = is_string($productSlug)
            ? Product::where('slug', $productSlug)->firstOrFail()
            : $productSlug;

        $assessmentId = $request->route('assessment');
        $assessment = Assessment::query()
            ->where('id', $assessmentId)
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->first();

        if (! $assessment) {
            return ApiResponse::notFound('Assessment');
        }

        // Validate state_version
        $clientStateVersion = (int) ($request->input('state_version', 0));
        $serverStateVersion = (int) $assessment->state_version;

        if ($clientStateVersion !== $serverStateVersion) {
            return ApiResponse::conflict('Exam state is out of date. Refresh to continue safely.', [
                'state_version' => $serverStateVersion,
            ]);
        }

        // Update assessment status to paused
        $authoritativeDuration = max(
            (int) ($assessment->duration_seconds ?? 0),
            $this->examSessionService->computeAuthoritativeElapsedSeconds($assessment)
        );
        $newStateVersion = $serverStateVersion + 1;
        $assessment->update([
            'status' => 'paused',
            'paused_at' => now(),
            'duration_seconds' => $authoritativeDuration,
            'state_version' => $newStateVersion,
        ]);

        return ApiResponse::success([
            'status' => 'paused',
            'assessment_id' => (string) $assessment->id,
            'state_version' => $newStateVersion,
        ]);
    }

    /**
     * Heartbeat endpoint - returns remaining time for in-progress exam.
     */
    public function heartbeat(Request $request): JsonResponse
    {
        // Resolve product from route
        $productSlug = $request->route('product');
        $product = is_string($productSlug)
            ? Product::where('slug', $productSlug)->firstOrFail()
            : $productSlug;

        $assessmentId = $request->route('assessment');
        $assessment = Assessment::query()
            ->where('id', $assessmentId)
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->first();

        if (! $assessment) {
            return ApiResponse::notFound('Assessment');
        }

        // Check if assessment is still in progress
        if ($assessment->status !== 'in_progress') {
            return ApiResponse::unprocessable('Exam is not in progress.');
        }

        // Compute remaining seconds
        $examSetting = ExamSetting::with('examType')->find($assessment->exam_setting_id);
        if (! $examSetting) {
            return ApiResponse::unprocessable('Invalid exam setting.');
        }

        $limitSeconds = (int) ($examSetting->duration_minutes * 60);
        $elapsedSeconds = $this->examSessionService->computeAuthoritativeElapsedSeconds($assessment);
        $remainingSeconds = max(0, $limitSeconds - $elapsedSeconds);

        return ApiResponse::success([
            'ok' => true,
            'remaining_seconds' => $remainingSeconds,
        ]);
    }

    /**
     * End an exam assessment early.
     */
    public function end(Request $request): JsonResponse
    {
        // Resolve product from route
        $productSlug = $request->route('product');
        $product = is_string($productSlug)
            ? Product::where('slug', $productSlug)->firstOrFail()
            : $productSlug;

        $assessmentId = $request->route('assessment');
        $assessment = Assessment::query()
            ->where('id', $assessmentId)
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->first();

        if (! $assessment) {
            return ApiResponse::notFound('Assessment');
        }

        // Validate state_version
        $clientStateVersion = (int) ($request->input('state_version', 0));
        $serverStateVersion = (int) $assessment->state_version;

        if ($clientStateVersion !== $serverStateVersion) {
            return ApiResponse::conflict('Exam state is out of date. Refresh to continue safely.', [
                'state_version' => $serverStateVersion,
            ]);
        }

        // Finalize assessment
        $this->finalizeAssessment($assessment);

        return ApiResponse::success([
            'completed' => true,
            'redirect_to' => 'results',
            'state_version' => (int) $assessment->state_version + 1,
        ]);
    }

    /**
     * Get results for a completed exam assessment.
     */
    public function results(Request $request): JsonResponse
    {
        // Resolve product from route
        $productSlug = $request->route('product');
        $product = is_string($productSlug)
            ? Product::where('slug', $productSlug)->firstOrFail()
            : $productSlug;

        $assessmentId = $request->route('assessment');
        $assessment = Assessment::query()
            ->with(['assessmentResponses' => fn ($q) => $q->orderBy('id')->with('questionable'), 'examSetting.examType'])
            ->where('id', $assessmentId)
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if (! $assessment) {
            return ApiResponse::notFound('Assessment');
        }

        // Only completed assessments have results
        if ($assessment->status !== 'completed') {
            return ApiResponse::unprocessable('Exam has not been completed yet.');
        }

        // Build performance summaries
        $summaries = $this->buildPerformanceSummaries($assessment->assessmentResponses);

        return ApiResponse::success([
            'assessment' => [
                'id' => (string) $assessment->id,
                'status' => $assessment->status,
                'score' => (float) ($assessment->score ?? 0),
                'correct_answers' => (int) ($assessment->correct_answers ?? 0),
                'total_questions' => (int) ($assessment->total_questions ?? 0),
                'answered_questions' => (int) ($assessment->answered_questions ?? 0),
                'duration_seconds' => (int) ($assessment->duration_seconds ?? 0),
            ],
            'passing_percentage' => (float) ($assessment->examSetting?->passing_percentage ?? 70.0),
            'can_review' => true, // TODO: check policy.allow_review_after_submit
            'summary' => $summaries,
        ]);
    }

    /**
     * Review answers for a completed exam assessment.
     */
    public function review(Request $request): JsonResponse
    {
        // Resolve product from route
        $productSlug = $request->route('product');
        $product = is_string($productSlug)
            ? Product::where('slug', $productSlug)->firstOrFail()
            : $productSlug;

        $assessmentId = $request->route('assessment');
        $assessment = Assessment::query()
            ->with(['assessmentResponses' => fn ($q) => $q->orderBy('id')->with(['questionable.type', 'questionable.difficulty', 'questionable.bloom', 'questionable.concepts.topics', 'questionable.topics']), 'examSetting.examType'])
            ->where('id', $assessmentId)
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if (! $assessment) {
            return ApiResponse::notFound('Assessment');
        }

        // Only completed assessments can be reviewed
        if ($assessment->status !== 'completed') {
            return ApiResponse::unprocessable('Exam has not been completed yet.');
        }

        // Build review responses with correct_options and justifications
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
                        'topics' => [],
                        'options' => is_array($question->options) ? $question->options : [],
                        'correct_options' => $question->correct_options ?? [],
                        'justifications' => is_array($question->justifications) ? $question->justifications : [],
                    ],
                ];
            })
            ->values()
            ->all();

        return ApiResponse::success([
            'assessment_id' => (string) $assessment->id,
            'responses' => $responses,
        ]);
    }

    /**
     * Build performance summaries from assessment responses.
     *
     * @param  Collection<int, AssessmentResponse>  $responses
     */
    private function buildPerformanceSummaries(Collection $responses): array
    {
        $topicStats = [];
        $domainStats = [];

        foreach ($responses as $response) {
            $question = $response->questionable;
            if (! $question instanceof Question) {
                continue;
            }

            // Topic stats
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
            }

            // Domain stats (via topic -> objective -> domain)
            foreach ($question->allTopics() as $topic) {
                $objective = $topic->objective;
                if (! $objective) {
                    continue;
                }

                $domain = $objective->domain;
                if (! $domain) {
                    continue;
                }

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

        return [
            'topics' => array_values(array_map(function ($stat) {
                $accuracy = $stat['total'] > 0 ? round(($stat['correct'] / $stat['total']) * 100, 1) : 0.0;

                return [...$stat, 'accuracy' => $accuracy];
            }, $topicStats)),
            'domains' => array_values(array_map(function ($stat) {
                $accuracy = $stat['total'] > 0 ? round(($stat['correct'] / $stat['total']) * 100, 1) : 0.0;

                return [...$stat, 'accuracy' => $accuracy];
            }, $domainStats)),
        ];
    }
}
