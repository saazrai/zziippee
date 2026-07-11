<?php

use App\Enums\InventoryCourseStatus;
use App\Enums\ScanLevel;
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

    (new RefreshCourseJob($course))->handle(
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

    $scans = CourseScan::where('inventory_course_id', $course->id)->get();
    expect($scans->where('level', ScanLevel::Worksheet)->first()->status)->toBe(ScanStatus::Completed)
        ->and($scans->where('level', ScanLevel::Statistics)->first()->status)->toBe(ScanStatus::Completed);
});

test('refresh course job marks the course Error and records a failed scan when Level 2 throws', function () {
    $vendor = refreshCourseJobVendor();
    $course = refreshCourseJobCourse($vendor, 'sheet-2');

    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('getWorksheetMetadata')
            ->with('sheet-2')
            ->andThrow(new RuntimeException('Drive API error'));
    });

    try {
        (new RefreshCourseJob($course))->handle(
            app(WorksheetScanService::class),
            app(WorksheetStatisticsService::class),
            app(SnapshotService::class),
        );
    } catch (RuntimeException) {
        // expected — the job re-throws after recording the failure
    }

    $course->refresh();
    expect($course->status)->toBe(InventoryCourseStatus::Error);

    $failedScan = CourseScan::where('inventory_course_id', $course->id)
        ->where('level', ScanLevel::Worksheet)
        ->where('status', ScanStatus::Failed)
        ->first();

    expect($failedScan)->not->toBeNull()
        ->and($failedScan->error)->toContain('Drive API error');

    // Level 3 must never have started since Level 2 failed first
    expect(CourseScan::where('inventory_course_id', $course->id)->where('level', ScanLevel::Statistics)->exists())
        ->toBeFalse();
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

        // First call is Level 2's header-marker check (must succeed so the sheet
        // classifies as "question"); second call is Level 3's real data read, which fails.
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

    try {
        (new RefreshCourseJob($course))->handle(
            app(WorksheetScanService::class),
            app(WorksheetStatisticsService::class),
            app(SnapshotService::class),
        );
    } catch (RuntimeException) {
        // expected
    }

    $course->refresh();
    expect($course->status)->toBe(InventoryCourseStatus::Error);

    $worksheetScan = CourseScan::where('inventory_course_id', $course->id)->where('level', ScanLevel::Worksheet)->first();
    expect($worksheetScan->status)->toBe(ScanStatus::Completed);

    $statsScan = CourseScan::where('inventory_course_id', $course->id)->where('level', ScanLevel::Statistics)->first();
    expect($statsScan->status)->toBe(ScanStatus::Failed)
        ->and($statsScan->error)->toContain('Sheets read failed');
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
