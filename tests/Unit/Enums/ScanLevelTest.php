<?php

use App\Enums\ScanLevel;

test('scan level has expected cases', function () {
    expect(ScanLevel::cases())
        ->toHaveCount(3)
        ->and(ScanLevel::cases()[0]->value)->toBe('inventory')
        ->and(ScanLevel::cases()[1]->value)->toBe('worksheet')
        ->and(ScanLevel::cases()[2]->value)->toBe('statistics');
});

test('scan level label returns human readable text', function () {
    expect(ScanLevel::Inventory->label())->toBe('Inventory');
    expect(ScanLevel::Worksheet->label())->toBe('Worksheet');
    expect(ScanLevel::Statistics->label())->toBe('Statistics');
});

test('scan level isCourseWide returns correct values', function () {
    expect(ScanLevel::Inventory->isCourseWide())->toBeFalse();
    expect(ScanLevel::Worksheet->isCourseWide())->toBeTrue();
    expect(ScanLevel::Statistics->isCourseWide())->toBeTrue();
});

test('scan level values returns all case values', function () {
    expect(ScanLevel::values())->toBe(['inventory', 'worksheet', 'statistics']);
});

test('scan level options returns label-value pairs', function () {
    $options = ScanLevel::options();
    expect($options)->toHaveKey('inventory');
    expect($options)->toHaveKey('worksheet');
    expect($options)->toHaveKey('statistics');
    expect($options['inventory'])->toBe('Inventory');
});
