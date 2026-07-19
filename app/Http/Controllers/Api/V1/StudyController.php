<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Product;
use App\Models\StudyNote;
use App\Models\StudyNoteBlock;
use App\Models\StudyNoteBlockCompletion;
use App\Services\HtmlSanitizationService;
use App\Services\StudyNoteInteractionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StudyController extends Controller
{
    public function __construct(
        protected HtmlSanitizationService $sanitizationService,
        protected StudyNoteInteractionService $interactions,
    ) {}

    /**
     * List study notes index for a product.
     */
    public function index(Request $request): JsonResponse
    {
        $productSlug = $request->route('product');
        $product = is_string($productSlug) ? Product::where('slug', $productSlug)->firstOrFail() : $productSlug;

        $course = $product->course()->firstOrFail();
        $domainIds = $course->domains->pluck('id');

        // Get all topics with active study notes
        $topics = DB::table('topics')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('objectives.domain_id', $domainIds)
            ->where('topics.is_active', true)
            ->select('topics.*', 'objectives.name as objective_name', 'objectives.slug as objective_slug',
                'domains.name as domain_name', 'domains.slug as domain_slug')
            ->join('domains', 'domains.id', '=', 'objectives.domain_id')
            ->orderBy('domains.number')
            ->orderBy('objectives.order')
            ->orderBy('topics.order')
            ->get();

        $notesByTopic = [];
        foreach ($topics as $topic) {
            $studyNote = StudyNote::query()
                ->where('topic_id', $topic->id)
                ->where('is_active', true)
                ->orderByDesc('updated_at')
                ->first();

            if ($studyNote) {
                $notesByTopic[$topic->slug] = [
                    'topic' => [
                        'id' => $topic->id,
                        'name' => $topic->name,
                        'slug' => $topic->slug,
                    ],
                    'objective' => [
                        'name' => $topic->objective_name,
                        'slug' => $topic->objective_slug,
                    ],
                    'domain' => [
                        'name' => $topic->domain_name,
                        'slug' => $topic->domain_slug,
                    ],
                    'studyNote' => [
                        'id' => $studyNote->id,
                        'title' => $studyNote->title,
                        'updated_at' => $studyNote->updated_at?->toIso8601String(),
                    ],
                ];
            }
        }

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
                'notes' => array_values($notesByTopic),
            ],
        ]);
    }

    /**
     * Display a specific study note by topic slug.
     */
    public function show(Request $request): JsonResponse
    {
        $productSlug = $request->route('product');
        $product = is_string($productSlug) ? Product::where('slug', $productSlug)->firstOrFail() : $productSlug;

        $topicSlug = $request->route('topicSlug');

        $course = $product->course()->firstOrFail();
        $domainIds = $course->domains->pluck('id');
        $objectiveIds = DB::table('objectives')->whereIn('domain_id', $domainIds)->pluck('id');

        // Find topic by slug
        $topic = DB::table('topics')
            ->whereIn('objective_id', $objectiveIds)
            ->where('slug', $topicSlug)
            ->first();

        if (! $topic) {
            return response()->json([
                'error' => 'Study note not found.',
            ], 404);
        }

        // Get latest active study note for this topic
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

        // Get next/previous topics for navigation
        $allTopics = DB::table('topics')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('objectives.domain_id', $domainIds)
            ->select('topics.id', 'topics.slug', 'topics.name', 'objectives.name as objective_name')
            ->orderBy('objectives.domain_id')
            ->orderBy('objectives.order')
            ->orderBy('topics.order')
            ->get();

        $currentTopicIndex = $allTopics->search(function ($t) use ($topic) {
            return $t->id === $topic->id;
        });

        $previousNote = $currentTopicIndex > 0 ? (array) $allTopics[$currentTopicIndex - 1] : null;
        $nextNote = $currentTopicIndex < $allTopics->count() - 1 ? (array) $allTopics[$currentTopicIndex + 1] : null;

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
                'topic' => [
                    'id' => $topic->id,
                    'name' => $topic->name,
                    'slug' => $topic->slug,
                ],
                'studyNote' => $studyNote ? [
                    'id' => $studyNote->id,
                    'title' => $studyNote->title,
                    'updated_at' => $studyNote->updated_at?->toIso8601String(),
                    'blocks' => $blocks->values()->all(),
                ] : null,
                'previousNote' => $previousNote,
                'nextNote' => $nextNote,
            ],
        ]);
    }

    /**
     * Track a block interaction (view, quiz answer) for progress tracking.
     */
    public function trackInteraction(Request $request): JsonResponse
    {
        $productSlug = $request->route('product');
        $product = is_string($productSlug) ? Product::where('slug', $productSlug)->firstOrFail() : $productSlug;
        $block = StudyNoteBlock::find($request->route('block'));
        if (! $block) {
            return response()->json(['status' => 'ok']);
        }

        $data = $request->validate([
            'action' => ['required', 'in:view,answer'],
            'completion_time' => ['nullable', 'numeric'],
            'selected_options' => ['nullable', 'array'],
            'selected_options.*' => ['string'],
        ]);

        return response()->json($this->interactions->track($request->user(), $product, $block, $data));

        $blockId = $request->route('block');
        $block = StudyNoteBlock::find($blockId);

        // Silently skip orphaned blocks or blocks not belonging to this product's course
        if (! $block || ! $block->studyNote) {
            return response()->json(['status' => 'ok']);
        }

        $productSlug = $request->route('product');
        $product = is_string($productSlug) ? Product::where('slug', $productSlug)->firstOrFail() : $productSlug;

        $courseId = $block->studyNote->topic?->domain?->course_id;
        if ((int) $courseId !== (int) $product->course_id) {
            return response()->json(['status' => 'ok']);
        }

        $user = $request->user();
        $data = $request->validate([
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
     * List flashcards for a product organized by domain/lesson.
     */
    public function flashcards(Request $request): JsonResponse
    {
        $productSlug = $request->route('product');
        $product = is_string($productSlug) ? Product::where('slug', $productSlug)->firstOrFail() : $productSlug;

        $course = $product->course()->firstOrFail();
        $domainIds = $course->domains->pluck('id');

        // Get flashcards grouped by domain/lesson/topic
        $flashcardsByTopic = collect();
        if (Schema::hasTable('flashcards')) {
            $flashcardsByTopic = DB::table('flashcards')
                ->join('topics', 'topics.id', '=', 'flashcards.topic_id')
                ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
                ->whereIn('objectives.domain_id', $domainIds)
                ->where('flashcards.is_active', true)
                ->select('flashcards.*', 'topics.slug as topic_slug', 'objectives.name as objective_name')
                ->orderBy('topics.order')
                ->get()
                ->groupBy('topic_id');
        }

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
                'flashcards_by_topic' => $flashcardsByTopic->map(function ($cards) {
                    return [
                        'topic_id' => $cards->first()->topic_id,
                        'cards' => $cards->map(fn ($card) => [
                            'id' => $card->id,
                            'front' => $card->front,
                            'back' => $card->back,
                            'order' => $card->sort_order,
                        ])->values(),
                    ];
                })->values()->all(),
            ],
        ]);
    }

    /**
     * List videos for a product organized by domain/lesson.
     */
    public function videos(Request $request): JsonResponse
    {
        $productSlug = $request->route('product');
        $product = is_string($productSlug) ? Product::where('slug', $productSlug)->firstOrFail() : $productSlug;

        $course = $product->course()->firstOrFail();
        $domainIds = $course->domains->pluck('id');

        // Get videos grouped by domain/lesson/topic
        $videosByTopic = collect();
        if (Schema::hasTable('videos')) {
            $videosByTopic = DB::table('videos')
                ->join('topics', 'topics.id', '=', 'videos.topic_id')
                ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
                ->whereIn('objectives.domain_id', $domainIds)
                ->where('videos.is_active', true)
                ->select('videos.*', 'topics.slug as topic_slug', 'objectives.name as objective_name')
                ->orderBy('topics.order')
                ->get()
                ->groupBy('topic_id');
        }

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
                'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
                'videos_by_topic' => $videosByTopic->map(function ($vids) {
                    return [
                        'topic_id' => $vids->first()->topic_id,
                        'videos' => $vids->map(fn ($v) => [
                            'id' => $v->id,
                            'title' => $v->title,
                            'url' => $v->url,
                            'duration_seconds' => $v->duration_seconds,
                            'order' => $v->sort_order,
                        ])->values(),
                    ];
                })->values()->all(),
            ],
        ]);
    }

    /**
     * Generate a basic study plan based on enrollments and progress.
     */
    public function studyPlan(Request $request): JsonResponse
    {
        $productSlug = $request->route('product');
        $product = is_string($productSlug) ? Product::where('slug', $productSlug)->firstOrFail() : $productSlug;

        // Verify enrollment
        if (! $request->user()->hasAccessToProduct($product)) {
            return response()->json([
                'error' => 'You must be enrolled in this course to view the study plan.',
            ], 403);
        }

        $course = $product->course()->firstOrFail();

        // Get enrollment info
        $enrollment = $request->user()->enrollments()
            ->where('product_id', $product->id)
            ->where('status', 'active')
            ->first();

        if (! $enrollment) {
            return response()->json([
                'error' => 'Active enrollment not found.',
            ], 404);
        }

        // Get completed assessments for progress tracking
        $completedAssessments = Assessment::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->where('status', 'completed')
            ->get();

        // Build study plan with recommendations
        $plan = [
            'enrolled_at' => optional($enrollment->purchased_at ?? $enrollment->created_at)->toIso8601String(),
            'total_domains' => $course->domains->count(),
            'total_objectives' => $course->objectives()->where('is_active', true)->count(),
            'completed_exams' => $completedAssessments->where('type', 'exam')->count(),
            'completed_objectives' => $completedAssessments->where('type', 'objective')->count(),
            'recommendations' => [],
        ];

        // Add recommendations based on progress
        foreach ($course->domains as $domain) {
            $domainCompleted = $completedAssessments
                ->filter(fn ($a) => ($a->metadata['domain_id'] ?? null) == $domain->id && $a->status === 'completed')
                ->count();

            if ($domainCompleted === 0) {
                $plan['recommendations'][] = [
                    'type' => 'start_domain',
                    'domain_id' => $domain->id,
                    'name' => $domain->name,
                    'message' => "Start the {$domain->name} domain to begin your study journey.",
                ];
            } elseif ($domainCompleted === 1) {
                $plan['recommendations'][] = [
                    'type' => 'review_domain',
                    'domain_id' => $domain->id,
                    'name' => $domain->name,
                    'message' => "Review your performance in the {$domain->name} domain.",
                ];
            }
        }

        // Add exam recommendation if not completed any exams yet
        if ($plan['completed_exams'] === 0) {
            $plan['recommendations'][] = [
                'type' => 'take_exam',
                'message' => 'Take a practice exam to assess your readiness.',
            ];
        }

        return response()->json([
            'data' => $plan,
        ]);
    }

    /**
     * Validate quiz answer against the block's content.
     *
     * @param  array<int|string, mixed>  $selected
     */
    private function validateQuizAnswer(StudyNoteBlock $block, array $selected): bool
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
