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

    /**
     * @return array<string, mixed>|null
     */
    public function nextQuestion(ExamState $state): ?array;

    /**
     * @param  array<string, mixed>  $response
     */
    public function submitResponse(ExamState $state, array $response): ExamState;

    /**
     * @param  array<string, mixed>  $response
     */
    public function updateReviewedResponse(ExamState $state, array $response): ExamState;

    /**
     * @return array<string, mixed>
     */
    public function finalize(ExamState $state): array;
}
