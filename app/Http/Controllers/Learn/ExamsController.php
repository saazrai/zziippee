<?php

namespace App\Http\Controllers\Learn;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\ExamSetting;
use App\Models\Product;
use App\Models\Question;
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
        $userExams = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'exam')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();
        $exam = ExamSetting::with('examType')
            ->where('course_id', $course->id)
            ->where('is_active', true)
            ->first();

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
            'cooldownEndsAt' => null,
            'canTakeExam' => true,
            'randomizeQuestions' => $exam->randomize_questions,
            'randomizeAnswers' => $exam->randomize_answers,
            'showResults' => $exam->show_results,
            'showCorrectAnswers' => $exam->show_correct_answers,
            'allowReview' => $exam->allow_review,
            'cooldownMinutes' => $exam->cooldown_minutes,
        ] : null;

        return Inertia::render('learn/Exams/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'examSettings' => $examSettings,
            'userExams' => $userExams->map(fn ($attempt) => [
                'id' => $attempt->id,
                'uuid' => $attempt->uuid,
                'status' => $attempt->status,
                'score' => (float) ($attempt->score ?? 0),
                'correct_answers' => (int) ($attempt->correct_answers ?? 0),
                'total_questions' => (int) ($attempt->total_questions ?? 0),
                'duration' => (int) ($attempt->duration_seconds ?? 0),
                'created_at' => optional($attempt->created_at)->toIso8601String(),
            ])->values()->all(),
        ]);
    }

    public function start(Product $product, ExamSetting $examSetting): RedirectResponse
    {
        $course = $product->course()->firstOrFail();
        if ($examSetting->course_id !== $course->id || ! $examSetting->is_active) {
            return redirect()->route('learn.exams.index', $product->slug);
        }

        $limit = max(1, (int) $examSetting->question_count);
        $questions = Question::query()
            ->where('status', 'published')
            ->whereHas('topics.domain', fn ($q) => $q->where('course_id', $course->id))
            ->inRandomOrder()
            ->limit($limit)
            ->pluck('id')
            ->values()
            ->all();

        $mockQuestion = null;
        if (count($questions) === 0) {
            $questions = [0];
            $mockQuestion = $this->fallbackQuestion();
        }

        session()->put($this->sessionKey($product), [
            'assessment_id' => $this->createAssessmentAttempt($product, $examSetting->id, count($questions)),
            'exam_setting_id' => $examSetting->id,
            'question_ids' => $questions,
            'mock_question' => $mockQuestion,
            'current_index' => 0,
            'answers' => [],
            'total_elapsed' => 0,
        ]);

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
            'previouslyAnsweredQuestions' => [],
            'durationLimit' => ((int) (ExamSetting::query()->find($state['exam_setting_id'])?->duration_minutes ?? 60)) * 60,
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

        $validated = $request->validate([
            'question_id' => ['required', 'integer'],
            'selected_options' => ['nullable'],
            'duration' => ['nullable', 'integer', 'min:0'],
        ]);

        $currentIndex = (int) ($state['current_index'] ?? 0);
        $currentQuestionId = $state['question_ids'][$currentIndex] ?? null;
        if ($currentQuestionId === null) {
            return response()->json(['completed' => true, 'redirect' => route('learn.exams.results', [$product->slug, $assessment])]);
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
        session()->put($this->sessionKey($product), $state);

        $assessmentAttempt = Assessment::query()->find((int) $state['assessment_id']);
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
                    'is_skipped' => false,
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
        Assessment::query()
            ->where('id', $assessment)
            ->where('user_id', auth()->id())
            ->update([
                'status' => 'paused',
                'paused_at' => now(),
            ]);

        return response()->json(['status' => 'paused', 'assessment' => $assessment]);
    }

    public function end(Product $product, int $assessment): JsonResponse
    {
        Assessment::query()
            ->where('id', $assessment)
            ->where('user_id', auth()->id())
            ->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

        return response()->json([
            'completed' => true,
            'redirect' => route('learn.exams.results', [$product->slug, $assessment]),
        ]);
    }

    public function results(Product $product, int $exam): RedirectResponse|Response
    {
        $assessment = Assessment::query()
            ->with(['assessmentResponses' => fn ($q) => $q->orderBy('id')->with('questionable')])
            ->where('id', $exam)
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();
        if (! $assessment) {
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
        ]);
    }

    public function review(Product $product, int $exam): RedirectResponse|Response
    {
        $assessment = Assessment::query()
            ->with(['assessmentResponses' => fn ($q) => $q->orderBy('id')->with('questionable.type', 'questionable.difficulty', 'questionable.bloom', 'questionable.topics')])
            ->where('id', $exam)
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if (! $assessment) {
            return redirect()->route('learn.exams.index', $product->slug);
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

    private function createAssessmentAttempt(Product $product, int $examSettingId, int $totalQuestions): int
    {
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
            'started_at' => now(),
        ])->id;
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
