<?php

namespace App\Jobs\Scheduler;

use App\Services\Scheduler\AssignmentService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AssignTasksJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(AssignmentService $assignmentService): void
    {
        $assignmentService->autoAssignPendingTasks();
    }
}
