<?php

namespace App\Services;

class ExamScoringService
{
    /**
     * @param  array<int, mixed>  $selected
     * @param  array<int, mixed>  $correct
     * @param  array<string, mixed>  $scoringRules
     * @return array{is_correct:bool, partial_score:float}
     */
    public function scoreQuestion(array $selected, array $correct, array $scoringRules = []): array
    {
        $selectedValues = array_values(array_unique(array_map('strval', array_filter($selected, fn ($v) => $v !== null && $v !== ''))));
        $correctValues = array_values(array_unique(array_map('strval', array_filter($correct, fn ($v) => $v !== null && $v !== ''))));

        sort($selectedValues);
        sort($correctValues);
        $isCorrect = $selectedValues === $correctValues;

        // Single-answer or exact match remains binary.
        if (count($correctValues) <= 1 || $isCorrect) {
            return [
                'is_correct' => $isCorrect,
                'partial_score' => $isCorrect ? 100.0 : 0.0,
            ];
        }

        $penaltyEnabled = (bool) ($scoringRules['multiselect_penalty'] ?? false);
        $correctSet = array_flip($correctValues);
        $correctHits = 0;
        $wrongHits = 0;
        foreach ($selectedValues as $value) {
            if (isset($correctSet[$value])) {
                $correctHits++;
            } else {
                $wrongHits++;
            }
        }

        $denominator = max(1, count($correctValues));
        $raw = $penaltyEnabled ? ($correctHits - $wrongHits) : $correctHits;
        $partial = max(0.0, min(100.0, round(($raw / $denominator) * 100, 2)));

        return [
            'is_correct' => $isCorrect,
            'partial_score' => $partial,
        ];
    }

    /**
     * @return array{raw_score:float, scaled_score:float, pass_decision:bool}
     */
    public function summarizeAttempt(float $partialTotal, int $totalQuestions, float $passingPercentage): array
    {
        $base = max(1, $totalQuestions);
        $rawScore = round($partialTotal / $base, 2);
        // Placeholder scaling; can later be swapped for psychometric scaling curves.
        $scaledScore = $rawScore;

        return [
            'raw_score' => $rawScore,
            'scaled_score' => $scaledScore,
            'pass_decision' => $scaledScore >= $passingPercentage,
        ];
    }
}

