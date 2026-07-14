<?php

namespace App\Http\Controllers\Api;

use App\Enums\AgentStatus;
use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\AgentTask;
use App\Services\Scheduler\AgentRegistry;
use App\Services\Scheduler\TaskQueue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AgentController extends Controller
{
    public function __construct(
        private readonly AgentRegistry $registry,
        private readonly TaskQueue $taskQueue,
    ) {}

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
            'capabilities' => ['nullable', 'array'],
            'agent_version' => ['nullable', 'string', 'max:64'],
            'protocol_version' => ['nullable'],
            'platform' => ['nullable', 'string', 'max:128'],
        ]);

        $metadata = array_filter([
            'agent_version' => $validated['agent_version'] ?? null,
            'protocol_version' => $validated['protocol_version'] ?? null,
            'platform' => $validated['platform'] ?? null,
        ], fn ($v) => $v !== null);

        $result = $this->registry->redeemEnrollmentCode(
            $validated['code'],
            $validated['capabilities'] ?? [],
            $metadata
        );

        if (! $result) {
            return response()->json([
                'message' => 'Invalid or already consumed enrollment code.',
            ], 422);
        }

        return response()->json([
            'token' => $result['token'],
            'policy' => $this->policy(),
        ], 200);
    }

    public function heartbeat(Request $request): JsonResponse
    {
        /** @var Agent $agent */
        $agent = $request->attributes->get('agent');

        $validated = $request->validate([
            'status' => ['nullable', Rule::in(AgentStatus::values())],
            'capabilities' => ['nullable', 'array'],
            'agent_version' => ['nullable', 'string', 'max:64'],
            'protocol_version' => ['nullable'],
            'platform' => ['nullable', 'string', 'max:128'],
        ]);

        $statusEnum = isset($validated['status']) ? AgentStatus::from($validated['status']) : null;
        $capabilities = $validated['capabilities'] ?? null;

        $metadata = array_filter([
            'agent_version' => $validated['agent_version'] ?? null,
            'protocol_version' => $validated['protocol_version'] ?? null,
            'platform' => $validated['platform'] ?? null,
        ], fn ($v) => $v !== null);

        $this->registry->heartbeat(
            $agent,
            $statusEnum,
            $capabilities,
            ! empty($metadata) ? $metadata : null
        );

        return response()->json([
            'status' => 'ok',
            'policy' => $this->policy(),
        ]);
    }

    /**
     * @return array{heartbeat_interval: int, claim_interval: int, offline_after: int}
     */
    private function policy(): array
    {
        return [
            'heartbeat_interval' => (int) config('agents.heartbeat_interval', 45),
            'claim_interval' => (int) config('agents.claim_interval', 15),
            'offline_after' => (int) config('agents.offline_after', 120),
        ];
    }

    public function claim(Request $request): JsonResponse
    {
        /** @var Agent $agent */
        $agent = $request->attributes->get('agent');

        $task = $this->taskQueue->claim($agent);
        $taskData = null;

        if ($task) {
            $task->loadMissing('worksheet.course');
            $taskData = $task->toArray();
            $taskData['course'] = $task->worksheet?->course?->name ?? 'Course';
            $taskData['worksheet'] = $task->worksheet?->title ?? 'Worksheet';
        }

        return response()->json([
            'task' => $taskData,
        ]);
    }

    public function start(Request $request, AgentTask $task): JsonResponse
    {
        /** @var Agent $agent */
        $agent = $request->attributes->get('agent');

        $started = $this->taskQueue->start($task, $agent);

        return response()->json([
            'task' => $started,
        ]);
    }

    public function result(Request $request, AgentTask $task): JsonResponse
    {
        /** @var Agent $agent */
        $agent = $request->attributes->get('agent');

        $validated = $request->validate([
            'status' => ['required', Rule::in(['completed', 'failed'])],
            'result_summary' => ['nullable', 'array'],
            'error' => ['nullable', 'string'],
        ]);

        if ($validated['status'] === 'completed') {
            $finished = $this->taskQueue->complete($task, $agent, $validated['result_summary'] ?? []);
        } else {
            $finished = $this->taskQueue->fail($task, $agent, $validated['error'] ?? 'Task execution failed.');
        }

        return response()->json([
            'task' => $finished,
        ]);
    }

    public function events(Request $request, AgentTask $task): JsonResponse
    {
        /** @var Agent $agent */
        $agent = $request->attributes->get('agent');

        $validated = $request->validate([
            'events' => ['required', 'array'],
        ]);

        $agent->update(['last_seen_at' => now()]);

        $currentSummary = $task->result_summary ?? [];
        $existingEvents = $currentSummary['events'] ?? [];
        $mergedEvents = array_slice(array_merge($existingEvents, $validated['events']), -100);

        $task->update([
            'result_summary' => array_merge($currentSummary, [
                'events' => $mergedEvents,
                'last_event_at' => now()->toIso8601String(),
            ]),
        ]);

        return response()->json([
            'status' => 'ok',
        ]);
    }
}
