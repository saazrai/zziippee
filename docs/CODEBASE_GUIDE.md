# Codebase Guide

*Version 1.0 · Last updated 2026-07-12*

Directory-by-directory guide: purpose, dependencies, allowed/forbidden imports, example responsibilities. For the conceptual view see [ARCHITECTURE.md](ARCHITECTURE.md).

Ownership note: the project currently has a single maintainer (Saaz Rai); "ownership" below describes which layer owns which responsibility, not people.

## Backend — `app/`

### `app/Models/`
- **Purpose**: Eloquent models (60+). All extend `App\Models\BaseModel` except `User` (extends `Authenticatable`; shares conventions).
- **BaseModel provides**: `$guarded` safe defaults, hidden sensitive fields, sensitive-key stripping in `toArray()`, `scopeActive()`, `scopeOrdered()`, slug-aware `getRouteKeyName()`, and the **factory registry** — new factories must be added to `BaseModel::newFactory()`'s `match`.
- **May import**: enums, traits, other models, framework. **Must not import**: controllers, requests, services (legacy exception: `User` → `PrivacyConsentService`).
- **Examples**: `Order::isPaid()`, `Enrollment::revoke()`, `Question` morph relations via `HasQuestions`.

### `app/Services/`
- **Purpose**: domain logic. One concern per class. This is where business rules live.
- **Sub-namespaces**: `Inventory/` (Drive discovery, worksheet scan/import, **`WorksheetStatisticsService` — canonical worksheet row definitions**), `Scheduler/` (`AgentRegistry`, `TaskQueue`, `AssignmentService`).
- **May import**: models, enums, events, jobs, other services, SDKs. **Must not import**: controllers, requests, Inertia.
- **Examples**: `OrderService::createOrder/handlePaymentConfirmed/processRefund`, `EnrollmentService::enrollUserFromOrder`, `ExamScoringService`, `QuestionPoolService`, `LoggingService` (structured logging — see [LOGGING-GUIDE.md](LOGGING-GUIDE.md)).
- Bindings/singletons are registered in `AppServiceProvider::register()`.

### `app/Http/Controllers/`
- **Purpose**: thin request orchestration, namespaced by area:
  - `Admin/` (+ `Catalog/`, `Inventory/`, `Master/`, `System/`) — admin panel (Inertia).
  - `Api/` — JSON endpoints (PBQ, orders, payments, agents, library, preferences).
  - `Auth/` — login/register/verification/social; `Settings/` — profile/password.
  - `Learn/` — the learn hub (exams, quizzes, notes, resources).
  - `Catalog/` — public catalog; `Legal/` — privacy/terms/consent; `Tools/` — crypto tools.
  - `WebhookController` — payment webhooks (signature verification, then queue).
- **Rule**: Web controllers return `Inertia::render(...)`; API controllers return JSON (`ApiResponse`). Validate via Form Requests; authorize via policies/middleware; delegate logic to services.
- **May import**: requests, services, models (for simple reads), policies, `ApiResponse`. **Must not**: contain multi-step business rules, raw SQL, or gateway SDK calls.

### `app/Http/Middleware/`
- `AdminAccess` (admin permission + rate-limited failure logging), `EnsureUserEnrolled` (product/course access), `AuthenticateAgent` (content-agent tokens), `CheckUserActive`, `CheckPrivacyConsent`/`CheckCookieConsent`/`EnforceConsentForAnalyticsAndMarketing`, `ContentSecurityPolicy`, `HandleAppearance`, `LogAdminAttempts`, `HandleInertiaRequests` (shared props: `auth.user`, `auth.roles`, `ziggy`, `flash`, `sidebarOpen`).
- Registered + aliased in `bootstrap/app.php` (single `alias()` call — it replaces the whole map).

### `app/Http/Requests/`
- Form Request validation, mirrored by area (`Admin/`, `Auth/`, `Settings/`, `Tools/`). All new endpoint validation goes here.

### `app/Http/Services/`
- **Payment gateways only** (historical location): `PaymentGatewayManager` + `RazorpayGateway`/`StripeGateway`/`PayPalGateway` implementing `App\Contracts\PaymentGatewayInterface`. New gateways go here; new *non-gateway* services go in `app/Services/`.

### `app/Http/Responses/`
- `ApiResponse` — the standard JSON envelope for API controllers.

### `app/Exam/`
- Self-contained exam engine subsystem: `Contracts/ExamEngineInterface`, `DTO/ExamState`, `Engines/LinearPracticeEngine` + `Engines/SimulationEngine` (decorator adding linear-locked navigation), `Factories/ExamEngineFactory`, `Support/OptionShuffler`.
- Consumed by `Learn/ExamsController` + exam services (`ExamPolicyResolver`, `ExamSessionManager`, `ExamStatePersistenceService`, `ExamStateGuardService`, `ExamScoringService`, `ExamQuestionSelectionService`).
- **May import**: models, services. **Must not import**: HTTP layer.

### `app/Enums/`
- String-backed enums with `label()` / `values()` / `options()` helpers: `OrderStatus`, `PaymentStatus`, `PaymentGateway`, `EnrollmentStatus`, `AgentStatus`, `AgentTaskStatus`, `AgentTaskType`, `InventoryCourseStatus`, `ScanLevel`, `ScanStatus`, `WorksheetType`, `OntologyKind`. Add status vocabulary here, never as bare strings.

### `app/Events/` + `app/Listeners/`
- Domain events: `PaymentConfirmedEvent`, `EnrollmentCreatedEvent`, `RefundProcessedEvent`, `Scheduler/TaskAvailableEvent` (broadcast). Listeners wire enrollment creation/revocation, emails, analytics, last-login. Registered explicitly in `AppServiceProvider::boot()`.

### `app/Jobs/`
- Queue jobs: `ProcessPaymentWebhookJob`, `ExpireUnpaidOrdersJob` (scheduled 5 min), `Import*Job` per catalog entity, `Inventory/Refresh*Job` (scan levels), `Scheduler/AssignTasksJob` (scheduled 1 min).
- Pattern: controller/service dispatches; job calls a service; import jobs write `*ImportRun`/`*ImportError` rows.

### `app/Imports/`
- `maatwebsite/excel` importers for course-content sheets (Questions, Concepts, StudyNotes, Flashcards, Videos, Resources). Used by import jobs/services.

### Other backend directories
- `app/Console/Commands/` — maintenance commands (`CleanupAuditLogs`, `FixAdminPermissions`, `ProficiencyRebuild`, `AddSystemLogsPermission`).
- `app/Contracts/` — `PaymentGatewayInterface`.
- `app/Policies/` — `CoursePolicy`, `EnrollmentPolicy`, `PaymentPolicy` (mapped in `AuthServiceProvider`).
- `app/Providers/` — `AppServiceProvider` (bindings, rate limiters, event wiring), `AuthServiceProvider` (policies, password rules), `BrevoServiceProvider`, `EventServiceProvider`.
- `app/Helpers/` — `PIIRedaction` (use before persisting gateway payloads / exporting data).
- `app/Traits/` — `HasQuestions` (morph attachment to questions), `QueriesDifficultyLevels`.
- `app/Mail/` — mailables + `BrevoTransport`.
- `app/Exceptions/` — `AIGenerationException`.

## `routes/`

| File | Mounted | Contents |
|---|---|---|
| `web.php` | `/` | Home, catalog, checkout, order status, learn hub, tools, legal, webhooks; includes the others |
| `admin.php` | `/admin` (auth + AdminAccess) | ~190 admin routes: users, permissions, master data, catalog + imports, questions, products, enrollments, orders, payments, inventory, logs |
| `api.php` | `/api` | PBQ engine, PBQ sessions, orders/payments (web middleware!), product types, enrollments, agents |
| `auth.php`, `settings.php` | `/` | Auth flows, profile/password/appearance |
| `console.php` | — | Scheduled jobs (order expiry, task assignment, agent offline sweep) |

Gotchas: specific routes must precede wildcard siblings (`/pbqs/attempts` before `/pbqs/{id}` — comments in file); some `/api` groups intentionally use `web` middleware for session+CSRF.

## Frontend — `resources/js/`

### `pages/`
- Inertia page components, path = page name in `Inertia::render()`. Areas: `admin/`, `learn/`, `auth/`, `catalog/`, `certifications/`, `commerce/`, `courses/`, `dashboard/`, `legal/`, `pbq/`, `privacy/`, `products/`, `settings/`, `tools/`.
- Pages are auto-globbed by `app.ts` (case-insensitive fallback resolver exists, but match case exactly).
- **May import** from every other frontend dir. **Nothing imports pages.**

### `components/`
- Shared components. Subdirs: `shadcn/ui/` (generated shadcn primitives — edit sparingly, they're upstream-patterned), `ui/` (project primitives), `Admin/`, `learn/`, `pbq/` (PBQ engine: `PBQRenderer`, component boxes, terminal), `quiz-types/` (one renderer per question type), `study-notes/` (block renderers).
- **Must not import**: pages, layouts.

### `layouts/`
- `AppLayout`, `AdminLayout`, `LearnLayout`, `StudyLayout`, `AuthLayout`, `MainLayout`, `Settings/`. Import components/composables only.

### `composables/`
- Reusable logic: `usePBQEngine`, `usePBQSession`, `usePBQTimer`, `useTheme`, `useAppearance`, `useToast`, `useFlash`, `useInitials`, `useTools`, `useBuilderDrag`, `useScrollPosition`. Pure TS; no page imports.

### `stores/`
- Pinia stores (`sidebarStore.js`). Prefer TS for new stores.

### `services/`
- Axios wrappers for JSON endpoints: `adminService`, `orderService`, `pbqService`, `toolService`. All HTTP outside Inertia navigation goes through these.

### `types/`, `lib/`, `utils/`, `config/`
- `types/` — shared TS types (`pbq.ts`, `builder.ts`, Ziggy + global declarations). `lib/utils.ts` — `cn()` class merging etc. `config/theme.ts` — theme init.

### `terminal/`
- Simulated terminal for PBQs (`commands/` = command implementations, `legacy/` = superseded shell). See [PBQ-ENGINE.md](PBQ-ENGINE.md).

## `database/`
- `migrations/` — **consolidated `create_*` files only**; rules in [CLAUDE.md](../CLAUDE.md#migration-rules-critical--read-before-touching-databasemigrations).
- `seeders/` — `DatabaseSeeder` chains: roles/permissions → admin users → blooms → difficulty/course levels → question types/usages → exam types. Content seeders under `seeders/Domains/`, `StudyNotes/`, `Questions/` (excluded from Pint).
- `factories/` — model factories; register each in `BaseModel::newFactory()`.

## `tests/`
See [TESTING_GUIDE.md](TESTING_GUIDE.md). `Feature/` + `Unit/` (Pest, RefreshDatabase, PostgreSQL), `Browser/` (Dusk), `js/` (Vitest, jsdom, setup in `tests/js/setup.ts`).

## `config/`
- Notable app-specific configs: `ai.php` (LLM providers per task), `inventory.php` (Drive root, scan tuning), `privacy.php`, `audit.php`, `inertia.php`, `ziggy.php`, `services.php` (gateway keys, `agent.enrollment_secret`).
- Rule: `env()` calls only in these files; app code uses `config()`.

## Root files
- `bootstrap/app.php` — middleware/alias/CSRF registration. `pint.json`, `phpstan.neon`, `eslint.config.js`, `.prettierrc`-equivalents in package.json toolchain. `scripts/check-resource-naming.mjs` — naming enforcement. `components.json` — shadcn generator config. `AGENTS.md` — Codex pointer to [CLAUDE.md](../CLAUDE.md).
