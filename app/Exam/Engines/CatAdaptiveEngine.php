<?php

namespace App\Exam\Engines;

use App\Exam\Contracts\ExamEngineInterface;
use App\Exam\DTO\ExamState;
use App\Models\Assessment;
use App\Models\ExamSetting;
use App\Models\Product;
use App\Models\User;
use RuntimeException;

/**
 * CAT (Computerized Adaptive Testing) engine — stub for future implementation.
 *
 * All methods throw RuntimeException until the item bank is calibrated.
 */
class CatAdaptiveEngine implements ExamEngineInterface
{
    public function startAttempt(ExamSetting $setting, User $user, Product $product): ExamState
    {
        throw new RuntimeException('CAT engine requires calibrated item bank and is not enabled yet.');
    }

    public function resumeAttempt(Assessment $attempt, Product $product): ?ExamState
    {
        throw new RuntimeException('CAT engine resume is not enabled yet.');
    }

    public function nextQuestion(ExamState $state): ?array
    {
        throw new RuntimeException('CAT engine nextQuestion is not enabled yet.');
    }

    public function submitResponse(ExamState $state, array $response): ExamState
    {
        throw new RuntimeException('CAT engine submitResponse is not enabled yet.');
    }

    public function updateReviewedResponse(ExamState $state, array $response): ExamState
    {
        throw new RuntimeException('CAT engine review updates are not enabled yet.');
    }

    public function finalize(ExamState $state): array
    {
        throw new RuntimeException('CAT engine finalize is not enabled yet.');
    }
}
