<?php

namespace App\Exam\DTO;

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
     * @param  array<int, string>  $idempotencyKeys
     */
    public function __construct(
        public readonly int $assessmentId,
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
            'state_version' => $this->stateVersion,
            'idempotency_keys' => $this->idempotencyKeys,
        ];
    }

    /**
     * @param  array<string, mixed>  $state
     */
    public static function fromSessionArray(array $state): self
    {
        return new self(
            assessmentId: (int) ($state['assessment_id'] ?? 0),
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
            stateVersion: (int) ($state['state_version'] ?? 0),
            idempotencyKeys: is_array($state['idempotency_keys'] ?? null) ? $state['idempotency_keys'] : [],
        );
    }
}
