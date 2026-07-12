<?php

namespace App\Services\Scheduler;

use App\Enums\AgentStatus;
use App\Enums\AgentTaskStatus;
use App\Models\Agent;
use App\Models\AgentTask;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class AgentRegistry
{
    /**
     * Register a brand-new agent by name.
     *
     * Never overwrites an existing agent — the DB's unique constraint on `name`
     * is a hard backstop, and the check below turns that into a clean error
     * instead of a raw QueryException. A caller that needs to rotate an existing
     * agent's token (e.g. it reconnects after losing its credentials) must go
     * through rotateToken() after proving ownership of the current token.
     *
     * @param  array<string, mixed>  $capabilities
     * @param  array<string, mixed>  $metadata
     * @return array{agent: Agent, token: string}
     */
    public function register(string $name, array $capabilities = [], array $metadata = []): array
    {
        if (Agent::where('name', $name)->exists()) {
            throw new RuntimeException("Agent name '{$name}' is already registered.");
        }

        $plainToken = Str::random(40);

        try {
            $agent = Agent::create([
                'name' => $name,
                'api_token_hash' => hash('sha256', $plainToken),
                'status' => AgentStatus::Online,
                'capabilities' => $capabilities,
                'metadata' => $metadata,
                'last_seen_at' => now(),
            ]);
        } catch (UniqueConstraintViolationException) {
            // Two concurrent first-time registrations racing for the same new name.
            throw new RuntimeException("Agent name '{$name}' is already registered.");
        }

        return [
            'agent' => $agent,
            'token' => $plainToken,
        ];
    }

    /**
     * Admin-side: create a named agent slot ahead of enrollment. No token
     * exists yet — the operator still needs to redeem an enrollment code
     * on the actual MacBook via issueEnrollmentCode()/redeemEnrollmentCode().
     */
    public function createPending(string $name): Agent
    {
        if (Agent::where('name', $name)->exists()) {
            throw new RuntimeException("Agent name '{$name}' is already registered.");
        }

        try {
            return Agent::create([
                'name' => $name,
                'status' => AgentStatus::Pending,
            ]);
        } catch (UniqueConstraintViolationException) {
            throw new RuntimeException("Agent name '{$name}' is already registered.");
        }
    }

    /**
     * Rotate an existing agent's token. Callers must independently verify the
     * requester actually owns this agent (e.g. presented its current token)
     * before calling this — it does not check ownership itself.
     *
     * @param  array<string, mixed>  $capabilities
     * @param  array<string, mixed>  $metadata
     * @return array{agent: Agent, token: string}
     */
    public function rotateToken(Agent $agent, array $capabilities = [], array $metadata = []): array
    {
        $plainToken = Str::random(40);

        $agent->update([
            'api_token_hash' => hash('sha256', $plainToken),
            'status' => AgentStatus::Online,
            'capabilities' => $capabilities,
            'metadata' => $metadata,
            'last_seen_at' => now(),
        ]);

        return [
            'agent' => $agent,
            'token' => $plainToken,
        ];
    }

    /**
     * Record a heartbeat from an agent.
     *
     * @param  array<string, mixed>|null  $capabilities
     * @param  array<string, mixed>|null  $metadata
     */
    public function heartbeat(Agent $agent, ?AgentStatus $status = null, ?array $capabilities = null, ?array $metadata = null): Agent
    {
        $attributes = [
            'status' => $status ?? AgentStatus::Online,
            'last_seen_at' => now(),
        ];

        if ($capabilities !== null) {
            $attributes['capabilities'] = $capabilities;
        }

        if ($metadata !== null) {
            $attributes['metadata'] = array_merge($agent->metadata ?? [], $metadata);
        }

        $agent->update($attributes);

        return $agent;
    }

    /**
     * Mark agents offline if they haven't sent a heartbeat within the threshold,
     * and release any task stuck on them back to pending so another agent can
     * pick it up — otherwise a crashed agent's in-flight task is stuck forever.
     */
    public function markOfflineInactiveAgents(?int $inactiveSeconds = null): int
    {
        $inactiveSeconds ??= (int) config('agents.offline_after', 120);

        $inactiveAgentIds = Agent::where('status', '!=', AgentStatus::Offline->value)
            ->where('last_seen_at', '<', now()->subSeconds($inactiveSeconds))
            ->pluck('id');

        if ($inactiveAgentIds->isEmpty()) {
            return 0;
        }

        $this->releaseAgentTasks($inactiveAgentIds->all());

        return Agent::whereIn('id', $inactiveAgentIds)->update([
            'status' => AgentStatus::Offline->value,
        ]);
    }

    /**
     * Release any tasks assigned/running on the given agent(s) back to pending
     * so another agent can pick them up. Shared by the stale-agent sweep and
     * resetEnrollment() — both cases mean "this agent can't finish what it had."
     *
     * @param  int|array<int, int>  $agentIds
     */
    private function releaseAgentTasks(int|array $agentIds): void
    {
        AgentTask::whereIn('agent_id', (array) $agentIds)
            ->whereIn('status', [AgentTaskStatus::Assigned->value, AgentTaskStatus::Running->value])
            ->update([
                'status' => AgentTaskStatus::Pending->value,
                'agent_id' => null,
            ]);
    }

    /**
     * Revoke an agent's current token immediately and issue a fresh enrollment
     * code, releasing any in-flight tasks. Used both for lost-token recovery
     * and routine re-provisioning — a lost token is treated as possibly
     * compromised, not merely missing, so revocation is immediate.
     */
    public function resetEnrollment(Agent $agent): string
    {
        $this->releaseAgentTasks($agent->id);

        $agent->update([
            'api_token_hash' => null,
            'status' => AgentStatus::Pending,
        ]);

        return $this->issueEnrollmentCode($agent);
    }

    /**
     * Issue a fresh one-time enrollment code for an agent slot (new or reset).
     * Returns the plaintext code exactly once; only its secret's hash is
     * persisted, matching how bearer tokens are stored.
     */
    public function issueEnrollmentCode(Agent $agent): string
    {
        $secret = Str::random(32);

        $agent->update([
            'enrollment_code_hash' => hash('sha256', $secret),
            'enrollment_code_created_at' => now(),
        ]);

        return "{$agent->id}|{$secret}";
    }

    /**
     * Redeem a one-time enrollment code, issuing a real bearer token.
     * Runs inside a row-locked transaction so two agents racing to redeem the
     * same code can never both succeed — the loser sees enrollment_code_hash
     * already null and gets a clean null back, never a duplicate token.
     *
     * @param  array<string, mixed>  $capabilities
     * @param  array<string, mixed>  $metadata
     * @return array{agent: Agent, token: string}|null
     */
    public function redeemEnrollmentCode(string $code, array $capabilities = [], array $metadata = []): ?array
    {
        [$id, $secret] = explode('|', $code, 2) + [null, null];

        if (! $id || ! $secret || ! ctype_digit($id)) {
            return null;
        }

        return DB::transaction(function () use ($id, $secret, $capabilities, $metadata) {
            $agent = Agent::whereKey((int) $id)->lockForUpdate()->first();

            if (! $agent || ! $agent->enrollment_code_hash
                || ! hash_equals($agent->enrollment_code_hash, hash('sha256', $secret))) {
                return null;
            }

            $tokenSecret = Str::random(40);
            $plainToken = "{$agent->id}|{$tokenSecret}";

            $agent->update([
                'api_token_hash' => hash('sha256', $tokenSecret),
                'enrollment_code_hash' => null,
                'enrollment_code_created_at' => null,
                'status' => AgentStatus::Online,
                'capabilities' => $capabilities,
                'metadata' => array_merge($agent->metadata ?? [], $metadata),
                'last_seen_at' => now(),
            ]);

            return ['agent' => $agent, 'token' => $plainToken];
        });
    }
}
