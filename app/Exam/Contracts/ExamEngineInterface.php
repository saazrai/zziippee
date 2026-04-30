<?php

namespace App\Exam\Contracts;

use App\Exam\DTO\ExamState;
use App\Models\Assessment;
use App\Models\ExamSetting;
use App\Models\Product;
use App\Models\User;

interface ExamEngineInterface
{
    public function startAttempt(ExamSetting $setting, User $user, Product $product): ExamState;

    public function resumeAttempt(Assessment $attempt, Product $product): ?ExamState;

    public function nextQuestion(ExamState $state): ?array;

    public function submitResponse(ExamState $state, array $response): ExamState;

    public function updateReviewedResponse(ExamState $state, array $response): ExamState;

    /**
     * @return array<string, mixed>
     */
    public function finalize(ExamState $state): array;
}

