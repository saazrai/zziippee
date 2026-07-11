# Plan: Study Notes AI Generation — Architecture Fixes

## Architecture Review

**Overall structure**: ❌ Needs redesign in several areas

**Strengths**:
- Service layer is well-decomposed: `AIService`, `StudyNoteGenerationService`, `PromptBuilder`, `AIResponseValidator` each have clear roles
- Retry logic with primary/fallback provider is solid and well-structured
- Form Requests (`GenerateStudyNoteRequest`, `StoreGeneratedStudyNoteRequest`) exist and are used correctly in most places
- `AIProviderSetting` DB-driven config with fallback to env/config is a good pattern

**Issues (by severity)**:

**P0 — Fatal errors / broken at runtime:**
- `OpenAIProvider` missing `use App\Support\AI\StreamingHttpClient` — `new StreamingHttpClient()` at line 97 throws `Class "StreamingHttpClient" not found`; OpenAI streaming is completely broken
- `StreamingHttpClient::buildCurlHeaders()` cannot handle numeric-keyed string headers — OpenAI passes all three headers as a numeric-indexed array; `buildCurlHeaders` produces `"0: Content-Type: ..."`, `"1: Authorization: Bearer ..."` — OpenAI auth is never sent, every streaming request fails with 401
- `generateStream()` sends SSE output via direct `header()`/`echo` before returning the `StreamedResponse`, then returns a zombie response whose callback only sleeps. The `(new GenerateStudyNoteRequest())->validate($request)` call on line 486 is also invalid — `Form Request::validate()` is not a public API and will throw at runtime

**P0 — Concurrency/correctness bugs:**
- `OpenAIProvider::parseChunk()` never resets `$accumulator` after a completed stream — the reset check at line 119 is a no-op (sets `'' = ''`); subsequent requests append to the previous content
- `static` state in all three `parseChunk()` methods leaks between requests under persistent workers (Octane/Swoole)
- TOCTOU race in `AIProviderController::upsert()` — two concurrent requests with `is_default=true` can leave zero default providers

**P0 — Interface contract:**
- `AIProviderInterface` does not declare `streamToBuffer()` — new providers compile without it; `AIService::streamForGeneration()` will throw at runtime on any new provider

**P1 — Security:**
- SQL injection in `StudyNoteBlock::scopeForDifficultyLevel()` at line 102 — level values are interpolated directly into raw SQL: `difficulty_levels ?| array['$l']`; user-controlled input could inject arbitrary SQL

**P1 — Duplication / maintainability:**
- `StudyNoteController::courseOutline()` (line 569–639) and `StudyNotesController::courseOutlineForProduct()` (line 95–166) build identical domain→lesson→topic→study_note trees with different approaches (Eloquent vs raw `DB::table()`)
- `getTaskProvider()` in `AISettingsService` ignores `$task` — queries the default provider then returns it regardless; `$task` is unused dead code

**P2 — Structure / design:**
- `StudyNoteController` is ~640 lines mixing CRUD, workspace navigation, AI orchestration, and course tree building
- No `manage-ai-settings` permission gate on `AIProviderController` — any admin can modify API keys and routing
- `StudyNoteBlock` scopes use raw PostgreSQL operators inline on the model

**Pattern to follow**: `ImportProgress` event + queued job pattern in `app/Events/ImportProgress.php` is the right model for SSE extraction (Task 4 Option B). `PaymentGatewayInterface` in `app/Contracts/PaymentGatewayInterface.php` is the existing pattern for provider interfaces.

---

## Implementation Order (Revised)

```
Phase 1 — Fatal fixes (must deploy first, nothing else works without these):
  Task A: Fix OpenAIProvider missing import + buildCurlHeaders numeric-key bug
  Task B: Fix generateStream() architecture + Form Request usage
  Task 1: Add streamToBuffer() to AIProviderInterface
  Task 2: Fix static state in parseChunk() across all three providers

Phase 2 — Safety (no behavior change):
  Task 6: Atomic default swap in AIProviderController::upsert()
  Task 10: Fix SQL injection in scopeForDifficultyLevel()

Phase 3 — Refactor (no behavior change, regression testing needed):
  Task 3: Extract CourseOutlineService
  Task 5: Fix getTaskProvider() — remove dead $task parameter or implement it properly
  Task 7: Split StudyNoteController into CRUD + generation controllers

Phase 4 — Behavior change (needs testing):
  Task 4: Extract SSE to StudyNoteStreamResponse (Option A)
  Task 8: Add manage-ai-settings permission gate
  Task 9: Extract PostgreSQL scopes to trait
```

## Implementation Status

| Task | Status | Notes |
|------|--------|-------|
| A — OpenAIProvider import + buildCurlHeaders | ✅ Complete | Import added ✅ — `buildCurlHeaders` `is_int` guard applied ✅ |
| B — generateStream() architecture | ✅ Complete | Extracted to `StudyNoteStreamResponse`, type-hint fixed |
| 1 — streamToBuffer() on interface | ✅ Complete | Added to `AIProviderInterface` |
| 2 — Static state → instance properties | ✅ Complete | All three providers converted |
| 3 — CourseOutlineService | ✅ Complete | `forCourse(Course, activeOnly)` — both admin and learn controllers use it |
| 4 — SSE response class | ✅ Complete | `app/Http/Responses/StudyNoteStreamResponse.php` as `__invoke` |
| 5 — getTaskProvider() fix | ✅ Complete | Dead DB query removed; config + default fallback |
| 6 — Atomic upsert | ✅ Complete | Wrapped in `DB::transaction()` |
| 7 — Controller split | ✅ Complete | `StudyNoteGenerationController` created ✅ — route updated to point to it ✅ |
| 8 — manage-ai-settings permission | ✅ Complete | Middleware guard on `upsert` + `index` ✅ — permission seeded in RolesAndPermissionsSeeder ✅ |
| 9 — Difficulty scopes → trait | ✅ Complete | `QueriesDifficultyLevels` trait, used by `StudyNoteBlock` |
| 10 — SQL injection fix | ✅ Complete | Moved into trait with bound parameters |

## Task A: Fix `OpenAIProvider` import + `buildCurlHeaders` (P0 — NEW)

**Why**: Two separate bugs make OpenAI streaming dead-on-arrival:
1. Missing `use App\Support\AI\StreamingHttpClient` causes a fatal `Class not found` error
2. `buildCurlHeaders()` stringifies numeric array keys, producing `"0: Content-Type: ..."` instead of `"Content-Type: ..."`. For OpenAI, all three headers (including `Authorization: Bearer`) are numeric-keyed, so auth is never sent → 401 on every request

**Files**:
- `app/Services/AI/OpenAIProvider.php` — add missing import
- `app/Support/AI/StreamingHttpClient.php` — fix `buildCurlHeaders()` to pass through numeric-keyed values as-is

**Changes**:
```php
// OpenAIProvider.php — add at top:
use App\Support\AI\StreamingHttpClient;

// StreamingHttpClient::buildCurlHeaders() — fix:
private function buildCurlHeaders(array $headers): array
{
    $curlHeaders = [];
    foreach ($headers as $name => $value) {
        $curlHeaders[] = is_int($name) ? $value : "{$name}: {$value}";
    }
    return $curlHeaders;
}
```

---

## Task B: Fix `generateStream()` architecture (P0 — NEW)

**Why**: The current implementation is broken in two ways:
1. `(new GenerateStudyNoteRequest())->validate($request)` — Form Requests don't have a public `validate(Request $r)` method; this throws at runtime. Should type-hint `GenerateStudyNoteRequest $request` like every other method in the same controller.
2. SSE output (`header()`, `ob_end_flush()`, `echo`) is emitted in the controller body before returning a `StreamedResponse`. The returned response is a zombie whose callback only sleeps. Laravel will attempt to set headers again on the response object (headers already sent error in non-Octane). The actual streaming content is sent outside the proper response lifecycle.

**Fix**:
- Type-hint `GenerateStudyNoteRequest $request` as the method signature
- Move ALL output (headers + echo) into the `StreamedResponse` callback
- Remove the bare `header()`, `ob_end_flush()`, and `echo` calls from the controller body

**Pattern**:
```php
public function generateStream(GenerateStudyNoteRequest $request): StreamedResponse
{
    $validated = $request->validated();

    return new StreamedResponse(function () use ($validated) {
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');
        header('X-Accel-Buffering: disabled');

        while (ob_get_level() > 0) { ob_end_flush(); }
        ob_implicit_flush(true);

        $completed = false;

        try {
            $this->generationService->streamForGeneration($validated, function ($event, $data) use (&$completed) {
                echo "event: {$event}\ndata: " . json_encode($data) . "\n\n";
                flush();
                if ($event === 'result') {
                    $completed = true;
                }
            });
        } catch (Throwable $e) {
            // generation service emits 'failed' internally
        } finally {
            if (!$completed) {
                echo "event: failed\ndata: " . json_encode([
                    'message' => 'Generation was interrupted.',
                    'provider' => $validated['provider'] ?? null,
                ]) . "\n\n";
                flush();
            }
        }
    }, 200, [
        'Content-Type' => 'text/event-stream',
        'Cache-Control' => 'no-cache',
        'Connection' => 'keep-alive',
        'X-Accel-Buffering' => 'disabled',
    ]);
}
```

---

## Task 1: Add `streamToBuffer()` to `AIProviderInterface` (P0)

**Why**: `AIService::streamForGeneration()` calls `streamToBuffer()` but it's not declared on the interface. New providers won't get a compile-time error if they forget the method.

**File**: `app/Contracts/AIProviderInterface.php`

**Changes**:
```php
public function streamToBuffer(string $prompt, array $options, callable $emit): string;
```

---

## Task 2: Fix `parseChunk()` static state corruption (P0)

**Why**: `static $accumulator` and `static $partialBuffer` in each provider's `parseChunk()` leak between requests under PHP-Octane, Swoole, or any persistent worker. Additionally, `OpenAIProvider::parseChunk()` never resets `$accumulator` after completion — the reset check at line 119 (`if ($accumulator === '' && $partialBuffer === '')`) is a dead no-op that only runs when both are already empty, so subsequent requests start with the previous request's full content in `$accumulator`.

**Files**:
- `app/Services/AI/OpenAIProvider.php` — `parseChunk()` (line 113–173)
- `app/Services/AI/AnthropicProvider.php` — `parseChunk()` (line 79–136)
- `app/Services/AI/OllamaProvider.php` — `parseChunk()` (line 100–152)

**Pattern**:
```php
// Before (broken):
private function parseChunk(string $data, callable $emit): string
{
    static $accumulator = '';
    static $partialBuffer = '';
    // reset check is a no-op for OpenAI — never runs after first completion

// After (fixed):
private string $streamAccumulator = '';
private string $streamPartialBuffer = '';

public function streamToBuffer(string $prompt, array $payload, callable $emit): string
{
    $this->streamAccumulator = '';
    $this->streamPartialBuffer = '';
    // ... rest of method, pass closure using $this
    fn (string $chunk) => $this->parseChunk($chunk, $emit),
}

private function parseChunk(string $data, callable $emit): string
{
    $this->streamPartialBuffer .= $data;
    // use $this->streamAccumulator instead of static $accumulator
```

---

## Task 3: Extract `CourseOutlineService` (P1)

**Why**: `StudyNoteController::courseOutline()` (line 569–639) and `StudyNotesController::courseOutlineForProduct()` (line 95–166) build the same domains→lessons→topics→study_notes tree with nearly identical queries. One uses Eloquent relationships, the other uses raw `DB::table()`.

**Files**:
- New: `app/Services/CourseOutlineService.php`
- `app/Http/Controllers/Admin/StudyNoteController.php` — replace `courseOutline()` call
- `app/Http/Controllers/Learn/StudyNotesController.php` — replace `courseOutlineForProduct()` call

**Changes**:
- Create `CourseOutlineService` with a single `forProduct(Product $product): array` method
- Both controllers call the same service
- Use Eloquent relationships (not raw DB queries) for consistency
- Keep the return shape identical so Vue components don't break

---

## Task 4: Extract SSE streaming from controller (P1)

**Note**: Task B above fixes the immediate crash. This task is about the longer-term architecture — moving SSE concerns out of the controller entirely.

**Files**:
- New: `app/Http/Responses/StudyNoteStreamResponse.php`
- `app/Http/Controllers/Admin/StudyNoteController.php` — replace `generateStream()` body

**Option A — Laravel StreamedResponse class** (preferred, minimal change):
- Create `StudyNoteStreamResponse` implementing `Illuminate\Contracts\Support\Responsable`
- Move SSE header setup, buffer flush loop, and connection keep-alive into the response class
- Controller just returns `new StudyNoteStreamResponse($validated, $this->generationService)`

**Option B — Broadcasted event** (bigger lift, more scalable):
- Create `StudyNoteGenerated` event implementing `ShouldBroadcast`
- Dispatch from a queued job (`GenerateStudyNoteJob`)
- Frontend listens via Laravel Echo instead of EventSource
- Reuses existing `ImportProgress` pattern (`app/Events/ImportProgress.php`)

**Recommendation**: Start with Option A (quick win), plan Option B for a follow-up PR when real-time scale demands it.

---

## Task 5: Fix `AISettingsService::getTaskProvider()` (P2)

**Why**: The method ignores its `$task` parameter entirely. It fetches the default provider, then queries DB for that provider's record, then returns the same provider name — the `$task` arg is dead code. This creates false confidence that task→provider routing exists when it doesn't.

**File**: `app/Services/AISettingsService.php:30-38`

**Changes** (simplify to match actual behavior):
```php
public function getTaskProvider(string $task): string
{
    // Task-specific provider routing requires a task_providers column (not yet implemented).
    // For now, return the default provider; config can override per task.
    return config("ai.tasks.{$task}.provider") ?? $this->getDefaultProvider();
}
```
Add a TODO comment noting that task-specific provider routing requires a DB schema change if needed later.

---

## Task 6: Atomic default swap in `AIProviderController::upsert()` (P2)

**Why**: TOCTOU race — two concurrent upserts with `is_default=true` both clear defaults then both set theirs, potentially leaving zero defaults.

**File**: `app/Http/Controllers/Admin/AIProviderController.php:36-49`

**Changes**:
```php
DB::transaction(function () use ($validated, &$setting) {
    if ($validated['is_default']) {
        AIProviderSetting::query()->update(['is_default' => false]);
    }
    $setting = AIProviderSetting::query()->updateOrCreate(
        ['provider' => $validated['provider']],
        [...]
    );
});
```

---

## Task 7: Split `StudyNoteController` (P2)

**Why**: The controller is ~640 lines with 4 responsibility areas: CRUD, workspace navigation, AI generation orchestration, and course tree building.

**Files**:
- New: `app/Http/Controllers/Admin/StudyNoteGenerationController.php`
- `app/Http/Controllers/Admin/StudyNoteController.php` — keep CRUD + workspace methods
- `routes/admin.php` — route split

**Changes**:
- Move to new controller: `generateForm`, `workspaceGenerateForm`, `generate`, `generateStream`, `generatePrompt`, `saveGenerated`, `renderGeneratePage`, `courseOutline`, `generateTree`
- Keep in original controller: `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`, `toggleStatus`, `workspace`, `workspaceTopic`
- Update route names accordingly

---

## Task 8: Add `manage-ai-settings` permission (P3)

**Why**: Any admin can modify AI provider settings including API keys and default routing. No fine-grained permission gate exists.

**Files**:
- `app/Http/Controllers/Admin/AIProviderController.php` — add `->can('manage-ai-settings')` or middleware
- Permission seeder
- Frontend: conditionally show AI providers admin page

---

## Task 9: Move PostgreSQL scopes from `StudyNoteBlock` (P3)

**Why**: `scopeForDifficultyLevel()` and `scopeForAllDifficultyLevels()` use raw PostgreSQL operators (`?|`, `@>`) inline on the model.

**File**: `app/Models/StudyNoteBlock.php:98-113`

**Changes**:
- Extract to a trait `app/Traits/QueriesDifficultyLevels.php`
- Or register as query builder macros in a service provider
- Model methods become thin wrappers: `StudyNoteBlock::forDifficultyLevel('beginner')`

---

## Task 10: Fix SQL injection in `scopeForDifficultyLevel()` (P1 — NEW)

**Why**: `StudyNoteBlock::scopeForDifficultyLevel()` at line 102 interpolates user-supplied level values directly into raw SQL:
```php
'difficulty_levels ?| array['.implode(',', array_map(fn ($l) => "'$l'", $levels)).']'
```
If `$levels` contains a value like `foo'; DROP TABLE study_note_blocks; --`, it executes arbitrary SQL. Since levels come from the frontend, this is an exploitable injection.

**File**: `app/Models/StudyNoteBlock.php:98-105`

**Fix**: Use PostgreSQL `= ANY(ARRAY[...])` with bound parameters, or cast to jsonb and use `?| ARRAY[...]` with PostgreSQL-safe binding. One approach:
```php
public function scopeForDifficultyLevel($query, string|array $levels)
{
    $levels = is_array($levels) ? $levels : [$levels];
    $placeholders = implode(',', array_fill(0, count($levels), '?'));
    return $query->whereRaw(
        "difficulty_levels ?| array[{$placeholders}]::text[]",
        $levels
    );
}
```

---

## Estimated Effort (Revised)

| Phase | Tasks | Effort | Risk |
|-------|-------|--------|------|
| Phase 1 | A, B, 1, 2 | 2-3 hr | Low — bug fixes, no behavior change |
| Phase 2 | 6, 10 | 1 hr | Low — safety fixes |
| Phase 3 | 3, 5, 7 | 4-5 hr | Medium — regression testing needed |
| Phase 4 | 4, 8, 9 | 3-4 hr | Medium — behavior change |

---

## Agent Execution Protocol

### Testing requirements (run after every task/phase before committing)

```bash
./vendor/bin/pest          # all PHP tests must pass — fix any failures before proceeding
./vendor/bin/phpstan       # zero new warnings — resolve before committing
npm run test               # JS tests must pass
npm run lint               # no lint errors
```

### Commit strategy

**Phase 1 — commit per task** (each P0 fix is an independent revert point):

| Task | Commit message |
|------|----------------|
| A | `fix(ai): add missing StreamingHttpClient import in OpenAIProvider and fix buildCurlHeaders for numeric-keyed headers` |
| B | `fix(ai): move SSE output inside StreamedResponse callback and fix Form Request usage in generateStream` |
| 1 | `fix(ai): add streamToBuffer() to AIProviderInterface` |
| 2 | `fix(ai): replace static parseChunk() state with instance properties across all three providers` |

**Phases 2–4 — commit per phase** (each phase is a coherent, deployable unit):

| Phase | Commit message |
|-------|----------------|
| 2 | `fix(ai): atomic default swap in AIProviderController and parameterize scopeForDifficultyLevel` |
| 3 | `refactor(ai): extract CourseOutlineService, fix getTaskProvider, split StudyNoteController` |
| 4 | `feat(ai): extract SSE to StudyNoteStreamResponse, add manage-ai-settings gate, extract difficulty scopes` |

### If a test fails after a task

1. Do not commit
2. Diagnose root cause — do not bypass the test
3. Fix the issue within the current task scope
4. Re-run the full test suite before trying the commit again
5. If the fix requires touching a file outside the current task's scope, note it and include it in the same commit with a clear explanation

---

## Test Plan (per phase)

### Phase 1 verification
- `./vendor/bin/pest && ./vendor/bin/phpstan && npm run test`
- Manual: Trigger OpenAI streaming generation — confirm no fatal error and SSE events arrive in the browser
- Manual: Trigger two consecutive Anthropic streaming generations — confirm second result is not prefixed with first result's content
- Manual: Open browser devtools → Network tab → verify SSE `event: result` frame is received (not just the keep-alive)

### Phase 2 verification
- `./vendor/bin/pest && ./vendor/bin/phpstan`
- Manual: Submit two concurrent AI provider upserts with `is_default=true` — verify exactly one default remains
- Security: Send `difficulty_levels` filter with value `foo'; SELECT 1; --` — verify 400 or safe empty result, no SQL error in logs

### Phase 3 verification
- `./vendor/bin/pest && ./vendor/bin/phpstan && npm run test`
- Manual: Admin workspace — verify course outline tree renders identically to before refactor
- Manual: Learner study notes index — verify course outline tree renders identically to before refactor
- Manual: Navigate between admin study note generation routes — verify no broken route names

### Phase 4 verification
- `./vendor/bin/pest && ./vendor/bin/phpstan && npm run test`
- Manual: Generate a study note end-to-end via the SSE path — verify streaming events still arrive in browser after extraction to response class
- Manual: Log in as an admin without `manage-ai-settings` permission — verify AI providers page/actions are blocked
- Manual: Log in as super-admin — verify AI providers page still works
