<?php

use App\Enums\WorksheetType;

test('worksheet type has expected cases', function () {
    expect(WorksheetType::cases())
        ->toHaveCount(3)
        ->and(WorksheetType::cases()[0]->value)->toBe('ontology')
        ->and(WorksheetType::cases()[1]->value)->toBe('question')
        ->and(WorksheetType::cases()[2]->value)->toBe('ignored');
});

test('worksheet type label returns human readable text', function () {
    expect(WorksheetType::Ontology->label())->toBe('Ontology');
    expect(WorksheetType::Question->label())->toBe('Question');
    expect(WorksheetType::Ignored->label())->toBe('Ignored');
});

test('worksheet type isQuestion returns correct values', function () {
    expect(WorksheetType::Ontology->isQuestion())->toBeFalse();
    expect(WorksheetType::Question->isQuestion())->toBeTrue();
    expect(WorksheetType::Ignored->isQuestion())->toBeFalse();
});

test('worksheet type values returns all case values', function () {
    expect(WorksheetType::values())->toBe(['ontology', 'question', 'ignored']);
});

test('worksheet type options returns label-value pairs', function () {
    $options = WorksheetType::options();
    expect($options)->toHaveKey('ontology');
    expect($options)->toHaveKey('question');
    expect($options)->toHaveKey('ignored');
    expect($options['question'])->toBe('Question');
});
