<?php

use App\Enums\OntologyKind;

test('ontology kind has expected cases', function () {
    $values = array_map(fn ($c) => $c->value, OntologyKind::cases());
    expect($values)->toContain('exam_blueprint', 'domains', 'objectives', 'topics', 'concepts', 'supporting_tasks');
    expect(OntologyKind::cases())->toHaveCount(6);
});

test('ontology kind label returns human readable text', function () {
    expect(OntologyKind::ExamBlueprint->label())->toBe('Exam Blueprint');
    expect(OntologyKind::Domains->label())->toBe('Domains');
    expect(OntologyKind::Objectives->label())->toBe('Objectives');
    expect(OntologyKind::Topics->label())->toBe('Topics');
    expect(OntologyKind::Concepts->label())->toBe('Concepts');
    expect(OntologyKind::SupportingTasks->label())->toBe('Supporting Tasks');
});

test('ontology kind values returns all case values', function () {
    expect(OntologyKind::values())->toHaveCount(6);
});

test('ontology kind options returns label-value pairs', function () {
    $options = OntologyKind::options();
    expect($options)->toHaveKey('exam_blueprint');
    expect($options)->toHaveKey('domains');
    expect($options['concepts'])->toBe('Concepts');
});
