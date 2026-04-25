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
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Generate AI-powered study notes for e-learning topics.
 *
 * Provides form displays, tree navigation, preview/stream generation,
 * and persistence endpoints for AI-generated study notes.
 */
class StudyNoteGenerationController
{
     /**
      * Inject study note generation, AI settings, and course outline services.
      */
    public function __construct(
        protected readonly StudyNoteGenerationService $generationService,
        protected readonly AISettingsService $aiSettings,
        protected readonly CourseOutlineService $outline,
       ) {}

     /**
      * Display the study note generation form.
      *
      * Supports an optional '_source=workspace' query parameter to
      * redirect directly to the workspace generate page when course_id
      * and topic_id are provided together with matching slugs.
      *
      * @param  \Illuminate\Http\Request  $request
      * @return \Inertia\Response|\Illuminate\Http\RedirectResponse
      */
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
               // Look up topic from the already-loaded course outline data
              $selectedTopic = null;
           foreach ($course['domains'] ?? [] as $domain) {
               foreach ($domain['lessons'] ?? [] as $lesson) {
                   foreach ($lesson['topics'] ?? [] as $t) {
                          if (($t['id'] ?? 0) === $topicId) {
                                 $selectedTopic = [
                                      'id' => $t['id'],
                                      'name' => $t['name'],
                                      'slug' => $t['slug'],
                                      'code' => $t['code'] ?? '',
                                  ];
                               break 3;
                              }
                          }
                      }
                  }
              }

        return $this->renderGeneratePage($course, $selectedTopic, null);
        }

     /**
      * Display the workspace-specific study note generation form.
      *
      * Resolves the product and topic by slug, loads the full course
      * outline, and renders the generate page preselected for that topic.
      *
      * @param  \App\Models\Product  $product
      * @param  string   $topicSlug  URL-friendly topic identifier
      * @return \Inertia\Response
      */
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

     /**
      * Return the domain/lesson/topic tree with existing study note status.
      *
      * Used by the form to render an expandable navigation tree showing
      * which topics already have a study note and the latest revision for each.
      *
      * @param    \Illuminate\Http\Request   $request  Must contain valid course_id
      * @return \Illuminate\Http\JsonResponse Tree keyed by domains
      */
    public function generateTree(Request $request): JsonResponse
        {
            $validated = $request->validate([
                'course_id' => ['required', 'exists:courses,id'],
            ]);

            $tree = $this->outline->buildNavTree($validated['course_id']);

          return response()->json($tree);
        }

     /**
      * Generate a study note via AI (blocking preview).
      *
      * Calls StudyNoteGenerationService::generatePreview(), which internally
      * retries on validation failures. Raises 422 with error details on failure.
      *
      * @param  GenerateStudyNoteRequest   $request  Validated generation input
      * @return \Illuminate\Http\JsonResponse Parsed study note payload
      * @throws \App\Exceptions\AIGenerationException  When all retries fail
      */
    public function generate(GenerateStudyNoteRequest $request): JsonResponse
        {
            $this->extendExecutionLimit($request->input('provider'));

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

    protected function extendExecutionLimit(?string $provider = null): void
    {
        $resolvedProvider = $provider ?: $this->aiSettings->getTaskProvider('generate');
        $timeout = (int) config("ai.providers.{$resolvedProvider}.timeout", 90);
        $maxAttempts = $resolvedProvider === 'ollama'
            ? max(1, (int) config('ai.generation.ollama_max_retries', 1))
            : max(1, (int) config('ai.generation.max_retries', 3));

        // Add a small cushion for prompt build + validation overhead.
        $maxExecutionSeconds = max(240, ($timeout * $maxAttempts) + 30);

        if (function_exists('set_time_limit')) {
            @set_time_limit($maxExecutionSeconds);
        }

        @ini_set('max_execution_time', (string) $maxExecutionSeconds);
    }

     /**
      * Stream a generated study note via Server-Sent Events (POST JSON body).
      *
      * Returns a SSE response that emits 'attempt', 'streaming', 'validating',
      * 'result', 'retry', and 'failed' events to the frontend.
      *
      * @param  GenerateStudyNoteRequest   $request  Validated generation input
      * @return \Illuminate\Http\StreamedResponse SSE stream
      */
    public function generateStream(GenerateStudyNoteRequest $request): StreamedResponse
          {
           return (new StudyNoteStreamResponse())($this->generationService, $request->validated());
          }

     /**
      * Return the raw prompt that would be sent to the AI provider.
      *
      * Useful for debugging or for a "copy-prompt" button on the frontend.
      *
      * @param  GenerateStudyNoteRequest   $request  Validated generation input
      * @return \Illuminate\Http\JsonResponse Prompt text, provider, and model
      */
    public function generatePrompt(GenerateStudyNoteRequest $request): JsonResponse
        {
            $validated = $request->validated();

        return response()->json([
                'prompt' => $this->generationService->buildPrompt($validated),
                'provider' => $validated['provider'] ?? $this->aiSettings->getTaskProvider('generate'),
                'model' => $validated['model'] ?? $this->aiSettings->getTaskModel('generate', $validated['provider'] ?? $this->aiSettings->getTaskProvider('generate')),
            ]);
        }

     /**
      * Persist an AI-generated study note and its blocks to the database.
      *
      * Creates a StudyNote record and associated StudyNoteBlock records
      * inside a database transaction. Redirects based on _source parameter.
      *
      * @param  StoreGeneratedStudyNoteRequest   $request  Validated stored payload
      * @return \Illuminate\Http\RedirectResponse With success flash message
      */
    public function saveGenerated(StoreGeneratedStudyNoteRequest $request): RedirectResponse
        {
            $studyNote = $this->generationService->persist($request->validated(), (int) $request->user()->id);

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

     /**
      * Build and return the Inertia response for the generate page.
      *
      * Resolves available AI providers (database + config), merges provider
      * model lists, and passes course/topic state to the frontend.
      *
      * @param  array<string, mixed>|null   $course  Pre-built course outline
      * @param  array<string, mixed>|null   $selectedTopic  Topic pre-selected in the UI
      * @param  string|null   $productSlug  Product slug for workspace flows
      * @return \Inertia\Response
      */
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
