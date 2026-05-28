# Curriculum Question Architecture Design

**Date:** 2026-05-28
**Status:** Approved

## Problem

The existing schema maps questions to curriculum entities through three separate pivot tables (`question_topic`, `question_objective`, `concept_question`), requiring manual triple-tagging per question. Study notes were mapped to concepts via `concept_study_note` despite already having a `topic_id` FK. The `topic.domain_id` column was redundant given the `Domain → Objective → Topic` chain. No single consistent bridge existed between questions and the academic hierarchy.

## Academic Hierarchy

The canonical hierarchy is strictly linear:

```
Course → Domain → Objective → Topic → Concept
```

- `Domain` has `course_id` FK
- `Objective` has `domain_id` FK
- `Topic` has `objective_id` FK (domain derived through objective — `topic.domain_id` dropped)
- `Concept` linked to Topic via `topic_concept` pivot
- `StudyNote` has `topic_id` FK — reading material lives at topic level

## Decision: Polymorphic `questionables` Table

Replace `question_topic`, `question_objective`, and `concept_question` with a single polymorphic pivot table. A question is mapped to exactly one level of the curriculum hierarchy per row. Multiple rows allowed for the same question at different levels.

### Schema

```sql
CREATE TABLE questionables (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question_id     BIGINT UNSIGNED NOT NULL,
    questionable_id BIGINT UNSIGNED NOT NULL,       -- polymorphic FK
    questionable_type VARCHAR(255) NOT NULL,         -- App\Models\{Concept|Topic|Objective|Domain|Course}
    sort_order      TINYINT DEFAULT 0,
    priority        TINYINT DEFAULT 0,
    is_core         BOOLEAN DEFAULT FALSE,
    notes           TEXT NULL,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    UNIQUE KEY uq_questionable (question_id, questionable_type, questionable_id),
    INDEX idx_poly (questionable_type, questionable_id),
    INDEX idx_question (question_id),

    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);
```

Note: no DB-level FK on `questionable_id` — referential integrity enforced at application layer.

### Mapping Levels

| Level | Primary use case | Granularity |
|---|---|---|
| `Concept` | Standard question tagging, concept-level study | Most specific |
| `Topic` | Topic-wide questions, broader coverage | — |
| `Objective` | Objective-completion tests | — |
| `Domain` | Legacy/bulk import before concepts are defined | — |
| `Course` | Rarely used — course-wide general questions | Broadest |

**Constraint:** every question must have at least one `questionables` row to appear in any exam pool. Enforced at import validation and admin UI level.

## Exam Pool Resolution

Resolution is a UNION DISTINCT across all mapping levels, encapsulated in a `QuestionPoolService`. Raw examples:

### Domain-weighted exam pool

```sql
SELECT DISTINCT q.* FROM questions q
JOIN questionables qu ON qu.question_id = q.id
WHERE (
    -- via Concept → topic_concept → topic → objective → domain
    (qu.questionable_type = 'App\\Models\\Concept'
     AND EXISTS (
        SELECT 1 FROM topic_concept tc
        JOIN topics t ON t.id = tc.topic_id
        JOIN objectives o ON o.id = t.objective_id
        WHERE tc.concept_id = qu.questionable_id AND o.domain_id = :domain_id
     ))
    OR
    -- via Topic → objective → domain
    (qu.questionable_type = 'App\\Models\\Topic'
     AND EXISTS (
        SELECT 1 FROM topics t
        JOIN objectives o ON o.id = t.objective_id
        WHERE t.id = qu.questionable_id AND o.domain_id = :domain_id
     ))
    OR
    -- via Objective → domain
    (qu.questionable_type = 'App\\Models\\Objective'
     AND EXISTS (
        SELECT 1 FROM objectives o
        WHERE o.id = qu.questionable_id AND o.domain_id = :domain_id
     ))
    OR
    -- directly at domain level
    (qu.questionable_type = 'App\\Models\\Domain' AND qu.questionable_id = :domain_id)
)
AND q.status = 'published'
```

### Objective-based test pool

Same pattern, filtering to `objective_id` at Concept, Topic, and Objective levels.

Questions mapped at `Course` level are excluded from domain-weighted and objective-based pools — they are only surfaced when explicitly querying at course scope.

## Eloquent Design

### Trait: `HasQuestions`

Applied to `Concept`, `Topic`, `Objective`, `Domain`, `Course`.

```php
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

### Question model relationships

```php
public function concepts(): MorphedByMany
{
    return $this->morphedByMany(Concept::class, 'questionable')
        ->withPivot('sort_order', 'priority', 'is_core', 'notes')
        ->withTimestamps();
}

// Same pattern for topics(), objectives(), domains(), courses()
```

## Study Notes

Study notes are **not** polymorphically mapped. They remain directly owned by a Topic via `StudyNote.topic_id`. The student reads topic-level study notes while navigating to concepts within that topic.

`concept_study_note` pivot is dropped — concepts do not own study notes.

## Schema Changes Summary

### Tables dropped
- `question_topic`
- `question_objective`
- `concept_question`
- `concept_study_note`

### Tables added
- `questionables`

### Columns dropped
- `topics.domain_id` — redundant; domain always derivable via `topic.objective_id → objectives.domain_id`

### Models updated
- `Question` — remove `topics()`, `objectives()` relationships; add `concepts()`, `topics()`, `objectives()`, `domains()`, `courses()` via `morphedByMany`; update `getCoursesAttribute()` to resolve via questionable chain
- `Topic` — remove `domain_id` from `$fillable` and `$casts`; update any queries using `topic.domain_id` to join through `objectives`
- `Concept`, `Topic`, `Objective`, `Domain`, `Course` — add `HasQuestions` trait
- `Concept` — remove `questions()` belongsToMany; remove `studyNotes()` belongsToMany
- `StudyNote` — remove `concepts()` belongsToMany

### Tables unchanged
- `concepts` — no changes
- `topic_concept` — no changes (still the bridge between Topic and Concept)
- `study_notes` — `topic_id` FK stays; no concept relationship needed

### Migrations
Per project convention, modify the original migration files rather than creating new additive migrations, then run `php artisan migrate:fresh --seed`.

Files to modify:
- `2026_04_08_000002_create_concepts_table.php` — no changes needed (creates `concepts` + `topic_concept`, both still required)
- `2026_04_08_000003_create_concept_question_table.php` — replace `concept_question` table with `questionables` table
- `2026_04_08_000004_create_concept_study_note_table.php` — gut to a no-op (table dropped)
- Topics migration — remove `domain_id` column
- Questions migration — remove `question_topic` and `question_objective` table creation

## Import Workflow

Questions imported via XLSX/Word may not have concepts defined yet. The `questionable` table allows tagging at Domain level initially, then progressively refining to Concept level as curriculum matures. Import validation must warn (not hard-fail) when no `questionables` row exists for an imported question.

## Constraints and Rules

1. A question with no `questionables` row will not appear in any exam pool — enforced by application validation
2. A question may have multiple rows at different levels (e.g., tagged to a Concept AND directly to a Domain)
3. Duplicate protection: UNIQUE on `(question_id, questionable_type, questionable_id)` — same question cannot be tagged to the same entity twice
4. `Concept` is the expected default level for tagging; other levels are escape hatches
5. `topic.domain_id` is removed — any code deriving domain from topic must now join through `objectives`
