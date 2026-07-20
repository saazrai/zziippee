<?php

namespace App\Http\Controllers\Learn;

use App\Exam\Support\OptionShuffler;
use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\Domain;
use App\Models\Lesson;
use App\Models\Product;
use App\Models\Question;
use App\Services\CurriculumQueryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DomainsController extends Controller
{
    public function index(Product $product, CurriculumQueryService $curriculumQuery): Response
    {
        $course = $product->course()->firstOrFail();

        return Inertia::render('learn/domains/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domains' => $curriculumQuery->getDomainsList($product),
            'latestAssessments' => $curriculumQuery->getLatestDomainAssessments($product, auth()->user()),
        ]);

        $course = $product->course()->firstOrFail();
        $domains = Domain::where('course_id', $course->id)
            ->orderBy('number')
            ->orderBy('name')
            ->get();

        $lessonsByDomain = Lesson::query()
            ->join('lesson_topic', 'lesson_topic.lesson_id', '=', 'lessons.id')
            ->join('topics', 'topics.id', '=', 'lesson_topic.topic_id')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('objectives.domain_id', $domains->pluck('id'))
            ->select('lessons.*', 'objectives.domain_id')
            ->orderBy('lessons.number')
            ->distinct()
            ->get()
            ->groupBy('domain_id');

        $latestAssessments = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'domain')
            ->whereIn('status', ['in_progress', 'completed', 'paused'])
            ->orderByDesc('created_at')
            ->get()
            ->groupBy(fn ($a) => $a->metadata['domain_id'] ?? null)
            ->map(fn ($group) => $group->first())
            ->filter(fn ($a, $domainId) => $domainId !== null);

        $latestAssessmentsWithResponses = $latestAssessments->map(function ($assessment) {
            $responses = AssessmentResponse::where('assessment_id', $assessment->id)
                ->select(['id', 'questionable_id', 'is_correct', 'selected_options'])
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

        $domains = $domains->map(function ($domain) use ($lessonsByDomain) {
            return [
                'id' => $domain->id,
                'number' => $domain->number,
                'name' => $domain->name,
                'slug' => $domain->slug,
                'description' => $domain->description ?? null,
                'questions_count' => $domain->resolvedQuestions()->published()->count(),
                'lessons' => ($lessonsByDomain[$domain->id] ?? collect())->map(function ($l) {
                    return [
                        'id' => $l->id,
                        'number' => $l->number,
                        'name' => $l->name,
                        'slug' => $l->slug,
                    ];
                })->values()->all(),
            ];
        })->values()->all();

        return Inertia::render('learn/domains/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domains' => $domains,
            'latestAssessments' => $latestAssessmentsWithResponses,
        ]);
    }

    public function show(Product $product, Domain $domain, CurriculumQueryService $curriculumQuery): Response
    {
        $course = $product->course()->firstOrFail();
        $detail = $curriculumQuery->getDomainDetailData($product, $domain, auth()->user(), includeSelectedOptions: true);

        return Inertia::render('learn/domains/Show', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domain' => ['id' => $domain->id, 'number' => $domain->number, 'name' => $domain->name, 'slug' => $domain->slug],
            'assessment' => $detail['assessmentData'],
            'totalQuestions' => $detail['totalQuestions'],
            'completedAssessments' => $detail['completedCount'],
            'averageScore' => $detail['bestScore'],
        ]);

        $course = $product->course()->firstOrFail();

        $assessment = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'domain')
            ->whereRaw("(metadata->>'domain_id')::int = ?", [$domain->id])
            ->whereIn('status', ['in_progress', 'paused'])
            ->latest()
            ->first();

        if (! $assessment) {
            $assessment = Assessment::query()
                ->where('user_id', auth()->id())
                ->where('product_id', $product->id)
                ->where('type', 'domain')
                ->whereRaw("(metadata->>'domain_id')::int = ?", [$domain->id])
                ->where('status', 'completed')
                ->latest()
                ->first();
        }

        $totalQuestions = $domain->resolvedQuestions()->published()->count();

        $completedCount = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'domain')
            ->whereRaw("(metadata->>'domain_id')::int = ?", [$domain->id])
            ->where('status', 'completed')
            ->count();

        $bestScore = Assessment::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'domain')
            ->whereRaw("(metadata->>'domain_id')::int = ?", [$domain->id])
            ->where('status', 'completed')
            ->max('score') ?? 0;

        $assessmentData = null;
        if ($assessment) {
            $responses = AssessmentResponse::where('assessment_id', $assessment->id)
                ->select(['id', 'questionable_id', 'is_correct', 'selected_options'])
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

        return Inertia::render('learn/domains/Show', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domain' => [
                'id' => $domain->id,
                'number' => $domain->number,
                'name' => $domain->name,
                'slug' => $domain->slug,
                'description' => $domain->description,
            ],
            'assessment' => $assessmentData,
            'totalQuestions' => $totalQuestions,
            'completedAssessments' => $completedCount,
            'averageScore' => round((float) $bestScore, 1),
        ]);
    }

    public function start(Product $product, Domain $domain): RedirectResponse
    {
        $questionIds = $domain->resolvedQuestions()
            ->published()
            ->pluck('questions.id')
            ->shuffle()
            ->values()
            ->all();

        if (empty($questionIds)) {
            return redirect()->route('learn.domains.test.show', [$product->slug, $domain->slug])
                ->with('error', 'No questions available for this domain yet.');
        }

        $assessment = Assessment::create([
            'user_id' => auth()->id(),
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

        return redirect()->route('learn.domains.test.quiz', [$product->slug, $domain->slug, $assessment->id]);
    }

    public function quiz(Product $product, Domain $domain, Assessment $assessment): Response|RedirectResponse
    {
        abort_if((int) $assessment->user_id !== (int) auth()->id(), 403);

        if ($assessment->status === 'completed') {
            return redirect()->route('learn.domains.test.review', [$product->slug, $domain->slug, $assessment->id]);
        }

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
        $questionIds = $assessment->metadata['question_ids'] ?? [];

        $savedAnswers = AssessmentResponse::where('assessment_id', $assessment->id)
            ->get(['questionable_id', 'selected_options'])
            ->mapWithKeys(fn ($r) => [(string) $r->questionable_id => $r->selected_options ?? []])
            ->all();

        $answeredQuestionIds = array_keys($savedAnswers);

        $questions = Question::whereIn('id', $questionIds)
            ->with(['type:id,name'])
            ->get()
            ->keyBy('id');

        $orderedQuestions = collect($questionIds)
            ->map(fn ($id) => $questions[$id] ?? null)
            ->filter()
            ->map(function ($q) use ($answeredQuestionIds) {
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
                    'answered' => in_array($q->id, $answeredQuestionIds),
                ];
            })
            ->values()
            ->all();

        return Inertia::render('learn/domains/Quiz', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domain' => [
                'id' => $domain->id,
                'number' => $domain->number,
                'name' => $domain->name,
                'slug' => $domain->slug,
            ],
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

    public function pause(Request $request, Product $product, Domain $domain, Assessment $assessment): JsonResponse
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

    public function saveAnswer(Request $request, Product $product, Domain $domain, Assessment $assessment): JsonResponse
    {
        abort_if((int) $assessment->user_id !== (int) auth()->id(), 403);
        abort_if($assessment->status === 'completed', 422);

        $validated = $request->validate([
            'question_id' => ['required', 'integer'],
            'selected_options' => ['present', 'array'],
            'question_elapsed_seconds' => ['nullable', 'integer', 'min:0'],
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

        $questionElapsed = isset($validated['question_elapsed_seconds'])
            ? max(0, (int) $validated['question_elapsed_seconds'])
            : null;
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

        return response()->json(['saved' => true]);
    }

    public function submit(Request $request, Product $product, Domain $domain, Assessment $assessment): RedirectResponse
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

        return redirect()->route('learn.domains.test.review', [$product->slug, $domain->slug, $assessment->id]);
    }

    public function review(Product $product, Domain $domain, Assessment $assessment): Response|RedirectResponse
    {
        abort_if((int) $assessment->user_id !== (int) auth()->id(), 403);

        if ($assessment->status !== 'completed') {
            return redirect()->route('learn.domains.test.quiz', [$product->slug, $domain->slug, $assessment->id]);
        }

        $course = $product->course()->firstOrFail();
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

        return Inertia::render('learn/domains/Review', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domain' => [
                'id' => $domain->id,
                'number' => $domain->number,
                'name' => $domain->name,
                'slug' => $domain->slug,
            ],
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

    public function attempts(Product $product, Domain $domain, CurriculumQueryService $curriculumQuery): Response
    {
        $course = $product->course()->firstOrFail();
        $history = $curriculumQuery->getDomainAttemptHistory($product, $domain, auth()->user());

        return Inertia::render('learn/domains/Attempts', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domain' => ['id' => $domain->id, 'number' => $domain->number, 'name' => $domain->name, 'slug' => $domain->slug],
            'attempts' => $history['attempts'],
            'summary' => $history['summary'],
        ]);
    }
}
