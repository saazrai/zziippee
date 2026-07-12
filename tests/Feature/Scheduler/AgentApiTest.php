<?php

use App\Enums\AgentStatus;
use App\Enums\AgentTaskStatus;
use App\Enums\AgentTaskType;
use App\Enums\WorksheetType;
use App\Jobs\Inventory\RefreshWorksheetStatisticsJob;
use App\Models\Agent;
use App\Models\InventoryCourse;
use App\Models\Worksheet;
use App\Services\Scheduler\TaskQueue;
use Illuminate\Support\Facades\Queue;
use Illuminate\Testing\TestResponse;

/**
 * Register an agent with the required enrollment secret header, matching how a
 * real Content Agent must authenticate. Returns the raw TestResponse.
 *
 * @param  array<string, mixed>  $extra
 */
function registerAgent(string $name, array $capabilities = [], array $extra = []): TestResponse
{
    return test()->withHeader('X-Agent-Enrollment-Secret', config('services.agent.enrollment_secret'))
        ->postJson('/api/agent/register', array_merge([
            'name' => $name,
            'capabilities' => $capabilities,
        ], $extra));
}

test('register requires a valid enrollment secret', function () {
    $missing = $this->postJson('/api/agent/register', ['name' => 'agent-no-secret']);
    $missing->assertStatus(401);

    $wrong = $this->withHeader('X-Agent-Enrollment-Secret', 'wrong-secret')
        ->postJson('/api/agent/register', ['name' => 'agent-wrong-secret']);
    $wrong->assertStatus(401);

    expect(Agent::count())->toBe(0);
});

test('register creates a new agent and returns plain token', function () {
    $response = registerAgent('agent-test-01', ['generate', 'validate'], ['metadata' => ['os' => 'mac']]);

    $response->assertStatus(201)
        ->assertJsonStructure(['token', 'agent' => ['id', 'name', 'status', 'capabilities', 'metadata']]);

    $agent = Agent::where('name', 'agent-test-01')->firstOrFail();
    expect($agent->status)->toBe(AgentStatus::Online)
        ->and($agent->capabilities)->toBe(['generate', 'validate']);
});

test('register rejects re-registering an existing name without the current token', function () {
    $first = registerAgent('agent-dup', ['generate']);
    $first->assertStatus(201);

    $second = registerAgent('agent-dup', ['generate']);
    $second->assertStatus(409);

    expect(Agent::count())->toBe(1)
        ->and(Agent::first()->api_token_hash)->toBe(hash('sha256', $first->json('token')));
});

test('register rotates the token when the current token is presented for an existing name', function () {
    $first = registerAgent('agent-rotate', ['generate']);
    $firstToken = $first->json('token');

    $second = test()
        ->withHeader('X-Agent-Enrollment-Secret', config('services.agent.enrollment_secret'))
        ->withHeader('Authorization', "Bearer {$firstToken}")
        ->postJson('/api/agent/register', ['name' => 'agent-rotate', 'capabilities' => ['generate', 'validate']]);

    $second->assertStatus(201);

    expect(Agent::count())->toBe(1)
        ->and($second->json('token'))->not->toBe($firstToken)
        ->and(Agent::first()->api_token_hash)->toBe(hash('sha256', $second->json('token')));
});

test('heartbeat requires authentication and updates agent status and last_seen_at', function () {
    $unauthorized = $this->postJson('/api/agent/heartbeat', ['status' => 'busy']);
    $unauthorized->assertStatus(401);

    $registerResponse = registerAgent('agent-test-02');
    $token = $registerResponse->json('token');

    $response = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/agent/heartbeat', [
            'status' => 'busy',
            'capabilities' => ['generate'],
        ]);

    $response->assertStatus(200)
        ->assertJson(['status' => 'busy']);

    $agent = Agent::where('name', 'agent-test-02')->firstOrFail();
    expect($agent->status)->toBe(AgentStatus::Busy)
        ->and($agent->capabilities)->toBe(['generate']);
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
