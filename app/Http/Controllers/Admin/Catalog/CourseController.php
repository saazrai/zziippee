<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseLevel;
use App\Models\Vendor;
use App\Services\FilterBuilderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CourseController extends Controller
{
    /**
     * Inject dependencies.
     */
    public function __construct(
        private FilterBuilderService $filterBuilder
    ) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Course::class);

        $query = Course::query()
            ->with(['vendor:id,name,code', 'courseLevel:id,name,code'])
            ->orderBy('sort_order')
            ->orderBy('name');

        // Apply filters using FilterBuilderService
        $query = $this->filterBuilder->applySearch($query, $request->string('search')->trim()->toString(), ['name', 'code'], ['enrollments.user' => ['name']]);
        $query = $this->filterBuilder->applyFilter($query, $request->input('vendor_id') ?: null, 'vendor_id');
        $query = $this->filterBuilder->applyStatusFilter($query, $request->string('status'), 'is_active');

        $courses = $query->paginate(15)->through(fn (Course $course) => $this->transformCourseRow($course));

        $vendors = Vendor::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return Inertia::render('admin/catalog/courses/Index', [
            'courses' => $courses,
            'vendors' => $vendors,
            'filters' => [
                'search' => $request->string('search')->toString(),
                'vendor_id' => $request->input('vendor_id'),
                'status' => $request->string('status')->toString(),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/catalog/courses/Create', [
            'vendors' => Vendor::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
            'course_levels' => CourseLevel::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
            'course' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:courses,code',
            'slug' => 'nullable|string|max:255|unique:courses,slug',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url|max:2048',
            'course_level_id' => 'required|exists:course_levels,id',
            'exam_duration_minutes' => 'nullable|integer|min:1',
            'passing_score' => 'nullable|integer|min:0|max:100',
            'total_questions' => 'nullable|integer|min:1',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $validated['slug'] = $validated['slug'] ?? \Str::slug($validated['name']);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active', true);

        Course::create($validated);

        return redirect()->route('admin.catalog.courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course): Response
    {
        $course->load([
            'vendor:id,name,code',
            'courseLevel:id,name,code',
            'domains' => fn ($q) => $q->orderBy('number')->with(['topics' => fn ($t) => $t->orderBy('order')]),
        ]);

        return Inertia::render('admin/catalog/courses/Show', [
            'course' => $this->transformCourseDetail($course),
        ]);
    }

    public function edit(Course $course): Response
    {
        $course->load(['vendor:id,name,code', 'courseLevel:id,name,code']);

        return Inertia::render('admin/catalog/courses/Edit', [
            'course' => $this->transformCourseRow($course),
            'vendors' => Vendor::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
            'course_levels' => CourseLevel::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:courses,code,'.$course->id,
            'slug' => 'nullable|string|max:255|unique:courses,slug,'.$course->id,
            'description' => 'nullable|string',
            'image_url' => 'nullable|url|max:2048',
            'course_level_id' => 'required|exists:course_levels,id',
            'exam_duration_minutes' => 'nullable|integer|min:1',
            'passing_score' => 'nullable|integer|min:0|max:100',
            'total_questions' => 'nullable|integer|min:1',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['code'] = strtoupper($validated['code']);
        if ($request->filled('slug')) {
            $validated['slug'] = $validated['slug'];
        } else {
            unset($validated['slug']);
        }
        $validated['is_active'] = $request->boolean('is_active', $course->is_active);

        $course->update($validated);

        return redirect()->route('admin.catalog.courses.show', $course)
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $this->authorize('delete', $course);

        if ($course->enrollments()->exists()) {
            return redirect()->route('admin.catalog.courses.index')
                ->with('error', 'Cannot delete a course that has enrollments.');
        }

        $course->delete();

        return redirect()->route('admin.catalog.courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    public function toggleStatus(Course $course): RedirectResponse
    {
        $this->authorize('toggleStatus', $course);

        $course->update(['is_active' => ! $course->is_active]);

        return redirect()->back()
            ->with('success', 'Course status updated.');
    }

    /**
     * @return array<string, mixed>
     */
    private function transformCourseRow(Course $course): array
    {
        $course->loadMissing(['vendor:id,name,code', 'courseLevel:id,name,code']);
        $data = $course->only([
            'id', 'name', 'slug', 'code', 'description', 'image_url',
            'exam_duration_minutes', 'passing_score', 'total_questions',
            'is_active', 'sort_order', 'vendor_id', 'course_level_id',
        ]);
        $data['vendor'] = $course->vendor;
        $data['level'] = $course->courseLevel?->code
            ?? $course->courseLevel?->name
            ?? '—';

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function transformCourseDetail(Course $course): array
    {
        $base = $this->transformCourseRow($course);
        $base['domains'] = $course->domains->map(function ($domain) {
            return [
                'id' => $domain->id,
                'name' => $domain->name,
                'number' => $domain->number,
                'sort_order' => $domain->number,
                'weight_percentage' => $domain->weight_percentage,
                'is_active' => $domain->is_active,
                'topics' => $domain->topics->map(fn ($topic) => [
                    'id' => $topic->id,
                    'name' => $topic->name,
                    'sort_order' => $topic->sort_order,
                    'is_active' => $topic->is_active,
                ])->values()->all(),
            ];
        })->values()->all();

        return $base;
    }
}
