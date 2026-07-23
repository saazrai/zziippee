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
     *
     * @return Collection<int, Question>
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
     *
     * @return Collection<int, Question>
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
    public function randomIdForDomain(int $domainId, array $excludeIds = [], bool $examOnly = false): ?int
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

        if (! $examOnly) {
            $query->where('is_exam', false);
        }

        if (! empty($excludeIds)) {
            $query->whereNotIn('id', $excludeIds);
        }

        $ids = $query->distinct()->pluck('id');
        $id = $ids->isNotEmpty() ? $ids->shuffle()->first() : null;

        return $id !== null ? (int) $id : null;
    }

    /**
     * Weighted-random question ID for an objective at a specific difficulty level,
     * biased toward concepts the learner is weaker at. See
     * docs/plans/2026-07-24-concept-weakness-adaptive-selection-design.md.
     *
     * Treats null difficulty_id as medium (3) when difficultyId = 3, and excludes
     * is_exam = true questions — mirrors randomIdForObjectiveAtDifficulty's candidate
     * selection, but ranks candidates by weakness instead of picking uniformly.
     *
     * @param  int[]  $excludeIds
     * @param  array<int, float>  $weaknessByConceptId  concept_id => weakness (0..1), from ConceptMasteryService
     * @param  float  $defaultWeight  weight for a question with no concept mapping (the cold-start neutral value)
     * @param  (callable(int): int)|null  $needlePicker  test seam only — supplies an explicit needle instead of random_int()
     */
    public function weightedIdForObjectiveAtDifficulty(
        int $objectiveId,
        int $difficultyId,
        array $excludeIds,
        array $weaknessByConceptId,
        float $defaultWeight,
        ?callable $needlePicker = null,
    ): ?int {
        $topicIds = Topic::query()->where('objective_id', $objectiveId)->pluck('id');
        $conceptIds = Concept::query()
            ->whereHas('topics', fn ($q) => $q->where('objective_id', $objectiveId))
            ->pluck('id');

        $query = Question::query()
            ->where('status', 'published')
            ->where('is_exam', false)
            ->where(function ($q) use ($objectiveId, $topicIds, $conceptIds) {
                $q->whereHas('objectives', fn ($q) => $q->where('objectives.id', $objectiveId))
                    ->orWhereHas('topics', fn ($q) => $q->whereIn('topics.id', $topicIds))
                    ->orWhereHas('concepts', fn ($q) => $q->whereIn('concepts.id', $conceptIds));
            })
            ->where(function ($q) use ($difficultyId) {
                if ($difficultyId === 3) {
                    $q->where('difficulty_id', 3)->orWhereNull('difficulty_id');
                } else {
                    $q->where('difficulty_id', $difficultyId);
                }
            });

        if (! empty($excludeIds)) {
            $query->whereNotIn('id', $excludeIds);
        }

        $candidateIds = $query->distinct()->orderBy('id')->pluck('id');
        if ($candidateIds->isEmpty()) {
            return null;
        }

        $weighted = Question::query()
            ->whereIn('id', $candidateIds)
            ->orderBy('id')
            ->with('concepts:concepts.id')
            ->get(['id'])
            ->map(function (Question $question) use ($weaknessByConceptId, $defaultWeight) {
                $conceptWeaknesses = $question->concepts->pluck('id')
                    ->map(fn ($conceptId) => $weaknessByConceptId[(int) $conceptId] ?? $defaultWeight);
                $weight = $conceptWeaknesses->isEmpty() ? $defaultWeight : $conceptWeaknesses->max();

                return ['id' => (int) $question->id, 'weight' => max(1, (int) round($weight * 1000))];
            })
            ->values()
            ->all();

        $totalWeight = array_sum(array_column($weighted, 'weight'));
        if ($totalWeight <= 0) {
            return null;
        }

        $needle = $needlePicker ? $needlePicker($totalWeight) : random_int(1, $totalWeight);

        return $this->pickByCumulativeWeight($weighted, $needle);
    }

    /**
     * Deterministic cumulative-weight selection given an explicit needle — no
     * randomness here, which is what makes this piece unit-testable with fixed
     * inputs/outputs independent of weightedIdForObjectiveAtDifficulty's random draw.
     *
     * @param  array<int, array{id:int, weight:int}>  $weightedIds  positive integer weights
     */
    private function pickByCumulativeWeight(array $weightedIds, int $needle): ?int
    {
        $cumulative = 0;
        foreach ($weightedIds as $item) {
            $cumulative += $item['weight'];
            if ($needle <= $cumulative) {
                return $item['id'];
            }
        }

        return $weightedIds === [] ? null : $weightedIds[array_key_last($weightedIds)]['id'];
    }

    /**
     * Random question ID for any domain in a course, excluding already-selected IDs.
     *
     * @param  int[]  $excludeIds
     */
    public function randomIdForCourse(int $courseId, array $excludeIds = [], bool $examOnly = false): ?int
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

        if (! $examOnly) {
            $query->where('is_exam', false);
        }

        if (! empty($excludeIds)) {
            $query->whereNotIn('id', $excludeIds);
        }

        $ids = $query->distinct()->pluck('id');
        $id = $ids->isNotEmpty() ? $ids->shuffle()->first() : null;

        return $id !== null ? (int) $id : null;
    }
}
