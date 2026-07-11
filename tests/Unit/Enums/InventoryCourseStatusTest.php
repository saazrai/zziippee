<?php

use App\Enums\InventoryCourseStatus;

test('inventory course status has expected cases', function () {
    expect(InventoryCourseStatus::cases())
        ->toHaveCount(4)
        ->and(InventoryCourseStatus::cases()[0]->value)->toBe('discovered')
        ->and(InventoryCourseStatus::cases()[1]->value)->toBe('scanning')
        ->and(InventoryCourseStatus::cases()[2]->value)->toBe('scanned')
        ->and(InventoryCourseStatus::cases()[3]->value)->toBe('error');
});

test('inventory course status label returns human readable text', function () {
    expect(InventoryCourseStatus::Discovered->label())->toBe('Discovered');
    expect(InventoryCourseStatus::Scanning->label())->toBe('Scanning');
    expect(InventoryCourseStatus::Scanned->label())->toBe('Scanned');
    expect(InventoryCourseStatus::Error->label())->toBe('Error');
});

test('inventory course status isHealthy returns correct values', function () {
    expect(InventoryCourseStatus::Discovered->isHealthy())->toBeFalse();
    expect(InventoryCourseStatus::Scanning->isHealthy())->toBeFalse();
    expect(InventoryCourseStatus::Scanned->isHealthy())->toBeTrue();
    expect(InventoryCourseStatus::Error->isHealthy())->toBeFalse();
});

test('inventory course status isScanning returns correct values', function () {
    expect(InventoryCourseStatus::Discovered->isScanning())->toBeFalse();
    expect(InventoryCourseStatus::Scanning->isScanning())->toBeTrue();
    expect(InventoryCourseStatus::Scanned->isScanning())->toBeFalse();
    expect(InventoryCourseStatus::Error->isScanning())->toBeFalse();
});

test('inventory course status values returns all case values', function () {
    expect(InventoryCourseStatus::values())->toBe(['discovered', 'scanning', 'scanned', 'error']);
});

test('inventory course status options returns label-value pairs', function () {
    $options = InventoryCourseStatus::options();
    expect($options)->toHaveKey('discovered');
    expect($options)->toHaveKey('scanning');
    expect($options)->toHaveKey('scanned');
    expect($options)->toHaveKey('error');
    expect($options['scanned'])->toBe('Scanned');
});
