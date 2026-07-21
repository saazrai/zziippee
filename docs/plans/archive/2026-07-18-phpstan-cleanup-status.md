# PHPStan Cleanup Status

**Date started**: 2026-07-18
**Date completed**: 2026-07-21
**Status**: Done — 0 errors project-wide (`app/` + `tests/`), verified clean in a fresh full-project run
**Priority**: Medium (CI gate now works; this is paying down the backlog it was supposed to prevent)

## Completion note (2026-07-21)

Finished the remaining backlog: `app/Services` (114 errors), `app/Models` (68),
`tests/Feature` + `tests/Unit` (80), `app/Traits`/`Listeners`/`Mail`/`Jobs` (37), and the
remaining `app/Imports` files. `./vendor/bin/phpstan analyse` now reports `[OK] No errors`.

Two additional root causes surfaced and were fixed, beyond the original scope:

1. Larastan's `parseModelCastsMethod` option (needed to read Laravel 11's `casts(): array`
   method style, which several models here use) defaults to `false` and wasn't enabled in
   `phpstan.neon`. Without it, Larastan can't resolve those models' attribute types at all,
   which cascaded into a batch of otherwise-inexplicable type errors on unrelated code that
   merely *read* those attributes. Now `parseModelCastsMethod: true` in `phpstan.neon`.
2. `.husky/pre-commit` had a stale Husky v8 bootstrap line that silently `exit 0`'d the
   entire hook on every commit — so even before the CI YAML bug (below), nothing was
   enforcing Pint/PHPStan locally either. Fixed alongside a missing `"prepare": "husky"`
   script in `package.json` (without which a fresh clone never gets the hook wired up at
   all, since `core.hooksPath` is a local git config, not something `git clone` transfers).
   Pint + PHPStan now run automatically on staged PHP files pre-commit. Full details:
   `docs/TROUBLESHOOTING.md` §Composer / PHP.

Verified via the full `Unit`+`Feature` Pest suite: identical pass/fail counts before and
after every batch of fixes (874 passed / 332 pre-existing, unrelated failures both before
and after — confirmed via `git stash` comparison), so none of this cleanup changed runtime
behavior except where a genuine bug was found and fixed on purpose (see below).

Real bugs found and fixed in this final push (same "opportunistic, not the original ask"
category as the list below):
- `SendRefundNotificationEmail`: `Mail::raw()` called with 3 positional args instead of a
  recipient/subject callback — would throw at runtime, not just a type nit.
- `Order`/`Enrollment`/`Payment::getStatusEnum()`: called `EnumClass::from()` on an
  already-enum-cast attribute — guaranteed `TypeError` if ever invoked.
- 8 test files imported `CheckUserActive`/`VerifyCsrfToken` from the wrong namespace, so
  `withoutMiddleware()` was silently never disabling them in those tests.
- `CourseImportService::import()`: an early-return array was missing 3 keys from its
  declared return shape.
- `StripePaymentService`: float-cents arithmetic on a `decimal:2`-cast field; now rounded
  before casting to int, avoiding floating-point drift in the amount sent to Stripe.

This doc can move to `docs/plans/archive/` — fully delivered, nothing left to track.

---

## Background

`.github/workflows/phpstan.yml` had a YAML indentation bug (step keys indented deeper than
their `- name:` sequence marker) that made the file unparseable. GitHub reported every push,
on every branch, as a failed run — including branches the workflow doesn't even trigger on —
because it couldn't parse `on.push.branches` to evaluate the filter at all. The job itself
never ran. This had been broken since the workflow was created (2026-04-13) through
2026-07-18, so `./vendor/bin/phpstan analyse` was never actually enforced in CI despite being
listed as a required gate in `CLAUDE.md`'s PR checklist and `docs/CODING_STANDARDS.md`.

By the time the workflow was fixed, `app/` + `tests/` had accumulated **3031 real PHPStan
(level 6) errors** across 287 files. See `docs/TROUBLESHOOTING.md` §Composer / PHP for the
YAML-validation gotcha and the case-sensitivity bug this surfaced.

**Decision**: no baseline file. A baseline would make the gate pass immediately but freezes
existing debt rather than fixing it, and this codebase is small enough (287 files) that
working through it in prioritized batches is tractable. If a future session judges otherwise,
`phpstan --generate-baseline` is the fallback — but that's a reversal of this decision, not a
continuation of it, and should be called out as such.

## Approach that worked

1. Get the real count first (`--error-format=json`, sum `files[*].errors`) — GitHub's email/PR
   annotations truncate to ~10 entries and will badly undersell the scope.
2. Fix `app/` before `tests/` — production code risk-adjusts higher.
3. Split fixes into two risk tiers and do the safe tier first:
   - **Mechanical, zero behavior risk**: missing return types on Eloquent scopes/relations,
     missing array/generic type params, missing param types. These are pure annotations —
     PHP doesn't enforce them differently at runtime, so getting one wrong doesn't break
     anything, it just leaves an inaccurate type.
   - **Higher risk**: `property.notFound`, `argument.type`, mismatched return types on
     methods that already declare one. These often are real bugs, but require reading the
     call site to fix correctly — a wrong guess here is a real runtime regression risk
     (PHP enforces declared return types with a `TypeError`).
4. Automate the mechanical tier where the pattern is uniform enough (see script approach
   below), but verify every automated batch with: `php -l` on every changed file, Pint
   (`--test` then apply), `phpstan analyse` on just the changed files, then a **stash-diff
   test comparison** — run the full relevant Pest suite with changes applied, `git stash`,
   run again, confirm identical pass/fail counts, `git stash pop`. This catches automation
   bugs that syntax-check and Pint can't (e.g. a wrong generic type param is syntactically
   fine and Pint-clean but semantically wrong).
5. Commit per logical batch, not one giant commit — makes review and (if needed) revert
   tractable, and each commit is independently verifiable.

## Automation pitfalls hit (for the next person scripting this)

- Regex docblock detection needs to handle three shapes separately: multi-line `/** ... */`,
  one-line `/** @return X */`, and no docblock at all. A pattern that only handles one shape
  will silently skip or mangle the others — always dry-run and diff-review before trusting
  "N files modified" output.
- Laravel/Larastan relation generics use `$this` for the declaring-model type parameter, not
  `static` — e.g. `@return BelongsTo<Course, $this>`, not `<Course, static>`. Using `static`
  is syntactically valid but PHPStan will flag every such method as a return-type mismatch
  against Laravel's own stubs, effectively trading one error for another.
- `HasManyThrough` needs 3 generic type args (related, intermediate, declaring); most other
  relations need 2. `BelongsToMany`/`MorphToMany` accept 2–4 (pivot model and accessor have
  defaults) — 2 is enough unless a custom pivot model (`->using(CustomPivot::class)`) is in
  play, in which case it must be named explicitly or PHPStan reports a mismatch.

## Real bugs found while doing this (not part of the original ask, fixed opportunistically)

Fixed:
- `Usage::questions()/pbqs()/studyNotes()` declared return type `MorphedByMany`, which is not
  a real class anywhere in the Laravel framework — calling any of them would throw "class not
  found". Changed to the actual runtime type, `MorphToMany`.
- `Usage::pbqs()` referenced `Pbq::class` instead of `PBQ::class` — see the case-sensitivity
  TROUBLESHOOTING entry.
- `Api\OrderController::show($order)` had no type hint, so Laravel's implicit route-model
  binding never resolved it; `$order` was the raw route-parameter string, and
  `$order->user_id` would fatal.
- `User` model was missing an `orders()` relation despite two controllers
  (`Api\OrderController::index`, `Api\V1\CommerceController::index`) already calling
  `$request->user()->orders()`.

Found, **not yet fixed** — pick these up first in the next session:
- `Api\V1\CommerceController::index()` line ~307 maps order items to
  `'amount' => $item->amount`, but `OrderItem` has no `amount` column/fillable (it has
  `unit_price` and `subtotal`). This doesn't crash — Eloquent's magic `__get` returns `null`
  for unknown attributes — but every order-item `amount` in that API response is silently
  `null`. Needs a decision on whether `subtotal` or `unit_price` is the intended value before
  fixing.
- `Admin\ProductController::store()` and `::update()` throw
  `new ValidationException("Duplicate {$plan} plan...")` — a string — but
  `Illuminate\Validation\ValidationException`'s constructor requires a `Validator` instance as
  its first argument. This will throw an unrelated `TypeError` instead of a validation error
  whenever a duplicate price plan is submitted. Fix: either build a real `Validator` via
  `Validator::make(...)->after(...)` or throw a different exception type
  (`InvalidArgumentException` + catch it, or a domain exception).

## Progress

| Scope | Errors at session start | Errors now | Commits |
|---|---|---|---|
| `app/` | 1262 | 570 | `7aefb25`, `2108756`, `fe6cbc9` |
| `tests/` | 1807 | 1807 (untouched) | — |

`app/Models/` is essentially clean (mechanical tier only — a handful of `argument.templateType`
/ `property.notFound` remain, not yet triaged). Remaining `app/` scope is concentrated in
`app/Http/Controllers` (the `property.notFound`/`argument.type` tier — real bugs likely mixed
in, per the pattern above) and `app/Services` (mostly still the mechanical tier — hasn't been
started).

## Next steps, in priority order

1. Fix the two known real bugs above (`OrderItem::$amount`, `ValidationException` misuse).
2. `app/Services` mechanical tier (missing array/generic types) — same safe pattern as the
   Models batch, should be similarly automatable.
3. `app/Http/Controllers` `property.notFound`/`argument.type` tier — file by file, no
   automation (each one needs the call site read).
4. `tests/` — get a fresh count first; it may have shifted from 1807 given other work has
   landed on `uat` concurrently with this cleanup. Decide fresh whether the same batching
   approach applies or whether test files warrant different handling (e.g. some errors may be
   from Pest's macro-injected methods already covered by `phpstan.neon`'s `ignoreErrors`, but
   most weren't in that bucket when last measured).
