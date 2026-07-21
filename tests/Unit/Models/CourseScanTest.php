<?php

use App\Enums\ScanLevel;
use App\Enums\ScanStatus;
use App\Models\CourseScan;

test('course scan model casts level to enum', function () {
    $model = new CourseScan;
    $model->setAttribute('level', 'inventory');
    expect($model->level)->toBeInstanceOf(ScanLevel::class);
    expect($model->level)->toBe(ScanLevel::Inventory);
});

test('course scan model casts status to enum', function () {
    $model = new CourseScan;
    $model->setAttribute('status', 'running');
    expect($model->status)->toBeInstanceOf(ScanStatus::class);
    expect($model->status)->toBe(ScanStatus::Running);
});

test('course scan model casts cursor to array', function () {
    $model = new CourseScan;
    $model->cursor = ['completed' => [1, 2, 3]];
    expect($model->cursor)->toBe(['completed' => [1, 2, 3]]);
});

test('course scan model casts stats to array', function () {
    $model = new CourseScan;
    $model->stats = ['rows' => 100];
    expect($model->stats)->toBe(['rows' => 100]);
});
