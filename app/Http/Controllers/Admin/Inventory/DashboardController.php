<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Enums\AgentStatus;
use App\Enums\AgentTaskStatus;
use App\Enums\ScanLevel;
use App\Enums\ScanStatus;
use App\Http\Controllers\Controller;
use App\Jobs\Inventory\RefreshInventoryJob;
use App\Models\Agent;
use App\Models\AgentTask;
use App\Models\CourseScan;
use App\Models\InventoryCourse;
use App\Models\InventoryVendor;
use App\Models\WorksheetStatistic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Process;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $activeCourseIds = InventoryCourse::where('is_active', true)->pluck('id');

        $coursesCount = $activeCourseIds->count();

        $productionReadyCount = (int) WorksheetStatistic::whereHas(
            'worksheet',
            fn ($q) => $q->whereIn('inventory_course_id', $activeCourseIds)
        )->sum('ready');

        $needsRegenerationCount = (int) WorksheetStatistic::whereHas(
            'worksheet',
            fn ($q) => $q->whereIn('inventory_course_id', $activeCourseIds)
        )->sum('needs_regeneration');

        $needsValidationCount = (int) WorksheetStatistic::whereHas(
            'worksheet',
            fn ($q) => $q->whereIn('inventory_course_id', $activeCourseIds)
        )->sum('needs_validation');

        $needsMappingCount = (int) WorksheetStatistic::whereHas(
            'worksheet',
            fn ($q) => $q->whereIn('inventory_course_id', $activeCourseIds)
        )->sum('needs_mapping');

        $needsAttentionCount = $needsRegenerationCount + $needsValidationCount + $needsMappingCount;

        $lastInventoryScanAt = InventoryVendor::max('last_inventory_scan_at');
        $lastCourseScanAt = InventoryCourse::where('is_active', true)->max('last_course_scan_at');

        $recentScans = CourseScan::with(['inventoryCourse.vendor'])
            ->orderByDesc('started_at')
            ->orderByDesc('id')
            ->limit(10)
            ->get()
            ->map(fn (CourseScan $scan) => [
                'id' => $scan->id,
                'level' => $scan->level,
                'status' => $scan->status,
                'error' => $scan->error,
                'started_at' => $scan->started_at,
                'finished_at' => $scan->finished_at,
                'course' => $scan->inventoryCourse ? [
                    'name' => $scan->inventoryCourse->name,
                    'code' => $scan->inventoryCourse->code,
                    'vendor' => $scan->inventoryCourse->vendor ? [
                        'name' => $scan->inventoryCourse->vendor->name,
                    ] : null,
                ] : null,
            ]);

        return Inertia::render('admin/Inventory/Dashboard', [
            'metrics' => [
                'courses_count' => $coursesCount,
                'production_ready_count' => $productionReadyCount,
                'needs_attention_count' => $needsAttentionCount,
                'needs_regeneration_count' => $needsRegenerationCount,
                'needs_validation_count' => $needsValidationCount,
                'needs_mapping_count' => $needsMappingCount,
                'last_inventory_scan_at' => $lastInventoryScanAt,
                'last_course_scan_at' => $lastCourseScanAt,
                'agents_online_count' => Agent::whereIn('status', [AgentStatus::Online->value, AgentStatus::Busy->value])
                    ->where('last_seen_at', '>=', now()->subSeconds(120))
                    ->count(),
                'pending_tasks_count' => AgentTask::where('status', AgentTaskStatus::Pending->value)->count(),
            ],
            'recent_scans' => $recentScans,
        ]);
    }

    public function refresh(Request $request): JsonResponse
    {
        $scan = CourseScan::create([
            'level' => ScanLevel::Inventory,
            'status' => ScanStatus::Queued,
        ]);

        if (config('queue.default') === 'sync') {
            RefreshInventoryJob::dispatchAfterResponse($scan);
        } else {
            RefreshInventoryJob::dispatch($scan);
            if (app()->environment('local') && config('queue.default') === 'database') {
                Process::path(base_path())->start('php artisan queue:work --stop-when-empty');
            }
        }

        return response()->json([
            'message' => 'Inventory refresh dispatched.',
            'scanId' => $scan->id,
        ]);
    }
}
