<?php

namespace App\Services;

use App\Models\Concept;
use App\Models\Question;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ConceptMasteryService
{
    /**
     * Recency-weighted, shrinkage-smoothed weakness score for a single concept,
     * given its attempt history. Pure function — no DB access — so the decay
     * and smoothing math is independently testable.
     *
     * See docs/plans/2026-07-24-concept-weakness-adaptive-selection-design.md.
     *
     * @param  array<int, array{correct: bool, age_days: float}>  $attempts
     */
    public function conceptWeakness(
        array $attempts,
        float $priorMean = 0.7,
        float $priorStrength = 2.0,
        float $halfLifeDays = 14.0,
        float $epsilon = 0.05,
    ): float {
        $weightedCorrect = 0.0;
        $weightedTotal = 0.0;

        foreach ($attempts as $attempt) {
            $weight = 0.5 ** ($attempt['age_days'] / $halfLifeDays);
            $weightedCorrect += $weight * ($attempt['correct'] ? 1 : 0);
            $weightedTotal += $weight;
        }

        $smoothedAccuracy = ($weightedCorrect + $priorStrength * $priorMean)
            / ($weightedTotal + $priorStrength);

        return max($epsilon, 1 - $smoothedAccuracy);
    }

    /**
     * Weakness score per concept mapped under an objective, for one user, derived
     * from their AssessmentResponse history. Concepts with no answered attempts
     * yet get the cold-start neutral score from conceptWeakness([]).
     *
     * @return array<int, float> concept_id => weakness (0..1)
     */
    public function weaknessScoresForUser(int $userId, int $objectiveId): array
    {
        $conceptIds = Concept::query()
            ->whereHas('topics', fn ($q) => $q->where('objective_id', $objectiveId))
            ->pluck('id');

        if ($conceptIds->isEmpty()) {
            return [];
        }

        $rows = DB::table('assessment_responses')
            ->join('assessments', 'assessments.id', '=', 'assessment_responses.assessment_id')
            ->join('questionables', function ($join) {
                $join->on('questionables.question_id', '=', 'assessment_responses.questionable_id')
                    ->where('questionables.questionable_type', Concept::class);
            })
            ->where('assessment_responses.questionable_type', Question::class)
            ->where('assessments.user_id', $userId)
            ->whereIn('questionables.questionable_id', $conceptIds)
            ->whereNotNull('assessment_responses.answered_at')
            ->whereNull('assessment_responses.deleted_at')
            ->whereNull('assessments.deleted_at')
            ->select([
                'questionables.questionable_id as concept_id',
                'assessment_responses.is_correct',
                'assessment_responses.answered_at',
            ])
            ->get();

        $now = Carbon::now();
        $attemptsByConceptId = [];
        foreach ($rows as $row) {
            $conceptId = (int) $row->concept_id;
            $attemptsByConceptId[$conceptId][] = [
                'correct' => (bool) $row->is_correct,
                'age_days' => max(0.0, $now->diffInSeconds(Carbon::parse($row->answered_at)) / 86400),
            ];
        }

        $scores = [];
        foreach ($conceptIds as $conceptId) {
            $conceptId = (int) $conceptId;
            $scores[$conceptId] = $this->conceptWeakness($attemptsByConceptId[$conceptId] ?? []);
        }

        return $scores;
    }
}
