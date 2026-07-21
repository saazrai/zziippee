<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\Domain;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Objective;
use App\Models\Product;
use App\Models\StudyNote;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CurriculumQueryService
{
    public function __construct(
        private readonly LearnerProficiencyService $learnerProficiency,
        private readonly AdaptivePracticeService $adaptivePractice,
    ) {}

    /**
     * Get active enrollments for the given user with formatted course and product information.
     *
     * @return Collection<int, mixed>
     */
    public function getActiveEnrollments(User $user): Collection
    {
        return $user->enrollments()
            ->where('status', 'active')
            ->with(['course:id,name,code', 'product:id,name,slug'])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Enrollment $enrollment) => $this->formatEnrollment($enrollment))
            ->values();
    }

    /**
     * @return array{id: int, course: array{name: string|null, code: string|null}, product: array{name: string, slug: string}|null, enrolled_at: string|null}
     */
    private function formatEnrollment(Enrollment $enrollment): array
    {
        return [
            'id' => (int) $enrollment->id,
            'course' => [
                'name' => $enrollment->course ? (string) $enrollment->course->name : null,
                'code' => $enrollment->course ? (string) $enrollment->course->code : null,
            ],
            'product' => $enrollment->product ? [
                'name' => (string) $enrollment->product->name,
                'slug' => (string) $enrollment->product->slug,
            ] : null,
            'enrolled_at' => ($enrollment->purchased_at ?? $enrollment->created_at)?->toIso8601String(),
        ];
    }

    /**
     * Get dashboard data including enrollments, stats, and recent results.
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(User $user, bool $withUrls = false): array
    {
        $enrollments = $this->getActiveEnrollments($user);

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

        $mappedRecent = $recentResults->map(function (Assessment $assessment) use ($objectivesById, $withUrls) {
            $objective = $assessment->type === 'objective'
                ? $objectivesById->get($assessment->metadata['objective_id'] ?? null)
                : null;

            $item = [
                'id' => $assessment->id,
                'type' => $assessment->type,
                'label' => $assessment->type === 'exam' ? 'Practice Exam' : ($objective->name ?? 'Practice Quiz'),
                'product' => $assessment->product?->name,
                'score' => (int) round($assessment->score ?? 0),
                'correct' => $assessment->correct_answers,
                'total' => $assessment->total_questions,
                'completed_at' => optional($assessment->completed_at)->toIso8601String(),
            ];

            if ($withUrls) {
                $url = null;
                if ($assessment->product) {
                    $url = $assessment->type === 'exam'
                        ? route('learn.exams.results', [$assessment->product->slug, $assessment->id])
                        : ($objective
                            ? route('learn.objectives.test.review', [$assessment->product->slug, $objective->slug, $assessment->id])
                            : null);
                }
                $item['url'] = $url;
            }

            return $item;
        })->values()->all();

        return [
            'enrollments' => $enrollments->all(),
            'stats' => [
                'enrolledCourses' => $enrollments->count(),
                'examsCompleted' => $completedExams->count(),
                'bestScore' => $completedExams->isNotEmpty() ? (int) round($completedExams->max('score')) : null,
                'averageScore' => $completedExams->isNotEmpty() ? (int) round($completedExams->avg('score')) : null,
            ],
            'recentResults' => $mappedRecent,
        ];
    }

    /**
     * Get list of domains for a product course along with lessons and question counts.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getDomainsList(Product $product, bool $includeObjectives = false): array
    {
        $course = $product->course()->firstOrFail();
        $domainsQuery = Domain::query()->where('course_id', $course->id);
        if ($includeObjectives) {
            $domainsQuery->with('objectives');
        }
        $domains = $domainsQuery->orderBy('number')->orderBy('name')->get();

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

        $objectivesCountByDomain = Objective::query()
            ->whereIn('domain_id', $domains->pluck('id'))
            ->selectRaw('domain_id, count(*) as aggregate')
            ->groupBy('domain_id')
            ->pluck('aggregate', 'domain_id');

        $topicsCountByDomain = Topic::query()
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('objectives.domain_id', $domains->pluck('id'))
            ->selectRaw('objectives.domain_id as domain_id, count(*) as aggregate')
            ->groupBy('objectives.domain_id')
            ->pluck('aggregate', 'domain_id');

        $conceptsCountByDomain = DB::table('topic_concept')
            ->join('topics', 'topics.id', '=', 'topic_concept.topic_id')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('objectives.domain_id', $domains->pluck('id'))
            ->selectRaw('objectives.domain_id as domain_id, count(distinct topic_concept.concept_id) as aggregate')
            ->groupBy('objectives.domain_id')
            ->pluck('aggregate', 'domain_id');

        return $domains->map(function ($domain) use ($lessonsByDomain, $includeObjectives, $objectivesCountByDomain, $topicsCountByDomain, $conceptsCountByDomain) {
            $data = [
                'id' => $domain->id,
                'number' => $domain->number,
                'name' => $domain->name,
                'slug' => $domain->slug,
                'description' => $domain->description ?? null,
                'weight_percentage' => $domain->weight_percentage,
                'questions_count' => $domain->resolvedQuestions()->published()->count(),
                'objectives_count' => (int) ($objectivesCountByDomain[$domain->id] ?? 0),
                'topics_count' => (int) ($topicsCountByDomain[$domain->id] ?? 0),
                'concepts_count' => (int) ($conceptsCountByDomain[$domain->id] ?? 0),
                'lessons' => ($lessonsByDomain[$domain->id] ?? collect())->map(function ($l) {
                    return [
                        'id' => $l->id,
                        'number' => $l->number,
                        'name' => $l->name,
                        'slug' => $l->slug,
                    ];
                })->values()->all(),
            ];

            if ($includeObjectives) {
                $data['objectives'] = $domain->objectives->sortBy('number')->map(function ($objective) {
                    return [
                        'id' => $objective->id,
                        'number' => $objective->number,
                        'code' => $objective->code,
                        'name' => $objective->name,
                        'slug' => $objective->slug,
                        'questions_count' => $objective->resolvedQuestions()->published()->count(),
                    ];
                })->values()->all();
            }

            return $data;
        })->values()->all();
    }

    /**
     * Get latest domain assessments for a user on a product.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getLatestDomainAssessments(Product $product, User $user, bool $includeSelectedOptions = false): array
    {
        $latestAssessments = Assessment::query()
            ->where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->where('type', 'domain')
            ->whereIn('status', ['in_progress', 'completed', 'paused'])
            ->orderByDesc('created_at')
            ->get()
            ->groupBy(fn (Assessment $a): string => isset($a->metadata['domain_id']) ? (string) $a->metadata['domain_id'] : '')
            ->map(fn ($group) => $group->first())
            ->filter(fn ($a, $domainId) => $domainId !== '');

        return $latestAssessments->map(function ($assessment) use ($includeSelectedOptions) {
            $selects = ['id', 'questionable_id', 'is_correct'];
            if ($includeSelectedOptions) {
                $selects[] = 'selected_options';
            }
            $responses = AssessmentResponse::where('assessment_id', $assessment->id)
                ->select($selects)
                ->get()
                ->map(function ($r) use ($includeSelectedOptions) {
                    $item = ['id' => $r->id, 'questionable_id' => $r->questionable_id, 'is_correct' => $r->is_correct];
                    if ($includeSelectedOptions) {
                        $item['selected_options'] = $r->selected_options;
                    }

                    return $item;
                })
                ->values()
                ->all();

            return [
                'id' => $assessment->id,
                'status' => $assessment->status,
                'score' => $assessment->score,
                'total_questions' => $assessment->total_questions,
                'responses' => $responses,
            ];
        })->values()->all();
    }

    /**
     * Get domain detail assessment history, total questions, completed count, and best score.
     *
     * @return array<string, mixed>
     */
    public function getDomainDetailData(Product $product, Domain $domain, User $user, bool $includeSelectedOptions = false): array
    {
        $assessment = Assessment::query()
            ->where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->where('type', 'domain')
            ->whereRaw("(metadata->>'domain_id')::int = ?", [$domain->id])
            ->whereIn('status', ['in_progress', 'paused'])
            ->latest()
            ->first();

        if (! $assessment) {
            $assessment = Assessment::query()
                ->where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->where('type', 'domain')
                ->whereRaw("(metadata->>'domain_id')::int = ?", [$domain->id])
                ->where('status', 'completed')
                ->latest()
                ->first();
        }

        $totalQuestions = $domain->resolvedQuestions()->published()->count();

        $completedCount = Assessment::query()
            ->where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->where('type', 'domain')
            ->whereRaw("(metadata->>'domain_id')::int = ?", [$domain->id])
            ->where('status', 'completed')
            ->count();

        $bestScore = Assessment::query()
            ->where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->where('type', 'domain')
            ->whereRaw("(metadata->>'domain_id')::int = ?", [$domain->id])
            ->where('status', 'completed')
            ->max('score') ?? 0;

        $assessmentData = null;
        if ($assessment) {
            $selects = ['id', 'questionable_id', 'is_correct'];
            if ($includeSelectedOptions) {
                $selects[] = 'selected_options';
            }
            $responses = AssessmentResponse::where('assessment_id', $assessment->id)
                ->select($selects)
                ->get()
                ->map(function ($r) use ($includeSelectedOptions) {
                    $item = ['id' => $r->id, 'questionable_id' => $r->questionable_id, 'is_correct' => $r->is_correct];
                    if ($includeSelectedOptions) {
                        $item['selected_options'] = $r->selected_options;
                    }

                    return $item;
                })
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

        return [
            'assessmentData' => $assessmentData,
            'totalQuestions' => $totalQuestions,
            'completedCount' => $completedCount,
            'bestScore' => round((float) $bestScore, 1),
        ];
    }

    /**
     * Get objectives list structured by domain along with latest assessments.
     *
     * @return array<string, mixed>
     */
    public function getObjectivesList(Product $product, User $user): array
    {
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

        $assessmentsByObjective = Assessment::query()
            ->where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->where('type', 'objective')
            ->whereIn('status', ['in_progress', 'completed', 'paused'])
            ->orderByDesc('created_at')
            ->get()
            ->groupBy(fn (Assessment $a): string => isset($a->metadata['objective_id']) ? (string) $a->metadata['objective_id'] : '')
            ->filter(fn ($group, $objectiveId) => $objectiveId !== '');

        // Most recent attempt overall — drives the Continue/Start affordance.
        $latestAssessments = $assessmentsByObjective->map(fn ($group) => $group->first());

        // Most recent *completed* attempt — drives the Review affordance/score
        // badge. Kept separate from $latestAssessments so that starting a new
        // attempt on an objective you'd already completed doesn't make the
        // prior completed attempt (and its review) disappear from the payload.
        $latestCompleted = $assessmentsByObjective
            ->map(fn ($group) => $group->firstWhere('status', 'completed'))
            ->filter();

        $summarize = function ($assessment) {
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
        };

        $latestAssessmentsWithResponses = $latestAssessments->map($summarize);
        $latestCompletedAssessmentsWithResponses = $latestCompleted->map($summarize);

        $questionsCountByObjective = $objectives->mapWithKeys(function ($obj) {
            return [$obj->id => $obj->resolvedQuestions()->where('status', 'published')->count()];
        });

        $domainsWithObjectives = $domains->map(function ($domain) use ($objectives, $questionsCountByObjective) {
            return [
                'id' => $domain->id,
                'number' => $domain->number,
                'name' => $domain->name,
                'slug' => $domain->slug,
                'objectives' => $objectives->where('domain_id', $domain->id)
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

        return [
            'domainsWithObjectives' => $domainsWithObjectives,
            'latestAssessmentsWithResponses' => $latestAssessmentsWithResponses,
            'latestCompletedAssessmentsWithResponses' => $latestCompletedAssessmentsWithResponses,
            'proficiency' => $this->learnerProficiency->summaryForProduct((int) $user->id, (int) $product->id),
        ];
    }

    /**
     * Get objective detail data including assessment history, mastery counts, and topics.
     *
     * @return array<string, mixed>
     */
    public function getObjectiveDetailData(Product $product, Objective $objective, User $user): array
    {
        $assessment = Assessment::query()
            ->where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->where('type', 'objective')
            ->whereRaw("(metadata->>'objective_id')::int = ?", [$objective->id])
            ->whereIn('status', ['in_progress', 'paused'])
            ->latest()
            ->first();

        if (! $assessment) {
            $assessment = Assessment::query()
                ->where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->where('type', 'objective')
                ->whereRaw("(metadata->>'objective_id')::int = ?", [$objective->id])
                ->where('status', 'completed')
                ->latest()
                ->first();
        }

        $totalQuestions = $objective->resolvedQuestions()->where('status', 'published')->count();

        $completedCount = Assessment::query()
            ->where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->where('type', 'objective')
            ->whereRaw("(metadata->>'objective_id')::int = ?", [$objective->id])
            ->where('status', 'completed')
            ->count();

        $bestScore = Assessment::query()
            ->where('user_id', $user->id)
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

        return [
            'assessmentData' => $assessmentData,
            'totalQuestions' => $totalQuestions,
            'completedCount' => $completedCount,
            'bestScore' => round((float) $bestScore, 1),
            'topics' => $topics,
            'adaptiveBounds' => $this->adaptivePractice->computeBounds($objective),
        ];
    }

    /**
     * Row cap on the "attempts" list returned to the frontend, independent of how many
     * attempts a user has accumulated. Summary stats are computed from the full set, not
     * the capped list, so totals/averages stay accurate regardless of this limit.
     */
    private const MAX_ATTEMPT_ROWS = 100;

    /**
     * Columns needed to render an attempt-history row and compute summary stats, without
     * pulling the (potentially large) metadata/state columns per row.
     *
     * @var list<string>
     */
    private const ATTEMPT_HISTORY_COLUMNS = [
        'id', 'status', 'score', 'correct_answers', 'total_questions',
        'answered_questions', 'duration_seconds', 'completed_at', 'created_at',
    ];

    /**
     * Get the full attempt history and summary stats for a user's Practice quizzes on a given objective.
     *
     * @return array<string, mixed>
     */
    public function getObjectiveAttemptHistory(Product $product, Objective $objective, User $user): array
    {
        $assessments = Assessment::query()
            ->select(self::ATTEMPT_HISTORY_COLUMNS)
            ->where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->where('type', 'objective')
            ->whereRaw("(metadata->>'objective_id')::int = ?", [$objective->id])
            ->orderBy('created_at')
            ->get();

        return $this->buildAttemptHistory($assessments);
    }

    /**
     * Get the full attempt history and summary stats for a user's Domain quizzes on a given domain.
     *
     * @return array<string, mixed>
     */
    public function getDomainAttemptHistory(Product $product, Domain $domain, User $user): array
    {
        $assessments = Assessment::query()
            ->select(self::ATTEMPT_HISTORY_COLUMNS)
            ->where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->where('type', 'domain')
            ->whereRaw("(metadata->>'domain_id')::int = ?", [$domain->id])
            ->orderBy('created_at')
            ->get();

        return $this->buildAttemptHistory($assessments);
    }

    /**
     * @param  Collection<int, Assessment>  $assessments  Ordered oldest to newest.
     * @return array<string, mixed>
     */
    private function buildAttemptHistory(Collection $assessments): array
    {
        $completed = $assessments->where('status', 'completed')->values();
        $scores = $completed->map(fn ($assessment) => (float) ($assessment->score ?? 0));

        $count = $completed->count();
        $hasPrevious = $count > 1;
        $averageScore = $count > 0 ? round($scores->avg(), 1) : 0.0;
        $bestScore = $count > 0 ? round($scores->max(), 1) : 0.0;
        $latestScore = $count > 0 ? round((float) ($completed->last()->score ?? 0), 1) : 0.0;
        $lastThreeAverage = $scores->take(-3)->avg();
        $firstThreeAverage = $scores->take(3)->avg();
        $scoreImprovement = ($lastThreeAverage !== null && $firstThreeAverage !== null)
            ? round($lastThreeAverage - $firstThreeAverage, 1)
            : 0.0;

        $attempts = $assessments
            ->sortByDesc('created_at')
            ->take(self::MAX_ATTEMPT_ROWS)
            ->map(fn ($assessment) => [
                'id' => $assessment->id,
                'status' => $assessment->status,
                'score' => $assessment->score !== null ? (float) $assessment->score : null,
                'correct_answers' => $assessment->correct_answers,
                'total_questions' => $assessment->total_questions,
                'answered_questions' => $assessment->answered_questions,
                'duration_seconds' => $assessment->duration_seconds,
                'completed_at' => $assessment->completed_at,
                'created_at' => $assessment->created_at,
                'can_resume' => in_array($assessment->status, ['in_progress', 'paused'], true),
            ])
            ->values()
            ->all();

        return [
            'attempts' => $attempts,
            'summary' => [
                'count' => $count,
                'bestScore' => $bestScore,
                'averageScore' => $averageScore,
                'latestScore' => $latestScore,
                'scoreImprovement' => $scoreImprovement,
                'hasPrevious' => $hasPrevious,
                'totalAttempts' => $assessments->count(),
                'attemptsTruncated' => $assessments->count() > self::MAX_ATTEMPT_ROWS,
            ],
        ];
    }

    /**
     * Get aggregate statistics and counts for a product course.
     *
     * @return array<string, int>
     */
    public function getProductCourseStats(Product $product): array
    {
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

        return [
            'totalDomains' => $course->domains->count(),
            'totalStudyNotes' => $totalStudyNotes,
            'totalFlashcards' => $totalFlashcards,
            'totalVideos' => $totalVideos,
            'totalLessons' => $totalLessons,
        ];
    }

    /**
     * Get product types formatted for navigation.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getProductTypes(Product $product, bool $withRoutes = false): array
    {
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

        return $product->productTypes()
            ->where('is_active', true)
            ->orderBy('product_product_type.sort_order', 'asc')
            ->orderBy('product_types.name', 'asc')
            ->get()
            ->map(function ($type) use ($withRoutes, $routeMap) {
                $item = [
                    'id' => $type->id,
                    'name' => $type->name,
                    'slug' => $type->slug,
                ];
                if ($withRoutes) {
                    $item['route'] = $routeMap[$type->slug] ?? null;
                }

                return $item;
            })
            ->values()
            ->all();
    }

    /**
     * Get study notes index data grouped by topic slug.
     *
     * @return array<string, mixed>
     */
    public function getStudyIndexData(Product $product): array
    {
        $course = $product->course()->firstOrFail();
        $domainIds = $course->domains->pluck('id');

        $topics = DB::table('topics')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('objectives.domain_id', $domainIds)
            ->where('topics.is_active', true)
            ->select('topics.*', 'objectives.name as objective_name', 'objectives.slug as objective_slug',
                'domains.name as domain_name', 'domains.slug as domain_slug')
            ->join('domains', 'domains.id', '=', 'objectives.domain_id')
            ->orderBy('domains.number')
            ->orderBy('objectives.order')
            ->orderBy('topics.order')
            ->get();

        $notesByTopic = [];
        foreach ($topics as $topic) {
            $studyNote = StudyNote::query()
                ->where('topic_id', $topic->id)
                ->where('is_active', true)
                ->orderByDesc('updated_at')
                ->first();

            if ($studyNote) {
                $notesByTopic[$topic->slug] = [
                    'topic' => [
                        'id' => $topic->id,
                        'name' => $topic->name,
                        'slug' => $topic->slug,
                    ],
                    'objective' => [
                        'name' => $topic->objective_name,
                        'slug' => $topic->objective_slug,
                    ],
                    'domain' => [
                        'name' => $topic->domain_name,
                        'slug' => $topic->domain_slug,
                    ],
                    'studyNote' => [
                        'id' => $studyNote->id,
                        'title' => $studyNote->title,
                        'updated_at' => $studyNote->updated_at?->toIso8601String(),
                    ],
                ];
            }
        }

        return $notesByTopic;
    }
}
