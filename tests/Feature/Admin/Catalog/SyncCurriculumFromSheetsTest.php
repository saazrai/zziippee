<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Jobs\ImportCurriculumJob;
use App\Models\Course;
use App\Models\User;
use App\Services\GoogleSheetsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([CheckCookieConsent::class, CheckPrivacyConsent::class, CheckUserActive::class]);

    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage catalog']);
    $adminRole = Role::create(['name' => 'admin']);
    $adminRole->givePermissionTo(['access admin panel', 'manage catalog']);

    $this->adminUser = User::factory()->create(['is_active' => true]);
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
    $response->assertJsonFragment(['message' => "Google Sheets document 'SY0-701' not found in Drive."]);
});

test('syncFromSheets queues job and returns importId', function () {
    Queue::fake();
    Storage::fake();

    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('findSpreadsheetByName')
            ->once()
            ->with('SY0-701')
            ->andReturn('spreadsheet-id-abc');

        $mock->shouldReceive('readTab')
            ->with('spreadsheet-id-abc', 'Domains')
            ->andReturn([['Domain Number', 'Domain Name', 'Weight'], ['1', 'Security', '20']]);

        $mock->shouldReceive('readTab')
            ->with('spreadsheet-id-abc', 'Objectives')->andReturn([]);
        $mock->shouldReceive('readTab')
            ->with('spreadsheet-id-abc', 'Lessons')->andReturn([]);
        $mock->shouldReceive('readTab')
            ->with('spreadsheet-id-abc', 'Topics')->andReturn([]);
        $mock->shouldReceive('readTab')
            ->with('spreadsheet-id-abc', 'Concepts')->andReturn([]);
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.courses.sync-from-sheets', $this->course));

    $response->assertStatus(200);
    $response->assertJsonStructure(['importId', 'message']);

    $importId = $response->json('importId');
    $this->assertDatabaseHas('curriculum_import_runs', [
        'id' => $importId,
        'course_id' => $this->course->id,
        'original_filename' => 'SY0-701 (Google Sheets)',
        'status' => 'queued',
    ]);

    Queue::assertPushed(ImportCurriculumJob::class, fn ($job) => $job->getImportId() === $importId);
    Storage::assertExists('imports/curriculum/'.$importId.'.xlsx');
});

test('syncFromSheets uses provided sheet_name over course code', function () {
    Queue::fake();
    Storage::fake();

    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('findSpreadsheetByName')
            ->once()
            ->with('Custom Sheet Name')
            ->andReturn('spreadsheet-id-xyz');

        $mock->shouldReceive('readTab')
            ->with('spreadsheet-id-xyz', 'Domains')
            ->andReturn([['Domain Number', 'Domain Name'], ['1', 'Security']]);
        $mock->shouldReceive('readTab')->andReturn([]);
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(
            route('admin.catalog.courses.sync-from-sheets', $this->course),
            ['sheet_name' => 'Custom Sheet Name']
        );

    $response->assertStatus(200);
    $this->assertDatabaseHas('curriculum_import_runs', [
        'original_filename' => 'Custom Sheet Name (Google Sheets)',
    ]);
});
