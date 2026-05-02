---
name: exam-module-comprehensive-review
overview: Comprehensive, certification-aligned review of the exam module with critical validation of prior observations, current implementation status, and the consolidated hardening backlog.
todos:
  - id: p0-secure-exam-state
    content: Harden exam state integrity (remove answer-key leakage, add idempotency/versioning, and throttle mutation endpoints).
    status: completed
  - id: p0-fix-critical-exam-frontend-bugs
    content: Fix critical runtime defects in exam UX flow and submission wiring.
    status: completed
  - id: p0-server-authoritative-duration
    content: Make pause/end timing server-authoritative and resilient to client drift and invalid values.
    status: completed
  - id: p1-scoring-psychometrics
    content: Implement true scaled scoring/equating model (CAT adaptive runtime explicitly deferred to future phase).
    status: pending
  - id: p1-audit-telemetry
    content: Add integrity event telemetry and anomaly logging for forensic support.
    status: completed
  - id: p1-bloom-analytics
    content: Add Bloom-level learner analytics and reporting.
    status: completed
  - id: p1-exam-route-throttles
    content: Add differentiated throttles for submit-answer, pause, end, and heartbeat endpoints.
    status: completed
  - id: p2-ux-certification-hardening
    content: Align review/end-exam UX with certification-like constraints.
    status: completed
  - id: p2-analytics-evolution
    content: Expand instructor analytics into dedicated trends/cohort analysis and remediation workflows.
    status: pending
  - id: p2-session-heartbeat
    content: Add heartbeat sync for long sessions and crash-gap reduction.
    status: completed
  - id: hardening-perf-question-selection
    content: Replace inRandomOrder() in ExamQuestionSelectionService with batched fetch + PHP shuffle.
    status: pending
  - id: hardening-perf-aggregation
    content: Collapse per-submission aggregation queries in LinearPracticeEngine and recompute final score at finalize.
    status: pending
  - id: hardening-perf-eager-loading
    content: Add deep eager loading in ExamsController results() and buildHistoricalSummary() to remove N+1.
    status: pending
  - id: hardening-tests-services
    content: Add targeted unit tests for ExamScoringService, ExamStateGuardService, and ExamPolicyResolver.
    status: pending
  - id: hardening-tests-features
    content: Add feature tests for stale state_version (409), duplicate idempotency, in-progress resume redirect, and show_results=false.
    status: pending
  - id: hardening-ux-timer-reconciliation
    content: Use Date.now() delta in QuizTimer.vue to mitigate setInterval drift.
    status: pending
  - id: hardening-ux-focus-management
    content: Add focus management to exam modals and the question navigator drawer.
    status: pending
  - id: hardening-ux-aria
    content: Add ARIA labels to Report.vue progress bars and score ring; aria-live on timer.
    status: pending
  - id: hardening-ux-submit-loading
    content: Add submit button loading state during async submission in Exam.vue.
    status: pending
  - id: hardening-ux-mobile
    content: Fix mobile responsiveness issues in Exam.vue (timer width, progress bar, scroll, footer).
    status: pending
  - id: hardening-copy-index
    content: Fix misleading exam guidelines copy in Index.vue (timer pause, supported question types).
    status: pending
  - id: hardening-ux-empty-states
    content: Make Report.vue empty states actionable with links to study materials.
    status: pending
isProject: false
---

# Exam Module Comprehensive Review

## Critical Review of Observations (Updated 2026-05-01)

This document is the single source of truth for the exam module review. It separates findings into:

- **Completed** — implemented and verified
- **Pending** — valid gaps that still need work
- **Active Hardening Backlog** — actionable, right-sized items consolidated from the prior hardening plan
- **Removed/Deferred from prior hardening plan** — items dropped with rationale
- **Ignore/Defer** — duplicate, outdated, or future-phase items

---

## Completed (Implemented)

### Security and Integrity

- Removed active exam answer-key leakage (`correct_options` no longer returned in live question payloads).
- Added route throttling for high-risk mutation endpoints:
  - `submit-answer` (90/min)
  - `pause` and `end` (10/min)
  - `heartbeat` (30/min)
- Added optimistic state-version checks with conflict (`409`) handling.
- Added idempotency key validation and duplicate handling.
- Added exam integrity telemetry to `security` channel.

### Runtime Reliability and State Flow

- Added heartbeat endpoint and client heartbeat loop (30s) for elapsed-time sync.
- Added schema-aware handling for `state_version` writes so runtime remains stable during migration mismatch windows.
- Fixed `/submit-answer` legacy payload path (`submitAndFinish`) to include `state_version` and `idempotency_key`.
- Fixed server duration persistence failures by enforcing non-negative integer authoritative elapsed seconds before writes.

### Architecture Refactor

- Introduced modular runtime architecture:
  - `ExamEngineInterface`
  - `LinearPracticeEngine`
  - `SimulationEngine`
  - `CatAdaptiveEngine` (gated scaffold, deferred)
  - `ExamEngineFactory`
  - `ExamState` DTO
  - `ExamSessionManager`
  - `ExamQuestionSelectionService`
  - `ExamStatePersistenceService`
  - `ExamStateGuardService`
  - `ExamScoringService`
- Controller now orchestrates instead of owning core runtime logic.
- `start()` is engine-driven through factory resolution.

### UX and Exam-Flow Hardening

- Fixed `Exam.vue` defects:
  - missing `showConfirm` import
  - inactivity dialog tautology
  - multi-select `canSubmit` behavior
- Updated Type1 multi-select inference to rely on non-sensitive metadata (`expected_selection_count` / count fields), not `correct_options`.
- `End Review` now appears only when appropriate:
  - after submit/skip gate on last active unanswered question, or
  - immediately once all questions are answered.
- After `End Review`, answer interactions are locked (including last question).
- `End Exam` remains visible after `End Review` regardless of current question position.

### Analytics and Reporting

- Added Bloom-level learner analytics and report rendering.
- Added advanced learner analytics (correct/incorrect time signals + confidence proxies).
- Added admin cohort exam summary metrics and domain weakness reporting.
- Fixed admin pass-rate logic to use exam-specific `passing_percentage` instead of hardcoded threshold.

---

## Pending (Strategic Gaps)

These remain valid backlog items beyond the active hardening pass below.

1. **True scaled scoring/equating (high)**
   - `ExamScoringService.summarizeAttempt()` still uses identity mapping for `scaledScore`.
   - Needs defensible psychometric mapping and validation.

2. **Finalize-time score recomputation (critical)**
   - Finalization must recompute authoritative counters from persisted responses to eliminate drift.
   - Tracked together with the per-submission aggregation collapse in the active backlog below.

3. **Transaction boundaries in submit path (high)**
   - `LinearPracticeEngine::submitResponse()` should wrap `AssessmentResponse::updateOrCreate` and the `Assessment::update` counter write in `DB::transaction()`.

4. **Concurrent submission locking (medium)**
   - Add row-level (`lockForUpdate`) or distributed lock keyed by `assessment_id` to prevent multi-tab last-write-wins anomalies.

5. **Atomic heartbeat duration update (medium)**
   - Replace `max($current, $elapsed)` read-modify-write with an atomic `UPDATE ... SET duration_seconds = GREATEST(duration_seconds, ?)` to avoid race overwrites.

6. **Instructor-grade analytics expansion (medium)**
   - Current admin dashboard is summary-level only; trend filters and cohort drilldowns remain pending.

7. **Proctoring and anti-cheat controls (medium)**
   - `visibilitychange`, clipboard/paste prevention, fullscreen lock, and stronger anti-abuse signals remain strategic work.

8. **Question snapshot hash in responses (medium)**
   - Persist question-content hash on `AssessmentResponse` at answer time for audit/dispute integrity.

9. **PBQ API path consolidation (medium)**
   - `/api/pbqs/{id}/submit` and `/api/pbq-sessions/{id}/submit` paths still coexist with different lifecycle semantics.

---

## Active Hardening Backlog

Right-sized, actionable items consolidated from the prior `exam-module-hardening-plan.md`. Each item links to source code and includes a focused scope.

### Performance

- **Replace `inRandomOrder()` with batched selection**
  - `app/Services/ExamQuestionSelectionService.php` (lines 127, 145, 159).
  - Fetch candidate IDs in a single query, shuffle in PHP, slice to quota.
  - Skip the proposed `sort_order` migration as premature.
  - Effort: ~2h.

- **Collapse per-submission aggregation queries**
  - `app/Exam/Engines/LinearPracticeEngine.php` (lines 213-220).
   - Replace 3 separate `count`/`sum` queries with 1 aggregate query.
   - Effort: ~1h.

- **Finalize-time score recomputation**
   - `app/Exam/Engines/LinearPracticeEngine.php` (`finalize()` method, lines 355-374).
   - Currently only updates `status`, `completed_at`, `duration`, `state_version`.
   - Must recompute `score`, `correct_answers`, `answered_questions` from `AssessmentResponse` records to eliminate drift from per-submission counter bugs.
   - Combine with aggregation collapse: per-submission counters become an optimization, finalize recomputation is the source of truth.
   - Effort: ~1h.

- **Add deep eager loading for results**
  - `app/Http/Controllers/Learn/ExamsController.php` (`results()`, `buildHistoricalSummary()`).
  - Eager load `assessmentResponses.questionable.{type,difficulty,bloom,topics.domain,topics.objective}` to remove the N+1 storm in report rendering.
  - Effort: ~30m.

### Tests

- **Targeted unit tests for highest-value services**
  - `tests/Unit/Services/ExamScoringServiceTest.php` — exact match, partial credit, penalty enabled/disabled, empty selections, `summarizeAttempt` boundaries.
  - `tests/Unit/Services/ExamStateGuardServiceTest.php` — 50-key cap, duplicate detection, version bump.
  - `tests/Unit/Services/ExamPolicyResolverTest.php` — empty config, nested overrides, `resolveFromState` with null setting.
  - Defer `ExamStateTest` round-trip and `ExamQuestionSelectionServiceTest` to a follow-up unless behavior changes.
  - Effort: ~3-4h.

- **Targeted feature tests**
  - Stale `state_version` returns `409` on submit/pause/end.
  - Duplicate idempotency key returns `duplicate: true`.
  - `start()` with an in-progress assessment redirects to resume.
  - `results()` with `show_results=false` redirects appropriately.
  - Effort: ~2-3h.

### UX and Accessibility

- **Timer wall-clock reconciliation**
  - `resources/js/components/QuizTimer.vue` (lines 260-290).
  - Use `Date.now()` delta on each tick instead of pure increment to mitigate `setInterval` drift in throttled tabs.
  - Skip `prefers-reduced-motion` work in this pass.
  - Effort: ~1-2h.

- **Focus management for modals and drawers**
  - `resources/js/pages/learn/exams/Exam.vue` (question navigator drawer, time-up modal, end-review modal).
  - Apply a small focus-trap helper or composable; auto-focus first interactive element on open; restore focus on close.
  - Effort: ~2h.

- **ARIA on report visuals and timer**
  - `resources/js/pages/learn/exams/Report.vue` — add `role="progressbar"` with `aria-valuenow/min/max` and `aria-label` to domain progress bars and score ring.
  - `resources/js/components/QuizTimer.vue` — add `aria-live="polite"` on the timer display.
  - Skip data-table fallback for the line chart in this pass.
  - Effort: ~2h.

- **Submit button loading state**
  - `resources/js/pages/learn/exams/Exam.vue` `submitAnswer` flow.
  - Add `isSubmitting` state, disable Next during in-flight request, show a small spinner, debounce rapid clicks.
  - Effort: ~1h.

- **Mobile responsiveness fixes**
  - `resources/js/pages/learn/exams/Exam.vue` — responsive timer width, progress bar container, question card scroll containment, fixed footer spacing.
  - Effort: ~1h.

### Copy Fixes

- **Index.vue exam guidelines**
  - `resources/js/pages/learn/exams/Index.vue` line 139: remove or correct the "timer pauses if you close the browser" claim (timer persists via heartbeat + localStorage).
  - Update guideline that "all questions are multiple choice with one correct answer" to reflect supported question types (Type1-Type7).
  - Effort: ~15m.

- **Report.vue empty states**
  - `resources/js/pages/learn/exams/Report.vue` — make empty states actionable ("Take the exam to see domain-level feedback") and link to relevant study materials when domains are flagged weak.
  - Effort: ~30m.

---

## Removed/Deferred from Prior Hardening Plan

The following items from `docs/plans/exam-module-hardening-plan.md` are intentionally dropped from the active backlog. Each rationale is one line.

- **2.6 Add throttle middleware to exam endpoints** -> already implemented in `routes/web.php` lines 282-293 with stricter limits than proposed (90/10/10/30 per minute).
- **2.5 Add auto-submit countdown before time-up** -> inactivity warning already exists at `Exam.vue` line 1170; time-up countdown is not needed at current scope.
- **3.1 Memoize `Schema::hasColumn()` calls** -> the correct fix is to remove the schema-aware fallback once the migration is applied, not to cache it.
- **3.3 Make `syncAssessmentState` conditional on actual changes** -> writes are small, infrequent, and bounded; diffing adds complexity without measurable benefit at current scale.
- **4.1 Add cache invalidation for question content** -> no current evidence of a stale-content bug; deferred until reproduced.
- **4.2 Add server-side session loss recovery** -> already covered by `ExamStatePersistenceService` writing snapshots to `assessments.metadata` plus the existing `resume()` flow.
- **4.3 Add heartbeat visibility change detection** -> heartbeat is cheap (30s) and browsers throttle hidden tabs naturally; no measurable benefit.
- **1.1 Add `sort_order` migration for pre-shuffled selection** -> premature optimization; PHP shuffle of candidate IDs is sufficient.
- **2.1 Add `prefers-reduced-motion` support for timer animations** -> out of scope for the timer-drift fix; can be revisited as a separate accessibility pass.

---

## Ignore / Defer

These observations are intentionally postponed or are not active gaps.

1. **CAT runtime implementation** -> **Deferred by decision**
   - `CatAdaptiveEngine` remains intentionally scaffolded/gated. Full adaptive/IRT implementation is planned for a future phase and is excluded from current delivery scope.

2. **"No server-authoritative timer exists"** -> **Outdated**
   - Server-authoritative duration is implemented for `pause`/`end`/`heartbeat` persistence. Real-time server push (WebSocket/SSE) remains a future enhancement, not a baseline gap.

3. **Duplicate Bloom balancing entries (G-11 and G-16)** -> **Duplicate**
   - Consolidated into a single backlog item for Bloom-stratified selection (under Pending strategic gaps).

4. **`useExamTimer` composable parity (low)** -> **Defer**
   - Code-quality preference, not a production blocker.

5. **Idempotency duplicate must return 429 (low)** -> **Defer**
   - `200 duplicate` is acceptable idempotent semantics; response-body consistency improvement is a polish item.

6. **SimulationEngine "bug" in all cases** -> **Conditional, not universal**
   - Valid only when policy expects review in a simulation-like mode; tracked as policy/factory alignment work, not a blanket critical defect.

---

## Status Summary

### Completed

- Core architecture refactor to engines/services/DTO/session manager
- Exam state integrity hardening (versioning, idempotency, throttles, telemetry)
- Critical exam UX fixes and review/end flow corrections
- Heartbeat + server-authoritative duration persistence hardening
- Learner and admin analytics baseline improvements

### Active Hardening Backlog (consolidated)

- Performance: question selection, aggregation collapse, finalize-time recomputation, eager loading
- Tests: ExamScoringService / ExamStateGuardService / ExamPolicyResolver units; targeted feature tests
- UX/A11y: timer reconciliation, focus management, ARIA, submit loading state, mobile fixes
- Copy: Index.vue exam guidelines and Report.vue empty states

### Strategic Pending

- True scaled scoring/equating
- Finalize-time score recomputation
- Submit transaction + concurrent locking
- Atomic heartbeat update
- Instructor analytics expansion and proctoring controls
- Question hash in `AssessmentResponse`
- PBQ API consolidation

### Ignore/Defer

- CAT adaptive runtime (future phase by decision)
- Outdated/already-solved items
- Duplicate backlog entries
- Low-priority stylistic refactors and optional protocol semantics
