<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Enums\AgentTaskType;
use App\Enums\ScanLevel;
use App\Enums\ScanStatus;
use App\Enums\WorksheetType;
use App\Http\Controllers\Controller;
use App\Jobs\Inventory\RefreshCourseJob;
use App\Jobs\Inventory\RefreshWorksheetStatisticsJob;
use App\Models\Agent;
use App\Models\AgentTask;
use App\Models\Course;
use App\Models\CourseScan;
use App\Models\InventoryCourse;
use App\Models\Worksheet;
use App\Services\Inventory\WorksheetImportService;
use App\Services\Scheduler\AssignmentService;
use App\Services\Scheduler\TaskQueue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Process;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class CourseController extends Controller
{
    public function index(Request $request): Response
    {
        $query = InventoryCourse::with(['vendor', 'catalogCourse', 'worksheets.statistic']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                    ->orWhere('code', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('vendor_id')) {
            $query->where('inventory_vendor_id', $request->input('vendor_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $courses = $query->orderBy('name')->paginate(20)->through(function (InventoryCourse $course) {
            $questionWorksheets = $course->worksheets->where('type', WorksheetType::Question);
            $totalRows = $questionWorksheets->sum(fn ($w) => $w->statistic ? $w->statistic->rows : 0);
            $totalImportable = $questionWorksheets->sum(fn ($w) => $w->statistic ? $w->statistic->importable : 0);
            $progress = $totalRows > 0 ? round(($totalImportable / $totalRows) * 100, 2) : 0;

            return [
                'id' => $course->id,
                'name' => $course->name,
                'code' => $course->code,
                'slug' => $course->slug,
                'spreadsheet_id' => $course->spreadsheet_id,
                'is_active' => $course->is_active,
                'status' => $course->status,
                'last_course_scan_at' => $course->last_course_scan_at,
                'last_worksheet_scan_at' => $course->last_worksheet_scan_at,
                'last_stats_scan_at' => $course->last_stats_scan_at,
                'progress' => $progress,
                'vendor' => $course->vendor ? [
                    'id' => $course->vendor->id,
                    'name' => $course->vendor->name,
                    'code' => $course->vendor->code,
                ] : null,
                'catalog_course' => $course->catalogCourse ? [
                    'id' => $course->catalogCourse->id,
                    'name' => $course->catalogCourse->name,
                ] : null,
                'assigned_agent' => null,
            ];
        });

        return Inertia::render('Admin/Inventory/Courses', [
            'courses' => $courses,
            'filters' => $request->only(['search', 'vendor_id', 'status']),
        ]);
    }

    public function show(InventoryCourse $course): Response
    {
        $course->load(['vendor', 'catalogCourse', 'worksheets.statistic']);

        $ontologySummary = [
            'domains' => 0,
            'objectives' => 0,
            'topics' => 0,
            'concepts' => 0,
            'supporting_tasks' => 0,
            'exam_blueprint' => 0,
        ];

        foreach ($course->worksheets->where('type', WorksheetType::Ontology) as $ws) {
            if ($ws->ontology_kind) {
                $key = $ws->ontology_kind->value;
                if (isset($ontologySummary[$key])) {
                    $ontologySummary[$key] += $ws->row_count;
                }
            }
        }

        $questionWorksheets = $course->worksheets
            ->where('type', WorksheetType::Question)
            ->map(function (Worksheet $ws) use ($course) {
                $stat = $ws->statistic;
                $rows = (int) ($stat ? $stat->rows : 0);
                $mapped = (int) ($stat ? $stat->mapped : 0);
                $ready = (int) ($stat ? $stat->ready : 0);
                $importable = (int) ($stat ? $stat->importable : 0);
                $needsMapping = (int) ($stat ? $stat->needs_mapping : 0);
                $needsValidation = (int) ($stat ? $stat->needs_validation : 0);
                $needsRegeneration = (int) ($stat ? $stat->needs_regeneration : 0);
                $progress = (float) ($stat ? $stat->progress : 0.0);

                return [
                    'id' => $ws->id,
                    'title' => $ws->title,
                    'gid' => $ws->gid,
                    'row_count' => $ws->row_count,
                    'last_scanned_at' => $ws->last_scanned_at,
                    'statistics' => [
                        'rows' => $rows,
                        'mapped' => $mapped,
                        'ready' => $ready,
                        'importable' => $importable,
                        'needs_mapping' => $needsMapping,
                        'needs_validation' => $needsValidation,
                        'needs_regeneration' => $needsRegeneration,
                        'progress' => $progress,
                    ],
                    // Generate has no canonical "nothing to do" state (it produces new
                    // rows regardless of current stats), so it's always offered. Validate
                    // and Regenerate ARE tied to canonical row states and must only show
                    // when there's something in that state to act on.
                    'can_generate' => true,
                    'can_validate' => $needsValidation > 0,
                    'can_regenerate' => $needsRegeneration > 0,
                    'can_import' => $importable > 0,
                    'google_sheet_url' => "https://docs.google.com/spreadsheets/d/{$course->spreadsheet_id}/edit".($ws->gid ? "#gid={$ws->gid}" : ''),
                ];
            })->values();

        $worksheetIds = $course->worksheets->pluck('id');
        $agentTasks = \App\Models\AgentTask::with(['agent:id,name', 'worksheet:id,title'])
            ->whereIn('worksheet_id', $worksheetIds)
            ->latest()
            ->take(15)
            ->get()
            ->map(fn (\App\Models\AgentTask $t) => [
                'id' => $t->id,
                'worksheet_title' => $t->worksheet?->title ?? 'Unknown Worksheet',
                'type' => $t->type->value,
                'status' => $t->status->value,
                'agent_name' => $t->agent?->name ?? 'Pending Assignment',
                'attempt_count' => $t->attempt_count,
                'max_attempts' => $t->max_attempts,
                'events' => $t->result_summary['events'] ?? [],
                'error' => $t->error,
                'created_at' => $t->created_at?->toDateTimeString(),
                'started_at' => $t->started_at?->toDateTimeString(),
                'completed_at' => $t->completed_at?->toDateTimeString(),
            ]);

        return Inertia::render('Admin/Inventory/CourseDetail', [
            'course' => [
                'id' => $course->id,
                'name' => $course->name,
                'code' => $course->code,
                'slug' => $course->slug,
                'spreadsheet_id' => $course->spreadsheet_id,
                'is_active' => $course->is_active,
                'status' => $course->status,
                'last_course_scan_at' => $course->last_course_scan_at,
                'last_worksheet_scan_at' => $course->last_worksheet_scan_at,
                'last_stats_scan_at' => $course->last_stats_scan_at,
                'vendor' => $course->vendor ? [
                    'id' => $course->vendor->id,
                    'name' => $course->vendor->name,
                    'code' => $course->vendor->code,
                ] : null,
                'catalog_course' => $course->catalogCourse ? [
                    'id' => $course->catalogCourse->id,
                    'name' => $course->catalogCourse->name,
                ] : null,
            ],
            'ontology_summary' => $ontologySummary,
            'question_worksheets' => $questionWorksheets,
            'agent_tasks' => $agentTasks,
            'available_catalog_courses' => Course::select('id', 'name', 'code')->orderBy('name')->get(),
        ]);
    }

    public function refresh(Request $request, InventoryCourse $course): JsonResponse
    {
        $scan = CourseScan::create([
            'inventory_course_id' => $course->id,
            'level' => ScanLevel::Worksheet,
            'status' => ScanStatus::Queued,
        ]);

        if (config('queue.default') === 'sync') {
            RefreshCourseJob::dispatchAfterResponse($course, $scan);
        } else {
            RefreshCourseJob::dispatch($course, $scan);
            if (app()->environment('local') && config('queue.default') === 'database') {
                Process::path(base_path())->start('php artisan queue:work --stop-when-empty');
            }
        }

        return response()->json([
            'message' => 'Course scan dispatched.',
            'scanId' => $scan->id,
        ]);
    }

    public function refreshWorksheet(Request $request, Worksheet $worksheet): JsonResponse
    {
        $scan = CourseScan::create([
            'inventory_course_id' => $worksheet->inventory_course_id,
            'level' => ScanLevel::Statistics,
            'status' => ScanStatus::Queued,
        ]);

        if (config('queue.default') === 'sync') {
            RefreshWorksheetStatisticsJob::dispatchAfterResponse($worksheet, $scan);
        } else {
            RefreshWorksheetStatisticsJob::dispatch($worksheet, $scan);
            if (app()->environment('local') && config('queue.default') === 'database') {
                Process::path(base_path())->start('php artisan queue:work --stop-when-empty');
            }
        }

        return response()->json([
            'message' => 'Worksheet scan dispatched.',
            'scanId' => $scan->id,
        ]);
    }

    public function linkCatalogCourse(Request $request, InventoryCourse $course): RedirectResponse
    {
        $validated = $request->validate([
            'catalog_course_id' => ['nullable', 'integer', 'exists:courses,id'],
        ]);

        $course->update([
            'catalog_course_id' => $validated['catalog_course_id'],
        ]);

        return back()->with('success', 'Linked to Catalog Course successfully.');
    }

    public function importWorksheet(
        Request $request,
        Worksheet $worksheet,
        WorksheetImportService $importService
    ): JsonResponse|RedirectResponse {
        $worksheet->loadMissing('course');

        if (! $worksheet->course->catalog_course_id) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Inventory course must be linked to a catalog course before importing.',
                ], 422);
            }

            return back()->with('error', 'Inventory course must be linked to a catalog course before importing.');
        }

        try {
            $importId = $importService->import($worksheet, $request->user());

            if ($request->wantsJson()) {
                return response()->json([
                    'importId' => $importId,
                    'message' => 'Worksheet import queued successfully.',
                ]);
            }

            return back()->with('success', 'Worksheet import queued successfully.');
        } catch (InvalidArgumentException $e) {
            // Expected validation failure (e.g. no data rows) — not worth reporting.
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            // Unexpected failure — report it so it surfaces in logs/monitoring instead
            // of silently disappearing behind a generic flash message.
            report($e);

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Worksheet import failed unexpectedly.',
                ], 500);
            }

            return back()->with('error', 'Worksheet import failed unexpectedly.');
        }
    }

    public function generateWorksheet(Request $request, Worksheet $worksheet, TaskQueue $queue): JsonResponse|RedirectResponse
    {
        $task = $queue->enqueue($worksheet, AgentTaskType::Generate, ['generate']);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Generate task enqueued.',
                'task' => $task,
            ]);
        }

        return back()->with('success', 'Generate task enqueued successfully.');
    }

    public function validateWorksheet(Request $request, Worksheet $worksheet, TaskQueue $queue): JsonResponse|RedirectResponse
    {
        $task = $queue->enqueue($worksheet, AgentTaskType::Validate, ['validate']);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Validate task enqueued.',
                'task' => $task,
            ]);
        }

        return back()->with('success', 'Validate task enqueued successfully.');
    }

    public function regenerateWorksheet(Request $request, Worksheet $worksheet, TaskQueue $queue): JsonResponse|RedirectResponse
    {
        $task = $queue->enqueue($worksheet, AgentTaskType::Regenerate, ['regenerate']);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Regenerate task enqueued.',
                'task' => $task,
            ]);
        }

        return back()->with('success', 'Regenerate task enqueued successfully.');
    }

    public function assignTask(Request $request, AgentTask $task, AssignmentService $assignmentService): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'agent_id' => ['required', 'integer', 'exists:agents,id'],
        ]);

        $agent = Agent::findOrFail($validated['agent_id']);
        $assigned = $assignmentService->assignToAgent($task, $agent);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Task assigned to agent.',
                'task' => $assigned,
            ]);
        }

        return back()->with('success', 'Task assigned to agent successfully.');
    }
}
