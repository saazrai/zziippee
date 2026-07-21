# CLAUDE.md — AI Operating Guide

*Version 1.0 · Last updated 2026-07-12*

Operating guide for AI coding agents (Claude, GPT, Qwen, Gemma, DeepSeek, etc.) and human engineers working in this repository. Keep this file concise; deep detail lives in `docs/` (see [Documentation Map](#documentation-map)).

## Project Overview

**zziippee** (brand: SaazAcademy / SecureStart™) is an e-learning platform selling certification exam prep for IT security certifications (CompTIA, ISC2, ISACA, EC-Council).

- Users buy **Products** (a course + access duration), get an **Enrollment**, and study via the **Learn hub**: study notes, lessons, practice quizzes, domain tests, full exam simulations, flashcards, videos, PBQs.
- An **admin panel** manages the catalog, questions, orders, payments, users, and content production.
- Content is produced from **Google Drive/Sheets** spreadsheets, imported into Laravel; **Content Agents** (MacBooks running AI tasks) generate/validate questions via a task queue.
- Free public **crypto tools** (`/tools/*`) drive traffic.

Environments: Production `zziippee.com` · UAT `zziippee.laravel.cloud` (branch `uat`) · Dev `localhost`. Hosted on Laravel Cloud.

## Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13, PHP 8.2+ (CI runs 8.4), PostgreSQL |
| Frontend | Vue 3 + TypeScript + Inertia.js v3 (no separate SPA/API split) |
| Build | Vite 6, Tailwind CSS 4, shadcn/ui (reka-ui) components |
| State/Routing | Pinia, Ziggy (Laravel routes in JS) |
| Auth/RBAC | Laravel session auth + Socialite (Google), spatie/laravel-permission |
| Payments | Razorpay, Stripe (PayPal gateway class exists; refunds unsupported for PayPal) |
| Realtime | Laravel Reverb (WebSockets), laravel-echo |
| Audit/Compliance | owen-it/laravel-auditing, PII redaction helper |
| Mail | Brevo (custom transport `app/Mail/BrevoTransport.php`) |
| Imports | Google Drive/Sheets API, maatwebsite/excel |
| Tests | Pest 4 (Feature/Unit), Laravel Dusk (Browser), Vitest (JS) |
| Quality | Pint (laravel preset), PHPStan/Larastan level 6, ESLint + Prettier |

## Common Commands

```bash
# Setup
composer install && cp .env.example .env && php artisan key:generate
php artisan migrate:fresh --seed          # Reset database (DEV ONLY — never on UAT/prod)

# Run (two processes)
php artisan serve                          # Laravel :8000
npm run dev                                # Vite :5173

# PHP quality gate (all must pass before "done")
./vendor/bin/pest                          # All PHP tests
./vendor/bin/pest tests/Feature/SomeTest.php
./vendor/bin/pest --filter=test_name
php artisan pint --test                    # Format check (pint without --test to fix)
./vendor/bin/phpstan                       # Static analysis (level 6)

# JS quality gate
npm run test                               # Vitest once (test:watch for watch mode)
npm run lint                               # ESLint (fixes in place)
npm run format                             # Prettier
npm run lint:naming                        # File-naming rules (scripts/check-resource-naming.mjs)

# Build
npm run build                              # Production build
npm run build:ssr                          # Build + SSR bundle
```

## Directory Map

```
app/
  Console/Commands/       # Artisan commands (audit cleanup, permission fixes, proficiency rebuild)
  Contracts/              # PaymentGatewayInterface
  Enums/                  # Backed enums: OrderStatus, PaymentStatus, PaymentGateway, EnrollmentStatus,
                          #   AgentStatus, AgentTaskStatus/Type, ScanLevel/Status, WorksheetType, ...
  Events/ + Listeners/    # Payment/enrollment/refund domain events; scheduler events
  Exam/                   # Exam engine subsystem: Contracts, DTO (ExamState), Engines
                          #   (LinearPracticeEngine, SimulationEngine), Factories, Support
  Helpers/                # PIIRedaction
  Http/
    Controllers/          # By area: Admin/, Api/, Auth/, Learn/, Catalog/, Legal/, Settings/, Tools/
    Middleware/           # AdminAccess, EnsureUserEnrolled, AuthenticateAgent, CSP, consent, ...
    Requests/             # Form Request validation classes
    Responses/            # ApiResponse (standard JSON envelope)
    Services/             # Payment gateways: PaymentGatewayManager, RazorpayGateway, StripeGateway, PayPalGateway
  Imports/                # maatwebsite/excel sheet importers (Questions, Concepts, StudyNotes, ...)
  Jobs/                   # Queue jobs: Import*, ExpireUnpaidOrdersJob, ProcessPaymentWebhookJob,
                          #   Inventory/ (Drive scans), Scheduler/ (agent task assignment)
  Models/                 # 60+ Eloquent models; ALL extend App\Models\BaseModel (except User)
  Policies/               # CoursePolicy, EnrollmentPolicy, PaymentPolicy
  Services/               # Domain logic: OrderService, EnrollmentService, Exam*, *ImportService,
                          #   Inventory/ (WorksheetStatisticsService = canonical), Scheduler/ (TaskQueue, AgentRegistry)
  Traits/                 # HasQuestions, QueriesDifficultyLevels
bootstrap/app.php         # Middleware registration, aliases, CSRF exceptions (Laravel 13 style)
config/                   # ai.php (LLM providers), inventory.php, privacy.php, audit.php, ...
database/
  migrations/             # create_*_table files ONLY — see Migration Rules below
  seeders/ + factories/   # DatabaseSeeder chain; factories registered in BaseModel::newFactory()
routes/
  web.php                 # Inertia pages, tools, learn hub, webhooks; includes admin/settings/auth
  admin.php               # /admin/* (included from web.php inside auth+AdminAccess group)
  api.php                 # /api/* — PBQ, orders, agents; several groups use web+session middleware
  auth.php, settings.php, console.php (scheduled jobs)
resources/js/
  app.ts                  # Inertia entry; ssr.ts for SSR
  pages/                  # Inertia pages by area (admin/, learn/, tools/, pbq/, commerce/, ...)
  components/             # Shared components; shadcn/ui primitives in components/shadcn/ui/
  layouts/                # AdminLayout, AppLayout, LearnLayout, AuthLayout, StudyLayout, ...
  composables/ stores/ services/ types/ lib/ utils/
tests/
  Feature/ Unit/          # Pest + RefreshDatabase on PostgreSQL (zziippee_test)
  Browser/                # Dusk
  js/                     # Vitest (jsdom), setup at tests/js/setup.ts
docs/                     # Engineering documentation — see Documentation Map
```

## Architecture Summary

Full detail: [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).

- **Monolith**: Laravel serves Inertia pages; Vue components render them. There is no standalone REST frontend; `/api/*` endpoints are for XHR from Inertia pages, the PBQ engine, and Content Agents.
- **Request flow**: route → middleware → Form Request → controller → service → Eloquent model → Inertia render (web) or `ApiResponse` JSON (api).
- **No repository layer.** Controllers and services use Eloquent directly. Do not introduce repositories.
- **Domain core**: `Product` → `Course` → `Domain` → `Objective` → `Topic` → `Concept`; `Lesson` links course↔topics; `Question`/`PBQ` attach to curriculum via morph/pivot tables.
- **Commerce**: `Order` → `OrderItem`; `Payment` (one per order); success fires `PaymentConfirmedEvent` → listener creates `Enrollment`s. Refund fires `RefundProcessedEvent` → revokes enrollments.
- **Assessments**: `Assessment` (UUID) + `AssessmentResponse`; engine selected by `ExamEngineFactory` from `ExamSetting` policy (`linear_locked` → SimulationEngine, else LinearPracticeEngine).
- **Content plane**: Laravel = management/control plane; Content Agents (MacBooks) = execution plane; Google Drive = source of truth for course spreadsheets. Design: `docs/plans/2026-07-11-course-inventory-scheduler-design.md`.

## Coding Rules

Full standards: [docs/CODING_STANDARDS.md](docs/CODING_STANDARDS.md).

1. **TDD is mandatory.** Red → Green → Refactor. Write the failing test before implementation; bugfixes start with a regression test. A task is not done until relevant tests pass AND `php artisan pint --test` AND `./vendor/bin/phpstan` are clean. **Run these two before every commit, not just at the end of a task** — `.husky/pre-commit` enforces this automatically on staged PHP files (see below), but don't rely on the hook alone; a large PHPStan backlog (3000+ errors) accumulated once already when both the CI gate and the local hook were silently broken for months (`docs/plans/archive/2026-07-18-phpstan-cleanup-status.md`, `docs/TROUBLESHOOTING.md` §Composer / PHP). If the hook or CI ever goes quiet (no output, suspiciously fast, or a workflow shows failures on branches it shouldn't even run on), treat that as a bug in the gate itself, not a pass — verify with `git hook run pre-commit` and `ruby -ryaml -e "YAML.load_file('path')"` respectively before trusting it again.
2. **Models extend `BaseModel`** (`$guarded` defaults, hidden sensitive fields, `scopeActive`, `scopeOrdered`, slug route keys). Register new factories in `BaseModel::newFactory()`'s match.
3. **Validation lives in Form Requests** (`app/Http/Requests/`), not inline in controllers.
4. **Business logic lives in Services**, controllers stay thin. Canonical rules (e.g. worksheet row definitions) live in exactly ONE service — never duplicate.
5. **Web controllers return Inertia** (`Inertia::render('area/Page')`); **API controllers return JSON** (prefer `ApiResponse`). Never mix.
6. **Authorization**: policies + `$this->authorize()`, or route middleware (`admin`, `enrolled`, `can:...`). Always verify ownership (`$order->user_id === auth()->id()`).
7. **Enums** for statuses — backed string enums in `app/Enums/` with `label()`/`values()`.
8. **Frontend naming** (enforced by `npm run lint:naming`): Vue files PascalCase, TS files camelCase, directories lowercase.
9. **Logging** via `LoggingService` with structured context arrays (see `docs/LOGGING-GUIDE.md`). Security events to the `security` log channel.
10. **PII**: run gateway responses and exports through `App\Helpers\PIIRedaction` before persisting.

## Migration Rules (critical — read before touching database/migrations)

Canonical version: `.cursor/rules/laravel-migrations.mdc`. Goal: the migrations directory only ever contains `create_x_table.php` files.

- **New table** → new `create_x_table` migration.
- **Add/change/drop/rename column, index, FK** → edit the ORIGINAL `create_*` migration. Never create `add_x_to_y` / `modify_x` / `rename_x` / `remove_x` bolt-ons.
- **Rename a table** → edit the original migration in place AND rename the migration file to match `create_{current_table_name}_table`.
- **One-off data fixes** → fix the seeder (if seeded) or the external source/import mapping (if synced from Drive/Sheets). Don't leave standalone data-patch migrations.
- After editing an original migration: `php artisan migrate:fresh --seed` — **dev only**. Environments with real data (UAT and production) get new incremental migrations instead, plus targeted `migrations`-table corrections for drift. Never `migrate:fresh` UAT/prod.
- **Why**: bolt-on migrations applied inconsistently across environments cause tracking-table drift ("column already exists" failures). Consolidation prevents the bolt-on from existing at all.

```php
// ❌ WRONG: php artisan make:migration add_course_id_to_question_import_runs_table
// ✅ RIGHT: open 2026_04_07_194646_create_questions_table.php and add the column
//           to the question_import_runs Schema::create() block directly.
```

## Forbidden Practices

- ❌ Bolt-on migrations (`add_*`, `modify_*`, `rename_*`, `remove_*`) — see above.
- ❌ `migrate:fresh` on UAT or production.
- ❌ Implementation code before a failing test exists (TDD).
- ❌ Disabling CSRF, auth, validation, or CSP to "make something work". Webhook CSRF exceptions are already registered in `bootstrap/app.php`.
- ❌ Introducing new architectural layers (repositories, CQRS, DDD modules) — document-first via an ADR in `docs/DECISION_RECORDS.md` if you believe one is needed.
- ❌ Duplicating canonical business rules (worksheet definitions, exam policy resolution, enrollment status transitions) outside their single owning service/enum.
- ❌ Raw `v-html` without `DOMPurify.sanitize()`.
- ❌ Exposing `password`, tokens, keys, or unredacted gateway payloads in responses, logs, or serialized models.
- ❌ New `.env` reads outside `config/*` files (`env()` only in config).
- ❌ Committing directly to `main`. Work on feature branches; UAT tracks the `uat` branch.

## Course Inventory — Canonical Worksheet Definitions

These per-row definitions for a **question worksheet** are canonical and live in exactly one place (`app/Services/Inventory/WorksheetStatisticsService.php`) — never duplicate them:

- **Ready** — `production_ready === "Yes"`
- **Mapped** — `topic_concept_name` is not blank
- **Importable** — Mapped AND Ready
- **Needs Mapping** — NOT Mapped
- **Needs Regeneration** — Mapped AND `production_ready` starts with `"No"` (validation ran and failed)
- **Needs Validation** — Mapped AND `production_ready` is neither `"Yes"` nor starts with `"No"` (blank / not yet validated)
- **Progress** — Importable ÷ Rows (data rows only)

Drive layout: root folder **"Courses"** (`GOOGLE_DRIVE_INVENTORY_ROOT_FOLDER_ID`) → one subfolder per vendor → one spreadsheet per course. Loose config sheets at the root (`Vendors`, `Courses`, `Products`, `Product Types`, `ExamTopics`) belong to the catalog import, not the inventory scan. The UI reads only Laravel's DB; Drive is contacted only on explicit Refresh Inventory (Level 1) or Refresh Course (Level 2+3).

## Canonical Proficiency Bands

The learner-facing proficiency label/level shown *anywhere* (Practice Quizzes index, quiz completion banner, attempt review) is canonical and lives in exactly one place — `App\Services\LearnerProficiencyService::bandForScore()` — never duplicate these thresholds:

| Score | Level | Label |
|---|---|---|
| 90–100 | 6 | Expert |
| 80–89 | 5 | Advanced |
| 70–79 | 4 | Proficient |
| 60–69 | 3 | Developing |
| 40–59 | 2 | Emerging |
| < 40 | 1 | Foundational |

This is **score-derived only**. The adaptive practice engine (`AdaptivePracticeService`) separately tracks a 1–5 difficulty tier (`computeMastery()`) to drive question selection and stopping rules — that value is internal to the engine and must never be surfaced to a learner as a "proficiency" result. When adding a new place that shows a learner their proficiency, call `bandForScore()`, don't re-derive thresholds.

**Color is canonical too, from the same service.** `LearnerProficiencyService::colorsForLevel()` returns hex values (light + dark, for text/bg/border/dot) for a level — `bandForScore()`'s return already includes it under `color`. Red/amber below the 70% exam-ready line (Foundational/Emerging/Developing), green/blue at or above it (Proficient/Advanced/Expert). This is sent to **both web and mobile** in every proficiency payload (`summaryForProduct()`, the adaptive-completion response, both `review()` endpoints) so a learner sees the same color on every platform. Never hardcode a level→color mapping in a frontend (Vue, mobile native, or otherwise) — read `proficiency_color` off the API/Inertia response.

## Feature Workflow

Full lifecycle: [docs/FEATURE_DEVELOPMENT.md](docs/FEATURE_DEVELOPMENT.md). Condensed loop:

1. Read relevant docs (`docs/ARCHITECTURE.md`, `docs/DOMAIN_MODEL.md`) and the existing code in the area you're changing.
2. Branch from `main` (or `uat` for UAT-targeted work — match the current base branch).
3. Write the failing test (Pest for HTTP/domain, Vitest for Vue/composables).
4. Implement the minimum to pass. Follow existing patterns in the same directory.
5. Refactor with the suite green.
6. Run the full quality gate: `./vendor/bin/pest && php artisan pint --test && ./vendor/bin/phpstan && npm run lint && npm run test`.
7. Update docs if behavior/architecture changed (see checklist below).

## Pull Request Checklist

- [ ] Tests written first and passing (`./vendor/bin/pest`, `npm run test`)
- [ ] `php artisan pint --test` clean
- [ ] `./vendor/bin/phpstan` clean
- [ ] `npm run lint` + `npm run format:check` + `npm run lint:naming` clean
- [ ] `npm run build` succeeds
- [ ] No bolt-on migrations; edited original `create_*` files where schema changed
- [ ] New routes protected by the right middleware (`auth`, `verified`, `admin`, `enrolled`, throttles)
- [ ] Authorization/ownership checks present; no PII/secrets leaked
- [ ] Docs updated (`docs/DOMAIN_MODEL.md` for new models, `docs/DECISION_RECORDS.md` for architectural decisions, this file only if operating rules changed)
- [ ] Commit messages follow existing style: `feat:`, `fix:`, `refactor:`, `docs:` prefixes

## Documentation Map

| Doc | Purpose |
|---|---|
| [docs/OPERATING_MANUAL.md](docs/OPERATING_MANUAL.md) | How the whole project operates (vision → release) |
| [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) | Layers, request lifecycle, flows, integrations |
| [docs/CODEBASE_GUIDE.md](docs/CODEBASE_GUIDE.md) | Directory-by-directory guide with import rules |
| [docs/AI_AGENT_GUIDE.md](docs/AI_AGENT_GUIDE.md) | How AI agents should explore, change, and verify code |
| [docs/FEATURE_DEVELOPMENT.md](docs/FEATURE_DEVELOPMENT.md) | Feature lifecycle and required artifacts |
| [docs/CODING_STANDARDS.md](docs/CODING_STANDARDS.md) | PHP/Laravel/Vue/TS/Tailwind standards |
| [docs/DOMAIN_MODEL.md](docs/DOMAIN_MODEL.md) | Every major domain object and its lifecycle |
| [docs/DECISION_RECORDS.md](docs/DECISION_RECORDS.md) | ADR index — architectural decisions |
| [docs/ONBOARDING.md](docs/ONBOARDING.md) | Day-one setup and productivity guide |
| [docs/TESTING_GUIDE.md](docs/TESTING_GUIDE.md) | Test philosophy, pyramid, factories, coverage |
| [docs/TROUBLESHOOTING.md](docs/TROUBLESHOOTING.md) | Known problems and fixes |
| [docs/GLOSSARY.md](docs/GLOSSARY.md) | Business + technical vocabulary |
| docs/PBQ-ENGINE.md, docs/PBQ-AUTHORING.md | PBQ engine internals and authoring |
| docs/LOGGING-GUIDE.md | LoggingService usage |
| docs/PRD.md | Product requirements |
| docs/plans/ | Design specs (course inventory scheduler, etc.) |

## graphify

This project has a knowledge graph at graphify-out/ with god nodes, community structure, and cross-file relationships.

Rules:
- For all non-trivial codebase tasks (analysis, feature implementation, bug fixes, refactoring and architectural questions), first run `graphify query "<question>"` when `graphify-out/graph.json` exists.
- Use `graphify path "<A>" "<B>"` for relationships.
- Use `graphify explain "<concept>"` for focused concepts.
- If `graphify-out/wiki/index.md` exists, use it for broad navigation instead of raw source browsing.
- Read `graphify-out/GRAPH_REPORT.md` only for broad architecture review or when query/path/explain do not surface enough context.
- After modifying code, run `graphify update .` to keep the graph current (AST-only, no API cost).
