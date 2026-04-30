<?php

namespace App\Services;

class ExamStateGuardService
{
    /**
     * @param  array<string, mixed>  $state
     */
    public function bumpStateVersion(array $state): array
    {
        $state['state_version'] = (int) ($state['state_version'] ?? 0) + 1;

        return $state;
    }

    /**
     * @param  array<string, mixed>  $state
     */
    public function isDuplicateIdempotencyKey(array $state, string $key): bool
    {
        $keys = is_array($state['idempotency_keys'] ?? null) ? $state['idempotency_keys'] : [];

        return in_array($key, $keys, true);
    }

    /**
     * @param  array<string, mixed>  $state
     */
    public function registerIdempotencyKey(array $state, string $key): array
    {
        $keys = is_array($state['idempotency_keys'] ?? null) ? $state['idempotency_keys'] : [];
        $keys[] = $key;
        $state['idempotency_keys'] = array_values(array_slice(array_unique($keys), -50));

        return $state;
    }
}

