<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Jobs\ImportQuestionsJob;
use App\Models\Course;
use App\Models\User;
use App\Services\GoogleSheetsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([CheckCookieConsent::class, CheckPrivacyConsent::class, CheckUserActive::class]);

    Permission::create(['name' => 'access admin panel']);
    $adminRole = Role::create(['name' => 'admin']);
    $adminRole->givePermissionTo('access admin panel');

    $this->adminUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $this->adminUser->assignRole('admin');
});

$header = ['content', 'type_id', 'difficulty', 'options', 'correct_options'];
$row1 = ['Q1 content', '1', '2', '["A","B"]', '["A"]'];
$row2 = ['Q2 content', '1', '2', '["C","D"]', '["C"]'];
$row3 = ['Q3 content', '1', '2', '["E","F"]', '["E"]'];

// ── single tab (existing behaviour) ──────────────────────────────────────────

test('single tab: queues job and returns importId', function () use ($header, $row1) {
    Queue::fake();
    Storage::fake();

    $this->mock(GoogleSheetsService::class, function ($mock) use ($header, $row1) {
        $mock->shouldReceive('findSpreadsheetByName')->with('CISSP (2024)')->andReturn('sheet-id');
        $mock->shouldReceive('readTab')->with('sheet-id', 'D1')->andReturn([$header, $row1]);
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.content.questions.sync-from-sheets'), [
            'spreadsheet_name' => 'CISSP (2024)',
            'sheet_name' => 'D1',
        ]);

    $response->assertStatus(200);
    $response->assertJsonStructure(['importId', 'message']);

    $importId = $response->json('importId');
    $this->assertDatabaseHas('question_import_runs', [
        'id' => $importId,
        'total_rows' => 1,
        'original_filename' => 'CISSP (2024) (Google Sheets → D1)',
        'status' => 'queued',
    ]);
    Queue::assertPushed(ImportQuestionsJob::class);
    Storage::assertExists('imports/'.$importId.'.xlsx');
});

// ── multiple tabs ─────────────────────────────────────────────────────────────

test('multiple tabs: merges rows into one run with combined total', function () use ($header, $row1, $row2, $row3) {
    Queue::fake();
    Storage::fake();

    $this->mock(GoogleSheetsService::class, function ($mock) use ($header, $row1, $row2, $row3) {
        $mock->shouldReceive('findSpreadsheetByName')->with('CISSP (2024)')->andReturn('sheet-id');
        $mock->shouldReceive('readTab')->with('sheet-id', 'D1')->andReturn([$header, $row1]);
        $mock->shouldReceive('readTab')->with('sheet-id', 'D2')->andReturn([$header, $row2]);
        $mock->shouldReceive('readTab')->with('sheet-id', 'D3')->andReturn([$header, $row3]);
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.content.questions.sync-from-sheets'), [
            'spreadsheet_name' => 'CISSP (2024)',
            'sheet_name' => 'D1, D2, D3',
        ]);

    $response->assertStatus(200);

    $importId = $response->json('importId');
    $this->assertDatabaseHas('question_import_runs', [
        'id' => $importId,
        'total_rows' => 3,
        'original_filename' => 'CISSP (2024) (Google Sheets → D1, D2, D3)',
        'status' => 'queued',
    ]);
    Queue::assertPushed(ImportQuestionsJob::class, 1);
});

test('multiple tabs: subsequent tabs have their header row stripped before merge', function () use ($header, $row1, $row2) {
    Queue::fake();
    Storage::fake();

    $this->mock(GoogleSheetsService::class, function ($mock) use ($header, $row1, $row2) {
        $mock->shouldReceive('findSpreadsheetByName')->andReturn('sheet-id');
        // D1 has header + row1, D2 has header + row2
        $mock->shouldReceive('readTab')->with('sheet-id', 'D1')->andReturn([$header, $row1]);
        $mock->shouldReceive('readTab')->with('sheet-id', 'D2')->andReturn([$header, $row2]);
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.content.questions.sync-from-sheets'), [
            'spreadsheet_name' => 'CISSP (2024)',
            'sheet_name' => 'D1, D2',
        ]);

    $response->assertStatus(200);

    // 1 header + 2 data rows → total_rows = 2
    $this->assertDatabaseHas('question_import_runs', ['total_rows' => 2]);
});

test('multiple tabs: aligns columns by header name when tabs have different layouts', function () {
    Queue::fake();
    Storage::fake();

    // "D1" mirrors the AAISM "Copy"/"QnA" tabs: content is column 0, is_exam is column 5.
    $d1Header = ['content', 'type_id', 'difficulty', 'options', 'correct_options', 'is_exam'];
    $d1Row = ['Q1 content', '1', '2', '["A","B"]', '["A"]', '1'];

    // "D2" mirrors the AAISM "ET" tab: an extra leading "url" column shifts every
    // other column one position to the right relative to D1.
    $d2Header = ['url', 'content', 'type_id', 'difficulty', 'options', 'correct_options', 'is_exam'];
    $d2Row = ['https://example.com/q2', 'Q2 content', '1', '2', '["C","D"]', '["C"]', '1'];

    $this->mock(GoogleSheetsService::class, function ($mock) use ($d1Header, $d1Row, $d2Header, $d2Row) {
        $mock->shouldReceive('findSpreadsheetByName')->andReturn('sheet-id');
        $mock->shouldReceive('readTab')->with('sheet-id', 'D1')->andReturn([$d1Header, $d1Row]);
        $mock->shouldReceive('readTab')->with('sheet-id', 'D2')->andReturn([$d2Header, $d2Row]);
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.content.questions.sync-from-sheets'), [
            'spreadsheet_name' => 'AAISM',
            'sheet_name' => 'D1, D2',
        ]);

    $response->assertStatus(200);

    $importId = $response->json('importId');
    $storedPath = 'imports/'.$importId.'.xlsx';
    Storage::assertExists($storedPath);

    $sheet = IOFactory::createReaderForFile(Storage::path($storedPath))
        ->load(Storage::path($storedPath))
        ->getActiveSheet();
    $rows = $sheet->toArray();

    $mergedHeader = $rows[0];
    $contentIdx = array_search('content', $mergedHeader, true);
    $isExamIdx = array_search('is_exam', $mergedHeader, true);

    expect($contentIdx)->not->toBeFalse();
    expect($isExamIdx)->not->toBeFalse();
    // Exactly one "is_exam" column in the merged header — not shifted into a
    // different name by D2's extra "url" column.
    $nonEmptyHeader = array_map('strval', array_filter($mergedHeader, fn ($v) => $v !== null && $v !== ''));
    expect(array_count_values($nonEmptyHeader)['is_exam'] ?? 0)->toBe(1);

    // D1's row (no url column) keeps its own values under the shared header.
    expect($rows[1][$contentIdx])->toBe('Q1 content');
    expect($rows[1][$isExamIdx])->toBe('1');

    // D2's row (with the extra leading url column) must NOT have its content
    // shifted into the url slot, and its is_exam value must land correctly.
    expect($rows[2][$contentIdx])->toBe('Q2 content');
    expect($rows[2][$isExamIdx])->toBe('1');
});

test('multiple tabs: returns 422 with tab name when one tab is empty', function () use ($header, $row1) {
    $this->mock(GoogleSheetsService::class, function ($mock) use ($header, $row1) {
        $mock->shouldReceive('findSpreadsheetByName')->andReturn('sheet-id');
        $mock->shouldReceive('readTab')->with('sheet-id', 'D1')->andReturn([$header, $row1]);
        $mock->shouldReceive('readTab')->with('sheet-id', 'D2')->andReturn([]);
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.content.questions.sync-from-sheets'), [
            'spreadsheet_name' => 'CISSP (2024)',
            'sheet_name' => 'D1, D2',
        ]);

    $response->assertStatus(422);
    $response->assertJsonFragment(['message' => 'No data found in the Google Sheet "D2" in spreadsheet "CISSP (2024)".']);
});

test('multiple tabs: returns 422 with tab name when one tab has only a header', function () use ($header, $row1) {
    $this->mock(GoogleSheetsService::class, function ($mock) use ($header, $row1) {
        $mock->shouldReceive('findSpreadsheetByName')->andReturn('sheet-id');
        $mock->shouldReceive('readTab')->with('sheet-id', 'D1')->andReturn([$header, $row1]);
        $mock->shouldReceive('readTab')->with('sheet-id', 'D2')->andReturn([$header]);
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.content.questions.sync-from-sheets'), [
            'spreadsheet_name' => 'CISSP (2024)',
            'sheet_name' => 'D1, D2',
        ]);

    $response->assertStatus(422);
    $response->assertJsonPath('message', fn ($msg) => str_contains($msg, 'D2'));
});

test('prerequisite: returns 422 when curriculum hierarchy sheets are present but not yet imported into DB', function () {
    $course = Course::factory()->create(['code' => 'CISSP (2024)']);

    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('findSpreadsheetByName')->with('CISSP (2024)')->andReturn('sheet-id');
        $mock->shouldReceive('getTabNames')->with('sheet-id')->andReturn(['Domains', 'Objectives', 'D1']);
        // Domains tab has 1 header + 2 data rows (sheetCount = 2, while db count is 0)
        $mock->shouldReceive('readTab')->with('sheet-id', 'Domains')->andReturn([
            ['id', 'name'],
            ['1', 'Domain 1'],
            ['2', 'Domain 2'],
        ]);
        $mock->shouldReceive('readTab')->with('sheet-id', 'Objectives')->andReturn([
            ['id', 'name'],
        ]);
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.content.questions.sync-from-sheets'), [
            'spreadsheet_name' => 'CISSP (2024)',
            'sheet_name' => 'D1',
            'course_id' => $course->id,
        ]);

    $response->assertStatus(422);
    $response->assertJsonPath('message', fn ($msg) => str_contains($msg, 'Please import curriculum hierarchy first') && str_contains($msg, 'Domains (0/2 in DB)'));
});
