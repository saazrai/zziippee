<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Question;
use App\Models\User;
use App\Services\GoogleSheetsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    $this->course = Course::factory()->create(['code' => 'SY0-701', 'name' => 'CompTIA Security+']);
});

test('compare index renders comparison dashboard page', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.sync.courses.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->component('admin/catalog/courses/Compare')
        ->has('courses')
    );
});

test('compare index includes db-only stat counts per course for the status cards', function () {
    $domain = Domain::factory()->create([
        'course_id' => $this->course->id,
        'number' => 1,
        'name' => 'General Security Concepts',
    ]);

    $objective = Objective::factory()->create([
        'domain_id' => $domain->id,
        'code' => '1.1',
        'name' => 'Compare and contrast security controls',
    ]);

    $q1 = Question::factory()->create(['status' => 'published']);
    $q2 = Question::factory()->create(['status' => 'draft']);
    $domain->questions()->attach([$q1->id, $q2->id]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.sync.courses.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->component('admin/catalog/courses/Compare')
        ->has('courses.0.stats')
        ->where('courses.0.stats.domains', 1)
        ->where('courses.0.stats.questions_total', 2)
        ->where('courses.0.stats.questions_published', 1)
        ->where('courses.0.stats.questions_draft', 1)
    );
});

test('compare index does not contact google sheets to build the status cards', function () {
    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldNotReceive('findSpreadsheetByName');
        $mock->shouldNotReceive('readTab');
    });

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.sync.courses.index'));

    $response->assertStatus(200);
});

test('legacy compare index redirects to new sync courses index', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.courses.compare.index', ['course_id' => $this->course->id]));

    $response->assertRedirect(route('admin.sync.courses.index', ['course_id' => $this->course->id]));
});

test('compare endpoint returns 422 error when google sheet is not found', function () {
    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('findSpreadsheetByName')
            ->once()
            ->with('SY0-701')
            ->andThrow(new RuntimeException("Google Sheets document 'SY0-701' not found."));
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.sync.courses.run', $this->course->id), [
            'sheet_name' => 'SY0-701',
            'refresh' => true,
        ]);

    $response->assertStatus(422);
    $response->assertJsonPath('error', true);
    // ASVS V7.4: CourseCompareController no longer echoes the raw exception
    // message back to the client (info disclosure) — it logs server-side and
    // returns a generic message instead.
    $response->assertJsonPath('message', 'Import failed due to a runtime error.');
});

test('compare endpoint inspects google sheets tabs and computes accurate database readiness statistics', function () {
    $domain = Domain::factory()->create([
        'course_id' => $this->course->id,
        'number' => 1,
        'name' => 'General Security Concepts',
        'weight_percentage' => 12,
    ]);

    $objective = Objective::factory()->create([
        'domain_id' => $domain->id,
        'code' => '1.1',
        'name' => 'Compare and contrast security controls',
    ]);

    // Create 2 published questions and 1 draft question for this domain
    $q1 = Question::factory()->create(['status' => 'published']);
    $q2 = Question::factory()->create(['status' => 'published']);
    $q3 = Question::factory()->create(['status' => 'draft']);

    $domain->questions()->attach([$q1->id, $q2->id, $q3->id]);

    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('findSpreadsheetByName')
            ->once()
            ->with('SY0-701')
            ->andReturn('sheet-id-xyz');

        $mock->shouldReceive('readTab')
            ->with('sheet-id-xyz', 'Domains')
            ->andReturn([
                ['Domain Number', 'Domain Name', 'Weight'],
                ['1', 'General Security Concepts', '12'],
            ]);

        $mock->shouldReceive('readTab')
            ->with('sheet-id-xyz', 'Objectives')
            ->andReturn([
                ['Domain Number', 'Objective Number', 'Name'],
                ['1', '1', 'Compare controls'],
            ]);

        $mock->shouldReceive('readTab')
            ->with('sheet-id-xyz', 'Lessons')
            ->andReturn([]);

        $mock->shouldReceive('readTab')
            ->with('sheet-id-xyz', 'Topics')
            ->andReturn([]);

        $mock->shouldReceive('readTab')
            ->with('sheet-id-xyz', 'Concepts')
            ->andReturn([]);

        $mock->shouldReceive('readTab')
            ->with('sheet-id-xyz', 'Supporting Tasks')
            ->andReturn([]);

        $mock->shouldReceive('readTab')
            ->with('sheet-id-xyz', 'Supporting Task')
            ->andReturn([]);

        $mock->shouldReceive('readTab')
            ->with('sheet-id-xyz', 'Tasks')
            ->andReturn([]);

        $mock->shouldReceive('readTab')
            ->with('sheet-id-xyz', 'Questions')
            ->andReturn([]);

        $mock->shouldReceive('readTab')
            ->with('sheet-id-xyz', 'MCQs')
            ->andReturn([
                ['ID', 'Question', 'Answer'],
                ['q1', 'What is CIA?', 'A'],
                ['q2', 'What is AAA?', 'B'],
            ]);

        // D1 to D10
        for ($i = 1; $i <= 10; $i++) {
            $mock->shouldReceive('readTab')
                ->with('sheet-id-xyz', "D{$i}")
                ->andReturn($i === 1 ? [['ID', 'Question'], ['q3', 'What is PKI?']] : []);
        }
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.sync.courses.run', $this->course->id), [
            'sheet_name' => 'SY0-701',
            'refresh' => true,
        ]);

    $response->assertStatus(200);
    $response->assertJsonPath('db.domains.count', 1);
    $response->assertJsonPath('db.objectives.count', 1);
    $response->assertJsonPath('db.lessons.count', 0);
    $response->assertJsonPath('db.concepts.count', 0);
    $response->assertJsonPath('db.supporting_tasks.count', 0);
    $response->assertJsonPath('db.questions.total', 3);
    $response->assertJsonPath('db.questions.published', 2);
    $response->assertJsonPath('db.questions.draft', 1);
    $response->assertJsonPath('db.questions.by_domain.0.domain_number', 1);
    $response->assertJsonPath('db.questions.by_domain.0.published', 2);
    $response->assertJsonPath('sheet.sheet_name', 'SY0-701');
    $response->assertJsonPath('sheet.tabs.Domains.row_count', 1);
    $response->assertJsonPath('sheet.tabs.Objectives.row_count', 1);
    $response->assertJsonPath('sheet.tabs.MCQs.row_count', 2);
    $response->assertJsonPath('sheet.tabs.D1.row_count', 1);
    $response->assertJsonPath('sheet.total_mcqs', 3);
});
