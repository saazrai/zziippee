# Curriculum Question Architecture Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace `question_topic`, `question_objective`, and `concept_question` pivot tables with a single polymorphic `questionables` table; remove `topic.domain_id`; drop `concept_study_note`.

**Architecture:** A new `questionables` table allows questions to be mapped to any curriculum level (Concept, Topic, Objective, Domain, Course) with a single row per mapping. A `HasQuestions` trait adds `questions()` morphToMany to all five curriculum models. A `QuestionPoolService` encapsulates the UNION DISTINCT exam pool resolution logic. Topic hierarchy goes through `objective_id` — `domain_id` is dropped; domain is now always derived via `topic → objective → domain`.

**Tech Stack:** Laravel 13, Eloquent morphToMany/morphedByMany, Pest/PHPUnit, PostgreSQL. Project convention: modify original migration files then run `php artisan migrate:fresh --seed`.

---

## File Map

**Create:**
- `app/Traits/HasQuestions.php`
- `app/Services/QuestionPoolService.php`
- `tests/Feature/QuestionMorphTest.php`
- `tests/Feature/QuestionPoolServiceTest.php`

**Modify (migrations):**
- `database/migrations/2026_04_04_000008_create_topics_table.php` — remove `domain_id`, change unique to `(objective_id, slug)`
- `database/migrations/2026_04_07_194646_create_questions_table.php` — remove `concept_question` FK block
- `database/migrations/2026_04_08_000003_create_concept_question_table.php` — replace with `questionables` table
- `database/migrations/2026_04_08_000004_create_concept_study_note_table.php` — gut to no-op
- `database/migrations/2026_04_11_093541_create_question_topic_table.php` — gut to no-op
- `database/migrations/2026_05_27_000001_create_question_objective_table.php` — gut to no-op

**Modify (models):**
- `app/Models/Concept.php`
- `app/Models/Topic.php`
- `app/Models/Objective.php`
- `app/Models/Domain.php`
- `app/Models/Course.php`
- `app/Models/Question.php`
- `app/Models/StudyNote.php`

**Modify (services / engine / controller):**
- `app/Services/ExamQuestionSelectionService.php`
- `app/Exam/Engines/LinearPracticeEngine.php`
- `app/Http/Controllers/Learn/ExamsController.php`
- `app/Services/CurriculumImportService.php`

---

## Task 1: Gut dead pivot migrations

**Files:**
- Modify: `database/migrations/2026_04_08_000004_create_concept_study_note_table.php`
- Modify: `database/migrations/2026_04_11_093541_create_question_topic_table.php`
- Modify: `database/migrations/2026_05_27_000001_create_question_objective_table.php`

- [ ] **Step 1: Gut concept_study_note migration to a no-op**

Replace the entire file content:

```php
<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void {}

    public function down(): void {}
};
```

- [ ] **Step 2: Gut question_topic migration to a no-op**

Same no-op template as above in `2026_04_11_093541_create_question_topic_table.php`.

- [ ] **Step 3: Gut question_objective migration to a no-op**

Same no-op template in `2026_05_27_000001_create_question_objective_table.php`.

---

## Task 2: Replace concept_question migration with questionables

**Files:**
- Modify: `database/migrations/2026_04_08_000003_create_concept_question_table.php`

- [ ] **Step 1: Replace file content**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questionables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->unsignedBigInteger('questionable_id');
            $table->string('questionable_type');
            $table->tinyInteger('sort_order')->default(0);
            $table->tinyInteger('priority')->default(0);
            $table->boolean('is_core')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['question_id', 'questionable_type', 'questionable_id'], 'questionables_unique');
            $table->index(['questionable_type', 'questionable_id'], 'questionables_poly_index');
            $table->index('question_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questionables');
    }
};
```

---

## Task 3: Remove domain_id from topics migration

**Files:**
- Modify: `database/migrations/2026_04_04_000008_create_topics_table.php`

- [ ] **Step 1: Replace file content**

Remove `domain_id` FK, make `objective_id` NOT NULL, change unique constraint from `(domain_id, slug)` to `(objective_id, slug)`:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('objective_id')->constrained('objectives')->cascadeOnDelete()->index();
            $table->text('name');
            $table->string('code')->nullable();
            $table->string('slug');
            $table->unsignedSmallInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['objective_id', 'slug']);
            $table->index('order', 'topics_order_index');
            $table->index(['objective_id', 'order'], 'topics_objective_id_order_index');
            $table->index('is_active');
            $table->index(['is_active', 'deleted_at']);
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topics');
    }
};
```

---

## Task 4: Remove concept_question FK from questions migration

**Files:**
- Modify: `database/migrations/2026_04_07_194646_create_questions_table.php`

- [ ] **Step 1: Remove the concept_question FK block**

In the `up()` method, delete this entire block (lines 84–91):

```php
// DELETE THIS BLOCK:
if (Schema::hasTable('concept_question')) {
    Schema::table('concept_question', function (Blueprint $table) {
        $table->foreign('question_id')
            ->references('id')
            ->on('questions')
            ->cascadeOnDelete();
    });
}
```

In the `down()` method, delete this block:

```php
// DELETE THIS BLOCK:
if (Schema::hasTable('concept_question')) {
    Schema::table('concept_question', function (Blueprint $table) {
        $table->dropForeign(['question_id']);
    });
}
```

---

## Task 5: Run fresh migration

- [ ] **Step 1: Run fresh migration and verify**

```bash
php artisan migrate:fresh --seed
```

Expected: migration runs without errors. Verify tables exist:

```bash
php artisan tinker --execute="echo implode(', ', array_map(fn(\$t) => \$t->tablename ?? \$t->name ?? '', DB::select('SELECT tablename FROM pg_tables WHERE schemaname=\'public\' ORDER BY tablename')));"
```

Expected output includes `questionables`, does NOT include `question_topic`, `question_objective`, `concept_question`, `concept_study_note`. Topics table should NOT have a `domain_id` column.

---

## Task 6: Create HasQuestions trait

**Files:**
- Create: `app/Traits/HasQuestions.php`

- [ ] **Step 1: Write failing test**

Create `tests/Feature/QuestionMorphTest.php`:

```php
<?php

use App\Models\Concept;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Question;
use App\Models\Topic;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

it('can attach a question to a concept via questionables', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $concept = Concept::factory()->create();
    $topic->concepts()->attach($concept->id, ['order' => 1, 'is_core' => false]);
    $question = Question::factory()->create();

    $concept->questions()->attach($question->id, ['sort_order' => 1, 'priority' => 0, 'is_core' => true]);

    expect($concept->questions)->toHaveCount(1);
    expect($concept->questions->first()->id)->toBe($question->id);
});

it('can attach a question directly to a domain', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $question = Question::factory()->create();

    $domain->questions()->attach($question->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => false]);

    expect($domain->questions)->toHaveCount(1);
    expect($question->fresh()->domains->first()->id)->toBe($domain->id);
});

it('question can be mapped to multiple levels simultaneously', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $concept = Concept::factory()->create();
    $topic->concepts()->attach($concept->id, ['order' => 1, 'is_core' => false]);
    $question = Question::factory()->create();

    $concept->questions()->attach($question->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => true]);
    $domain->questions()->attach($question->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => false]);

    expect(DB::table('questionables')->where('question_id', $question->id)->count())->toBe(2);
});
```

- [ ] **Step 2: Run test to verify it fails**

```bash
./vendor/bin/pest tests/Feature/QuestionMorphTest.php -v
```

Expected: FAIL — `questions()` method not found on Concept.

- [ ] **Step 3: Create the trait**

```php
<?php

namespace App\Traits;

use App\Models\Question;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasQuestions
{
    public function questions(): MorphToMany
    {
        return $this->morphToMany(Question::class, 'questionable')
            ->withPivot('sort_order', 'priority', 'is_core', 'notes')
            ->withTimestamps();
    }
}
```

---

## Task 7: Update Concept, Objective, Domain, Course models

**Files:**
- Modify: `app/Models/Concept.php`
- Modify: `app/Models/Objective.php`
- Modify: `app/Models/Domain.php`
- Modify: `app/Models/Course.php`

- [ ] **Step 1: Update Concept.php**

Remove `questions()` belongsToMany and `studyNotes()` belongsToMany. Add `HasQuestions` trait:

```php
<?php

namespace App\Models;

use App\Traits\HasQuestions;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Concept extends BaseModel
{
    use HasUuids, HasQuestions, SoftDeletes;

    protected $table = 'concepts';

    protected $fillable = [
        'name',
        'code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function topics(): BelongsToMany
    {
        return $this->belongsToMany(Topic::class, 'topic_concept')
            ->withPivot('order', 'is_core')
            ->withTimestamps();
    }
}
```

- [ ] **Step 2: Update Objective.php**

Remove `questions()` belongsToMany. Add `HasQuestions` trait:

```php
<?php

namespace App\Models;

use App\Traits\HasQuestions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Objective extends BaseModel
{
    use HasFactory, HasQuestions;

    protected $table = 'objectives';

    protected $fillable = [
        'domain_id',
        'number',
        'code',
        'name',
        'slug',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class);
    }
}
```

- [ ] **Step 3: Update Domain.php**

Add `HasQuestions` trait and `objectives()` hasMany:

```php
<?php

namespace App\Models;

use App\Traits\HasQuestions;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Domain extends BaseModel
{
    use SoftDeletes, HasQuestions;

    protected $table = 'domains';

    protected $fillable = [
        'course_id', 'name', 'slug', 'description',
        'weight_percentage', 'number', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'weight_percentage' => 'integer',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function objectives(): HasMany
    {
        return $this->hasMany(Objective::class);
    }

    public function topics(): HasMany
    {
        return $this->hasManyThrough(Topic::class, Objective::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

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

- [ ] **Step 4: Update Course.php**

Add `HasQuestions` trait:

```php
<?php

namespace App\Models;

use App\Traits\HasQuestions;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends BaseModel
{
    use HasQuestions;

    // ... all existing fillable, casts, methods unchanged ...
    // ADD the trait use statement only
}
```

- [ ] **Step 5: Run test to verify it passes**

```bash
./vendor/bin/pest tests/Feature/QuestionMorphTest.php -v
```

Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Traits/HasQuestions.php app/Models/Concept.php app/Models/Objective.php app/Models/Domain.php app/Models/Course.php tests/Feature/QuestionMorphTest.php
git commit -m "feat(arch): add HasQuestions trait and update Concept/Objective/Domain/Course models"
```

---

## Task 8: Update Topic model

**Files:**
- Modify: `app/Models/Topic.php`

Topic loses `domain_id`. Domain is now reached via `objective → domain`. The unique slug constraint is now scoped to `objective_id`.

- [ ] **Step 1: Write failing test**

Add to `tests/Feature/QuestionMorphTest.php`:

```php
it('topic can resolve its domain through objective', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);

    expect($topic->objective->domain->id)->toBe($domain->id);
});

it('can attach a question to a topic via questionables', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $question = Question::factory()->create();

    $topic->questions()->attach($question->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => false]);

    expect($topic->questions)->toHaveCount(1);
    expect($question->fresh()->topics->first()->id)->toBe($topic->id);
});
```

- [ ] **Step 2: Run test to verify it fails**

```bash
./vendor/bin/pest tests/Feature/QuestionMorphTest.php --filter="topic can resolve" -v
```

Expected: FAIL.

- [ ] **Step 3: Update Topic model**

Replace entire file content:

```php
<?php

namespace App\Models;

use App\Traits\HasQuestions;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Topic extends BaseModel
{
    use HasQuestions;

    protected $table = 'topics';

    protected $fillable = [
        'objective_id',
        'name',
        'code',
        'slug',
        'instructional_guidance',
        'exam_refs',
        'objectives',
        'order',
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

    public function objective(): BelongsTo
    {
        return $this->belongsTo(Objective::class);
    }

    public function concepts(): BelongsToMany
    {
        return $this->belongsToMany(Concept::class, 'topic_concept')
            ->withPivot('order', 'is_core')
            ->withTimestamps();
    }

    public function lessons(): BelongsToMany
    {
        return $this->belongsToMany(Lesson::class, 'lesson_topic')
            ->withPivot('order', 'is_core')
            ->withTimestamps();
    }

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

- [ ] **Step 4: Run tests to verify they pass**

```bash
./vendor/bin/pest tests/Feature/QuestionMorphTest.php -v
```

Expected: all PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Models/Topic.php tests/Feature/QuestionMorphTest.php
git commit -m "feat(arch): update Topic model — remove domain_id, add HasQuestions, domain via objective"
```

---

## Task 9: Update Question model

**Files:**
- Modify: `app/Models/Question.php`

Replace `topics()` belongsToMany and `objectives()` belongsToMany with `morphedByMany` variants. Add `allTopics()` helper for resolving topics via any questionable level.

- [ ] **Step 1: Update Question.php**

Replace the entire `topics()`, `objectives()`, `domain()`, and `getCoursesAttribute()` methods. Keep all other methods and properties unchanged:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphedByMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use OwenIt\Auditing\Auditable as Auditing;
use OwenIt\Auditing\Contracts\Auditable;

class Question extends BaseModel implements Auditable
{
    use Auditing;
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'hash',
        'content',
        'type_id',
        'options',
        'correct_options',
        'justifications',
        'settings',
        'difficulty_id',
        'bloom_id',
        'status',
        'irt_difficulty_b',
        'irt_discrimination_a',
        'irt_guessing_c',
    ];

    protected $casts = [
        'uuid' => 'string',
        'options' => 'array',
        'correct_options' => 'array',
        'justifications' => 'array',
        'settings' => 'array',
    ];

    public function scopePublished($query) { return $query->where('status', 'published'); }
    public function scopeDraft($query) { return $query->where('status', 'draft'); }
    public function scopeRetired($query) { return $query->where('status', 'retired'); }
    public function scopeActive($query) { return $query->where('status', 'published'); }

    public function scopeUsage($query, $usage)
    {
        return $query->whereHas('usages', fn ($q) => $q->where('name', $usage));
    }

    public function scopeFree($query) { return $query->usage('free'); }
    public function scopeExam($query) { return $query->usage('exam'); }
    public function scopeKnowledge($query) { return $query->usage('knowledge'); }

    public function concepts(): MorphedByMany
    {
        return $this->morphedByMany(Concept::class, 'questionable')
            ->withPivot('sort_order', 'priority', 'is_core', 'notes')
            ->withTimestamps();
    }

    public function topics(): MorphedByMany
    {
        return $this->morphedByMany(Topic::class, 'questionable')
            ->withPivot('sort_order', 'priority', 'is_core', 'notes')
            ->withTimestamps();
    }

    public function objectives(): MorphedByMany
    {
        return $this->morphedByMany(Objective::class, 'questionable')
            ->withPivot('sort_order', 'priority', 'is_core', 'notes')
            ->withTimestamps();
    }

    public function domains(): MorphedByMany
    {
        return $this->morphedByMany(Domain::class, 'questionable')
            ->withPivot('sort_order', 'priority', 'is_core', 'notes')
            ->withTimestamps();
    }

    public function courses(): MorphedByMany
    {
        return $this->morphedByMany(Course::class, 'questionable')
            ->withPivot('sort_order', 'priority', 'is_core', 'notes')
            ->withTimestamps();
    }

    /**
     * All topics associated with this question — direct mappings plus those via concepts.
     * Requires concepts.topics to be eager-loaded for performance.
     */
    public function allTopics(): Collection
    {
        $direct = $this->topics ?? collect();
        $viaConcepts = ($this->concepts ?? collect())
            ->flatMap(fn ($concept) => $concept->topics ?? collect());

        return $direct->merge($viaConcepts)->unique('id')->values();
    }

    /**
     * All courses this question belongs to, resolved via questionables hierarchy.
     */
    public function getCoursesAttribute(): Collection
    {
        return Course::query()
            ->whereHas('domains.objectives.topics.concepts.questions', fn ($q) => $q->where('questions.id', $this->id))
            ->orWhereHas('domains.objectives.topics.questions', fn ($q) => $q->where('questions.id', $this->id))
            ->orWhereHas('domains.objectives.questions', fn ($q) => $q->where('questions.id', $this->id))
            ->orWhereHas('domains.questions', fn ($q) => $q->where('questions.id', $this->id))
            ->orWhereHas('questions', fn ($q) => $q->where('questions.id', $this->id))
            ->distinct()
            ->orderBy('code')
            ->get();
    }

    public function usages()
    {
        return $this->morphToMany(Usage::class, 'usageable');
    }

    public function difficulty()
    {
        return $this->belongsTo(DifficultyLevel::class, 'difficulty_id');
    }

    public function bloom()
    {
        return $this->belongsTo(Bloom::class, 'bloom_id');
    }

    public function type()
    {
        return $this->belongsTo(QuestionType::class, 'type_id');
    }

    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }
}
```

- [ ] **Step 2: Update StudyNote.php** — remove `concepts()` belongsToMany

Replace the `concepts()` method removal:

```php
// DELETE this method from StudyNote:
public function concepts(): BelongsToMany
{
    return $this->belongsToMany(Concept::class, 'concept_study_note', 'study_note_id', 'concept_id')
        ->withPivot('sort_order', 'priority', 'is_required', 'notes', 'added_at', 'order_token')
        ->withTimestamps()
        ->orderByPivot('sort_order')
        ->orderByPivot('priority');
}
```

Remove the `BelongsToMany` import from StudyNote if it's no longer used.

- [ ] **Step 3: Run all morph tests**

```bash
./vendor/bin/pest tests/Feature/QuestionMorphTest.php -v
```

Expected: all PASS.

- [ ] **Step 4: Commit**

```bash
git add app/Models/Question.php app/Models/StudyNote.php
git commit -m "feat(arch): replace Question pivot relationships with morphedByMany via questionables"
```

---

## Task 10: Create QuestionPoolService

**Files:**
- Create: `app/Services/QuestionPoolService.php`
- Create: `tests/Feature/QuestionPoolServiceTest.php`

This service encapsulates the UNION DISTINCT resolution of exam question pools by domain or objective.

- [ ] **Step 1: Write failing test**

```php
<?php

use App\Models\Concept;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Question;
use App\Models\Topic;
use App\Services\QuestionPoolService;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

function setupCurriculum(): array
{
    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id, 'weight_percentage' => 20]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $concept = Concept::factory()->create();
    $topic->concepts()->attach($concept->id, ['order' => 1, 'is_core' => false]);
    return compact('course', 'domain', 'objective', 'topic', 'concept');
}

it('returns questions mapped directly to a domain', function () {
    ['domain' => $domain] = setupCurriculum();
    $q = Question::factory()->create(['status' => 'published']);
    $domain->questions()->attach($q->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => false]);

    $pool = app(QuestionPoolService::class)->forDomain($domain->id);

    expect($pool->pluck('id'))->toContain($q->id);
});

it('returns questions mapped via concept for a domain pool', function () {
    ['domain' => $domain, 'concept' => $concept] = setupCurriculum();
    $q = Question::factory()->create(['status' => 'published']);
    $concept->questions()->attach($q->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => true]);

    $pool = app(QuestionPoolService::class)->forDomain($domain->id);

    expect($pool->pluck('id'))->toContain($q->id);
});

it('returns questions mapped via objective for an objective pool', function () {
    ['objective' => $objective] = setupCurriculum();
    $q = Question::factory()->create(['status' => 'published']);
    $objective->questions()->attach($q->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => false]);

    $pool = app(QuestionPoolService::class)->forObjective($objective->id);

    expect($pool->pluck('id'))->toContain($q->id);
});

it('deduplicates questions mapped at multiple levels', function () {
    ['domain' => $domain, 'concept' => $concept] = setupCurriculum();
    $q = Question::factory()->create(['status' => 'published']);
    $concept->questions()->attach($q->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => true]);
    $domain->questions()->attach($q->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => false]);

    $pool = app(QuestionPoolService::class)->forDomain($domain->id);

    expect($pool->where('id', $q->id)->count())->toBe(1);
});

it('excludes unpublished questions', function () {
    ['domain' => $domain] = setupCurriculum();
    $draft = Question::factory()->create(['status' => 'draft']);
    $domain->questions()->attach($draft->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => false]);

    $pool = app(QuestionPoolService::class)->forDomain($domain->id);

    expect($pool->pluck('id'))->not->toContain($draft->id);
});
```

- [ ] **Step 2: Run test to verify it fails**

```bash
./vendor/bin/pest tests/Feature/QuestionPoolServiceTest.php -v
```

Expected: FAIL — class not found.

- [ ] **Step 3: Implement QuestionPoolService**

```php
<?php

namespace App\Services;

use App\Models\Concept;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Question;
use App\Models\Topic;
use Illuminate\Support\Collection;

class QuestionPoolService
{
    /**
     * All published questions belonging to a domain, via any questionable mapping level.
     * Concept → topic_concept → topic → objective → domain
     * Topic → objective → domain
     * Objective → domain
     * Domain (direct)
     */
    public function forDomain(int $domainId): Collection
    {
        $conceptIds = Concept::query()
            ->whereHas('topics.objective', fn ($q) => $q->where('domain_id', $domainId))
            ->pluck('id');

        $topicIds = Topic::query()
            ->whereHas('objective', fn ($q) => $q->where('domain_id', $domainId))
            ->pluck('id');

        $objectiveIds = Objective::query()
            ->where('domain_id', $domainId)
            ->pluck('id');

        return Question::query()
            ->where('status', 'published')
            ->where(function ($q) use ($conceptIds, $topicIds, $objectiveIds, $domainId) {
                $q->whereHas('concepts', fn ($q) => $q->whereIn('id', $conceptIds))
                  ->orWhereHas('topics', fn ($q) => $q->whereIn('id', $topicIds))
                  ->orWhereHas('objectives', fn ($q) => $q->whereIn('id', $objectiveIds))
                  ->orWhereHas('domains', fn ($q) => $q->where('id', $domainId));
            })
            ->distinct()
            ->get();
    }

    /**
     * All published questions belonging to an objective, via any questionable mapping level.
     */
    public function forObjective(int $objectiveId): Collection
    {
        $conceptIds = Concept::query()
            ->whereHas('topics', fn ($q) => $q->where('objective_id', $objectiveId))
            ->pluck('id');

        $topicIds = Topic::query()
            ->where('objective_id', $objectiveId)
            ->pluck('id');

        return Question::query()
            ->where('status', 'published')
            ->where(function ($q) use ($conceptIds, $topicIds, $objectiveId) {
                $q->whereHas('concepts', fn ($q) => $q->whereIn('id', $conceptIds))
                  ->orWhereHas('topics', fn ($q) => $q->whereIn('id', $topicIds))
                  ->orWhereHas('objectives', fn ($q) => $q->where('id', $objectiveId));
            })
            ->distinct()
            ->get();
    }

    /**
     * Count of published questions for a domain.
     */
    public function countForDomain(int $domainId): int
    {
        return $this->forDomain($domainId)->count();
    }

    /**
     * Random question ID for a domain, excluding already-selected IDs.
     *
     * @param  int[]  $excludeIds
     */
    public function randomIdForDomain(int $domainId, array $excludeIds = []): ?int
    {
        $conceptIds = Concept::query()
            ->whereHas('topics.objective', fn ($q) => $q->where('domain_id', $domainId))
            ->pluck('id');

        $topicIds = Topic::query()
            ->whereHas('objective', fn ($q) => $q->where('domain_id', $domainId))
            ->pluck('id');

        $objectiveIds = Objective::query()
            ->where('domain_id', $domainId)
            ->pluck('id');

        $query = Question::query()
            ->where('status', 'published')
            ->where(function ($q) use ($conceptIds, $topicIds, $objectiveIds, $domainId) {
                $q->whereHas('concepts', fn ($q) => $q->whereIn('id', $conceptIds))
                  ->orWhereHas('topics', fn ($q) => $q->whereIn('id', $topicIds))
                  ->orWhereHas('objectives', fn ($q) => $q->whereIn('id', $objectiveIds))
                  ->orWhereHas('domains', fn ($q) => $q->where('id', $domainId));
            })
            ->distinct();

        if (! empty($excludeIds)) {
            $query->whereNotIn('id', $excludeIds);
        }

        $id = $query->inRandomOrder()->value('id');

        return $id !== null ? (int) $id : null;
    }

    /**
     * Random question ID for any domain in a course, excluding already-selected IDs.
     *
     * @param  int[]  $excludeIds
     */
    public function randomIdForCourse(int $courseId, array $excludeIds = []): ?int
    {
        $domainIds = Domain::query()
            ->where('course_id', $courseId)
            ->pluck('id');

        $conceptIds = Concept::query()
            ->whereHas('topics.objective.domain', fn ($q) => $q->where('course_id', $courseId))
            ->pluck('id');

        $topicIds = Topic::query()
            ->whereHas('objective.domain', fn ($q) => $q->where('course_id', $courseId))
            ->pluck('id');

        $objectiveIds = Objective::query()
            ->whereHas('domain', fn ($q) => $q->where('course_id', $courseId))
            ->pluck('id');

        $query = Question::query()
            ->where('status', 'published')
            ->where(function ($q) use ($conceptIds, $topicIds, $objectiveIds, $domainIds) {
                $q->whereHas('concepts', fn ($q) => $q->whereIn('id', $conceptIds))
                  ->orWhereHas('topics', fn ($q) => $q->whereIn('id', $topicIds))
                  ->orWhereHas('objectives', fn ($q) => $q->whereIn('id', $objectiveIds))
                  ->orWhereHas('domains', fn ($q) => $q->whereIn('id', $domainIds));
            })
            ->distinct();

        if (! empty($excludeIds)) {
            $query->whereNotIn('id', $excludeIds);
        }

        $id = $query->inRandomOrder()->value('id');

        return $id !== null ? (int) $id : null;
    }
}
```

- [ ] **Step 4: Run tests to verify they pass**

```bash
./vendor/bin/pest tests/Feature/QuestionPoolServiceTest.php -v
```

Expected: all PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Services/QuestionPoolService.php tests/Feature/QuestionPoolServiceTest.php
git commit -m "feat(arch): add QuestionPoolService for UNION DISTINCT exam pool resolution"
```

---

## Task 11: Update ExamQuestionSelectionService

**Files:**
- Modify: `app/Services/ExamQuestionSelectionService.php`

Replace `whereHas('topics', ...)` and `whereHas('topics.domain', ...)` with `QuestionPoolService` calls.

- [ ] **Step 1: Update ExamQuestionSelectionService**

Replace `selectRandomQuestionIdForDomain()` and `selectRandomCourseQuestionId()` to use `QuestionPoolService`. Inject the service via constructor:

```php
<?php

namespace App\Services;

use App\Models\Domain;

class ExamQuestionSelectionService
{
    public function __construct(private readonly QuestionPoolService $pool) {}

    /**
     * @return array<int, array{id:int, weight:int}>
     */
    public function weightedDomainsForCourse(int $courseId): array
    {
        return Domain::query()
            ->where('course_id', $courseId)
            ->where('weight_percentage', '>', 0)
            ->get(['id', 'weight_percentage'])
            ->map(fn (Domain $domain) => [
                'id' => (int) $domain->id,
                'weight' => max(1, (int) $domain->weight_percentage),
            ])
            ->values()
            ->all();
    }

    /**
     * @param  array<int, array{id:int, weight:int}>  $weightedDomains
     * @return array<int>
     */
    public function selectWeightedQuestionIds(int $courseId, array $weightedDomains, int $limit): array
    {
        $quotas = $this->buildDomainQuotas($weightedDomains, $limit);
        $selected = [];

        foreach ($quotas as $quota) {
            $domainId = (int) ($quota['id'] ?? 0);
            $count = max(0, (int) ($quota['count'] ?? 0));
            for ($i = 0; $i < $count; $i++) {
                $questionId = $this->pool->randomIdForDomain($domainId, $selected);
                if ($questionId === null) {
                    break;
                }
                $selected[] = $questionId;
            }
        }

        while (count($selected) < $limit) {
            $questionId = $this->pool->randomIdForCourse($courseId, $selected);
            if ($questionId === null) {
                break;
            }
            $selected[] = $questionId;
        }

        return $selected;
    }

    /**
     * @param  array<int, array{id:int, weight:int}>  $weightedDomains
     * @return array<int, array{id:int, count:int}>
     */
    public function buildDomainQuotas(array $weightedDomains, int $limit): array
    {
        $limit = max(0, $limit);
        $totalWeight = array_reduce($weightedDomains, function (int $carry, array $domain) {
            return $carry + max(1, (int) ($domain['weight'] ?? 0));
        }, 0);

        if ($limit === 0 || $totalWeight <= 0) {
            return [];
        }

        $allocations = [];
        $assigned = 0;
        foreach ($weightedDomains as $domain) {
            $weight = max(1, (int) ($domain['weight'] ?? 0));
            $raw = ($limit * $weight) / $totalWeight;
            $floor = (int) floor($raw);
            $allocations[] = [
                'id' => (int) $domain['id'],
                'count' => $floor,
                'remainder' => $raw - $floor,
            ];
            $assigned += $floor;
        }

        $remaining = $limit - $assigned;
        usort($allocations, fn ($a, $b) => $b['remainder'] <=> $a['remainder']);
        for ($i = 0; $i < $remaining && $i < count($allocations); $i++) {
            $allocations[$i]['count']++;
        }

        return array_map(fn ($a) => ['id' => $a['id'], 'count' => $a['count']], $allocations);
    }

    /**
     * @param  array<int, array{id:int, weight:int}>  $weightedDomains
     */
    public function selectNextWeightedQuestionId(int $courseId, array $weightedDomains, array $askedIds): ?int
    {
        $totalWeight = 0;
        foreach ($weightedDomains as $domain) {
            $totalWeight += max(1, (int) ($domain['weight'] ?? 0));
        }
        if ($totalWeight <= 0) {
            return null;
        }
        $rand = rand(1, $totalWeight);
        $cumulative = 0;
        $pickedDomainId = null;
        foreach ($weightedDomains as $domain) {
            $cumulative += max(1, (int) ($domain['weight'] ?? 0));
            if ($rand <= $cumulative) {
                $pickedDomainId = (int) ($domain['id'] ?? 0);
                break;
            }
        }
        if ($pickedDomainId === null) {
            return null;
        }

        return $this->pool->randomIdForDomain($pickedDomainId, $askedIds);
    }
}
```

- [ ] **Step 2: Run pool tests to confirm nothing broke**

```bash
./vendor/bin/pest tests/Feature/QuestionPoolServiceTest.php -v
```

Expected: all PASS.

- [ ] **Step 3: Commit**

```bash
git add app/Services/ExamQuestionSelectionService.php
git commit -m "feat(arch): update ExamQuestionSelectionService to use QuestionPoolService"
```

---

## Task 12: Update LinearPracticeEngine

**Files:**
- Modify: `app/Exam/Engines/LinearPracticeEngine.php`

Replace `whereHas('topics.domain', ...)` with `QuestionPoolService`-based queries. Remove `topics:id,name` eager load from `nextQuestion()` since `Question::topics` is now morphedByMany (direct-only mappings).

- [ ] **Step 1: Update LinearPracticeEngine**

In `startAttempt()`, replace the fallback query:

```php
// BEFORE:
->whereHas('topics.domain', fn ($q) => $q->where('course_id', $product->course_id))

// AFTER (inject QuestionPoolService into constructor):
// Use: $this->selectionService (already injected) which now delegates to QuestionPoolService
```

The `startAttempt()` fallback and `resumeAttempt()` queries both use `whereHas('topics.domain', ...)`. Replace them with `QuestionPoolService::randomIdForCourse()`.

Add `QuestionPoolService` to constructor injection and replace fallback query in `startAttempt()`:

```php
public function __construct(
    private readonly ExamPolicyResolver $policyResolver,
    private readonly ExamScoringService $scoringService,
    private readonly ExamQuestionSelectionService $selectionService,
    private readonly QuestionPoolService $pool,
) {}
```

Replace fallback in `startAttempt()`:
```php
// BEFORE:
->whereHas('topics.domain', fn ($q) => $q->where('course_id', $product->course_id))

// AFTER:
->whereHas('domains', fn ($q) => $q->where('course_id', $product->course_id))
->orWhereHas('objectives.domain', fn ($q) => $q->where('course_id', $product->course_id))
->orWhereHas('topics.objective.domain', fn ($q) => $q->where('course_id', $product->course_id))
->orWhereHas('concepts.topics.objective.domain', fn ($q) => $q->where('course_id', $product->course_id))
```

Replace `resumeAttempt()` the same way.

Also update `nextQuestion()` — remove `topics:id,name` from with() and return empty `topics` array since topics are no longer on question directly:

```php
// BEFORE:
$question = Question::query()->with(['type:id,name', 'difficulty:id,name', 'bloom:id,name', 'topics:id,name'])->find($questionId);

// AFTER:
$question = Question::query()->with(['type:id,name', 'difficulty:id,name', 'bloom:id,name'])->find($questionId);
// And in return array:
'topics' => [],   // topics not shown during exam — only relevant in review/results
```

- [ ] **Step 2: Run full test suite**

```bash
./vendor/bin/pest tests/ -v --stop-on-failure
```

Expected: all existing tests PASS (no regressions).

- [ ] **Step 3: Commit**

```bash
git add app/Exam/Engines/LinearPracticeEngine.php
git commit -m "feat(arch): update LinearPracticeEngine to use questionables hierarchy for question selection"
```

---

## Task 13: Update ExamsController

**Files:**
- Modify: `app/Http/Controllers/Learn/ExamsController.php`

The controller uses `topics.domain`, `topics.objective` eager loads and iterates `$question->topics` in `buildPerformanceSummaries()`. These must be updated to use `allTopics()` via `concepts.topics.objective.domain`.

- [ ] **Step 1: Update eager loads**

In `index()` and `results()` and `buildHistoricalSummary()`, replace:
```php
// BEFORE:
->with('questionable.topics.objective', 'questionable.topics.domain'),

// AFTER:
->with([
    'questionable.concepts.topics.objective.domain',
    'questionable.topics.objective.domain',
]),
```

In `results()` and after, replace:
```php
// BEFORE:
$response->questionable->loadMissing('topics.objective', 'topics.domain');

// AFTER:
$response->questionable->loadMissing('concepts.topics.objective.domain', 'topics.objective.domain');
```

- [ ] **Step 2: Update buildPerformanceSummaries()**

Replace `foreach ($question->topics as $topic)` with `allTopics()`. Also change `$topic->domain` accessor to `$topic->objective?->domain`:

```php
private function buildPerformanceSummaries(Collection $responses): array
{
    $topicStats = [];
    $objectiveStats = [];
    $domainStats = [];
    $bloomStats = [];

    foreach ($responses as $response) {
        $question = $response->questionable;
        if (! $question instanceof Question) {
            continue;
        }

        foreach ($question->allTopics() as $topic) {
            $topicKey = (string) $topic->id;
            if (! isset($topicStats[$topicKey])) {
                $topicStats[$topicKey] = [
                    'id' => $topic->id,
                    'name' => $topic->name,
                    'total' => 0,
                    'correct' => 0,
                ];
            }
            $topicStats[$topicKey]['total']++;
            if ($response->is_correct) {
                $topicStats[$topicKey]['correct']++;
            }

            $objective = $topic->objective;
            if ($objective) {
                $objectiveKey = (string) $objective->id;
                if (! isset($objectiveStats[$objectiveKey])) {
                    $objectiveStats[$objectiveKey] = [
                        'id' => $objective->id,
                        'name' => $objective->name,
                        'total' => 0,
                        'correct' => 0,
                    ];
                }
                $objectiveStats[$objectiveKey]['total']++;
                if ($response->is_correct) {
                    $objectiveStats[$objectiveKey]['correct']++;
                }

                $domain = $objective->domain;
                if ($domain) {
                    $domainKey = (string) $domain->id;
                    if (! isset($domainStats[$domainKey])) {
                        $domainStats[$domainKey] = [
                            'id' => $domain->id,
                            'name' => $domain->name,
                            'total' => 0,
                            'correct' => 0,
                        ];
                    }
                    $domainStats[$domainKey]['total']++;
                    if ($response->is_correct) {
                        $domainStats[$domainKey]['correct']++;
                    }
                }
            }
        }

        $bloom = $question->bloom;
        if ($bloom) {
            $bloomKey = (string) $bloom->id;
            if (! isset($bloomStats[$bloomKey])) {
                $bloomStats[$bloomKey] = ['id' => $bloom->id, 'name' => $bloom->name, 'total' => 0, 'correct' => 0];
            }
            $bloomStats[$bloomKey]['total']++;
            if ($response->is_correct) {
                $bloomStats[$bloomKey]['correct']++;
            }
        }
    }

    // normalize() closure and return array unchanged from original
    $normalize = function (array $stats): \Illuminate\Support\Collection {
        return collect($stats)->map(function ($item) {
            $accuracy = $item['total'] > 0
                ? round(($item['correct'] / $item['total']) * 100, 1)
                : 0.0;
            return [...$item, 'accuracy' => $accuracy];
        });
    };

    $topics = $normalize($topicStats);
    $objectives = $normalize($objectiveStats);
    $domains = $normalize($domainStats);
    $blooms = $normalize($bloomStats);

    return [
        'domains' => ['performance' => $domains->sortByDesc('accuracy')->values()->all()],
        'topics' => [
            'strengths' => $topics->sortByDesc('accuracy')->take(5)->values()->all(),
            'weaknesses' => $topics->sortBy('accuracy')->take(5)->values()->all(),
        ],
        'objectives' => [
            'strengths' => $objectives->sortByDesc('accuracy')->take(5)->values()->all(),
            'weaknesses' => $objectives->sortBy('accuracy')->take(5)->values()->all(),
        ],
        'blooms' => [
            'performance' => $blooms->sortByDesc('accuracy')->values()->all(),
            'strengths' => $blooms->sortByDesc('accuracy')->take(3)->values()->all(),
            'weaknesses' => $blooms->sortBy('accuracy')->take(3)->values()->all(),
        ],
    ];
}
```

Also update `review()`: replace `'questionable.topics'` eager load with:
```php
->with(['questionable.type', 'questionable.difficulty', 'questionable.bloom',
        'questionable.concepts.topics', 'questionable.topics'])
```

And in the review map, replace `$question->topics->map(...)` with `$question->allTopics()->map(...)`.

- [ ] **Step 3: Update loadQuestion() private method**

Remove `topics:id,name` from the with() call — return empty topics array. The topics display in review/results uses `allTopics()` instead.

- [ ] **Step 4: Update rebuildExamStateFromAttempt() fallback query**

Replace `whereHas('topics.domain', ...)` with the multi-level questionable chain:
```php
$query = Question::query()
    ->where('status', 'published')
    ->where(function ($q) use ($course) {
        $q->whereHas('concepts.topics.objective.domain', fn ($q) => $q->where('course_id', $course->id))
          ->orWhereHas('topics.objective.domain', fn ($q) => $q->where('course_id', $course->id))
          ->orWhereHas('objectives.domain', fn ($q) => $q->where('course_id', $course->id))
          ->orWhereHas('domains', fn ($q) => $q->where('course_id', $course->id));
    });
```

- [ ] **Step 5: Run test suite**

```bash
./vendor/bin/pest tests/ -v --stop-on-failure
```

Expected: all PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Http/Controllers/Learn/ExamsController.php
git commit -m "feat(arch): update ExamsController eager loads and performance summaries for new hierarchy"
```

---

## Task 14: Update CurriculumImportService

**Files:**
- Modify: `app/Services/CurriculumImportService.php`

Two changes: (1) `topicCodeCache` join uses `topics.domain_id` — change to join through `objectives`. (2) Topic insert/update `$payload` includes `domain_id` — remove it, keep `objective_id`. When a topic is imported with no `objectiveRef`, find-or-create a "General" objective for the domain.

- [ ] **Step 1: Update topicCodeCache in importConceptsSheet()**

```php
// BEFORE:
$this->topicCodeCache ??= DB::table('topics')
    ->join('domains', 'domains.id', '=', 'topics.domain_id')
    ->where('domains.course_id', $courseId)
    ->whereNotNull('topics.code')
    ->pluck('topics.id', 'topics.code')
    ->map(fn ($id) => (int) $id)
    ->all();

// AFTER:
$this->topicCodeCache ??= DB::table('topics')
    ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
    ->join('domains', 'domains.id', '=', 'objectives.domain_id')
    ->where('domains.course_id', $courseId)
    ->whereNotNull('topics.code')
    ->pluck('topics.id', 'topics.code')
    ->map(fn ($id) => (int) $id)
    ->all();
```

- [ ] **Step 2: Update importTopicsSheet() — remove domain_id from payload, ensure objective_id is always set**

After the existing objective resolution block (around line 428–494), add fallback to find-or-create a "General" objective when no objectiveId was resolved:

```php
// After the objective resolution block, before building $existing query:
if (! $objectiveId && $domainId) {
    $cacheKey = 'general:'.$domainId;
    if (isset($objectiveCache[$cacheKey])) {
        $objectiveId = $objectiveCache[$cacheKey];
    } else {
        $existing_general = DB::table('objectives')
            ->where('domain_id', $domainId)
            ->where('code', 'general')
            ->value('id');
        if ($existing_general) {
            $objectiveId = (int) $existing_general;
        } else {
            $objectiveId = (int) DB::table('objectives')->insertGetId([
                'domain_id' => $domainId,
                'code' => 'general',
                'name' => 'General',
                'order' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $objectiveCache[$cacheKey] = $objectiveId;
    }
}
```

Remove `domain_id` from `$payload` and add `objective_id`:

```php
// BEFORE:
$payload = [
    'domain_id' => $domainId,
    'name' => $topicName,
    'code' => $topicCode !== '' ? $topicCode : null,
    'slug' => $slug,
    'order' => $order,
    'updated_at' => now(),
];
if ($hasTopicObjectiveId) {
    $payload['objective_id'] = $objectiveId ?: null;
}

// AFTER:
$payload = [
    'objective_id' => $objectiveId,
    'name' => $topicName,
    'code' => $topicCode !== '' ? $topicCode : null,
    'slug' => $slug,
    'order' => $order,
    'updated_at' => now(),
];
```

Remove the `$hasTopicObjectiveId = $this->topicsHasObjectiveId ??= Schema::hasColumn('topics', 'objective_id');` guard — `objective_id` is always present now.

Also update the `where('domain_id', $domainId)` lookup for existing topics to use `objective_id`:
```php
// BEFORE:
$existing = DB::table('topics')->where('domain_id', $domainId)->where('slug', $slug)->first();

// AFTER:
$existing = DB::table('topics')->where('objective_id', $objectiveId)->where('slug', $slug)->first();
```

Also fix the domain_id reference used in `importTopicsSheet()` to set `$domainId` when finding an existing topic:
```php
// Line ~401 — BEFORE:
$domainId = $resolvedDomainId ?: DB::table('topics')
    ->join('lesson_topic', 'lesson_topic.topic_id', '=', 'topics.id')
    ->where('lesson_topic.lesson_id', (int) $lesson->id)
    ->value('topics.domain_id');

// AFTER:
$domainId = $resolvedDomainId ?: DB::table('topics')
    ->join('lesson_topic', 'lesson_topic.topic_id', '=', 'topics.id')
    ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
    ->where('lesson_topic.lesson_id', (int) $lesson->id)
    ->value('objectives.domain_id');
```

Remove the `$hasTopicObjectiveId` property and its check entirely.

- [ ] **Step 3: Remove $topicsHasObjectiveId property declaration at top of class**

```php
// DELETE this line:
private ?bool $topicsHasObjectiveId = null;
```

- [ ] **Step 4: Run lint**

```bash
php artisan pint --test
php artisan pint
```

Expected: no errors after fix.

- [ ] **Step 5: Run fresh migration + full test suite**

```bash
php artisan migrate:fresh --seed
./vendor/bin/pest tests/ -v --stop-on-failure
```

Expected: all PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Services/CurriculumImportService.php
git commit -m "feat(arch): update CurriculumImportService — remove domain_id from topics, join through objectives"
```

---

## Task 15: Final cleanup and static analysis

- [ ] **Step 1: Run pint**

```bash
php artisan pint
```

- [ ] **Step 2: Run phpstan**

```bash
./vendor/bin/phpstan
```

Fix any type errors reported. Common issues: `morphedByMany` return type annotations, nullable `objective` on Topic.

- [ ] **Step 3: Run full test suite one final time**

```bash
./vendor/bin/pest tests/ -v
```

Expected: all PASS, zero failures.

- [ ] **Step 4: Final commit**

```bash
git add -A
git commit -m "chore: pint + phpstan cleanup after curriculum architecture refactor"
```

---

## Self-Review Notes

- **`topic.domain` accessor**: Topic no longer has `domain_id`. All domain access goes through `$topic->objective->domain`. Controllers and services must eager-load `objective.domain` instead of `domain`.
- **`Question::topics()` semantics change**: After refactor, `$question->topics` returns only DIRECT topic mappings (via questionables). Use `$question->allTopics()` for the full set (direct + via concepts). All places that display topics on a question must use `allTopics()`.
- **`objective_id` is now NOT NULL on topics**: The import service creates a "General" objective when none is specified. Existing seeds must ensure every topic has an objective.
- **`ExamsController::loadQuestion()`**: Removes `topics` from eager load. Review/results displays use `allTopics()` after loading. The `'topics'` key in the question array will be empty for questions loaded during exam play — this is intentional (topics are not displayed during exam, only in review/results).
- **Factories**: If `TopicFactory` seeds `domain_id`, update it to seed `objective_id` instead.
