<?php

namespace App\Services;

use App\Models\Concept;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Question;
use App\Models\Topic;
use Illuminate\Support\Collection;

class QuestionPoolService
{
    /**
     * All published questions belonging to a domain, via any questionable mapping level.
     * Concept → topic_concept → topic → objective → domain
     * Topic → objective → domain
     * Objective → domain
     * Domain (direct)
     */
    public function forDomain(int $domainId): Collection
    {
        $conceptIds = Concept::query()
            ->whereHas('topics.objective', fn ($q) => $q->where('domain_id', $domainId))
            ->pluck('id');

        $topicIds = Topic::query()
            ->whereHas('objective', fn ($q) => $q->where('domain_id', $domainId))
            ->pluck('id');

        $objectiveIds = Objective::query()
            ->where('domain_id', $domainId)
            ->pluck('id');

        return Question::query()
            ->where('status', 'published')
            ->where(function ($q) use ($conceptIds, $topicIds, $objectiveIds, $domainId) {
                $q->whereHas('concepts', fn ($q) => $q->whereIn('concepts.id', $conceptIds))
                    ->orWhereHas('topics', fn ($q) => $q->whereIn('topics.id', $topicIds))
                    ->orWhereHas('objectives', fn ($q) => $q->whereIn('objectives.id', $objectiveIds))
                    ->orWhereHas('domains', fn ($q) => $q->where('domains.id', $domainId));
            })
            ->distinct()
            ->get();
    }

    /**
     * All published questions belonging to an objective, via any questionable mapping level.
     */
    public function forObjective(int $objectiveId): Collection
    {
        $conceptIds = Concept::query()
            ->whereHas('topics', fn ($q) => $q->where('objective_id', $objectiveId))
            ->pluck('id');

        $topicIds = Topic::query()
            ->where('objective_id', $objectiveId)
            ->pluck('id');

        return Question::query()
            ->where('status', 'published')
            ->where(function ($q) use ($conceptIds, $topicIds, $objectiveId) {
                $q->whereHas('concepts', fn ($q) => $q->whereIn('concepts.id', $conceptIds))
                    ->orWhereHas('topics', fn ($q) => $q->whereIn('topics.id', $topicIds))
                    ->orWhereHas('objectives', fn ($q) => $q->where('objectives.id', $objectiveId));
            })
            ->distinct()
            ->get();
    }

    /**
     * Count of published questions for a domain.
     */
    public function countForDomain(int $domainId): int
    {
        return $this->forDomain($domainId)->count();
    }

    /**
     * Random question ID for a domain, excluding already-selected IDs.
     *
     * @param  int[]  $excludeIds
     */
    public function randomIdForDomain(int $domainId, array $excludeIds = []): ?int
    {
        $conceptIds = Concept::query()
            ->whereHas('topics.objective', fn ($q) => $q->where('domain_id', $domainId))
            ->pluck('id');

        $topicIds = Topic::query()
            ->whereHas('objective', fn ($q) => $q->where('domain_id', $domainId))
            ->pluck('id');

        $objectiveIds = Objective::query()
            ->where('domain_id', $domainId)
            ->pluck('id');

        $query = Question::query()
            ->where('status', 'published')
            ->where(function ($q) use ($conceptIds, $topicIds, $objectiveIds, $domainId) {
                $q->whereHas('concepts', fn ($q) => $q->whereIn('concepts.id', $conceptIds))
                    ->orWhereHas('topics', fn ($q) => $q->whereIn('topics.id', $topicIds))
                    ->orWhereHas('objectives', fn ($q) => $q->whereIn('objectives.id', $objectiveIds))
                    ->orWhereHas('domains', fn ($q) => $q->where('domains.id', $domainId));
            });

        if (! empty($excludeIds)) {
            $query->whereNotIn('id', $excludeIds);
        }

        $ids = $query->distinct()->pluck('id');
        $id = $ids->isNotEmpty() ? $ids->shuffle()->first() : null;

        return $id !== null ? (int) $id : null;
    }

    /**
     * Random question ID for any domain in a course, excluding already-selected IDs.
     *
     * @param  int[]  $excludeIds
     */
    public function randomIdForCourse(int $courseId, array $excludeIds = []): ?int
    {
        $domainIds = Domain::query()
            ->where('course_id', $courseId)
            ->pluck('id');

        $conceptIds = Concept::query()
            ->whereHas('topics.objective.domain', fn ($q) => $q->where('course_id', $courseId))
            ->pluck('id');

        $topicIds = Topic::query()
            ->whereHas('objective.domain', fn ($q) => $q->where('course_id', $courseId))
            ->pluck('id');

        $objectiveIds = Objective::query()
            ->whereHas('domain', fn ($q) => $q->where('course_id', $courseId))
            ->pluck('id');

        $query = Question::query()
            ->where('status', 'published')
            ->where(function ($q) use ($conceptIds, $topicIds, $objectiveIds, $domainIds) {
                $q->whereHas('concepts', fn ($q) => $q->whereIn('concepts.id', $conceptIds))
                    ->orWhereHas('topics', fn ($q) => $q->whereIn('topics.id', $topicIds))
                    ->orWhereHas('objectives', fn ($q) => $q->whereIn('objectives.id', $objectiveIds))
                    ->orWhereHas('domains', fn ($q) => $q->whereIn('domains.id', $domainIds));
            });

        if (! empty($excludeIds)) {
            $query->whereNotIn('id', $excludeIds);
        }

        $ids = $query->distinct()->pluck('id');
        $id = $ids->isNotEmpty() ? $ids->shuffle()->first() : null;

        return $id !== null ? (int) $id : null;
    }
}
