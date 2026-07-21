<?php

use App\Enums\InventoryCourseStatus;
use App\Models\InventoryCourse;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

test('inventory course model has correct guarded attributes', function () {
    $model = new InventoryCourse;
    expect($model->getGuarded())->toBe(['id', 'created_at', 'updated_at']);
});

test('inventory course model casts status to enum', function () {
    $model = new InventoryCourse;
    $model->setAttribute('status', 'discovered');
    expect($model->status)->toBeInstanceOf(InventoryCourseStatus::class);
    expect($model->status)->toBe(InventoryCourseStatus::Discovered);
});

test('inventory course model casts is_active to boolean', function () {
    $model = new InventoryCourse;
    $model->setAttribute('is_active', '1');
    expect($model->is_active)->toBeTrue();
    $model->setAttribute('is_active', '0');
    expect($model->is_active)->toBeFalse();
});

test('inventory course model has vendor relationship', function () {
    $model = new InventoryCourse;
    expect($model->vendor())->toBeInstanceOf(BelongsTo::class);
});

test('inventory course model has catalogCourse relationship', function () {
    $model = new InventoryCourse;
    expect($model->catalogCourse())->toBeInstanceOf(BelongsTo::class);
});

test('inventory course model has scans relationship', function () {
    $model = new InventoryCourse;
    expect($model->scans())->toBeInstanceOf(HasMany::class);
});

test('inventory course model has worksheets relationship', function () {
    $model = new InventoryCourse;
    expect($model->worksheets())->toBeInstanceOf(HasMany::class);
});
