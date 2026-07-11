<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Enums\AgentTaskStatus;
use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\AgentTask;
use Inertia\Inertia;
use Inertia\Response;

class AgentsController extends Controller
{
    public function index(): Response
    {
        $agents = Agent::orderBy('name')->get()->map(fn (Agent $agent) => [
            'id' => $agent->id,
            'name' => $agent->name,
            'status' => $agent->status->value,
            'capabilities' => $agent->capabilities ?? [],
            'last_seen_at' => $agent->last_seen_at,
        ]);

        $pendingTasks = AgentTask::with(['worksheet.course.vendor'])
            ->where('status', AgentTaskStatus::Pending->value)
            ->orderByDesc('priority')
            ->orderBy('id')
            ->get()
            ->map(fn (AgentTask $task) => [
                'id' => $task->id,
                'type' => $task->type->value,
                'priority' => $task->priority,
                'required_capabilities' => $task->required_capabilities ?? [],
                'attempt_count' => $task->attempt_count,
                'max_attempts' => $task->max_attempts,
                'created_at' => $task->created_at,
                'worksheet' => $task->worksheet ? [
                    'id' => $task->worksheet->id,
                    'title' => $task->worksheet->title,
                    'course' => $task->worksheet->course ? [
                        'name' => $task->worksheet->course->name,
                        'vendor' => $task->worksheet->course->vendor?->name,
                    ] : null,
                ] : null,
            ]);

        return Inertia::render('Admin/Inventory/Agents', [
            'agents' => $agents,
            'pending_tasks' => $pendingTasks,
        ]);
    }
}
