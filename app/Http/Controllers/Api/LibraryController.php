<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Lesson;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StudyNote;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class LibraryController extends Controller
{
    /**
     * Display enrolled courses for authenticated user (Library hub)
     */
    public function index(): Response
    {
        $orderItems = OrderItem::query()
            ->with([
                'product:id,name,slug,course_id',
                'product.course.vendor',
                'product.course.domains' => function ($q) {
                    $q->with('topics')->orderBy('number')->orderBy('name');
                },
                'order:id,user_id,status,created_at',
            ])
            ->whereHas('order', function ($query) {
                $query->where('user_id', auth()->id())
                    ->where('status', Order::STATUS_PAID);
            })
            ->orderByDesc('created_at')
            ->get()
            ->unique(fn ($item) => $item->product?->course_id)
            ->values();

        return Inertia::render('Library', [
            'enrollments' => $orderItems->map(function ($item) {
                return [
                    'id' => $item->product->course_id,
                    'course' => $item->product->course,
                    'product' => [
                        'id' => $item->product->id,
                        'name' => $item->product->name,
                        'slug' => $item->product->slug,
                    ],
                    'enrolled_at' => optional($item->order?->created_at)->toIso8601String(),
                    'status' => 'active',
                ];
            }),
        ]);
    }

    /**
     * Display course progress page for enrolled users
     */
    public function progress(Course $course): RedirectResponse|Response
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

        $course->load(['vendor:id,name,code', 'domains' => function ($q) {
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

        $totalStudyNotes = Schema::hasTable('study_notes')
            ? DB::table('study_notes')->whereIn('topic_id', function ($q) use ($domainIds) {
                $q->select('id')->from('topics')->join('objectives', 'objectives.id', '=', 'topics.objective_id')->whereIn('objectives.domain_id', $domainIds);
            })->count()
            : 0;
        $totalVideos = Schema::hasTable('videos')
            ? DB::table('videos')->where('course_id', $course->id)->count()
            : 0;
        $totalFlashcards = Schema::hasTable('flashcards')
            ? DB::table('flashcards')->where('course_id', $course->id)->count()
            : 0;

        $routeMap = $this->productTypeRouteMap();

        $types = $product->productTypes()
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(fn ($type) => [
                'id' => $type->id,
                'name' => $type->name,
                'slug' => $type->slug,
                'route' => $routeMap[$type->slug] ?? null,
            ])
            ->values()
            ->all();

        return Inertia::render('learn/ProductHome', [
            'course' => $this->courseOutlineForProduct($product),
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'short_description' => $product->short_description,
                'types' => $types,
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
        ]);
    }

    public function studyNotes(Product $product): Response
    {
        return Inertia::render('learn/study-notes/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->courseOutlineForProduct($product),
            'component' => null,
        ]);
    }

    /**
     * Display a specific study note by topic
     */
    public function studyNotesTopic(Product $product, int|string $topicId): RedirectResponse|Response
    {
        $course = $product->course()->firstOrFail();
        $domainIds = $course->domains->pluck('id');

        // Find topic by ID
        $topic = DB::table('topics')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')->whereIn('objectives.domain_id', $domainIds)
            ->where('id', $topicId)
            ->first();

        if (! $topic) {
            return redirect()->route('learn.study-notes.index', ['product' => $product->slug])
                ->with('error', 'Study note not found.');
        }

        $studyNote = StudyNote::query()
            ->where('topic_id', $topic->id)
            ->where('is_active', true)
            ->orderByDesc('updated_at')
            ->first();

        $blocks = collect();
        if ($studyNote) {
            $blocks = $studyNote->blocks()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        }

        // Get next/previous topics
        $allTopics = DB::table('topics')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')->whereIn('objectives.domain_id', $domainIds)
            ->select('topics.id', 'topics.slug', 'topics.name')
            ->orderBy('objectives.domain_id')
            ->orderBy('lesson_id')
            ->orderBy('order')
            ->get();

        $currentTopicIndex = $allTopics->search(function ($t) use ($topic) {
            return $t->id === $topic->id;
        });

        $previousNote = $currentTopicIndex > 0 ? $allTopics[$currentTopicIndex - 1] : null;
        $nextNote = $currentTopicIndex < $allTopics->count() - 1 ? $allTopics[$currentTopicIndex + 1] : null;

        return Inertia::render('learn/study-notes/Show', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->courseOutlineForProduct($product),
            'topic' => (array) $topic,
            'studyNote' => $studyNote,
            'blocks' => $blocks->values()->all(),
            'previousNote' => $previousNote ? (array) $previousNote : null,
            'nextNote' => $nextNote ? (array) $nextNote : null,
        ]);
    }

    public function lessons(Product $product): Response
    {
        return Inertia::render('learn/Lessons/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->courseOutlineForProduct($product),
            'latestAssessments' => [],
        ]);
    }

    public function domains(Product $product): Response
    {
        $course = $product->course()->firstOrFail();
        $domainModels = Domain::where('course_id', $course->id)
            ->orderBy('number')
            ->orderBy('name')
            ->get();

        $lessonsByDomain = Lesson::query()
            ->join('lesson_topic', 'lesson_topic.lesson_id', '=', 'lessons.id')
            ->join('topics', 'topics.id', '=', 'lesson_topic.topic_id')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('objectives.domain_id', $domainModels->pluck('id'))
            ->select('lessons.*', 'objectives.domain_id')
            ->orderBy('lessons.number')
            ->distinct()
            ->get()
            ->groupBy('domain_id');

        $domains = $domainModels->map(fn ($domain) => [
            'id' => $domain->id,
            'number' => $domain->number,
            'name' => $domain->name,
            'slug' => $domain->slug,
            'description' => $domain->description ?? null,
            'questions_count' => 0,
            'lessons' => ($lessonsByDomain[$domain->id] ?? collect())->map(fn ($l) => [
                'id' => $l->id,
                'number' => $l->number,
                'name' => $l->name,
                'slug' => $l->slug,
            ])->values()->all(),
        ])
            ->values()
            ->all();

        return Inertia::render('learn/domains/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domains' => $domains,
            'latestAssessments' => [],
        ]);
    }

    public function exams(Product $product): Response
    {
        $course = $product->course()->firstOrFail();

        return Inertia::render('learn/Exams/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'examSettings' => ['canTakeExam' => true, 'cooldownEndsAt' => null],
            'userExams' => [],
        ]);
    }

    public function resources(Product $product): Response
    {
        $course = $product->course()->firstOrFail();
        $domainIds = Domain::where('course_id', $course->id)->pluck('id');

        $totalVideos = Schema::hasTable('videos') ? DB::table('videos')->where('course_id', $course->id)->count() : 0;
        $totalFlashcards = Schema::hasTable('flashcards') ? DB::table('flashcards')->where('course_id', $course->id)->count() : 0;

        return Inertia::render('learn/resources/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'stats' => ['videos' => $totalVideos, 'documents' => 0, 'flashcards' => $totalFlashcards],
        ]);
    }

    public function flashcards(Product $product): Response
    {
        return Inertia::render('learn/flash-cards/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->courseOutlineForProduct($product),
            'component' => null,
        ]);
    }

    public function videos(Product $product): Response
    {
        return Inertia::render('learn/Videos/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->courseOutlineForProduct($product),
            'component' => null,
        ]);
    }

    public function studyPlan(Product $product): Response
    {
        return Inertia::render('learn/study-plan/Dashboard', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->courseOutlineForProduct($product),
            'studyPlan' => null,
            'insights' => null,
            'weeklySchedule' => [],
            'todaySchedule' => [],
            'adaptationAvailable' => false,
        ]);
    }

    /**
     * @return array<string, string|null>
     */
    private function productTypeRouteMap(): array
    {
        return [
            'study-notes' => 'learn.study-notes.index',
            'lesson' => 'learn.lessons.index',
            'domain' => 'learn.domains.index',
            'exam' => 'learn.exams.index',
            'flashcards' => 'learn.resources.flashcards',
            'videos' => 'learn.resources.videos',
            'resources' => 'learn.resources.index',
            'activities' => null,
        ];
    }

    /**
     * Domains → lessons → topics → study notes (metadata) for learner navigation.
     *
     * Matches the catalog model: {@see Lesson::topics()}, {@see Topic}'s topic_id on study_notes.
     *
     * @return array<string, mixed>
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
            'domains' => $domains->map(function ($domain) use ($lessons, $topics, $studyNotesByTopic) {
                $domainLessons = ($lessons[$domain->id] ?? collect())->map(function ($lesson) use ($topics, $studyNotesByTopic) {
                    $lessonTopics = ($topics[$lesson->id] ?? collect())->map(function ($topic) use ($studyNotesByTopic) {
                        $notes = $studyNotesByTopic->get($topic->id, collect());

                        return [
                            'id' => $topic->id,
                            'name' => $topic->name,
                            'code' => $topic->code,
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
