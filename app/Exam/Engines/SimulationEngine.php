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
 * Decorator that enforces strict linear flow constraints on the LinearPracticeEngine.
 *
 * Blocks arbitrary review jumps and backtracking to simulate real exam conditions.
 */
class SimulationEngine implements ExamEngineInterface
{
    public function __construct(private readonly LinearPracticeEngine $inner) {}

    public function startAttempt(ExamSetting $setting, User $user, Product $product): ExamState
    {
        return $this->inner->startAttempt($setting, $user, $product, examOnly: true);
    }

    public function resumeAttempt(Assessment $attempt, Product $product): ?ExamState
    {
        return $this->inner->resumeAttempt($attempt, $product);
    }

    public function nextQuestion(ExamState $state): ?array
    {
        return $this->inner->nextQuestion($state);
    }

    public function submitResponse(ExamState $state, array $response): ExamState
    {
        // Simulation mode must enforce strict flow (no arbitrary review jumps).
        $reviewIndex = $response['review_index'] ?? null;
        if ($reviewIndex !== null) {
            throw new RuntimeException('Review navigation is not allowed in simulation mode.');
        }

        return $this->inner->submitResponse($state, $response);
    }

    public function updateReviewedResponse(ExamState $state, array $response): ExamState
    {
        throw new RuntimeException('Review updates are not allowed in simulation mode.');
    }

    public function finalize(ExamState $state): array
    {
        return $this->inner->finalize($state);
    }
}
