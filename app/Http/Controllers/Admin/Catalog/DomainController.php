<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Domain;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DomainController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'weight_percentage' => 'nullable|integer|min:0|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $course = Course::findOrFail($validated['course_id']);

        $number = $validated['sort_order'] ?? (int) ($course->domains()->max('number') ?? 0) + 1;

        Domain::create([
            'course_id' => $course->id,
            'name' => $validated['name'],
            'slug' => \Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'weight_percentage' => $validated['weight_percentage'] ?? 0,
            'number' => $number,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.catalog.courses.show', $course)
            ->with('success', 'Domain created successfully.');
    }

    public function edit(Domain $domain): Response
    {
        $domain->load(['topics' => fn ($q) => $q->orderBy('order'), 'course']);

        $courses = Course::query()
            ->orderBy('code')
            ->get(['id', 'name', 'code']);

        return Inertia::render('Admin/Catalog/Domains/Edit', [
            'domain' => $domain,
            'courses' => $courses,
        ]);
    }

    public function update(Request $request, Domain $domain): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'weight_percentage' => 'nullable|integer|min:0|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $course = Course::findOrFail($validated['course_id']);

        $domain->update([
            'course_id' => $course->id,
            'name' => $validated['name'],
            'slug' => \Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'weight_percentage' => $validated['weight_percentage'] ?? 0,
            'number' => $validated['sort_order'] ?? $domain->number,
            'is_active' => $request->boolean('is_active', $domain->is_active),
        ]);

        return redirect()->route('admin.catalog.courses.show', $course)
            ->with('success', 'Domain updated successfully.');
    }

    public function destroy(Domain $domain): RedirectResponse
    {
        $course = $domain->course;
        $domain->topics()->delete();
        $domain->delete();

        return redirect()->route('admin.catalog.courses.show', $course)
            ->with('success', 'Domain deleted successfully.');
    }
}
