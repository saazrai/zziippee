<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Product;
use App\Models\StudyNote;
use App\Models\Topic;
use App\Services\CourseOutlineService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

/**
   * StudyNoteController
   *
   * Manages study notes CRUD and workspace navigation in the admin panel.
   * AI generation methods have been extracted to StudyNoteGenerationController.
   */
class StudyNoteController extends Controller
{
    public function __construct(
        private readonly CourseOutlineService $outline,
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
              'course' => $this->outline->forCourse($course),
              'selectedTopic' => null,
              'studyNote' => null,
              'blocks' => [],
          ]);
       }

    public function workspaceTopic(Product $product, string $topicSlug): Response
       {
          $course = $product->course()->firstOrFail();
          $courseOutline = $this->outline->forCourse($course);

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
}
