<?php

use App\Enums\ScanStatus;

test('scan status has expected cases', function () {
    expect(ScanStatus::cases())
        ->toHaveCount(4)
        ->and(ScanStatus::cases()[0]->value)->toBe('queued')
        ->and(ScanStatus::cases()[1]->value)->toBe('running')
        ->and(ScanStatus::cases()[2]->value)->toBe('completed')
        ->and(ScanStatus::cases()[3]->value)->toBe('failed');
});

test('scan status label returns human readable text', function () {
    expect(ScanStatus::Queued->label())->toBe('Queued');
    expect(ScanStatus::Running->label())->toBe('Running');
    expect(ScanStatus::Completed->label())->toBe('Completed');
    expect(ScanStatus::Failed->label())->toBe('Failed');
});

test('scan status isTerminal returns correct values', function () {
    expect(ScanStatus::Queued->isTerminal())->toBeFalse();
    expect(ScanStatus::Running->isTerminal())->toBeFalse();
    expect(ScanStatus::Completed->isTerminal())->toBeTrue();
    expect(ScanStatus::Failed->isTerminal())->toBeTrue();
});

test('scan status values returns all case values', function () {
    expect(ScanStatus::values())->toBe(['queued', 'running', 'completed', 'failed']);
});

test('scan status options returns label-value pairs', function () {
    $options = ScanStatus::options();
    expect($options)->toHaveKey('queued');
    expect($options)->toHaveKey('running');
    expect($options)->toHaveKey('completed');
    expect($options)->toHaveKey('failed');
    expect($options['completed'])->toBe('Completed');
});
