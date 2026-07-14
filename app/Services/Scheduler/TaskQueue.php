<?php

namespace App\Services\Scheduler;

use App\Enums\AgentStatus;
use App\Enums\AgentTaskStatus;
use App\Enums\AgentTaskType;
use App\Enums\ScanLevel;
use App\Enums\ScanStatus;
use App\Jobs\Inventory\RefreshWorksheetStatisticsJob;
use App\Models\Agent;
use App\Models\AgentTask;
use App\Models\CourseScan;
use App\Models\Worksheet;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TaskQueue
{
    /**
     * Enqueue a new agent task.
     *
     * @param  array<int, string>  $requiredCapabilities
     * @param  array<string, mixed>  $payload
     */
    public function enqueue(
        Worksheet $worksheet,
        AgentTaskType $type,
        array $requiredCapabilities = [],
        int $priority = 0,
        array $payload = []
    ): AgentTask {
        return AgentTask::create([
            'worksheet_id' => $worksheet->id,
            'type' => $type,
            'status' => AgentTaskStatus::Pending,
            'priority' => $priority,
            'required_capabilities' => $requiredCapabilities,
            'payload' => $payload,
        ]);
    }

    /**
     * Atomically claim the highest priority pending task matching agent capabilities.
     */
    public function claim(Agent $agent): ?AgentTask
    {
        return DB::transaction(function () use ($agent) {
            $alreadyAssigned = AgentTask::where('agent_id', $agent->id)
                ->where('status', AgentTaskStatus::Assigned->value)
                ->orderByDesc('priority')
                ->orderBy('id')
                ->first();

            if ($alreadyAssigned) {
                return $alreadyAssigned;
            }

            $tasks = AgentTask::where('status', AgentTaskStatus::Pending->value)
                ->orderByDesc('priority')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $agentCapabilities = $agent->getTaskCapabilities();
            $matchedTask = null;

            foreach ($tasks as $task) {
                $required = $task->required_capabilities ?? [];
                if (empty($required) || count(array_diff($required, $agentCapabilities)) === 0) {
                    $matchedTask = $task;
                    break;
                }
            }

            if (! $matchedTask) {
                return null;
            }

            $matchedTask->update([
                'agent_id' => $agent->id,
                'status' => AgentTaskStatus::Assigned,
                'assigned_at' => now(),
                'attempt_count' => $matchedTask->attempt_count + 1,
            ]);

            $agent->update([
                'status' => AgentStatus::Busy,
                'last_seen_at' => now(),
            ]);

            return $matchedTask;
        });
    }

    /**
     * Mark an assigned task as running.
     */
    public function start(AgentTask $task, Agent $agent): AgentTask
    {
        $this->ensureTaskAssignedToAgent($task, $agent);

        $task->update([
            'status' => AgentTaskStatus::Running,
            'started_at' => now(),
        ]);

        $agent->update([
            'status' => AgentStatus::Busy,
            'last_seen_at' => now(),
        ]);

        return $task;
    }

    /**
     * Complete an agent task and asynchronously enqueue RefreshWorksheetStatisticsJob.
     *
     * @param  array<string, mixed>  $resultSummary
     */
    public function complete(AgentTask $task, Agent $agent, array $resultSummary = []): AgentTask
    {
        $this->ensureTaskAssignedToAgent($task, $agent);

        $task->update([
            'status' => AgentTaskStatus::Completed,
            'completed_at' => now(),
            'result_summary' => $resultSummary,
        ]);

        $agent->update([
            'status' => AgentStatus::Online,
            'last_seen_at' => now(),
        ]);

        $task->loadMissing('worksheet');
        if ($task->worksheet) {
            $scan = CourseScan::create([
                'inventory_course_id' => $task->worksheet->inventory_course_id,
                'level' => ScanLevel::Statistics,
                'status' => ScanStatus::Queued,
            ]);

            RefreshWorksheetStatisticsJob::dispatch($task->worksheet, $scan);
        }

        return $task;
    }

    /**
     * Record task failure; retry if under max attempts or mark permanently failed.
     */
    public function fail(AgentTask $task, Agent $agent, string $errorMessage): AgentTask
    {
        $this->ensureTaskAssignedToAgent($task, $agent);

        $agent->update([
            'status' => AgentStatus::Online,
            'last_seen_at' => now(),
        ]);

        if ($task->attempt_count < $task->max_attempts) {
            $task->update([
                'status' => AgentTaskStatus::Pending,
                'agent_id' => null,
                'error' => $errorMessage,
            ]);
        } else {
            $task->update([
                'status' => AgentTaskStatus::Failed,
                'error' => $errorMessage,
                'completed_at' => now(),
            ]);
        }

        return $task;
    }

    private function ensureTaskAssignedToAgent(AgentTask $task, Agent $agent): void
    {
        if ((int) $task->agent_id !== (int) $agent->id) {
            throw new InvalidArgumentException('Task is not assigned to the specified agent.');
        }
    }
}
