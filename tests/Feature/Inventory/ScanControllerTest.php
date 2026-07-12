<?php

use App\Enums\ScanLevel;
use App\Enums\ScanStatus;
use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\CourseScan;
use App\Models\InventoryCourse;
use App\Models\InventoryVendor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);

    Permission::firstOrCreate(['name' => 'access admin panel']);
    Permission::firstOrCreate(['name' => 'manage catalog']);

    $this->adminRole = Role::firstOrCreate(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['access admin panel', 'manage catalog']);

    $this->adminUser = User::factory()->create([
        'email' => 'admin-scan@example.com',
        'is_active' => true,
    ]);
    $this->adminUser->assignRole('admin');
});

test('scan status endpoint returns current scan state as json', function () {
    $vendor = InventoryVendor::create([
        'name' => 'ISACA',
        'code' => 'ISACA',
        'slug' => 'isaca',
        'drive_folder_id' => 'vendor_folder_scan',
        'is_active' => true,
    ]);

    $course = InventoryCourse::create([
        'inventory_vendor_id' => $vendor->id,
        'name' => 'CISM',
        'code' => 'CISM',
        'slug' => 'cism',
        'spreadsheet_id' => 'sheet_cism',
        'is_active' => true,
    ]);

    $scan = CourseScan::create([
        'inventory_course_id' => $course->id,
        'level' => ScanLevel::Worksheet,
        'status' => ScanStatus::Running,
        'stage' => 'scanning_worksheets',
        'message' => 'Scanning worksheets...',
        'progress' => 40,
        'stats' => ['worksheets' => 5],
        'started_at' => now(),
    ]);

    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.inventory.scans.status', $scan));

    $response->assertStatus(200)
        ->assertJson([
            'scanId' => $scan->id,
            'level' => 'worksheet',
            'status' => 'running',
            'stage' => 'scanning_worksheets',
            'message' => 'Scanning worksheets...',
            'progress' => 40,
            'stats' => ['worksheets' => 5],
        ]);
});

test('scan status endpoint returns 404 for a non-existent scan', function () {
    $response = $this->actingAs($this->adminUser)
        ->getJson(route('admin.inventory.scans.status', 999999));

    $response->assertStatus(404);
});

test('scan status endpoint requires authentication', function () {
    $scan = CourseScan::create([
        'level' => ScanLevel::Inventory,
        'status' => ScanStatus::Queued,
    ]);

    $response = $this->getJson(route('admin.inventory.scans.status', $scan));

    $response->assertStatus(401);
});
