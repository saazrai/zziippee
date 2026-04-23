<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\AIGenerationException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GenerateStudyNoteRequest;
use App\Http\Requests\Admin\StoreGeneratedStudyNoteRequest;
use App\Models\AIProviderSetting;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Lesson;
use App\Models\Product;
use App\Models\StudyNote;
use App\Models\Topic;
use App\Services\AISettingsService;
use App\Services\FilterBuilderService;
use App\Services\StudyNoteGenerationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Throwable;

/**
 * StudyNoteController
 *
 * Manages study notes in the admin panel.
 * Study notes are learning materials linked to topics with optional
 * AI-generated content, difficulty levels, and estimated read times.
 */
class StudyNoteController extends Controller
{
    public function __construct(
        private readonly StudyNoteGenerationService $generationService,
        private readonly FilterBuilderService $filterBuilder,
        private readonly AISettingsService $aiSettings,
    ) {}

    /**
     * Display a listing of study notes.
     *
     * Retrieves paginated study notes with filtering by search term
     * and course.
     */
    public function index(Request $request): Response
    {
        $courses = Course::query()
            ->withCount(['domains', 'products'])
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'slug', 'description']);

        $noteStatsByCourse = StudyNote::query()
            ->join('topics', 'topics.id', '=', 'study_notes.topic_id')
            ->join('domains', 'domains.id', '=', 'topics.domain_id')
            ->selectRaw('domains.course_id, count(*) as total_notes')
            ->groupBy('domains.course_id')
            ->pluck('total_notes', 'course_id');

        $workspaceProductSlugs = Product::query()
            ->select(['course_id', 'slug', 'name', 'is_active'])
            ->whereIn('course_id', $courses->pluck('id'))
            ->orderBy('course_id')
            ->orderByRaw('CASE WHEN is_active THEN 0 ELSE 1 END')
            ->orderBy('name')
            ->get()
            ->unique('course_id')
            ->keyBy('course_id');

        $courses = $courses->map(function ($course) use ($noteStatsByCourse, $workspaceProductSlugs) {
            return [
                'id' => $course->id,
                'name' => $course->name,
                'code' => $course->code,
                'slug' => $course->slug,
                'description' => $course->description,
                'domains_count' => (int) $course->domains_count,
                'products_count' => (int) $course->products_count,
                'study_notes_count' => (int) ($noteStatsByCourse[$course->id] ?? 0),
                'workspace_product_slug' => $workspaceProductSlugs->get($course->id)?->slug,
            ];
        })->values();

        return Inertia::render('admin/study-notes/Index', [
            'courses' => $courses,
        ]);
    }

    public function workspace(Product $product): Response
    {
        $course = $product->course()->firstOrFail();

        return Inertia::render('admin/study-notes/CourseWorkspace', [
            'productSlug' => $product->slug,
            'course' => $this->courseOutline($course),
            'selectedTopic' => null,
            'studyNote' => null,
            'blocks' => [],
        ]);
    }

    public function workspaceTopic(Product $product, string $topicSlug): Response
    {
        $course = $product->course()->firstOrFail();
        $courseOutline = $this->courseOutline($course);

        $topic = Topic::query()
            ->where('slug', $topicSlug)
            ->whereIn('domain_id', collect($courseOutline['domains'])->pluck('id'))
            ->with('domain')
            ->firstOrFail();

        // Prefer the same note learners see (active, most recently updated). Fall back to the latest
        // row so authors can still open a draft workspace when nothing is active yet.
        $studyNote = StudyNote::query()
            ->where('topic_id', $topic->id)
            ->where('is_active', true)
            ->orderByDesc('updated_at')
            ->first()
            ?? StudyNote::query()
                ->where('topic_id', $topic->id)
                ->orderByDesc('updated_at')
                ->first();

        $blocks = collect();
        if ($studyNote) {
            $blocks = $studyNote->blocks()->ordered()->get();
        }

        return Inertia::render('admin/study-notes/CourseWorkspace', [
            'productSlug' => $product->slug,
            'course' => $courseOutline,
            'selectedTopic' => [
                'id' => $topic->id,
                'name' => $topic->name,
                'slug' => $topic->slug,
                'code' => $topic->code,
            ],
            'studyNote' => $studyNote,
            'blocks' => $blocks->values(),
        ]);
    }

    /**
     * Show the form for creating a new study note.
     */
    public function create(): Response
    {
        $topics = Topic::with('domain.course')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return Inertia::render('admin/study-notes/Create', [
            'topics' => $topics,
            'levels' => ['beginner', 'intermediate', 'advanced'],
        ]);
    }

    /**
     * Store a newly created study note.
     *
     * Creates a study note linked to a topic with optional AI prompt.
     * Generates a default title and content placeholder.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'topic_id' => 'required|exists:topics,id',
            'level' => 'required|in:beginner,intermediate,advanced',
            'ai_prompt' => 'nullable|string',
        ]);

        $topic = Topic::findOrFail($validated['topic_id']);

        $studyNote = StudyNote::create([
            'study_note_id' => (string) Str::uuid(),
            'topic_id' => $topic->id,
            'level' => $validated['level'],
            'title' => $topic->name.' - Study Note',
            'learn_objectives' => [],
            'is_active' => true,
            'ai_prompt' => $validated['ai_prompt'] ?? null,
            'estimated_read_time' => 300,
            'slug' => Str::slug($topic->name.'-'.$validated['level'].'-'.time()),
        ]);

        return redirect()->route('admin.content.study-notes.edit', $studyNote)
            ->with('success', 'Study note created successfully.');
    }

    /**
     * Display a specific study note.
     */
    public function show(StudyNote $studyNote): Response
    {
        $studyNote->load([
            'topic.domain.course',
            'blocks' => fn ($query) => $query->ordered(),
        ]);

        return Inertia::render('admin/study-notes/Show', [
            'studyNote' => $studyNote,
        ]);
    }

    /**
     * Show the form for editing a study note.
     */
    public function edit(StudyNote $studyNote): Response
    {
        $studyNote->load([
            'topic.domain.course',
            'blocks' => fn ($query) => $query->ordered(),
        ]);

        return Inertia::render('admin/study-notes/Edit', [
            'studyNote' => $studyNote,
            'levels' => ['beginner', 'intermediate', 'advanced'],
        ]);
    }

    /**
     * Update a study note.
     *
     * Updates title, content, level, and optional fields like learn objectives,
     * AI prompt, and estimated read time.
     */
    public function update(Request $request, StudyNote $studyNote): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'level' => 'required|in:beginner,intermediate,advanced',
            'is_active' => 'boolean',
            'ai_prompt' => 'nullable|string',
            'learn_objectives' => 'nullable|array',
            'learn_objectives.*' => 'string',
            'estimated_read_time' => 'nullable|integer|min:60',
        ]);

        $studyNote->update([
            'title' => $validated['title'],
            'level' => $validated['level'],
            'is_active' => $validated['is_active'] ?? true,
            'ai_prompt' => $validated['ai_prompt'],
            'learn_objectives' => $validated['learn_objectives'] ?? [],
            'estimated_read_time' => $validated['estimated_read_time'] ?? 300,
        ]);

        return redirect()->route('admin.content.study-notes.show', $studyNote)
            ->with('success', 'Study note updated successfully.');
    }

    /**
     * Toggle the active status of a study note.
     */
    public function toggleStatus(StudyNote $studyNote): RedirectResponse
    {
        $studyNote->update(['is_active' => ! $studyNote->is_active]);
        $status = $studyNote->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Study note {$status} successfully.");
    }

    /**
     * Delete a study note.
     */
    public function destroy(StudyNote $studyNote): RedirectResponse
    {
        $studyNote->delete();

        return redirect()->route('admin.content.study-notes.index')
            ->with('success', 'Study note deleted successfully.');
    }

    public function generateForm(): Response|RedirectResponse
    {
        if (request()->query('_source') === 'workspace' && request()->filled('course_id') && request()->filled('topic_id')) {
            $courseId = request()->integer('course_id');
            $topicId = request()->integer('topic_id');
            $topic = Topic::query()->with('domain')->find($topicId);
            if ($topic && $topic->domain && (int) $topic->domain->course_id === $courseId) {
                $product = Product::query()
                    ->where('course_id', $courseId)
                    ->where('is_active', true)
                    ->orderBy('name')
                    ->first()
                    ?? Product::query()->where('course_id', $courseId)->orderBy('name')->first();
                if ($product && $topic->slug) {
                    return redirect()->route('admin.learn.study-notes.workspace.generate', [
                        'product' => $product->slug,
                        'topicSlug' => $topic->slug,
                    ], 301);
                }
            }
        }

        $course = null;
        $selectedTopic = null;
        $courseId = request()->integer('course_id');
        $topicId = request()->integer('topic_id');

        if ($courseId) {
            $courseModel = Course::query()->find($courseId);
            if ($courseModel) {
                $course = $this->courseOutline($courseModel);
            }
        }

        if ($course && $topicId) {
            $topic = Topic::query()
                ->where('id', $topicId)
                ->whereIn('domain_id', collect($course['domains'])->pluck('id'))
                ->first();

            if ($topic) {
                $selectedTopic = [
                    'id' => $topic->id,
                    'name' => $topic->name,
                    'slug' => $topic->slug,
                    'code' => $topic->code,
                ];
            }
        }

        return $this->renderGeneratePage($course, $selectedTopic, null);
    }

    public function workspaceGenerateForm(Product $product, string $topicSlug): Response
    {
        $courseModel = $product->course()->firstOrFail();
        $course = $this->courseOutline($courseModel);

        $topic = Topic::query()
            ->where('slug', $topicSlug)
            ->whereIn('domain_id', collect($course['domains'])->pluck('id'))
            ->firstOrFail();

        $selectedTopic = [
            'id' => $topic->id,
            'name' => $topic->name,
            'slug' => $topic->slug,
            'code' => $topic->code,
        ];

        return $this->renderGeneratePage($course, $selectedTopic, $product->slug);
    }

    private function renderGeneratePage(?array $course, ?array $selectedTopic, ?string $productSlug): Response
    {
        $defaultProvider = $this->aiSettings->getDefaultProvider();
        $dbProviders = AIProviderSetting::query()->where('is_enabled', true)->orderBy('priority')->get();
        $configProviders = collect(config('ai.providers', []));

        $providerModels = $dbProviders->mapWithKeys(function ($row) use ($configProviders) {
            $dbModels = collect($row->models ?? [])->filter()->values()->all();
            $fallbackModels = $configProviders->get($row->provider)['models'] ?? [];

            return [$row->provider => ! empty($dbModels) ? $dbModels : $fallbackModels];
        });

        foreach ($configProviders as $provider => $config) {
            if (! $providerModels->has($provider)) {
                $providerModels->put($provider, $config['models'] ?? []);
            }
        }

        return Inertia::render('admin/study-notes/Generate', [
            'courses' => Course::orderBy('name')->get(['id', 'name']),
            'course' => $course,
            'selectedTopic' => $selectedTopic,
            'productSlug' => $productSlug,
            'providers' => $providerModels->keys()->values(),
            'defaultProvider' => $defaultProvider,
            'defaultGenerateModel' => $this->aiSettings->getTaskModel('generate', $defaultProvider),
            'providerModels' => $providerModels->toArray(),
        ]);
    }

    public function generateTree(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
        ]);

        $domains = Domain::query()
            ->where('course_id', $validated['course_id'])
            ->where('is_active', true)
            ->orderBy('number')
            ->orderBy('name')
            ->get(['id', 'name', 'number']);

        $lessons = Lesson::query()
            ->whereIn('domain_id', $domains->pluck('id'))
            ->where('is_active', true)
            ->orderBy('number')
            ->orderBy('name')
            ->get(['id', 'domain_id', 'name', 'code', 'number']);

        $topics = Topic::query()
            ->whereIn('domain_id', $domains->pluck('id'))
            ->where('is_active', true)
            ->orderBy('order')
            ->orderBy('name')
            ->get(['id', 'domain_id', 'lesson_id', 'name', 'code', 'slug']);

        $latestNotesByTopic = StudyNote::query()
            ->whereIn('topic_id', $topics->pluck('id'))
            ->orderByDesc('created_at')
            ->get(['study_note_id', 'topic_id', 'title', 'updated_at'])
            ->unique('topic_id')
            ->keyBy('topic_id');

        $topicsByLesson = $topics->groupBy('lesson_id');
        $lessonsByDomain = $lessons->groupBy('domain_id');

        $tree = $domains->map(function ($domain) use ($lessonsByDomain, $topicsByLesson, $latestNotesByTopic) {
            return [
                'id' => $domain->id,
                'name' => $domain->name,
                'number' => $domain->number,
                'lessons' => collect($lessonsByDomain->get($domain->id, []))->map(function ($lesson) use ($topicsByLesson, $latestNotesByTopic) {
                    return [
                        'id' => $lesson->id,
                        'name' => $lesson->name,
                        'code' => $lesson->code,
                        'number' => $lesson->number,
                        'topics' => collect($topicsByLesson->get($lesson->id, []))->map(function ($topic) use ($latestNotesByTopic) {
                            $latest = $latestNotesByTopic->get($topic->id);

                            return [
                                'id' => $topic->id,
                                'name' => $topic->name,
                                'code' => $topic->code,
                                'slug' => $topic->slug,
                                'has_study_note' => (bool) $latest,
                                'latest_study_note_id' => $latest?->study_note_id,
                                'latest_study_note_title' => $latest?->title,
                                'latest_study_note_updated_at' => $latest?->updated_at,
                            ];
                        })->values(),
                    ];
                })->values(),
            ];
        })->values();

        return response()->json([
            'domains' => $tree,
        ]);
    }

    public function generate(GenerateStudyNoteRequest $request): JsonResponse
    {
        // Local models (e.g., Ollama) can exceed default PHP execution limits.
        if (function_exists('set_time_limit')) {
            @set_time_limit(240);
        }
        @ini_set('max_execution_time', '240');

        try {
            $result = $this->generationService->generatePreview($request->validated(), true);

            return response()->json($result);
        } catch (AIGenerationException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'detail' => $exception->detail,
                'prompt' => $exception->prompt,
                'raw_output' => $exception->rawOutput,
                'attempts' => config('ai.generation.max_retries', 3),
            ], 422);
        } catch (RuntimeException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'attempts' => config('ai.generation.max_retries', 3),
            ], 422);
        }
    }

    public function generateStream(Request $request): \Illuminate\Http\StreamedResponse
    {
        // Reuse the same validation as GenerateStudyNoteRequest
        $validated = (new GenerateStudyNoteRequest())->validate($request);

        // Set SSE headers
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');
        header('X-Accel-Buffering: disabled');

        // Flush PHP output buffer after every write (essential for SSE)
        while (ob_get_level() !== false) { ob_end_flush(); }
        ob_implicit_flush(true);

        $completed = false;

        try {
            // Emit events directly to the output buffer during streaming
            $this->generationService->streamForGeneration($validated, function ($event, $data) use (&$completed) {
                echo "event: {$event}\ndata: " . json_encode($data) . "\n\n";
                flush();
                $completed = true;
            });
        } catch (Throwable $e) {
            // Should be rare since streamForGeneration catches provider exceptions internally and emits 'failed'
        } finally {
            if (!$completed) {
                echo "event: failed\ndata: " . json_encode([
                    'message' => 'Generation was interrupted.',
                    'provider' => $validated['provider'] ?? null,
                ]) . "\n\n";
                flush();
            }
        }

        return new \Illuminate\Http\StreamedResponse(function () {
            // Keep PHP process alive until client disconnects
            while (!connection_aborted()) {
                usleep(500000);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'disabled',
        ]);
    }


    public function generatePrompt(GenerateStudyNoteRequest $request): JsonResponse
    {
        $validated = $request->validated();

        return response()->json([
            'prompt' => $this->generationService->buildPrompt($validated),
            'provider' => $validated['provider'] ?? $this->aiSettings->getTaskProvider('generate'),
            'model' => $validated['model'] ?? $this->aiSettings->getTaskModel('generate', $validated['provider'] ?? $this->aiSettings->getTaskProvider('generate')),
        ]);
    }

    public function saveGenerated(StoreGeneratedStudyNoteRequest $request): RedirectResponse
    {
        $studyNote = $this->generationService->persist($request->validated(), (int) $request->user()->id);

        $studyNote->load('topic.domain.course');
        if ($request->input('_source') === 'workspace') {
            $course = $studyNote->topic->domain->course;
            $product = Product::query()
                ->where('course_id', $course->id)
                ->where('is_active', true)
                ->orderBy('name')
                ->first()
                ?? Product::query()->where('course_id', $course->id)->orderBy('name')->first();
            abort_unless($product, 404);

            return redirect()->route('admin.learn.study-notes.workspace.topic', [
                'product' => $product->slug,
                'topicSlug' => $studyNote->topic->slug,
            ])->with('success', 'Study note generated.');
        }

        return redirect()->route('admin.content.study-notes.edit', $studyNote)
            ->with('success', 'AI-generated study note saved successfully.');
    }

    private function courseOutline(Course $course): array
    {
        $domains = Domain::query()
            ->where('course_id', $course->id)
            ->where('is_active', true)
            ->orderBy('number')
            ->orderBy('name')
            ->get(['id', 'name', 'number', 'slug']);

        $lessons = Lesson::query()
            ->whereIn('domain_id', $domains->pluck('id'))
            ->where('is_active', true)
            ->orderBy('number')
            ->orderBy('name')
            ->get(['id', 'domain_id', 'name', 'code', 'number', 'slug'])
            ->groupBy('domain_id');

        $topics = Topic::query()
            ->whereIn('domain_id', $domains->pluck('id'))
            ->where('is_active', true)
            ->orderBy('order')
            ->orderBy('name')
            ->get(['id', 'domain_id', 'lesson_id', 'name', 'code', 'slug'])
            ->groupBy('lesson_id');

        $topicIds = $topics->flatten()->pluck('id');
        $latestNotesByTopic = StudyNote::query()
            ->whereIn('topic_id', $topicIds)
            ->orderByDesc('updated_at')
            ->get(['study_note_id', 'topic_id', 'title', 'updated_at', 'is_active'])
            ->unique('topic_id')
            ->keyBy('topic_id');

        return [
            'id' => $course->id,
            'name' => $course->name,
            'code' => $course->code,
            'slug' => $course->slug,
            'domains' => $domains->map(function ($domain) use ($lessons, $topics, $latestNotesByTopic) {
                return [
                    'id' => $domain->id,
                    'name' => $domain->name,
                    'number' => $domain->number,
                    'slug' => $domain->slug,
                    'lessons' => collect($lessons->get($domain->id, []))->map(function ($lesson) use ($topics, $latestNotesByTopic) {
                        return [
                            'id' => $lesson->id,
                            'name' => $lesson->name,
                            'code' => $lesson->code,
                            'number' => $lesson->number,
                            'slug' => $lesson->slug,
                            'topics' => collect($topics->get($lesson->id, []))->map(function ($topic) use ($latestNotesByTopic) {
                                $latest = $latestNotesByTopic->get($topic->id);

                                return [
                                    'id' => $topic->id,
                                    'name' => $topic->name,
                                    'code' => $topic->code,
                                    'slug' => $topic->slug,
                                    'study_notes' => $latest ? [[
                                        'study_note_id' => $latest->study_note_id,
                                        'title' => $latest->title,
                                    ]] : [],
                                ];
                            })->values()->all(),
                        ];
                    })->values()->all(),
                ];
            })->values()->all(),
        ];
    }
}
