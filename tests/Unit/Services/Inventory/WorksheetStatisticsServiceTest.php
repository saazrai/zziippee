<?php

use App\Enums\InventoryCourseStatus;
use App\Enums\WorksheetType;
use App\Models\InventoryCourse;
use App\Models\InventoryVendor;
use App\Models\Worksheet;
use App\Models\WorksheetStatistic;
use App\Services\GoogleSheetsService;
use App\Services\Inventory\WorksheetStatisticsService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $sheetsMock = $this->mock(GoogleSheetsService::class);

    $this->service = new WorksheetStatisticsService(
        googleSheets: $sheetsMock,
    );

    $this->sheetsMock = $sheetsMock;
});

test('canonical stat rules compute correct counts for fully mapped ready worksheet', function () {
    $vendor = createVendor();
    $course = createCourse($vendor);
    $worksheet = createWorksheet($course, 'Questions');

    // Mock readTab to return: header + 3 data rows all ready and mapped
    $this->sheetsMock
        ->shouldReceive('readTab')
        ->with($course->spreadsheet_id, 'Questions')
        ->andReturn([
            ['production_ready', 'topic_concept_name'], // header (excluded from count)
            ['Yes', 'Domain 1.1'],
            ['Yes', 'Domain 2.3'],
            ['Yes', 'Domain 3.5'],
        ]);

    $statistic = $this->service->compute($worksheet);

    expect($statistic)->toBeInstanceOf(WorksheetStatistic::class)
        ->and($statistic->rows)->toBe(3)
        ->and($statistic->mapped)->toBe(3)
        ->and($statistic->ready)->toBe(3)
        ->and($statistic->importable)->toBe(3)
        ->and($statistic->needs_mapping)->toBe(0)
        ->and($statistic->needs_validation)->toBe(0)
        ->and($statistic->needs_regeneration)->toBe(0)
        ->and((float) $statistic->progress)->toBe(100.00);
});

test('canonical stat rules compute correct counts for worksheet needing mapping', function () {
    $vendor = createVendor();
    $course = createCourse($vendor);
    $worksheet = createWorksheet($course, 'Questions');

    // 2 rows mapped+ready, 1 row unmapped
    $this->sheetsMock
        ->shouldReceive('readTab')
        ->with($course->spreadsheet_id, 'Questions')
        ->andReturn([
            ['production_ready', 'topic_concept_name'],
            ['Yes', 'Domain 1.1'],
            ['No (needs regen)', 'Domain 2.3'],
            ['Yes', null], // unmapped → needs_mapping
        ]);

    $statistic = $this->service->compute($worksheet);

    expect($statistic->rows)->toBe(3)
        ->and($statistic->mapped)->toBe(2)
        ->and($statistic->ready)->toBe(1) // only mapped+ready counts as ready
        ->and($statistic->importable)->toBe(1)
        ->and($statistic->needs_mapping)->toBe(1)
        ->and($statistic->needs_regeneration)->toBe(1); // "No (needs regen)" starts with "No"

    expect(abs((float) $statistic->progress - 33.33))->toBeLessThan(0.01);
});

test('canonical stat rules compute correct counts for worksheet needing regeneration', function () {
    $vendor = createVendor();
    $course = createCourse($vendor);
    $worksheet = createWorksheet($course, 'Questions');

    // All rows mapped but production_ready starts with "No" → needs_regeneration
    $this->sheetsMock
        ->shouldReceive('readTab')
        ->with($course->spreadsheet_id, 'Questions')
        ->andReturn([
            ['production_ready', 'topic_concept_name'],
            ['No - validation failed', 'Domain 1.1'],
            ['No, needs work', 'Domain 2.3'], // case-insensitive "No" prefix
        ]);

    $statistic = $this->service->compute($worksheet);

    expect($statistic->rows)->toBe(2)
        ->and($statistic->mapped)->toBe(2)
        ->and($statistic->ready)->toBe(0)
        ->and($statistic->importable)->toBe(0)
        ->and($statistic->needs_mapping)->toBe(0)
        ->and($statistic->needs_regeneration)->toBe(2) // both start with "No" case-insensitive
        ->and((float) $statistic->progress)->toBe(0.00);
});

test('canonical stat rules compute correct counts for worksheet needing validation', function () {
    $vendor = createVendor();
    $course = createCourse($vendor);
    $worksheet = createWorksheet($course, 'Questions');

    // Mapped but production_ready is blank/pending → needs_validation
    $this->sheetsMock
        ->shouldReceive('readTab')
        ->with($course->spreadsheet_id, 'Questions')
        ->andReturn([
            ['production_ready', 'topic_concept_name'],
            ['Yes', 'Domain 1.1'], // ready
            ['', 'Domain 2.3'], // blank → needs_validation (mapped but not Yes/No)
            ['Partially ready', 'Domain 3.5'], // neither Yes nor starts with No → needs_validation
        ]);

    $statistic = $this->service->compute($worksheet);

    expect($statistic->rows)->toBe(3)
        ->and($statistic->mapped)->toBe(3)
        ->and($statistic->ready)->toBe(1) // only the "Yes" row
        ->and($statistic->importable)->toBe(1)
        ->and($statistic->needs_validation)->toBe(2); // blank + "Partially ready"

    expect(abs((float) $statistic->progress - 33.33))->toBeLessThan(0.01);
});

test('canonical stat rules resolve columns by header name, not fixed position', function () {
    $vendor = createVendor();
    $course = createCourse($vendor);
    $worksheet = createWorksheet($course, 'Questions');

    // Realistic layout: question text first, then topic_concept_name, then production_ready —
    // i.e. NOT in the [production_ready, topic_concept_name] order the service used to assume.
    $this->sheetsMock
        ->shouldReceive('readTab')
        ->with($course->spreadsheet_id, 'Questions')
        ->andReturn([
            ['question_text', 'topic_concept_name', 'production_ready'],
            ['What is the CIA triad?', 'Domain 1.1', 'Yes'],
            ['What is least privilege?', 'Domain 1.2', 'No - needs work'],
            ['What is defense in depth?', null, 'Yes'], // unmapped despite production_ready=Yes
        ]);

    $statistic = $this->service->compute($worksheet);

    expect($statistic->rows)->toBe(3)
        ->and($statistic->mapped)->toBe(2)
        ->and($statistic->ready)->toBe(1)
        ->and($statistic->importable)->toBe(1)
        ->and($statistic->needs_mapping)->toBe(1)
        ->and($statistic->needs_regeneration)->toBe(1);
});

test('canonical stat rules treat a missing configured column as blank rather than reading the wrong column', function () {
    $vendor = createVendor();
    $course = createCourse($vendor);
    $worksheet = createWorksheet($course, 'Questions');

    // Header is missing topic_concept_name entirely.
    $this->sheetsMock
        ->shouldReceive('readTab')
        ->with($course->spreadsheet_id, 'Questions')
        ->andReturn([
            ['question_text', 'production_ready'],
            ['What is the CIA triad?', 'Yes'],
        ]);

    $statistic = $this->service->compute($worksheet);

    expect($statistic->rows)->toBe(1)
        ->and($statistic->mapped)->toBe(0)
        ->and($statistic->needs_mapping)->toBe(1);
});

test('canonical stat rules handle zero-row worksheet', function () {
    $vendor = createVendor();
    $course = createCourse($vendor);
    $worksheet = createWorksheet($course, 'Empty');

    // Only header row, no data rows
    $this->sheetsMock
        ->shouldReceive('readTab')
        ->with($course->spreadsheet_id, 'Empty')
        ->andReturn([
            ['production_ready', 'topic_concept_name'], // header only
        ]);

    $statistic = $this->service->compute($worksheet);

    expect($statistic->rows)->toBe(0)
        ->and($statistic->mapped)->toBe(0)
        ->and($statistic->ready)->toBe(0)
        ->and($statistic->importable)->toBe(0)
        ->and((float) $statistic->progress)->toBe(0.00);
});

test('canonical stat rules exclude all-blank data rows from count', function () {
    $vendor = createVendor();
    $course = createCourse($vendor);
    $worksheet = createWorksheet($course, 'Questions');

    // 1 valid row + 2 fully-blank rows (should be excluded)
    $this->sheetsMock
        ->shouldReceive('readTab')
        ->with($course->spreadsheet_id, 'Questions')
        ->andReturn([
            ['production_ready', 'topic_concept_name'], // header
            ['Yes', 'Domain 1.1'], // valid row
            [], // blank row → excluded
            [null, null], // fully-null row → excluded
        ]);

    $statistic = $this->service->compute($worksheet);

    expect($statistic->rows)->toBe(1) // only the valid row counted
        ->and($statistic->mapped)->toBe(1)
        ->and($statistic->ready)->toBe(1)
        ->and((float) $statistic->progress)->toBe(100.00);
});

test('canonical stat rules sum invariant holds', function () {
    // Test that needs_mapping + ready + needs_regeneration + needs_validation === rows
    // for various permutations

    $testCases = [
        'all ready' => [
            'rows' => 5,
            'needs_mapping' => 0,
            'ready' => 5,
            'needs_regeneration' => 0,
            'needs_validation' => 0,
        ],
        'mixed states' => [
            'rows' => 10,
            'needs_mapping' => 2,
            'ready' => 4,
            'needs_regeneration' => 3,
            'needs_validation' => 1,
        ],
        'all unmapped' => [
            'rows' => 8,
            'needs_mapping' => 8,
            'ready' => 0,
            'needs_regeneration' => 0,
            'needs_validation' => 0,
        ],
    ];

    foreach ($testCases as $name => $case) {
        $vendor = createVendor();
        $course = createCourse($vendor);
        $worksheet = createWorksheet($course, $name);

        // Build row data that produces the expected counts
        $rows = [];
        for ($i = 0; $i < $case['needs_mapping']; $i++) {
            $rows[] = ['Yes', null]; // unmapped → needs_mapping
        }
        for ($i = 0; $i < $case['ready']; $i++) {
            $rows[] = ['Yes', "Domain {$i}"]; // mapped+ready → importable
        }
        for ($i = 0; $i < $case['needs_regeneration']; $i++) {
            $rows[] = ['No - failed', "Domain {$i}"]; // mapped+starts with No → regen
        }
        for ($i = 0; $i < $case['needs_validation']; $i++) {
            $rows[] = ['', "Domain {$i}"]; // mapped+blank → validation
        }

        $this->sheetsMock
            ->shouldReceive('readTab')
            ->with($course->spreadsheet_id, $name)
            ->andReturn(array_merge(
                [['production_ready', 'topic_concept_name']], // header
                $rows,
            ));

        $statistic = $this->service->compute($worksheet);

        expect($statistic->needs_mapping + $statistic->ready + $statistic->needs_regeneration + $statistic->needs_validation)
            ->toBe($case['rows'], "Sum invariant failed for: {$name}")
            ->and($statistic->rows)->toBe($case['rows']);
    }
});

test('canonical stat rules upsert worksheet_statistics record', function () {
    $vendor = createVendor();
    $course = createCourse($vendor);
    $worksheet = createWorksheet($course, 'Questions');

    // First call returns 1 data row (ready), second call returns 2 rows (1 ready + 1 regen)
    $callCount = 0;
    $this->sheetsMock
        ->shouldReceive('readTab')
        ->with($course->spreadsheet_id, 'Questions')
        ->andReturnUsing(function () use (&$callCount) {
            $callCount++;
            if ($callCount === 1) {
                return [
                    ['production_ready', 'topic_concept_name'],
                    ['Yes', 'Domain 1.1'],
                ];
            }

            return [
                ['production_ready', 'topic_concept_name'],
                ['Yes', 'Domain 1.1'],
                ['No - failed', 'Domain 2.3'], // now needs regen
            ];
        });

    // First compute creates the record
    $statistic = $this->service->compute($worksheet);
    expect(WorksheetStatistic::where('worksheet_id', $worksheet->id)->exists())->toBeTrue()
        ->and($statistic->needs_regeneration)->toBe(0); // first dataset has no regen rows

    // Second compute updates (upsert) — same worksheet_id, different data
    $statistic = $this->service->compute($worksheet);
    expect(WorksheetStatistic::where('worksheet_id', $worksheet->id)->count())->toBe(1)
        ->and($statistic->needs_regeneration)->toBe(1);
});

// Helper functions to create test data without verbose setup
function createVendor(): InventoryVendor
{
    $vendor = new InventoryVendor;
    $vendor->name = 'Test Vendor';
    $vendor->code = strtoupper(fake()->unique()->lexify('??????'));
    $vendor->slug = 'test-vendor-'.fake()->unique()->numberBetween(1, 1000000);
    $vendor->drive_folder_id = fake()->uuid();
    $vendor->is_active = true;
    $vendor->save();

    return $vendor;
}

function createCourse(InventoryVendor $vendor): InventoryCourse
{
    $course = new InventoryCourse;
    $course->inventory_vendor_id = $vendor->id;
    $course->name = 'Test Course';
    $course->code = strtoupper(fake()->unique()->lexify('????????'));
    $course->slug = 'test-course-'.fake()->unique()->numberBetween(1, 1000000);
    $course->spreadsheet_id = fake()->uuid();
    $course->drive_folder_id = $vendor->drive_folder_id;
    $course->is_active = true;
    $course->status = InventoryCourseStatus::Discovered;
    $course->save();

    return $course;
}

function createWorksheet(InventoryCourse $course, string $title): Worksheet
{
    $worksheet = new Worksheet;
    $worksheet->inventory_course_id = $course->id;
    $worksheet->title = $title;
    $worksheet->gid = (string) fake()->numberBetween(0, 999999999);
    $worksheet->type = WorksheetType::Question;
    $worksheet->row_count = 10;
    $worksheet->save();

    return $worksheet;
}
