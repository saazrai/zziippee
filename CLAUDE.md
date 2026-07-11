# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

zziippee is a Laravel 13 + Inertia.js + Vue 3 + TypeScript e-learning platform selling certification exam prep products. The stack includes Laravel Reverb for WebSockets, spatie/laravel-permission for RBAC, Razorpay + Stripe for payments, and Laravel Auditing for compliance.

## Key Commands

```bash
# PHP backend
Composer install && cp .env.example .env && php artisan key:generate
php artisan migrate:fresh --seed          # Reset database
php artisan serve                          # Start dev server (port 8000)
./vendor/bin/pest                          # Run all tests
./vendor/bin/pest tests/Feature/SomeTest.php  # Single test file
./vendor/bin/pest --filter=test_name       # Single test
php artisan pint --test                   # Format code
./vendor/bin/phpstan                      # Static analysis

# JavaScript/Vue frontend
npm run dev                                # Vite dev server (port 5173)
npm run build                              # Production build
npm run test                               # Vitest (run once)
npm run test:watch                         # Vitest (watch mode)
npm run lint                               # ESLint with fix
npm run format                             # Prettier format

# Full stack development
# Vite runs on 5173, Laravel on 8000. Vite proxies to Laravel for SSR.
# Run both: npm run dev & php artisan serve
```

## Architecture

### Backend (PHP/Laravel)

- **Routes**: `routes/web.php` (web + Inertia pages), `routes/api.php` (REST API under `/api/*`), `routes/admin.php` (admin panel, included from web.php), `routes/auth.php`, `routes/settings.php`
- **Controllers**: Namespaced by area — `App\Http\Controllers\Admin\` (admin panel), `App\Http\Controllers\Api\` (REST API), `App\Http\Controllers\Learn\` (learning hub), `App\Http\Controllers\Auth\` (auth flows), `App\Http\Controllers\Tools\` (crypto tools), `App\Http\Controllers\WebhookController\` (payment webhooks)
- **Models**: 28+ Eloquent models in `app/Models/`. Core domain: `Product` → `Course` → `Domain`/`Topic` → `Lesson`/`Concept` → `Question`/`PBQ`. Commerce: `Order` → `OrderItem` → `Payment`/`Enrollment`. All models extend `App\Models\BaseModel`
- **Enums**: `EnrollmentStatus`, `OrderStatus`, `PaymentGateway`, `PaymentStatus`
- **Middleware**: `AdminAccess`, `EnsureUserEnrolled`, `CheckCookieConsent`, `CheckPrivacyConsent`, `ContentSecurityPolicy`, `HandleInertiaRequests` (shares props with Inertia)
- **Events/Listeners**: Domain events (`EnrollmentCreatedEvent`, `PaymentConfirmedEvent`, `RefundProcessedEvent`) with listener classes in `app/Listeners/`
- **Requests**: Form request validation in `app/Http/Requests/`

### Frontend (Vue 3 + Inertia)

- **Entry**: `resources/js/app.ts` — Inertia app with Pinia stores, Ziggy routing
- **Pages**: `resources/js/pages/` — Inertia page components organized by area (`Admin/`, `Learn/`, `auth/`, `tools/`, `pbq/`, `commerce/`)
- **Components**: Shared UI in `resources/js/components/`, shadcn/ui primitives under `components/shadcn/ui/`
- **Stores**: Pinia stores in `resources/js/stores/` (e.g., `sidebarStore`)
- **Styling**: Tailwind CSS 4 + @tailwindcss/forms + @tailwindcss/typography, theme system with dark mode support

### Admin Panel

Admin routes under `/admin/*`, protected by `AdminAccess` middleware + spatie roles/permissions. Sections: dashboard, users, permissions, catalog (vendors/courses/domains/topics/PBQs), questions, products, enrollments, orders, payments/refunds, exam settings, system logs.

### Key Domain Flows

1. **Purchase**: Product browse → Checkout → Payment (Razorpay/Stripe) → Webhook → Enrollment created
2. **Learning**: `/learn/{product}` → study notes, lessons, flashcards, videos, exams, study plan — gated by `EnsureUserEnrolled` middleware
3. **PBQs**: Performance-based questions with session tracking (`PBQAttempt`), drag-and-drop builder in admin

### Testing

- PHP: Pest (extends PHPUnit) in `tests/Feature/`, `tests/Unit/`, `tests/Browser/` (Laravel Dusk). All tests use `RefreshDatabase` trait with PostgreSQL
- JS: Vitest in `tests/js/`. Setup at `tests/js/setup.ts`. Tests cover Vue components (`AppShell`, `AppearanceTabs`) and composables (`useInitials`, `useToast`, `useTheme`)

### Test-Driven Development (required)

All new features and bugfixes follow **TDD**. Write the test first, watch it fail, then write the minimum code to make it pass, then refactor — the Red → Green → Refactor loop:

1. **Red** — write a failing test that captures the desired behavior (or reproduces the bug) *before* touching implementation. Run it and confirm it fails for the expected reason.
2. **Green** — write the simplest code that makes the test pass. No more than the test demands.
3. **Refactor** — clean up implementation and test with the suite green, then repeat.

Guidance:
- Do not write implementation code before a failing test exists for it.
- Bugfixes start with a regression test that fails on the current code.
- Prefer Pest feature tests for HTTP/domain flows and unit tests for pure logic (e.g. services holding canonical rules). Vue components/composables get Vitest tests.
- Run the relevant test after each step: `./vendor/bin/pest --filter=<name>` (PHP) or `npm run test` (JS). A task is not "done" until its tests pass and `php artisan pint --test` + `./vendor/bin/phpstan` are clean.

### Important Conventions

- **Migrations** (see `.cursor/rules/laravel-migrations.mdc` for the canonical version). Goal: the migrations directory should only ever contain `create_x_table.php` files — no `add_x_to_y`, `rename_x`, `remove_x`, `modify_x` bolt-ons.
  - **New table** → new migration file.
  - **Add/change/drop a column, index, or FK on an existing table** → edit the original migration that created that table. Do NOT create `add_x_to_y_table.php` / `modify_x_table.php`.
  - **Rename or remove a column** → same rule: edit the original `create_x_table` migration so it simply no longer has the old column/name. Do NOT create `rename_x_table.php` / `remove_x_table.php`.
  - **Rename a table** → edit the original migration in place (table name, `Schema::create('new_name', ...)`, `down()`'s `dropIfExists`) AND rename the migration *file itself* so its name still matches Laravel's `create_{current_table_name}_table` convention (e.g. `2026_04_11_000001_create_product_types_table.php` stays named after `product_types` for as long as that's the table's name — if it were renamed to `catalog_types`, the file becomes `..._create_catalog_types_table.php`).
    ```php
    // ❌ WRONG: php artisan make:migration add_course_id_to_question_import_runs_table
    // ✅ RIGHT: open 2026_04_07_194646_create_questions_table.php and add the column
    //           to the question_import_runs Schema::create() block directly.
    ```
  - **One-off *data* fixes** (renaming/removing seed *rows*, backfills) are not exempt either — don't leave them as standalone migrations. If the data comes from a Laravel seeder, fix the seeder. If it comes from an external sync (e.g. the Google Drive/Sheets product-type import), the migration isn't the right layer at all — fix the source data/import mapping and delete the one-time patch migration once its effect no longer needs reproducing on a fresh environment.
  - **Why this matters**: a bolt-on migration that's applied inconsistently across environments (e.g. someone runs a manual `ALTER TABLE` or a partial `migrate:fresh` in one place but not another) causes the `migrations` tracking table to drift from the real schema — `php artisan migrate` then fails with "column already exists" on an environment where the column is real but the tracking row is missing. Consolidating avoids the bolt-on file ever existing to drift in the first place.
  - After modifying an original migration: `php artisan migrate:fresh --seed`. This is a **dev-only** convention — once an environment has real data people depend on (including UAT, not just production), don't `migrate:fresh` it; use new incremental migrations instead and fix any tracking drift with a targeted `migrations` table correction, not a reset.
- **API versioning**: All public API routes are under `/api/*`
- **PBQ model**: Central to the assessment system — stores JSON question definition, links to courses/topics via pivot tables, tracks attempts
- **PII**: `App\Helpers\PIIRedaction` helper for data anonymization

### Course Inventory — Canonical Worksheet Definitions

Laravel is the Management/Control Plane for content production; Content Agents (MacBooks) are the Execution Plane; Google Drive is the source of truth for course spreadsheets. Full design: `docs/plans/2026-07-11-course-inventory-scheduler-design.md`. These per-row definitions for a **question worksheet** are canonical and must live in exactly one place (`WorksheetStatisticsService`) — never duplicate them:

- **Ready** — `production_ready === "Yes"`
- **Mapped** — `topic_concept_name` is not blank
- **Importable** — Mapped AND Ready
- **Needs Mapping** — NOT Mapped
- **Needs Regeneration** — Mapped AND `production_ready` starts with `"No"` (validation ran and failed)
- **Needs Validation** — Mapped AND `production_ready` is neither `"Yes"` nor starts with `"No"` (blank / not yet validated)
- **Progress** — Importable ÷ Rows (data rows only)

Drive layout: root folder **"Courses"** (`GOOGLE_DRIVE_INVENTORY_ROOT_FOLDER_ID`) → one subfolder per vendor → one spreadsheet per course. Loose config sheets at the root (`Vendors`, `Courses`, `Products`, `Product Types`, `ExamTopics`) belong to the existing catalog import, not the inventory scan. The UI reads only Laravel's DB; Drive is contacted only on explicit Refresh Inventory (Level 1) or Refresh Course (Level 2+3).
