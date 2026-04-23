<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\AIGenerationException;
use App\Http\Requests\Admin\GenerateStudyNoteRequest;
use App\Http\Requests\Admin\StoreGeneratedStudyNoteRequest;
use App\Http\Responses\StudyNoteStreamResponse;
use App\Models\AIProviderSetting;
use App\Models\Course;
use App\Models\Product;
use App\Models\Topic;
use App\Services\AISettingsService;
use App\Services\CourseOutlineService;
use App\Services\StudyNoteGenerationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class StudyNoteGenerationController
{
    public function __construct(
        protected readonly StudyNoteGenerationService $generationService,
        protected readonly AISettingsService $aiSettings,
        protected readonly CourseOutlineService $outline,
     ) {}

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
                 $course = $this->outline->forCourse($courseModel);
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
          $course = $this->outline->forCourse($courseModel);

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

    public function generateTree(Request $request): JsonResponse
      {
          $validated = $request->validate([
              'course_id' => ['required', 'exists:courses,id'],
          ]);

          $domains = \App\Models\Domain::query()
              ->where('course_id', $validated['course_id'])
              ->where('is_active', true)
              ->orderBy('number')
              ->orderBy('name')
              ->get(['id', 'name', 'number']);

          $lessons = \App\Models\Lesson::query()
              ->whereIn('domain_id', $domains->pluck('id'))
              ->where('is_active', true)
              ->orderBy('number')
              ->orderBy('name')
              ->get(['id', 'domain_id', 'name', 'code', 'number']);

          $topics = \App\Models\Topic::query()
              ->whereIn('domain_id', $domains->pluck('id'))
              ->where('is_active', true)
              ->orderBy('order')
              ->orderBy('name')
              ->get(['id', 'domain_id', 'lesson_id', 'name', 'code', 'slug']);

          $latestNotesByTopic = \App\Models\StudyNote::query()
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

    public function generateStream(GenerateStudyNoteRequest $request): StreamedResponse
        {
           return (new StudyNoteStreamResponse())($this->generationService, $request->validated());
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

    protected function renderGeneratePage(?array $course, ?array $selectedTopic, ?string $productSlug): Response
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
}
