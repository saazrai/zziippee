<?php

use App\Enums\InventoryCourseStatus;
use App\Models\InventoryCourse;

test('inventory course model has correct guarded attributes', function () {
    $model = new InventoryCourse;
    expect($model->getGuarded())->toBe(['id', 'created_at', 'updated_at']);
});

test('inventory course model casts status to enum', function () {
    $model = new InventoryCourse;
    $model->status = 'discovered';
    expect($model->status)->toBeInstanceOf(InventoryCourseStatus::class);
    expect($model->status)->toBe(InventoryCourseStatus::Discovered);
});

test('inventory course model casts is_active to boolean', function () {
    $model = new InventoryCourse;
    $model->is_active = '1';
    expect($model->is_active)->toBeTrue();
    $model->is_active = '0';
    expect($model->is_active)->toBeFalse();
});

test('inventory course model has vendor relationship', function () {
    $model = new InventoryCourse;
    expect(method_exists($model, 'vendor'))->toBeTrue();
});

test('inventory course model has catalogCourse relationship', function () {
    $model = new InventoryCourse;
    expect(method_exists($model, 'catalogCourse'))->toBeTrue();
});

test('inventory course model has scans relationship', function () {
    $model = new InventoryCourse;
    expect(method_exists($model, 'scans'))->toBeTrue();
});

test('inventory course model has worksheets relationship', function () {
    $model = new InventoryCourse;
    expect(method_exists($model, 'worksheets'))->toBeTrue();
});
