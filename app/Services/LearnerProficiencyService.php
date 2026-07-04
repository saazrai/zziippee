<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\Domain;
use App\Models\LearnerProficiency;
use App\Models\Objective;
use App\Models\Product;

class LearnerProficiencyService
{
    /**
     * Called after each adaptive objective session completes. Upserts the
     * objective row then cascades up to domain and course scope.
     */
    public function recomputeForObjective(
        int $userId,
        int $productId,
        int $objectiveId,
        int $masteryLevel,
        string $assessmentId,
        float $assessmentScore,
    ): void {
        $existing = LearnerProficiency::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('scope_type', 'objective')
            ->where('scope_id', $objectiveId)
            ->first();

        $bestLevel = max((int) ($existing?->best_level ?? 0), $masteryLevel);
        $attemptsCount = (int) ($existing?->attempts_count ?? 0) + 1;

        LearnerProficiency::updateOrCreate(
            [
                'user_id' => $userId,
                'product_id' => $productId,
                'scope_type' => 'objective',
                'scope_id' => $objectiveId,
            ],
            [
                'proficiency_score' => $assessmentScore,
                'proficiency_level' => $masteryLevel,
                'proficiency_label' => $this->labelForLevel($masteryLevel),
                'best_level' => $bestLevel,
                'attempts_count' => $attemptsCount,
                'coverage' => 100.0,
                'source_assessment_id' => $assessmentId,
                'last_assessed_at' => now(),
            ]
        );

        $objective = Objective::find($objectiveId, ['id', 'domain_id']);
        if (! $objective) {
            return;
        }

        $this->recomputeDomain($userId, $productId, $objective->domain_id, $assessmentId);
    }

    /**
     * Recompute a domain row by averaging all assessed objectives in that domain,
     * then cascade up to the course row.
     */
    private function recomputeDomain(int $userId, int $productId, int $domainId, string $assessmentId): void
    {
        $objectiveIds = Objective::where('domain_id', $domainId)
            ->where('is_active', true)
            ->pluck('id');

        $total = $objectiveIds->count();
        if ($total === 0) {
            return;
        }

        $rows = LearnerProficiency::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('scope_type', 'objective')
            ->whereIn('scope_id', $objectiveIds)
            ->whereNotNull('proficiency_score')
            ->get(['proficiency_score']);

        if ($rows->isEmpty()) {
            return;
        }

        $avgScore = round($rows->avg('proficiency_score'), 2);
        $assessed = $rows->count();
        $coverage = round(($assessed / $total) * 100, 2);
        $level = $this->levelFromScore($avgScore);

        LearnerProficiency::updateOrCreate(
            [
                'user_id' => $userId,
                'product_id' => $productId,
                'scope_type' => 'domain',
                'scope_id' => $domainId,
            ],
            [
                'proficiency_score' => $avgScore,
                'proficiency_level' => $level,
                'proficiency_label' => $this->labelForLevel($level),
                'best_level' => $level,
                'coverage' => $coverage,
                'source_assessment_id' => $assessmentId,
                'last_assessed_at' => now(),
            ]
        );

        $domain = Domain::find($domainId, ['id', 'course_id']);
        if ($domain) {
            $this->recomputeCourse($userId, $productId, $domain->course_id, $assessmentId);
        }
    }

    /**
     * Recompute the course row from all domain rows, using domain weight_percentage
     * when available.
     */
    private function recomputeCourse(int $userId, int $productId, int $courseId, string $assessmentId): void
    {
        $domainIds = Domain::where('course_id', $courseId)
            ->where('is_active', true)
            ->pluck('id', 'id');

        if ($domainIds->isEmpty()) {
            return;
        }

        $domainRows = LearnerProficiency::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('scope_type', 'domain')
            ->whereIn('scope_id', $domainIds->keys())
            ->whereNotNull('proficiency_score')
            ->get(['scope_id', 'proficiency_score']);

        if ($domainRows->isEmpty()) {
            return;
        }

        $weights = Domain::where('course_id', $courseId)
            ->where('is_active', true)
            ->pluck('weight_percentage', 'id');

        $hasWeights = $weights->sum() > 0;

        if ($hasWeights) {
            $weightedSum = 0.0;
            $totalWeight = 0.0;
            foreach ($domainRows as $row) {
                $w = (float) ($weights[$row->scope_id] ?? 0);
                $weightedSum += $row->proficiency_score * $w;
                $totalWeight += $w;
            }
            $courseScore = $totalWeight > 0 ? round($weightedSum / $totalWeight, 2) : 0.0;
        } else {
            $courseScore = round($domainRows->avg('proficiency_score'), 2);
        }

        // Coverage: assessed objectives / total active objectives in course
        $totalObjectives = Objective::whereHas('domain', fn ($q) => $q->where('course_id', $courseId)->where('is_active', true))
            ->where('is_active', true)
            ->count();

        $assessedObjectives = LearnerProficiency::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('scope_type', 'objective')
            ->count();

        $coverage = $totalObjectives > 0
            ? round(($assessedObjectives / $totalObjectives) * 100, 2)
            : 0.0;

        $level = $this->levelFromScore($courseScore);

        LearnerProficiency::updateOrCreate(
            [
                'user_id' => $userId,
                'product_id' => $productId,
                'scope_type' => 'course',
                'scope_id' => $courseId,
            ],
            [
                'proficiency_score' => $courseScore,
                'proficiency_level' => $level,
                'proficiency_label' => $this->labelForLevel($level),
                'best_level' => $level,
                'coverage' => $coverage,
                'source_assessment_id' => $assessmentId,
                'last_assessed_at' => now(),
            ]
        );
    }

    /**
     * Returns all proficiency rows for a (user, product) pair keyed by
     * "{scope_type}:{scope_id}" for O(1) lookups in the Vue component.
     *
     * @return array<string, array<string, mixed>>
     */
    public function summaryForProduct(int $userId, int $productId): array
    {
        return LearnerProficiency::where('user_id', $userId)
            ->where('product_id', $productId)
            ->get()
            ->keyBy(fn ($row) => "{$row->scope_type}:{$row->scope_id}")
            ->map(fn ($row) => [
                'proficiency_score' => $row->proficiency_score,
                'proficiency_level' => $row->proficiency_level,
                'proficiency_label' => $row->proficiency_label,
                'best_level' => $row->best_level,
                'attempts_count' => $row->attempts_count,
                'coverage' => $row->coverage,
                'last_assessed_at' => $row->last_assessed_at?->toISOString(),
            ])
            ->all();
    }

    /**
     * Rebuild proficiency from all existing completed adaptive objective
     * assessments for a given (user, product) pair. Used by the Artisan
     * proficiency:rebuild command for backfilling and corrections.
     */
    public function rebuildForUser(int $userId, int $productId): void
    {
        $assessments = Assessment::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('type', 'objective')
            ->where('status', 'completed')
            ->whereRaw("(metadata->>'adaptive')::boolean = true")
            ->whereRaw("metadata->>'mastery_level' IS NOT NULL")
            ->orderBy('completed_at', 'desc')
            ->get(['id', 'score', 'metadata']);

        // Group by objective_id, take the most recent (already ordered desc)
        $latestByObjective = $assessments
            ->groupBy(fn ($a) => (int) ($a->metadata['objective_id'] ?? 0))
            ->filter(fn ($group, $objectiveId) => $objectiveId > 0)
            ->map(fn ($group) => $group->first());

        // Clear existing proficiency for this user+product so rebuild is clean
        LearnerProficiency::where('user_id', $userId)
            ->where('product_id', $productId)
            ->delete();

        foreach ($latestByObjective as $objectiveId => $assessment) {
            $masteryLevel = (int) ($assessment->metadata['mastery_level'] ?? 1);
            $score = (float) ($assessment->score ?? 0.0);
            $this->recomputeForObjective($userId, $productId, (int) $objectiveId, $masteryLevel, (string) $assessment->id, $score);
        }
    }

    private function labelForLevel(int $level): string
    {
        return match ($level) {
            5 => 'Expert',
            4 => 'Advanced',
            3 => 'Proficient',
            2 => 'Developing',
            default => 'Needs Foundation',
        };
    }

    private function levelFromScore(float $score): int
    {
        return match (true) {
            $score >= 90 => 5,
            $score >= 75 => 4,
            $score >= 60 => 3,
            $score >= 40 => 2,
            default => 1,
        };
    }
}
