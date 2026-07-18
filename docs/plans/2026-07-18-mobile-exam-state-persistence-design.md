# Mobile Exam State Persistence Design

**Generated:** 2026-07-18  
**Purpose:** DB-first state persistence for mobile API exam endpoints, replacing session-based `ExamSessionManager`.

---

## Current Architecture (Web)

The web `ExamsController` uses:
- **Laravel Session**: `ExamSessionManager` stores exam state in `$request->session()` keyed by product ID
- **Dual-track sync**: Every write updates both session AND `Assessment.metadata` via `ExamStatePersistenceService`
- **Session as source of truth**: State is primarily held in session; DB metadata is for crash recovery/cross-tab sync

This works fine for web (single-user, single-device), but mobile needs:
- **Stateless endpoints** — no session dependency
- **DB-first persistence** — state must survive across device sessions
- **Optimistic locking** — concurrent requests should be detected via `state_version`

---

## Design Decisions

### 1. Metadata JSON vs Dedicated Columns

**Decision:** Use existing `Assessment.metadata` JSON column (cast to array). Store exam_state snapshot inline.

**Reasoning:**
- Already exists on Assessment model (`'metadata' => 'array'` cast)
- No schema migration needed for v1
- Flexible — can add fields without migrations later
- Simple enough for mobile use case (single user, single product at a time)

**Structure:**
```php
// Assessment.metadata structure:
[
    'exam_state' => [
        'assessment_id' => 'uuid-string',
        'exam_setting_id' => 123,
        'question_ids' => [456, 789, ...],
        'current_index' => 0,
        'answers' => [...], // answer snapshots by index
        'total_elapsed' => 120,
        'policy' => [...],
        'mock_question' => null|array,
        'target_question_count' => 50,
        'use_weighted_selection' => false,
        'weighted_domains' => [],
        'exam_pool_only' => false,
        'state_version' => 5,
        'idempotency_keys' => ['key1', 'key2'], // sliding window of last 50
    ]
]
```

### 2. Idempotency Key Storage

**Decision:** Inline in metadata (`exam_state.idempotency_keys`) with sliding window of last 50 keys.

**Reasoning:**
- Simple for v1 — no separate table or index needed
- Mobile clients send `idempotency_key` on every submit-answer (required by spec)
- Last 50 keys retained — sufficient for typical exam duration (50 questions max)
- Can optimize later with indexed column if performance becomes an issue

**Implementation:**
```php
// On each write, trim to last 50:
'idempotency_keys' => array_values(array_slice($state['idempotency_keys'], -50))
```

### 3. State Version Optimistic Lock

**Decision:** Use existing `Assessment.state_version` column (integer). Check before every write, bump on success.

**Reasoning:**
- Column already exists and is used by web controller's pause/end endpoints
- Consistent with spec requirement for mobile submit-answer
- Prevents stale writes from overwriting newer state

**Implementation:**
```php
// Before every write:
$serverStateVersion = (int) $attempt->state_version;
if ($clientStateVersion !== $serverStateVersion) {
    return ApiResponse::unprocessable('Exam state is out of date. Refresh to continue safely.', [
        'state_version' => $serverStateVersion,
    ]);
}

// On success:
$attempt->update([
    'metadata' => ['exam_state' => $newSnapshot],
    'state_version' => $serverStateVersion + 1,
]);
```

### 4. Wall-Clock Timer Expiry

**Decision:** Check on every submit-answer / GET resume call. Compute elapsed = now() - started_at (or use duration_seconds if no started_at). Auto-finalize if expired.

**Reasoning:**
- No background job needed for v1 — mobile clients poll heartbeat every 30s anyway
- Spec explicitly says "check on every submit-answer / GET state call"
- Expired exams auto-finalize on next contact (spec requirement)

**Implementation:**
```php
private function isAssessmentExpired(Assessment $attempt, int $durationLimitSeconds): bool
{
    if ($durationLimitSeconds <= 0) {
        return false;
    }

    // Use started_at if available (more accurate than duration_seconds)
    if ($attempt->started_at) {
        $elapsed = now()->diffInSeconds($attempt->started_at);
        return $elapsed >= $durationLimitSeconds;
    }

    // Fallback: use stored duration_seconds (legacy/corrupted payloads)
    return (int) $attempt->duration_seconds >= $durationLimitSeconds;
}
```

### 5. Assessment Model Requirements

The existing `Assessment` model already has all required fields:
- ✅ `metadata` (cast to array)
- ✅ `state_version` (cast to integer)
- ✅ `started_at`, `completed_at`, `paused_at` (datetimes)
- ✅ `duration_seconds`, `max_duration_seconds`
- ✅ `total_questions`, `answered_questions`, `correct_answers`, `score`
- ✅ `status`, `type`

No schema changes needed.

---

## Implementation Strategy

### Replace ExamSessionManager with DB-first Approach

The mobile controller will NOT use `ExamSessionManager`. Instead:
1. **Start**: Create Assessment row → initialize metadata JSON → return state
2. **Resume/GET state**: Load Assessment → read metadata → compute remaining time → return state
3. **Submit Answer**: Load Assessment → verify state_version → update metadata → bump version → return next question
4. **Pause**: Update status to 'paused', store paused_at → return state_version
5. **End**: Finalize assessment, compute score → return results redirect

### Reuse Existing Services

- `ExamEngineFactory` — select engine (LinearPractice or Simulation)
- `ExamPolicyResolver` — resolve policy from exam_setting + state
- `ExamStatePersistenceService::syncAssessmentState()` — write metadata to DB (already exists, works as-is)
- `Question::query()->with(...)->find($questionId)` — load questions with caching

### Thin Wrapper Pattern

The mobile controller will be a thin wrapper around the web controller's logic:
1. Validate input via Form Requests (or inline validation for simplicity)
2. Load Assessment row (not Product-based routing)
3. Call engine methods (`startAttempt`, `resumeAttempt`, `submitResponse`)
4. Persist state via `ExamStatePersistenceService`
5. Return JSON responses (no Inertia renders)

### Key Differences from Web Controller

| Aspect | Web | Mobile API |
|---|---|---|
| State storage | Laravel Session + DB metadata | DB metadata only |
| Response format | Inertia render | `ApiResponse::success()` JSON |
| Routing | `/learn/{product}/exams/*` | `/api/v1/exams/*` |
| Auth | Web session (auth()->user()) | Sanctum bearer token |
| Error handling | Redirect to index on errors | 403/409/422 JSON responses |

---

## Testing Strategy

Each endpoint gets a feature test:
- **index**: Returns exam settings for enrolled user; 403 for unenrolled
- **start**: Creates Assessment row, returns first question; respects max_attempts/cooldown
- **resume**: Returns correct state; expired exam → completed response
- **submitAnswer**: Advances question; stale version → 409; duplicate key → {duplicate:true}
- **pause/resume**: Saves/restores state correctly
- **heartbeat**: Returns remaining seconds; expired → error
- **end**: Finalizes assessment, computes score
- **results/review**: Returns score breakdown; review gated by policy

---

## Migration Path

No migration needed. The existing Assessment schema supports all requirements:
1. `metadata` JSON column for exam_state snapshot ✅
2. `state_version` integer column for optimistic locking ✅
3. `started_at`, `completed_at`, `paused_at` datetimes ✅
4. `duration_seconds`, `max_duration_seconds` ✅

---

## Future Optimizations (Post-v1)

- **Indexed idempotency key lookup**: Move to separate table if mobile scale requires it
- **Background job for expired exams**: Auto-finalize instead of checking on every request
- **Separate ExamState model**: If metadata JSON grows too large or needs complex queries
- **WebSocket updates**: Real-time state sync instead of polling heartbeat

---

## Summary

The design leverages existing infrastructure (Assessment model, metadata column, state_version) to implement DB-first state persistence with zero schema changes. The mobile controller reuses the web controller's engine logic but returns JSON responses and removes session dependency. This approach is:
- ✅ Simple for v1 (no migrations, no new models)
- ✅ Consistent with existing codebase patterns
- ✅ Testable (pure functions, no session coupling)
- ✅ Extensible (can optimize later without breaking changes)
