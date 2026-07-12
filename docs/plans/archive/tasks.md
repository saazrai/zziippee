# Tasks — Course Inventory, Scan Cache & Management Plane

Spec: `docs/plans/2026-07-11-course-inventory-scheduler-design.md`
Legend: `[ ]` todo · `[~]` in progress · `[x]` done · 🔴 blocked on an assumption

---

## Phase 0 — Confirm assumptions ✅ resolved 2026-07-11

- [x] **A1** Columns confirmed: `production_ready`, `topic_concept_name`.
- [x] **A2** Root folder "Courses" = `1WQRM9WKN-xIZhI-VHECN4yeb6t7pwcRE`. Vendor subfolders = ISACA/CompTIA/ISC2/EC-Council. Loose root sheets excluded. Old/variant sheets → `is_active=false`, never deleted.
- [x] **A6** Needs Regeneration = `production_ready` starts with "No". Documented in `CLAUDE.md`.
- [x] Ontology sheet names confirmed (`Exam Blueprint`, `Domains`, `Objectives`, `Topics`, `Concepts`, `Supporting Tasks`).

## Phase 1 — Schema, models, config, Drive access ✅ complete 2026-07-11

- [x] `config/inventory.php` — root folder id, column map, ready_value, ontology names, question markers.
- [x] Migration: `inventory_vendors`.
- [x] Migration: `inventory_courses` (nullable `catalog_course_id` → `courses.id`, `nullOnDelete` so deleting a catalog course never destroys inventory scan history).
- [x] Migration: `course_scans`.
- [x] Migration: `worksheets`.
- [x] Migration: `worksheet_statistics`.
- [ ] ~~Migration: `runtime_snapshots`~~ — dropped; JSON snapshots are disposable artifacts, not a table.
- [x] Models: `InventoryVendor`, `InventoryCourse`, `CourseScan`, `Worksheet`, `WorksheetStatistic` (extend `BaseModel`, add relations + casts + enums). `InventoryVendor` casts (`is_active`, `last_inventory_scan_at`) added + regression tests.
- [x] Enums: `ScanLevel`, `ScanStatus`, `WorksheetType`, `OntologyKind`, `InventoryCourseStatus`.
- [x] Extend `GoogleSheetsService`: `listSubfolders($parentId)`, `listSpreadsheetsInFolder($folderId)`, `getWorksheetMetadata($spreadsheetId)` (titles + row counts via `spreadsheets.get`). Note: `listFiles` calls use a hardcoded `pageSize=100` with no pagination — fine at current scale, revisit if a vendor folder ever exceeds 100 spreadsheets.
- [x] Migrations/models verified via Pest (`RefreshDatabase`, 55/55 passing) + Pint clean + PHPStan clean (0 errors in new files). Full local `migrate:fresh --seed` blocked by a pre-existing, unrelated sqlite/`gen_random_uuid()` issue on an older migration — not caused by this work.

## Phase 2 — Scan services + jobs (read-only) ✅ complete 2026-07-12 (post-review fixes applied)

- [x] `Inventory\DriveDiscoveryService` (Level 1) — upsert vendors + courses, idempotent. Fixed: no longer sets `status=Scanned` on mere discovery (Level 1 never opens a spreadsheet); course/vendor codes now generated from the full alphanumeric name with an incrementing-suffix collision guard, backed by a DB `unique()` constraint on `code`.
- [x] `Inventory\WorksheetScanService` (Level 2) — classify + upsert worksheets. No longer mutates course status (that moved to `RefreshCourseJob`, which reflects both Level 2 and Level 3 in one transition).
- [x] `Inventory\WorksheetStatisticsService` (Level 3) — **canonical definitions live here only**. Fixed: resolves `production_ready`/`topic_concept_name` columns by header name via `config('inventory.columns')` instead of hardcoded positions `row[0]`/`row[1]` — the previous version silently computed wrong stats for any worksheet where those two columns weren't literally the first two.
- [x] `Inventory\SnapshotService` — write `storage/runtime/{CODE}.json` (disposable export, not tracked in DB).
- [x] Job `RefreshInventoryJob` (Level 1), resumable via `course_scans`.
- [x] Job `RefreshCourseJob` (Level 2 + 3 for one course). Now creates a `CourseScan` audit row per level (`ScanLevel::Worksheet`, `ScanLevel::Statistics`), transitions course status `Scanning → Scanned`, and sets `Error` + records the failing scan if either stage throws. Also stamps `last_course_scan_at`/`last_stats_scan_at`, which were previously never written anywhere.
- [x] Job `RefreshWorksheetStatisticsJob` (Level 3 for ONE worksheet) — proportional rescan after agent completion.
- [x] Unit tests: canonical stat rules (mapped/ready/importable/needs-* + 0-row/all-blank/progress boundaries), plus new tests for header-order independence and a missing configured column.
- [x] Unit tests: worksheet classification.
- [x] Feature tests: scans idempotent (run twice → identical rows); failure sets `course_scans.failed`. Added `RefreshCourseJobTest` (previously had zero coverage) covering the success path and both Level 2 and Level 3 failure paths.
- [x] Verified via Pest (80/80 passing across Phase 1+2) + Pint clean + PHPStan clean (0 errors).

**Note:** while reviewing, found `tests/Feature/Inventory/InventoryDashboardControllerTest.php` referencing a controller that doesn't exist yet — appears to be in-progress Phase 3 work from a concurrent session. Left untouched; out of scope for this review.

## Phase 3 — UI (reads DB only)

- [x] Routes under `/admin/inventory` (dashboard, courses, courses/{course}).
- [x] `InventoryDashboardController` + Inertia page (metrics, Refresh Inventory button).
- [x] `InventoryCourseController@index` + Courses page (Vendor/Course/Progress/Status/Last Scan/Assigned Agent).
- [x] `InventoryCourseController@show` + Course detail (ontology summary + worksheet stats table + lifecycle actions).
- [x] Refresh Inventory / Refresh Course / Refresh Worksheet endpoints dispatch jobs; progress via Reverb (reuse import-stream pattern).
- [x] Vitest: pages render cached props; action buttons gate on worksheet lifecycle.

## Phase 4 — Import front door

- [x] Map `inventory_courses.catalog_course_id` → commerce `Course`; UI prompt when unlinked.
- [x] Import action calls existing importers (`ImportQuestionsJob`/`QuestionsImport`, curriculum/concept services).
- [x] Feature test: import delegates to existing service (mocked), does not write domain tables itself.

## Phase 5 — Agent registry + task queue ✅ complete 2026-07-12 (post-review security fix applied)

- [x] Migration: `agents`. Migration: `agent_tasks`. (Schema differs from the §6 sketch — see note in the design doc; actual columns are `api_token`/`status`/`capabilities`/`metadata`/`last_seen_at` on `agents`, no `hostname`/Sanctum/`current_task_id`.)
- [x] Models `Agent`, `AgentTask` + enums (`AgentStatus`, `AgentTaskType`, `AgentTaskStatus`).
- [x] Token auth (`AuthenticateAgent` hashed per-agent tokens).
- [x] Agent REST API: `register`, `heartbeat`, `tasks/claim` (atomic), `tasks/{id}/start`, `tasks/{id}/result`.
- [x] `Scheduler\TaskQueue` (enqueue/claim/complete/fail, priority) + `Scheduler\AgentRegistry`.
- [x] On `result`: record lifecycle + **enqueue** `RefreshWorksheetStatisticsJob` (no inline scan — decouple task completion from Drive latency).
- [x] Feature tests: no double-claim (concurrency); heartbeat marks online/offline.
- **Critical fix (2026-07-12):** `POST /api/agent/register` was unauthenticated and `AgentRegistry::register()` used `updateOrCreate()` keyed only on `name` — anyone could re-register an existing agent's name and silently hijack its token. Now requires `X-Agent-Enrollment-Secret`; re-registering an existing name without presenting its current token returns 409; rotation goes through an explicit `rotateToken()`, never a silent upsert.
- **Also fixed:** `AssignTasksJob` and `markOfflineInactiveAgents()` were built/tested but never scheduled anywhere (dead code) — now run every minute via `routes/console.php`. `markOfflineInactiveAgents()` now also releases an offline agent's stuck assigned/running task back to `pending`.

## Phase 6 — Assignment + Reverb nudges ✅ mostly complete 2026-07-12 (Reverb delivery deferred)

- [x] `Scheduler\AssignmentService` — manual assign endpoint (Assign → Agent).
- [x] Capability-based auto assign (`AssignTasksJob`, scheduled) matching `required_capabilities`.
- [~] Reverb `agents.{id}` channel `task.available` nudge. `TaskAvailableEvent` exists, dispatches correctly, and is tested — but it doesn't actually reach an agent yet: `routes/channels.php` has no authorization for the private channel, `BROADCAST_CONNECTION=log` (nothing pushes to Reverb), and agents authenticate via bearer token so they can't hit Laravel's default session-based `/broadcasting/auth` route as-is. Deliberately deferred (2026-07-12 review) rather than designed speculatively — per D5/§10 this is a pure optimization; REST polling remains authoritative and fully functional without it. Needs a custom token-based broadcasting auth path to actually close this out.
- [x] Course/worksheet actions (Generate/Validate/Regenerate) enqueue `agent_tasks` — includes wiring the actual UI buttons (previously `v-if`-gated with no `@click` at all).
- [x] Dashboard "Agents Online" / "Pending Tasks" become live.
- [x] Feature tests: capability matching; failed task returns to pending within retry cap.
- **Also built (not itemized above, but required for Phase 6 to be reachable by a human):** minimal Agents admin page (`/admin/inventory/agents`) — agents table, pending tasks table, inline assign control. The manual "Assign → Agent" endpoint was fully built and tested but had no UI path to reach it.

## Cross-cutting

- [x] `php artisan pint --test` + `./vendor/bin/phpstan` clean.
- [x] `npm run lint` + `npm run build` clean.
- [x] Controllers thin; all logic in services; no duplication of canonical rules.
