# Glossary

*Version 1.0 · Last updated 2026-07-12*

Project vocabulary: business terms, technical terms, abbreviations, internal codenames. Cross-reference: [DOMAIN_MODEL.md](DOMAIN_MODEL.md) for object detail.

## Business / Product Terms

| Term | Meaning |
|---|---|
| **zziippee** | The company/app name (repo, domain zziippee.com). |
| **SaazAcademy** | Platform brand name used in engineering docs. |
| **SecureStart™** | Historical product name from the V1 diagnostics era (still in PRD.md). |
| **Product** | The sellable unit: a course + access duration (1/6/12 months) + price. |
| **Certification / Course** | An exam credential (e.g. CISSP, Security+) and its curriculum in the app. |
| **Vendor** | Certification body: CompTIA, ISC2, ISACA, EC-Council. |
| **Enrollment** | A user's time-boxed access grant to a product's course. |
| **Learn hub** | The enrolled-user study area under `/learn/{product}`. |
| **Study Notes / Blocks** | Topic-scoped study material composed of JSON content blocks. |
| **Study Plan** | Personalized schedule page in the learn hub. |
| **Practice Quiz** | Objective-scoped question practice (`learn.objectives.*`). |
| **Domain Test** | Domain-scoped quiz (`learn.domains.*`). |
| **Exam / Simulation** | Full timed exam attempt governed by `ExamSetting`. |
| **Flashcards / Resources / Videos** | Supplementary learn-hub content types. |
| **Crypto Tools** | Free public tools under `/tools/*` (RSA, AES, JWT, hash, PGP, ECC, HMAC, bcrypt, rainbow table) — acquisition funnel. |

## Assessment Terms

| Term | Meaning |
|---|---|
| **PBQ** | Performance-Based Question — interactive diagram/terminal question (CompTIA style). See [PBQ-ENGINE.md](PBQ-ENGINE.md). |
| **PBQ Builder** | Admin drag-and-drop editor for PBQs. |
| **Assessment** | One attempt record (quiz/domain test/exam), UUID-keyed. |
| **ExamSetting** | Per-course exam policy: duration, passing %, question count, navigation mode. |
| **Exam Engine** | Strategy object executing an attempt: `LinearPracticeEngine` or `SimulationEngine`. |
| **linear_locked** | Navigation policy: forward-only, no revisiting — triggers `SimulationEngine`. |
| **CAT** | Computerized Adaptive Testing — planned engine type; currently resolved to linear_locked. |
| **Bloom** | Bloom's-taxonomy level classifying a question's cognitive demand. |
| **Question Pool** | Selection set assembled by `QuestionPoolService` for an attempt. |
| **Learner Proficiency** | Per-user, score-derived proficiency estimate (Foundational/Emerging/Developing/Proficient/Advanced/Expert) shown to learners; see `LearnerProficiencyService::bandForScore()`. |
| **Heartbeat (exam)** | Periodic keep-alive POST during an exam attempt. |

## Curriculum / Ontology Terms

| Term | Meaning |
|---|---|
| **Ontology** | The curriculum hierarchy: Domain → Objective → Topic → Concept (+ Supporting Tasks). |
| **Domain** | Top-level exam section (weighted % of exam). |
| **Objective** | Numbered exam objective within a domain. |
| **Topic / Concept** | Increasingly fine content units; concepts are the mapping target for questions. |
| **Supporting Task** | Vendor-defined practical task associated with a course. |
| **Exam Blueprint** | Worksheet tab kind describing the exam's structure (`OntologyKind`). |

## Content Production Terms

| Term | Meaning |
|---|---|
| **Control plane / Execution plane** | Laravel manages and schedules (control); Content Agents execute AI tasks (execution); Drive holds source content. |
| **Content Agent** | A registered machine (MacBook) running AI generate/validate/regenerate tasks via the task queue. |
| **Agent Task** | One unit of AI work on a worksheet: generate, validate, or regenerate. |
| **Inventory** | Laravel's mirror of the Drive "Courses" folder tree (`inventory_*` tables). |
| **Scan Level 1/2/3** | Inventory (folders) / Worksheet (tabs) / Statistics (rows) refresh depth. |
| **Worksheet** | One tab of a course spreadsheet (`ontology`, `question`, or `ignored` today — see ADR-014 for how a new content type like flashcard/study-note gets its own `WorksheetType` case). |
| **Content type** | What kind of learning artifact a worksheet holds (MCQ = `question` today; flashcard/study-note planned). Classification-driven (`WorksheetScanService`), not a hardcoded schema field — see ADR-014 and content-agent's `docs/DECISIONS.md` D14 for the paired Laravel/runtime extension model. |
| **Ready / Mapped / Importable / Needs Mapping / Needs Regeneration / Needs Validation** | Canonical per-row worksheet states — defined once in `WorksheetStatisticsService` (see [CLAUDE.md](../CLAUDE.md#course-inventory--canonical-worksheet-definitions)). |
| **production_ready** | Worksheet column: `"Yes"`, `"No…"` (failed validation), or blank (not yet validated). |
| **Import Run** | Persisted record of one sync execution with child error rows (`*_import_runs`/`*_import_errors`). |
| **Import Front Door** | The single sanctioned path for importing worksheet content into the catalog. |
| **Catalog Import** | Sync of the loose root sheets (Vendors, Courses, Products, Product Types, ExamTopics) — distinct from inventory scans. |

## Commerce Terms

| Term | Meaning |
|---|---|
| **Gateway** | Payment provider integration: Razorpay (India), Stripe (international), PayPal (no refunds). |
| **Webhook** | Gateway → app payment notification; signature-verified, idempotent, processed via queue. |
| **Client verify** | Fallback confirmation path: `POST /api/payments/verify` from the checkout page. |
| **Order Number** | Public order identifier used in URLs (`order:order_number` binding). |

## Technical Terms & Abbreviations

| Term | Meaning |
|---|---|
| **Inertia** | Server-driven SPA bridge: Laravel routes/controllers render Vue pages as props. |
| **Ziggy** | Laravel route names available in JS via `route('name')`. |
| **Reverb** | Laravel's WebSocket server (broadcasts e.g. `TaskAvailableEvent`). |
| **Pest** | PHP test framework (on PHPUnit) — Feature/Unit suites. |
| **Dusk** | Laravel browser-automation testing. |
| **Pint** | PHP formatter (laravel preset). |
| **Larastan / PHPStan** | Static analysis, level 6. |
| **shadcn/ui (Vue)** | Generated component primitives in `components/shadcn/ui/`, built on reka-ui. |
| **RBAC** | Role-based access control via spatie/laravel-permission (super-admin, admin, moderator, user). |
| **CSP** | Content-Security-Policy header middleware (strict — no inline styles/scripts). |
| **PII Redaction** | `App\Helpers\PIIRedaction` — strips personal data from stored payloads. |
| **Auditing** | owen-it/laravel-auditing change trail, viewable at `/admin/audits`. |
| **SSE** | Server-sent events — used for streaming import progress. |
| **Brevo** | Transactional email provider (custom mail transport). |
| **UAT** | User acceptance testing environment: `zziippee.laravel.cloud`, branch `uat`. |
| **BaseModel** | `App\Models\BaseModel` — shared model superclass with secure defaults. |
| **Bolt-on migration** | Forbidden `add_x_to_y`-style migration — see [CLAUDE.md](../CLAUDE.md#migration-rules-critical--read-before-touching-databasemigrations). |
