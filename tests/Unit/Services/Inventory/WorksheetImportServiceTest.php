<?php

use App\Enums\WorksheetType;
use App\Jobs\ImportCurriculumJob;
use App\Jobs\ImportQuestionsJob;
use App\Models\Course;
use App\Models\CurriculumImportRun;
use App\Models\InventoryCourse;
use App\Models\QuestionImportRun;
use App\Models\User;
use App\Models\Worksheet;
use App\Services\GoogleSheetsService;
use App\Services\Inventory\WorksheetImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;
use PhpOffice\PhpSpreadsheet\IOFactory;

uses(RefreshDatabase::class);

test('import throws exception if inventory course is not linked to a catalog course', function () {
    $user = User::factory()->create();
    $inventoryCourse = InventoryCourse::factory()->create([
        'catalog_course_id' => null,
    ]);
    $worksheet = Worksheet::factory()->create([
        'inventory_course_id' => $inventoryCourse->id,
        'type' => WorksheetType::Question,
    ]);

    $service = app(WorksheetImportService::class);

    expect(fn () => $service->import($worksheet, $user))
        ->toThrow(InvalidArgumentException::class, 'Inventory course is not linked to a catalog course.');
});

test('import throws exception if question worksheet has no data rows', function () {
    $user = User::factory()->create();
    $catalogCourse = Course::factory()->create();
    $inventoryCourse = InventoryCourse::factory()->create([
        'catalog_course_id' => $catalogCourse->id,
        'spreadsheet_id' => 'sheet_empty_123',
    ]);
    $worksheet = Worksheet::factory()->create([
        'inventory_course_id' => $inventoryCourse->id,
        'title' => 'Empty MCQs',
        'type' => WorksheetType::Question,
    ]);

    $this->mock(GoogleSheetsService::class, function (MockInterface $mock) {
        $mock->shouldReceive('readTab')
            ->once()
            ->with('sheet_empty_123', 'Empty MCQs')
            ->andReturn([
                ['production_ready', 'topic_concept_name', 'stem'],
            ]);
    });

    $service = app(WorksheetImportService::class);

    expect(fn () => $service->import($worksheet, $user))
        ->toThrow(InvalidArgumentException::class, "Worksheet 'Empty MCQs' has no data rows to import.");
});

test('import creates QuestionImportRun and dispatches ImportQuestionsJob for question worksheet', function () {
    Queue::fake();
    Storage::fake('local');

    $user = User::factory()->create();
    $catalogCourse = Course::factory()->create();
    $inventoryCourse = InventoryCourse::factory()->create([
        'catalog_course_id' => $catalogCourse->id,
        'spreadsheet_id' => 'sheet_test_123',
    ]);
    $worksheet = Worksheet::factory()->create([
        'inventory_course_id' => $inventoryCourse->id,
        'title' => 'Domain 1 MCQs',
        'type' => WorksheetType::Question,
    ]);

    $this->mock(GoogleSheetsService::class, function (MockInterface $mock) {
        $mock->shouldReceive('readTab')
            ->once()
            ->with('sheet_test_123', 'Domain 1 MCQs')
            ->andReturn([
                ['production_ready', 'topic_concept_name', 'stem'],
                ['Yes', 'Topic 1 -> Concept A', 'What is 2+2?'],
            ]);
    });

    $service = app(WorksheetImportService::class);
    $importId = $service->import($worksheet, $user);

    expect($importId)->toBeString();
    expect(QuestionImportRun::find($importId))->not->toBeNull();

    $run = QuestionImportRun::find($importId);
    expect($run->user_id)->toBe($user->id);
    expect($run->course_id)->toBe($catalogCourse->id);
    expect($run->status)->toBe('queued');
    expect($run->total_rows)->toBe(1);

    Queue::assertPushed(ImportQuestionsJob::class, function (ImportQuestionsJob $job) use ($importId) {
        $reflection = new ReflectionProperty($job, 'importId');

        return $reflection->getValue($job) === $importId;
    });
});

test('import writes a real xlsx whose header matches the production sheet layout verbatim', function () {
    // Verified against the actual CISSP "D1" worksheet header via the Sheets API
    // (production_ready and topic_concept_name are markers only, not the sole
    // resolution columns — concept_number/course_code/topic_number etc. are also
    // present). WorksheetImportService must pass all of them through unchanged.
    Queue::fake();
    Storage::fake('local');

    $user = User::factory()->create();
    $catalogCourse = Course::factory()->create();
    $inventoryCourse = InventoryCourse::factory()->create([
        'catalog_course_id' => $catalogCourse->id,
        'spreadsheet_id' => 'sheet_real_layout',
    ]);
    $worksheet = Worksheet::factory()->create([
        'inventory_course_id' => $inventoryCourse->id,
        'title' => 'D1',
        'type' => WorksheetType::Question,
    ]);

    $realHeader = [
        'content', 'options', 'correct_options', 'justifications', 'bloom_level',
        'difficulty_level', 'is_free', 'type_id', 'course_code', 'domain_number',
        'objective_number', 'topic_number', 'concept_number', 'topic_concept_name',
        'production_ready',
    ];
    $realRow = [
        'What is the primary goal of the CIA triad?', '["A", "B", "C", "D"]', '["A"]', '["Because A"]', 'Apply',
        '3', '0', '1', 'CISSP', '1',
        '1', '1', '1', 'Domain 1 -> Objective 1 -> Topic 1 -> Concept 1',
        'Yes',
    ];

    $this->mock(GoogleSheetsService::class, function (MockInterface $mock) use ($realHeader, $realRow) {
        $mock->shouldReceive('readTab')
            ->once()
            ->with('sheet_real_layout', 'D1')
            ->andReturn([$realHeader, $realRow]);
    });

    $service = app(WorksheetImportService::class);
    $importId = $service->import($worksheet, $user);

    $run = QuestionImportRun::find($importId);
    expect($run)->not->toBeNull()
        ->and($run->total_rows)->toBe(1);

    $spreadsheet = IOFactory::load(Storage::path($run->stored_path));
    $writtenRows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);
    $spreadsheet->disconnectWorksheets();

    expect($writtenRows[0])->toBe($realHeader)
        ->and($writtenRows[1])->toBe($realRow);
});

test('import creates CurriculumImportRun and dispatches ImportCurriculumJob for ontology worksheet', function () {
    Queue::fake();

    $user = User::factory()->create();
    $catalogCourse = Course::factory()->create();
    $inventoryCourse = InventoryCourse::factory()->create([
        'catalog_course_id' => $catalogCourse->id,
        'spreadsheet_id' => 'sheet_test_456',
    ]);
    $worksheet = Worksheet::factory()->create([
        'inventory_course_id' => $inventoryCourse->id,
        'title' => 'Domains',
        'type' => WorksheetType::Ontology,
        'row_count' => 8,
    ]);

    $service = app(WorksheetImportService::class);
    $importId = $service->import($worksheet, $user);

    expect($importId)->toBeString();
    expect(CurriculumImportRun::find($importId))->not->toBeNull();

    $run = CurriculumImportRun::find($importId);
    expect($run->user_id)->toBe($user->id);
    expect($run->course_id)->toBe($catalogCourse->id);
    expect($run->status)->toBe('queued');
    expect($run->total_rows)->toBe(8);
    expect($run->stored_path)->toBe('google-sheets:sheet_test_456:Domains');

    Queue::assertPushed(ImportCurriculumJob::class, function (ImportCurriculumJob $job) use ($importId) {
        $reflection = new ReflectionProperty($job, 'importId');

        return $reflection->getValue($job) === $importId;
    });
});
