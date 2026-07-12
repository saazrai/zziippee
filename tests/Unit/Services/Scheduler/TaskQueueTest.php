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

test('enqueue creates pending agent task with priority and required capabilities', function () {
    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create([
        'inventory_course_id' => $course->id,
        'type' => WorksheetType::Question,
    ]);

    $queue = new TaskQueue;
    $task = $queue->enqueue($worksheet, AgentTaskType::Generate, ['generate'], 10, ['batch' => 50]);

    expect($task->status)->toBe(AgentTaskStatus::Pending)
        ->and($task->type)->toBe(AgentTaskType::Generate)
        ->and($task->priority)->toBe(10)
        ->and($task->required_capabilities)->toBe(['generate'])
        ->and($task->payload)->toBe(['batch' => 50]);
});

test('claim claims highest priority task matching agent capabilities', function () {
    $course = InventoryCourse::factory()->create();
    $ws1 = Worksheet::factory()->create(['inventory_course_id' => $course->id]);
    $ws2 = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    $queue = new TaskQueue;
    $lowTask = $queue->enqueue($ws1, AgentTaskType::Generate, ['generate'], 1);
    $highTask = $queue->enqueue($ws2, AgentTaskType::Generate, ['generate'], 10);

    $agent = Agent::create([
        'name' => 'worker-1',
        'api_token_hash' => hash('sha256', 'token-1'),
        'status' => AgentStatus::Online,
        'capabilities' => ['generate', 'validate'],
    ]);

    $claimed = $queue->claim($agent);

    expect($claimed)->not->toBeNull()
        ->and($claimed->id)->toBe($highTask->id)
        ->and($claimed->status)->toBe(AgentTaskStatus::Assigned)
        ->and($claimed->agent_id)->toBe($agent->id)
        ->and($agent->fresh()->status)->toBe(AgentStatus::Busy);
});

test('claim skips tasks requiring capabilities agent lacks', function () {
    $course = InventoryCourse::factory()->create();
    $ws = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    $queue = new TaskQueue;
    $queue->enqueue($ws, AgentTaskType::Generate, ['generate', 'gpu']);

    $agent = Agent::create([
        'name' => 'cpu-worker',
        'api_token_hash' => hash('sha256', 'token-cpu'),
        'status' => AgentStatus::Online,
        'capabilities' => ['generate'],
    ]);

    $claimed = $queue->claim($agent);

    expect($claimed)->toBeNull();
});

test('complete marks task completed and dispatches RefreshWorksheetStatisticsJob', function () {
    Queue::fake();

    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    $queue = new TaskQueue;
    $task = $queue->enqueue($worksheet, AgentTaskType::Generate);

    $agent = Agent::create([
        'name' => 'worker-2',
        'api_token_hash' => hash('sha256', 'token-2'),
        'status' => AgentStatus::Online,
        'capabilities' => [],
    ]);

    $claimed = $queue->claim($agent);
    $queue->complete($claimed, $agent, ['questions_created' => 10]);

    expect($claimed->fresh()->status)->toBe(AgentTaskStatus::Completed)
        ->and($claimed->fresh()->result_summary)->toBe(['questions_created' => 10])
        ->and($agent->fresh()->status)->toBe(AgentStatus::Online);

    Queue::assertPushed(RefreshWorksheetStatisticsJob::class, function ($job) use ($worksheet) {
        return $job->worksheet->id === $worksheet->id;
    });
});

test('fail resets task to pending if under max attempts or marks permanently failed', function () {
    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    $queue = new TaskQueue;
    $task = $queue->enqueue($worksheet, AgentTaskType::Generate);
    $task->update(['max_attempts' => 2]);

    $agent = Agent::create([
        'name' => 'worker-3',
        'api_token_hash' => hash('sha256', 'token-3'),
        'status' => AgentStatus::Online,
        'capabilities' => [],
    ]);

    $claimed1 = $queue->claim($agent);
    $queue->fail($claimed1, $agent, 'First failure');

    expect($claimed1->fresh()->status)->toBe(AgentTaskStatus::Pending)
        ->and($claimed1->fresh()->attempt_count)->toBe(1)
        ->and($claimed1->fresh()->error)->toBe('First failure');

    $claimed2 = $queue->claim($agent);
    $queue->fail($claimed2, $agent, 'Second failure');

    expect($claimed2->fresh()->status)->toBe(AgentTaskStatus::Failed)
        ->and($claimed2->fresh()->attempt_count)->toBe(2)
        ->and($claimed2->fresh()->error)->toBe('Second failure');
});
