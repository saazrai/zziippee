<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\Domain;
use App\Models\Lesson;
use App\Models\Objective;
use App\Models\Product;
use App\Services\CourseOutlineService;
use App\Services\CurriculumQueryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CurriculumController extends Controller
{
    public function __construct(
        private readonly CurriculumQueryService $curriculumQuery,
        private readonly CourseOutlineService $courseOutline,
    ) {}

    /**
     * Display the user's dashboard with enrollments and recent results.
     */
    public function dashboard(): JsonResponse
    {
        $user = request()->user();

        return response()->json(['data' => $this->curriculumQuery->getDashboardData($user)]);

        $enrollments = $user->enrollments()
            ->where('status', 'active')
            ->with(['course:id,name,code', 'product:id,name,slug'])
            ->orderByDesc('created_at')
            ->get();

        $completedExams = Assessment::query()
            ->where('user_id', $user->id)
            ->where('type', 'exam')
            ->where('status', 'completed')
            ->get(['id', 'score']);

        $recentResults = Assessment::query()
            ->where('user_id', $user->id)
            ->whereIn('type', ['exam', 'objective'])
            ->where('status', 'completed')
            ->whereNotNull('completed_at')
            ->with('product:id,name,slug')
            ->orderByDesc('completed_at')
            ->limit(5)
            ->get();

        $objectivesById = Objective::query()
            ->whereIn('id', $recentResults
                ->where('type', 'objective')
                ->map(fn (Assessment $a) => $a->metadata['objective_id'] ?? null)
                ->filter()
                ->unique())
            ->get(['id', 'name', 'slug'])
            ->keyBy('id');

        return response()->json([
            'data' => [
                'enrollments' => $enrollments->map(fn ($enrollment) => [
                    'id' => $enrollment->id,
                    'course' => [
                        'name' => $enrollment->course?->name,
                        'code' => $enrollment->course?->code,
                    ],
                    'product' => $enrollment->product ? [
                        'name' => $enrollment->product->name,
                        'slug' => $enrollment->product->slug,
                    ] : null,
                    'enrolled_at' => optional($enrollment->purchased_at ?? $enrollment->created_at)->toIso8601String(),
                ])->values(),
                'stats' => [
                    'enrolledCourses' => $enrollments->count(),
                    'examsCompleted' => $completedExams->count(),
                    'bestScore' => $completedExams->isNotEmpty() ? (int) round($completedExams->max('score')) : null,
                    'averageScore' => $completedExams->isNotEmpty() ? (int) round($completedExams->avg('score')) : null,
                ],
                'recentResults' => $recentResults->map(function (Assessment $assessment) use ($objectivesById) {
                    $objective = $assessment->type === 'objective'
                        ? $objectivesById->get($assessment->metadata['objective_id'] ?? null)
                        : null;

                    return [
                        'id' => $assessment->id,
                        'type' => $assessment->type,
                        'label' => $assessment->type === 'exam' ? 'Practice Exam' : ($objective?->name ?? 'Practice Quiz'),
                        'product' => $assessment->product?->name,
                        'score' => (int) round($assessment->score ?? 0),
                        'correct' => $assessment->correct_answers,
                        'total' => $assessment->total_questions,
                        'completed_at' => optional($assessment->completed_at)->toIso8601String(),
                    ];
                })->values(),
            ],
        ]);
    }

    /**
     * List all active enrollments for the authenticated user.
     */
    public function enrollments(): JsonResponse
    {
        $user = request()->user();

        return response()->json(['data' => $this->curriculumQuery->getActiveEnrollments($user)->all()]);

        $enrollments = $user->enrollments()
            ->where('status', 'active')
            ->with(['course:id,name,code', 'product:id,name,slug'])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn ($enrollment) => [
                'id' => $enrollment->id,
                'course' => [
                    'name' => $enrollment->course?->name,
                    'code' => $enrollment->course?->code,
                ],
                'product' => $enrollment->product ? [
                    'name' => $enrollment->product->name,
                    'slug' => $enrollment->product->slug,
                ] : null,
                'enrolled_at' => optional($enrollment->purchased_at ?? $enrollment->created_at)->toIso8601String(),
            ])
            ->values();

        return response()->json([
            'data' => $enrollments,
        ]);
    }

    /**
     * Display the learn product home page with course outline and stats.
     */
    public function courseHome(Request $request): JsonResponse
    {
        $productSlug = $request->route('product');
        $product = is_string($productSlug) ? Product::where('slug', $productSlug)->firstOrFail() : $productSlug;

        $course = $product->course()->firstOrFail();
        $stats = $this->curriculumQuery->getProductCourseStats($product);

        return response()->json([
            'data' => [
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->description,
                    'short_description' => $product->short_description,
                    'types' => $this->curriculumQuery->getProductTypes($product),
                ],
                'course' => [
                    'id' => $course->id,
                    'name' => $course->name,
                    'code' => $course->code,
                    'domains' => $this->courseOutline->forProduct($product)['domains'],
                ],
                'progress' => [
                    'completed_lessons' => 0,
                    'total_lessons' => $stats['totalLessons'],
                ],
                'stats' => $stats,
            ],
        ]);

        $course = $product->course()->with(['domains' => fn ($q) => $q->orderBy('number')->orderBy('name')])->firstOrFail();
        $domainIds = $course->domains->pluck('id');

        $totalLessons = Schema::hasTable('lessons')
             ? DB::table('lessons')->where('course_id', $course->id)->count()
             : 0;

        $totalStudyNotes = Schema::hasTable('study_notes')
             ? DB::table('study_notes')->whereIn('topic_id', function ($q) use ($domainIds) {
                 $q->select('topics.id')->from('topics')->join('objectives', 'objectives.id', '=', 'topics.objective_id')->whereIn('objectives.domain_id', $domainIds);
             })->count()
             : 0;

        $totalVideos = Schema::hasTable('videos')
             ? DB::table('videos')->where('course_id', $course->id)->count()
             : 0;

        $totalFlashcards = Schema::hasTable('flashcards')
             ? DB::table('flashcards')->where('course_id', $course->id)->count()
             : 0;

        $types = $product->productTypes()
            ->where('is_active', true)
            ->orderBy('product_product_type.sort_order', 'asc')
            ->orderBy('product_types.name', 'asc')
            ->get()
            ->map(fn ($type) => [
                'id' => $type->id,
                'name' => $type->name,
                'slug' => $type->slug,
            ])
            ->values()
            ->all();

        return response()->json([
            'data' => [
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->description,
                    'short_description' => $product->short_description,
                    'types' => $types,
                ],
                'course' => [
                    'id' => $course->id,
                    'name' => $course->name,
                    'code' => $course->code,
                    'domains' => $this->buildCourseOutline($product),
                ],
                'progress' => [
                    'completed_lessons' => 0,
                    'total_lessons' => $totalLessons,
                ],
                'stats' => [
                    'totalDomains' => $course->domains->count(),
                    'totalStudyNotes' => $totalStudyNotes,
                    'totalFlashcards' => $totalFlashcards,
                    'totalVideos' => $totalVideos,
                ],
            ],
        ]);
    }

    /**
     * List domains with lesson counts and latest assessments.
     */
    public function domains(Request $request): JsonResponse
    {
        $productSlug = $request->route('product');
        $product = is_string($productSlug) ? Product::where('slug', $productSlug)->firstOrFail() : $productSlug;

        $course = $product->course()->firstOrFail();

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
                'domains' => $this->curriculumQuery->getDomainsList($product, includeObjectives: true),
                'latestAssessments' => $this->curriculumQuery->getLatestDomainAssessments($product, $request->user()),
            ],
        ]);

        $course = $product->course()->firstOrFail();
        $domains = Domain::with('objectives')
            ->where('course_id', $course->id)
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
            ->where('user_id', $request->user()->id)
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
                'objectives' => $domain->objectives->sortBy('number')->map(function ($objective) {
                    return [
                        'id' => $objective->id,
                        'number' => $objective->number,
                        'code' => $objective->code,
                        'name' => $objective->name,
                        'slug' => $objective->slug,
                        'questions_count' => $objective->resolvedQuestions()->published()->count(),
                    ];
                })->values()->all(),
            ];
        })->values()->all();

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
                'domains' => $domains,
                'latestAssessments' => $latestAssessmentsWithResponses,
            ],
        ]);
    }

    /**
     * Display domain detail with assessment history and question count.
     */
    public function domainDetail(Request $request, string $productSlug, Domain $domain): JsonResponse
    {
        $product = Product::where('slug', $productSlug)->firstOrFail();

        $course = $product->course()->firstOrFail();
        $detail = $this->curriculumQuery->getDomainDetailData($product, $domain, $request->user());

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
                'domain' => ['id' => $domain->id, 'number' => $domain->number, 'name' => $domain->name, 'slug' => $domain->slug],
                'assessment' => $detail['assessmentData'],
                'totalQuestions' => $detail['totalQuestions'],
                'completedAssessments' => $detail['completedCount'],
                'averageScore' => $detail['bestScore'],
            ],
        ]);

        $course = $product->course()->firstOrFail();

        $assessment = Assessment::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->where('type', 'domain')
            ->whereRaw("(metadata->>'domain_id')::int = ?", [$domain->id])
            ->whereIn('status', ['in_progress', 'paused'])
            ->latest()
            ->first();

        if (! $assessment) {
            $assessment = Assessment::query()
                ->where('user_id', $request->user()->id)
                ->where('product_id', $product->id)
                ->where('type', 'domain')
                ->whereRaw("(metadata->>'domain_id')::int = ?", [$domain->id])
                ->where('status', 'completed')
                ->latest()
                ->first();
        }

        $totalQuestions = $domain->resolvedQuestions()->published()->count();

        $completedCount = Assessment::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->where('type', 'domain')
            ->whereRaw("(metadata->>'domain_id')::int = ?", [$domain->id])
            ->where('status', 'completed')
            ->count();

        $bestScore = Assessment::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->where('type', 'domain')
            ->whereRaw("(metadata->>'domain_id')::int = ?", [$domain->id])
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

        return response()->json([
            'data' => [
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
            ],
        ]);
    }

    /**
     * List objectives with mastery levels and question counts.
     */
    public function objectives(Request $request): JsonResponse
    {
        $productSlug = $request->route('product');
        $product = is_string($productSlug) ? Product::where('slug', $productSlug)->firstOrFail() : $productSlug;

        $course = $product->course()->firstOrFail();
        $data = $this->curriculumQuery->getObjectivesList($product, $request->user());

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
                'domains' => $data['domainsWithObjectives'],
                'latestAssessments' => $data['latestAssessmentsWithResponses'],
                'latestCompletedAssessments' => $data['latestCompletedAssessmentsWithResponses'],
                'proficiency' => $data['proficiency'],
            ],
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
            ->where('user_id', $request->user()->id)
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

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
                'domains' => $domainsWithObjectives,
                'latestAssessments' => $latestAssessmentsWithResponses,
            ],
        ]);
    }

    /**
     * Display objective detail with assessment history and mastery info.
     */
    public function objectiveDetail(Request $request, string $productSlug, Objective $objective): JsonResponse
    {
        $product = Product::where('slug', $productSlug)->firstOrFail();

        $course = $product->course()->firstOrFail();
        $domain = $objective->domain;
        $detail = $this->curriculumQuery->getObjectiveDetailData($product, $objective, $request->user());

        return response()->json([
            'data' => [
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
            ],
        ]);

        $course = $product->course()->firstOrFail();
        $domain = $objective->domain;

        $assessment = Assessment::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->where('type', 'objective')
            ->whereRaw("(metadata->>'objective_id')::int = ?", [$objective->id])
            ->whereIn('status', ['in_progress', 'paused'])
            ->latest()
            ->first();

        if (! $assessment) {
            $assessment = Assessment::query()
                ->where('user_id', $request->user()->id)
                ->where('product_id', $product->id)
                ->where('type', 'objective')
                ->whereRaw("(metadata->>'objective_id')::int = ?", [$objective->id])
                ->where('status', 'completed')
                ->latest()
                ->first();
        }

        $totalQuestions = $objective->resolvedQuestions()->where('status', 'published')->count();

        $completedCount = Assessment::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->where('type', 'objective')
            ->whereRaw("(metadata->>'objective_id')::int = ?", [$objective->id])
            ->where('status', 'completed')
            ->count();

        $bestScore = Assessment::query()
            ->where('user_id', $request->user()->id)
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

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
                'domain' => ['id' => $domain->id, 'number' => $domain->number, 'name' => $domain->name, 'slug' => $domain->slug],
                'objective' => ['id' => $objective->id, 'number' => $objective->number, 'name' => $objective->name, 'slug' => $objective->slug],
                'assessment' => $assessmentData,
                'totalQuestions' => $totalQuestions,
                'completedAssessments' => $completedCount,
                'bestScore' => round((float) $bestScore, 1),
                'topics' => $topics,
            ],
        ]);
    }

    /**
     * Full attempt history for one objective — every attempt (resumable or
     * completed), not just the latest. Mirrors the web Attempts page.
     */
    public function objectiveAttempts(Request $request, string $productSlug, Objective $objective): JsonResponse
    {
        $product = Product::where('slug', $productSlug)->firstOrFail();
        $domain = $objective->domain;
        $history = $this->curriculumQuery->getObjectiveAttemptHistory($product, $objective, $request->user());

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'domain' => ['id' => $domain->id, 'number' => $domain->number, 'name' => $domain->name, 'slug' => $domain->slug],
                'objective' => ['id' => $objective->id, 'number' => $objective->number, 'name' => $objective->name, 'slug' => $objective->slug],
                'attempts' => $history['attempts'],
                'summary' => $history['summary'],
            ],
        ]);
    }

    /**
     * Build course outline with domains, lessons, and study notes.
     */
    private function buildCourseOutline(Product $product): array
    {
        $course = $product->course()->firstOrFail();
        $domains = Domain::where('course_id', $course->id)
            ->orderBy('number')
            ->orderBy('name')
            ->get();

        $lessons = Lesson::where('course_id', $course->id)
            ->orderBy('number')
            ->orderBy('code')
            ->get();

        $lessonIdsByDomain = DB::table('lesson_topic')
            ->join('topics', 'topics.id', '=', 'lesson_topic.topic_id')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('objectives.domain_id', $domains->pluck('id'))
            ->select('objectives.domain_id', 'lesson_topic.lesson_id')
            ->distinct()
            ->get()
            ->groupBy('domain_id')
            ->map(fn ($rows) => $rows->pluck('lesson_id')->values()->all());

        $lessonsById = $lessons->keyBy('id');

        $topics = DB::table('lesson_topic')
            ->join('topics', 'topics.id', '=', 'lesson_topic.topic_id')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('objectives.domain_id', $domains->pluck('id'))
            ->orderBy('lesson_topic.order')
            ->select(
                'lesson_topic.lesson_id',
                'topics.id',
                'topics.name',
                'topics.slug'
            )
            ->get()
            ->groupBy('lesson_id');

        $topicIds = $topics->flatten()->pluck('id')->unique()->values()->all();
        $studyNotesByTopic = collect();

        if (Schema::hasTable('study_notes') && count($topicIds) > 0) {
            $studyNotesByTopic = DB::table('study_notes')
                ->whereIn('topic_id', $topicIds)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->groupBy('topic_id');
        }

        return [
            'id' => $course->id,
            'name' => $course->name,
            'code' => $course->code,
            'domains' => $domains->map(function ($domain) use ($lessonIdsByDomain, $lessonsById, $topics, $studyNotesByTopic) {
                $domainLessonIds = $lessonIdsByDomain->get($domain->id, []);
                $domainLessons = collect($domainLessonIds)
                    ->map(fn ($lessonId) => $lessonsById->get($lessonId))
                    ->filter()
                    ->values()
                    ->map(function ($lesson) use ($topics, $studyNotesByTopic) {
                        $lessonTopics = ($topics[$lesson->id] ?? collect())->map(function ($topic) use ($studyNotesByTopic) {
                            $notes = $studyNotesByTopic->get($topic->id, collect());

                            return [
                                'id' => $topic->id,
                                'name' => $topic->name,
                                'slug' => $topic->slug,
                                'study_notes' => $notes->map(fn ($n) => [
                                    'id' => $n->id,
                                    'title' => $n->title,
                                ])->values()->all(),
                            ];
                        })->values()->all();

                        return [
                            'id' => $lesson->id,
                            'number' => $lesson->number ?? 0,
                            'code' => $lesson->code,
                            'name' => $lesson->name,
                            'slug' => $lesson->slug,
                            'topics' => $lessonTopics,
                        ];
                    })->values()->all();

                return [
                    'id' => $domain->id,
                    'number' => $domain->number,
                    'name' => $domain->name,
                    'slug' => $domain->slug,
                    'lessons' => $domainLessons,
                ];
            })->values()->all(),
        ];
    }
}
