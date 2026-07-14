<?php

namespace App\Services\Scheduler;

use App\Enums\AgentStatus;
use App\Enums\AgentTaskStatus;
use App\Events\Scheduler\TaskAvailableEvent;
use App\Models\Agent;
use App\Models\AgentTask;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AssignmentService
{
    /**
     * Manually assign an agent task to an agent.
     */
    public function assignToAgent(AgentTask $task, Agent $agent): AgentTask
    {
        if (in_array($task->status, [AgentTaskStatus::Completed, AgentTaskStatus::Failed, AgentTaskStatus::Cancelled], true)) {
            throw new InvalidArgumentException('Cannot assign a task that is already completed, failed, or cancelled.');
        }

        $task->update([
            'agent_id' => $agent->id,
            'status' => AgentTaskStatus::Assigned,
            'assigned_at' => now(),
            'attempt_count' => $task->attempt_count + 1,
        ]);

        $agent->update([
            'status' => AgentStatus::Busy,
        ]);

        TaskAvailableEvent::dispatch($agent->id, $task->id);

        return $task;
    }

    /**
     * Automatically assign pending tasks to online agents matching required capabilities.
     */
    public function autoAssignPendingTasks(): int
    {
        $onlineAgents = Agent::where('status', AgentStatus::Online->value)
            ->orderBy('id')
            ->get();

        $assignedCount = 0;

        foreach ($onlineAgents as $agent) {
            $hasActiveTask = AgentTask::where('agent_id', $agent->id)
                ->whereIn('status', [AgentTaskStatus::Assigned->value, AgentTaskStatus::Running->value])
                ->exists();

            if ($hasActiveTask) {
                continue;
            }

            $matched = DB::transaction(function () use ($agent) {
                $tasks = AgentTask::where('status', AgentTaskStatus::Pending->value)
                    ->orderByDesc('priority')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $agentCapabilities = $agent->getTaskCapabilities();

                foreach ($tasks as $task) {
                    $required = $task->required_capabilities ?? [];
                    if (empty($required) || count(array_diff($required, $agentCapabilities)) === 0) {
                        $this->assignToAgent($task, $agent);

                        return true;
                    }
                }

                return false;
            });

            if ($matched) {
                $assignedCount++;
            }
        }

        return $assignedCount;
    }
}
