# Troubleshooting

*Version 1.1 · Last updated 2026-07-18*

Known problems and fixes, grouped by area. Add new entries when you burn more than 30 minutes on something — with the fix, not just the symptom. Related: [ONBOARDING.md](ONBOARDING.md) · [OPERATING_MANUAL.md §17 Recovery](OPERATING_MANUAL.md#17-recovery-procedures).

## Environment / Setup

| Symptom | Cause → Fix |
|---|---|
| `pest` fails instantly: connection refused / database missing | Tests need PostgreSQL db `zziippee_test` with credentials from `phpunit.xml` (`saaz`/`Password` by default). `createdb zziippee_test` or edit phpunit.xml locally. |
| `SQLSTATE: column already exists` on `php artisan migrate` | Migration tracking drift (classic bolt-on problem). Do NOT re-run fresh on shared envs — insert/remove the offending row in the `migrations` table so tracking matches reality. Dev: `php artisan migrate:fresh --seed`. |
| Seeded admin login fails | Re-seed: `php artisan migrate:fresh --seed`; credentials in `database/seeders/AdminUserSeeder.php`. |
| `Class ... Factory not found` / factory returns null | New model's factory not registered in `BaseModel::newFactory()` match. Add it. |
| Google import features 500 | Missing service-account JSON at `storage/app/google/service-account.json` (`GOOGLE_SHEETS_CREDENTIALS`) or Drive/Sheets API not enabled for the service account. |

## Vite / Frontend Build

| Symptom | Cause → Fix |
|---|---|
| Blank page, console: `Page not found: ./pages/...` | Inertia name ↔ file path mismatch (case matters in prod builds even though the dev resolver is case-insensitive). Match `Inertia::render('admin/x/Y')` to `resources/js/pages/admin/x/Y.vue` exactly. |
| Assets load from wrong host / CSP violations in dev | Vite is pinned to IPv4 `127.0.0.1:5173` (see `vite.config.ts`) to avoid IPv6 CSP issues — use `http://localhost:8000` via `php artisan serve`, don't open the Vite port directly. |
| Styles missing after pull | Tailwind 4 + new utilities need a Vite restart; `rm -rf node_modules/.vite && npm run dev`. |
| `npm run build` fails on CI only (Linux) | Case-sensitive import paths (`@/Components/...` vs `@/components/...`) or the optionalDependencies rollup/lightningcss natives — `npm ci` after deleting `package-lock` drift. |
| Inertia progress bar missing | Intentional — disabled because strict CSP blocks its inline styles (`app.ts`). Don't re-enable without a CSP plan. |
| ESLint/naming CI failure | `npm run lint`, `npm run format`, `npm run lint:naming` locally; naming rules: PascalCase.vue, camelCase.ts, lowercase dirs, no spaces, no `.DS_Store`. |

## Composer / PHP

| Symptom | Cause → Fix |
|---|---|
| `Google\Task\Composer::cleanup` error on install | The composer.json `pre-autoload-dump` hook trims Google services to Drive+Sheets; ensure `google/apiclient` installed correctly — `composer install` again after clearing `vendor/`. |
| PHPStan disagrees with runtime | Level 6 with `treatPhpDocTypesAsCertain: false`; fix types rather than adding ignores; regenerate IDE metadata isn't used — trust larastan. |
| Pint changed generated seeder files | `database/seeders/StudyNotes` + `Questions` are excluded in `pint.json` — don't format them manually either. |
| Model relation method (`belongsTo`/`hasMany`/etc.) throws hundreds of unrelated "undefined property"/"relation not found" PHPStan errors wherever it's used | Larastan can't see a relation method at all if it lacks a native return type (`: BelongsTo`) — it silently drops out of the model's known relations rather than erroring on the method itself. Add the return type (plus `@return BelongsTo<Target, $this>` for full generics) and the cascade clears. See `docs/CODING_STANDARDS.md` §Laravel Conventions — "relations with return types" is non-negotiable for exactly this reason. |
| `Class "X" not found` at runtime, but only in CI/prod, not locally on macOS | macOS's default filesystem is case-insensitive; Composer's PSR-4 autoloader on Linux (CI, Laravel Cloud) is not. `Pbq::class` resolves locally even though the model is `class PBQ` in `PBQ.php` — it will fail to autoload on Linux. Grep `::class` references against the actual `^class ` declaration when this class of bug is suspected. |
| A CI workflow (`.github/workflows/*.yml`) shows "failure" on pushes to branches it isn't even configured to trigger on | The YAML itself is malformed. GitHub can't parse `on.push.branches` to evaluate the filter, so it reports a failure for every push regardless of branch, and the job never actually runs (0s duration, no job log). Validate with `ruby -ryaml -e "YAML.load_file('path')"` or similar — a generic YAML parser will catch structural errors a human skim won't. This is how `phpstan.yml` went unenforced from April to July 2026 (see `docs/plans/archive/2026-07-18-phpstan-cleanup-status.md`). |
| `.husky/pre-commit` runs but nothing in it actually executes — no lint output, no error, just a clean exit | The file had a leftover Husky v8 bootstrap line (`. "$(dirname -- "$0")/_/husky.sh"`). Husky v9 (installed here) doesn't need it, and its internal path check (`s=$(dirname "$(dirname "$0")")/$n`) resolves to a file that doesn't exist in this repo's layout, so `husky.sh` does `exit 0` immediately — which, because it's *sourced* not executed, exits the whole hook before any of your actual commands run. Test hooks with `git hook run <name>` (git ≥2.36) and check `$?` on a line by itself, not through a pipe (`| tail` etc. masks the hook's real exit code with the pipe's last command). Fix: delete the bootstrap line entirely — v9 hook files are just plain shell scripts. Also confirm `package.json` has a `"prepare": "husky"` script; without it, `core.hooksPath` (a local, per-clone git config — not something `git clone` transfers) is never set on a fresh checkout, so the hook silently doesn't exist for anyone except whoever ran `husky`/`npx husky` by hand once. This is how PHPStan/Pint went unenforced locally on every commit, on top of the CI gap above (see `docs/plans/archive/2026-07-18-phpstan-cleanup-status.md`). |
| `.husky/_/` shows modified/untracked files after running `npm install` or `npx husky` | Normal — Husky v9 regenerates `.husky/_/` (wrapper scripts for every git hook type) on every install via the `prepare` script, and it ships its own `.husky/_/.gitignore` (`*`) so none of it should be committed. If `git status` still shows a tracked file under `.husky/_/`, it's stale content from before v9 was adopted — `git rm --cached` it once; the regenerated version stays untracked from then on. |

## Laravel Runtime

| Symptom | Cause → Fix |
|---|---|
| 403 on a learn page while enrolled | `EnsureUserEnrolled` checks `User::hasAccessToProduct` — enrollment may be `expired`/`revoked` (check `enrollments.status`), or route bindings not scoped (`->scopeBindings()` is required on learn groups). |
| 401 JSON from `/api/orders` etc. | Those groups run `web` middleware (session + CSRF). Call them same-origin from an Inertia page with the CSRF token (axios does this automatically); they are not token-API endpoints. |
| Admin route redirects to login despite being logged in | `AdminAccess` requires the `access admin panel` permission; repeated denials rate-limit 5/10 min per user+IP (429). `php artisan` command `FixAdminPermissions` exists for repair. |
| Middleware alias not applying | `bootstrap/app.php` uses a single `alias()` call that replaces the whole map — a second call elsewhere would wipe aliases. Add to the existing array. |
| `withoutMiddleware(Foo::class)` in a test doesn't actually disable anything — the middleware still runs | `Foo` was never imported (or imported from the wrong namespace). `SomeClass::class` is just a compile-time string concatenation of the *current* namespace + name — PHP does not verify the class exists, so this silently produces `"Tests\Feature\Admin\Foo"` instead of the real `App\Http\Middleware\Foo`, and `withoutMiddleware()` matches nothing. Nothing throws; the test just behaves as if the call wasn't there. PHPStan level 6 does catch this (`class.notFound`) — another reason the pre-commit/CI gates above matter. Grep the test file's `use` block whenever a `withoutMiddleware()`/`::class` reference "does nothing." |
| `EnumClass::from($model->status)` throws `TypeError: Argument #1 must be of type int\|string, App\Enums\X given` | The attribute is already cast to that enum in `$casts`/`casts()`, so `$model->status` is already an `X` instance, not the raw backing value — calling `::from()` on it again is passing an enum where a scalar is expected. Just use `$model->status` directly. |
| `Mail::raw(...)` sends to nobody / throws — trying to pass recipient+subject as extra string args | `Mail::raw($text, $callback)` takes exactly two arguments; the second is a closure receiving the `Message` instance (`function ($message) { $message->to(...)->subject(...); }`), not positional strings. Passing a third argument, or a string where the callback goes, either errors or silently does the wrong thing. |
| Flash message not showing | Only `success`/`error` session keys are shared (`HandleInertiaRequests`); use those keys. |

## Queues / Jobs / Scheduler

| Symptom | Cause → Fix |
|---|---|
| Imports stuck at "queued" | No worker running: `php artisan queue:work` (database driver). Check `jobs`/`failed_jobs` tables. |
| Import "completed with errors" | Inspect the run's `*_import_errors` rows (admin import UI streams these); fix source sheet, re-run. |
| Content-agent tasks stuck `assigned` | Agent stopped heartbeating; the scheduled sweep (`markOfflineInactiveAgents`, 120 s) releases them — ensure `php artisan schedule:work` (dev) or the cron is running. |
| Orders stay `pending` forever locally | Webhooks can't reach localhost. Use the client-side `POST /api/payments/verify` path with gateway test keys, or tunnel webhooks. `ExpireUnpaidOrdersJob` will expire them after the window. |

## Permissions / RBAC

| Symptom | Cause → Fix |
|---|---|
| `There is no permission named ...` | Permission cache stale after seeding: `php artisan permission:cache-reset`. |
| New admin section 403s for admins | Grant the permission in `RolesAndPermissionsSeeder` (and re-seed) or via `/admin/permissions`; catalog area additionally requires `can:manage catalog`. |

## Database

| Symptom | Cause → Fix |
|---|---|
| Morph queries returning nothing | Question attachments are MorphToMany through `question_*` pivots — query via the relation (`$domain->resolvedQuestions()`), not manual joins. |
| Slug route binding 404 after rename | `BaseModel::getRouteKeyName()` auto-uses `slug` when present; regenerating slugs invalidates old URLs. |

## Dusk / Browser Tests

| Symptom | Cause → Fix |
|---|---|
| Dusk can't connect | App must be serving (`php artisan serve`) and Chrome/chromedriver versions must match (chromedriver pinned in package.json devDependencies). |
| Headless differences | `DUSK_HEADLESS=true` in phpunit.dusk.xml/env; screenshots in `tests/Browser/screenshots` show the failure state. |

## Deployment (Laravel Cloud)

| Symptom | Cause → Fix |
|---|---|
| Deploy fails on migrations | Never fresh; write an incremental migration for the deployed env; reconcile the `migrations` table if drifted (see Environment section above). |
| Works locally, 500 in UAT | Check env parity against `.env.example` keys (new keys must be added in Laravel Cloud), and `storage/` permissions/service-account file presence. |
| WebSockets not connecting in prod | Reverb host/scheme env config; frontend echoes to the configured broadcast connection (`BROADCAST_CONNECTION`). |
