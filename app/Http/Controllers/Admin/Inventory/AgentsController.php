<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Enums\AgentTaskStatus;
use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\AgentTask;
use App\Services\Scheduler\AgentRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
            'metadata' => $agent->metadata ?? null,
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

        $assignedTasks = AgentTask::with(['agent', 'worksheet.course.vendor'])
            ->whereIn('status', [
                AgentTaskStatus::Assigned->value,
                AgentTaskStatus::Running->value,
                AgentTaskStatus::Completed->value,
                AgentTaskStatus::Failed->value,
            ])
            ->orderByDesc('id')
            ->limit(30)
            ->get()
            ->map(fn (AgentTask $task) => [
                'id' => $task->id,
                'type' => $task->type->value,
                'status' => $task->status->value,
                'priority' => $task->priority,
                'agent_name' => $task->agent?->name ?? 'Unknown Agent',
                'agent' => $task->agent ? [
                    'id' => $task->agent->id,
                    'name' => $task->agent->name,
                ] : null,
                'required_capabilities' => $task->required_capabilities ?? [],
                'payload' => $task->payload ?? [],
                'result_summary' => $task->result_summary ?? [],
                'error' => $task->error,
                'attempt_count' => $task->attempt_count,
                'max_attempts' => $task->max_attempts,
                'assigned_at' => $task->assigned_at,
                'started_at' => $task->started_at,
                'completed_at' => $task->completed_at,
                'created_at' => $task->created_at,
                'worksheet_title' => $task->worksheet?->title ?? 'Worksheet',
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
            'assigned_tasks' => $assignedTasks,
        ]);
    }

    public function store(Request $request, AgentRegistry $registry): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:agents,name'],
        ]);

        $agent = $registry->createPending($validated['name']);
        $code = $registry->issueEnrollmentCode($agent);

        return back()
            ->with('success', "Agent '{$agent->name}' created successfully.")
            ->with('enrollment_code', $code);
    }

    public function resetEnrollment(Agent $agent, AgentRegistry $registry): RedirectResponse
    {
        $code = $registry->resetEnrollment($agent);

        return back()
            ->with('success', "Enrollment reset for agent '{$agent->name}'.")
            ->with('enrollment_code', $code);
    }
}
