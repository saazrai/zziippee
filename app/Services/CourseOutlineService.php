<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Domain;
use App\Models\Lesson;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Build a hierarchical course outline (domains > lessons > topics > notes).
 *
 * Queries the database directly (bypassing Eloquent) for performance.
 * Returns a nested array structure suitable for JSON API responses
 * and Inertia page props.
 */
class CourseOutlineService
{
    /**
     * Load a complete course outline with domain/lesson/topic hierarchy for a Product.
     * Includes all active study notes grouped by topic.
     *
     * @param  Product  $product  The product to outline
     * @return array<string, mixed> Course outline with id, name, code, domains
     */
    public function forProduct(Product $product): array
    {
        $course = $product->course()->firstOrFail();
        $domains = Domain::where('course_id', $course->id)
            ->orderBy('number')
            ->orderBy('name')
            ->get();

        $lessons = Lesson::where('course_id', $course->id)
            ->orderBy('number')
            ->orderBy('code')
            ->get();

        $lessonIdsByDomain = DB::table('lesson_topic')
            ->join('topics', 'topics.id', '=', 'lesson_topic.topic_id')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('objectives.domain_id', $domains->pluck('id'))
            ->select('objectives.domain_id', 'lesson_topic.lesson_id')
            ->distinct()
            ->get()
            ->groupBy('domain_id')
            ->map(fn ($rows) => $rows->pluck('lesson_id')->values()->all());

        $lessonsById = $lessons->keyBy('id');

        $topics = DB::table('lesson_topic')
            ->join('topics', 'topics.id', '=', 'lesson_topic.topic_id')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('objectives.domain_id', $domains->pluck('id'))
            ->orderBy('lesson_topic.order')
            ->select(
                'lesson_topic.lesson_id',
                'topics.id',
                'topics.name',
                'topics.slug'
            )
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
            'domains' => $domains->map(function ($domain) use ($lessonIdsByDomain, $lessonsById, $topics, $studyNotesByTopic) {
                $domainLessonIds = $lessonIdsByDomain->get($domain->id, []);
                $domainLessons = collect($domainLessonIds)
                    ->map(fn ($lessonId) => $lessonsById->get($lessonId))
                    ->filter()
                    ->values()
                    ->map(function ($lesson) use ($topics, $studyNotesByTopic) {
                        $lessonTopics = ($topics[$lesson->id] ?? collect())->map(function ($topic) use ($studyNotesByTopic) {
                            $notes = $studyNotesByTopic->get($topic->id, collect());

                            return [
                                'id' => $topic->id,
                                'name' => $topic->name,
                                'code' => null,
                                'slug' => $topic->slug,
                                'study_notes' => $notes->map(fn ($n) => [
                                    'id' => $n->id,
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

    /**
     * Load a complete course outline with domain/lesson/topic hierarchy.
     *
     * @param  Course  $course  The course to outline
     * @param  bool  $activeOnly  When true, only include active study notes
     * @return array<string, mixed> Course outline with id, name, code, slug, domains
     */
    public function forCourse(Course $course, bool $activeOnly = false): array
    {
        return Cache::remember("course_outline:{$course->id}", 300, function () use ($course, $activeOnly) {
            $domains = $this->loadDomains($course);
            $lessonsByDomain = $this->loadLessons($course, $domains);
            $topicsByLesson = $this->loadTopics($domains, $lessonsByDomain);
            $notesByTopic = $this->loadStudyNotes($topicsByLesson, $activeOnly);

            return [
                'id' => $course->id,
                'name' => $course->name,
                'code' => $course->code,
                'slug' => $course->slug,
                'domains' => $this->buildDomains($domains, $lessonsByDomain, $topicsByLesson, $notesByTopic),
            ];
        });
    }

    /**
     * Load active domains for the course, ordered by number then name.
     *
     * @return Collection<int, \stdClass>
     */
    private function loadDomains(Course $course): Collection
    {
        return DB::table('domains')
            ->where('course_id', $course->id)
            ->where('is_active', true)
            ->orderBy('number')
            ->orderBy('name')
            ->get(['id', 'name', 'number', 'slug']);
    }

    /**
     * Load active lessons for the course, grouped by domain number.
     *
     * @param  Collection<int, \stdClass>  $domains
     * @return Collection<int|string, Collection<int, \stdClass>>
     */
    private function loadLessons(Course $course, Collection $domains): Collection
    {
        $lessons = DB::table('lessons')
            ->where('course_id', $course->id)
            ->where('is_active', true)
            ->orderBy('number')
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'number', 'slug', 'description']);

        return $lessons->groupBy(function (\stdClass $lesson) use ($domains) {
            foreach ($domains as $domain) {
                if ((int) $lesson->number <= (int) $domain->number) {
                    return (int) $domain->id;
                }
            }

            return (int) $domains->last()?->id;
        });
    }

    /**
     * Load active topics for the lessons, keyed by lesson_id.
     *
     * @param  Collection<int, \stdClass>  $domains
     * @param  Collection<int|string, Collection<int, \stdClass>>  $lessonsByDomain
     * @return Collection<int|string, Collection<int, \stdClass>>
     */
    private function loadTopics(Collection $domains, Collection $lessonsByDomain): Collection
    {
        $lessonIds = $lessonsByDomain->flatten()->pluck('id')->unique()->values()->all();
        if (empty($lessonIds)) {
            return collect();
        }

        return DB::table('lesson_topic')
            ->join('topics', 'topics.id', '=', 'lesson_topic.topic_id')
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->whereIn('lesson_topic.lesson_id', $lessonIds)
            ->whereIn('objectives.domain_id', $domains->pluck('id'))
            ->where('is_active', true)
            ->orderBy('lesson_topic.order')
            ->orderBy('topics.name')
            ->get([
                'topics.id',
                'objectives.domain_id as domain_id',
                'lesson_topic.lesson_id',
                'topics.name',
                'topics.slug',
            ])
            ->groupBy('lesson_id');
    }

    /**
     * Load the latest study note per topic.
     *
     * @param  Collection<int|string, Collection<int, \stdClass>>  $topicsByLesson  Topic collection keyed by lesson_id
     * @param  bool  $activeOnly  Only include active study notes
     * @return Collection<int|string, \stdClass> Latest note per topic, keyed by topic_id
     */
    private function loadStudyNotes(Collection $topicsByLesson, bool $activeOnly): Collection
    {
        $topicIds = $topicsByLesson->flatten()->pluck('id')->unique()->values()->all();

        if (empty($topicIds)) {
            return collect();
        }

        $query = DB::table('study_notes')
            ->whereIn('topic_id', $topicIds)
            ->orderByDesc('updated_at');

        if ($activeOnly) {
            $query->where('is_active', true);
        }

        return $query
            ->get(['id', 'topic_id', 'title', 'updated_at'])
            ->unique('topic_id')
            ->keyBy('topic_id');
    }

    /**
     * Assemble the final nested array: domains > lessons > topics > study_notes.
     *
     * @param  Collection<int, \stdClass>  $domains
     * @param  Collection<int|string, Collection<int, \stdClass>>  $lessonsByDomain
     * @param  Collection<int|string, Collection<int, \stdClass>>  $topicsByLesson
     * @param  Collection<int|string, \stdClass>  $notesByTopic
     * @return array<int, array<string, mixed>>
     */
    private function buildDomains(Collection $domains, Collection $lessonsByDomain, Collection $topicsByLesson, Collection $notesByTopic): array
    {
        return $domains->map(function ($domain) use ($lessonsByDomain, $topicsByLesson, $notesByTopic) {
            return [
                'id' => $domain->id,
                'name' => $domain->name,
                'number' => $domain->number,
                'slug' => $domain->slug,
                'lessons' => collect($lessonsByDomain->get($domain->id, []))->map(function ($lesson) use ($topicsByLesson, $notesByTopic) {
                    return [
                        'id' => $lesson->id,
                        'name' => $lesson->name,
                        'code' => $lesson->code,
                        'number' => $lesson->number ?? 0,
                        'slug' => $lesson->slug,
                        'topics' => collect($topicsByLesson->get($lesson->id, []))->map(function ($topic) use ($notesByTopic) {
                            $latest = $notesByTopic->get($topic->id);

                            return [
                                'id' => $topic->id,
                                'name' => $topic->name,
                                'code' => $topic->slug,
                                'slug' => $topic->slug,
                                'study_notes' => $latest ? [[
                                    'id' => $latest->id,
                                    'title' => $latest->title,
                                ]] : [],
                            ];
                        })->values()->all(),
                    ];
                })->values()->all(),
            ];
        })->values()->all();
    }

    /**
     * Build a navigation tree with existing study note status.
     *
     * Used by the generate form to show which topics already have study notes.
     * Returns a nested structure with has_study_note and latest_* fields.
     *
     * @return array<string, mixed> Tree keyed by domains
     */
    public function buildNavTree(int $courseId): array
    {
        $domains = DB::table('domains')
            ->where('course_id', $courseId)
            ->where('is_active', true)
            ->orderBy('number')
            ->orderBy('name')
            ->get(['id', 'name', 'number']);

        $domainIds = $domains->pluck('id')->all();
        if (! empty($domainIds)) {
            $lessons = DB::table('lessons')
                ->where('course_id', $courseId)
                ->where('is_active', true)
                ->orderBy('number')
                ->orderBy('name')
                ->get(['id', 'name', 'code', 'number']);
            $lessonIds = $lessons->pluck('id')->all();

            $topics = DB::table('lesson_topic')
                ->join('topics', 'topics.id', '=', 'lesson_topic.topic_id')
                ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
                ->whereIn('lesson_topic.lesson_id', $lessonIds)
                ->whereIn('objectives.domain_id', $domainIds)
                ->where('is_active', true)
                ->orderBy('lesson_topic.order')
                ->orderBy('topics.name')
                ->get(['topics.id', 'objectives.domain_id as domain_id', 'lesson_topic.lesson_id', 'topics.name', 'topics.slug']);

            $latestNotesByTopic = DB::table('study_notes')
                ->whereIn('topic_id', $topics->pluck('id')->all())
                ->orderByDesc('updated_at')
                ->get(['id', 'topic_id', 'title', 'updated_at'])
                ->unique('topic_id')
                ->keyBy('topic_id');

            $topicsByLesson = $topics->groupBy('lesson_id');
            $lessonsByDomain = $lessons->groupBy(function (\stdClass $lesson) use ($domains) {
                foreach ($domains as $domain) {
                    if ((int) $lesson->number <= (int) $domain->number) {
                        return (int) $domain->id;
                    }
                }

                return (int) $domains->last()?->id;
            });

            return $domains->map(function ($domain) use ($lessonsByDomain, $topicsByLesson, $latestNotesByTopic) {
                return [
                    'id' => $domain->id,
                    'name' => $domain->name,
                    'number' => $domain->number,
                    'lessons' => collect($lessonsByDomain->get($domain->id, []))->map(function ($lesson) use ($topicsByLesson, $latestNotesByTopic) {
                        return [
                            'id' => $lesson->id,
                            'name' => $lesson->name,
                            'code' => $lesson->code,
                            'number' => $lesson->number,
                            'topics' => collect($topicsByLesson->get($lesson->id, []))->map(function ($topic) use ($latestNotesByTopic) {
                                $latest = $latestNotesByTopic->get($topic->id);

                                return [
                                    'id' => $topic->id,
                                    'name' => $topic->name,
                                    'code' => $topic->slug,
                                    'slug' => $topic->slug,
                                    'has_study_note' => (bool) $latest,
                                    'latest_study_note_id' => $latest?->id,
                                    'latest_study_note_title' => $latest?->title,
                                    'latest_study_note_updated_at' => $latest?->updated_at,
                                ];
                            })->values(),
                        ];
                    })->values(),
                ];
            })->values()->toArray();
        }

        return ['domains' => []];
    }
}
