<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Jobs\Inventory\RefreshInventoryJob;
use App\Models\InventoryCourse;
use App\Models\InventoryVendor;
use App\Models\User;
use App\Models\Worksheet;
use App\Models\WorksheetStatistic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Inertia\Testing\AssertableInertia as Assert;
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
        'email' => 'admin-inventory@example.com',
        'is_active' => true,
    ]);
    $this->adminUser->assignRole('admin');

    $this->regularUser = User::factory()->create([
        'email' => 'user-inventory@example.com',
        'is_active' => true,
    ]);
});

test('inventory dashboard requires authentication', function () {
    $response = $this->get(route('admin.inventory.dashboard'));

    $response->assertRedirect(route('login'));
});

test('inventory dashboard requires admin access', function () {
    $response = $this->actingAs($this->regularUser)
        ->get(route('admin.inventory.dashboard'));

    $response->assertStatus(404);
});

test('inventory dashboard renders component with correct metrics from DB only', function () {
    $vendor = InventoryVendor::create([
        'name' => 'ISC2',
        'code' => 'ISC2',
        'slug' => 'isc2',
        'drive_folder_id' => 'vendor_folder_1',
        'is_active' => true,
        'last_inventory_scan_at' => now()->subMinutes(10),
    ]);

    $course = InventoryCourse::create([
        'inventory_vendor_id' => $vendor->id,
        'name' => 'CISSP',
        'code' => 'CISSP',
        'slug' => 'cissp',
        'spreadsheet_id' => 'sheet_123',
        'is_active' => true,
        'last_course_scan_at' => now()->subMinutes(5),
    ]);

    $worksheet1 = Worksheet::create([
        'inventory_course_id' => $course->id,
        'title' => 'Domain 1',
        'type' => 'question',
        'row_count' => 10,
    ]);

    WorksheetStatistic::create([
        'worksheet_id' => $worksheet1->id,
        'rows' => 10,
        'mapped' => 10,
        'ready' => 6,
        'importable' => 6,
        'needs_mapping' => 0,
        'needs_validation' => 2,
        'needs_regeneration' => 2,
        'progress' => 60.00,
        'computed_at' => now(),
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.inventory.dashboard'));

    $response->assertStatus(200);
    $response->assertInertia(fn (Assert $page) => $page
        ->component('Admin/Inventory/Dashboard')
        ->has('metrics')
        ->where('metrics.courses_count', 1)
        ->where('metrics.production_ready_count', 6)
        ->where('metrics.needs_attention_count', 4)
        ->where('metrics.needs_regeneration_count', 2)
        ->where('metrics.needs_validation_count', 2)
        ->where('metrics.needs_mapping_count', 0)
    );
});

test('refresh inventory endpoint dispatches RefreshInventoryJob and returns json scanId', function () {
    Queue::fake();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.inventory.refresh'));

    $response->assertSuccessful()
        ->assertJsonStructure(['message', 'scanId']);
    Queue::assertPushed(RefreshInventoryJob::class);
});
