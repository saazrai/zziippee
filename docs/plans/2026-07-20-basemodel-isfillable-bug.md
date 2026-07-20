# `BaseModel::isFillable()` breaks `forceFill()` and factory-set guarded attributes

**Date found**: 2026-07-20
**Status**: Documented, not fixed — needs a dedicated audit before changing
**Priority**: Medium-high (silent data-loss bug, but fixing it has a wide, currently-unaudited blast radius)

## The bug

`app/Models/BaseModel.php` overrides Eloquent's `isFillable()`:

```php
public function isFillable($key)
{
    return in_array($key, $this->getFillable());
}
```

Laravel's default implementation short-circuits to `true` whenever `static::$unguarded` is
true:

```php
public function isFillable($key)
{
    if (static::$unguarded) {
        return true;
    }
    // ...
}
```

`static::$unguarded` is the flag `Model::unguarded()` sets for the duration of a callback —
it's what `forceFill()` uses internally, and it's also what **Laravel's model factories wrap
every `make()`/`create()` call in** (`Factory.php:399,521`), specifically so factories can set
attributes outside a model's `$fillable` list without needing every test-data field declared
fillable on the model itself.

BaseModel's override ignores `$unguarded` entirely, so both of these silently drop any
attribute not in the model's own `$fillable` array:

- `$model->forceFill(['created_at' => $x])->save()` — the whole point of `forceFill()` is to
  bypass this, and it doesn't.
- `SomeModel::factory()->create(['guarded_column' => $x])` — factories rely on the unguarded
  wrapper to set columns like `id`, timestamps, or anything the model owner didn't bother
  adding to `$fillable`.

No exception is thrown either way — `fill()` only throws when
`preventsSilentlyDiscardingAttributes()` is on (it isn't, by default), so the attribute is
just quietly never persisted. This is a silent-data-loss class of bug, which is worse than a
loud failure.

## How it was found

While implementing a fix for `ExamsController`/`CurriculumQueryService`'s attempt-history
queries, a new test (`createAssessmentAt()` helper in `tests/Pest.php`) needed to backdate
`Assessment::created_at` via `forceFill()` to test ordering deterministically. The backdated
value was silently ignored — every assessment kept `created_at` at the moment of creation
regardless of the requested date — traced back to this `isFillable()` override.

## Why it wasn't fixed inline

Patching `BaseModel::isFillable()` to check `static::$unguarded` first (matching Laravel's
default) is a one-line, semantically correct fix — and was applied and reverted during this
investigation. But because every model in the app extends `BaseModel`, and factories run
unguarded by design, the fix immediately changes behavior for **every factory in the test
suite**, not just `Assessment`. It surfaced one confirmed instance right away:
`database/factories/LessonFactory.php` sets `'domain_id' => Domain::factory()`, but per the
domain model (`Lesson` links course↔topics, not domains — see `docs/DOMAIN_MODEL.md`), the
`lessons` table has no `domain_id` column at all. With the bug in place, that factory default
was always silently discarded (so tests happened to pass); with it fixed, the factory
attempts a real `INSERT ... domain_id ...` and fails with `column "domain_id" of relation
"lessons" does not exist`.

That means there is likely more of this kind of drift elsewhere — factories, seeders, or
service code relying on `forceFill()`/mass-guarded-set that have been silently no-op'ing for
some attributes, undetected because nothing threw. Fixing `isFillable()` for real requires a
pass over every factory and every `forceFill()` call site in the codebase to find and correct
the columns that will suddenly start actually being written (or removing stale factory
defaults like `LessonFactory`'s `domain_id`), which is a separate, standalone piece of work.

## Recommended next step

Before fixing `isFillable()` project-wide:
1. Grep all factories in `database/factories/` for fields not present in the corresponding
   model's migration/schema, the way `LessonFactory::domain_id` was found here — that's the
   category of thing the fix will surface.
2. Grep all `forceFill(` call sites in `app/` for similar risk (anywhere setting a column not
   in that model's `$fillable`).
3. Apply the one-line fix, run the full suite, and fix each newly-surfaced factory/seeder
   issue as its own reviewable change rather than one large sweep.

Until then, code needing to bypass mass-assignment guarding on a `BaseModel` subclass should
go around Eloquent entirely (e.g. `DB::table(...)->update(...)`, as done in
`tests/Pest.php::createAssessmentAt()`) rather than relying on `forceFill()`.
