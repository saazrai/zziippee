<?php

use App\Enums\WorksheetType;
use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Jobs\ImportQuestionsJob;
use App\Models\Course;
use App\Models\InventoryCourse;
use App\Models\Question;
use App\Models\User;
use App\Models\Worksheet;
use App\Services\GoogleSheetsService;
use App\Services\Inventory\WorksheetImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);

    Permission::firstOrCreate(['name' => 'access admin panel']);
    Permission::firstOrCreate(['name' => 'manage catalog']);

    $adminRole = Role::firstOrCreate(['name' => 'admin']);
    $adminRole->givePermissionTo(['access admin panel', 'manage catalog']);

    $this->adminUser = User::factory()->create([
        'email' => 'admin-import@example.com',
        'is_active' => true,
    ]);
    $this->adminUser->assignRole('admin');
});

test('link catalog course endpoint links inventory course to commerce catalog course', function () {
    $inventoryCourse = InventoryCourse::factory()->create([
        'catalog_course_id' => null,
    ]);
    $catalogCourse = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.inventory.courses.link-catalog', $inventoryCourse), [
            'catalog_course_id' => $catalogCourse->id,
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');
    expect($inventoryCourse->fresh()->catalog_course_id)->toBe($catalogCourse->id);
});

test('worksheet import endpoint returns error when inventory course is not linked', function () {
    $inventoryCourse = InventoryCourse::factory()->create([
        'catalog_course_id' => null,
    ]);
    $worksheet = Worksheet::factory()->create([
        'inventory_course_id' => $inventoryCourse->id,
        'type' => WorksheetType::Question,
    ]);

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.inventory.worksheets.import', $worksheet));

    $response->assertStatus(422);
    $response->assertJson([
        'message' => 'Inventory course must be linked to a catalog course before importing.',
    ]);
});

test('worksheet import endpoint delegates to WorksheetImportService and does not write domain tables', function () {
    Queue::fake();
    Storage::fake('local');

    $catalogCourse = Course::factory()->create();
    $inventoryCourse = InventoryCourse::factory()->create([
        'catalog_course_id' => $catalogCourse->id,
        'spreadsheet_id' => 'sheet_import_test_123',
    ]);
    $worksheet = Worksheet::factory()->create([
        'inventory_course_id' => $inventoryCourse->id,
        'title' => 'Domain 1 MCQs',
        'type' => WorksheetType::Question,
    ]);

    $this->mock(GoogleSheetsService::class, function (MockInterface $mock) {
        $mock->shouldReceive('readTab')
            ->once()
            ->with('sheet_import_test_123', 'Domain 1 MCQs')
            ->andReturn([
                ['production_ready', 'topic_concept_name', 'stem'],
                ['Yes', 'Topic 1 -> Concept A', 'Stem question text'],
            ]);
    });

    $initialQuestionCount = Question::count();

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.inventory.worksheets.import', $worksheet));

    $response->assertOk();
    $response->assertJsonStructure(['importId', 'message']);

    // Ensure no domain tables were modified directly by inventory controller/service
    expect(Question::count())->toBe($initialQuestionCount);

    Queue::assertPushed(ImportQuestionsJob::class);
});

test('worksheet import endpoint returns 422 with the service message when the worksheet has no data rows', function () {
    $catalogCourse = Course::factory()->create();
    $inventoryCourse = InventoryCourse::factory()->create([
        'catalog_course_id' => $catalogCourse->id,
        'spreadsheet_id' => 'sheet_empty_front_door',
    ]);
    $worksheet = Worksheet::factory()->create([
        'inventory_course_id' => $inventoryCourse->id,
        'title' => 'Empty MCQs',
        'type' => WorksheetType::Question,
    ]);

    $this->mock(GoogleSheetsService::class, function (MockInterface $mock) {
        $mock->shouldReceive('readTab')
            ->once()
            ->with('sheet_empty_front_door', 'Empty MCQs')
            ->andReturn([
                ['production_ready', 'topic_concept_name', 'stem'],
            ]);
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.inventory.worksheets.import', $worksheet));

    $response->assertStatus(422);
    $response->assertJson([
        'message' => "Worksheet 'Empty MCQs' has no data rows to import.",
    ]);
});

test('worksheet import endpoint returns a generic 500 and reports unexpected failures without leaking internals', function () {
    $catalogCourse = Course::factory()->create();
    $inventoryCourse = InventoryCourse::factory()->create([
        'catalog_course_id' => $catalogCourse->id,
    ]);
    $worksheet = Worksheet::factory()->create([
        'inventory_course_id' => $inventoryCourse->id,
        'type' => WorksheetType::Question,
    ]);

    $this->mock(WorksheetImportService::class, function (MockInterface $mock) {
        $mock->shouldReceive('import')
            ->once()
            ->andThrow(new RuntimeException('Unexpected database connection error with sensitive details'));
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.inventory.worksheets.import', $worksheet));

    $response->assertStatus(500);
    $response->assertJson([
        'message' => 'Worksheet import failed unexpectedly.',
    ]);
    expect($response->json('message'))->not->toContain('sensitive details');
});
