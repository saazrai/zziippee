<?php

namespace App\Exam\DTO;

use Illuminate\Support\Str;

/**
 * Immutable value object representing the full state of an active exam attempt.
 *
 * Serialized to/from Laravel session via toSessionArray() and fromSessionArray().
 */
final class ExamState
{
    /**
     * @param  array<int, int>  $questionIds
     * @param  array<int, array<string, mixed>>  $answers
     * @param  array<string, mixed>  $policy
     * @param  array<string, mixed>|null  $mockQuestion
     * @param  array<int|string, mixed>  $weightedDomains
     * @param  array<int, string>  $idempotencyKeys
     */
    public function __construct(
        public readonly string $assessmentId,
        public readonly int $examSettingId,
        public readonly array $questionIds,
        public readonly int $currentIndex,
        public readonly array $answers,
        public readonly int $totalElapsed,
        public readonly array $policy = [],
        public readonly ?array $mockQuestion = null,
        public readonly int $targetQuestionCount = 0,
        public readonly bool $useWeightedSelection = false,
        public readonly array $weightedDomains = [],
        public readonly bool $examPoolOnly = false,
        public readonly int $stateVersion = 0,
        public readonly array $idempotencyKeys = [],
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toSessionArray(): array
    {
        return [
            'assessment_id' => $this->assessmentId,
            'exam_setting_id' => $this->examSettingId,
            'question_ids' => $this->questionIds,
            'current_index' => $this->currentIndex,
            'answers' => $this->answers,
            'total_elapsed' => $this->totalElapsed,
            'policy' => $this->policy,
            'mock_question' => $this->mockQuestion,
            'target_question_count' => $this->targetQuestionCount,
            'use_weighted_selection' => $this->useWeightedSelection,
            'weighted_domains' => $this->weightedDomains,
            'exam_pool_only' => $this->examPoolOnly,
            'state_version' => $this->stateVersion,
            'idempotency_keys' => $this->idempotencyKeys,
        ];
    }

    /**
     * @param  array<string, mixed>  $state
     */
    public static function fromSessionArray(array $state): self
    {
        // Legacy payloads stored assessment_id as an int (a UUID truncated by an
        // old cast); anything that is not a valid UUID is treated as missing.
        $assessmentId = $state['assessment_id'] ?? '';

        return new self(
            assessmentId: Str::isUuid($assessmentId) ? (string) $assessmentId : '',
            examSettingId: (int) ($state['exam_setting_id'] ?? 0),
            questionIds: array_values(array_map('intval', $state['question_ids'] ?? [])),
            currentIndex: (int) ($state['current_index'] ?? 0),
            answers: array_values($state['answers'] ?? []),
            totalElapsed: (int) ($state['total_elapsed'] ?? 0),
            policy: is_array($state['policy'] ?? null) ? $state['policy'] : [],
            mockQuestion: is_array($state['mock_question'] ?? null) ? $state['mock_question'] : null,
            targetQuestionCount: (int) ($state['target_question_count'] ?? count($state['question_ids'] ?? [])),
            useWeightedSelection: (bool) ($state['use_weighted_selection'] ?? false),
            weightedDomains: is_array($state['weighted_domains'] ?? null) ? $state['weighted_domains'] : [],
            examPoolOnly: (bool) ($state['exam_pool_only'] ?? false),
            stateVersion: (int) ($state['state_version'] ?? 0),
            idempotencyKeys: is_array($state['idempotency_keys'] ?? null) ? $state['idempotency_keys'] : [],
        );
    }
}
