<?php

namespace App\Services;

use App\Models\Course;
use App\Models\StudyNote;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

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
      * Load a complete course outline with domain/lesson/topic hierarchy.
      *
      * @param   \App\Models\Course    $course   The course to outline
      * @param  bool    $activeOnly  When true, only include active study notes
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

     /** Load active domains for the course, ordered by number then name. */
    private function loadDomains(Course $course): Collection
     {
        return DB::table('domains')
             ->where('course_id', $course->id)
             ->where('is_active', true)
             ->orderBy('number')
             ->orderBy('name')
             ->get(['id', 'name', 'number', 'slug']);
     }

    /** Load active lessons for the course, grouped by domain number. */
    private function loadLessons(Course $course, Collection $domains): Collection
     {
        $lessons = DB::table('lessons')
             ->where('course_id', $course->id)
             ->where('is_active', true)
             ->orderBy('number')
             ->orderBy('name')
             ->get(['id', 'name', 'code', 'number', 'slug', 'description']);

        return $lessons->groupBy(function ($lesson) use ($domains) {
            foreach ($domains as $domain) {
                if ((int) $lesson->number <= (int) $domain->number) {
                    return $domain->id;
                }
            }

            return $domains->last()?->id;
        });
     }

     /** Load active topics for the lessons, keyed by lesson_id. */
    private function loadTopics(Collection $domains, Collection $lessonsByDomain): Collection
     {
        $lessonIds = $lessonsByDomain->flatten()->pluck('id')->unique()->values()->all();
        if (empty($lessonIds)) {
            return collect();
        }

        return DB::table('lesson_topic')
             ->join('topics', 'topics.id', '=', 'lesson_topic.topic_id')
             ->whereIn('lesson_topic.lesson_id', $lessonIds)
             ->whereIn('topics.domain_id', $domains->pluck('id'))
             ->where('is_active', true)
             ->orderBy('lesson_topic.order')
             ->orderBy('topics.name')
             ->get([
                 'topics.id',
                 'topics.domain_id',
                 'lesson_topic.lesson_id',
                 'topics.name',
                 'topics.slug',
             ])
             ->groupBy('lesson_id');
     }

     /**
      * Load the latest study note per topic.
      *
      * @param   \Illuminate\Support\Collection    $topicsByLesson  Topic collection keyed by lesson_id
      * @param  bool    $activeOnly  Only include active study notes
      * @return \Illuminate\Support\Collection  Latest note per topic, keyed by topic_id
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
             ->get(['study_note_id', 'topic_id', 'title', 'updated_at'])
             ->unique('topic_id')
             ->keyBy('topic_id');
     }

     /** Assemble the final nested array: domains > lessons > topics > study_notes. */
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
                                     'study_note_id' => $latest->study_note_id,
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
       * @param  int     $courseId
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
                  ->whereIn('lesson_topic.lesson_id', $lessonIds)
                  ->whereIn('topics.domain_id', $domainIds)
                  ->where('is_active', true)
                  ->orderBy('lesson_topic.order')
                  ->orderBy('topics.name')
                  ->get(['topics.id', 'topics.domain_id', 'lesson_topic.lesson_id', 'topics.name', 'topics.slug']);

              $latestNotesByTopic = DB::table('study_notes')
                  ->whereIn('topic_id', $topics->pluck('id')->all())
                  ->orderByDesc('updated_at')
                  ->get(['study_note_id', 'topic_id', 'title', 'updated_at'])
                  ->unique('topic_id')
                  ->keyBy('topic_id');

              $topicsByLesson = $topics->groupBy('lesson_id');
              $lessonsByDomain = $lessons->groupBy(function ($lesson) use ($domains) {
                  foreach ($domains as $domain) {
                      if ((int) $lesson->number <= (int) $domain->number) {
                          return $domain->id;
                      }
                  }

                  return $domains->last()?->id;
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
                                       'latest_study_note_id' => $latest?->study_note_id,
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
