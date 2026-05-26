<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\PBQ;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PBQController extends Controller
{
    private const PBQ_TYPES = [
        'diagram_control_mapping',
        'network_configuration',
        'architecture_fill_blank',
        'security_setup',
        'dragndrop',
        'hotspot',
        'matching',
        'ordering',
    ];

    public function index(Request $request): Response
    {
        $query = PBQ::query()->withCount('attempts')->orderByDesc('updated_at');

        if ($request->filled('search')) {
            $s = $request->string('search')->toString();
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', '%'.$s.'%');
            });
        }

        if ($request->filled('status')) {
            match ($request->string('status')->toString()) {
                'published' => $query->where('is_published', true),
                'draft' => $query->where('status', 'draft'),
                'archived' => $query->where('status', 'archived'),
                default => null,
            };
        }

        $pbqs = $query->paginate(15)->withQueryString();

        return Inertia::render('admin/pbq/Index', [
            'pbqs' => $pbqs,
            'filters' => [
                'search' => $request->string('search')->toString(),
                'status' => $request->string('status')->toString(),
                'type' => $request->string('type')->toString(),
            ],
            'pbqTypes' => self::PBQ_TYPES,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/pbq/Create');
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $this->validatePbqPayload($request, false);

        $metadata = $validated['metadata'] ?? [];

        $pbq = PBQ::create([
            'title' => $validated['title'],
            'instructions' => $validated['instructions'],
            'background_image' => $validated['background_image'],
            'scenario' => $validated['scenario'] ?? null,
            'options' => $validated['options'] ?? [],
            'constraints' => $validated['constraints'],
            'components' => $request->input('components') ?? $validated['components'] ?? [],
            'scoring' => $validated['scoring'] ?? [],
            'metadata' => $metadata,
            'status' => $validated['status'] ?? 'draft',
            'is_published' => $request->boolean('is_published', false),
        ]);

        if ($request->expectsJson()) {
            return response()->json($pbq->fresh(), 201);
        }

        return redirect()->route('admin.catalog.pbqs.show', $pbq)
            ->with('success', 'PBQ created successfully.');
    }

    public function show(PBQ $pbq): Response
    {
        $pbq->load(['courses:id,name,code']);

        return Inertia::render('admin/pbq/Show', [
            'pbq' => $pbq,
        ]);
    }

    public function edit(PBQ $pbq): Response
    {
        $pbq->load(['courses:id,name,code']);

        return Inertia::render('admin/pbq/Edit', [
            'pbq' => $pbq,
            'pbqTypes' => self::PBQ_TYPES,
            'courses' => Course::query()->orderBy('name')->get(['id', 'name', 'code']),
        ]);
    }

    public function previewWindow(): Response
    {
        return Inertia::render('admin/pbq/PreviewWindow');
    }

    public function update(Request $request, PBQ $pbq): JsonResponse|RedirectResponse
    {
        $validated = $this->validatePbqPayload($request, true, $pbq);

        $metadata = $pbq->metadata ?? [];
        if (isset($validated['metadata'])) {
            $metadata = array_merge($metadata, $validated['metadata']);
        }
        // type field always wins over metadata.type
        if ($request->exists('type')) {
            $metadata['type'] = $request->string('type')->toString();
        }

        // Use raw request input so validation rules don't strip unlisted component fields (size, options, etc.)
        $components = $request->input('components') ?? $pbq->components;
        if (is_string($components)) {
            $decoded = json_decode($components, true);
            $components = is_array($decoded) ? $decoded : $pbq->components;
        }

        $scoring = $validated['scoring'] ?? $pbq->scoring;
        if (is_string($scoring)) {
            $decoded = json_decode($scoring, true);
            $scoring = is_array($decoded) ? $decoded : $pbq->scoring;
        }

        $zoomableImages = $validated['zoomable_images'] ?? $pbq->zoomable_images;
        if (is_string($zoomableImages)) {
            $decoded = json_decode($zoomableImages, true);
            $zoomableImages = is_array($decoded) ? $decoded : $pbq->zoomable_images;
        }

        $pbq->update([
            'title' => $validated['title'] ?? $pbq->title,
            'instructions' => $validated['instructions'] ?? $pbq->instructions,
            'background_image' => $validated['background_image'] ?? $pbq->background_image,
            'scenario' => $validated['scenario'] ?? $pbq->scenario,
            'options' => $validated['options'] ?? $pbq->options,
            'constraints' => $validated['constraints'] ?? $pbq->constraints,
            'components' => $components,
            'zoomable_images' => $zoomableImages,
            'scoring' => $scoring,
            'metadata' => $metadata,
            'status' => $validated['status'] ?? $pbq->status,
            'is_published' => $request->exists('is_published') ? $request->boolean('is_published') : $pbq->is_published,
        ]);

        if ($request->filled('course_ids')) {
            $this->syncCourseIds($pbq, $request->input('course_ids', []));
        }

        if ($request->expectsJson()) {
            return response()->json($pbq->fresh());
        }

        return redirect()->route('admin.catalog.pbqs.show', $pbq)
            ->with('success', 'PBQ updated successfully.');
    }

    public function destroy(PBQ $pbq): RedirectResponse
    {
        $pbq->delete();

        return redirect()->route('admin.catalog.pbqs.index')
            ->with('success', 'PBQ deleted successfully.');
    }

    public function toggleStatus(PBQ $pbq): RedirectResponse
    {
        $pbq->update([
            'status' => $pbq->status === 'archived' ? 'draft' : 'archived',
        ]);

        return redirect()->back()->with('success', 'PBQ status updated.');
    }

    public function togglePublished(PBQ $pbq): RedirectResponse
    {
        $published = ! $pbq->is_published;

        $pbq->update([
            'is_published' => $published,
            'status' => $published ? 'active' : 'draft',
            'published_at' => $published ? now() : null,
        ]);

        return redirect()->back()->with('success', 'Publication updated.');
    }

    public function preview(PBQ $pbq): Response
    {
        return Inertia::render('admin/pbq/PreviewWindow', [
            'initialPbq' => $pbq,
        ]);
    }

    public function getJson(PBQ $pbq): JsonResponse
    {
        return response()->json($pbq);
    }

    public function duplicate(PBQ $pbq): RedirectResponse
    {
        $copy = $pbq->replicate();
        $copy->id = (string) Str::uuid();
        $copy->title = $pbq->title.' (Copy)';
        $copy->is_published = false;
        $copy->status = 'draft';
        $copy->save();

        return redirect()->route('admin.catalog.pbqs.edit', $copy)
            ->with('success', 'PBQ duplicated.');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:json,txt|max:10240',
        ]);

        return redirect()->back()->with('success', 'Import queued (not implemented).');
    }

    public function syncCourses(Request $request, PBQ $pbq): RedirectResponse
    {
        $validated = $request->validate([
            'course_ids' => 'array',
            'course_ids.*' => 'integer|exists:courses,id',
        ]);

        $this->syncCourseIds($pbq, $validated['course_ids'] ?? []);

        return redirect()->back()->with('success', 'Courses synced.');
    }

    public function uploadBackground(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:png,jpg,jpeg|max:5120',
        ]);

        $path = $request->file('image')->store('pbq/backgrounds', 'public');

        return response()->json([
            'url' => Storage::url($path),
            'path' => $path,
        ]);
    }

    public function uploadModalImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:png,jpg,jpeg,gif,webp|max:5120',
        ]);

        $path = $request->file('image')->store('pbq/images', 'public');

        return response()->json([
            'url' => Storage::url($path),
            'path' => $path,
        ]);
    }

    /**
     * @param  array<int, mixed>  $courseIds
     */
    private function syncCourseIds(PBQ $pbq, array $courseIds): void
    {
        $sync = [];
        foreach (array_values($courseIds) as $index => $id) {
            $sync[(int) $id] = [
                'sort_order' => $index,
                'is_required' => true,
                'assigned_at' => now(),
            ];
        }
        $pbq->courses()->sync($sync);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePbqPayload(Request $request, bool $isUpdate, ?PBQ $existing = null): array
    {
        $rules = [
            'title' => ($isUpdate ? 'sometimes|' : '').'required|string|max:255',
            'instructions' => ($isUpdate ? 'sometimes|' : '').'required|string',
            'background_image' => ($isUpdate ? 'sometimes|' : '').'required|string',
            'options' => 'nullable|array',
            'constraints' => 'nullable|array',
            'components' => 'nullable|array',
            'zoomable_images' => 'nullable|array',
            'scenario' => 'nullable|string',
            'scoring' => 'nullable|array',
            'metadata' => 'nullable|array',
            'status' => 'nullable|in:draft,active,archived',
            'components.*.id' => 'required_with:components|string',
            'components.*.type' => 'required_with:components|string',
            'components.*.label' => 'nullable|string',
            'components.*.position' => 'required_with:components|array',
            'components.*.position.x' => 'required_with:components|numeric',
            'components.*.position.y' => 'required_with:components|numeric',
        ];

        $validated = $request->validate($rules);

        $validated['constraints'] = $validated['constraints'] ?? [];
        $validated['options'] = $validated['options'] ?? [];

        return $validated;
    }
}
