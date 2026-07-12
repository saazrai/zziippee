<?php

namespace App\Jobs\Inventory;

use App\Enums\InventoryCourseStatus;
use App\Enums\ScanStatus;
use App\Models\CourseScan;
use App\Models\InventoryCourse;
use App\Services\Inventory\SnapshotService;
use App\Services\Inventory\WorksheetScanService;
use App\Services\Inventory\WorksheetStatisticsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class RefreshCourseJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 600;

    public function __construct(
        private readonly InventoryCourse $course,
        private readonly CourseScan $scan,
    ) {}

    /**
     * Run Level 2 (worksheet scan) then Level 3 (statistics) for one course.
     *
     * @return array{worksheets: int, questionCount: int, snapshot_path: string}
     */
    public function handle(
        WorksheetScanService $worksheetScan,
        WorksheetStatisticsService $statistics,
        SnapshotService $snapshot,
    ): array {
        $course = $this->course;
        $scan = $this->scan;

        $course->status = InventoryCourseStatus::Scanning;
        $course->save();

        $scan->status = ScanStatus::Running;
        $scan->stage = 'scanning_worksheets';
        $scan->message = 'Scanning worksheets...';
        $scan->started_at ??= now();
        $scan->progress = 0;
        $scan->save();

        try {
            $scanResult = $worksheetScan->scan($course);

            $scan->stage = 'computing_statistics';
            $scan->message = 'Computing statistics...';
            $scan->progress = 50;
            $scan->save();

            $statistics->computeAll($course);
            $snapshotPath = $snapshot->export($course);

            $scan->status = ScanStatus::Completed;
            $scan->stats = [
                'worksheets' => $scanResult['worksheets'] ?? 0,
                'questionCount' => $scanResult['questionCount'] ?? 0,
            ];
            $scan->progress = 100;
            $scan->finished_at = now();
            $scan->save();

            $course->status = InventoryCourseStatus::Scanned;
            $course->last_course_scan_at = now();
            $course->last_stats_scan_at = now();
            $course->save();

            return array_merge($scanResult, ['snapshot_path' => $snapshotPath]);
        } catch (Throwable $e) {
            $scan->status = ScanStatus::Failed;
            $scan->error = $e->getMessage();
            $scan->finished_at = now();
            $scan->save();

            $course->status = InventoryCourseStatus::Error;
            $course->save();

            throw $e;
        }
    }
}
