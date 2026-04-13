<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TopicController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'domain_id' => 'required|exists:domains,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $domain = Domain::findOrFail($validated['domain_id']);

        Topic::create([
            'domain_id' => $domain->id,
            'name' => $validated['name'],
            'slug' => \Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->back()
            ->with('success', 'Topic created successfully.');
    }

    public function edit(Topic $topic): Response
    {
        $topic->load('domain.course');

        return Inertia::render('Admin/Catalog/Courses/EditTopic', [
            'topic' => $topic,
            'course' => $topic->domain->course,
        ]);
    }

    public function update(Request $request, Topic $topic): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $topic->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'order' => $validated['sort_order'] ?? $topic->sort_order,
            'is_active' => $request->boolean('is_active', $topic->is_active),
        ]);

        return redirect()->back()
            ->with('success', 'Topic updated successfully.');
    }

    public function destroy(Topic $topic): RedirectResponse
    {
        $topic->delete();

        return redirect()->back()
            ->with('success', 'Topic deleted successfully.');
    }
}
