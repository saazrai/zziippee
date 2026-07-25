<?php

use App\Models\Course;
use App\Models\ProductType;
use App\Models\User;
use App\Services\ProductImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Permission::firstOrCreate(['name' => 'access admin panel']);
    Permission::firstOrCreate(['name' => 'manage catalog']);
    $adminRole = Role::firstOrCreate(['name' => 'admin']);
    $adminRole->givePermissionTo(['access admin panel', 'manage catalog']);

    $this->adminUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $this->adminUser->assignRole('admin');
});

test('ProductImportService auto-creates missing product types when linking', function () {
    Storage::fake('local');
    $path = Storage::path('test_products.xlsx');

    $course = Course::factory()->create(['code' => 'SY0-701']);

    $spreadsheet = new Spreadsheet;

    // Products Sheet
    $sheet1 = $spreadsheet->getActiveSheet();
    $sheet1->setTitle('Products');
    $sheet1->fromArray([
        ['sku', 'name', 'course', 'is_active', 'product_type'],
        ['PROD-001', 'Test Prep Package', 'SY0-701', 'yes', 'Practice Quiz'],
    ], null, 'A1');

    // Types Sheet
    $sheet2 = $spreadsheet->createSheet();
    $sheet2->setTitle('Types');
    $sheet2->fromArray([
        ['product', 'type', 'sort_order'],
        ['Test Prep Package', 'Practice Quiz', '10'],
        ['Test Prep Package', 'Practice Exam', '20'],
    ], null, 'A1');

    $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
    $writer->save($path);
    $spreadsheet->disconnectWorksheets();

    expect(ProductType::where('name', 'Practice Quiz')->exists())->toBeFalse()
        ->and(ProductType::where('name', 'Practice Exam')->exists())->toBeFalse();

    $service = new ProductImportService;
    $summary = $service->import($path, function ($progress) {});

    expect($summary['errors'])->toBeEmpty()
        ->and(ProductType::where('name', 'Practice Quiz')->exists())->toBeTrue()
        ->and(ProductType::where('name', 'Practice Exam')->exists())->toBeTrue();
});
