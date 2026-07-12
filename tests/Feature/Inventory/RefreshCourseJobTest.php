<?php

use App\Enums\InventoryCourseStatus;
use App\Enums\ScanStatus;
use App\Jobs\Inventory\RefreshCourseJob;
use App\Models\CourseScan;
use App\Models\InventoryCourse;
use App\Models\InventoryVendor;
use App\Models\Worksheet;
use App\Models\WorksheetStatistic;
use App\Services\GoogleSheetsService;
use App\Services\Inventory\SnapshotService;
use App\Services\Inventory\WorksheetScanService;
use App\Services\Inventory\WorksheetStatisticsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Storage::fake('local');
});

test('refresh course job scans worksheets, computes stats, and marks the course scanned', function () {
    $vendor = refreshCourseJobVendor();
    $course = refreshCourseJobCourse($vendor, 'sheet-1');

    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('getWorksheetMetadata')
            ->with('sheet-1')
            ->andReturn([
                ['title' => 'Questions', 'gid' => '1', 'rowCount' => 10],
            ]);

        $mock->shouldReceive('readTab')
            ->with('sheet-1', 'Questions')
            ->andReturn([
                ['production_ready', 'topic_concept_name'],
                ['Yes', 'Domain 1.1'],
            ]);
    });

    $scan = CourseScan::factory()->create(['inventory_course_id' => $course->id]);

    (new RefreshCourseJob($course, $scan))->handle(
        app(WorksheetScanService::class),
        app(WorksheetStatisticsService::class),
        app(SnapshotService::class),
    );

    $course->refresh();
    expect($course->status)->toBe(InventoryCourseStatus::Scanned)
        ->and($course->last_course_scan_at)->not->toBeNull()
        ->and($course->last_stats_scan_at)->not->toBeNull();

    $worksheet = Worksheet::where('inventory_course_id', $course->id)->first();
    expect($worksheet)->not->toBeNull();

    $statistic = WorksheetStatistic::where('worksheet_id', $worksheet->id)->first();
    expect($statistic)->not->toBeNull()
        ->and($statistic->ready)->toBe(1);

    expect(CourseScan::count())->toBe(1);
    $freshScan = $scan->fresh();
    expect($freshScan->status)->toBe(ScanStatus::Completed)
        ->and($freshScan->progress)->toBe(100)
        ->and($freshScan->stats)->toBeArray();
});

test('refresh course job marks the course Error and records a failed scan when Level 2 throws', function () {
    $vendor = refreshCourseJobVendor();
    $course = refreshCourseJobCourse($vendor, 'sheet-2');

    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('getWorksheetMetadata')
            ->with('sheet-2')
            ->andThrow(new RuntimeException('Drive API error'));
    });

    $scan = CourseScan::factory()->create(['inventory_course_id' => $course->id]);

    try {
        (new RefreshCourseJob($course, $scan))->handle(
            app(WorksheetScanService::class),
            app(WorksheetStatisticsService::class),
            app(SnapshotService::class),
        );
    } catch (RuntimeException) {
        // expected — the job re-throws after recording the failure
    }

    $course->refresh();
    expect($course->status)->toBe(InventoryCourseStatus::Error);

    expect(CourseScan::count())->toBe(1);
    $failedScan = $scan->fresh();
    expect($failedScan->status)->toBe(ScanStatus::Failed)
        ->and($failedScan->progress)->toBe(0)
        ->and($failedScan->error)->toContain('Drive API error');
});

test('refresh course job marks the course Error when Level 3 statistics computation throws', function () {
    $vendor = refreshCourseJobVendor();
    $course = refreshCourseJobCourse($vendor, 'sheet-3');

    $callCount = 0;

    $this->mock(GoogleSheetsService::class, function ($mock) use (&$callCount) {
        $mock->shouldReceive('getWorksheetMetadata')
            ->with('sheet-3')
            ->andReturn([
                ['title' => 'Questions', 'gid' => '1', 'rowCount' => 10],
            ]);

        $mock->shouldReceive('readTab')
            ->with('sheet-3', 'Questions')
            ->andReturnUsing(function () use (&$callCount) {
                $callCount++;
                if ($callCount === 1) {
                    return [['production_ready', 'topic_concept_name']];
                }

                throw new RuntimeException('Sheets read failed');
            });
    });

    $scan = CourseScan::factory()->create(['inventory_course_id' => $course->id]);

    try {
        (new RefreshCourseJob($course, $scan))->handle(
            app(WorksheetScanService::class),
            app(WorksheetStatisticsService::class),
            app(SnapshotService::class),
        );
    } catch (RuntimeException) {
        // expected
    }

    $course->refresh();
    expect($course->status)->toBe(InventoryCourseStatus::Error);

    expect(CourseScan::count())->toBe(1);
    $failedScan = $scan->fresh();
    expect($failedScan->status)->toBe(ScanStatus::Failed)
        ->and($failedScan->progress)->toBe(50)
        ->and($failedScan->error)->toContain('Sheets read failed');
});

function refreshCourseJobVendor(): InventoryVendor
{
    $vendor = new InventoryVendor;
    $vendor->name = 'Test Vendor';
    $vendor->code = strtoupper(fake()->unique()->lexify('??????'));
    $vendor->slug = 'vendor-'.fake()->unique()->numberBetween(1, 1000000);
    $vendor->drive_folder_id = fake()->uuid();
    $vendor->is_active = true;
    $vendor->save();

    return $vendor;
}

function refreshCourseJobCourse(InventoryVendor $vendor, string $spreadsheetId): InventoryCourse
{
    $course = new InventoryCourse;
    $course->inventory_vendor_id = $vendor->id;
    $course->name = 'Test Course';
    $course->code = strtoupper(fake()->unique()->lexify('????????'));
    $course->slug = 'course-'.fake()->unique()->numberBetween(1, 1000000);
    $course->spreadsheet_id = $spreadsheetId;
    $course->drive_folder_id = $vendor->drive_folder_id;
    $course->is_active = true;
    $course->status = InventoryCourseStatus::Discovered;
    $course->save();

    return $course;
}
