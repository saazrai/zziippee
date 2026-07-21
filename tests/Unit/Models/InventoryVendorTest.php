<?php

use App\Models\InventoryVendor;
use Illuminate\Database\Eloquent\Relations\HasMany;

test('inventory vendor model has correct guarded attributes', function () {
    $model = new InventoryVendor;
    expect($model->getGuarded())->toBe(['id', 'created_at', 'updated_at']);
});

test('inventory vendor model has courses relationship', function () {
    $model = new InventoryVendor;
    expect($model->courses())->toBeInstanceOf(HasMany::class);
});

test('inventory vendor model casts is_active to boolean', function () {
    $model = new InventoryVendor;
    $model->setAttribute('is_active', '1');
    expect($model->is_active)->toBeTrue();
    $model->setAttribute('is_active', '0');
    expect($model->is_active)->toBeFalse();
});

test('inventory vendor model casts last_inventory_scan_at to datetime', function () {
    $model = new InventoryVendor;
    $model->setAttribute('last_inventory_scan_at', '2026-07-11 12:00:00');
    expect($model->last_inventory_scan_at)->toBeInstanceOf(Carbon\Carbon::class);
});
