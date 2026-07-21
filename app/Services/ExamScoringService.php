<?php

namespace App\Services;

use App\Models\AssessmentResponse;
use App\Models\Question;
use Illuminate\Support\Collection;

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

    /**
     * Per-topic/objective/domain/bloom accuracy breakdown for a set of exam
     * responses. Shared by every exam results endpoint (web and mobile API) so
     * they never disagree.
     *
     * A question is counted once per objective/domain even when it maps there
     * through multiple topics — counting once per topic would double-count a
     * question whose topics share a parent objective or domain.
     *
     * Returns ['topics' => ..., 'objectives' => ..., 'domains' => ..., 'blooms' => ...],
     * each a Collection of ['id', 'name', 'total', 'correct', 'accuracy'] rows.
     *
     * @param  Collection<int, AssessmentResponse>  $responses
     * @return array<string, mixed>
     */
    public function buildPerformanceBreakdown(Collection $responses): array
    {
        $topicStats = [];
        $objectiveStats = [];
        $domainStats = [];
        $bloomStats = [];

        foreach ($responses as $response) {
            $question = $response->questionable;
            if (! $question instanceof Question) {
                continue;
            }

            $countedObjectives = [];
            $countedDomains = [];
            foreach ($question->allTopics() as $topic) {
                $topicKey = (string) $topic->id;
                if (! isset($topicStats[$topicKey])) {
                    $topicStats[$topicKey] = [
                        'id' => $topic->id,
                        'name' => $topic->name,
                        'total' => 0,
                        'correct' => 0,
                    ];
                }

                $topicStats[$topicKey]['total']++;
                if ($response->is_correct) {
                    $topicStats[$topicKey]['correct']++;
                }

                $objective = $topic->objective;
                if ($objective) {
                    $objectiveKey = (string) $objective->id;
                    if (! isset($objectiveStats[$objectiveKey])) {
                        $objectiveStats[$objectiveKey] = [
                            'id' => $objective->id,
                            'name' => $objective->name,
                            'total' => 0,
                            'correct' => 0,
                        ];
                    }

                    if (! isset($countedObjectives[$objectiveKey])) {
                        $countedObjectives[$objectiveKey] = true;
                        $objectiveStats[$objectiveKey]['total']++;
                        if ($response->is_correct) {
                            $objectiveStats[$objectiveKey]['correct']++;
                        }
                    }
                }

                $domain = $objective?->domain;
                if ($domain) {
                    $domainKey = (string) $domain->id;
                    if (! isset($domainStats[$domainKey])) {
                        $domainStats[$domainKey] = [
                            'id' => $domain->id,
                            'name' => $domain->name,
                            'total' => 0,
                            'correct' => 0,
                        ];
                    }

                    if (! isset($countedDomains[$domainKey])) {
                        $countedDomains[$domainKey] = true;
                        $domainStats[$domainKey]['total']++;
                        if ($response->is_correct) {
                            $domainStats[$domainKey]['correct']++;
                        }
                    }
                }
            }

            $bloom = $question->bloom;
            if ($bloom) {
                $bloomKey = (string) $bloom->id;
                if (! isset($bloomStats[$bloomKey])) {
                    $bloomStats[$bloomKey] = [
                        'id' => $bloom->id,
                        'name' => $bloom->name,
                        'total' => 0,
                        'correct' => 0,
                    ];
                }
                $bloomStats[$bloomKey]['total']++;
                if ($response->is_correct) {
                    $bloomStats[$bloomKey]['correct']++;
                }
            }
        }

        $normalize = function (array $stats): Collection {
            return collect($stats)->map(function ($item) {
                $accuracy = $item['total'] > 0
                    ? round(($item['correct'] / $item['total']) * 100, 1)
                    : 0.0;

                return [
                    ...$item,
                    'accuracy' => $accuracy,
                ];
            })->values();
        };

        return [
            'topics' => $normalize($topicStats),
            'objectives' => $normalize($objectiveStats),
            'domains' => $normalize($domainStats),
            'blooms' => $normalize($bloomStats),
        ];
    }
}
