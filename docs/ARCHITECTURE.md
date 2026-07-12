# Architecture

*Version 1.0 · Last updated 2026-07-12*

How zziippee is built: layers, lifecycles, flows, and integration points. Repository-driven — everything here exists in the code today.

Related: [CLAUDE.md](../CLAUDE.md) · [CODEBASE_GUIDE.md](CODEBASE_GUIDE.md) · [DOMAIN_MODEL.md](DOMAIN_MODEL.md) · [DECISION_RECORDS.md](DECISION_RECORDS.md)

## 1. High-Level Architecture

A single Laravel 13 monolith serving four surfaces from one codebase:

```
                       ┌────────────────────────────────────────────┐
 Browser (Vue 3 via    │  Laravel Monolith                          │
 Inertia.js)  ────────►│  ├─ Public site (catalog, tools, legal)    │
                       │  ├─ Learn hub (/learn/*, enrollment-gated) │
 Content Agents ──────►│  ├─ Admin panel (/admin/*, RBAC-gated)     │
 (token auth, /api)    │  └─ APIs (/api/*: PBQ, orders, agents)     │
                       └───────┬──────────────┬─────────────────────┘
 Payment gateways ─webhooks──► │              │
 (Razorpay/Stripe)             ▼              ▼
                          PostgreSQL     Google Drive/Sheets
                          (all state)    (content source of truth)
```

- **Frontend is not a separate app.** Vite builds `resources/js/app.ts`; Laravel serves the Inertia root view; page components live in `resources/js/pages/`.
- **Content production plane**: Laravel (control) ↔ Content Agents (execution) ↔ Google Drive (source). See §14.

## 2. Application Layers

```
routes/*.php                    routing + middleware stacks + throttles
  └─ app/Http/Middleware        auth, RBAC, enrollment, consent, CSP, agent token
      └─ app/Http/Requests      validation + authorization (Form Requests)
          └─ app/Http/Controllers   thin: orchestrate, authorize, respond
              └─ app/Services       domain logic (also app/Exam, app/Http/Services for gateways)
                  └─ app/Models     Eloquent (all extend BaseModel), enums in app/Enums
                      └─ PostgreSQL
Side channels: app/Events + app/Listeners (domain events), app/Jobs (queue),
               routes/console.php (schedule), app/Imports (spreadsheet ingestion)
```

**There is no repository or DTO layer between services and Eloquent** (exception: `app/Exam/DTO/ExamState`, a deliberate DTO for exam state). Do not add one — see [DECISION_RECORDS.md](DECISION_RECORDS.md) ADR-002.

## 3. Dependency Direction & Coupling Rules

Allowed dependency direction (left may import right, never the reverse):

```
Controllers → Services → Models/Enums → (nothing app-level)
Controllers → Form Requests, Policies, ApiResponse
Services   → Events, Jobs, other Services, external SDKs
Listeners/Jobs → Services, Models
```

- Models must NOT depend on controllers, requests, or services (exception on record: `User` imports `PrivacyConsentService` — treat as legacy, don't extend the pattern).
- Vue components must not call Laravel routes by string — use Ziggy `route('name')`.
- `resources/js/pages/` may import from `components/`, `layouts/`, `composables/`, `services/`, `lib/`; nothing imports from `pages/`.
- Canonical business rules have one owner (service or enum); everyone else calls it.

## 4. Request Lifecycle (Inertia page)

```
GET /learn/{product}/study-notes
 → global web middleware (bootstrap/app.php): CSP → HandleAppearance → LogAdminAttempts
   → HandleInertiaRequests (shares auth.user, roles, ziggy, flash, sidebarOpen)
   → consent checks → CheckUserActive
 → route middleware: auth, verified, enrolled (EnsureUserEnrolled: user must have
   access to the product via active enrollment)
 → StudyNotesController@index → services/models → Inertia::render('learn/study-notes/Index', props)
 → First visit: Blade root view + JSON page object; subsequent: XHR returning JSON,
   Vue swaps the page component (resources/js/app.ts resolver).
```

API variant (`/api/*`): same idea, but responses are JSON. **Caveat:** several `/api` groups (orders, payments, profile, study-note tracking) deliberately run the `web` middleware group for session + CSRF, because callers are Inertia pages using axios/fetch — see comments in `routes/api.php`.

## 5. Frontend Architecture

- **Entry**: `resources/js/app.ts` — creates the Inertia app, Pinia, ZiggyVue; globs all `pages/**/*.vue`; disables the Inertia progress bar (strict CSP blocks its inline styles); re-syncs Ziggy and the admin theme on every navigation.
- **Layouts** (`resources/js/layouts/`): `AppLayout` (public/member), `LearnLayout`/`StudyLayout` (learn hub), `AdminLayout` (admin, own theme via `data-admin-theme`), `AuthLayout`.
- **Components**: `components/shadcn/ui/` = shadcn/Vue primitives (reka-ui based); `components/pbq/` = PBQ engine renderer; `components/study-notes/` = block renderers; `components/quiz-types/` = per-question-type widgets.
- **State**: Pinia (`stores/`), plus composables (`usePBQEngine`, `useTheme`, `useToast`, `useFlash`...). Server state arrives as Inertia props; there is no client cache layer.
- **HTTP**: `services/*.ts` wrap axios for the JSON endpoints; Inertia `router` for page navigation and form posts.
- **Theming**: two systems — site theme (`theme` in localStorage → `.dark` class + `data-theme`) and admin theme (`adminTheme` → `data-admin-theme`). CSS in `resources/css/app.css`, `theme.css`, `neo-theme.css`.
- **SSR**: `resources/js/ssr.ts` + `npm run build:ssr`; toggled by `INERTIA_SSR_ENABLED`.

## 6. Backend Architecture

- **Controllers by area** (`app/Http/Controllers/`): `Admin/` (with `Catalog/`, `Inventory/`, `Master/`, `System/` subareas), `Api/`, `Auth/`, `Learn/`, `Catalog/` (public), `Legal/`, `Settings/`, `Tools/` (crypto tools), plus `WebhookController`.
- **Services** (`app/Services/`): one class per domain concern. Sub-namespaces: `Inventory/` (Drive scanning + canonical worksheet statistics), `Scheduler/` (agent registry/task queue/assignment).
- **Exam subsystem** (`app/Exam/`): `ExamEngineFactory` resolves an `ExamEngineInterface` per `ExamSetting` policy — `linear_locked` → `SimulationEngine` (decorates `LinearPracticeEngine`), everything else → `LinearPracticeEngine`. Adaptive/CAT resolves to `linear_locked` until a CAT engine exists. State = `ExamState` DTO, persisted by `ExamStatePersistenceService` and cached in session by `ExamSessionManager`; guarded by `ExamStateGuardService`.
- **Payment gateways** (`app/Http/Services/`): `PaymentGatewayManager` (registry keyed by `PaymentGateway` enum values) with `RazorpayGateway`, `StripeGateway`, `PayPalGateway`, all implementing `App\Contracts\PaymentGatewayInterface`. Namespace is historical — new gateway code stays here for consistency.

## 7. Authentication Flow

- Session-based auth (Breeze-style controllers in `Auth/`). Registration requires **pre-registration email code verification** (`EmailVerificationController`, throttled 3/min send, 5/min verify).
- **Google OAuth** via Socialite (`SocialAuthController`, `auth/social/{provider}/*`).
- `User implements MustVerifyEmail`; most member routes require `verified`.
- `CheckUserActive` middleware blocks `is_active=false` accounts globally; `UpdateLastLoginAt` listener tracks logins.
- Sessions encrypted (`SESSION_ENCRYPT=true`); cookies `SameSite=Lax`; selected cookies exempt from encryption (`appearance`, `sidebar_state`, `cookie_consent`).
- **Content Agents** authenticate differently: `POST /api/agent/register` with `AGENT_ENROLLMENT_SECRET` → receives a bearer token; `AuthenticateAgent` middleware validates it on subsequent calls.

## 8. Authorization Flow

Layered, outermost first:

1. **Route middleware**: `auth`, `verified`, `admin` (`AdminAccess`: requires `access admin panel` permission; failures rate-limited 5/10 min per user+IP and logged to the `security` channel), `enrolled` (`EnsureUserEnrolled`: `User::hasAccessToProduct/Course`), `can:manage catalog` on catalog admin group, spatie `role`/`permission` aliases.
2. **Policies** (`app/Policies/`): `Enrollment`, `Course`, `Payment` — invoked via `$this->authorize()`.
3. **Inline ownership checks** where a policy is overkill (e.g. order status page: `abort_if($order->user_id !== auth()->id(), 403)`).

Roles seeded by `RolesAndPermissionsSeeder`: super-admin, admin, moderator, user.

## 9. Data Flow — Purchase (sequence)

```
User            Laravel                          Gateway         Queue/Events
 │ POST /api/orders ─► OrderService.createOrder
 │                     (validates, prices from ProductPrice,
 │                      creates Order+OrderItems, status=pending)
 │ ◄─ order + gateway payload ── PaymentGatewayManager.createOrder ─► Razorpay/Stripe
 │ completes checkout UI ────────────────────────►│
 │ POST /api/payments/verify (client-side verify) │
 │                                                │ webhook ─► POST /webhooks/{gateway}
 │                     WebhookController: verify signature (HMAC / constructEvent)
 │                        └─► ProcessPaymentWebhookJob (idempotent via webhook_event_id)
 │                              └─► Payment confirmed → PaymentConfirmedEvent
 │                                    ├─ CreateEnrollmentsOnPayment → EnrollmentService
 │                                    │    └─ Enrollment(s) → EnrollmentCreatedEvent
 │                                    │         └─ SendEnrollmentConfirmationEmail (Brevo)
 │                                    └─ TrackPaymentAnalytics
 Refund: RefundProcessedEvent → RevokeEnrollmentsOnRefund + SendRefundNotificationEmail
 Unpaid: ExpireUnpaidOrdersJob (every 5 min) expires stale pending orders
```

## 10. Data Flow — Learning

```
/learn/{product} (auth+verified+enrolled, scoped bindings)
 ├─ study-notes: StudyNote → StudyNoteBlock (JSON blocks; BlockCard rendering;
 │    completions + interaction tracking via /api track-interaction)
 ├─ practice-quiz/{objective} & domains/{domain}: Assessment created on start;
 │    answer/pause/submit/review endpoints; questions from QuestionPoolService
 ├─ exams: ExamSetting → ExamEngineFactory → engine; Assessment (UUID) tracks attempt;
 │    submit-answer (throttle 90/min), pause, end, heartbeat (30/min); results + review
 └─ resources: flashcards, videos; study-plan
LearnerProficiencyService + AdaptivePracticeService maintain per-learner mastery
(rebuildable via `php artisan` ProficiencyRebuild command).
```

## 11. Database Design Philosophy

- PostgreSQL, conventional Laravel schema. **Migrations are consolidated `create_*` files only** — the full rules live in [CLAUDE.md](../CLAUDE.md#migration-rules-critical--read-before-touching-databasemigrations).
- Pivot/morph tables model curriculum attachment: questions attach to concepts/topics/objectives/domains/courses via `MorphToMany` (`HasQuestions` trait); PBQs via `pbq_topic`/`pbq_course`.
- Import runs are first-class: every sync writes a `*_import_runs` row with child `*_import_errors` rows for observability and SSE progress streaming.
- Soft business state via string-backed enums (`OrderStatus`, `PaymentStatus`, `EnrollmentStatus`, ...) with helper methods on models (`isPaid()`, `getStatusEnum()`).
- Auditing: `owen-it/laravel-auditing` on sensitive models (e.g. `User` with `auditExclude`); audits viewable at `/admin/audits`.

## 12. Caching, Queues, Events, Storage

- **Cache**: `database` store by default (`CACHE_STORE`); Redis config present but not required locally. No app-level cache invalidation framework — caching is used sparingly.
- **Queues**: `database` driver. Jobs: payment webhooks, all spreadsheet imports, inventory scans (Level 1/2/3), order expiry, agent task assignment. Tests run `QUEUE_CONNECTION=sync`.
- **Events**: registered in `AppServiceProvider::boot()` (not auto-discovered): payment/enrollment/refund listeners, `Login → UpdateLastLoginAt`. Scheduler broadcasts `TaskAvailableEvent` (Reverb) so idle agents claim work immediately.
- **Storage**: local disk default; S3 config available (`FILESYSTEM_DISK`). Uploads go through `FileUploadService` (SVG blocked). Google service-account JSON at `storage/app/google/service-account.json`.
- **Broadcasting**: Laravel Reverb; frontend subscribes via laravel-echo + pusher-js protocol.

## 13. External Integrations

| Integration | Where | Notes |
|---|---|---|
| Razorpay | `RazorpayGateway`, webhook `/webhooks/razorpay` | HMAC-SHA256 signature, `hash_equals` |
| Stripe | `StripeGateway`, webhook `/webhooks/stripe` | `Webhook::constructEvent`, idempotency via `webhook_event_id` |
| PayPal | `PayPalGateway` | Capture+verify via API; no refund support (`PaymentGateway::supportsRefunds`) |
| Google Drive/Sheets | `GoogleSheetsService`, `Inventory/DriveDiscoveryService` | Service account; catalog imports + inventory scans |
| Brevo | `BrevoTransport`, `BrevoServiceProvider` | Transactional mail |
| Google Analytics / PostHog | `GoogleAnalyticsService`, consent-gated | `EnforceConsentForAnalyticsAndMarketing` |
| OpenAI / Anthropic / Ollama | `config/ai.php` | Per-task provider+model (generate/validate/regenerate/preprocess) |
| Sentry | `config/sentry.php` | Error tracking config present |

## 14. Content Production Plane (Course Inventory + Scheduler)

Design spec: [plans/2026-07-11-course-inventory-scheduler-design.md](plans/2026-07-11-course-inventory-scheduler-design.md).

```
Google Drive "Courses"/<Vendor>/<Course spreadsheet>
   ▲ source of truth                                   MacBook Content Agents
   │                                                    │ register (enrollment secret → token)
Level 1 scan (folders) ──► InventoryVendor/InventoryCourse   │ heartbeat (≤120 s or marked offline)
Level 2 scan (tabs)    ──► Worksheet                        │ claim → start → result
Level 3 scan (rows)    ──► WorksheetStatistic ◄─ WorksheetStatisticsService (CANONICAL definitions)
                                │
                        AgentTask queue (generate/validate/regenerate)
                        AssignTasksJob (every minute) + TaskAvailableEvent broadcast
```

- UI (`/admin/inventory`) reads **only** Laravel's DB; Drive is contacted only on explicit Refresh actions.
- Worksheet row definitions (Ready/Mapped/Importable/...) are canonical in `WorksheetStatisticsService` — reproduced in [CLAUDE.md](../CLAUDE.md#course-inventory--canonical-worksheet-definitions) for reference, defined in code once.

## 15. API Philosophy

- `/api/*` is **internal**, unversioned, and session-oriented where the caller is the web app. It is not a public API product.
- Three client classes: (a) Inertia pages via axios (web middleware, CSRF), (b) the PBQ engine (public read + throttled submit), (c) Content Agents (token via `AuthenticateAgent`).
- JSON responses use `App\Http\Responses\ApiResponse` for consistent envelopes; throttles are explicit per route group (`pbq-submit` 30/min, orders 10/min, crypto-tools 60/min, exam answers 90/min).

## 16. Extension Strategy

- **New payment gateway**: implement `PaymentGatewayInterface`, add enum case to `PaymentGateway`, register in `PaymentGatewayManager`, add webhook route + CSRF exception + signature verification, feature-test the webhook.
- **New exam engine** (e.g. CAT): implement `ExamEngineInterface`, extend `ExamEngineFactory` + `ExamPolicyResolver`.
- **New question type**: `QuestionType` row + renderer in `resources/js/components/quiz-types/`.
- **New study-note block type**: extend `StudyNoteBlockService` + block renderer in `components/study-notes/`; schema documented in the CISSP block template (see memory/plans).
- **New import source**: follow the ImportRun/ImportError + queued job + SSE status pattern (`VendorImportController` is the smallest example).
- **New admin area**: controller under `Admin/`, routes in `routes/admin.php` (inherits auth+AdminAccess), pages under `resources/js/pages/admin/`, sidebar entry in the admin layout.
