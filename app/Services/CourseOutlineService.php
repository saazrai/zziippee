<?php

namespace App\Services;

use App\Models\Course;
use App\Models\StudyNote;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CourseOutlineService
{
    public function forCourse(Course $course, bool $activeOnly = false): array
    {
        $domains = $this->loadDomains($course);
        $lessonsByDomain = $this->loadLessons($domains);
        $topicsByLesson = $this->loadTopics($domains);
        $notesByTopic = $this->loadStudyNotes($topicsByLesson, $activeOnly);

        return [
            'id' => $course->id,
            'name' => $course->name,
            'code' => $course->code,
            'slug' => $course->slug,
            'domains' => $this->buildDomains($domains, $lessonsByDomain, $topicsByLesson, $notesByTopic),
        ];
    }

    private function loadDomains(Course $course): Collection
    {
        return DB::table('domains')
            ->where('course_id', $course->id)
            ->where('is_active', true)
            ->orderBy('number')
            ->orderBy('name')
            ->get(['id', 'name', 'number', 'slug']);
    }

    private function loadLessons(Collection $domains): Collection
    {
        return DB::table('lessons')
            ->whereIn('domain_id', $domains->pluck('id'))
            ->where('is_active', true)
            ->orderBy('number')
            ->orderBy('name')
            ->get(['id', 'domain_id', 'name', 'code', 'number', 'slug'])
            ->groupBy('domain_id');
    }

    private function loadTopics(Collection $domains): Collection
    {
        return DB::table('topics')
            ->whereIn('domain_id', $domains->pluck('id'))
            ->where('is_active', true)
            ->orderBy('order')
            ->orderBy('name')
            ->get(['id', 'domain_id', 'lesson_id', 'name', 'code', 'slug'])
            ->groupBy('lesson_id');
    }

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
                                'code' => $topic->code,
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
}
