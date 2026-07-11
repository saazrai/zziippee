<?php

use App\Models\InventoryVendor;

test('inventory vendor model has correct guarded attributes', function () {
    $model = new InventoryVendor;
    expect($model->getGuarded())->toBe(['id', 'created_at', 'updated_at']);
});

test('inventory vendor model has courses relationship', function () {
    $model = new InventoryVendor;
    expect(method_exists($model, 'courses'))->toBeTrue();
});

test('inventory vendor model casts is_active to boolean', function () {
    $model = new InventoryVendor;
    $model->is_active = '1';
    expect($model->is_active)->toBeTrue();
    $model->is_active = '0';
    expect($model->is_active)->toBeFalse();
});

test('inventory vendor model casts last_inventory_scan_at to datetime', function () {
    $model = new InventoryVendor;
    $model->last_inventory_scan_at = '2026-07-11 12:00:00';
    expect($model->last_inventory_scan_at)->toBeInstanceOf(Carbon\Carbon::class);
});
