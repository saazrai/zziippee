<?php

namespace App\Services;

/**
 * Guards against duplicate submissions and stale state versions during exam attempts.
 *
 * Idempotency keys are stored in-session and trimmed to the last 50 entries.
 */
class ExamStateGuardService
{
    /**
     * Atomically increment the state version for optimistic concurrency control.
     *
     * @param  array<string, mixed>  $state
     * @return array<string, mixed>
     */
    public function bumpStateVersion(array $state): array
    {
        $state['state_version'] = (int) ($state['state_version'] ?? 0) + 1;

        return $state;
    }

    /**
     * Check whether the submitted idempotency key was already used in this session.
     *
     * @param  array<string, mixed>  $state
     */
    public function isDuplicateIdempotencyKey(array $state, string $key): bool
    {
        $keys = is_array($state['idempotency_keys'] ?? null) ? $state['idempotency_keys'] : [];

        return in_array($key, $keys, true);
    }

    /**
     * Register an idempotency key, trimming the history to the last 50 entries.
     *
     * @param  array<string, mixed>  $state
     * @return array<string, mixed>
     */
    public function registerIdempotencyKey(array $state, string $key): array
    {
        $keys = is_array($state['idempotency_keys'] ?? null) ? $state['idempotency_keys'] : [];
        $keys[] = $key;
        $state['idempotency_keys'] = array_values(array_slice(array_unique($keys), -50));

        return $state;
    }
}
