<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\ExamSetting;

class ExamSessionService
{
    /**
     * Compute authoritative elapsed time in seconds for an attempt.
     */
    public function computeAuthoritativeElapsedSeconds(Assessment $attempt): int
    {
        if (! $attempt->started_at) {
            return max(0, (int) ($attempt->duration_seconds ?? 0));
        }

        $startedTimestamp = (int) $attempt->started_at->getTimestamp();
        $nowTimestamp = now()->getTimestamp();
        $elapsedSeconds = abs($nowTimestamp - $startedTimestamp);

        return max(0, $elapsedSeconds);
    }

    /**
     * Check if an assessment attempt has exceeded its duration limit.
     */
    public function isAssessmentExpired(?Assessment $assessment, int $sessionElapsedSeconds, int $durationLimitSeconds): bool
    {
        if ($durationLimitSeconds <= 0) {
            return false;
        }

        if ($sessionElapsedSeconds >= $durationLimitSeconds) {
            return true;
        }

        if ($assessment?->started_at) {
            $elapsed = (int) abs(now()->diffInSeconds($assessment->started_at));

            return $elapsed >= $durationLimitSeconds;
        }

        return false;
    }

    /**
     * Check if an assessment is expired using its ExamSetting or max_duration_seconds.
     */
    public function isExpiredForSetting(?Assessment $assessment, ?ExamSetting $examSetting, int $sessionElapsedSeconds = 0): bool
    {
        $durationLimitSeconds = $this->resolveDurationLimitSeconds($assessment, $examSetting);

        return $this->isAssessmentExpired($assessment, $sessionElapsedSeconds, $durationLimitSeconds);
    }

    /**
     * Resolve duration limit in seconds from Assessment or ExamSetting.
     */
    public function resolveDurationLimitSeconds(?Assessment $assessment = null, ?ExamSetting $examSetting = null): int
    {
        if ($assessment && (int) ($assessment->max_duration_seconds ?? 0) > 0) {
            return (int) $assessment->max_duration_seconds;
        }

        if ($examSetting && (int) ($examSetting->duration_minutes ?? 0) > 0) {
            return max(0, (int) $examSetting->duration_minutes) * 60;
        }

        return 0;
    }

    /**
     * Extend the question pool if weighted selection requires more questions.
     *
     * @param  array<string, mixed>  $state
     */
    public function extendQuestionPoolIfNeeded(int $courseId, array &$state, ?ExamQuestionSelectionService $selectionService = null): bool
    {
        $targetQuestionCount = (int) ($state['target_question_count'] ?? count(is_array($state['question_ids'] ?? null) ? $state['question_ids'] : []));
        $isWeightedSelection = (bool) ($state['use_weighted_selection'] ?? false);
        $currentIndex = (int) ($state['current_index'] ?? 0);
        $questionIds = is_array($state['question_ids'] ?? null) ? $state['question_ids'] : [];

        if ($isWeightedSelection
            && $currentIndex >= count($questionIds)
            && $currentIndex < $targetQuestionCount) {
            $selectionService = $selectionService ?: app(ExamQuestionSelectionService::class);
            $weightedDomains = is_array($state['weighted_domains'] ?? null)
                ? $state['weighted_domains']
                : $selectionService->weightedDomainsForCourse($courseId);

            $askedQuestionIds = array_values(array_filter(
                $questionIds,
                fn ($id) => is_int($id) && $id > 0
            ));

            $nextQuestionId = $selectionService->selectNextWeightedQuestionId(
                $courseId,
                $weightedDomains,
                $askedQuestionIds,
                (bool) ($state['exam_pool_only'] ?? false)
            );

            if ($nextQuestionId !== null) {
                $state['question_ids'][] = $nextQuestionId;
                $state['weighted_domains'] = $weightedDomains;

                return true;
            }
        }

        return false;
    }
}
