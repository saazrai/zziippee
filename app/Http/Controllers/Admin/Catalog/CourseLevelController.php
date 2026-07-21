<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Http\Controllers\Controller;
use App\Models\CourseLevel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Inertia\Response;

class CourseLevelController extends Controller
{
    public function index(): Response
    {
        $levels = CourseLevel::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20);

        return Inertia::render('admin/catalog/course-levels/Index', [
            'levels' => $levels,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/catalog/course-levels/Create', [
            'level' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:course_levels,name',
            'code' => 'required|string|max:50|unique:course_levels,code',
            'description' => 'required|string',
            'min_experience' => 'nullable|integer|min:0',
            'skill_level' => 'required|string|max:100',
            'job_roles' => 'nullable|array',
            'style' => 'nullable|array',
            'max_bloom_level' => 'nullable|integer|min:1|max:6',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['description'] = $validated['description'] ?? '';
        $validated['job_roles'] = $validated['job_roles'] ?? [];
        $validated['style'] = $validated['style'] ?? [];
        $validated['min_experience'] = $validated['min_experience'] ?? 0;
        $validated['max_bloom_level'] = $validated['max_bloom_level'] ?? 1;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active', true);

        CourseLevel::create($validated);

        return redirect()->route('admin.catalog.course-levels.index')
            ->with('success', 'Course level created successfully.');
    }

    public function show(CourseLevel $courseLevel): Response
    {
        return Inertia::render('admin/catalog/course-levels/Show', [
            'level' => $courseLevel,
        ]);
    }

    public function edit(CourseLevel $courseLevel): Response
    {
        return Inertia::render('admin/catalog/course-levels/Edit', [
            'level' => $courseLevel,
        ]);
    }

    public function update(Request $request, CourseLevel $courseLevel): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:course_levels,name,'.$courseLevel->id,
            'code' => 'required|string|max:50|unique:course_levels,code,'.$courseLevel->id,
            'description' => 'nullable|string',
            'min_experience' => 'nullable|integer|min:0',
            'skill_level' => 'required|string|max:100',
            'job_roles' => 'nullable|array',
            'style' => 'nullable|array',
            'max_bloom_level' => 'nullable|integer|min:1|max:6',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $courseLevel->fill(Arr::only($validated, [
            'name', 'code', 'description', 'min_experience', 'skill_level',
            'max_bloom_level', 'sort_order',
        ]));

        if ($request->exists('job_roles')) {
            $courseLevel->job_roles = $request->input('job_roles', []);
        }

        if ($request->exists('style')) {
            $courseLevel->style = $request->input('style', []);
        }

        if ($request->exists('is_active')) {
            $courseLevel->is_active = $request->boolean('is_active');
        }

        $courseLevel->save();

        return redirect()->route('admin.catalog.course-levels.index')
            ->with('success', 'Course level updated successfully.');
    }

    public function destroy(CourseLevel $courseLevel): RedirectResponse
    {
        if ($courseLevel->courses()->exists()) {
            return redirect()->route('admin.catalog.course-levels.index')
                ->with('error', 'Cannot delete a course level that is assigned to courses.');
        }

        $courseLevel->delete();

        return redirect()->route('admin.catalog.course-levels.index')
            ->with('success', 'Course level deleted successfully.');
    }

    public function toggleStatus(CourseLevel $courseLevel): RedirectResponse
    {
        $courseLevel->update(['is_active' => ! $courseLevel->is_active]);

        return redirect()->back()
            ->with('success', 'Course level status updated.');
    }

    public function updateSortOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'levels' => 'required|array|min:1',
            'levels.*.id' => 'required|exists:course_levels,id',
            'levels.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($validated['levels'] as $row) {
            CourseLevel::whereKey($row['id'])->update(['sort_order' => $row['sort_order']]);
        }

        return redirect()->back()
            ->with('success', 'Sort order updated.');
    }
}
