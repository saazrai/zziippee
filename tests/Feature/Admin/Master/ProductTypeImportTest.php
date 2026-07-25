<?php

use App\Models\ProductType;
use App\Models\User;
use App\Services\ProductTypeImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Permission::firstOrCreate(['name' => 'access admin panel']);
    Permission::firstOrCreate(['name' => 'manage master data']);
    $adminRole = Role::firstOrCreate(['name' => 'admin']);
    $adminRole->givePermissionTo(['access admin panel', 'manage master data']);

    $this->adminUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $this->adminUser->assignRole('admin');
});

test('ProductTypeImportService imports new and updates existing product types', function () {
    Storage::fake('local');
    $path = Storage::path('test_product_types.xlsx');

    $spreadsheet = new Spreadsheet;
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->fromArray([
        ['name', 'slug', 'description', 'is_active'],
        ['Practice Quiz', 'practice-quiz', 'Quick practice quizzes', 'yes'],
        ['Practice Exam', 'practice-exam', 'Full simulated exams', '1'],
    ], null, 'A1');

    $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
    $writer->save($path);
    $spreadsheet->disconnectWorksheets();

    $service = new ProductTypeImportService;
    $summary = $service->import($path, function ($progress) {});

    expect($summary['created'])->toBe(2)
        ->and($summary['updated'])->toBe(0)
        ->and(ProductType::where('name', 'Practice Quiz')->exists())->toBeTrue()
        ->and(ProductType::where('name', 'Practice Exam')->exists())->toBeTrue();

    // Now update one and create another
    $spreadsheet2 = new Spreadsheet;
    $sheet2 = $spreadsheet2->getActiveSheet();
    $sheet2->fromArray([
        ['name', 'slug', 'description', 'is_active'],
        ['Practice Quiz', 'practice-quiz', 'Updated description', 'no'],
        ['Study Guide', 'study-guide', 'PDF guides', 'true'],
    ], null, 'A1');

    $writer2 = IOFactory::createWriter($spreadsheet2, 'Xlsx');
    $writer2->save($path);
    $spreadsheet2->disconnectWorksheets();

    $summary2 = $service->import($path, function ($progress) {});

    expect($summary2['created'])->toBe(1)
        ->and($summary2['updated'])->toBe(1)
        ->and(ProductType::where('name', 'Practice Quiz')->first()->description)->toBe('Updated description')
        ->and(ProductType::where('name', 'Practice Quiz')->first()->is_active)->toBeFalse()
        ->and(ProductType::where('name', 'Study Guide')->exists())->toBeTrue();
});
