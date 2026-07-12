# Google Sheets Curriculum Sync Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Add a "Sync from Google Sheets" button to the curriculum import page so admins can pull data directly from a named Google Drive spreadsheet using a service account, reusing the existing async job + SSE progress pipeline.

**Architecture:** A new `GoogleSheetsService` authenticates via service account JSON and provides two methods — Drive search by name and tab read. The `CurriculumImportController` gains a `syncFromSheets` action that fetches all 5 tabs, writes a temp XLSX in memory via PhpSpreadsheet, and dispatches the existing `ImportCurriculumJob` unchanged. The Vue page adds a button that opens a prompt pre-filled with `course.code` and reuses the existing SSE overlay.

**Tech Stack:** `google/apiclient:^2.0`, `phpoffice/phpspreadsheet` (already installed via maatwebsite/excel), Laravel Pest (feature tests), Vue 3 Composition API.

---

## File Map

| Action | Path | Responsibility |
|--------|------|----------------|
| Create | `app/Services/GoogleSheetsService.php` | Auth + Drive search by name + Sheets tab read |
| Modify | `app/Http/Controllers/Admin/Catalog/CurriculumImportController.php` | Add `syncFromSheets` method |
| Modify | `routes/admin.php` | Register new POST route |
| Modify | `config/services.php` | Add `google.sheets_credentials_path` key |
| Modify | `.env.example` | Document new env var |
| Modify | `resources/js/pages/Admin/Catalog/courses/ImportCurriculum.vue` | Add sync button + error state |
| Create | `tests/Feature/Admin/Catalog/SyncCurriculumFromSheetsTest.php` | Feature tests for controller action |

---

## Task 1: Install google/apiclient and configure credentials

**Files:**
- Modify: `composer.json` (via composer require)
- Modify: `config/services.php`
- Modify: `.env.example`

- [ ] **Step 1: Install the package**

```bash
composer require google/apiclient:^2.0
```

Expected output: Package resolves and installs without conflicts. If you see a warning about API service classes, that's normal — step 2 trims unused ones.

- [ ] **Step 2: Trim unused Google API service classes**

Add to `composer.json` to prevent composer from loading every Google API:

```json
"scripts": {
    "pre-autoload-dump": "Google\\Task\\Composer::cleanup"
},
"extra": {
    "google/apiclient-services": [
        "Drive",
        "Sheets"
    ]
}
```

Then regenerate autoload:

```bash
composer dump-autoload
```

- [ ] **Step 3: Place credentials file**

```bash
mkdir -p storage/app/google
cp /path/to/zziippee-69097baa1fb9.json storage/app/google/zziippee-69097baa1fb9.json
```

- [ ] **Step 4: Add config key to `config/services.php`**

Add inside the `'google'` array (already exists in this file):

```php
'google' => [
    'client_id' => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    'redirect' => env('GOOGLE_REDIRECT_URI'),
    'sheets_credentials_path' => env('GOOGLE_SHEETS_CREDENTIALS', 'storage/app/google/zziippee-69097baa1fb9.json'),
],
```

- [ ] **Step 5: Add to `.env.example`**

Append:

```
# Google Sheets service account (for curriculum sync)
GOOGLE_SHEETS_CREDENTIALS=storage/app/google/zziippee-69097baa1fb9.json
```

- [ ] **Step 6: Add to your local `.env`**

```
GOOGLE_SHEETS_CREDENTIALS=storage/app/google/zziippee-69097baa1fb9.json
```

- [ ] **Step 7: Commit**

```bash
git add composer.json composer.lock config/services.php .env.example
git commit -m "feat: install google/apiclient and configure sheets credentials path"
```

---

## Task 2: Implement GoogleSheetsService

**Files:**
- Create: `app/Services/GoogleSheetsService.php`
- Create: `tests/Feature/Admin/Catalog/SyncCurriculumFromSheetsTest.php` (partial — service error case)

The service uses lazy instantiation so constructing it doesn't touch the filesystem (allows easy mocking in tests).

- [ ] **Step 1: Write the failing test for missing credentials**

Create `tests/Feature/Admin/Catalog/SyncCurriculumFromSheetsTest.php`:

```php
<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\User;
use App\Services\GoogleSheetsService;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([CheckCookieConsent::class, CheckUserActive::class]);

    Permission::create(['name' => 'access admin panel']);
    $adminRole = Role::create(['name' => 'admin']);
    $adminRole->givePermissionTo('access admin panel');

    $this->adminUser = User::factory()->create(['is_active' => true]);
    $this->adminUser->assignRole('admin');

    $this->course = Course::factory()->create(['code' => 'SY0-701']);
});

test('syncFromSheets returns 422 when spreadsheet is not found', function () {
    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('findSpreadsheetByName')
            ->once()
            ->with('SY0-701')
            ->andThrow(new \RuntimeException("Google Sheets document 'SY0-701' not found in Drive."));
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.courses.sync-from-sheets', $this->course));

    $response->assertStatus(422);
    $response->assertJsonFragment(['message' => "Google Sheets document 'SY0-701' not found in Drive."]);
});
```

- [ ] **Step 2: Run test to verify it fails**

```bash
./vendor/bin/pest tests/Feature/Admin/Catalog/SyncCurriculumFromSheetsTest.php --filter="syncFromSheets returns 422"
```

Expected: FAIL — route not found or class not found.

- [ ] **Step 3: Create `app/Services/GoogleSheetsService.php`**

```php
<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;
use Google\Service\Sheets;
use RuntimeException;

class GoogleSheetsService
{
    private ?Client $googleClient = null;
    private ?Drive $driveService = null;
    private ?Sheets $sheetsService = null;

    public function findSpreadsheetByName(string $name): string
    {
        $escapedName = str_replace("'", "\\'", $name);

        $results = $this->drive()->files->listFiles([
            'q' => "name='{$escapedName}' and mimeType='application/vnd.google-apps.spreadsheet' and trashed=false",
            'fields' => 'files(id,name)',
            'pageSize' => 1,
        ]);

        $files = $results->getFiles();

        if (empty($files)) {
            throw new RuntimeException("Google Sheets document '{$name}' not found in Drive.");
        }

        return $files[0]->getId();
    }

    /** @return array<int, array<int, mixed>> */
    public function readTab(string $spreadsheetId, string $tabName): array
    {
        try {
            $response = $this->sheets()->spreadsheets_values->get($spreadsheetId, $tabName);

            return $response->getValues() ?? [];
        } catch (\Exception) {
            return [];
        }
    }

    private function drive(): Drive
    {
        return $this->driveService ??= new Drive($this->client());
    }

    private function sheets(): Sheets
    {
        return $this->sheetsService ??= new Sheets($this->client());
    }

    private function client(): Client
    {
        if ($this->googleClient !== null) {
            return $this->googleClient;
        }

        $credentialsPath = config('services.google.sheets_credentials_path');
        $absolutePath = $credentialsPath ? base_path($credentialsPath) : null;

        if (! $absolutePath || ! file_exists($absolutePath)) {
            throw new RuntimeException(
                "Google service account credentials file not found at: {$credentialsPath}"
            );
        }

        $client = new Client();
        $client->setAuthConfig($absolutePath);
        $client->setScopes([
            Sheets::SPREADSHEETS_READONLY,
            Drive::DRIVE_READONLY,
        ]);

        return $this->googleClient = $client;
    }
}
```

- [ ] **Step 4: Commit the service (tests will pass after controller is wired)**

```bash
git add app/Services/GoogleSheetsService.php
git commit -m "feat: add GoogleSheetsService with Drive search and tab read"
```

---

## Task 3: Implement syncFromSheets controller method

**Files:**
- Modify: `app/Http/Controllers/Admin/Catalog/CurriculumImportController.php`
- Modify: `routes/admin.php` (needed for tests to pass — do the route first)
- Modify: `tests/Feature/Admin/Catalog/SyncCurriculumFromSheetsTest.php`

- [ ] **Step 1: Register the route first** (required so the test can hit it)

Open `routes/admin.php` and add after the existing import-curriculum routes (around line 98):

```php
Route::post('courses/{course}/sync-from-sheets', [CurriculumImportController::class, 'syncFromSheets'])->name('courses.sync-from-sheets');
```

Also add the import at the top if not already present — `CurriculumImportController` is already imported.

- [ ] **Step 2: Add the happy-path and default-name tests**

Add to `tests/Feature/Admin/Catalog/SyncCurriculumFromSheetsTest.php`:

```php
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

    Queue::assertPushed(\App\Jobs\ImportCurriculumJob::class, fn ($job) => true);
});

test('syncFromSheets uses provided sheet_name over course code', function () {
    Queue::fake();
    Storage::fake();

    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('findSpreadsheetByName')
            ->once()
            ->with('Custom Sheet Name')
            ->andReturn('spreadsheet-id-xyz');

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
```

- [ ] **Step 3: Run tests to verify they fail**

```bash
./vendor/bin/pest tests/Feature/Admin/Catalog/SyncCurriculumFromSheetsTest.php
```

Expected: FAIL — `syncFromSheets` method not found.

- [ ] **Step 4: Add the `syncFromSheets` method to `CurriculumImportController`**

Add these use statements at the top of `CurriculumImportController.php` (if not already present):

```php
use App\Services\GoogleSheetsService;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
```

Then add the method to the class:

```php
public function syncFromSheets(Request $request, Course $course): JsonResponse
{
    $validator = Validator::make($request->all(), [
        'sheet_name' => ['nullable', 'string', 'max:255'],
        'delete_missing' => ['nullable', 'boolean'],
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $sheetName = $request->input('sheet_name') ?: $course->code;

    try {
        $googleSheets = app(GoogleSheetsService::class);
        $spreadsheetId = $googleSheets->findSpreadsheetByName($sheetName);
    } catch (\RuntimeException $e) {
        return response()->json(['message' => $e->getMessage()], 422);
    }

    $tabNames = ['Domains', 'Objectives', 'Lessons', 'Topics', 'Concepts'];
    $spreadsheet = new Spreadsheet();
    $firstSheet = true;

    foreach ($tabNames as $tabName) {
        $rows = $googleSheets->readTab($spreadsheetId, $tabName);
        if (empty($rows)) {
            continue;
        }
        if ($firstSheet) {
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle($tabName);
            $firstSheet = false;
        } else {
            $sheet = new Worksheet($spreadsheet, $tabName);
            $spreadsheet->addSheet($sheet);
        }
        $sheet->fromArray($rows, null, 'A1');
    }

    $importId = (string) Str::uuid();
    $storedPath = 'imports/curriculum/'.$importId.'.xlsx';

    Storage::makeDirectory('imports/curriculum');
    $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
    $writer->save(Storage::path($storedPath));

    CurriculumImportRun::create([
        'id' => $importId,
        'user_id' => $request->user()->id,
        'course_id' => $course->id,
        'delete_missing' => $request->boolean('delete_missing', false),
        'status' => 'queued',
        'progress' => 0,
        'total_rows' => 400,
        'original_filename' => $sheetName.' (Google Sheets)',
        'stored_path' => $storedPath,
        'file_extension' => 'xlsx',
        'message' => 'Import queued.',
    ]);

    ImportCurriculumJob::dispatch($importId);

    return response()->json([
        'importId' => $importId,
        'message' => 'Curriculum import from Google Sheets queued.',
    ]);
}
```

- [ ] **Step 5: Run tests to verify they pass**

```bash
./vendor/bin/pest tests/Feature/Admin/Catalog/SyncCurriculumFromSheetsTest.php
```

Expected: All 3 tests PASS.

- [ ] **Step 6: Run full test suite to check for regressions**

```bash
./vendor/bin/pest
```

Expected: All existing tests pass.

- [ ] **Step 7: Commit**

```bash
git add app/Http/Controllers/Admin/Catalog/CurriculumImportController.php \
        routes/admin.php \
        tests/Feature/Admin/Catalog/SyncCurriculumFromSheetsTest.php
git commit -m "feat: add syncFromSheets action to CurriculumImportController"
```

---

## Task 4: Update ImportCurriculum.vue

**Files:**
- Modify: `resources/js/pages/Admin/Catalog/courses/ImportCurriculum.vue`

No Pest tests for Vue — verify manually by running the dev server and clicking through.

The changes: add `syncError` and `syncing` refs, add a `syncFromSheets()` function, and add the button + error message to the template. The existing SSE overlay and `applyImportEvent` / `setupEventListener` functions are reused with zero modification.

- [ ] **Step 1: Add the new refs and function to the `<script setup>` block**

In the `<script setup lang="ts">` section, add after the existing `ref` declarations (around line 89):

```ts
const syncError = ref('')
const syncing = ref(false)
```

Add the `syncFromSheets` function after the `uploadFile` function (before `onUnmounted`):

```ts
const syncFromSheets = async () => {
  const name = window.prompt('Google Sheet name to sync from:', props.course.code)
  if (name === null) return

  const sheetName = name.trim() || props.course.code
  syncError.value = ''
  syncing.value = true
  uploading.value = true
  status.value = 'queued'
  errorMessages.value = []
  progressMessages.value = [`[${new Date().toLocaleTimeString('en-US', { hour12: false })}] Connecting to Google Sheets: ${sheetName}`]

  try {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
    const response = await axios.post(
      route('admin.catalog.courses.sync-from-sheets', props.course),
      { sheet_name: sheetName, delete_missing: deleteMissing.value ? '1' : '0' },
      { headers: { 'X-CSRF-TOKEN': csrfToken } }
    )
    importId.value = response.data?.importId || ''
    setupEventListener()
  } catch (err: any) {
    const msg = err?.response?.data?.message || 'Failed to connect to Google Sheets.'
    syncError.value = msg
    status.value = 'idle'
    uploading.value = false
  } finally {
    syncing.value = false
  }
}
```

- [ ] **Step 2: Add the button and error message to the template**

After the closing `</form>` tag (around line 69), add:

```html
<div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-700">
  <p class="mb-3 text-sm font-medium text-gray-700 dark:text-gray-300">Or sync directly from Google Sheets</p>
  <div v-if="syncError" class="mb-3 rounded-md bg-red-50 px-3 py-2 text-sm text-red-700 dark:bg-red-900/20 dark:text-red-300">
    {{ syncError }}
  </div>
  <button
    type="button"
    :disabled="syncing || uploading"
    class="inline-flex items-center gap-2 rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
    @click="syncFromSheets"
  >
    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
      <path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM17 13l-5 5-5-5h3V9h4v4h3z"/>
    </svg>
    {{ syncing ? 'Connecting...' : 'Sync from Google Sheets' }}
  </button>
</div>
```

- [ ] **Step 3: Test manually**

```bash
npm run dev
# in another terminal:
php artisan serve
```

Navigate to `/admin/catalog/courses/{course-slug}/import-curriculum`. Verify:
1. The "Sync from Google Sheets" button appears below the upload form
2. Clicking it opens a prompt pre-filled with the course code
3. Cancelling the prompt does nothing
4. Entering a non-existent sheet name shows the inline error message (no overlay opens)
5. Entering a valid sheet name (one shared with the service account) opens the progress overlay and streams progress

- [ ] **Step 4: Commit**

```bash
git add resources/js/pages/Admin/Catalog/courses/ImportCurriculum.vue
git commit -m "feat: add Google Sheets sync button to curriculum import page"
```

---

## Task 5: Final smoke test and cleanup

- [ ] **Step 1: Run full test suite**

```bash
./vendor/bin/pest
```

Expected: All tests pass.

- [ ] **Step 2: Run static analysis**

```bash
./vendor/bin/phpstan
```

Fix any type errors in `GoogleSheetsService` or `CurriculumImportController` if reported.

- [ ] **Step 3: Run PHP formatting**

```bash
php artisan pint
```

Commit any formatting changes:

```bash
git add -A
git commit -m "style: pint formatting"
```
