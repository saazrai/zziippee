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
use RuntimeException;

class AgentController extends Controller
{
    public function __construct(
        private readonly AgentRegistry $registry,
        private readonly TaskQueue $taskQueue,
    ) {}

    public function register(Request $request): JsonResponse
    {
        if (! $this->hasValidEnrollmentSecret($request)) {
            return response()->json(['message' => 'Unauthorized. Missing or invalid enrollment secret.'], 401);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'capabilities' => ['nullable', 'array'],
            'capabilities.*' => ['string'],
            'metadata' => ['nullable', 'array'],
        ]);

        $existing = Agent::where('name', $validated['name'])->first();

        if ($existing) {
            $presentedToken = $request->bearerToken();

            if (! $presentedToken || ! hash_equals($existing->api_token_hash, hash('sha256', $presentedToken))) {
                return response()->json([
                    'message' => "Agent name '{$validated['name']}' is already registered. Present its current token to rotate it.",
                ], 409);
            }

            $result = $this->registry->rotateToken(
                $existing,
                $validated['capabilities'] ?? [],
                $validated['metadata'] ?? []
            );
        } else {
            try {
                $result = $this->registry->register(
                    $validated['name'],
                    $validated['capabilities'] ?? [],
                    $validated['metadata'] ?? []
                );
            } catch (RuntimeException $e) {
                return response()->json(['message' => $e->getMessage()], 409);
            }
        }

        $agent = $result['agent'];

        return response()->json([
            'token' => $result['token'],
            'agent' => [
                'id' => $agent->id,
                'name' => $agent->name,
                'status' => $agent->status->value,
                'capabilities' => $agent->capabilities,
                'metadata' => $agent->metadata,
            ],
        ], 201);
    }

    private function hasValidEnrollmentSecret(Request $request): bool
    {
        $expected = (string) config('services.agent.enrollment_secret');
        $provided = (string) $request->header('X-Agent-Enrollment-Secret', '');

        return $expected !== '' && hash_equals($expected, $provided);
    }

    public function heartbeat(Request $request): JsonResponse
    {
        /** @var Agent $agent */
        $agent = $request->attributes->get('agent');

        $validated = $request->validate([
            'status' => ['nullable', Rule::in(AgentStatus::values())],
            'capabilities' => ['nullable', 'array'],
            'capabilities.*' => ['string'],
        ]);

        $statusEnum = isset($validated['status']) ? AgentStatus::from($validated['status']) : null;
        $capabilities = $validated['capabilities'] ?? null;

        $updated = $this->registry->heartbeat($agent, $statusEnum, $capabilities);

        return response()->json([
            'status' => $updated->status->value,
            'last_seen_at' => $updated->last_seen_at?->toIso8601String(),
        ]);
    }

    public function claim(Request $request): JsonResponse
    {
        /** @var Agent $agent */
        $agent = $request->attributes->get('agent');

        $task = $this->taskQueue->claim($agent);

        return response()->json([
            'task' => $task,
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
}
