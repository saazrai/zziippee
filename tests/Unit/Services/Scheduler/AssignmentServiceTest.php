<?php

use App\Enums\AgentStatus;
use App\Enums\AgentTaskStatus;
use App\Enums\AgentTaskType;
use App\Enums\WorksheetType;
use App\Events\Scheduler\TaskAvailableEvent;
use App\Models\Agent;
use App\Models\AgentTask;
use App\Models\InventoryCourse;
use App\Models\Worksheet;
use App\Services\Scheduler\AssignmentService;
use Illuminate\Support\Facades\Event;

test('assignToAgent assigns task to agent and dispatches TaskAvailableEvent nudge', function () {
    Event::fake([TaskAvailableEvent::class]);

    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create([
        'inventory_course_id' => $course->id,
        'type' => WorksheetType::Question,
    ]);

    $task = AgentTask::create([
        'worksheet_id' => $worksheet->id,
        'type' => AgentTaskType::Generate,
        'status' => AgentTaskStatus::Pending,
        'priority' => 5,
    ]);

    $agent = Agent::create([
        'name' => 'agent-assign-01',
        'api_token_hash' => hash('sha256', 'token-1'),
        'status' => AgentStatus::Online,
        'capabilities' => ['generate'],
    ]);

    $service = new AssignmentService;
    $assigned = $service->assignToAgent($task, $agent);

    expect($assigned->status)->toBe(AgentTaskStatus::Assigned)
        ->and($assigned->agent_id)->toBe($agent->id)
        ->and($agent->fresh()->status)->toBe(AgentStatus::Busy);

    Event::assertDispatched(TaskAvailableEvent::class, function ($event) use ($agent, $task) {
        return $event->agentId === $agent->id && $event->taskId === $task->id;
    });
});

test('autoAssignPendingTasks matches capabilities and assigns pending tasks to online agents', function () {
    Event::fake([TaskAvailableEvent::class]);

    $course = InventoryCourse::factory()->create();
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    $gpuTask = AgentTask::create([
        'worksheet_id' => $worksheet->id,
        'type' => AgentTaskType::Generate,
        'status' => AgentTaskStatus::Pending,
        'priority' => 10,
        'required_capabilities' => ['generate', 'gpu'],
    ]);

    $cpuTask = AgentTask::create([
        'worksheet_id' => $worksheet->id,
        'type' => AgentTaskType::Validate,
        'status' => AgentTaskStatus::Pending,
        'priority' => 5,
        'required_capabilities' => ['validate'],
    ]);

    $cpuAgent = Agent::create([
        'name' => 'cpu-agent',
        'api_token_hash' => hash('sha256', 'token-cpu'),
        'status' => AgentStatus::Online,
        'capabilities' => ['validate'],
    ]);

    $service = new AssignmentService;
    $count = $service->autoAssignPendingTasks();

    expect($count)->toBe(1)
        ->and($gpuTask->fresh()->status)->toBe(AgentTaskStatus::Pending)
        ->and($cpuTask->fresh()->status)->toBe(AgentTaskStatus::Assigned)
        ->and($cpuTask->fresh()->agent_id)->toBe($cpuAgent->id);
});

test('autoAssignPendingTasks respects one active task per agent', function () {
    Event::fake([TaskAvailableEvent::class]);

    $course = InventoryCourse::factory()->create();
    $ws1 = Worksheet::factory()->create(['inventory_course_id' => $course->id]);
    $ws2 = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    AgentTask::create([
        'worksheet_id' => $ws1->id,
        'type' => AgentTaskType::Generate,
        'status' => AgentTaskStatus::Pending,
        'priority' => 10,
    ]);
    AgentTask::create([
        'worksheet_id' => $ws2->id,
        'type' => AgentTaskType::Generate,
        'status' => AgentTaskStatus::Pending,
        'priority' => 5,
    ]);

    $agent = Agent::create([
        'name' => 'single-agent',
        'api_token_hash' => hash('sha256', 'token-single'),
        'status' => AgentStatus::Online,
        'capabilities' => ['generate'],
    ]);

    $service = new AssignmentService;
    $count = $service->autoAssignPendingTasks();

    expect($count)->toBe(1)
        ->and(AgentTask::where('status', AgentTaskStatus::Assigned->value)->count())->toBe(1)
        ->and(AgentTask::where('status', AgentTaskStatus::Pending->value)->count())->toBe(1);
});
