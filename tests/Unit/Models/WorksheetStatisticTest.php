<?php

use App\Enums\InventoryCourseStatus;
use App\Enums\WorksheetType;
use App\Models\InventoryCourse;
use App\Models\InventoryVendor;
use App\Models\Worksheet;
use App\Models\WorksheetStatistic;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('worksheet statistic model casts progress to decimal', function () {
    $vendor = new InventoryVendor;
    $vendor->name = 'Test';
    $vendor->code = 'TST';
    $vendor->slug = 'tst';
    $vendor->drive_folder_id = fake()->uuid();
    $vendor->is_active = true;
    $vendor->save();

    $course = new InventoryCourse;
    $course->inventory_vendor_id = $vendor->id;
    $course->name = 'C';
    $course->code = 'CC';
    $course->slug = 'cc';
    $course->spreadsheet_id = fake()->uuid();
    $course->is_active = true;
    $course->status = InventoryCourseStatus::Discovered;
    $course->save();

    $worksheet = new Worksheet;
    $worksheet->inventory_course_id = $course->id;
    $worksheet->title = 'T';
    $worksheet->type = WorksheetType::Question;
    $worksheet->row_count = 10;
    $worksheet->save();

    $model = new WorksheetStatistic;
    $model->worksheet_id = $worksheet->id;
    $model->rows = 10;
    $model->mapped = 5;
    $model->ready = 3;
    $model->importable = 3;
    $model->needs_mapping = 2;
    $model->progress = 30.00;
    $model->save();

    $loaded = WorksheetStatistic::find($model->id);
    expect((float) $loaded->progress)->toBe(30.00);
});

test('worksheet statistic model casts integer columns', function () {
    $vendor = new InventoryVendor;
    $vendor->name = 'Test';
    $vendor->code = 'TST';
    $vendor->slug = 'tst';
    $vendor->drive_folder_id = fake()->uuid();
    $vendor->is_active = true;
    $vendor->save();

    $course = new InventoryCourse;
    $course->inventory_vendor_id = $vendor->id;
    $course->name = 'C';
    $course->code = 'CC';
    $course->slug = 'cc';
    $course->spreadsheet_id = fake()->uuid();
    $course->is_active = true;
    $course->status = InventoryCourseStatus::Discovered;
    $course->save();

    $worksheet = new Worksheet;
    $worksheet->inventory_course_id = $course->id;
    $worksheet->title = 'T';
    $worksheet->type = WorksheetType::Question;
    $worksheet->row_count = 10;
    $worksheet->save();

    $model = new WorksheetStatistic;
    $model->worksheet_id = $worksheet->id;
    $model->rows = 100;
    $model->mapped = 50;
    $model->save();

    $loaded = WorksheetStatistic::find($model->id);
    expect($loaded->rows)->toBe(100);
    expect($loaded->mapped)->toBe(50);
});

test('worksheet statistic model has worksheet relationship', function () {
    $model = new WorksheetStatistic;
    expect($model->worksheet())->toBeInstanceOf(BelongsTo::class);
});

test('worksheet statistic is inverse of worksheet statistic relationship', function () {
    $vendor = new InventoryVendor;
    $vendor->name = 'Test';
    $vendor->code = 'TST';
    $vendor->slug = 'tst';
    $vendor->drive_folder_id = fake()->uuid();
    $vendor->is_active = true;
    $vendor->save();

    $course = new InventoryCourse;
    $course->inventory_vendor_id = $vendor->id;
    $course->name = 'C';
    $course->code = 'CC';
    $course->slug = 'cc';
    $course->spreadsheet_id = fake()->uuid();
    $course->is_active = true;
    $course->status = InventoryCourseStatus::Discovered;
    $course->save();

    $worksheet = new Worksheet;
    $worksheet->inventory_course_id = $course->id;
    $worksheet->title = 'T';
    $worksheet->type = WorksheetType::Question;
    $worksheet->row_count = 10;
    $worksheet->save();

    $statistic = new WorksheetStatistic;
    $statistic->worksheet_id = $worksheet->id;
    $statistic->rows = 10;
    $statistic->save();

    expect($statistic->fresh()->worksheet->id)->toBe($worksheet->id);
});
