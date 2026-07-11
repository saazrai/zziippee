<?php

use App\Enums\OntologyKind;
use App\Enums\WorksheetType;
use App\Models\Worksheet;

test('worksheet model casts type to enum', function () {
    $model = new Worksheet;
    $model->type = 'question';
    expect($model->type)->toBeInstanceOf(WorksheetType::class);
    expect($model->type)->toBe(WorksheetType::Question);
});

test('worksheet model casts ontology_kind to enum', function () {
    $model = new Worksheet;
    $model->ontology_kind = 'domains';
    expect($model->ontology_kind)->toBeInstanceOf(OntologyKind::class);
    expect($model->ontology_kind)->toBe(OntologyKind::Domains);
});

test('worksheet model has statistic relationship', function () {
    $model = new Worksheet;
    expect(method_exists($model, 'statistic'))->toBeTrue();
});

test('worksheet model has course relationship', function () {
    $model = new Worksheet;
    expect(method_exists($model, 'course'))->toBeTrue();
});
