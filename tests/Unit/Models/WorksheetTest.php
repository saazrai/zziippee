<?php

use App\Enums\OntologyKind;
use App\Enums\WorksheetType;
use App\Models\InventoryCourse;
use App\Models\InventoryVendor;
use App\Models\Worksheet;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('worksheet model casts type to enum', function () {
    $model = new Worksheet;
    $model->setAttribute('type', 'question');
    expect($model->type)->toBeInstanceOf(WorksheetType::class);
    expect($model->type)->toBe(WorksheetType::Question);
});

test('worksheet model casts ontology_kind to enum', function () {
    $model = new Worksheet;
    $model->setAttribute('ontology_kind', 'domains');
    expect($model->ontology_kind)->toBeInstanceOf(OntologyKind::class);
    expect($model->ontology_kind)->toBe(OntologyKind::Domains);
});

test('worksheet model has statistic relationship', function () {
    $model = new Worksheet;
    expect($model->statistic())->toBeInstanceOf(HasOne::class);
});

test('worksheet model has course relationship', function () {
    $model = new Worksheet;
    expect($model->course())->toBeInstanceOf(BelongsTo::class);
});

test('worksheet course relationship resolves the correct inventory course via inventory_course_id', function () {
    $vendor = InventoryVendor::factory()->create();
    $course = InventoryCourse::factory()->create(['inventory_vendor_id' => $vendor->id]);
    $worksheet = Worksheet::factory()->create(['inventory_course_id' => $course->id]);

    expect($worksheet->course)->not->toBeNull()
        ->and($worksheet->course->id)->toBe($course->id);
});
