<?php

use App\Jobs\ExpireUnpaidOrdersJob;
use App\Jobs\Scheduler\AssignTasksJob;
use App\Services\Scheduler\AgentRegistry;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(new ExpireUnpaidOrdersJob)->everyFiveMinutes();

// Content Agent scheduler: match pending tasks to online agents by capability.
Schedule::job(new AssignTasksJob)->everyMinute();

// Mark agents offline once they stop heartbeating, and release any task
// stuck on them back to pending so another agent can pick it up.
Schedule::call(fn () => app(AgentRegistry::class)->markOfflineInactiveAgents())->everyMinute();
