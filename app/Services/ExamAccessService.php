<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\ExamSetting;
use Illuminate\Support\Collection;

class ExamAccessService
{
    /**
     * @param  Collection<int, Assessment>  $attempts
     * @return array{canTakeExam: bool, cooldownEndsAt: string|null}
     */
    public function forAttempts(ExamSetting $exam, Collection $attempts, ?Assessment $inProgressAttempt): array
    {
        if (! $exam->is_available) {
            return ['canTakeExam' => false, 'cooldownEndsAt' => null];
        }

        if ($inProgressAttempt) {
            return ['canTakeExam' => true, 'cooldownEndsAt' => null];
        }

        $completedAttempts = $attempts->where('status', 'completed');
        if (! $exam->has_unlimited_attempts && $completedAttempts->count() >= $exam->max_attempts) {
            return ['canTakeExam' => false, 'cooldownEndsAt' => null];
        }

        $latestCompleted = $completedAttempts->sortByDesc('completed_at')->first();
        if ($latestCompleted && $exam->cooldown_minutes > 0 && $latestCompleted->completed_at) {
            $cooldownEndsAt = $latestCompleted->completed_at->copy()->addMinutes($exam->cooldown_minutes);
            if (now()->lt($cooldownEndsAt)) {
                return ['canTakeExam' => false, 'cooldownEndsAt' => $cooldownEndsAt->toIso8601String()];
            }
        }

        return ['canTakeExam' => true, 'cooldownEndsAt' => null];
    }
}
