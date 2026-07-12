<?php

use App\Enums\AgentStatus;
use App\Enums\AgentTaskStatus;
use App\Enums\AgentTaskType;
use App\Events\Scheduler\TaskAvailableEvent;
use App\Jobs\Scheduler\AssignTasksJob;
use App\Models\Agent;
use App\Models\AgentTask;
use App\Models\InventoryCourse;
use App\Models\Worksheet;
use App\Services\Scheduler\AssignmentService;
use Illuminate\Support\Facades\Event;

test('AssignTasksJob executes auto assignment and dispatches TaskAvailableEvent nudge', function () {
    Event::fake([TaskAvailableEvent::class]);

    $course = InventoryCourse::factory()->create();
    $ws = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    AgentTask::create([
        'worksheet_id' => $ws->id,
        'type' => AgentTaskType::Generate,
        'status' => AgentTaskStatus::Pending,
        'priority' => 10,
    ]);

    $agent = Agent::create([
        'name' => 'job-worker',
        'api_token_hash' => hash('sha256', 'token-job'),
        'status' => AgentStatus::Online,
        'capabilities' => ['generate'],
    ]);

    $job = new AssignTasksJob;
    $job->handle(new AssignmentService);

    expect(AgentTask::where('status', AgentTaskStatus::Assigned->value)->count())->toBe(1)
        ->and($agent->fresh()->status)->toBe(AgentStatus::Busy);

    Event::assertDispatched(TaskAvailableEvent::class);
});
