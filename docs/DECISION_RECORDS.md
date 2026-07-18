# Architecture Decision Records (ADR Index)

*Version 1.0 · Last updated 2026-07-18*

Decisions inferred from the repository as it stands (2026-07-18), recorded so future changes are deliberate. Format per record: Decision · Context · Alternatives · Chosen approach · Consequences · Unknowns.

Add new ADRs at the top with the next number. A decision belongs here when it constrains future work (new layer, dependency, integration, canonical-rule ownership).

---

## ADR-015 — Mobile API uses Sanctum v4 bearer tokens with thin wrapper pattern

- **Decision**: Native mobile app authenticates via Laravel Sanctum v4 (`HasApiTokens` trait) issuing long-lived bearer tokens scoped to device name. New `App\Http\Controllers\Api\V1\*` controllers are thin delegates wrapping existing web controllers/services, returning JSON instead of Inertia renders.
- **Context**: Mobile app needs authenticated API access without session cookies or deep-link redirects. Web controllers return Inertia page renders; mobile needs structured JSON responses with the same business logic.
- **Alternatives**: (a) Full separate REST API layer — rejected: doubles maintenance burden, violates ADR-002 (no new architectural layers). (b) Session-based auth for mobile — rejected: native apps don't manage cookies well, breaks on app background/foreground transitions. (c) Custom token system — rejected: Sanctum already provides secure token issuance, rotation, and revocation.
- **Chosen**: Sanctum v4 + thin wrappers. Controllers accept request → call existing service/controller method → return `ApiResponse` or `JsonResponse`. Enrollment-gated routes use `EnsureEnrolledApi` middleware (JSON 403 response).
- **Consequences**: Zero business logic duplication; web and mobile share all validation, authorization, and domain rules. New V1 controllers must never contain business logic — only request/response shaping. Auth endpoints (register, login, google) are exceptions where new backend code is needed (e.g., Google id_token verification).
- **Unknowns**: Token refresh strategy not yet implemented — mobile app uses re-login on 401 response. Token scope/abilities currently empty array (no restrictions beyond device name).

## ADR-016 — Exam state persistence via DB-first `assessments.metadata` with optimistic locking

- **Decision**: Replace session-based `ExamSessionManager` with database-first state stored in `Assessment.metadata` JSON column. State version tracked via existing `state_version` integer column on `assessments` table, bumped on every write operation.
- **Context**: Mobile clients are stateless — cannot rely on PHP session between requests. Exam progress (current question index, answers map, question order, policy snapshot) must survive app background/foreground transitions and device restarts. Web exam endpoints already use DB persistence for completed exams; mobile needs this for all states (in_progress, paused).
- **Alternatives**: (a) Redis-backed session store — rejected: adds infrastructure dependency, doesn't solve statelessness problem across devices. (b) Client-side state with server sync — rejected: breaks single source of truth, complicates scoring/anti-cheating logic. (c) Separate `exam_sessions` table — rejected: `assessments.metadata` JSON column already exists and is the canonical location for assessment-specific data.
- **Chosen**: DB-first via `Assessment.metadata`. Every exam write endpoint (`submitAnswer`, `pause`, `end`) validates `state_version` matches current value → 409 on mismatch (include current version in error body). Idempotency keys stored inside metadata JSON for v1; separate indexed column if performance becomes an issue. Wall-clock timer expiry checked on every `submit-answer` / `GET state` call — expired exams force-finalize on next contact.
- **Consequences**: Mobile exam endpoints are fully stateless from client perspective; server is single source of truth. Optimistic locking prevents lost updates during concurrent sessions (e.g., user opens same exam in mobile app and web browser). Idempotency key deduplication requires JSON column indexing for performance at scale — defer to later iteration.
- **Unknowns**: Performance of JSON column reads/writes under high concurrency; whether separate `exam_states` table with indexed columns is needed for production scale.

## ADR-017 — Mobile password reset uses token-in-JSON (Option B) instead of deep links

- **Decision**: Password reset flow returns raw token + email in API JSON response (`forgotPassword` endpoint); mobile app handles the reset UI internally using that token. No email sent to user.
- **Context**: Native mobile apps cannot open web URLs with Inertia page redirects (web flow sends email → user clicks link → browser opens `/reset-password?token=...`). Mobile needs a self-contained flow without external dependencies on universal links or deep-link configuration.
- **Alternatives**: (a) Deep link (`zziippee://reset-password?token=...&email=...`) — rejected: requires mobile-side universal link setup, adds complexity for minimal benefit. (b) Email with web URL — rejected: native app can't render Inertia pages in WKWebView without full SPA shell.
- **Chosen**: Option B — return token in JSON response. `AuthController::forgotPassword` stores raw token in Cache keyed by `password_reset_token_{user_id}` alongside email, returns both to client. `resetPassword` endpoint validates token from request body against stored value.
- **Consequences**: Simpler implementation; no mobile-side configuration dependency (universal links, URL schemes). Security trade-off: token exposed in API response means app must handle it securely (don't log, don't persist unnecessarily). Web flow unchanged — only mobile API endpoints affected.
- **Unknowns**: Whether to expire tokens faster than web flow (web uses 120-minute default); current implementation uses same Cache TTL as web flow.

## ADR-014 — Worksheet content-type is classification-driven, not a schema field; extend it the same way for flashcards/study notes

- **Decision**: `Worksheet.type` (`WorksheetType`: `ontology` / `question` / `ignored`) is derived by `WorksheetScanService::classifySheet()` from the tab's title (ontology name match) and header row (`config('inventory.question_markers')` — currently `['production_ready', 'topic_concept_name']`, both `question` markers). A future content type (flashcard, study note, ...) gets its own `WorksheetType` case plus its own marker config array and a matching branch in `classifySheet()` — never overload `question`'s markers or infer a new type from `question`'s classification path.
- **Context**: content-agent (the Python runtime that generates/validates/regenerates content) is being extended beyond MCQs — see content-agent's `docs/DECISIONS.md` D14 for the full two-axis (operation × content-type) model this pairs with. Content type needs to be knowable on both sides of the API boundary without either side hardcoding the other's internals.
- **Alternatives**: (a) Add an explicit `content_type` column to `AgentTask` instead of relying on `Worksheet.type` + tab title inference — considered, not chosen yet (see content-agent D14's open question — this is a paired decision, make both sides together). (b) One generic "content" worksheet type with a discriminator field — rejected: mirrors the "one Task class with an internal type branch" anti-pattern D14 explicitly rejects on the Python side, for the same reason (a shared classification path accumulates content-type-specific assumptions that become load-bearing).
- **Chosen**: Keep `Worksheet.type` classification-driven and additive — new type = new enum case + new marker config + new `classifySheet()` branch, zero changes to existing `question`/`ontology` handling. `AgentTaskType` (`generate`/`validate`/`regenerate`) stays content-type-agnostic — it already doesn't know what it's operating on, and should keep not knowing.
- **Consequences**: `AgentTask::enqueue()` call sites (`InventoryCourseController::generateWorksheet/validateWorksheet/regenerateWorksheet`) need **no changes** to support a new content type — they already just pass `$worksheet` through. The only Laravel-side work for a new content type is: new `WorksheetType` case, new marker config, new `classifySheet()` branch, and (if UI-visible) new badge/label handling in `InventoryCourseController`/`CourseDetail.vue` equivalents to what exists for `question`-type worksheets today.
- **Unknowns**: Whether one spreadsheet can mix multiple non-`question` content types on different tabs of the *same* course (e.g. an MCQs tab and a Flashcards tab side by side) — today's classification runs per-tab so this should already work, but it's untested since only one content type (`question`) exists. Also unresolved: the content-agent-side routing question from D14 (does the Python daemon infer content type from the tab name it's told, or does Laravel need to send an explicit `content_type` alongside `task.type`?) — resolve on both sides together, not independently.

---

## ADR-001 — Inertia.js monolith instead of SPA + API

- **Decision**: Serve Vue 3 pages through Inertia from a single Laravel app.
- **Context**: One developer/small team; product needs many CRUD-ish pages (admin) plus rich interactive islands (exams, PBQs).
- **Alternatives**: Separate SPA + versioned REST/GraphQL API; Blade + Livewire.
- **Chosen**: Inertia — server routing/authz, Vue rendering, no API contract to maintain for pages.
- **Consequences**: `/api/*` exists only for genuine XHR (PBQ, checkout, agents); some API groups intentionally run `web` session middleware. No public API without deliberate versioning work.
- **Unknowns**: If a mobile app is ever needed, an authenticated public API layer must be designed from scratch.

## ADR-002 — No repository layer; Eloquent directly, logic in services

- **Decision**: Controllers→Services→Eloquent. No repositories/DTO mapping layer (single exception: `Exam/DTO/ExamState`).
- **Context**: Laravel-idiomatic codebase; repositories add indirection with little testing benefit given `RefreshDatabase` + factories.
- **Alternatives**: Repository pattern, CQRS, DDD aggregates.
- **Chosen**: Plain Laravel with fat services and thin controllers.
- **Consequences**: Services are the unit of business-logic testing; models may carry scopes/helpers. Introducing repositories now would be architectural drift — requires a superseding ADR.

## ADR-003 — Consolidated `create_*` migrations (no bolt-ons)

- **Decision**: The migrations directory contains only `create_x_table` files; schema changes edit the original migration (dev), incremental migrations only for environments with real data.
- **Context**: Bolt-on migrations applied inconsistently across environments caused tracking-table drift ("column already exists").
- **Alternatives**: Conventional append-only migrations.
- **Chosen**: Consolidation in dev + `migrate:fresh --seed`; incremental on UAT/prod. Canonical text: [CLAUDE.md](../CLAUDE.md#migration-rules-critical--read-before-touching-databasemigrations) and `.cursor/rules/laravel-migrations.mdc`.
- **Consequences**: Clean 1-file-per-table history; requires discipline at the dev/deployed boundary.
- **Unknowns**: As UAT/prod age, the repo will accumulate a second era of incremental migrations; a periodic squash policy isn't defined yet.

## ADR-004 — BaseModel with secure-by-default serialization and factory registry

- **Decision**: All models extend `App\Models\BaseModel`: guarded defaults, hidden/stripped sensitive keys, `scopeActive`/`scopeOrdered` heuristics, slug route keys, central `newFactory()` match.
- **Context**: Mass-assignment and accidental secret serialization were treated as platform risks; factories needed to work without per-model boilerplate.
- **Alternatives**: Per-model configuration; Laravel's default conventions.
- **Consequences**: Safety net against leaking secrets; BUT: attribute-based heuristics mean adding a `slug`/`is_active`/`sort_order` column silently changes routing/scoping behavior, and every new factory must be registered in the match or factories fail.

## ADR-005 — Event-driven commerce (payment → enrollment decoupling)

- **Decision**: Payments never create enrollments directly; `PaymentConfirmedEvent` → `CreateEnrollmentsOnPayment` → `EnrollmentService`; refunds symmetric via `RefundProcessedEvent`.
- **Context**: Multiple confirmation paths (webhooks per gateway, client verify) must converge on one enrollment rule.
- **Consequences**: Single choke point for the access grant; analytics/email hang off the same events. Events are registered explicitly in `AppServiceProvider::boot()` — no auto-discovery.

## ADR-006 — Gateway-agnostic payments behind `PaymentGatewayManager`

- **Decision**: `PaymentGatewayInterface` + manager registry keyed by the `PaymentGateway` enum; Razorpay, Stripe, PayPal implementations (PayPal without refunds).
- **Context**: India (Razorpay) + international (Stripe) from day one. Plan doc: `plans/payment-gateway-agnostic-system.md`.
- **Consequences**: New gateways are additive (see [ARCHITECTURE.md §16](ARCHITECTURE.md#16-extension-strategy)). Gateway classes live in `app/Http/Services/` for historical reasons — kept for consistency.

## ADR-007 — Pluggable exam engines behind `ExamEngineFactory`

- **Decision**: `ExamEngineInterface` with `LinearPracticeEngine` + `SimulationEngine` (decorator adding linear-locked navigation); policy resolved by `ExamPolicyResolver`; state in an `ExamState` DTO.
- **Context**: Practice quizzes and timed simulations share mechanics but differ in navigation/scoring; CAT (adaptive) is anticipated.
- **Consequences**: Adaptive settings currently downgrade to `linear_locked` until a CAT engine exists. New engines slot in via factory + resolver.

## ADR-008 — Google Drive/Sheets as content source of truth; Laravel as control plane; Content Agents as execution plane

- **Decision**: Course spreadsheets in Drive are authoritative; Laravel mirrors them (`inventory_*` tables) and orchestrates AI work through an agent task queue; MacBook agents execute generate/validate/regenerate.
- **Context**: Content team works in spreadsheets; AI generation needs local compute/keys. Full spec: `plans/2026-07-11-course-inventory-scheduler-design.md`.
- **Alternatives**: In-app authoring; cloud AI workers.
- **Consequences**: The admin UI reads only the DB; Drive is contacted only on explicit Refresh. Worksheet row definitions are canonical in `WorksheetStatisticsService`. Agents auth via enrollment secret → token, heartbeat 120 s.
- **Unknowns**: Conflict handling if a spreadsheet changes mid-task; agent fleet scaling beyond a few machines.

## ADR-009 — PostgreSQL everywhere, including tests

- **Decision**: Tests run `RefreshDatabase` against a real PostgreSQL `zziippee_test` database (phpunit.xml), not SQLite.
- **Context**: JSON columns, morphs, and pg-specific behavior must be exercised as in production.
- **Consequences**: Contributors need local PostgreSQL; CI provisions it. Test parity with prod is high; suite is slower than SQLite.

## ADR-010 — TDD as a hard process requirement

- **Decision**: Red→Green→Refactor for all features/bugfixes; CI enforces ≥80% PHP coverage.
- **Consequences**: PRs without failing-test-first evidence are rejected; see [TESTING_GUIDE.md](TESTING_GUIDE.md).

## ADR-011 — Strict security posture: CSP, consent middleware, PII redaction, auditing

- **Decision**: Global CSP header middleware (strict enough that Inertia's progress bar is disabled), cookie/privacy-consent middleware, `PIIRedaction` on gateway payloads, `laravel-auditing` on sensitive models, security log channel with rate-limited admin-access logging.
- **Context**: GDPR posture + payment data. See [../.github/SECURITY.md](../.github/SECURITY.md).
- **Consequences**: Frontend can't use inline styles/scripts; DOMPurify mandatory on `v-html`; SVG uploads blocked.

## ADR-012 — Brevo for transactional mail via custom transport

- **Decision**: `BrevoTransport` + `BrevoServiceProvider` instead of SMTP/SES.
- **Consequences**: Mail testing uses the `array` mailer; provider swap = new transport class.

## ADR-013 — Multi-provider AI config with per-task routing

- **Decision**: `config/ai.php` routes each content task (generate/regenerate/validate/preprocess) to a provider+model (OpenAI/Anthropic/Ollama), with fallback.
- **Context**: Different tasks have different quality/cost profiles; validation deliberately uses a different provider than generation (cross-checking).
- **Unknowns**: Execution largely happens on Content Agents; the division of AI-calling code between Laravel and agents should be documented as the scheduler matures.
