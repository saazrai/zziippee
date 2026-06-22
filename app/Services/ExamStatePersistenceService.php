<?php

namespace App\Services;

use App\Models\Assessment;
use Illuminate\Support\Facades\Schema;

/**
 * Persists exam engine state snapshots into the Assessment model's metadata column.
 *
 * Runs on every question submission to enable crash recovery and cross-tab sync.
 */
class ExamStatePersistenceService
{
    /**
     * Sync the authoritative exam state snapshot into the assessment's metadata.
     *
     * @param  array<string, mixed>  $state
     */
    public function syncAssessmentState(string $assessmentId, int $userId, array $state): void
    {
        if (empty($assessmentId)) {
            return;
        }

        $snapshot = [
            'exam_setting_id' => (int) ($state['exam_setting_id'] ?? 0),
            'policy' => is_array($state['policy'] ?? null) ? $state['policy'] : [],
            'question_ids' => array_values($state['question_ids'] ?? []),
            'target_question_count' => (int) ($state['target_question_count'] ?? count($state['question_ids'] ?? [])),
            'use_weighted_selection' => (bool) ($state['use_weighted_selection'] ?? false),
            'weighted_domains' => is_array($state['weighted_domains'] ?? null) ? $state['weighted_domains'] : [],
            'mock_question' => $state['mock_question'] ?? null,
            'current_index' => (int) ($state['current_index'] ?? 0),
            'answers_count' => count($state['answers'] ?? []),
            'total_elapsed' => (int) ($state['total_elapsed'] ?? 0),
            'state_version' => (int) ($state['state_version'] ?? 0),
            'idempotency_keys' => is_array($state['idempotency_keys'] ?? null)
                ? array_values(array_slice($state['idempotency_keys'], -50))
                : [],
        ];

        $updates = [
            'metadata' => ['exam_state' => $snapshot],
            'duration_seconds' => (int) ($state['total_elapsed'] ?? 0),
        ];
        if (Schema::hasColumn('assessments', 'state_version')) {
            $updates['state_version'] = (int) ($state['state_version'] ?? 0);
        }

        Assessment::query()
            ->where('id', $assessmentId)
            ->where('user_id', $userId)
            ->update($updates);
    }
}
