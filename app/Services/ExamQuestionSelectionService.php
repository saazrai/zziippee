<?php

namespace App\Services;

use App\Models\Domain;
use App\Models\Question;

class ExamQuestionSelectionService
{
    /**
     * @return array<int, array{id:int, weight:int}>
     */
    public function weightedDomainsForCourse(int $courseId): array
    {
        return Domain::query()
            ->where('course_id', $courseId)
            ->where('weight_percentage', '>', 0)
            ->get(['id', 'weight_percentage'])
            ->map(fn (Domain $domain) => [
                'id' => (int) $domain->id,
                'weight' => max(1, (int) $domain->weight_percentage),
            ])
            ->values()
            ->all();
    }

    /**
     * Build approximate per-domain allocation by largest remainder and sample randomly.
     *
     * @param  array<int, array{id:int, weight:int}>  $weightedDomains
     * @return array<int>
     */
    public function selectWeightedQuestionIds(int $courseId, array $weightedDomains, int $limit): array
    {
        $quotas = $this->buildDomainQuotas($weightedDomains, $limit);
        $selected = [];

        foreach ($quotas as $quota) {
            $domainId = (int) ($quota['id'] ?? 0);
            $count = max(0, (int) ($quota['count'] ?? 0));
            for ($i = 0; $i < $count; $i++) {
                $questionId = $this->selectRandomQuestionIdForDomain($domainId, $selected);
                if ($questionId === null) {
                    break;
                }
                $selected[] = $questionId;
            }
        }

        while (count($selected) < $limit) {
            $questionId = $this->selectRandomCourseQuestionId($courseId, $selected);
            if ($questionId === null) {
                break;
            }
            $selected[] = $questionId;
        }

        return $selected;
    }

    /**
     * @param  array<int, array{id:int, weight:int}>  $weightedDomains
     * @return array<int, array{id:int, count:int}>
     */
    public function buildDomainQuotas(array $weightedDomains, int $limit): array
    {
        $limit = max(0, $limit);
        $totalWeight = array_reduce($weightedDomains, function (int $carry, array $domain) {
            return $carry + max(1, (int) ($domain['weight'] ?? 0));
        }, 0);

        if ($limit === 0 || $totalWeight <= 0) {
            return [];
        }

        $allocations = [];
        $assigned = 0;
        foreach ($weightedDomains as $domain) {
            $weight = max(1, (int) ($domain['weight'] ?? 0));
            $raw = ($limit * $weight) / $totalWeight;
            $base = (int) floor($raw);
            $assigned += $base;
            $allocations[] = [
                'id' => (int) ($domain['id'] ?? 0),
                'count' => $base,
                'remainder' => $raw - $base,
            ];
        }

        $remaining = $limit - $assigned;
        usort($allocations, function (array $a, array $b) {
            if ($a['remainder'] === $b['remainder']) {
                return $a['id'] <=> $b['id'];
            }

            return $b['remainder'] <=> $a['remainder'];
        });

        for ($i = 0; $i < $remaining; $i++) {
            $index = $i % max(1, count($allocations));
            $allocations[$index]['count']++;
        }

        return collect($allocations)
            ->map(fn (array $allocation) => [
                'id' => (int) $allocation['id'],
                'count' => (int) $allocation['count'],
            ])
            ->values()
            ->all();
    }

    public function selectNextWeightedQuestionId(int $courseId, array $weightedDomains, array $excludedQuestionIds): ?int
    {
        if (empty($weightedDomains)) {
            return $this->selectRandomCourseQuestionId($courseId, $excludedQuestionIds);
        }

        $pickedDomainId = $this->pickDomainByWeight($weightedDomains);
        if ($pickedDomainId !== null) {
            $query = Question::query()
                ->where('status', 'published')
                ->whereHas('topics', fn ($q) => $q->where('domain_id', $pickedDomainId));
            if (! empty($excludedQuestionIds)) {
                $query->whereNotIn('id', $excludedQuestionIds);
            }
            $domainQuestionId = $query->inRandomOrder()->value('id');
            if ($domainQuestionId) {
                return (int) $domainQuestionId;
            }
        }

        return $this->selectRandomCourseQuestionId($courseId, $excludedQuestionIds);
    }

    private function selectRandomQuestionIdForDomain(int $domainId, array $excludedQuestionIds): ?int
    {
        $query = Question::query()
            ->where('status', 'published')
            ->whereHas('topics', fn ($q) => $q->where('domain_id', $domainId));
        if (! empty($excludedQuestionIds)) {
            $query->whereNotIn('id', $excludedQuestionIds);
        }

        $questionId = $query->inRandomOrder()->value('id');

        return $questionId ? (int) $questionId : null;
    }

    private function selectRandomCourseQuestionId(int $courseId, array $excludedQuestionIds): ?int
    {
        $query = Question::query()
            ->where('status', 'published')
            ->whereHas('topics.domain', fn ($q) => $q->where('course_id', $courseId));
        if (! empty($excludedQuestionIds)) {
            $query->whereNotIn('id', $excludedQuestionIds);
        }

        $questionId = $query->inRandomOrder()->value('id');

        return $questionId ? (int) $questionId : null;
    }

    private function pickDomainByWeight(array $weightedDomains): ?int
    {
        $totalWeight = 0;
        foreach ($weightedDomains as $domain) {
            $totalWeight += max(1, (int) ($domain['weight'] ?? 0));
        }

        if ($totalWeight <= 0) {
            return null;
        }

        $needle = random_int(1, $totalWeight);
        $cumulative = 0;
        foreach ($weightedDomains as $domain) {
            $cumulative += max(1, (int) ($domain['weight'] ?? 0));
            if ($needle <= $cumulative) {
                return (int) ($domain['id'] ?? 0);
            }
        }

        return (int) ($weightedDomains[array_key_last($weightedDomains)]['id'] ?? 0) ?: null;
    }
}

