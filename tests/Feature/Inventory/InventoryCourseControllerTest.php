<?php

use App\Enums\OntologyKind;
use App\Enums\WorksheetType;
use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Jobs\Inventory\RefreshCourseJob;
use App\Jobs\Inventory\RefreshWorksheetStatisticsJob;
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
        'email' => 'admin-course@example.com',
        'is_active' => true,
    ]);
    $this->adminUser->assignRole('admin');
});

test('courses list index page renders with progress calculation', function () {
    $vendor = InventoryVendor::create([
        'name' => 'ISC2',
        'code' => 'ISC2',
        'slug' => 'isc2',
        'drive_folder_id' => 'vendor_folder_2',
        'is_active' => true,
    ]);

    $course = InventoryCourse::create([
        'inventory_vendor_id' => $vendor->id,
        'name' => 'CISSP',
        'code' => 'CISSP',
        'slug' => 'cissp',
        'spreadsheet_id' => 'sheet_cissp',
        'is_active' => true,
    ]);

    $worksheet = Worksheet::create([
        'inventory_course_id' => $course->id,
        'title' => 'Domain 1 Questions',
        'type' => WorksheetType::Question,
        'row_count' => 100,
    ]);

    WorksheetStatistic::create([
        'worksheet_id' => $worksheet->id,
        'rows' => 100,
        'mapped' => 100,
        'ready' => 75,
        'importable' => 75,
        'needs_mapping' => 0,
        'needs_validation' => 25,
        'needs_regeneration' => 0,
        'progress' => 75.00,
        'computed_at' => now(),
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.inventory.courses.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn (Assert $page) => $page
        ->component('admin/Inventory/Courses')
        ->has('courses.data', 1)
        ->where('courses.data.0.progress', 75)
    );
});

test('course detail page show renders ontology summary and question worksheets with lifecycle actions', function () {
    $vendor = InventoryVendor::create([
        'name' => 'CompTIA',
        'code' => 'COMP',
        'slug' => 'comptia',
        'drive_folder_id' => 'vendor_folder_3',
        'is_active' => true,
    ]);

    $course = InventoryCourse::create([
        'inventory_vendor_id' => $vendor->id,
        'name' => 'Security+',
        'code' => 'SY0-701',
        'slug' => 'sy0-701',
        'spreadsheet_id' => 'sheet_secplus',
        'is_active' => true,
    ]);

    Worksheet::create([
        'inventory_course_id' => $course->id,
        'title' => 'Domains',
        'type' => WorksheetType::Ontology,
        'ontology_kind' => OntologyKind::Domains,
        'row_count' => 5,
    ]);

    $qWorksheet = Worksheet::create([
        'inventory_course_id' => $course->id,
        'title' => 'Domain 1 Questions',
        'type' => WorksheetType::Question,
        'row_count' => 50,
    ]);

    WorksheetStatistic::create([
        'worksheet_id' => $qWorksheet->id,
        'rows' => 50,
        'mapped' => 40,
        'ready' => 20,
        'importable' => 20,
        'needs_mapping' => 10,
        'needs_validation' => 15,
        'needs_regeneration' => 5,
        'progress' => 40.00,
        'computed_at' => now(),
    ]);

    // A second worksheet with NOTHING pending validation/regeneration — proves the
    // buttons actually gate on the stats rather than always rendering true.
    $cleanWorksheet = Worksheet::create([
        'inventory_course_id' => $course->id,
        'title' => 'Domain 2 Questions',
        'type' => WorksheetType::Question,
        'row_count' => 30,
    ]);

    WorksheetStatistic::create([
        'worksheet_id' => $cleanWorksheet->id,
        'rows' => 30,
        'mapped' => 30,
        'ready' => 30,
        'importable' => 30,
        'needs_mapping' => 0,
        'needs_validation' => 0,
        'needs_regeneration' => 0,
        'progress' => 100.00,
        'computed_at' => now(),
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.inventory.courses.show', $course));

    $response->assertStatus(200);
    $response->assertInertia(fn (Assert $page) => $page
        ->component('admin/Inventory/CourseDetail')
        ->has('course')
        ->has('ontology_summary')
        ->where('ontology_summary.domains', 5)
        ->has('question_worksheets', 2)
        ->where('question_worksheets.0.can_generate', true)
        ->where('question_worksheets.0.can_validate', true)
        ->where('question_worksheets.0.can_regenerate', true)
        ->where('question_worksheets.0.can_import', true)
        ->where('question_worksheets.1.can_generate', true)
        ->where('question_worksheets.1.can_validate', false)
        ->where('question_worksheets.1.can_regenerate', false)
        ->where('question_worksheets.1.can_import', true)
    );
});

test('refresh course endpoint dispatches RefreshCourseJob and returns json scanId', function () {
    Queue::fake();

    $vendor = InventoryVendor::create([
        'name' => 'CompTIA',
        'code' => 'COMP',
        'slug' => 'comptia',
        'drive_folder_id' => 'vendor_folder_4',
        'is_active' => true,
    ]);

    $course = InventoryCourse::create([
        'inventory_vendor_id' => $vendor->id,
        'name' => 'A+',
        'code' => 'APLUS',
        'slug' => 'aplus',
        'spreadsheet_id' => 'sheet_aplus',
        'is_active' => true,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.inventory.courses.refresh', $course));

    $response->assertSuccessful()
        ->assertJsonStructure(['message', 'scanId']);
    Queue::assertPushed(RefreshCourseJob::class);
});

test('refresh worksheet endpoint dispatches RefreshWorksheetStatisticsJob and returns json scanId', function () {
    Queue::fake();

    $vendor = InventoryVendor::create([
        'name' => 'CompTIA',
        'code' => 'COMP',
        'slug' => 'comptia',
        'drive_folder_id' => 'vendor_folder_5',
        'is_active' => true,
    ]);

    $course = InventoryCourse::create([
        'inventory_vendor_id' => $vendor->id,
        'name' => 'Network+',
        'code' => 'NETPLUS',
        'slug' => 'netplus',
        'spreadsheet_id' => 'sheet_netplus',
        'is_active' => true,
    ]);

    $worksheet = Worksheet::create([
        'inventory_course_id' => $course->id,
        'title' => 'Q1',
        'type' => WorksheetType::Question,
        'row_count' => 10,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.inventory.worksheets.refresh', $worksheet));

    $response->assertSuccessful()
        ->assertJsonStructure(['message', 'scanId']);
    Queue::assertPushed(RefreshWorksheetStatisticsJob::class);
});
