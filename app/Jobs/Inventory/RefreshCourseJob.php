<?php

namespace App\Jobs\Inventory;

use App\Enums\InventoryCourseStatus;
use App\Enums\ScanLevel;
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
    ) {}

    /**
     * Run Level 2 (worksheet scan) then Level 3 (statistics) for one course.
     *
     * Each level gets its own CourseScan audit row so a failure in either stage is
     * traceable. The course's status only becomes Scanned once both stages succeed;
     * a failure in either stage sets it to Error rather than leaving a stale value.
     *
     * @return array{worksheets: int, questionCount: int, snapshot_path: string}
     */
    public function handle(
        WorksheetScanService $worksheetScan,
        WorksheetStatisticsService $statistics,
        SnapshotService $snapshot,
    ): array {
        $course = $this->course;

        $course->status = InventoryCourseStatus::Scanning;
        $course->save();

        $scanResult = $this->runStage(
            $course,
            ScanLevel::Worksheet,
            fn (): array => $worksheetScan->scan($course),
        );

        ['snapshot_path' => $snapshotPath] = $this->runStage(
            $course,
            ScanLevel::Statistics,
            function () use ($statistics, $snapshot, $course): array {
                $statistics->computeAll($course);

                return ['snapshot_path' => $snapshot->export($course)];
            },
        );

        $course->status = InventoryCourseStatus::Scanned;
        $course->last_course_scan_at = now();
        $course->last_stats_scan_at = now();
        $course->save();

        return array_merge($scanResult, ['snapshot_path' => $snapshotPath]);
    }

    /**
     * Run one scan stage under a CourseScan audit row, marking the course Error
     * and re-throwing on failure so the queue's failure handling still applies.
     */
    private function runStage(InventoryCourse $course, ScanLevel $level, callable $stage): mixed
    {
        $scan = new CourseScan;
        $scan->inventory_course_id = $course->id;
        $scan->level = $level;
        $scan->status = ScanStatus::Running;
        $scan->started_at = now();
        $scan->save();

        try {
            $result = $stage();

            $scan->status = ScanStatus::Completed;
            $scan->finished_at = now();
            $scan->save();

            return $result;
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
