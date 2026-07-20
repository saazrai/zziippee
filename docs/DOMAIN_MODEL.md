# Domain Model

*Version 1.0 · Last updated 2026-07-12*

Every major domain object: responsibilities, relationships, lifecycle, ownership. Models live in `app/Models/` and (except `User`) extend `BaseModel` ([CODEBASE_GUIDE.md](CODEBASE_GUIDE.md#appmodels)). Status vocabularies are string-backed enums in `app/Enums/`.

Domain map:

```
CATALOG/CURRICULUM          COMMERCE                    LEARNING
Vendor ─┬─► Course          User ─► Order ─► OrderItem  Enrollment ─► /learn access
        │     ├─► Domain ─► Objective ─► Topic ─► Concept   ▲   Assessment ─► AssessmentResponse
        │     ├─► Lesson (↔ topics)         Order ─► Payment │   StudyNote ─► StudyNoteBlock
        │     ├─► ExamSetting               PaymentConfirmed ─┘   LearnerProficiency
        │     └─► Product ─► ProductPrice   RefundProcessed ─► revoke   PBQ ─► PBQAttempt
CONTENT PRODUCTION
InventoryVendor ─► InventoryCourse ─► Worksheet ─► WorksheetStatistic
                        └─► CourseScan          Agent ─► AgentTask (→ Worksheet)
```

## Catalog & Curriculum

### Vendor
Certification body (CompTIA, ISC2...). Has many `Course`s. Admin CRUD + logo; synced from the Drive `Vendors` sheet via `VendorImportService`.

### Course
A certification (e.g. CISSP). Belongs to `Vendor` and `CourseLevel`; has many `Domain`s, `Lesson`s, `SupportingTask`s, `Product`s, `Enrollment`s; has one `ExamSetting`; PBQs via pivot. Exposes exam accessors (`exam_duration_minutes`, `passing_score`, `total_questions`) delegating to `ExamSetting`. Created by catalog import or admin.

### Domain → Objective → Topic → Concept (the curriculum ontology)
- **Domain**: top-level exam section, belongs to `Course`; has `Objective`s; `topics()` via HasManyThrough; `resolvedQuestions()` aggregates questions attached anywhere beneath it.
- **Objective**: belongs to `Domain`; has `Topic`s; drives practice quizzes (`learn.objectives.*`).
- **Topic**: belongs to `Objective`; linked to `Lesson`s and `Concept`s (many-to-many). Study notes hang off topics.
- **Concept**: finest grain; many-to-many with `Topic`. Questions/blocks map to concepts (`topic_concept_name` in worksheets).
- `OntologyKind` enum names the worksheet tabs that feed this hierarchy (exam_blueprint, domains, objectives, topics, concepts, supporting_tasks).

### Lesson
Course content unit; belongs to `Course`, many-to-many with `Topic`s (`lesson_topic`).

### Question
Bank question. Attaches to curriculum via **MorphToMany** (`concepts()`, `topics()`, `objectives()`, `domains()`, `courses()` — `HasQuestions` trait on the curriculum side). Classified by `QuestionType`, `DifficultyLevel`, `Bloom`, `QuestionLevel`; tracked by `QuestionUsage`/`Usage`; optional `Image`. Imported from worksheets (`QuestionsImport`, `ImportQuestionsJob`) with `QuestionImportRun`/`QuestionImportError` observability.

### PBQ (Performance-Based Question)
JSON-defined interactive diagram/terminal question ([PBQ-ENGINE.md](PBQ-ENGINE.md), [PBQ-AUTHORING.md](PBQ-AUTHORING.md)). Stores component layout + scoring config; linked to courses/topics via pivots; `publish()`/`archive()` lifecycle; attempts recorded as `PBQAttempt` (guest and authenticated). Built in the admin drag-and-drop builder (`pages/admin/PBQBuilder.vue`).

### Master data
`QuestionType`, `ExamType`, `DifficultyLevel`, `QuestionLevel`, `CourseLevel`, `Bloom`, `Usage` — admin-managed lookup tables (`/admin/master/*`), seeded by dedicated seeders.

## Commerce

### Product
The sellable unit: a `Course` + access duration + pricing. Has many `ProductPrice`s (`activePrices()` scope), `OrderItem`s, `Enrollment`s; many-to-many `ProductType`s. Public catalog shows active products; slug route keys.

### ProductPrice
Price row (amount/currency/period). **Authoritative for checkout amounts** — never trust client prices.

### Order
Belongs to `User`; has many `OrderItem`s and `Enrollment`s; has one `Payment`. `order_number` generated; routed by `order:order_number`. Status: `OrderStatus` = pending → processing → paid | failed | cancelled | refunded | partial_refunded. Helpers: `isPaid()`, `isRefunded()`. Unpaid orders expired by `ExpireUnpaidOrdersJob` (every 5 min). Created only through `OrderService::createOrder`.

### Payment
One per order; gateway (`PaymentGateway`: razorpay | stripe | paypal), status (`PaymentStatus`: pending → authorized → captured/completed | failed | refunded | partial_refunded), gateway ids, `response_data` (PII-redacted). Confirmed via webhook or client verify; confirmation fires `PaymentConfirmedEvent`.

### Enrollment
The access grant. Belongs to `User`, `Product`, `Course`, `Order`, `ProductPrice`. Status: `EnrollmentStatus` = active | completed | revoked | expired | suspended. Lifecycle methods: `markAsCompleted()`, `revoke()`, `reactivate()`, `markAsExpired()` — use these, not raw status writes (they're audited and encapsulate side effects). Created by `EnrollmentService::enrollUserFromOrder` (listener on payment) — never manually in controllers. Gates all `/learn/*` via `EnsureUserEnrolled` → `User::hasAccessToProduct/Course`.

## Learning & Assessment

### Assessment (+ AssessmentResponse)
One attempt at a quiz/domain test/exam. UUID-keyed; belongs to `User`, `Product`, `ExamSetting`; has many `AssessmentResponse` (per-question answers). Driven by the exam engine subsystem (`app/Exam/` — see [ARCHITECTURE.md §6](ARCHITECTURE.md#6-backend-architecture)); state as `ExamState` DTO persisted via `ExamStatePersistenceService`, session-cached via `ExamSessionManager`. Lifecycle: start → answer/pause/heartbeat → submit/end → results/review.

### ExamSetting
Per-course exam policy: duration, passing %, question count, navigation policy. `ExamPolicyResolver` interprets it; `ExamEngineFactory` picks the engine (`linear_locked` → `SimulationEngine`).

### StudyNote → StudyNoteBlock → StudyNoteBlockCompletion
Topic-scoped study material. `StudyNoteBlock` = one JSON content block (schema: CISSP block template; rendered by `components/study-notes/` BlockCard). Blocks can be quizzes (`isQuiz()`); completions + interaction tracking recorded per user (fire-and-forget API endpoint). Authored/imported via admin study-notes workspace and `StudyNotesImport`.

### LearnerProficiency
Per-user proficiency estimates powering study-plan recommendations; maintained by `LearnerProficiencyService`, rebuildable via the `ProficiencyRebuild` artisan command. **The learner-facing level/label (Foundational…Expert) are always score-derived and canonical in `LearnerProficiencyService::bandForScore()`** — see [CLAUDE.md](../CLAUDE.md#canonical-proficiency-bands). `AdaptivePracticeService` keeps a separate internal 1–5 difficulty tier for question selection only; it never drives the displayed proficiency label.

### User
Auth identity (spatie roles: super-admin, admin, moderator, user), audited (`laravel-auditing` with exclusions), `ui_preferences` JSON, `is_active` flag, `google_id` for OAuth, login tracking. Access helpers: `hasAccessToProduct/Course`. Privacy: `PrivacyConsent` records + `PrivacySetting` (GDPR export/delete flows in `PrivacyController`, anonymization via `DataAnonymizationService`).

## Content Production (Inventory + Scheduler)

Design: [plans/2026-07-11-course-inventory-scheduler-design.md](plans/2026-07-11-course-inventory-scheduler-design.md).

### InventoryVendor → InventoryCourse
Mirror of the Drive folder tree (NOT the same as catalog `Vendor`/`Course`; `InventoryCourse::catalogCourse()` links them when matched). `InventoryCourseStatus`: discovered → scanning → scanned | error.

### CourseScan
One scan execution for an inventory course. `ScanLevel`: inventory (folders) | worksheet (tabs) | statistics (rows); `ScanStatus`: queued → running → completed | failed. Executed by `Inventory/Refresh*Job`s.

### Worksheet → WorksheetStatistic
`Worksheet` = one spreadsheet tab (`WorksheetType`: ontology | question | ignored). `WorksheetStatistic` = computed row stats; **definitions (Ready/Mapped/Importable/Needs-*) are canonical in `WorksheetStatisticsService`** — see [CLAUDE.md](../CLAUDE.md#course-inventory--canonical-worksheet-definitions).

### Agent → AgentTask
`Agent` = a registered Content Agent machine (capabilities, heartbeat, token; `AgentStatus`: online | busy | offline — offline after 120 s silence, stuck tasks auto-released). `AgentTask` = one unit of AI work on a `Worksheet` (`AgentTaskType`: generate | validate | regenerate; `AgentTaskStatus`: pending → assigned → running → completed | failed | cancelled). Queue semantics in `Scheduler/TaskQueue`; assignment by `AssignmentService` + scheduled `AssignTasksJob`; availability broadcast via `TaskAvailableEvent` (Reverb).

### Import runs (cross-cutting pattern)
Every external sync writes `<Entity>ImportRun` + `<Entity>ImportError` rows (Vendor, Course, Product, ProductType, Curriculum, Concept, Question). UI streams progress from these (SSE endpoints in the import controllers). When adding a new import, follow this pattern.

## Ownership Rules (who may change what)

| State | Sole writer |
|---|---|
| Order creation/status | `OrderService` |
| Payment confirmation | webhook/verify path → `PaymentConfirmedEvent` |
| Enrollment create/revoke | `EnrollmentService` + `Enrollment` lifecycle methods |
| Exam state | engines via `ExamState*` services |
| Worksheet statistics | `WorksheetStatisticsService` |
| Agent/task status | `AgentRegistry` / `TaskQueue` |
| Proficiency | `LearnerProficiencyService` |
