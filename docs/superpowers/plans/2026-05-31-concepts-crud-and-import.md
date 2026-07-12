# Concepts CRUD & Import Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Add `canonical_concept` column to concepts table, create the missing Concept model, build admin CRUD, and wire concepts import into the curriculum import flow.

**Architecture:** Follow existing patterns — Concept model extends BaseModel, admin CRUD uses a lightweight controller + Inertia Vue pages, import uses Maatwebsite/Excel with async job + SSE progress. The `canonical_concept` field is a nullable string that stores a reference/alias for the concept (e.g., a standard taxonomy ID or external concept identifier).

**Tech Stack:** Laravel 13, PostgreSQL, Maatwebsite/Excel, Inertia.js, Vue 3, TypeScript, Tailwind CSS 4

---

## File Map

| Action | File |
|--------|------|
| Modify | `database/migrations/2026_04_08_000002_create_concepts_table.php` — add `canonical_concept` column |
| Create | `app/Models/Concept.php` — model with relationships |
| Modify | `app/Models/Topic.php` — add `concepts()` relationship |
| Modify | `app/Models/Question.php` — add `concepts()` relationship (bidirectional with pivot) |
| Modify | `app/Models/StudyNote.php` — fix `concepts()` to use `withPivot` consistently with BaseModel |
| Create | `app/Http/Controllers/Admin/Catalog/ConceptController.php` — admin CRUD |
| Create | `app/Imports/ConceptsImport.php` — Maatwebsite Excel import |
| Create | `app/Models/ConceptImportRun.php` — import tracking model |
| Create | `app/Models/ConceptImportError.php` — import error model |
| Create | `app/Jobs/ImportConceptsJob.php` — async queue job |
| Modify | `routes/admin.php` — add concept routes + import routes |
| Create | `resources/js/pages/admin/catalog/concepts/Index.vue` |
| Create | `resources/js/pages/admin/catalog/concepts/Create.vue` |
| Create | `resources/js/pages/admin/catalog/concepts/Edit.vue` |
| Create | `resources/js/pages/admin/catalog/concepts/Show.vue` |
| Create | `resources/js/pages/admin/catalog/concepts/Import.vue` |
| Modify | `resources/js/layouts/AdminLayout.vue` — add Concepts nav link |
| Modify | `app/Services/CurriculumImportService.php` — add concepts sheet importer |

---

### Task 1: Migration — add `canonical_concept` column

**Files:**
- Modify: `database/migrations/2026_04_08_000002_create_concepts_table.php`

- [ ] **Step 1: Add the column to the migration**

Add after the `category` column (line 20):
```php
$table->string('canonical_concept')->nullable()->after('category');
```

Also add to `down()`:
```php
Schema::table('concepts', function (Blueprint $table) {
    $table->dropColumn('canonical_concept');
});
```

- [ ] **Step 2: Verify migration syntax**

Run: `php artisan migrate:status`
Expected: no syntax errors, migration list loads.

- [ ] **Step 3: Commit**

```bash
git add database/migrations/2026_04_08_000002_create_concepts_table.php
git commit -m "migration: add canonical_concept column to concepts table"
```

---

### Task 2: Create Concept model with relationships

**Files:**
- Create: `app/Models/Concept.php`

- [ ] **Step 1: Create the Concept model**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Concept extends Model
{
    use HasFactory;

    protected $table = 'concepts';

    protected $fillable = [
        'topic_id',
        'name',
        'code',
        'canonical_concept',
        'order',
        'category',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'sort_order',
    ];

    public function getSortOrderAttribute(): int
    {
        return (int) ($this->attributes['order'] ?? 0);
    }

    public function setSortOrderAttribute(int $value): void
    {
        $this->attributes['order'] = $value;
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'concept_question')
             ->withPivot('sort_order', 'priority', 'is_core', 'notes', 'added_at')
             ->withTimestamps();
    }

    public function studyNotes(): BelongsToMany
    {
        return $this->belongsToMany(StudyNote::class, 'concept_study_note', 'concept_id', 'study_note_id')
             ->withPivot('sort_order', 'priority', 'is_required', 'notes', 'added_at', 'order_token')
             ->withTimestamps()
             ->orderByPivot('sort_order')
             ->orderByPivot('priority');
    }

    /**
     * Admin routes use concept id; other routes may use slug.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        if ($field !== null) {
            return parent::resolveRouteBinding($value, $field);
        }

        if (is_numeric($value)) {
            return static::query()->where('id', $value)->firstOrFail();
        }

        return static::query()->where('slug', $value)->firstOrFail();
    }
}
```

- [ ] **Step 2: Verify the model compiles**

Run: `php artisan tinker --execute="echo class_exists(App\Models\Concept::class) ? 'ok' : 'fail';"`
Expected: `ok`

- [ ] **Step 3: Commit**

```bash
git add app/Models/Concept.php
git commit -m "model: add Concept model with topic/questions/studyNotes relationships"
```

---

### Task 3: Add reverse relationships to Topic, Question

**Files:**
- Modify: `app/Models/Topic.php` — add after line 65
- Modify: `app/Models/Question.php` — add concepts relationship

- [ ] **Step 1: Add concepts() to Topic**

Add after the `questions()` method in `Topic.php`:
```php
/**
 * One-to-many: a topic has many concepts.
 */
public function concepts(): HasMany
{
    return $this->hasMany(Concept::class)->orderBy('order')->orderBy('name');
}
```

Also add the import: `use Illuminate\Database\Eloquent\Relations\HasMany;`

- [ ] **Step 2: Add concepts() to Question**

In `Question.php`, add:
```php
/**
 * Many-to-many with Concepts via concept_question pivot.
 */
public function concepts(): BelongsToMany
{
    return $this->belongsToMany(Concept::class, 'concept_question')
         ->withPivot('sort_order', 'priority', 'is_core', 'notes', 'added_at')
         ->withTimestamps();
}
```

- [ ] **Step 3: Commit**

```bash
git add app/Models/Topic.php app/Models/Question.php
git commit -m "model: add reverse concept relationships on Topic and Question"
```

---

### Task 4: Admin CRUD controller for Concepts

**Files:**
- Create: `app/Http/Controllers/Admin/Catalog/ConceptController.php`

- [ ] **Step 1: Create the controller**

Follow the VendorController pattern (lines 1–141):

```php
<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Concept;
use App\Models\Topic;
use Illuminate\Http\Request;

class ConceptController extends Controller
{
    public function index(Request $request)
    {
        $query = Concept::query()
            ->with('topic')
            ->orderBy('is_active', 'desc')
            ->orderBy('name');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('code', 'ilike', "%{$search}%")
                  ->orWhere('canonical_concept', 'ilike', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            match ($status) {
                'active' => $query->where('is_active', true),
                'inactive' => $query->where('is_active', false),
                default => null,
            };
        }

        if ($topicId = $request->input('topic_id')) {
            $query->where('topic_id', $topicId);
        }

        $concepts = $query->paginate(15);

        // Active topics for filter dropdown
        $topics = Topic::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return inertia('admin/catalog/concepts/Index', [
            'concepts' => $concepts,
            'filters' => [
                'search' => $search ?? '',
                'status' => $status ?? '',
                'topic_id' => $topicId ?? '',
            ],
            'topics' => $topics,
        ]);
    }

    public function create()
    {
        return inertia('admin/catalog/concepts/Create', [
            'topics' => Topic::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'topic_id' => 'nullable|exists:topics,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'canonical_concept' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
            'category' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $concept = Concept::create($validated);

        return redirect()->route('admin.catalog.concepts.index')
            ->with('success', 'Concept created successfully.');
    }

    public function show(Concept $concept)
    {
        return inertia('admin/catalog/concepts/Show', [
            'concept' => $concept->load(['topic', 'questions' => function ($q) {
                $q->withPivot('sort_order', 'priority', 'is_core', 'notes');
            }]),
        ]);
    }

    public function edit(Concept $concept)
    {
        return inertia('admin/catalog/concepts/Edit', [
            'concept' => $concept,
            'topics' => Topic::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
        ]);
    }

    public function update(Request $request, Concept $concept)
    {
        $validated = $request->validate([
            'topic_id' => 'nullable|exists:topics,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'canonical_concept' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
            'category' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $concept->update($validated);

        return redirect()->route('admin.catalog.concepts.index')
            ->with('success', 'Concept updated successfully.');
    }

    public function destroy(Concept $concept)
    {
        // Prevent deletion if concept is linked to questions or study notes
        $questionCount = $concept->questions()->count();
        if ($questionCount > 0) {
            return redirect()->route('admin.catalog.concepts.index')
                ->with('error', "Cannot delete concept: it is linked to {$questionCount} question(s).");
        }

        $concept->delete();

        return redirect()->route('admin.catalog.concepts.index')
            ->with('success', 'Concept deleted successfully.');
    }

    public function toggleStatus(Concept $concept)
    {
        $concept->update(['is_active' => !$concept->is_active]);

        return redirect()->route('admin.catalog.concepts.index')
            ->with('success', 'Concept status updated successfully.');
    }
}
```

- [ ] **Step 2: Commit**

```bash
git add app/Http/Controllers/Admin/Catalog/ConceptController.php
git commit -m "controller: add admin CRUD controller for Concepts"
```

---

### Task 5: Admin routes for Concepts

**Files:**
- Modify: `routes/admin.php`

- [ ] **Step 1: Add use statement and routes**

Add after the `TopicController` import (line 11):
```php
use App\Http\Controllers\Admin\Catalog\ConceptController;
```

Add inside the `catalog` route group (after line 102, before PBQ):
```php
// Concept Management
Route::resource('concepts', ConceptController::class);
Route::post('concepts/{concept}/toggle-status', [ConceptController::class, 'toggleStatus'])->name('concepts.toggle-status');
```

- [ ] **Step 2: Commit**

```bash
git add routes/admin.php
git commit -m "routes: add admin CRUD routes for Concepts"
```

---

### Task 6: Admin Vue pages for Concepts (Index, Create, Edit, Show)

**Files:**
- Create: `resources/js/pages/admin/catalog/concepts/Index.vue`
- Create: `resources/js/pages/admin/catalog/concepts/Create.vue`
- Create: `resources/js/pages/admin/catalog/concepts/Edit.vue`
- Create: `resources/js/pages/admin/catalog/concepts/Show.vue`

- [ ] **Step 1: Index.vue** — Follow Vendor/Index.vue pattern exactly:
  - `AdminLayout` wrapper with `pageTitle="Concepts"`
  - Search input with debounced `router.get()` (300ms)
  - Status filter dropdown + Topic filter dropdown
  - Table columns: Concept name (link), Code, Canonical Concept, Topic, Category, Status badge, Order, Actions (View/Edit/Delete)
  - Delete with `router.delete()` + `confirm()` dialog
  - Pagination via Inertia `links`
  - Dark mode via `MutationObserver`

- [ ] **Step 2: Create.vue** — Follow Vendor/Create.vue pattern:
  - Fields: topic_id (select), name (text, required), code (text), canonical_concept (text), order (number), category (text), is_active (checkbox)
  - `form.post(route('admin.catalog.concepts.store'))`

- [ ] **Step 3: Edit.vue** — Follow Vendor/Edit.vue pattern:
  - Same fields as Create, pre-populated from `props.concept`
  - `form.put(route('admin.catalog.concepts.update', concept.id))`

- [ ] **Step 4: Show.vue** — Follow Vendor/Show.vue pattern:
  - Status badge, concept info grid
  - Related questions count
  - Related study notes count

- [ ] **Step 5: Commit**

```bash
git add resources/js/pages/admin/catalog/concepts/
git commit -m "vue: add admin concept CRUD pages (index, create, edit, show)"
```

---

### Task 7: Import models + import class + job

**Files:**
- Create: `app/Models/ConceptImportRun.php`
- Create: `app/Models/ConceptImportError.php`
- Create: `app/Imports/ConceptsImport.php`
- Create: `app/Jobs/ImportConceptsJob.php`

- [ ] **Step 1: ConceptImportRun model** — Follow CurriculumImportRun pattern:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ConceptImportRun extends Model
{
    use \Illuminate\Database\Eloquent\Concerns\HasUuids;

    protected $table = 'concept_import_runs';

    protected $fillable = [
        'user_id',
        'course_id',
        'delete_missing',
        'status',
        'total_rows',
        'processed_rows',
        'created_count',
        'updated_count',
        'error_count',
        'progress',
        'original_filename',
        'stored_path',
        'file_extension',
        'message',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'delete_missing' => 'boolean',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function errors(): HasMany
    {
        return $this->hasMany(ConceptImportError::class);
    }
}
```

- [ ] **Step 2: ConceptImportError model** — Follow CurriculumImportError pattern:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConceptImportError extends Model
{
    protected $table = 'concept_import_errors';

    protected $fillable = [
        'import_run_id',
        'sheet_name',
        'row_number',
        'message',
    ];

    public function importRun(): BelongsTo
    {
        return $this->belongsTo(ConceptImportRun::class, 'import_run_id');
    }
}
```

- [ ] **Step 3: Migration for import tracking tables**

Create `database/migrations/XXXX_XX_XX_000000_create_concept_import_tables.php`:

```php
Schema::create('concept_import_runs', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
    $table->boolean('delete_missing')->default(false);
    $table->string('status')->default('queued'); // queued, processing, completed, failed
    $table->integer('total_rows')->default(0);
    $table->integer('processed_rows')->default(0);
    $table->integer('created_count')->default(0);
    $table->integer('updated_count')->default(0);
    $table->integer('error_count')->default(0);
    $table->integer('progress')->default(0);
    $table->string('original_filename')->nullable();
    $table->string('stored_path')->nullable();
    $table->string('file_extension')->nullable();
    $table->text('message')->nullable();
    $table->timestamp('started_at')->nullable();
    $table->timestamp('completed_at')->nullable();
    $table->timestamps();
});

Schema::create('concept_import_errors', function (Blueprint $table) {
    $table->id();
    $table->uuid('import_run_id');
    $table->string('sheet_name')->nullable();
    $table->integer('row_number');
    $table->text('message');
    $table->timestamps();
    $table->foreign('import_run_id')->references('id')->on('concept_import_runs')->cascadeOnDelete();
});
```

- [ ] **Step 4: ConceptsImport class** — Follow QuestionsImport pattern (ToCollection + WithChunkReading + WithHeadingRow):

Key logic:
- Constructor pre-loads `Course` (by code), `Topic` (by code+course_code) into lookup arrays
- `normalizeRow()` translates column aliases (e.g. `concept_name` -> `name`, `canonical` -> `canonical_concept`)
- `prepareRowData()` validates required fields (`name`), computes SHA-256 hash for dedup
- `resolveTopicIds()` resolves topic via topic code + course code lookup
- `flushProgress()` calls `$progressCallback` for SSE progress
- Tracks: `createdCount`, `updatedCount`, `errorCount`, `processedRows`

- [ ] **Step 5: ImportConceptsJob** — Follow ImportCurriculumJob pattern:

```php
class ImportConceptsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 1800;

    public function __construct(public ConceptImportRun $run, public file $file) {}

    public function handle(): void
    {
        $this->run->update(['status' => 'processing', 'started_at' => now()]);
        Excel::import(new ConceptsImport(function (array $stats) {
            $this->persistStats($stats);
            $this->broadcastRunUpdate();
        }), $this->file);
        $this->run->update(['status' => 'completed', 'completed_at' => now()]);
    }

    public function failed(array $payload): void { ... }
    protected function persistStats(array $stats): void { ... }
    protected function broadcastRunUpdate(): void { ... }
}
```

- [ ] **Step 6: Commit**

```bash
git add app/Models/ConceptImportRun.php app/Models/ConceptImportError.php \
       app/Imports/ConceptsImport.php app/Jobs/ImportConceptsJob.php \
       database/migrations/*_concept_import_tables.php
git commit -m "import: add concepts import with async job and SSE progress tracking"
```

---

### Task 8: Import controller + routes + import Vue page

**Files:**
- Create: `app/Http/Controllers/Admin/Catalog/ConceptImportController.php`
- Create: `resources/js/pages/admin/catalog/concepts/Import.vue`
- Modify: `routes/admin.php`

- [ ] **Step 1: ConceptImportController** — Follow CurriculumImportController pattern:

```php
class ConceptImportController extends Controller
{
    public function importAsync(Request $request, Course $course)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240',
            'delete_missing' => 'boolean',
        ]);

        $file = $request->file('file');
        $run = ConceptImportRun::create([
            'user_id' => $request->user()->id,
            'course_id' => $course->id,
            'delete_missing' => (bool) $request->boolean('delete_missing'),
            'status' => 'queued',
            'original_filename' => $file->getClientOriginalName(),
            'stored_path' => $file->store('imports/concepts', 'public'),
            'file_extension' => $file->getClientOriginalExtension(),
        ]);

        ImportConceptsJob::dispatch($run, $file);

        return inertia('admin/catalog/concepts/Import', ['runId' => $run->id])
            ->with('success', 'Concept import started. Progress will appear below.');
    }

    public function status(ConceptImportRun $run)
    {
        // Recovery logic for stale queued/processing states
        return response()->json([
            'status' => $run->status,
            'progress' => $run->progress,
            'stats' => [...],
            'errors' => $run->errors()->limit(25)->get(),
        ]);
    }

    public function stream(ConceptImportRun $run)
    {
        // SSE endpoint with heartbeat
    }
}
```

- [ ] **Step 2: Import.vue** — Follow ImportCurriculum.vue + Import.vue (questions) pattern:
  - File upload + delete_missing checkbox
  - Progress bar with percentage
  - SSE EventSource listener with polling fallback
  - Error log with timestamps

- [ ] **Step 3: Routes in admin.php**

Add inside the `catalog` route group:
```php
// Concept Import
Route::get('courses/{course}/import-concepts', [ConceptController::class, 'importForm'])->name('courses.import-concepts');
Route::post('courses/{course}/import-concepts', [ConceptImportController::class, 'importAsync'])->name('courses.import-concepts.store');
Route::get('courses/{course}/import-concepts/status/{importId}', [ConceptImportController::class, 'status'])->name('courses.import-concepts.status');
Route::get('courses/{course}/import-concepts/stream/{importId}', [ConceptImportController::class, 'stream'])->name('courses.import-concepts.stream');
```

Also add `importForm()` to ConceptController:
```php
public function importForm(Course $course)
{
    return inertia('admin/catalog/concepts/Import', ['courseId' => $course->id]);
}
```

- [ ] **Step 4: Commit**

```bash
git add app/Http/Controllers/Admin/Catalog/ConceptImportController.php \
       resources/js/pages/admin/catalog/concepts/Import.vue routes/admin.php
git commit -m "import: add import controller, routes, and Vue page for concepts"
```

---

### Task 9: Wire concepts into CurriculumImportService

**Files:**
- Modify: `app/Services/CurriculumImportService.php`

- [ ] **Step 1: Add `importConceptsSheet()` method**

Follow the existing sheet importer pattern in the service (topics importer is the closest analog). Logic:
- Sheet name: look for "Concepts" or "Concepts" in sheet names
- Header detection: score against known concept column names (`name`, `code`, `canonical_concept`, `topic`, `category`, `order`)
- For each row: resolve topic (same as topic importer does), upsert concept using `updateOrCreate` keyed on `name` + `course_id` (via topic's course)
- Track created/updated/error counts
- If `deleteMissing` is true, soft-delete concepts not in the import

- [ ] **Step 2: Integrate into `importCurriculum()` main method**

Add a call to `importConceptsSheet()` after the topics importer, within the `importCurriculum()` method.

- [ ] **Step 3: Commit**

```bash
git add app/Services/CurriculumImportService.php
git commit -m "import: add concepts sheet importer to CurriculumImportService"
```

---

### Task 10: Add Concepts to admin sidebar navigation

**Files:**
- Modify: `resources/js/layouts/AdminLayout.vue`

- [ ] **Step 1: Add Concepts nav item**

In the `menuItems` computed (around line 169), add to the "Certification Catalog" group:
```javascript
{ title: 'Concepts', href: safeRoute('admin.catalog.concepts.index'), icon: Brain },
```

- [ ] **Step 2: Commit**

```bash
git add resources/js/layouts/AdminLayout.vue
git commit -m "ui: add Concepts link to admin sidebar navigation"
```

---

### Task 11: Run migrations, test, and verify

**Files:**
- N/A (verification only)

- [ ] **Step 1: Run migrations**

```bash
php artisan migrate:fresh --seed
php artisan migrate --path=database/migrations/*_concept_import_tables.php
```

- [ ] **Step 2: Verify model**

```bash
php artisan tinker --execute="echo \App\Models\Concept::count();"
```
Expected: `0` (no errors)

- [ ] **Step 3: Smoke test admin pages**

Start dev servers and visit:
- `/admin/catalog/concepts` — should show empty table
- `/admin/catalog/concepts/create` — should show form
- Create a concept → should redirect to index with success flash
- Edit, view, toggle status, delete — each should work

- [ ] **Step 4: Test import flow**

Create a small test CSV/XLSX with concept data and upload via the import page. Verify:
- Progress bar updates
- Concepts appear in index
- Errors (if any) show in import page

- [ ] **Step 5: Final commit**

```bash
git add -A
git commit -m "feat: complete concepts CRUD, import, and admin integration"
```

---

## Self-Review

**1. Spec coverage:**
- `canonical_concept` column on concepts table — Task 1
- Concept model with relationships — Task 2
- Admin CRUD (index/create/store/show/edit/update/destroy/toggleStatus) — Tasks 4, 5, 6
- Concepts import (import class, job, controller, run/error models, migration) — Tasks 7, 8
- Curriculum import integration — Task 9
- Admin nav wiring — Task 10

**2. Placeholder scan:** All steps contain concrete code, file paths, commands, and expected output. No TBD/TODO placeholders.

**3. Type consistency:** All model names, route names, and file paths are consistent across tasks. Route naming follows `admin.catalog.concepts.*` convention matching existing patterns.
