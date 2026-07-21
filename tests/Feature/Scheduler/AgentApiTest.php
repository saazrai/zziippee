<?php

use App\Enums\AgentStatus;
use App\Enums\AgentTaskStatus;
use App\Enums\AgentTaskType;
use App\Enums\WorksheetType;
use App\Jobs\Inventory\RefreshWorksheetStatisticsJob;
use App\Models\Agent;
use App\Models\InventoryCourse;
use App\Models\Worksheet;
use App\Services\Scheduler\AgentRegistry;
use App\Services\Scheduler\TaskQueue;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Queue;
use Illuminate\Testing\TestResponse;

/**
 * @param  array<int, string>  $capabilities
 * @param  array<string, mixed>  $extra
 * @return TestResponse<JsonResponse>
 */
function registerAgent(string $name, array $capabilities = [], array $extra = []): TestResponse
{
    $registry = app(AgentRegistry::class);
    $agent = $registry->createPending($name);
    $code = $registry->issueEnrollmentCode($agent);

    return test()->postJson('/api/agent/register', array_merge([
        'code' => $code,
        'capabilities' => $capabilities,
    ], $extra));
}

test('register redeems enrollment code and returns bearer token plus policy', function () {
    $response = registerAgent('agent-test-01', ['generate', 'validate'], [
        'agent_version' => '1.2.0',
        'protocol_version' => '1',
        'platform' => 'macOS 14.5',
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'token',
            'policy' => ['heartbeat_interval', 'claim_interval', 'offline_after'],
        ]);

    $agent = Agent::where('name', 'agent-test-01')->firstOrFail();
    expect($agent->status)->toBe(AgentStatus::Online)
        ->and($agent->capabilities)->toBe(['generate', 'validate'])
        ->and($agent->metadata['agent_version'])->toBe('1.2.0')
        ->and($agent->metadata['protocol_version'])->toBe('1')
        ->and($agent->metadata['platform'])->toBe('macOS 14.5');
});

test('register rejects invalid or already consumed enrollment code', function () {
    $invalid = $this->postJson('/api/agent/register', ['code' => 'invalid-code']);
    $invalid->assertStatus(422);

    $registry = app(AgentRegistry::class);
    $agent = $registry->createPending('agent-single-use');
    $code = $registry->issueEnrollmentCode($agent);

    $first = $this->postJson('/api/agent/register', ['code' => $code]);
    $first->assertStatus(200);

    $second = $this->postJson('/api/agent/register', ['code' => $code]);
    $second->assertStatus(422);
});

test('heartbeat requires authentication and updates agent status, metadata, policy', function () {
    $unauthorized = $this->postJson('/api/agent/heartbeat', ['status' => 'busy']);
    $unauthorized->assertStatus(401);

    $registerResponse = registerAgent('agent-test-02');
    $token = $registerResponse->json('token');

    $response = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/agent/heartbeat', [
            'status' => 'busy',
            'capabilities' => ['generate'],
            'agent_version' => '1.3.0',
        ]);

    $response->assertStatus(200)
        ->assertJson([
            'status' => 'ok',
            'policy' => [
                'heartbeat_interval' => 45,
                'claim_interval' => 15,
                'offline_after' => 120,
            ],
        ]);

    $agent = Agent::where('name', 'agent-test-02')->firstOrFail();
    expect($agent->status)->toBe(AgentStatus::Busy)
        ->and($agent->capabilities)->toBe(['generate'])
        ->and($agent->metadata['agent_version'])->toBe('1.3.0');
});

test('heartbeat accepts paused and throttled statuses', function () {
    $registerResponse = registerAgent('agent-test-throttle');
    $token = $registerResponse->json('token');
    $agent = Agent::where('name', 'agent-test-throttle')->firstOrFail();

    $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/agent/heartbeat', ['status' => 'paused'])
        ->assertStatus(200);
    expect($agent->fresh()->status)->toBe(AgentStatus::Paused);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/agent/heartbeat', ['status' => 'throttled'])
        ->assertStatus(200);
    expect($agent->fresh()->status)->toBe(AgentStatus::Throttled);
});

test('claim atomically assigns highest priority pending task to agent', function () {
    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create([
        'inventory_course_id' => $course->id,
        'type' => WorksheetType::Question,
    ]);

    $queue = app(TaskQueue::class);
    $task = $queue->enqueue($worksheet, AgentTaskType::Generate, ['generate'], 10);

    $reg = registerAgent('agent-worker', ['generate']);
    $token = $reg->json('token');

    $response = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/agent/tasks/claim');

    $response->assertStatus(200)
        ->assertJsonPath('task.id', $task->id)
        ->assertJsonPath('task.status', AgentTaskStatus::Assigned->value);
});

test('no double-claim: second agent claim returns null when task already claimed', function () {
    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    $queue = app(TaskQueue::class);
    $queue->enqueue($worksheet, AgentTaskType::Generate, ['generate'], 10);

    $agent1Reg = registerAgent('agent-1', ['generate']);
    $agent2Reg = registerAgent('agent-2', ['generate']);

    $claim1 = $this->withHeader('Authorization', 'Bearer '.$agent1Reg->json('token'))
        ->postJson('/api/agent/tasks/claim');
    $claim1->assertStatus(200)->assertJsonPath('task.status', 'assigned');

    $claim2 = $this->withHeader('Authorization', 'Bearer '.$agent2Reg->json('token'))
        ->postJson('/api/agent/tasks/claim');
    $claim2->assertStatus(200)->assertJson(['task' => null]);
});

test('start marks task running', function () {
    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    $queue = app(TaskQueue::class);
    $task = $queue->enqueue($worksheet, AgentTaskType::Generate, ['generate']);

    $reg = registerAgent('agent-starter', ['generate']);
    $token = $reg->json('token');

    $claimed = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/agent/tasks/claim');
    $taskId = $claimed->json('task.id');

    $started = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson("/api/agent/tasks/{$taskId}/start");

    $started->assertStatus(200)
        ->assertJsonPath('task.status', AgentTaskStatus::Running->value);
});

test('result with completed status marks task completed and dispatches RefreshWorksheetStatisticsJob', function () {
    Queue::fake();

    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    $queue = app(TaskQueue::class);
    $queue->enqueue($worksheet, AgentTaskType::Generate, ['generate']);

    $reg = registerAgent('agent-completer', ['generate']);
    $token = $reg->json('token');

    $claimed = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/agent/tasks/claim');
    $taskId = $claimed->json('task.id');

    $response = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson("/api/agent/tasks/{$taskId}/result", [
            'status' => 'completed',
            'result_summary' => ['questions_generated' => 15],
        ]);

    $response->assertStatus(200)
        ->assertJsonPath('task.status', AgentTaskStatus::Completed->value);

    Queue::assertPushed(RefreshWorksheetStatisticsJob::class, function ($job) use ($worksheet) {
        return $job->worksheet->id === $worksheet->id;
    });
});

test('register accepts structured capabilities payload from python daemon and matches tasks correctly', function () {
    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    $queue = app(TaskQueue::class);
    $queue->enqueue($worksheet, AgentTaskType::Validate, ['validate']);

    $registry = app(AgentRegistry::class);
    $agent = $registry->createPending('macbook-python-daemon');
    $code = $registry->issueEnrollmentCode($agent);

    $response = $this->postJson('/api/agent/register', [
        'code' => $code,
        'capabilities' => [
            'hardware' => ['chip' => 'M1 Max', 'ram_gb' => 64],
            'runtime' => ['workers' => 1],
            'tasks' => ['validate' => 'gemma4:31b-mxfp8', 'map' => 'gemma4:31b-mxfp8'],
            'unavailable' => [],
        ],
        'agent_version' => '1.3.0',
        'protocol_version' => 1,
        'platform' => 'macos-arm64',
    ]);

    $response->assertStatus(200)->assertJsonStructure(['token', 'policy']);
    $token = $response->json('token');

    $agent->refresh();
    expect($agent->getTaskCapabilities())->toBe(['validate', 'map']);

    $claimed = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/agent/tasks/claim');

    $claimed->assertStatus(200)
        ->assertJsonPath('task.type', AgentTaskType::Validate->value);
});

test('task events endpoint records real-time progress events from executing agent', function () {
    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    $queue = app(TaskQueue::class);
    $task = $queue->enqueue($worksheet, AgentTaskType::Generate, ['generate']);

    $reg = registerAgent('agent-events-logger', ['generate']);
    $token = $reg->json('token');

    $response = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson("/api/agent/tasks/{$task->id}/events", [
            'events' => [
                ['type' => 'progress', 'percentage' => 45, 'stage' => 'generating_questions'],
                ['type' => 'llm_call', 'tokens' => 120],
            ],
        ]);

    $response->assertStatus(200)->assertJson(['status' => 'ok']);

    $task->refresh();
    expect($task->result_summary['events'])->toHaveCount(2)
        ->and($task->result_summary['last_event_at'])->not->toBeNull();
});
