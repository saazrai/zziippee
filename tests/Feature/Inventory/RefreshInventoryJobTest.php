<?php

use App\Enums\InventoryCourseStatus;
use App\Enums\ScanStatus;
use App\Jobs\Inventory\RefreshInventoryJob;
use App\Models\CourseScan;
use App\Models\InventoryCourse;
use App\Models\InventoryVendor;
use App\Services\GoogleSheetsService;
use App\Services\Inventory\DriveDiscoveryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Queue::fake();
});

test('refresh inventory job discovers vendors and courses idempotently', function () {
    $vendor1Id = fake()->uuid();
    $vendor2Id = fake()->uuid();
    $course1Id = fake()->uuid(); // CISSP
    $course2Id = fake()->uuid(); // CISM
    $course3Id = fake()->uuid(); // NetworkPlus
    $course4Id = fake()->uuid(); // Security+_OLD (archived)

    $this->mock(GoogleSheetsService::class, function ($mock) use ($vendor1Id, $vendor2Id, $course1Id, $course2Id, $course3Id, $course4Id) {
        // Level 1: list subfolders of root → returns 2 vendors
        $mock->shouldReceive('listSubfolders')
            ->with(config('inventory.root_folder_id'))
            ->andReturn([
                ['id' => $vendor1Id, 'name' => 'ISACA', 'folderId' => $vendor1Id],
                ['id' => $vendor2Id, 'name' => 'CompTIA', 'folderId' => $vendor2Id],
            ]);

        // Vendor 1 has 2 courses
        $mock->shouldReceive('listSpreadsheetsInFolder')
            ->with($vendor1Id)
            ->andReturn([
                ['id' => $course1Id, 'name' => 'CISSP', 'folderId' => $vendor1Id],
                ['id' => $course2Id, 'name' => 'CISM', 'folderId' => $vendor1Id],
            ]);

        // Vendor 2 has 2 courses (one archived)
        $mock->shouldReceive('listSpreadsheetsInFolder')
            ->with($vendor2Id)
            ->andReturn([
                ['id' => $course3Id, 'name' => 'NetworkPlus', 'folderId' => $vendor2Id],
                ['id' => $course4Id, 'name' => 'Security+_OLD', 'folderId' => $vendor2Id], // archived
            ]);
    });

    // Execute job twice to verify idempotency
    $scan1 = CourseScan::factory()->inventory()->create();
    $job1 = new RefreshInventoryJob($scan1);
    $job1->handle(app(DriveDiscoveryService::class));

    $scan2 = CourseScan::factory()->inventory()->create();
    $job2 = new RefreshInventoryJob($scan2);
    $job2->handle(app(DriveDiscoveryService::class));

    // After two runs: should have 2 vendors and 4 courses (1 archived)
    expect(InventoryVendor::count())->toBe(2)
        ->and(InventoryCourse::count())->toBe(4);

    expect($scan1->fresh()->status)->toBe(ScanStatus::Completed)
        ->and($scan1->fresh()->progress)->toBe(100)
        ->and($scan1->fresh()->stats)->toBe(['vendors' => 2, 'courses' => 4]);

    // Archived course should be inactive by default
    $archived = InventoryCourse::where('name', 'Security+_OLD')->first();
    expect($archived)->not->toBeNull()
        ->and($archived->is_active)->toBeFalse();

    // Level 1 only discovers — it must NOT claim a course has been fully scanned.
    // Status stays at the migration's default until Level 2/3 (RefreshCourseJob) run.
    expect(InventoryCourse::where('status', InventoryCourseStatus::Discovered)->count())->toBe(4);
});

test('refresh inventory job handles Drive API failure gracefully', function () {
    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('listSubfolders')
            ->with(config('inventory.root_folder_id'))
            ->andThrow(new RuntimeException('Drive API error: rate limited'));
    });

    $scan = CourseScan::factory()->inventory()->create();
    $job = new RefreshInventoryJob($scan);

    try {
        $job->handle(app(DriveDiscoveryService::class));
    } catch (RuntimeException) {
        // Expected — Drive API throws
    }

    // Should have updated our scan record to failed
    $failedScan = $scan->fresh();

    expect($failedScan)->not->toBeNull()
        ->and($failedScan->status)->toBe(ScanStatus::Failed)
        ->and($failedScan->error)->toContain('rate limited');
});

test('refresh inventory job stamps last_inventory_scan_at on vendors', function () {
    $vendorId = fake()->uuid();

    $this->mock(GoogleSheetsService::class, function ($mock) use ($vendorId) {
        $mock->shouldReceive('listSubfolders')
            ->with(config('inventory.root_folder_id'))
            ->andReturn([
                ['id' => $vendorId, 'name' => 'Test Vendor', 'folderId' => $vendorId],
            ]);

        $mock->shouldReceive('listSpreadsheetsInFolder')
            ->with($vendorId)
            ->andReturn([]); // no courses
    });

    $scan = CourseScan::factory()->inventory()->create();
    (new RefreshInventoryJob($scan))->handle(app(DriveDiscoveryService::class));

    $vendor = InventoryVendor::first();
    expect($vendor)->not->toBeNull()
        ->and($vendor->last_inventory_scan_at)->not->toBeNull();
});

test('refresh inventory job generates unique codes for real-world ISC2-style course names', function () {
    // These are the actual spreadsheet names found under the ISC2 vendor folder in Drive.
    // A naive substr(name, 0, 4) code generator collides 8 of these 10 into just 2 codes.
    $vendorId = fake()->uuid();
    $names = ['CISSP', 'CISSP (2024)', 'CISSP-ISSAP', 'CISSP-ISSEP', 'CISSP-ISSMP', 'CSSLP', 'CSSLP_OLD', 'CSSLP (2003)', 'SSCP', 'CCSP'];

    $this->mock(GoogleSheetsService::class, function ($mock) use ($vendorId, $names) {
        $mock->shouldReceive('listSubfolders')
            ->with(config('inventory.root_folder_id'))
            ->andReturn([
                ['id' => $vendorId, 'name' => 'ISC2', 'folderId' => $vendorId],
            ]);

        $mock->shouldReceive('listSpreadsheetsInFolder')
            ->with($vendorId)
            ->andReturn(array_map(
                fn (string $name): array => ['id' => fake()->uuid(), 'name' => $name, 'folderId' => $vendorId],
                $names,
            ));
    });

    $scan = CourseScan::factory()->inventory()->create();
    (new RefreshInventoryJob($scan))->handle(app(DriveDiscoveryService::class));

    $codes = InventoryCourse::pluck('code');

    expect($codes)->toHaveCount(10)
        ->and($codes->unique())->toHaveCount(10);
});

test('refresh inventory job appends a numeric suffix when two names reduce to the same code', function () {
    $vendorId = fake()->uuid();

    $this->mock(GoogleSheetsService::class, function ($mock) use ($vendorId) {
        $mock->shouldReceive('listSubfolders')
            ->with(config('inventory.root_folder_id'))
            ->andReturn([
                ['id' => $vendorId, 'name' => 'Vendor', 'folderId' => $vendorId],
            ]);

        $mock->shouldReceive('listSpreadsheetsInFolder')
            ->with($vendorId)
            ->andReturn([
                ['id' => fake()->uuid(), 'name' => 'ABC', 'folderId' => $vendorId],
                ['id' => fake()->uuid(), 'name' => 'A-B-C', 'folderId' => $vendorId], // same alphanumeric code as above
            ]);
    });

    $scan = CourseScan::factory()->inventory()->create();
    (new RefreshInventoryJob($scan))->handle(app(DriveDiscoveryService::class));

    $codes = InventoryCourse::orderBy('id')->pluck('code')->all();

    expect($codes)->toBe(['ABC', 'ABC2']);
});

test('refresh inventory job preserves vanished spreadsheets (no auto-delete)', function () {
    // First run: 2 vendors, vendor1 has 1 course
    $vendor1Id = fake()->uuid();
    $courseId1 = fake()->uuid();

    $this->mock(GoogleSheetsService::class, function ($mock) use ($vendor1Id, $courseId1) {
        $mock->shouldReceive('listSubfolders')
            ->with(config('inventory.root_folder_id'))
            ->andReturn([
                ['id' => $vendor1Id, 'name' => 'Vendor', 'folderId' => $vendor1Id],
            ]);

        $mock->shouldReceive('listSpreadsheetsInFolder')
            ->with($vendor1Id)
            ->andReturn([
                ['id' => $courseId1, 'name' => 'Course A', 'folderId' => $vendor1Id],
            ]);
    });

    $scan1 = CourseScan::factory()->inventory()->create();
    (new RefreshInventoryJob($scan1))->handle(app(DriveDiscoveryService::class));

    expect(InventoryVendor::count())->toBe(1)
        ->and(InventoryCourse::count())->toBe(1);

    // Second run: vendor still exists but course is gone (simulating deletion in Drive)
    $this->mock(GoogleSheetsService::class, function ($mock) use ($vendor1Id) {
        $mock->shouldReceive('listSubfolders')
            ->with(config('inventory.root_folder_id'))
            ->andReturn([
                ['id' => $vendor1Id, 'name' => 'Vendor', 'folderId' => $vendor1Id],
            ]);

        $mock->shouldReceive('listSpreadsheetsInFolder')
            ->with($vendor1Id)
            ->andReturn([]); // course deleted from Drive
    });

    $scan2 = CourseScan::factory()->inventory()->create();
    (new RefreshInventoryJob($scan2))->handle(app(DriveDiscoveryService::class));

    // Vendor should still exist, course should still exist (not auto-deleted)
    expect(InventoryVendor::count())->toBe(1)
        ->and(InventoryCourse::count())->toBe(1);
});
