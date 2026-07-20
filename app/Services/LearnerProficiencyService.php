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
     * Called after each objective session completes. Upserts the
     * objective row then cascades up to domain and course scope.
     *
     * The displayed level/label are always derived from the assessment score via
     * bandForScore() — never from the adaptive engine's internal difficulty tier.
     */
    public function recomputeForObjective(
        int $userId,
        int $productId,
        int $objectiveId,
        string $assessmentId,
        float $assessmentScore,
    ): void {
        $existing = LearnerProficiency::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('scope_type', 'objective')
            ->where('scope_id', $objectiveId)
            ->first();

        $band = $this->bandForScore($assessmentScore);
        $bestLevel = max((int) ($existing?->best_level ?? 0), $band['level']);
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
                'proficiency_level' => $band['level'],
                'proficiency_label' => $band['label'],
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
        $band = $this->bandForScore($avgScore);

        LearnerProficiency::updateOrCreate(
            [
                'user_id' => $userId,
                'product_id' => $productId,
                'scope_type' => 'domain',
                'scope_id' => $domainId,
            ],
            [
                'proficiency_score' => $avgScore,
                'proficiency_level' => $band['level'],
                'proficiency_label' => $band['label'],
                'best_level' => $band['level'],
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

        $band = $this->bandForScore($courseScore);

        LearnerProficiency::updateOrCreate(
            [
                'user_id' => $userId,
                'product_id' => $productId,
                'scope_type' => 'course',
                'scope_id' => $courseId,
            ],
            [
                'proficiency_score' => $courseScore,
                'proficiency_level' => $band['level'],
                'proficiency_label' => $band['label'],
                'best_level' => $band['level'],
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
            $score = (float) ($assessment->score ?? 0.0);
            $this->recomputeForObjective($userId, $productId, (int) $objectiveId, (string) $assessment->id, $score);
        }
    }

    /**
     * The score-derived proficiency band shown on an assessment's review page —
     * null for non-adaptive assessments or ones without a score yet. Shared by
     * every review endpoint (web and mobile API) so they never disagree.
     *
     * @return array{level: int, label: string}|null
     */
    public function proficiencyForAssessment(Assessment $assessment): ?array
    {
        $metadata = is_array($assessment->metadata) ? $assessment->metadata : [];
        if (! ($metadata['adaptive'] ?? false) || $assessment->score === null) {
            return null;
        }

        return $this->bandForScore((float) $assessment->score);
    }

    /**
     * Canonical proficiency band: the single source of truth for mapping a
     * score to the level/label a learner sees, at every scope (objective,
     * domain, course). Never duplicate these thresholds elsewhere — see
     * CLAUDE.md#canonical-proficiency-bands.
     *
     * @return array{level: int, label: string}
     */
    public function bandForScore(float $score): array
    {
        return match (true) {
            $score >= 90 => ['level' => 6, 'label' => 'Expert'],
            $score >= 80 => ['level' => 5, 'label' => 'Advanced'],
            $score >= 70 => ['level' => 4, 'label' => 'Proficient'],
            $score >= 60 => ['level' => 3, 'label' => 'Developing'],
            $score >= 40 => ['level' => 2, 'label' => 'Emerging'],
            default => ['level' => 1, 'label' => 'Foundational'],
        };
    }
}
