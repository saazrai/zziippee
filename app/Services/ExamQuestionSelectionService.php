<?php

namespace App\Services;

use App\Models\Domain;

class ExamQuestionSelectionService
{
    public function __construct(private readonly QuestionPoolService $pool) {}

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
    public function selectWeightedQuestionIds(int $courseId, array $weightedDomains, int $limit, bool $examOnly = false): array
    {
        $quotas = $this->buildDomainQuotas($weightedDomains, $limit);
        $selected = [];

        foreach ($quotas as $quota) {
            $domainId = (int) ($quota['id'] ?? 0);
            $count = max(0, (int) ($quota['count'] ?? 0));
            for ($i = 0; $i < $count; $i++) {
                $questionId = $this->pool->randomIdForDomain($domainId, $selected, $examOnly);
                if ($questionId === null) {
                    break;
                }
                $selected[] = $questionId;
            }
        }

        while (count($selected) < $limit) {
            $questionId = $this->pool->randomIdForCourse($courseId, $selected, $examOnly);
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

    /**
     * @param  array<int, array{id:int, weight:int}>  $weightedDomains
     * @param  array<int, int>  $excludedQuestionIds
     */
    public function selectNextWeightedQuestionId(int $courseId, array $weightedDomains, array $excludedQuestionIds, bool $examOnly = false): ?int
    {
        if (empty($weightedDomains)) {
            return $this->pool->randomIdForCourse($courseId, $excludedQuestionIds, $examOnly);
        }

        $pickedDomainId = $this->pickDomainByWeight($weightedDomains);
        if ($pickedDomainId !== null) {
            $domainQuestionId = $this->pool->randomIdForDomain($pickedDomainId, $excludedQuestionIds, $examOnly);
            if ($domainQuestionId !== null) {
                return $domainQuestionId;
            }
        }

        return $this->pool->randomIdForCourse($courseId, $excludedQuestionIds, $examOnly);
    }

    /** @param  array<int, array{id:int, weight:int}>  $weightedDomains */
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
