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
                'proficiency_color' => $this->colorsForLevel($row->proficiency_level),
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
     * score to the level/label/color a learner sees, at every scope (objective,
     * domain, course) and on every platform (web, mobile API). Never duplicate
     * these thresholds or colors elsewhere — see CLAUDE.md#canonical-proficiency-bands.
     *
     * @return array{level: int, label: string, color: array{light: array<string, string>, dark: array<string, string>}}
     */
    public function bandForScore(float $score): array
    {
        $band = match (true) {
            $score >= 90 => ['level' => 6, 'label' => 'Expert'],
            $score >= 80 => ['level' => 5, 'label' => 'Advanced'],
            $score >= 70 => ['level' => 4, 'label' => 'Proficient'],
            $score >= 60 => ['level' => 3, 'label' => 'Developing'],
            $score >= 40 => ['level' => 2, 'label' => 'Emerging'],
            default => ['level' => 1, 'label' => 'Foundational'],
        };

        $band['color'] = $this->colorsForLevel($band['level']);

        return $band;
    }

    /**
     * Canonical proficiency color: hex values (light + dark) for a given level,
     * the single source both web and mobile render from — never hand-roll this
     * mapping client-side. Split red/amber below the 70% exam-ready line
     * (Foundational/Emerging/Developing) and green/blue at or above it
     * (Proficient/Advanced/Expert) — Proficient shares a hue with the rest of
     * the "ready" zone rather than with Developing, and Expert gets its own
     * blue since clearing the bar by 20+ points is mastery, not just "more
     * ready." Validated CVD-safe as four hue anchors (red/amber/emerald/blue);
     * shade within red and emerald distinguishes the two levels sharing that
     * hue without competing for hue-space. See CLAUDE.md#canonical-proficiency-bands.
     *
     * @return array{light: array<string, string>, dark: array<string, string>}
     */
    public function colorsForLevel(?int $level): array
    {
        return match ($level) {
            1 => [
                'light' => ['text' => '#B91C1C', 'bg' => '#FEF2F2', 'border' => '#FECACA', 'dot' => '#B91C1C'],
                'dark' => ['text' => '#FCA5A5', 'bg' => '#450A0A', 'border' => '#991B1B', 'dot' => '#FCA5A5'],
            ],
            2 => [
                'light' => ['text' => '#EF4444', 'bg' => '#FEF2F2', 'border' => '#FECACA', 'dot' => '#EF4444'],
                'dark' => ['text' => '#F87171', 'bg' => '#450A0A', 'border' => '#991B1B', 'dot' => '#F87171'],
            ],
            3 => [
                'light' => ['text' => '#D97706', 'bg' => '#FFFBEB', 'border' => '#FDE68A', 'dot' => '#D97706'],
                'dark' => ['text' => '#FBBF24', 'bg' => '#451A03', 'border' => '#92400E', 'dot' => '#FBBF24'],
            ],
            4 => [
                'light' => ['text' => '#10B981', 'bg' => '#ECFDF5', 'border' => '#A7F3D0', 'dot' => '#10B981'],
                'dark' => ['text' => '#6EE7B7', 'bg' => '#022C22', 'border' => '#065F46', 'dot' => '#6EE7B7'],
            ],
            5 => [
                'light' => ['text' => '#047857', 'bg' => '#ECFDF5', 'border' => '#A7F3D0', 'dot' => '#047857'],
                'dark' => ['text' => '#34D399', 'bg' => '#022C22', 'border' => '#065F46', 'dot' => '#34D399'],
            ],
            6 => [
                'light' => ['text' => '#2563EB', 'bg' => '#EFF6FF', 'border' => '#BFDBFE', 'dot' => '#2563EB'],
                'dark' => ['text' => '#60A5FA', 'bg' => '#172554', 'border' => '#1E40AF', 'dot' => '#60A5FA'],
            ],
            default => [
                'light' => ['text' => '#9CA3AF', 'bg' => '#F9FAFB', 'border' => '#E5E7EB', 'dot' => '#9CA3AF'],
                'dark' => ['text' => '#6B7280', 'bg' => '#1F2937', 'border' => '#374151', 'dot' => '#6B7280'],
            ],
        };
    }
}
