<?php

use App\Enums\InventoryCourseStatus;
use App\Enums\OntologyKind;
use App\Enums\WorksheetType;
use App\Models\InventoryCourse;
use App\Models\InventoryVendor;
use App\Models\Worksheet;
use App\Services\GoogleSheetsService;
use App\Services\Inventory\WorksheetScanService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $sheetsMock = $this->mock(GoogleSheetsService::class);

    $this->service = new WorksheetScanService(googleSheets: $sheetsMock);

    $this->sheetsMock = $sheetsMock;
});

test('worksheet scan classifies ontology worksheet by case-insensitive title match', function () {
    $vendor = scanCreateVendor();
    $course = scanCreateCourse($vendor, 'test-spreadsheet-id');

    // Mock getWorksheetMetadata to return one sheet named "Exam Blueprint"
    $this->sheetsMock
        ->shouldReceive('getWorksheetMetadata')
        ->with('test-spreadsheet-id')
        ->andReturn([
            ['title' => 'Exam Blueprint', 'gid' => '0', 'rowCount' => 50],
        ]);

    // Should NOT call readTab for ontology sheets (no header check needed)
    $this->sheetsMock
        ->shouldNotReceive('readTab');

    $result = $this->service->scan($course);

    expect($result['worksheets'])->toBe(1)
        ->and($result['questionCount'])->toBe(0);

    $worksheet = Worksheet::first();
    expect($worksheet)->not->toBeNull()
        ->and($worksheet->title)->toBe('Exam Blueprint')
        ->and($worksheet->type)->toBe(WorksheetType::Ontology)
        ->and($worksheet->ontology_kind)->toBe(OntologyKind::ExamBlueprint)
        ->and($worksheet->row_count)->toBe(50);

    // Level 2 alone stamps the worksheet-scan timestamp but does NOT own course
    // status — that's RefreshCourseJob's job, once both Level 2 and Level 3 succeed.
    $course->refresh();
    expect($course->status)->toBe(InventoryCourseStatus::Discovered)
        ->and($course->last_worksheet_scan_at)->not->toBeNull();
});

test('worksheet scan classifies question worksheet by header markers', function () {
    $vendor = scanCreateVendor();
    $course = scanCreateCourse($vendor, 'test-spreadsheet-id');

    $this->sheetsMock
        ->shouldReceive('getWorksheetMetadata')
        ->with('test-spreadsheet-id')
        ->andReturn([
            ['title' => 'D1 Questions', 'gid' => '12345', 'rowCount' => 100],
        ]);

    // readTab is called to check header for question markers
    $this->sheetsMock
        ->shouldReceive('readTab')
        ->with('test-spreadsheet-id', 'D1 Questions')
        ->andReturn([
            ['topic_concept_name', 'production_ready', 'other_col'], // header row
            ['Domain 1.1', 'Yes', 'something'],
        ]);

    $result = $this->service->scan($course);

    expect($result['worksheets'])->toBe(1)
        ->and($result['questionCount'])->toBe(1);

    $worksheet = Worksheet::first();
    expect($worksheet->type)->toBe(WorksheetType::Question)
        ->and($worksheet->ontology_kind)->toBeNull()
        ->and($worksheet->gid)->toBe('12345')
        ->and($worksheet->row_count)->toBe(100);
});

test('worksheet scan classifies ignored worksheet when no markers match', function () {
    $vendor = scanCreateVendor();
    $course = scanCreateCourse($vendor, 'test-spreadsheet-id');

    $this->sheetsMock
        ->shouldReceive('getWorksheetMetadata')
        ->with('test-spreadsheet-id')
        ->andReturn([
            ['title' => 'Notes', 'gid' => '99', 'rowCount' => 20],
        ]);

    // readTab is called to check header — it does NOT contain both markers
    $this->sheetsMock
        ->shouldReceive('readTab')
        ->with('test-spreadsheet-id', 'Notes')
        ->andReturn([
            ['some_column', 'other_column'], // missing production_ready and topic_concept_name
        ]);

    $result = $this->service->scan($course);

    expect($result['worksheets'])->toBe(1)
        ->and($result['questionCount'])->toBe(0);

    $worksheet = Worksheet::first();
    expect($worksheet->type)->toBe(WorksheetType::Ignored)
        ->and($worksheet->ontology_kind)->toBeNull();
});

test('worksheet scan handles mixed course with all three types', function () {
    $vendor = scanCreateVendor();
    $course = scanCreateCourse($vendor, 'mixed-spreadsheet-id');

    $this->sheetsMock
        ->shouldReceive('getWorksheetMetadata')
        ->with('mixed-spreadsheet-id')
        ->andReturn([
            ['title' => 'Exam Blueprint', 'gid' => '0', 'rowCount' => 30],
            ['title' => 'D1 Questions', 'gid' => '1', 'rowCount' => 200],
            ['title' => 'Notes', 'gid' => '2', 'rowCount' => 10],
        ]);

    // Exam Blueprint → ontology (no readTab call)
    // D1 Questions → question (readTab called, has both markers)
    $this->sheetsMock
        ->shouldReceive('readTab')
        ->with('mixed-spreadsheet-id', 'D1 Questions')
        ->andReturn([
            ['topic_concept_name', 'production_ready'], // header with both markers
        ]);

    // Notes → ignored (readTab called, missing markers)
    $this->sheetsMock
        ->shouldReceive('readTab')
        ->with('mixed-spreadsheet-id', 'Notes')
        ->andReturn([
            ['col_a', 'col_b'], // missing both markers
        ]);

    $result = $this->service->scan($course);

    expect($result['worksheets'])->toBe(3)
        ->and($result['questionCount'])->toBe(1);

    $ontologies = Worksheet::where('type', WorksheetType::Ontology)->count();
    $questions = Worksheet::where('type', WorksheetType::Question)->count();
    $ignored = Worksheet::where('type', WorksheetType::Ignored)->count();

    expect($ontologies)->toBe(1)
        ->and($questions)->toBe(1)
        ->and($ignored)->toBe(1);
});

test('worksheet scan upserts by natural key (title) — no duplicates on re-run', function () {
    $vendor = scanCreateVendor();
    $course = scanCreateCourse($vendor, 'rerun-spreadsheet-id');

    $this->sheetsMock
        ->shouldReceive('getWorksheetMetadata')
        ->with('rerun-spreadsheet-id')
        ->andReturn([
            ['title' => 'D1 Questions', 'gid' => '1', 'rowCount' => 50],
        ]);

    $this->sheetsMock
        ->shouldReceive('readTab')
        ->with('rerun-spreadsheet-id', 'D1 Questions')
        ->andReturn([['topic_concept_name', 'production_ready']]);

    // First run
    $this->service->scan($course);
    expect(Worksheet::where('inventory_course_id', $course->id)->count())->toBe(1);

    // Second run with same data → should not create duplicate
    $this->service->scan($course);
    expect(Worksheet::where('inventory_course_id', $course->id)->count())->toBe(1);
});

test('worksheet scan handles empty spreadsheet (no sheets)', function () {
    $vendor = scanCreateVendor();
    $course = scanCreateCourse($vendor, 'empty-spreadsheet-id');

    $this->sheetsMock
        ->shouldReceive('getWorksheetMetadata')
        ->with('empty-spreadsheet-id')
        ->andReturn([]);

    // Should not call readTab at all
    $this->sheetsMock
        ->shouldNotReceive('readTab');

    $result = $this->service->scan($course);

    expect($result['worksheets'])->toBe(0)
        ->and($result['questionCount'])->toBe(0);
    expect(Worksheet::count())->toBe(0);
});

// Helper functions (unique names to avoid collision with WorksheetStatisticsServiceTest)
function scanCreateVendor(): InventoryVendor
{
    $vendor = new InventoryVendor;
    $vendor->name = 'Test Vendor';
    $vendor->code = 'TV';
    $vendor->slug = 'test-vendor';
    $vendor->drive_folder_id = fake()->uuid();
    $vendor->is_active = true;
    $vendor->save();

    return $vendor;
}

function scanCreateCourse(InventoryVendor $vendor, string $spreadsheetId): InventoryCourse
{
    $course = new InventoryCourse;
    $course->inventory_vendor_id = $vendor->id;
    $course->name = 'Test Course';
    $course->code = 'TC';
    $course->slug = 'test-course';
    $course->spreadsheet_id = $spreadsheetId;
    $course->drive_folder_id = $vendor->drive_folder_id;
    $course->is_active = true;
    $course->status = InventoryCourseStatus::Discovered;
    $course->save();

    return $course;
}
