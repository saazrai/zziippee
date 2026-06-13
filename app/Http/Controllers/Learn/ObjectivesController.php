<?php

namespace App\Http\Controllers\Learn;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Product;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ObjectivesController extends Controller
{
    public function index(Product $product): Response
    {
        $course = $product->course()->firstOrFail();

        $domains = Domain::where('course_id', $course->id)
            ->orderBy('number')
            ->orderBy('name')
            ->get();

        $domainIds = $domains->pluck('id');

        $objectives = Objective::whereIn('domain_id', $domainIds)
            ->orderBy('domain_id')
            ->orderBy('number')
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
        ]);
    }

    public function show(Product $product, Objective $objective): Response
    {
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
            'completedAssessments' => $completedCount,
            'bestScore' => round((float) $bestScore, 1),
        ]);
    }

    public function start(Product $product, Objective $objective): RedirectResponse
    {
        $questionIds = $objective->resolvedQuestions()
            ->where('status', 'published')
            ->pluck('questions.id')
            ->shuffle()
            ->values()
            ->all();

        if (empty($questionIds)) {
            return redirect()->route('learn.objectives.test.show', [$product->slug, $objective->slug])
                ->with('error', 'No questions available for this objective yet.');
        }

        $assessment = Assessment::create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'type' => 'objective',
            'status' => 'in_progress',
            'total_questions' => count($questionIds),
            'answered_questions' => 0,
            'correct_answers' => 0,
            'started_at' => now(),
            'metadata' => [
                'objective_id' => $objective->id,
                'objective_slug' => $objective->slug,
                'question_ids' => $questionIds,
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

        $course = $product->course()->firstOrFail();
        $domain = $objective->domain;
        $questionIds = $assessment->metadata['question_ids'] ?? [];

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
                $data = [
                    'id' => $q->id,
                    'content' => $q->content,
                    'options' => $q->options ?? [],
                    'expected_selection_count' => max(1, count(is_array($q->correct_options) ? $q->correct_options : [])),
                    'type' => $q->type ? ['id' => $q->type->id, 'name' => $q->type->name] : null,
                    'answered' => $isAnswered,
                ];
                // Correct answers are only revealed for questions already submitted by the user
                if ($isAnswered) {
                    $data['correct_options'] = $q->correct_options ?? [];
                    $data['justifications'] = $q->justifications ?? [];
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
            ],
            'questions' => $orderedQuestions,
            'savedAnswers' => $savedAnswers,
        ]);
    }

    public function saveAnswer(Request $request, Product $product, Objective $objective, Assessment $assessment)
    {
        abort_if((int) $assessment->user_id !== (int) auth()->id(), 403);
        abort_if($assessment->status === 'completed', 422);

        $validated = $request->validate([
            'question_id' => ['required', 'integer'],
            'selected_options' => ['present', 'array'],
        ]);

        $questionId = (int) $validated['question_id'];
        $questionIds = $assessment->metadata['question_ids'] ?? [];
        abort_unless(in_array($questionId, $questionIds), 422);

        $question = Question::find($questionId);
        abort_unless($question, 404);

        $selectedOptions = $validated['selected_options'];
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

        return response()->json([
            'saved' => true,
            'is_correct' => $isCorrect,
            'correct_options' => $question->correct_options ?? [],
            'justifications' => $question->justifications ?? [],
        ]);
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

                return [
                    'id' => $q->id,
                    'content' => $q->content,
                    'options' => $q->options ?? [],
                    'correct_options' => $q->correct_options ?? [],
                    'justifications' => $q->justifications ?? [],
                    'type' => $q->type ? ['id' => $q->type->id, 'name' => $q->type->name] : null,
                    'selected_options' => $response ? ($response->selected_options ?? []) : [],
                    'is_correct' => $response ? $response->is_correct : null,
                    'answered' => $response !== null,
                ];
            })
            ->values()
            ->all();

        return Inertia::render('learn/objectives/Review', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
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
            ],
            'questions' => $reviewQuestions,
        ]);
    }
}
