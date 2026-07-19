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

        // Silently skip orphaned blocks or blocks not belonging to this product's course
        $courseId = $block->studyNote?->topic?->domain?->course_id;
        if (! $block->studyNote || (int) $courseId !== (int) $product->course_id) {
            return response()->json(['status' => 'ok']);
        }

        $user = request()->user();
        $data = request()->validate([
            'action' => ['required', 'in:view,answer'],
            'completion_time' => ['nullable', 'numeric'],
            'selected_options' => ['nullable', 'array'],
            'selected_options.*' => ['string'],
            'question_type' => ['nullable', 'integer'],
        ]);

        if ($data['action'] === 'answer') {
            $completion = StudyNoteBlockCompletion::getOrCreateForUser($user->id, $block->id);

            // Correctness must never be taken from the client — only server-side validation.
            $isCorrect = $this->validateQuizAnswer($block, $data['selected_options'] ?? []);

            // Do not use array_filter without callback — it would drop is_correct=false.
            $completion->markCompleted([
                'is_completed' => true,
                'is_correct' => $isCorrect,
                'selected_answer' => $data['selected_options'] ?? null,
                'completion_time' => $data['completion_time'] ?? null,
            ]);

            return response()->json([
                'status' => 'ok',
                'is_correct' => $isCorrect,
            ]);
        }

        $completion = StudyNoteBlockCompletion::getOrCreateForUser($user->id, $block->id);
        $completion->update([
            'is_completed' => true,
            'completed_at' => now(),
            'completion_time' => $data['completion_time'] ?? $completion->completion_time,
        ]);

        return response()->json(['status' => 'ok']);
    }

    /**
     * Validate quiz answer against the block's content.
     *
     * @param  array<int|string, mixed>  $selected
     */
    protected function validateQuizAnswer(StudyNoteBlock $block, array $selected): bool
    {
        if ($block->type !== 'quiz' || ! is_array($block->content ?? null)) {
            return false;
        }

        $questions = $block->content['questions'] ?? [];
        if (empty($questions)) {
            return false;
        }

        // Check against the first question's correct_options
        $firstQuestion = $questions[0];
        $correct = $firstQuestion['correct_options'] ?? [];
        if (empty($correct)) {
            return false;
        }

        return collect($selected)->every(fn ($s) => in_array($s, $correct))
            && count($selected) === count($correct);
    }
}
