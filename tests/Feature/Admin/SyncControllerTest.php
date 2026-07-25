<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use App\Services\GoogleSheetsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([CheckCookieConsent::class, CheckPrivacyConsent::class, CheckUserActive::class]);

    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage catalog']);
    $adminRole = Role::create(['name' => 'admin']);
    $adminRole->givePermissionTo(['access admin panel', 'manage catalog']);

    $this->adminUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $this->adminUser->assignRole('admin');
});

test('sync index renders data sync dashboard page', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.sync.masters.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->component('admin/Sync')
        ->has('courses')
    );
});

test('legacy sync index redirects to new sync masters index', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.sync.index'));

    $response->assertRedirect(route('admin.sync.masters.index'));
});

test('sync compare endpoint returns db counts and google sheet comparison data', function () {
    $vendor = Vendor::factory()->create(['code' => 'COMPTIA', 'name' => 'CompTIA']);
    Course::factory()->create(['code' => 'SY0-701', 'name' => 'Security+', 'vendor_id' => $vendor->id]);
    Product::factory()->create(['name' => 'Security+ Exam Bundle']);

    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('findSpreadsheetByName')
            ->with('Vendors')
            ->andReturn('spreadsheet_id_vendors');
        $mock->shouldReceive('readTab')
            ->with('spreadsheet_id_vendors', 'Vendors')
            ->andReturn([
                ['Code', 'Name', 'Website'],
                ['COMPTIA', 'CompTIA', 'https://comptia.org'],
            ]);

        $mock->shouldReceive('findSpreadsheetByName')
            ->with('Courses')
            ->andReturn('spreadsheet_id_courses');
        $mock->shouldReceive('readTab')
            ->with('spreadsheet_id_courses', 'Courses')
            ->andReturn([
                ['Code', 'Name'],
                ['SY0-701', 'Security+'],
            ]);
        $mock->shouldReceive('readTab')
            ->with('spreadsheet_id_courses', 'Exam Settings')
            ->andReturn([
                ['Course ID', 'Question Count'],
            ]);
        $mock->shouldReceive('readTab')
            ->with('spreadsheet_id_courses', 'Types')
            ->andReturn([
                ['Code', 'Name'],
            ]);

        $mock->shouldReceive('findSpreadsheetByName')
            ->with('Products')
            ->andReturn('spreadsheet_id_products');
        $mock->shouldReceive('readTab')
            ->with('spreadsheet_id_products', 'Products')
            ->andReturn([
                ['Name', 'Slug'],
                ['Security+ Exam Bundle', 'sec-bundle'],
            ]);
        $mock->shouldReceive('readTab')
            ->with('spreadsheet_id_products', 'Prices')
            ->andReturn([
                ['Product ID', 'Amount'],
            ]);
        $mock->shouldReceive('readTab')
            ->with('spreadsheet_id_products', 'Types')
            ->andReturn([
                ['Code', 'Name'],
            ]);
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.sync.masters.compare'), [
            'vendors_sheet' => 'Vendors',
            'courses_sheet' => 'Courses',
            'products_sheet' => 'Products',
        ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'db' => [
                'vendors' => ['count', 'items'],
                'courses' => ['count', 'items'],
                'exam_settings' => ['count', 'items'],
                'products' => ['count', 'items'],
                'prices' => ['count', 'items'],
                'product_types' => ['count', 'items'],
                'product_type_links' => ['count', 'items'],
            ],
            'sheets' => [
                'vendors' => ['sheet_name', 'spreadsheet_id', 'tabs'],
                'courses' => ['sheet_name', 'spreadsheet_id', 'tabs'],
                'products' => ['sheet_name', 'spreadsheet_id', 'tabs'],
                'product_types' => ['sheet_name', 'spreadsheet_id', 'tabs'],
            ],
        ]);

    expect($response->json('db.vendors.count'))->toBeGreaterThanOrEqual(1);
    expect($response->json('sheets.vendors.tabs.Vendors.row_count'))->toBe(1);
    expect($response->json('sheets.courses.tabs.Courses.row_count'))->toBe(1);
    expect($response->json('sheets.products.tabs.Products.row_count'))->toBe(1);
});

test('sync compare endpoint handles missing google sheets gracefully without failing 500', function () {
    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('findSpreadsheetByName')
            ->andThrow(new RuntimeException('Google Sheets document not found.'));
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.sync.masters.compare'), [
            'vendors_sheet' => 'NonExistentVendors',
            'courses_sheet' => 'NonExistentCourses',
            'products_sheet' => 'NonExistentProducts',
        ]);

    $response->assertStatus(200);
    expect($response->json('sheets.vendors.error'))->toContain('Google Sheets document not found.');
    expect($response->json('sheets.courses.error'))->toContain('Google Sheets document not found.');
    expect($response->json('sheets.products.error'))->toContain('Google Sheets document not found.');
});
