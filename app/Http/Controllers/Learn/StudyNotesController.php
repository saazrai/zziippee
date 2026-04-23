<?php

namespace App\Http\Controllers\Learn;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use App\Models\Product;
use App\Models\StudyNote;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class StudyNotesController extends Controller
{
    /**
     * Display study notes index for a product
     */
    public function index(Product $product): Response
    {
        return Inertia::render('learn/study-notes/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->courseOutlineForProduct($product),
        ]);
    }

    /**
     * Display a specific study note by topic slug
     */
    public function show(Product $product, $topicSlug)
    {
        $course = $product->course()->firstOrFail();
        $domainIds = $course->domains->pluck('id');

        // Find topic by slug
        $topic = DB::table('topics')
            ->whereIn('domain_id', $domainIds)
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
                ->get();
        }

        // Get next/previous topics
        $allTopics = DB::table('topics')
            ->whereIn('domain_id', $domainIds)
            ->select('id', 'slug', 'name')
            ->orderBy('domain_id')
            ->orderBy('lesson_id')
            ->orderBy('order')
            ->get();

        $currentTopicIndex = $allTopics->search(function ($t) use ($topic) {
            return $t->id === $topic->id;
        });

        $previousNote = $currentTopicIndex > 0 ? $allTopics[$currentTopicIndex - 1] : null;
        $nextNote = $currentTopicIndex < $allTopics->count() - 1 ? $allTopics[$currentTopicIndex + 1] : null;

        return Inertia::render('learn/study-notes/Show', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => $this->courseOutlineForProduct($product),
            'topic' => (array) $topic,
            'studyNote' => $studyNote,
            'blocks' => $blocks->values()->all(),
            'previousNote' => $previousNote ? (array) $previousNote : null,
            'nextNote' => $nextNote ? (array) $nextNote : null,
            'needsGeneration' => ! $studyNote,
        ]);
    }

    /**
     * Domains → lessons → topics → study notes (metadata) for learner navigation.
     *
     * Matches the catalog model: {@see Lesson::topics()}, {@see Topic}'s topic_id on study_notes.
     */
    protected function courseOutlineForProduct(Product $product): array
    {
        $course = $product->course()->firstOrFail();
        $domains = Domain::where('course_id', $course->id)
            ->orderBy('number')
            ->orderBy('name')
            ->get();

        $lessons = \App\Models\Lesson::whereIn('domain_id', $domains->pluck('id'))
            ->orderBy('number')
            ->orderBy('code')
            ->get()
            ->groupBy('domain_id');

        $topics = \App\Models\Topic::whereIn('domain_id', $domains->pluck('id'))
            ->orderBy('order')
            ->get()
            ->groupBy('lesson_id');

        $topicIds = $topics->flatten()->pluck('id')->unique()->values()->all();
        $studyNotesByTopic = collect();

        if (Schema::hasTable('study_notes') && count($topicIds) > 0) {
            $studyNotesByTopic = DB::table('study_notes')
                ->whereIn('topic_id', $topicIds)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->groupBy('topic_id');
        }

        return [
            'id' => $course->id,
            'name' => $course->name,
            'code' => $course->code,
            'domains' => $domains->map(function ($domain) use ($lessons, $topics, $studyNotesByTopic) {
                $domainLessons = ($lessons[$domain->id] ?? collect())->map(function ($lesson) use ($topics, $studyNotesByTopic) {
                    $lessonTopics = ($topics[$lesson->id] ?? collect())->map(function ($topic) use ($studyNotesByTopic) {
                        $notes = $studyNotesByTopic->get($topic->id, collect());

                        return [
                            'id' => $topic->id,
                            'name' => $topic->name,
                            'code' => $topic->code,
                            'slug' => $topic->slug,
                            'study_notes' => $notes->map(fn ($n) => [
                                'study_note_id' => $n->study_note_id,
                                'title' => $n->title,
                            ])->values()->all(),
                        ];
                    })->values()->all();

                    return [
                        'id' => $lesson->id,
                        'number' => $lesson->number ?? 0,
                        'code' => $lesson->code,
                        'name' => $lesson->name,
                        'slug' => $lesson->slug,
                        'topics' => $lessonTopics,
                    ];
                })->values()->all();

                return [
                    'id' => $domain->id,
                    'number' => $domain->number,
                    'name' => $domain->name,
                    'slug' => $domain->slug,
                    'lessons' => $domainLessons,
                ];
            })->values()->all(),
        ];
    }
}
