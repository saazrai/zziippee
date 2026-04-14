<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\StudyNote;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

/**
 * StudyNoteController
 *
 * Manages study notes in the admin panel.
 * Study notes are learning materials linked to topics with optional
 * AI-generated content, difficulty levels, and estimated read times.
 */
class StudyNoteController extends Controller
{
    /**
     * Display a listing of study notes.
     *
     * Retrieves paginated study notes with filtering by search term
     * and course.
     */
    public function index(Request $request): Response
    {
        $query = StudyNote::with(['topic.domain.course'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhereHas('topic', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('course_id'), function ($q) use ($request) {
                $q->whereHas('topic.domain', function ($q) use ($request) {
                    $q->where('course_id', $request->course_id);
                });
            })
            ->when($request->filled('is_active'), function ($q) use ($request) {
                $q->where('is_active', $request->boolean('is_active'));
            })
            ->latest();

        $studyNotes = $query->paginate(20)->withQueryString();
        $courses = Course::orderBy('name')->get(['id', 'name']);

        return Inertia::render('admin/study-notes/Index', [
            'studyNotes' => $studyNotes,
            'courses' => $courses,
            'filters' => $request->only(['search', 'course_id', 'is_active']),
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
            'topic_id' => $topic->id,
            'level' => $validated['level'],
            'title' => $topic->name.' - Study Note',
            'content' => "# {$topic->name}\n\nContent to be added...",
            'learn_objectives' => [],
            'version' => 1,
            'is_active' => true,
            'ai_prompt' => $validated['ai_prompt'] ?? null,
            'created_by' => 'Manual',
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
        $studyNote->load(['topic.domain.course']);

        return Inertia::render('admin/study-notes/Show', [
            'studyNote' => $studyNote,
        ]);
    }

    /**
     * Show the form for editing a study note.
     */
    public function edit(StudyNote $studyNote): Response
    {
        $studyNote->load('topic.domain.course');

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
            'content' => 'required|string',
            'level' => 'required|in:beginner,intermediate,advanced',
            'is_active' => 'boolean',
            'ai_prompt' => 'nullable|string',
            'learn_objectives' => 'nullable|array',
            'learn_objectives.*' => 'string',
            'estimated_read_time' => 'nullable|integer|min:60',
        ]);

        $studyNote->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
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
}
