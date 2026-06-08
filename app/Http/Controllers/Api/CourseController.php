<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Domain;
use App\Models\ExamSetting;
use App\Models\Lesson;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Topic;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class CourseController extends Controller
{
    /**
     * Domains → lessons → topics tree for StudyLayout navigation (and lesson pages).
     *
     * @return array{id: int, name: string, code: string|null, domains: array<int, mixed>}
     */
    protected function courseOutlineForProduct(Product $product): array
    {
        $course = $product->course()->firstOrFail();
        $domains = Domain::where('course_id', $course->id)->orderBy('number')->orderBy('name')->get();
        $lessons = Lesson::query()
            ->join('lesson_topic', 'lesson_topic.lesson_id', '=', 'lessons.id')
            ->join('topics', 'topics.id', '=', 'lesson_topic.topic_id')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('objectives.domain_id', $domains->pluck('id'))
            ->select('lessons.*', 'objectives.domain_id')
            ->orderBy('lessons.number')
            ->orderBy('lessons.code')
            ->distinct()
            ->get()
            ->groupBy('domain_id');
        $topics = Topic::query()
            ->join('lesson_topic', 'lesson_topic.topic_id', '=', 'topics.id')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('objectives.domain_id', $domains->pluck('id'))
            ->select('topics.*', 'lesson_topic.lesson_id')
            ->orderBy('lesson_topic.order')
            ->get()
            ->groupBy('lesson_id');

        return [
            'id' => $course->id,
            'name' => $course->name,
            'code' => $course->code,
            'domains' => $domains->map(function ($domain) use ($lessons, $topics) {
                $domainLessons = ($lessons[$domain->id] ?? collect())->map(function ($lesson) use ($topics) {
                    return [
                        'id' => $lesson->id,
                        'number' => $lesson->number ?? 0,
                        'code' => $lesson->code,
                        'name' => $lesson->name,
                        'slug' => $lesson->slug,
                        'questions_count' => 0,
                        'topics' => ($topics[$lesson->id] ?? collect())->map(fn ($topic) => [
                            'id' => $topic->id,
                            'name' => $topic->name,
                            'code' => $topic->code,
                        ])->values()->all(),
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

    /**
     * Display a listing of active products for certifications page
     */
    public function certificationsIndex(): Response
    {
        $products = Product::with(['course:id,name,slug,code,vendor_id', 'course.examSetting:id,course_id,duration_minutes,passing_percentage,question_count', 'course.vendor:id,name,code,logo_url', 'activePrices'])
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $vendors = Vendor::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'logo_url']);

        return Inertia::render('products/Index', [
            'products' => $products,
            'vendors' => $vendors,
        ]);
    }

    /**
     * Display a listing of active courses
     */
    public function index(): Response
    {
        $courses = Course::where('is_active', true)
            ->with(['vendor:id,name,code'])
            ->orderBy('name')
            ->paginate(12);

        $vendors = Vendor::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return Inertia::render('courses/Index', [
            'courses' => $courses,
            'vendors' => $vendors,
        ]);
    }

    /**
     * Display a specific course with details
     */
    public function show(Product|Course $courseOrProduct): Response
    {
        // Resolve course from Product if needed
        $course = $courseOrProduct instanceof Product ? $courseOrProduct->course : $courseOrProduct;
        $course->load(['vendor:id,name,code', 'domains' => function ($q) {
            $q->with('topics')
                ->orderBy('number')
                ->orderBy('name');
        }]);

        $userEnrollment = null;
        if (auth()->check()) {
            $existingPurchase = OrderItem::query()
                ->with(['product:id,name,slug,course_id', 'order:id,user_id,status,created_at'])
                ->where('course_id', $course->id)
                ->whereHas('order', function ($query) {
                    $query->where('user_id', auth()->id())
                        ->where('status', Order::STATUS_PAID);
                })
                ->latest('id')
                ->first();

            if ($existingPurchase) {
                $userEnrollment = [
                    'status' => 'active',
                    'purchased_at' => optional($existingPurchase->order?->created_at)->toIso8601String(),
                    'product' => $existingPurchase->product ? [
                        'id' => $existingPurchase->product->id,
                        'name' => $existingPurchase->product->name,
                        'slug' => $existingPurchase->product->slug,
                    ] : null,
                ];
            }
        }

        return Inertia::render('courses/Show', [
            'course' => $course->toArray(),
            'userEnrollment' => $userEnrollment,
        ]);
    }

    /**
     * Member home: overview and shortcuts.
     */
    public function memberDashboard(): Response
    {
        $enrolledCoursesCount = OrderItem::query()
            ->whereHas('order', function ($query) {
                $query->where('user_id', auth()->id())
                    ->where('status', Order::STATUS_PAID);
            })
            ->pluck('course_id')
            ->unique()
            ->count();

        return Inertia::render('dashboard/Index', [
            'enrolledCoursesCount' => $enrolledCoursesCount,
        ]);
    }

    /**
     * Display course progress page for enrolled users
     */
    public function progress(Course $course)
    {
        // Verify user has paid access via a purchased product for this course
        $orderItem = OrderItem::query()
            ->with('product:id,name,slug,course_id')
            ->where('course_id', $course->id)
            ->whereHas('order', function ($query) {
                $query->where('user_id', auth()->id())
                    ->where('status', Order::STATUS_PAID);
            })
            ->latest('id')
            ->first();

        if (! $orderItem) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'Purchase is required to access this course.');
        }

        $course->load(['vendor:id,name,code', 'examSetting:id,course_id,duration_minutes,passing_percentage,question_count', 'domains' => function ($q) {
            $q->with('topics')
                ->orderBy('number')
                ->orderBy('name');
        }]);

        return Inertia::render('courses/Progress', [
            'course' => $course->toArray(),
            'enrollment' => [
                'status' => 'active',
                'enrolled_at' => optional($orderItem->created_at)?->toIso8601String(),
                'product_id' => $orderItem->product_id,
                'product' => $orderItem->product ? [
                    'id' => $orderItem->product->id,
                    'name' => $orderItem->product->name,
                    'slug' => $orderItem->product->slug,
                ] : null,
            ],
        ]);
    }

    public function learn(Product $product): Response
    {
        $course = $product->course()->with(['domains' => fn ($q) => $q->orderBy('number')->orderBy('name')])->firstOrFail();
        $domainIds = $course->domains->pluck('id');

        $totalLessons = Schema::hasTable('lessons')
            ? DB::table('lesson_topic')->join('topics', 'topics.id', '=', 'lesson_topic.topic_id')->join('objectives', 'objectives.id', '=', 'topics.objective_id')->whereIn('objectives.domain_id', $domainIds)->distinct()->count('lesson_topic.lesson_id')
            : 0;
        $totalTopics = Schema::hasTable('topics')
            ? DB::table('topics')->join('objectives', 'objectives.id', '=', 'topics.objective_id')->whereIn('objectives.domain_id', $domainIds)->count()
            : 0;

        $totalStudyNotes = Schema::hasTable('study_notes')
            ? DB::table('study_notes')
                ->join('topics', 'topics.id', '=', 'study_notes.topic_id')
                ->join('objectives', 'objectives.id', '=', 'topics.objective_id')->whereIn('objectives.domain_id', $domainIds)
                ->count()
            : 0;
        $totalVideos = Schema::hasTable('videos')
            ? DB::table('videos')->where('course_id', $course->id)->count()
            : 0;
        $totalFlashcards = Schema::hasTable('flashcards')
            ? DB::table('flashcards')->where('course_id', $course->id)->count()
            : 0;

        return Inertia::render('learn/ProductHome', [
            'course' => $this->courseOutlineForProduct($product),
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'short_description' => $product->short_description,
                'types' => [],
            ],
            'progress' => [
                'completion_percentage' => 0,
                'completed_lessons' => 0,
                'total_lessons' => $totalLessons,
                'completed_topics' => 0,
                'total_topics' => $totalTopics,
                'total_study_time' => 0,
                'average_score' => 0,
                'study_streak' => 0,
                'last_studied' => null,
            ],
            'studyPlan' => null,
            'recentSessions' => [],
            'upcomingDeadlines' => [],
            'stats' => [
                'totalDomains' => $course->domains->count(),
                'totalStudyNotes' => $totalStudyNotes,
                'totalFlashcards' => $totalFlashcards,
                'totalVideos' => $totalVideos,
            ],
        ]);
    }

    public function lessonsIndex(Product $product): Response
    {
        return Inertia::render('learn/Lessons/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->courseOutlineForProduct($product),
            'latestAssessments' => [],
        ]);
    }

    public function lessonsQuizShow(Product $product, Lesson $lesson)
    {
        return redirect()
            ->route('learn.lessons.index', ['product' => $product->slug])
            ->with('success', "Quiz route for {$lesson->code} is available next.");
    }

    public function studyNotesIndex(Product $product): Response
    {
        $course = $product->course()->firstOrFail();
        $domains = Domain::where('course_id', $course->id)->orderBy('number')->orderBy('name')->get();

        $coursePayload = $this->courseOutlineForProduct($product);

        $notes = collect();
        if (Schema::hasTable('study_notes')) {
            $notes = DB::table('study_notes')
                ->where('course_id', $course->id)
                ->orderBy('sort_order')
                ->limit(100)
                ->get();
        }

        $topicLookup = Topic::whereHas('objective', fn ($q) => $q->whereIn('domain_id', $domains->pluck('id')))->get()->keyBy('id');
        $studyNotesData = $notes->map(function ($note) use ($topicLookup) {
            $topic = $topicLookup->get($note->topic_id);

            return [
                'id' => $note->id,
                'level' => 'Beginner',
                'topic' => [
                    'id' => $topic?->id,
                    'name' => $topic?->name ?? $note->title,
                    'code' => $topic?->code ?? $note->slug,
                    'domain' => $topic?->domain ? ['id' => $topic->domain->id, 'name' => $topic->domain->name] : null,
                ],
                'user_progress' => null,
            ];
        })->values();

        if ($studyNotesData->isEmpty()) {
            $studyNotesData = Topic::whereHas('objective', fn ($q) => $q->whereIn('domain_id', $domains->pluck('id')))
                ->limit(60)
                ->get()
                ->map(fn ($topic) => [
                    'id' => $topic->id,
                    'level' => 'Beginner',
                    'topic' => [
                        'id' => $topic->id,
                        'name' => $topic->name,
                        'code' => $topic->code ?? $topic->name,
                        'domain' => $topic->domain ? ['id' => $topic->domain->id, 'name' => $topic->domain->name] : null,
                    ],
                    'user_progress' => null,
                ]);
        }

        $studyNotes = new LengthAwarePaginator(
            $studyNotesData->forPage(1, 100)->values(),
            $studyNotesData->count(),
            100,
            1
        );

        return Inertia::render('learn/study-notes/Dashboard', [
            'course' => $coursePayload,
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'stats' => [
                'totalTopics' => Topic::whereHas('objective', fn ($q) => $q->whereIn('domain_id', $domains->pluck('id')))->count(),
                'completedTopics' => 0,
                'inProgressTopics' => 0,
                'averageScore' => 0,
                'completionPercentage' => 0,
            ],
            'nextTopic' => Topic::whereHas('objective', fn ($q) => $q->whereIn('domain_id', $domains->pluck('id')))->orderBy('id')->first(),
            'recentActivity' => [],
            'studyNotes' => $studyNotes,
        ]);
    }

    public function studyNotesShow(Product $product, string $studyNote): Response
    {
        return Inertia::render('learn/study-notes/Overview', [
            'course' => $this->courseOutlineForProduct($product),
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
            ],
        ]);
    }

    public function studyNotesShowByTopic(Product $product, Topic $topic): Response
    {
        return Inertia::render('learn/study-notes/Overview', [
            'course' => $this->courseOutlineForProduct($product),
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
            ],
        ]);
    }

    public function resourcesIndex(Product $product): Response
    {
        $courseId = $product->course_id;

        return Inertia::render('learn/resources/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->courseOutlineForProduct($product),
            'stats' => [
                'videos' => Schema::hasTable('videos') ? DB::table('videos')->where('course_id', $courseId)->count() : 0,
                'documents' => Schema::hasTable('resources') ? DB::table('resources')->where('course_id', $courseId)->count() : 0,
                'flashcards' => Schema::hasTable('flashcards') ? DB::table('flashcards')->where('course_id', $courseId)->count() : 0,
            ],
        ]);
    }

    public function resourcesVideos(Request $request, Product $product): Response
    {
        $topics = Topic::whereHas('domain', fn ($q) => $q->where('course_id', $product->course_id))
            ->get(['id', 'name']);

        $videos = new LengthAwarePaginator([], 0, 12, 1);

        return Inertia::render('learn/resources/Videos', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->courseOutlineForProduct($product),
            'videos' => $videos,
            'topics' => $topics,
            'filters' => $request->only(['search', 'topic_id', 'duration']),
        ]);
    }

    public function resourcesDocuments(Request $request, Product $product): Response
    {
        $topics = Topic::whereHas('domain', fn ($q) => $q->where('course_id', $product->course_id))
            ->get(['id', 'name']);
        $resources = new LengthAwarePaginator([], 0, 12, 1);

        return Inertia::render('learn/resources/Documents', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->courseOutlineForProduct($product),
            'resources' => $resources,
            'topics' => $topics,
            'resourceTypes' => [],
            'filters' => $request->only(['search', 'topic_id', 'type']),
        ]);
    }

    public function resourcesFlashcards(Request $request, Product $product): Response
    {
        $course = $product->course()->firstOrFail();
        $lessons = Lesson::query()
            ->join('lesson_topic', 'lesson_topic.lesson_id', '=', 'lessons.id')
            ->join('topics as lt', 'lt.id', '=', 'lesson_topic.topic_id')
            ->join('objectives', 'objectives.id', '=', 'lt.objective_id')
            ->join('domains', 'domains.id', '=', 'objectives.domain_id')
            ->where('domains.course_id', $course->id)
            ->select('lessons.*')
            ->distinct()
            ->with(['topics:id,name'])
            ->limit(24)
            ->get();

        $decks = $lessons->map(fn ($lesson) => [
            'lesson' => [
                'id' => $lesson->id,
                'name' => $lesson->name,
                'topics' => $lesson->topics->map(fn ($topic) => ['id' => $topic->id, 'name' => $topic->name])->values(),
            ],
            'total_cards' => 0,
            'mastered' => 0,
            'learn' => 0,
            'new' => 0,
            'last_studied' => null,
        ])->values();

        $topics = Topic::whereHas('domain', fn ($q) => $q->where('course_id', $course->id))->get(['id', 'name']);

        return Inertia::render('learn/resources/Flashcards', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->courseOutlineForProduct($product),
            'flashcardDecks' => $decks,
            'topics' => $topics,
            'filters' => $request->only(['search', 'topic_id', 'difficulty']),
        ]);
    }

    public function resourcesRate(Product $product, int $resourceId)
    {
        return back()->with('success', 'Thanks for rating this resource.');
    }

    public function examsIndex(Product $product): Response
    {
        $exam = ExamSetting::with('examType')
            ->where('course_id', $product->course_id)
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
            'attemptCount' => 0,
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
            'course' => $this->courseOutlineForProduct($product),
            'examSettings' => $examSettings,
            'userExams' => [],
        ]);
    }

    public function examsStart(Product $product, ExamSetting $examSetting)
    {
        return redirect()
            ->route('learn.exams.index', ['product' => $product->slug])
            ->with('success', 'Exam launch flow will be wired in next slice.');
    }

    public function examsResults(Product $product, int $exam)
    {
        return redirect()
            ->route('learn.exams.index', ['product' => $product->slug])
            ->with('success', 'Result details will be available after exam flow is connected.');
    }
}
