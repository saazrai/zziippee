<?php

namespace App\Http\Controllers\Learn;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StudyNote;
use App\Models\StudyNoteBlock;
use App\Models\StudyNoteBlockCompletion;
use App\Services\CourseOutlineService;
use App\Services\HtmlSanitizationService;
use App\Services\StudyNoteInteractionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class StudyNotesController extends Controller
{
    public function __construct(
        private readonly CourseOutlineService $outline,
        private readonly HtmlSanitizationService $sanitizationService,
        private readonly StudyNoteInteractionService $interactions,
    ) {}

    /**
     * Display study notes index for a product
     */
    public function index(Product $product): Response
    {
        return Inertia::render('learn/study-notes/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->outline->forCourse($product->course()->firstOrFail(), activeOnly: true),
        ]);
    }

    /**
     * Display a specific study note by topic slug
     */
    public function show(Product $product, string $topicSlug): RedirectResponse|Response
    {
        $course = $product->course()->firstOrFail();
        $domainIds = $course->domains->pluck('id');
        $objectiveIds = DB::table('objectives')->whereIn('domain_id', $domainIds)->pluck('id');

        // Find topic by slug
        $topic = DB::table('topics')
            ->whereIn('objective_id', $objectiveIds)
            ->where('slug', $topicSlug)
            ->first();

        if (! $topic) {
            return redirect()->route('learn.study-notes.index', ['product' => $product->slug])
                ->with('error', 'Study note not found.');
        }

        // Same study note resolution as admin workspace: latest row for the topic.
        // Among learner-visible notes, only active notes; order so we never pick an arbitrary row when several exist.
        $studyNote = StudyNote::query()
            ->where('topic_id', $topic->id)
            ->where('is_active', true)
            ->orderByDesc('updated_at')
            ->first();

        $blocks = collect();
        if ($studyNote) {
            $blocks = $studyNote->blocks()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(function ($block) {
                    $content = $block->content;
                    if (is_array($content)) {
                        $block->content = $this->sanitizationService->sanitizeBlockContent($content);
                    }

                    return $block;
                });
        }

        // Get next/previous topics
        $allTopics = DB::table('topics')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('objectives.domain_id', $domainIds)
            ->select('topics.id', 'topics.slug', 'topics.name')
            ->orderBy('objectives.domain_id')
            ->orderBy('objectives.order')
            ->orderBy('topics.order')
            ->get();

        $currentTopicIndex = $allTopics->search(function ($t) use ($topic) {
            return $t->id === $topic->id;
        });

        $previousNote = $currentTopicIndex > 0 ? $allTopics[$currentTopicIndex - 1] : null;
        $nextNote = $currentTopicIndex < $allTopics->count() - 1 ? $allTopics[$currentTopicIndex + 1] : null;

        return Inertia::render('learn/study-notes/Show', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->outline->forCourse($product->course()->firstOrFail(), activeOnly: true),
            'topic' => (array) $topic,
            'studyNote' => $studyNote,
            'blocks' => $blocks->values()->all(),
            'previousNote' => $previousNote ? (array) $previousNote : null,
            'nextNote' => $nextNote ? (array) $nextNote : null,
            'needsGeneration' => ! $studyNote,
        ]);
    }

    /**
     * Track a block interaction (view, quiz answer, etc.) for progress tracking.
     */
    public function trackInteraction(Product $product, StudyNoteBlock $block): JsonResponse
    {
        $data = request()->validate([
            'action' => ['required', 'in:view,answer'],
            'completion_time' => ['nullable', 'numeric'],
            'selected_options' => ['nullable', 'array'],
            'selected_options.*' => ['string'],
        ]);

        return response()->json($this->interactions->track(request()->user(), $product, $block, $data));


    }


}
