# Inventory Scan Status Modal — Design Spec

**Date:** 2026-07-12
**Status:** Draft

## Overview

The "Refresh Inventory" button on `/admin/inventory/dashboard`, plus the per-course and per-worksheet "Refresh" buttons on the Inventory Courses/CourseDetail pages, currently give no live feedback: they dispatch a queued job and the button's spinner only lasts the HTTP round-trip, not the job itself. There is no modal, no progress indicator, and no reload of the underlying data once the job finishes.

This adds a live status modal to all three refresh actions, modeled on the existing `/admin/sync/masters` pattern: SSE with polling fallback, backed by a DB-stored run row, **and the same client-side progress-smoothing behavior** (`Sync.vue`'s `startProgressTimer`) so the bar animates continuously instead of jumping between updates. Since these jobs run discrete stages rather than a countable row set, the percentage is a **coarse stage→band mapping** (e.g. 2 stages → 0/50/100%) instead of a true per-row completion fraction — but it's still rendered and animated as a real progress bar, matching sync/masters visually.

Scope covers three call sites:
- `Dashboard.vue` — "Refresh Inventory" (Level 1: Drive discovery)
- `Courses.vue` — per-row course "Refresh" (Level 2+3: worksheet scan + statistics)
- `CourseDetail.vue` — course "Refresh" (same as above) and per-worksheet "Refresh" (Level 3 only: statistics)

## Current-State Bug Fixed By This Work

`DashboardController::refresh()` / `CourseController::refresh()` / `CourseController::refreshWorksheet()` create a `CourseScan` row and dispatch a job, returning `{scanId}` **only if `$request->wantsJson()` is true**. Inertia's `router.post()` does not send `Accept: application/json`, so that branch never fires today — the frontend never receives a `scanId` to poll. Separately, every job (`RefreshInventoryJob`, `RefreshCourseJob`, and implicitly `RefreshWorksheetStatisticsJob`) creates its **own new** `CourseScan` row instead of updating the one the controller already created, so even a direct JSON call would be watching an orphan row that stays `Queued` forever. Both issues are fixed as part of this design.

## Architecture

### Schema change: `course_scans` table

Edit the existing `Schema::create('course_scans', ...)` block in `database/migrations/2026_07_11_000000_create_inventory_tables.php` (per this repo's migration rules — no bolt-on migration) to add:

```php
$table->string('stage')->nullable();     // machine key, e.g. "discovering_vendors"
$table->string('message')->nullable();   // human-readable text for the current stage
$table->unsignedTinyInteger('progress')->default(0); // coarse 0-100 band value for the current stage
```

`stats` (already exists, currently unused by any job) is populated on terminal states with a small summary object, shape depends on scan level:
- Level 1 (Inventory): `{"vendors": int, "courses": int}`
- Level 2/3 (Worksheet/Statistics via `RefreshCourseJob`): `{"worksheets": int, "questionCount": int}`
- Level 3 only (`RefreshWorksheetStatisticsJob`): `{"rows": int, "importable": int}`

`App\Models\CourseScan` gains `stage`, `message`, and `progress` — no explicit `$fillable`/`$casts` entries needed beyond what's already there (model uses `BaseModel`'s `$guarded` pattern, and `progress` is a plain int like `WorksheetStatistic::progress`).

Each job defines its own stage→percentage band map, mirroring `Sync.vue`'s `getStepBoundaries()`:
- `RefreshInventoryJob` (`DriveDiscoveryService::run`): `discovering_vendors` = 0, `discovering_courses` = 40, completed = 100.
- `RefreshCourseJob`: `scanning_worksheets` = 0, `computing_statistics` = 50, completed = 100.
- `RefreshWorksheetStatisticsJob`: single stage `computing_statistics` = 0, completed = 100.

### Job changes — accept and update the controller's `CourseScan`, don't create a new one

**`RefreshInventoryJob`**
```php
public function __construct(private readonly CourseScan $scan) {}

public function handle(DriveDiscoveryService $discovery): array
{
    return $discovery->run($this->scan);
}
```

**`DriveDiscoveryService::run(CourseScan $scan)`** — replaces its two inline `CourseScan::create()` calls (success/failure) with updates to `$scan`:
- At start: `$scan->status = Running; $scan->started_at = now(); $scan->stage = 'discovering_vendors'; $scan->message = 'Listing vendor folders...'; $scan->progress = 0; $scan->save();`
- After listing vendor folders, before iterating: `$scan->stage = 'discovering_courses'; $scan->message = "Scanning {$vendorCount} vendor folders..."; $scan->progress = 40; $scan->save();`
- On success: `$scan->status = Completed; $scan->stats = ['vendors' => $vendorCount, 'courses' => $courseCount]; $scan->progress = 100; $scan->finished_at = now(); $scan->save();`
- On `RuntimeException`: `$scan->status = Failed; $scan->error = $e->getMessage(); $scan->finished_at = now(); $scan->save();` then rethrow (unchanged behavior otherwise, `progress` left at whatever band it reached).

**`RefreshCourseJob`**
```php
public function __construct(
    private readonly InventoryCourse $course,
    private readonly CourseScan $scan,
) {}
```
`runStage()` no longer creates a `CourseScan` per stage. Instead it updates the single injected `$scan`:
- Before Level 2: `$scan->stage = 'scanning_worksheets'; $scan->status = Running; $scan->started_at ??= now(); $scan->progress = 0; $scan->save();`
- Before Level 3: `$scan->stage = 'computing_statistics'; $scan->progress = 50; $scan->save();`
- On success (after both stages): `$scan->status = Completed; $scan->stats = [...]; $scan->progress = 100; $scan->finished_at = now(); $scan->save();`
- On failure of either stage: `$scan->status = Failed; $scan->error = $e->getMessage(); $scan->finished_at = now(); $scan->save();` — course status still flips to `Error` as today, `progress` left at whatever band it reached.

This collapses the current two-orphan-rows-per-course-refresh behavior into one visible scan lifecycle, matching what the controller already creates and what the frontend will poll.

**`RefreshWorksheetStatisticsJob`** — currently does not touch `CourseScan` at all.
```php
public function __construct(
    public readonly Worksheet $worksheet,
    private readonly CourseScan $scan,
) {}

public function handle(WorksheetStatisticsService $statistics): void
{
    $this->scan->status = ScanStatus::Running;
    $this->scan->stage = 'computing_statistics';
    $this->scan->started_at = now();
    $this->scan->progress = 0;
    $this->scan->save();

    try {
        $result = $statistics->compute($this->worksheet);
        $this->scan->status = ScanStatus::Completed;
        $this->scan->stats = ['rows' => $result->rows, 'importable' => $result->importable];
        $this->scan->progress = 100;
        $this->scan->finished_at = now();
        $this->scan->save();
    } catch (Throwable $e) {
        $this->scan->status = ScanStatus::Failed;
        $this->scan->error = $e->getMessage();
        $this->scan->finished_at = now();
        $this->scan->save();
        throw $e;
    }
}
```

### Controller changes — always return JSON with `scanId`

`DashboardController::refresh()`, `CourseController::refresh()`, `CourseController::refreshWorksheet()` drop the `$request->wantsJson()` branch and always respond:
```php
$scan = CourseScan::create([...'status' => ScanStatus::Queued]);
RefreshInventoryJob::dispatch($scan); // or RefreshCourseJob::dispatch($course, $scan), etc.

return response()->json(['scanId' => $scan->id]);
```
Return type narrows from `RedirectResponse|JsonResponse` to `JsonResponse`. Frontend switches these three calls from `router.post()` (Inertia visit) to `axios.post()`, matching how `Sync.vue` kicks off its imports.

### `ScanController` — extend the JSON payload

Both `status()` and `stream()` add `stage`, `message`, and `progress` to the response body alongside the existing `scanId/level/status/error/started_at/finished_at/stats`. No change to the SSE mechanics (1s server-side DB poll loop, `event: progress`, terminates on `completed`/`failed`, 300-iteration/5-minute cap) — this already matches the sync/masters precedent and needs no rework.

## Frontend

### `useScanStatus` composable (`resources/js/composables/useScanStatus.ts`)

```ts
function useScanStatus(scanId: Ref<number | null>) {
  // returns: { status, stage, message, stats, error, startedAt, displayProgress }
}
```
- Opens `new EventSource(route('admin.inventory.scans.stream', scanId))`, listens for the `progress` event, applies each payload to reactive state: `status`, `stage`, `message`, `stats`, `error`, `startedAt`, and the **real** `progress` (0-100, from the server's stage band).
- **Smoothing** — ports `Sync.vue`'s `startProgressTimer` (line 162) as-is: a `setInterval` (~200ms tick) that asymptotically nudges a separate `displayProgress` ref toward `min(realProgress + 15, 99)` — i.e. it creeps up from the last real band value but never overtakes or reaches the next real update or 100%, so the bar never looks frozen between server updates. Every time a new real `progress` value arrives (SSE event or poll), the ceiling recalculates from that new baseline. `displayProgress` only ever jumps straight to `100` when `status` becomes `completed`.
- On `EventSource` error, falls back to `setInterval` polling `route('admin.inventory.scans.status', scanId)` every 2s — same fallback trigger condition as `Sync.vue`.
- Closes the `EventSource`/interval/smoothing timer automatically once `status` reaches `completed` or `failed`, and on component unmount.

### `ScanStatusModal.vue` (`resources/js/components/inventory/ScanStatusModal.vue`)

Built on the existing `components/Modal.vue` shell (not hand-rolled like `Sync.vue`'s overlay). Props: `scanId: number | null`, `title: string`. Internally calls `useScanStatus`.

States:
- **queued / running**: spinner icon, animated progress bar (`:style="{ width: displayProgress + '%' }"`, CSS transition on `width` for continuous motion), `stage` mapped to a human label via a small local `STAGE_LABELS` map (falls back to `message` or a generic "Working..." if `stage` is null), elapsed time (`now - startedAt`, ticking).
- **completed**: bar snapped to 100%, check icon, stat tiles rendered from whatever keys are present in `stats` (small generic key→label→value list, not hardcoded to one job's shape).
- **failed**: X icon, red styling, `error` text, a "Retry" button that re-invokes the same refresh call that opened the modal.
- Close (X) button always present regardless of state. Closing the modal only tears down the `EventSource`/polling client-side — it does not cancel the backend job.

### Wiring into the three pages

`Dashboard.vue`, `Courses.vue`, `CourseDetail.vue` each:
1. Add `const scanId = ref<number | null>(null)` and `const showScanModal = ref(false)`.
2. Change `refreshX()` from `router.post(...)` to:
   ```ts
   const { data } = await axios.post(route('admin.inventory.refresh')); // or courses.refresh / worksheets.refresh
   scanId.value = data.scanId;
   showScanModal.value = true;
   ```
3. Pass `:scan-id="scanId"` to `<ScanStatusModal v-if="showScanModal" ... @close="showScanModal = false" />`.
4. On the modal's `completed` state (watched via the composable's `status`), call `router.reload({ only: [...] })` for that page's relevant props:
   - `Dashboard.vue`: `metrics`, `recent_scans`
   - `Courses.vue`: `courses`
   - `CourseDetail.vue`: `course`, `ontology_summary`, `question_worksheets` (course refresh) or just `question_worksheets` (worksheet refresh)

The existing local `refreshing`/`refreshingCourseId`/`refreshingWorksheetId` button-disable refs stay as-is for the dispatch round-trip; the modal takes over feedback for the job's actual run.

## Data Flow

```
Admin clicks "Refresh Inventory" (or course/worksheet refresh)
  → axios.post(refresh route)
  → Controller: CourseScan::create(status: queued) → Job::dispatch($..., $scan)
  → Controller returns {scanId} immediately
  → Frontend opens ScanStatusModal with scanId, useScanStatus starts EventSource
  → Job runs: updates $scan->stage/message as it moves through steps,
    finally sets status: completed (+ stats) or failed (+ error)
  → SSE stream (1s DB poll) pushes each change to the modal
  → Modal reaches terminal state → page does router.reload({only: [...]}) for fresh data
  → Admin closes modal (or it stays open showing the completed summary)
```

## Error Handling

- Job throwing mid-run: caught in each job's existing try/catch (already present in `DriveDiscoveryService::run()` and `RefreshCourseJob::runStage()`; newly added to `RefreshWorksheetStatisticsJob`), scan marked `failed` with `error` message, job still rethrows so Laravel's queue failure handling (retries/failed_jobs table) is unaffected.
- SSE connection drop (network blip, proxy timeout): `useScanStatus` falls back to interval polling automatically, same as `Sync.vue`.
- Modal closed while job still running: no cancellation; if the admin reopens by refreshing again, a new `CourseScan` is queued (existing jobs' `$tries = 1` behavior is unchanged).
- `stream()`'s existing 300-iteration (5 minute) cap: if a job runs longer than 5 minutes, the SSE connection ends without a terminal state; `useScanStatus` should treat stream-closed-without-terminal-status as a signal to fall back to polling (extends the existing fallback trigger, not just `onerror`).

## Testing Plan

**Pest (Feature)**
- `DashboardController::refresh()` / `CourseController::refresh()` / `refreshWorksheet()` return `{scanId}` as JSON unconditionally (no more `wantsJson()` branch).
- Each job, given a `CourseScan`, updates that same row's `status`/`stage`/`progress`/`stats`/`error` through its lifecycle (assert via `CourseScan::find($scan->id)->fresh()` at each step, including the exact band values: 0 → 40/50 → 100) rather than creating additional rows — assert `CourseScan::count()` doesn't increase during a single job run.
- `ScanController::status()` includes `stage`/`message`/`progress` in its payload.
- Failure paths: mock the underlying service (`DriveDiscoveryService`/`WorksheetScanService`/`WorksheetStatisticsService`) to throw, assert scan ends `failed` with `error` populated, `progress` left at its last real band (not forced to 100), and the row is still the original controller-created one.

**Vitest**
- `useScanStatus`: mock `EventSource`, assert `progress` updates on `progress` events, assert `displayProgress` creeps upward between events without exceeding the next real value or 100 (fake timers), assert it snaps to exactly 100 on `completed`, assert fallback to polling on `onerror`, assert the smoothing timer + SSE/polling are all torn down on terminal status and on unmount.
- `ScanStatusModal.vue`: renders correct icon/content and progress-bar width per state (queued/running/completed/failed), Retry button appears only in failed state and re-emits a retry event, close button always present.

**Manual verification** (per this repo's `verify` skill, since this touches real user-facing async flows): trigger a Refresh Inventory against a real (or sandboxed) Drive folder and watch the modal go queued → running → completed with correct stage text and a data reload; force a failure (e.g. temporarily bad Drive credentials) and confirm the failed state + Retry works.

## Open Decisions (defaulted, flag if wrong)

- **Auto-reload on completion**: defaulted to yes (Inertia partial reload of the relevant props). If you'd rather leave it manual, drop step 4 of "Wiring."
- **Modal dismissal**: defaulted to closable at any time without cancelling the job. If you want it locked until a terminal state (matching `Sync.vue`'s stricter feel), remove the close button while `status` is `queued`/`running`.
