# Course Inventory, Scan Cache & Management Plane — Design Spec

**Date:** 2026-07-11
**Status:** Draft for review
**Owner:** Saaz Rai
**Related:** existing `GoogleSheetsService`, import pipeline (`VendorImportService`, `CourseImportService`, `CurriculumImportService`, `ConceptImportService`/controllers, `QuestionsImport`)

---

## 1. Purpose

Make Laravel the **authoritative Management Plane (Control Plane)** for content production:

- Discover vendors and courses from Google Drive.
- Cache course inventory, worksheet metadata, and worksheet statistics in the database.
- Serve a fast UI that **always reads from the database**, never from Google Drive.
- Contact Google Drive **only** on an explicit *Refresh Inventory* or *Refresh Course*.
- Schedule and dispatch content work (generate / validate / regenerate) to **Content Agents** (MacBooks — the Execution Plane).
- Keep Google Drive as the source of truth for spreadsheet *content*; agents write back to Drive, Laravel caches derived state.

### Source-of-truth principle (foundational)

- **Google Sheets is the source of truth for course *content* only** — question text, mappings, `production_ready` flags.
- **Laravel is the source of truth for all *operational state*** — agent registrations, task queue, assignments, execution history, scheduling, runtime status, import history.

Operational state is **never inferred from Google Sheets**. Worksheet statistics are the one derived exception: they are *computed from* content and *cached in* Laravel, but they are read-through cache, not authority — the raw content in Drive can always regenerate them.

## 2. Scope

### In scope (this spec, phased)

1. **Inventory & Scan Cache** (Phase 1–2) — Level 1/2/3 scans, DB tables, services, JSON snapshots.
2. **UI** (Phase 3) — Dashboard, Courses page, Course detail page under `/admin/inventory`.
3. **Import front door** (Phase 4) — inventory Course page becomes the entry point that triggers the **existing** import services for an *importable* worksheet.
4. **Content-Agent scheduler** (Phase 5–6) — agent registry, task queue, manual + capability-based assignment, agent-facing REST API + Reverb nudges.

### Out of scope

- Changing the existing sales/commerce catalog (`vendors`, `courses`, `products`, `enrollments`).
- Rewriting existing import parsing logic (we call it, we don't replace it).
- The AI generation/validation logic itself (runs on the agents, not in Laravel).

## 3. Decisions (from brainstorming)

| # | Decision | Choice |
|---|----------|--------|
| D1 | Data model vs existing catalog | **Separate `inventory_*` tables**, decoupled from commerce. Nullable `catalog_course_id` link. |
| D2 | Google Drive layout | **Folder-per-vendor / spreadsheet-per-course** under one root folder. |
| D3 | Agent/scheduler timing | **Full scheduler now** (phased after inventory ships). |
| D4 | Relation to imports | Inventory is the **new front door**; *Import* action calls existing import services. |
| D5 | Agent transport | **REST (source of truth) + Reverb nudge**. |
| D6 | Result target | Agent **writes back to Google Sheet**, reports status → Laravel re-runs Level 3 stats scan. |
| D7 | Assignment | **Manual + capability-based auto**. |
| D8 | Task types | Agent: `generate`, `validate`, `regenerate`. Laravel-side: `import` (existing services). |

## 4. Assumptions — resolved

> All confirmed 2026-07-11. Configurable values live in `config/inventory.php`.

- **A1 — Canonical columns. ✅ Confirmed.** Question worksheets use header columns `production_ready` and `topic_concept_name`. The statistics service reads the header row and maps by these keys (configurable, but these are the real names). Note: these differ from the *import* columns (`concept_number`, `course_code`, …) — the inventory scan reads the raw production sheet, the importer reads mapped output.
- **A2 — Drive layout. ✅ Confirmed by live scan.** Root folder **"Courses"** = `1WQRM9WKN-xIZhI-VHECN4yeb6t7pwcRE` (env `GOOGLE_DRIVE_INVENTORY_ROOT_FOLDER_ID`). It contains:
  - **Vendor subfolders** (the only thing discovery treats as vendors): `ISACA`, `CompTIA`, `ISC2` (`1ogwjPI0xIJ0AydNchqbSI_RmtnUJb5ud`), `EC-Council`.
  - **Loose config spreadsheets at the root** — `Vendors`, `Courses`, `Products`, `Product Types`, `ExamTopics`. These belong to the **existing catalog import pipeline** and MUST be **excluded** from inventory discovery.
  - Course spreadsheets live **inside** each vendor subfolder (e.g. ISC2 → `CISSP`, `CSSLP`, `SSCP`, `CCSP`, `CISSP-ISSAP/ISSEP/ISSMP`, …).
  - **Variant/old sheets exist** (`CISSP (2024)`, `CSSLP_OLD`, `CSSLP (2003)`). Discovery captures every spreadsheet as an `inventory_course` (keyed by `spreadsheet_id`), **never auto-deletes**, and defaults archived-looking titles (`_OLD`, `(YYYY)` suffix) to `is_active = false` so the dashboard shows the current course by default. Admin can toggle.
- **A3 — Ontology sheet names.** `Exam Blueprint`, `Domains`, `Objectives`, `Topics`, `Concepts`, `Supporting Tasks` (case-insensitive). Anything with the question header columns is a `question` worksheet; all else is `ignored`.
- **A4 — Question-worksheet detection.** A worksheet is `question` if its header row contains the configured markers (`production_ready` + `topic_concept_name`). Configurable.
- **A5 — Service account has read access** to the root folder and all course spreadsheets. Agents authenticate separately (their own Google credentials) to write back — Laravel stays **read-only** to Drive.
- **A6 — "Needs Regeneration". ✅ Confirmed.** A row where `production_ready` **starts with "No"** (case-insensitive) = validation ran and failed → regeneration needed. See §7 for how this stays non-overlapping with Needs Validation. Documented in `CLAUDE.md`.

## 5. High-level architecture

```
Google Drive (source of truth for content)
   │  Level 1: list folders/files (Drive API)
   │  Level 2: spreadsheets.get metadata (1 call/course)
   │  Level 3: read worksheet values → compute stats
   ▼
Laravel Management Plane
   ├── Discovery service      (Level 1)
   ├── Worksheet scanner       (Level 2)
   ├── Statistics calculator   (Level 3, canonical definitions — single source)
   ├── Snapshot generator      (JSON artifacts, non-authoritative)
   └── Scheduler               (agent registry + task queue)
   ▼
Database (authoritative for UI)
   ▼
Web UI (reads DB only)  ──dispatch──►  Content Agents (Execution Plane)
                                          write back to Drive → report → re-scan
```

**Separation of concerns (independent services):**

- `Inventory\DriveDiscoveryService` — Level 1 only. Depends on Drive API. Knows nothing about stats or UI.
- `Inventory\WorksheetScanService` — Level 2. Classifies worksheets, records row counts.
- `Inventory\WorksheetStatisticsService` — Level 3. **Owns the canonical definitions.** Pure function of worksheet rows → stats. No duplication elsewhere.
- `Inventory\SnapshotService` — writes `storage/runtime/{CODE}.json`. **Disposable export artifacts only** — not tracked in the DB, never read back by the app.
- `Scheduler\AgentRegistry` — register/heartbeat/capabilities/online-state.
- `Scheduler\TaskQueue` — enqueue, claim, complete/fail, priority.
- `Scheduler\AssignmentService` — manual + capability matching.

Controllers stay thin; all logic in services; scans run in **queued jobs** and are **idempotent + resumable**.

## 6. Data model (`inventory_*` tables)

```
inventory_vendors
  id, name, code, slug, drive_folder_id (unique), is_active,
  last_inventory_scan_at, created_at, updated_at

inventory_courses
  id, inventory_vendor_id (FK), catalog_course_id (nullable FK → courses.id),
  name, code, slug, spreadsheet_id (unique), drive_folder_id,
  is_active (bool — archived variants like _OLD / (YYYY) default false),
  status (enum: discovered|scanning|scanned|error),
  last_course_scan_at, last_worksheet_scan_at, last_stats_scan_at,
  created_at, updated_at

course_scans                         -- one row per scan run (audit + resumability)
  id, inventory_course_id (nullable — null = inventory-wide Level 1),
  level (enum: inventory|worksheet|statistics),
  status (enum: queued|running|completed|failed),
  cursor (json, nullable), stats (json, nullable),
  error (text, nullable), started_at, finished_at, created_at, updated_at

worksheets
  id, inventory_course_id (FK), title, gid (nullable),
  type (enum: ontology|question|ignored),
  ontology_kind (nullable enum: exam_blueprint|domains|objectives|topics|concepts|supporting_tasks),
  row_count, last_scanned_at, created_at, updated_at
  UNIQUE(inventory_course_id, title)

worksheet_statistics                 -- 1:1 with a question worksheet
  id, worksheet_id (FK unique),
  rows, mapped, ready, importable, needs_mapping, needs_validation,
  needs_regeneration, progress (decimal 5,2),
  computed_at, created_at, updated_at
```

> **No `runtime_snapshots` table.** JSON snapshots (§ SnapshotService) are pure export artifacts written to `storage/runtime/{CODE}.json`; they are **not** part of the operational data model and nothing reads them back. If a "last snapshot" pointer is ever needed, add a nullable `last_snapshot_at`/`last_snapshot_path` to `inventory_courses` — do not reintroduce a separate table. This avoids a third synchronized representation of the same data (relational tables are the single authority; JSON is a disposable dump).

**Scheduler tables (Phase 5) — as actually implemented 2026-07-12 (supersedes the original sketch below):**

```
agents
  id, name (unique), api_token (sha256 hash, unique), status (online|busy|offline),
  capabilities (json, nullable), metadata (json, nullable),
  last_seen_at, created_at, updated_at

agent_tasks
  id, agent_id (nullable FK, nullOnDelete), worksheet_id (FK, cascadeOnDelete),
  type (enum: generate|validate|regenerate),
  status (enum: pending|assigned|running|completed|failed|cancelled),
  priority (int), required_capabilities (json, nullable), payload (json, nullable),
  result_summary (json, nullable), error (text, nullable),
  attempt_count, max_attempts (default 3),
  assigned_at, started_at, completed_at, created_at, updated_at
```

Differences from the original plan: no `hostname` or Sanctum (`api_token` is a custom sha256-hashed token, checked in `AuthenticateAgent` middleware); no `current_task_id` on `agents` (derivable from `agent_tasks.agent_id` + status); no direct `inventory_course_id` on `agent_tasks` (reachable via `worksheet.inventory_course_id`); the result field is `result_summary`, and `payload`/`attempt_count`/`max_attempts` were added to support the retry-cap requirement in §10.

<details><summary>Original sketch (superseded, kept for history)</summary>

```
agents
  id, name, hostname, token_id (Sanctum), status (online|offline|busy),
  capabilities (json: {cpu, ram_gb, models[], tags[]}),
  last_heartbeat_at, current_task_id (nullable), created_at, updated_at

agent_tasks
  id, worksheet_id (FK), inventory_course_id (FK), agent_id (nullable FK),
  type (enum: generate|validate|regenerate),
  status (enum: pending|assigned|running|completed|failed|cancelled),
  priority (int), required_capabilities (json, nullable),
  result (json, nullable), error (text, nullable),
  assigned_at, started_at, finished_at, created_at, updated_at
```

</details>

## 7. Canonical definitions (single source: `WorksheetStatisticsService`)

Config keys in `config/inventory.php` (defaults shown):

```
'columns' => [
    'production_ready'   => 'production_ready',
    'topic_concept_name' => 'topic_concept_name',
],
'ready_value'      => 'Yes',   // production_ready === this  → Ready
'regenerate_prefix'=> 'No',    // production_ready starts with this → Needs Regeneration
```

**Per-row predicates** of a question worksheet (independent booleans, per the prompt):

| Metric | Rule |
|--------|------|
| **Ready** | `production_ready === "Yes"` |
| **Mapped** | `topic_concept_name` not blank |
| **Importable** | Mapped **AND** Ready |
| **Needs Mapping** | **NOT** Mapped |
| **Rows** | data rows (excluding header, excluding fully-blank rows) |
| **Progress** | `Importable / Rows` as a percentage (0 rows → 0%) |

**Row lifecycle state** — a single mutually-exclusive state per row, so the UI columns sum cleanly and don't double-count (this reconciles Needs Validation vs Needs Regeneration):

| State | Rule (first match wins) |
|-------|--------------------------|
| `needs_mapping` | `topic_concept_name` blank |
| `ready` (→ importable) | Mapped **AND** `production_ready === "Yes"` |
| `needs_regeneration` | Mapped **AND** `production_ready` starts with `"No"` (validation failed — A6) |
| `needs_validation` | Mapped **AND** `production_ready` is neither Yes nor starts-with-No (blank / pending — never validated) |

Stored counts: `rows, mapped, ready, importable, needs_mapping, needs_validation, needs_regeneration`. By construction `needs_mapping + ready + needs_regeneration + needs_validation === rows`. (`ready === importable` at row level since only mapped rows can be ready; both are stored for clarity.)

These rules exist **only** here. Every consumer (UI, snapshot, scheduler) reads the stored `worksheet_statistics` values — never recomputes.

## 8. Scan flows

### Level 1 — Inventory scan (fast, folders only)
`RefreshInventoryJob` → `DriveDiscoveryService`:
1. List **subfolders** of root "Courses" → upsert `inventory_vendors` by `drive_folder_id`. **Ignore loose spreadsheets at the root** (`Vendors`, `Courses`, `Products`, `Product Types`, `ExamTopics` — these belong to the existing catalog import).
2. List spreadsheets **inside each vendor folder** → upsert `inventory_courses` by `spreadsheet_id`. Titles matching the archived pattern (`_OLD`, trailing `(YYYY)`) default `is_active = false`; **never delete** rows for spreadsheets that vanished — mark them `status = error`/inactive so history is preserved.
3. **Do not open any spreadsheet.** Stamp `last_inventory_scan_at`.
4. Idempotent upserts; a `course_scans` row (level=inventory) records the run.

### Level 2 — Worksheet scan (one course)
`RefreshCourseJob(course)` step 1 → `WorksheetScanService`:
1. One `spreadsheets.get` (fields=`sheets.properties`) → titles + `gridProperties.rowCount`.
2. Classify each worksheet (ontology / question / ignored) per A3/A4.
3. Upsert `worksheets`. Stamp `last_worksheet_scan_at`.

### Level 3 — Statistics scan (course-wide OR single worksheet)
Two entry points, same `WorksheetStatisticsService`:

- **`RefreshCourseJob(course)` step 2** — iterate all `question` worksheets (bulk refresh, e.g. after a Level 2 rescan).
- **`RefreshWorksheetStatisticsJob(worksheet)`** — recompute **one** worksheet. This is the default path after an agent finishes, so rescans stay **proportional to the work done** (a course with many MCQ tabs is not fully rescanned every time one tab changes).

Both: read values (`GoogleSheetsService::readTab`) → compute canonical stats → upsert `worksheet_statistics` → stamp `last_stats_scan_at`. `SnapshotService` regenerates `storage/runtime/{CODE}.json` at the end of a **course-wide** run only (the disposable export doesn't need per-worksheet churn).

**Resumability:** each `course_scans` row holds a `cursor`; a re-dispatched course job skips completed worksheets. All writes are upserts keyed by natural keys, so re-running never duplicates.

## 9. Import front door (Phase 4)

- The Course detail page shows an **Import** action on worksheets where `importable > 0`.
- Import is Laravel-side: it maps `inventory_courses.catalog_course_id` → the commerce `Course`, then invokes the **existing** import service/job (`QuestionsImport` / `ImportQuestionsJob`, curriculum/concept services for ontology sheets).
- If `catalog_course_id` is null, the UI prompts to link/create the catalog course first (out-of-band, uses existing `CourseController`).
- Inventory itself never writes domain tables; it only orchestrates the existing importers.

## 10. Scheduler (Phase 5–6)

**Agent API (Sanctum-token auth, `/api/agent/*`):**
```
POST /api/agent/register           → returns token + agent id
POST /api/agent/heartbeat          → status, capabilities, last_seen
POST /api/agent/tasks/claim        → claim next matching pending task (capability-filtered, atomic)
POST /api/agent/tasks/{id}/start   → mark running
POST /api/agent/tasks/{id}/result  → {status, counts, summary}; records lifecycle, then ENQUEUES RefreshWorksheetStatisticsJob (does NOT scan inline)
```

**Decoupling task lifecycle from inventory sync (critical):** the `result` endpoint only (a) records the task outcome/history and (b) **enqueues** `RefreshWorksheetStatisticsJob(worksheet)`. It returns immediately. The stats refresh — and its Google API latency — runs on a queue worker, so agent task completion is never blocked by, or coupled to, Drive latency. Task lifecycle and inventory synchronization stay independent concerns.
**Reverb:** private `agents.{id}` channel emits a `task.available` nudge so agents poll immediately instead of waiting for the interval. REST remains the source of truth.

**Assignment (`AssignmentService`):**
- **Manual:** admin clicks *Assign → Agent* on a worksheet task.
- **Auto:** `AssignTasksJob` (scheduled) matches `agent_tasks.required_capabilities` against online agents' `capabilities` (e.g. generation → high-RAM agent), respecting priority and one-active-task-per-agent.

**Task lifecycle:** `pending → assigned → running → completed|failed` (`cancelled` from admin). Claims are atomic (`SELECT … FOR UPDATE` / conditional update) so two agents can't grab the same task.

## 11. UI (Phase 3), under `/admin/inventory`

- **Dashboard** — Courses, Production Ready, Needs Attention, Last Inventory Scan, Last Course Scan, Agents Online, Pending Tasks. *DB only.* Button: **Refresh Inventory** (Level 1).
- **Courses page** — table: Vendor, Course, Progress, Status, Last Scan, Assigned Agent. Buttons: Refresh Inventory, Open Course.
- **Course detail** — Ontology summary (Domains/Objectives/Topics/Concepts counts) + question-worksheet table (Worksheet, Rows, Mapped, Ready, Importable, Needs Validation, Needs Regeneration, Progress). Actions per worksheet lifecycle: Refresh Course, Generate, Validate, Regenerate, Import, Open Google Sheet. Only applicable actions render.

Inertia + Vue 3 + TS + Tailwind 4 + shadcn/ui, matching existing `Admin/` pages. Scan progress via Reverb (reuse existing import-stream pattern where useful).

## 12. Error handling

- Drive/Sheets API errors: caught per scan; `course_scans.status=failed` + `error`; UI shows last-known good cached data with a "last scan failed" badge. Never blocks the UI.
- Rate limits / 429: exponential backoff in jobs; partial progress persisted via cursor.
- Missing/renamed worksheets: reconciled on next Level 2 scan (absent worksheets marked or pruned).
- Agent failures: `agent_tasks.status=failed` + `error`; task returns to `pending` for reassignment after a configurable retry cap.

## 13. Testing

- **Unit (Pest):** `WorksheetStatisticsService` canonical rules (table-driven: mapped/ready/importable/needs-* permutations, 0-row, all-blank, boundary progress). Classification in `WorksheetScanService`.
- **Feature (Pest + RefreshDatabase, Postgres):** scan jobs are idempotent (run twice → same rows); refresh endpoints; import front-door delegates to existing services (mocked); agent claim atomicity (no double-claim); capability matching.
- **Drive/Sheets mocked** at the `GoogleSheetsService` boundary — no live API in tests.
- **JS (Vitest):** Dashboard/Courses/Course-detail components render cached props; action buttons gate on lifecycle.

## 14. Phasing / delivery order

1. **Phase 1** — Migrations + models + `config/inventory.php` + extend `GoogleSheetsService` (list folders, list files, `spreadsheets.get` metadata). Read-only.
2. **Phase 2** — Discovery, WorksheetScan, Statistics, Snapshot services + queued jobs + canonical-rule unit tests. (Confirm A1/A2 before starting.)
3. **Phase 3** — UI (Dashboard, Courses, Course detail) reading DB only + Refresh actions.
4. **Phase 4** — Import front door wired to existing import services.
5. **Phase 5** — Agent registry + task queue + agent REST API + Sanctum tokens.
6. **Phase 6** — Manual + capability assignment, Reverb nudges, auto-scheduler job.

Each phase is independently shippable and leaves the system in a working state.

## 15. Open questions

- ~~A1, A2, A6~~ — **all resolved 2026-07-11** (see §4).
- **Still open (2026-07-12):** Agent Google write-back credentials/permissions model (per-agent service account vs shared) — irrelevant until the actual agent software (outside this repo) is built; nothing in Laravel depends on this yet.
- **Still open (2026-07-12):** Whether ontology sheets ever need their own stats beyond row counts, or counts suffice for the dashboard's "Domains/Objectives/Topics/Concepts" summary — assumed sufficient, never revisited, nothing has contradicted it.
- **New (2026-07-12):** Reverb `task.available` delivery is undesigned — see Phase 6 note in `tasks.md`. Needs a decision on how agents (bearer-token API clients) authenticate to `/broadcasting/auth` before `routes/channels.php` can authorize the private `agents.{id}` channel. Non-blocking: REST polling is the authoritative path per D5 and works without this.
