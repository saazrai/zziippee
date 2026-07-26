<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Jobs\ImportCurriculumJob;
use App\Models\Concept;
use App\Models\Course;
use App\Models\CurriculumImportRun;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Topic;
use App\Models\User;
use App\Services\CurriculumImportService;
use App\Services\GoogleSheetsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([CheckCookieConsent::class, CheckPrivacyConsent::class, CheckUserActive::class]);

    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage catalog']);
    $adminRole = Role::create(['name' => 'admin']);
    $adminRole->givePermissionTo(['access admin panel', 'manage catalog']);

    $this->adminUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $this->adminUser->assignRole('admin');

    $this->course = Course::factory()->create(['code' => 'SY0-701']);
});

test('syncFromSheets returns 422 when spreadsheet is not found', function () {
    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('findSpreadsheetByName')
            ->once()
            ->with('SY0-701')
            ->andThrow(new RuntimeException("Google Sheets document 'SY0-701' not found in Drive."));
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.courses.sync-from-sheets', $this->course));

    $response->assertStatus(422);
    // ASVS V7.4: raw exception messages are no longer echoed to the client
    // (info disclosure) — logged server-side, generic message returned instead.
    $response->assertJsonFragment(['message' => 'Import failed due to a runtime error.']);
});

test('syncFromSheets queues job and returns importId', function () {
    Queue::fake();
    Storage::fake();

    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('findSpreadsheetByName')
            ->once()
            ->with('SY0-701')
            ->andReturn('spreadsheet-id-abc');
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.courses.sync-from-sheets', $this->course));

    $response->assertStatus(200);
    $response->assertJsonStructure(['importId', 'message']);

    $importId = $response->json('importId');
    $this->assertDatabaseHas('curriculum_import_runs', [
        'id' => $importId,
        'course_id' => $this->course->id,
        'original_filename' => 'SY0-701 (Google Sheets → Domains, Objectives, Lessons, Topics, Concepts, Supporting Tasks, Supporting Task, Tasks)',
        'stored_path' => 'google-sheets:spreadsheet-id-abc:Domains,Objectives,Lessons,Topics,Concepts,Supporting Tasks,Supporting Task,Tasks',
        'status' => 'queued',
    ]);

    Queue::assertPushed(ImportCurriculumJob::class, fn ($job) => $job->getImportId() === $importId);
});

test('syncFromSheets uses provided sheet_name and tabs over course code', function () {
    Queue::fake();
    Storage::fake();

    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('findSpreadsheetByName')
            ->once()
            ->with('Custom Sheet Name')
            ->andReturn('spreadsheet-id-xyz');
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(
            route('admin.catalog.courses.sync-from-sheets', $this->course),
            ['sheet_name' => 'Custom Sheet Name', 'tabs' => ['Topics', 'Concepts']]
        );

    $response->assertStatus(200);
    $this->assertDatabaseHas('curriculum_import_runs', [
        'original_filename' => 'Custom Sheet Name (Google Sheets → Topics, Concepts)',
        'stored_path' => 'google-sheets:spreadsheet-id-xyz:Topics,Concepts',
    ]);
});

test('CurriculumImportService imports concepts and links them to topics by number', function () {
    $course = Course::factory()->create(['code' => 'TEST-101']);
    $spreadsheet = new Spreadsheet;

    // Domains
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Domains');
    $sheet->setCellValue('A1', 'domain_number');
    $sheet->setCellValue('B1', 'name');
    $sheet->setCellValue('A2', '1');
    $sheet->setCellValue('B2', 'Test Domain');

    // Objectives
    $sheet = new Worksheet($spreadsheet, 'Objectives');
    $spreadsheet->addSheet($sheet);
    $sheet->setCellValue('A1', 'domain_number');
    $sheet->setCellValue('B1', 'number');
    $sheet->setCellValue('C1', 'name');
    $sheet->setCellValue('A2', '1');
    $sheet->setCellValue('B2', '1.A');
    $sheet->setCellValue('C2', 'Test Objective');

    // Topics
    $sheet = new Worksheet($spreadsheet, 'Topics');
    $spreadsheet->addSheet($sheet);
    $sheet->setCellValue('A1', 'number');
    $sheet->setCellValue('B1', 'objective_number');
    $sheet->setCellValue('C1', 'name');
    $sheet->setCellValue('D1', 'code');
    $sheet->setCellValue('A2', '1.1');
    $sheet->setCellValue('B2', '1.A');
    $sheet->setCellValue('C2', 'Test Topic');
    $sheet->setCellValue('D2', 'Test Topic Code');

    // Concepts
    $sheet = new Worksheet($spreadsheet, 'Concepts');
    $spreadsheet->addSheet($sheet);
    $sheet->setCellValue('A1', 'topic_number');
    $sheet->setCellValue('B1', 'name');
    $sheet->setCellValue('C1', 'objective_number');
    $sheet->setCellValue('A2', '1.1');
    $sheet->setCellValue('B2', 'Test Concept');
    $sheet->setCellValue('C2', '1.A');

    $path = storage_path('app/test_import_'.uniqid().'.xlsx');
    IOFactory::createWriter($spreadsheet, 'Xlsx')->save($path);

    $service = app(CurriculumImportService::class);
    $res = $service->import($path, $course, false, fn () => null);
    @unlink($path);

    expect($res['concepts']['processed'])->toBe(1);
    expect(Concept::where('name', 'Test Concept')->exists())->toBeTrue();

    $concept = Concept::where('name', 'Test Concept')->first();
    expect($concept->topics()->count())->toBe(1);
    expect($concept->topics()->first()->name)->toBe('Test Topic');
});

test('ImportCurriculumJob downloads from Google Sheets and imports curriculum', function () {
    Storage::fake();

    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('readTab')
            ->once()
            ->with('sheet-id-123', 'Domains')
            ->andReturn([
                ['domain_number', 'name', 'weight_percentage'],
                ['1', 'Architecture', '25'],
            ]);
    });

    $run = CurriculumImportRun::create([
        'id' => (string) Str::uuid(),
        'user_id' => $this->adminUser->id,
        'course_id' => $this->course->id,
        'delete_missing' => false,
        'status' => 'queued',
        'progress' => 0,
        'total_rows' => 10,
        'original_filename' => 'Test (Google Sheets → Domains)',
        'stored_path' => 'google-sheets:sheet-id-123:Domains',
        'file_extension' => 'xlsx',
        'message' => 'Queued',
    ]);

    $job = new ImportCurriculumJob($run->id);
    $job->handle(app(CurriculumImportService::class));

    $run->refresh();
    expect($run->status)->toBe('completed');
    expect($run->created_count)->toBe(1);
    expect(DB::table('domains')->where('name', 'Architecture')->exists())->toBeTrue();
});

test('CurriculumImportService imports concepts standalone without topic collisions across courses', function () {
    $courseA = Course::factory()->create(['code' => 'COURSE-A']);
    $domainA = Domain::factory()->create(['course_id' => $courseA->id, 'number' => 1]);
    $objA = Objective::factory()->create(['domain_id' => $domainA->id, 'number' => '1.1']);
    $topicA = Topic::factory()->create(['objective_id' => $objA->id, 'order' => 1, 'name' => 'Topic in Course A']);

    $courseB = Course::factory()->create(['code' => 'COURSE-B']);
    $domainB = Domain::factory()->create(['course_id' => $courseB->id, 'number' => 1]);
    $objB = Objective::factory()->create(['domain_id' => $domainB->id, 'number' => '1.1']);
    $topicB = Topic::factory()->create(['objective_id' => $objB->id, 'order' => 1, 'name' => 'Topic in Course B']);

    $spreadsheet = new Spreadsheet;
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Concepts');
    $sheet->setCellValue('A1', 'topic_number');
    $sheet->setCellValue('B1', 'name');
    $sheet->setCellValue('C1', 'objective_number');
    $sheet->setCellValue('A2', '1.1.1');
    $sheet->setCellValue('B2', 'Standalone Concept B');
    $sheet->setCellValue('C2', '1.1');

    $path = storage_path('app/test_import_standalone_'.uniqid().'.xlsx');
    IOFactory::createWriter($spreadsheet, 'Xlsx')->save($path);

    $service = app(CurriculumImportService::class);
    $res = $service->import($path, $courseB, false, fn () => null);
    @unlink($path);

    expect($res['concepts']['processed'])->toBe(1);
    $concept = Concept::where('name', 'Standalone Concept B')->first();
    expect($concept)->not->toBeNull();
    expect($concept->topics()->count())->toBe(1);
    expect($concept->topics()->first()->id)->toBe($topicB->id);
});

test('CurriculumImportService keeps distinct topics separate when a grouping code is reused within the same objective', function () {
    $course = Course::factory()->create(['code' => 'TEST-COLLISION']);
    $spreadsheet = new Spreadsheet;

    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Domains');
    $sheet->setCellValue('A1', 'domain_number');
    $sheet->setCellValue('B1', 'name');
    $sheet->setCellValue('A2', '1');
    $sheet->setCellValue('B2', 'Test Domain');

    $sheet = new Worksheet($spreadsheet, 'Objectives');
    $spreadsheet->addSheet($sheet);
    $sheet->setCellValue('A1', 'domain_number');
    $sheet->setCellValue('B1', 'number');
    $sheet->setCellValue('C1', 'name');
    $sheet->setCellValue('A2', '1');
    $sheet->setCellValue('B2', '1.1');
    $sheet->setCellValue('C2', 'Test Objective');

    // Two distinct topics under the same objective, both authored with the same reused
    // grouping code ("ISACA Audit") — the exact real-world pattern that used to collide
    // on slug and silently overwrite/delete one of the two topics.
    $sheet = new Worksheet($spreadsheet, 'Topics');
    $spreadsheet->addSheet($sheet);
    $sheet->setCellValue('A1', 'number');
    $sheet->setCellValue('B1', 'objective_number');
    $sheet->setCellValue('C1', 'name');
    $sheet->setCellValue('D1', 'code');
    $sheet->setCellValue('A2', '1.1.1');
    $sheet->setCellValue('B2', '1.1');
    $sheet->setCellValue('C2', 'Continuous Auditing');
    $sheet->setCellValue('D2', 'ISACA Audit');
    $sheet->setCellValue('A3', '1.1.2');
    $sheet->setCellValue('B3', '1.1');
    $sheet->setCellValue('C3', 'IS Audit and Assurance Guidelines');
    $sheet->setCellValue('D3', 'ISACA Audit');

    $path = storage_path('app/test_import_collision_'.uniqid().'.xlsx');
    IOFactory::createWriter($spreadsheet, 'Xlsx')->save($path);

    $service = app(CurriculumImportService::class);
    $res = $service->import($path, $course, false, fn () => null);
    @unlink($path);

    expect($res['topics']['created'])->toBe(2);
    expect(Topic::where('name', 'Continuous Auditing')->exists())->toBeTrue();
    expect(Topic::where('name', 'IS Audit and Assurance Guidelines')->exists())->toBeTrue();
    expect(Topic::count())->toBe(2);

    // Re-importing the identical sheet must update the same two rows, not duplicate or merge them.
    $path2 = storage_path('app/test_import_collision_'.uniqid().'.xlsx');
    IOFactory::createWriter($spreadsheet, 'Xlsx')->save($path2);
    $res2 = $service->import($path2, $course, false, fn () => null);
    @unlink($path2);

    expect($res2['topics']['created'])->toBe(0);
    expect($res2['topics']['updated'])->toBe(2);
    expect(Topic::count())->toBe(2);
});
