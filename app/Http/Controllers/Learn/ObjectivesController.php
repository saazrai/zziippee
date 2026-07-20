<?php

namespace App\Http\Controllers\Learn;

use App\Exam\Support\OptionShuffler;
use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Product;
use App\Models\Question;
use App\Services\AdaptivePracticeService;
use App\Services\CurriculumQueryService;
use App\Services\LearnerProficiencyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ObjectivesController extends Controller
{
    public function index(Product $product, CurriculumQueryService $curriculumQuery): Response
    {
        $course = $product->course()->firstOrFail();
        $data = $curriculumQuery->getObjectivesList($product, auth()->user());

        $types = $product->productTypes()
            ->where('is_active', true)
            ->orderBy('product_product_type.sort_order', 'asc')
            ->orderBy('product_types.name', 'asc')
            ->get()
            ->map(fn ($type) => [
                'id' => $type->id,
                'name' => $type->name,
                'slug' => $type->slug,
                'route' => [
                    'study-notes' => 'learn.study-notes.index',
                    'lesson' => 'learn.lessons.index',
                    'practice-quiz' => 'learn.objectives.index',
                    'exam' => 'learn.exams.index',
                    'flashcards' => 'learn.resources.flashcards',
                    'videos' => 'learn.resources.videos',
                    'resources' => 'learn.resources.index',
                ][$type->slug] ?? null,
            ])
            ->values()
            ->all();

        return Inertia::render('learn/objectives/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug, 'types' => $types],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domains' => $data['domainsWithObjectives'],
            'latestAssessments' => $data['latestAssessmentsWithResponses'],
            'proficiency' => $data['proficiency'],
        ]);

        $course = $product->course()->firstOrFail();

        $domains = Domain::where('course_id', $course->id)
            ->orderBy('number')
            ->orderBy('name')
            ->get();

        $domainIds = $domains->pluck('id');

        $objectives = Objective::whereIn('domain_id', $domainIds)
            ->orderBy('domain_id')
            ->orderByRaw("CAST(SPLIT_PART(COALESCE(number, '0.0'), '.', 1) AS INTEGER)")
            ->orderByRaw("CAST(SPLIT_PART(COALESCE(number, '0.0'), '.', 2) AS INTEGER)")
            ->orderBy('name')
            ->get();

        $objectiveIds = $objectives->pluck('id');

        $latestAssessments = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'objective')
            ->whereIn('status', ['in_progress', 'completed', 'paused'])
            ->orderByDesc('created_at')
            ->get()
            ->groupBy(fn ($a) => $a->metadata['objective_id'] ?? null)
            ->map(fn ($group) => $group->first())
            ->filter(fn ($a, $objectiveId) => $objectiveId !== null);

        $latestAssessmentsWithResponses = $latestAssessments->map(function ($assessment) {
            $responses = AssessmentResponse::where('assessment_id', $assessment->id)
                ->select(['id', 'questionable_id', 'is_correct'])
                ->get()
                ->map(fn ($r) => ['id' => $r->id, 'questionable_id' => $r->questionable_id, 'is_correct' => $r->is_correct])
                ->values()
                ->all();

            return [
                'id' => $assessment->id,
                'status' => $assessment->status,
                'score' => $assessment->score,
                'total_questions' => $assessment->total_questions,
                'responses' => $responses,
            ];
        });

        $questionsCountByObjective = $objectives->mapWithKeys(function ($obj) {
            return [$obj->id => $obj->resolvedQuestions()->where('status', 'published')->count()];
        });

        $domainsWithObjectives = $domains->map(function ($domain) use ($objectives, $questionsCountByObjective) {
            return [
                'id' => $domain->id,
                'number' => $domain->number,
                'name' => $domain->name,
                'slug' => $domain->slug,
                'weight_percentage' => $domain->weight_percentage,
                'objectives' => $objectives
                    ->where('domain_id', $domain->id)
                    ->values()
                    ->map(fn ($obj) => [
                        'id' => $obj->id,
                        'number' => $obj->number,
                        'name' => $obj->name,
                        'slug' => $obj->slug,
                        'questions_count' => $questionsCountByObjective[$obj->id] ?? 0,
                    ])
                    ->values()
                    ->all(),
            ];
        })->values()->all();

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

        $proficiency = app(LearnerProficiencyService::class)
            ->summaryForProduct(auth()->id(), $product->id);

        return Inertia::render('learn/objectives/Index', [
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'types' => $types,
            ],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domains' => $domainsWithObjectives,
            'latestAssessments' => $latestAssessmentsWithResponses,
            'proficiency' => $proficiency,
        ]);
    }

    public function show(Product $product, Objective $objective, CurriculumQueryService $curriculumQuery): Response
    {
        $course = $product->course()->firstOrFail();
        $domain = $objective->domain;
        $detail = $curriculumQuery->getObjectiveDetailData($product, $objective, auth()->user());

        return Inertia::render('learn/objectives/Show', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domain' => ['id' => $domain->id, 'number' => $domain->number, 'name' => $domain->name, 'slug' => $domain->slug],
            'objective' => ['id' => $objective->id, 'number' => $objective->number, 'name' => $objective->name, 'slug' => $objective->slug],
            'assessment' => $detail['assessmentData'],
            'totalQuestions' => $detail['totalQuestions'],
            'completedAssessments' => $detail['completedCount'],
            'bestScore' => $detail['bestScore'],
            'topics' => $detail['topics'],
            'adaptiveBounds' => $detail['adaptiveBounds'],
        ]);

        $course = $product->course()->firstOrFail();
        $domain = $objective->domain;

        $assessment = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'objective')
            ->whereRaw("(metadata->>'objective_id')::int = ?", [$objective->id])
            ->whereIn('status', ['in_progress', 'paused'])
            ->latest()
            ->first();

        if (! $assessment) {
            $assessment = Assessment::query()
                ->where('user_id', auth()->id())
                ->where('product_id', $product->id)
                ->where('type', 'objective')
                ->whereRaw("(metadata->>'objective_id')::int = ?", [$objective->id])
                ->where('status', 'completed')
                ->latest()
                ->first();
        }

        $totalQuestions = $objective->resolvedQuestions()->where('status', 'published')->count();
        $adaptiveBounds = app(AdaptivePracticeService::class)->computeBounds($objective);

        $completedCount = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'objective')
            ->whereRaw("(metadata->>'objective_id')::int = ?", [$objective->id])
            ->where('status', 'completed')
            ->count();

        $bestScore = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'objective')
            ->whereRaw("(metadata->>'objective_id')::int = ?", [$objective->id])
            ->where('status', 'completed')
            ->max('score') ?? 0;

        $assessmentData = null;
        if ($assessment) {
            $responses = AssessmentResponse::where('assessment_id', $assessment->id)
                ->select(['id', 'questionable_id', 'is_correct'])
                ->get()
                ->map(fn ($r) => ['id' => $r->id, 'questionable_id' => $r->questionable_id, 'is_correct' => $r->is_correct])
                ->values()
                ->all();

            $assessmentData = [
                'id' => $assessment->id,
                'status' => $assessment->status,
                'score' => $assessment->score,
                'total_questions' => $assessment->total_questions,
                'total_duration' => $assessment->duration_seconds,
                'responses' => $responses,
            ];
        }

        $topics = $objective->topics()
            ->where('is_active', true)
            ->orderBy('order')
            ->withCount('concepts')
            ->get()
            ->map(fn ($topic) => [
                'id' => $topic->id,
                'name' => $topic->name,
                'concepts_count' => $topic->concepts_count,
            ])
            ->values()
            ->all();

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

        return Inertia::render('learn/objectives/Show', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug, 'types' => $types],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domain' => ['id' => $domain->id, 'number' => $domain->number, 'name' => $domain->name, 'slug' => $domain->slug],
            'objective' => ['id' => $objective->id, 'number' => $objective->number, 'name' => $objective->name, 'slug' => $objective->slug],
            'assessment' => $assessmentData,
            'totalQuestions' => $totalQuestions,
            'adaptiveBounds' => $adaptiveBounds,
            'completedAssessments' => $completedCount,
            'bestScore' => round((float) $bestScore, 1),
            'topics' => $topics,
        ]);
    }

    public function start(Product $product, Objective $objective): RedirectResponse
    {
        $adaptiveService = app(AdaptivePracticeService::class);
        $bounds = $adaptiveService->computeBounds($objective);
        $firstQuestion = $adaptiveService->firstQuestion($objective);

        if ($firstQuestion === null) {
            return redirect()->route('learn.objectives.test.show', [$product->slug, $objective->slug])
                ->with('error', 'No questions available for this objective yet.');
        }

        $assessment = Assessment::create([
            'user_id' => auth()->id(),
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

        return redirect()->route('learn.objectives.test.quiz', [$product->slug, $objective->slug, $assessment->id]);
    }

    public function quiz(Product $product, Objective $objective, Assessment $assessment): Response|RedirectResponse
    {
        abort_if((int) $assessment->user_id !== (int) auth()->id(), 403);

        if ($assessment->status === 'completed') {
            return redirect()->route('learn.objectives.test.review', [$product->slug, $objective->slug, $assessment->id]);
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

        $course = $product->course()->firstOrFail();
        $domain = $objective->domain;
        $metadata = is_array($assessment->metadata) ? $assessment->metadata : [];

        if ((bool) ($metadata['adaptive'] ?? false)) {
            $currentQuestionId = (int) ($metadata['current_question_id'] ?? 0);
            if ($currentQuestionId === 0) {
                return redirect()->route('learn.objectives.test.show', [$product->slug, $objective->slug]);
            }
            $question = Question::with(['type:id,name'])->find($currentQuestionId);
            if (! $question) {
                return redirect()->route('learn.objectives.test.show', [$product->slug, $objective->slug]);
            }

            return Inertia::render('learn/objectives/Quiz', [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
                'domain' => ['id' => $domain->id, 'number' => $domain->number, 'name' => $domain->name, 'slug' => $domain->slug],
                'objective' => ['id' => $objective->id, 'number' => $objective->number, 'name' => $objective->name, 'slug' => $objective->slug],
                'assessment' => [
                    'id' => $assessment->id,
                    'status' => $assessment->status,
                    'total_questions' => (int) ($metadata['max_questions'] ?? 10),
                    'elapsed_seconds' => $elapsedSeconds,
                ],
                'question' => $this->formatAdaptiveQuestion($question),
                'adaptiveProgress' => [
                    'answered' => count($metadata['question_ids'] ?? []),
                    'estimatedTotal' => (int) ($metadata['max_questions'] ?? 10),
                    'currentDifficulty' => (int) ($metadata['current_difficulty'] ?? 3),
                    'minQuestions' => (int) ($metadata['min_questions'] ?? 5),
                ],
                'questions' => [],
                'savedAnswers' => [],
            ]);
        }

        // Legacy linear path
        $questionIds = $metadata['question_ids'] ?? [];

        $savedResponses = AssessmentResponse::where('assessment_id', $assessment->id)
            ->get(['questionable_id', 'selected_options', 'is_correct'])
            ->keyBy('questionable_id');

        $savedAnswers = $savedResponses
            ->mapWithKeys(fn ($r, $id) => [(string) $id => $r->selected_options ?? []])
            ->all();

        $answeredQuestionIds = array_keys($savedAnswers);

        $questions = Question::whereIn('id', $questionIds)
            ->with(['type:id,name'])
            ->get()
            ->keyBy('id');

        $orderedQuestions = collect($questionIds)
            ->map(fn ($id) => $questions[$id] ?? null)
            ->filter()
            ->map(function ($q) use ($answeredQuestionIds, $savedResponses) {
                $isAnswered = in_array($q->id, $answeredQuestionIds);
                $shuffled = OptionShuffler::shuffle(
                    $q->id,
                    is_array($q->options) ? $q->options : [],
                    is_array($q->justifications) ? $q->justifications : []
                );
                $data = [
                    'id' => $q->id,
                    'content' => $q->content,
                    'options' => $shuffled['options'],
                    'expected_selection_count' => max(1, count(is_array($q->correct_options) ? $q->correct_options : [])),
                    'type' => $q->type ? ['id' => $q->type->id, 'name' => $q->type->name] : null,
                    'answered' => $isAnswered,
                ];
                // Correct answers are only revealed for questions already submitted by the user
                if ($isAnswered) {
                    $data['correct_options'] = $q->correct_options ?? [];
                    $data['justifications'] = $shuffled['justifications'];
                    $data['is_correct'] = (bool) ($savedResponses->get($q->id)?->is_correct ?? false);
                }

                return $data;
            })
            ->values()
            ->all();

        return Inertia::render('learn/objectives/Quiz', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domain' => ['id' => $domain->id, 'number' => $domain->number, 'name' => $domain->name, 'slug' => $domain->slug],
            'objective' => ['id' => $objective->id, 'number' => $objective->number, 'name' => $objective->name, 'slug' => $objective->slug],
            'assessment' => [
                'id' => $assessment->id,
                'status' => $assessment->status,
                'total_questions' => $assessment->total_questions,
                'elapsed_seconds' => $elapsedSeconds,
            ],
            'questions' => $orderedQuestions,
            'savedAnswers' => $savedAnswers,
        ]);
    }

    public function pause(Request $request, Product $product, Objective $objective, Assessment $assessment): JsonResponse
    {
        abort_if((int) $assessment->user_id !== (int) auth()->id(), 403);
        abort_if($assessment->status === 'completed', 422);

        $elapsed = max(0, (int) $request->input('elapsed_seconds', 0));
        $assessment->update([
            'status' => 'paused',
            'duration_seconds' => $elapsed,
            'paused_at' => now(),
        ]);

        return response()->json(['paused' => true]);
    }

    public function saveAnswer(Request $request, Product $product, Objective $objective, Assessment $assessment): JsonResponse
    {
        abort_if((int) $assessment->user_id !== (int) auth()->id(), 403);
        abort_if($assessment->status === 'completed', 422);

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
            abort_unless((int) ($metadata['current_question_id'] ?? 0) === $questionId, 422);

            return $this->processAdaptiveAnswer($product, $objective, $assessment, $metadata, $questionId, (int) ($question->difficulty_id ?? 3), $isCorrect);
        }

        // Linear path
        $questionIds = $metadata['question_ids'] ?? [];
        abort_unless(in_array($questionId, $questionIds), 422);

        return response()->json([
            'saved' => true,
            'is_correct' => $isCorrect,
            'correct_options' => $question->correct_options ?? [],
            'justifications' => $question->justifications ?? [],
        ]);
    }

    /**
     * @param  array<string, mixed>  $metadata
     */
    private function processAdaptiveAnswer(
        Product $product,
        Objective $objective,
        Assessment $assessment,
        array $metadata,
        int $questionId,
        int $questionDifficulty,
        bool $isCorrect
    ): JsonResponse {
        $adaptiveService = app(AdaptivePracticeService::class);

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
            $nextQuestion = $adaptiveService->nextQuestion($objective, $updatedMetadata, $isCorrect);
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

            $proficiency = app(LearnerProficiencyService::class)->bandForScore($score);

            return response()->json([
                'saved' => true,
                'is_correct' => $isCorrect,
                'is_done' => true,
                'proficiency' => $proficiency,
                'redirect' => route('learn.objectives.test.review', [$product->slug, $objective->slug, $assessment->id]),
            ]);
        }

        $nextDifficulty = (int) ($nextQuestion->difficulty_id ?? 3);
        $updatedMetadata['current_question_id'] = $nextQuestion->id;
        $updatedMetadata['current_difficulty'] = $nextDifficulty;

        $assessment->update(['metadata' => $updatedMetadata]);

        return response()->json([
            'saved' => true,
            'is_correct' => $isCorrect,
            'is_done' => false,
            'next_question' => $this->formatAdaptiveQuestion($nextQuestion),
            'adaptive_progress' => [
                'answered' => count($questionIds),
                'estimatedTotal' => (int) ($updatedMetadata['max_questions'] ?? 10),
                'currentDifficulty' => $nextDifficulty,
                'minQuestions' => (int) ($updatedMetadata['min_questions'] ?? 5),
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatAdaptiveQuestion(Question $question): array
    {
        return app(AdaptivePracticeService::class)->formatQuestionForClient($question, true);
    }

    public function submit(Request $request, Product $product, Objective $objective, Assessment $assessment): RedirectResponse
    {
        abort_if((int) $assessment->user_id !== (int) auth()->id(), 403);
        abort_if($assessment->status === 'completed', 422);

        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*.question_id' => ['required', 'integer'],
            'answers.*.selected_options' => ['required', 'array'],
        ]);

        $questionIds = $assessment->metadata['question_ids'] ?? [];
        $questionIdSet = array_flip($questionIds);
        $questions = Question::whereIn('id', $questionIds)->get()->keyBy('id');

        foreach ($validated['answers'] as $answer) {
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
        $score = $assessment->total_questions > 0
            ? round(($totalCorrect / $assessment->total_questions) * 100, 2)
            : 0;

        $assessment->update([
            'status' => 'completed',
            'answered_questions' => $totalAnswered,
            'correct_answers' => $totalCorrect,
            'score' => $score,
            'completed_at' => now(),
        ]);

        return redirect()->route('learn.objectives.test.review', [$product->slug, $objective->slug, $assessment->id]);
    }

    public function review(Product $product, Objective $objective, Assessment $assessment): Response|RedirectResponse
    {
        abort_if((int) $assessment->user_id !== (int) auth()->id(), 403);

        if ($assessment->status !== 'completed') {
            return redirect()->route('learn.objectives.test.quiz', [$product->slug, $objective->slug, $assessment->id]);
        }

        $course = $product->course()->firstOrFail();
        $domain = $objective->domain;
        $questionIds = $assessment->metadata['question_ids'] ?? [];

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

        $assessmentMeta = is_array($assessment->metadata) ? $assessment->metadata : [];
        $isAdaptive = (bool) ($assessmentMeta['adaptive'] ?? false);
        $proficiency = $isAdaptive && $assessment->score !== null
            ? app(LearnerProficiencyService::class)->bandForScore((float) $assessment->score)
            : null;

        return Inertia::render('learn/objectives/Review', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug, 'types' => $types],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domain' => ['id' => $domain->id, 'number' => $domain->number, 'name' => $domain->name, 'slug' => $domain->slug],
            'objective' => ['id' => $objective->id, 'number' => $objective->number, 'name' => $objective->name, 'slug' => $objective->slug],
            'assessment' => [
                'id' => $assessment->id,
                'status' => $assessment->status,
                'score' => $assessment->score,
                'total_questions' => $assessment->total_questions,
                'correct_answers' => $assessment->correct_answers,
                'answered_questions' => $assessment->answered_questions,
                'completed_at' => $assessment->completed_at,
                'proficiency_label' => $proficiency['label'] ?? null,
                'proficiency_level' => $proficiency['level'] ?? null,
                'difficulty_history' => $assessmentMeta['difficulty_history'] ?? [],
                'result_history' => $assessmentMeta['result_history'] ?? [],
            ],
            'questions' => $reviewQuestions,
        ]);
    }

    public function attempts(Product $product, Objective $objective, CurriculumQueryService $curriculumQuery): Response
    {
        $course = $product->course()->firstOrFail();
        $domain = $objective->domain;
        $history = $curriculumQuery->getObjectiveAttemptHistory($product, $objective, auth()->user());

        return Inertia::render('learn/objectives/Attempts', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domain' => ['id' => $domain->id, 'number' => $domain->number, 'name' => $domain->name, 'slug' => $domain->slug],
            'objective' => ['id' => $objective->id, 'number' => $objective->number, 'name' => $objective->name, 'slug' => $objective->slug],
            'attempts' => $history['attempts'],
            'summary' => $history['summary'],
        ]);
    }
}
