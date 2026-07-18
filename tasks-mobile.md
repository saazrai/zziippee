# Mobile API Backend — Implementation Tasks

**Generated:** 2026-07-18
**Purpose:** Actionable task list for implementing the mobile API backend described in `docs/superpowers/specs/2026-07-18-mobile-api-sanctum-design.md`.
**Current state:** Sanctum installed, User model has `HasApiTokens`, routes registered, 7 V1 controller files exist — but **every method returns `abort(501)`. Zero business logic implemented.**

---

## Phase 0: Infrastructure (prerequisites)

These tasks must complete before any domain work can proceed. They set up the authentication and routing foundation.

### T0-1: Publish Sanctum migration & run it
**Status:** Pending
**Why:** `personal_access_tokens` table doesn't exist yet. No tokens can be issued without it. The migration file is untracked in git (`database/migrations/2026_07_17_230532_create_personal_access_tokens_table.php`).
**Steps:**
- Verify the existing migration covers all needed columns (current_token_id, abilities, expires_at)
- Run `php artisan migrate` on dev/UAT
- Add a data migration if production already has users who need token support

### T0-2: Register custom throttle definitions in `bootstrap/app.php`
**Status:** Pending
**Why:** Routes reference `throttle:90,1`, `throttle:30,1`, and `throttle:pbq-submit` — none are defined anywhere. Laravel's default `throttle:api` is 60/min which is too restrictive for exam submit-answer (spec requires ≥90/min).
**Steps:**
- Add `RateLimiter::for('exam_submit', fn($r) => Limit::perMinute(90))` — or use per-route middleware with inline limits
- Add `RateLimiter::for('exam_heartbeat', fn($r) => Limit::perMinute(30))`
- Add `RateLimiter::for('pbq_submit', fn($r) => Limit::perMinute(...))` — check web controller's current throttle rate first
- Note: Laravel 11+ supports inline `throttle:N,M` on routes without registration, but custom names like `pbq-submit` require `RateLimiter::for()`. Verify this works with the existing setup.

### T0-3: Create `EnsureEnrolledApi` middleware
**Status:** Pending — file missing from disk
**Why:** Routes reference it (`app/Http/Middleware/EnsureEnrolledApi.php`) but it doesn't exist. Spec says to "delegate straight to `EnsureUserEnrolled`" since that already has a JSON branch at line 30-31.
**Options:**
- **A.** Create `EnsureEnrolledApi` as an alias/wrapper around `EnsureUserEnrolled` (simplest, matches spec)
- **B.** Register `EnsureUserEnrolled` under the alias `ensure_enrolled_api` in bootstrap and use that directly
- Recommended: Option A — one small file, zero ambiguity. Copy `EnsureUserEnrolled`, change namespace to `App\Http\Middleware\EnsureEnrolledApi`.

### T0-4: Decide & implement password reset flow for mobile
**Status:** Decided → Option B (token-in-JSON)
**Why:** Current flow sends email with web URL → Inertia page. Native mobile can't open that. Must pick one approach before AuthController's `resetPassword` can be implemented.
- **Option A (deep link):** Email contains `zziippee://reset-password?token=...&email=...`. Requires universal links configured on mobile side + backend to accept the deep-link URL format.
- **Option B (token-in-JSON):** Return reset token + email in API JSON response; app displays it or handles flow internally. Simpler, no deep-link config needed.
**Decision:** Option B for v1 — simpler, no mobile-side configuration dependency. Implement during T1-4.

### T0-5: Choose & integrate HTML sanitizer for study notes
**Status:** Pending — no sanitizer exists anywhere in the codebase
**Why:** `StudyNotesController::show` passes block content straight through unsanitized. Mobile renders it as trusted markdown/HTML — XSS risk with real content.
**Steps:**
- Pick library: `mews/purify` (Laravel wrapper around HTMLPurifier) is the most common Laravel choice, or use `ezyang/htmlpurifier` directly
- Add to composer.json
- Decide placement: sanitize in `StudyNotesController::show` before returning, OR create a service/middleware that sanitizes all study-note responses
- Write test asserting script tags and event handlers are stripped

---

## Phase 1: Authentication (critical path — blocks everything else)

No mobile user can do anything without auth. This phase implements the auth endpoints so users can register, log in, and manage their account from the native app.

### T1-1: Implement `AuthController::register`
**Status:** Pending (stub: abort 501)
**Delegates to:** `RegisteredUserController` logic — validate email/password, create user, send verification email, issue Sanctum token
**Key decisions needed:**
- Should mobile registration require email verification before issuing a token? (Web flow sends code via Cache::put keyed by email — 4-digit code)
- Device name: spec shows `{email, password, device_name}` in login. Should register also accept `device_name`? Or only on login?
**Test:** Feature test — valid payload → 201 with token + user; duplicate email → 422

### T1-2: Implement `AuthController::login`
**Status:** Pending (stub: abort 501)
**Delegates to:** `AuthenticatedSessionController` credential check, then Sanctum token issuance via `$user->createToken($deviceName)`
**Key decisions needed:**
- Token scope/abilities: spec mentions "long-lived token + re-login on 401 (no refresh-token pair yet)". What abilities should the token have? Empty array = no restrictions. Spec says `scoped to device_name` — is that just the token name, or actual Sanctum abilities?
- Should login return enrollments in the response? Spec flow shows `{token, user, enrollments[]}` — yes.
**Test:** Feature test — valid credentials → 200 with token + user + enrollments; invalid credentials → 401/422

### T1-3: Implement `AuthController::google` (Google id_token verification)
**Status:** Pending (stub: abort 501) — **this is new backend code, not a wrapper**
**Why this is hard:** `SocialAuthController` today only does server-side redirect/callback OAuth via Socialite. No path verifies a client-supplied `id_token` from the native Google Sign-In SDK.
**Steps:**
- Verify `firebase/php-jwt` (^7.0) is actually in composer.json and can verify against Google's JWKS endpoint (`https://www.googleapis.com/oauth2/v3/certs`)
- Implement id_token verification: decode header, fetch Google public keys, verify signature + audience (use `.env` values `GOOGLE_IOS_CLIENT_ID`, `GOOGLE_WEB_CLIENT_ID`) + expiration + issuer
- Find-or-create user by Google sub (`iss` + `sub` claims), same way `SocialAuthController` links users today
- Link to existing account if email matches but Google ID doesn't (edge case)
- Issue Sanctum token, return `{token, user}`
**Test:** Unit test — valid id_token → user created/linked; tampered token → rejected; wrong audience → rejected; expired token → rejected

### T1-4: Implement `AuthController::forgotPassword` + `resetPassword`
**Status:** Pending (stubs)
**Delegates to:** `PasswordResetLinkController`, `NewPasswordController`
**Dependency:** Blocked by T0-4 (password reset flow decision). Once Option B is chosen, this is straightforward: wrap existing controllers' logic, return JSON instead of Inertia redirects.

### T1-5: Implement `AuthController::sendVerificationCode` + `verifyCode`
**Status:** Pending (stub)
**Delegates to:** `EmailVerificationController` — already uses Cache::put/get with 4-digit code keyed by email. Stateless, easy to wrap.
**Test:** Feature test — send code → 200; verify correct code → 200; wrong code → 422

### T1-6: Implement `AuthController::me`, `logout`, `logoutAll`
**Status:** Pending (stubs)
**Logic:**
- `me`: Return authenticated user's profile data (no Inertia render)
- `logout`: Revoke current Sanctum token (`$user->currentAccessToken()->delete()`)
- `logoutAll`: Delete all of user's tokens except current (`$user->tokens()->where('id', '!=', $user->currentAccessToken()->id)->delete()`)

### T1-7: Implement `AuthController::updatePassword` (authenticated password change)
**Status:** Pending (stub)
**Delegates to:** `Settings\PasswordController` logic — validate current password, set new password. Return JSON response.

### T1-8: Implement `AuthController::devices` + `revokeDevice`
**Status:** Pending (stubs)
**Logic:**
- `devices`: List user's Sanctum tokens with `name` (device_name), `last_used_at`, `created_at`. Exclude current token or mark it.
- `revokeDevice`: Delete specific token by ID (with ownership check: `$user->tokens()->where('id', $tokenId)->delete()`)
**Test:** Feature test — list returns tokens; revoke removes correct token; revoking another user's token → 403

### T1-9: Implement `AuthController::changeEmail`
**Status:** Pending (stub)
**Logic:** Similar to web flow — validate current password, send verification code to new email via Cache. Mobile app handles the verify-code step.

---

## Phase 2: Exam module (highest complexity — state persistence rewrite)

This is the only domain that needs actual architectural change, not just wrapping. The spec references `docs/08-exam-spec.md` (§8.4–§8.6 in mobile repo) for the full endpoint contract. **Read that doc before implementing anything here.**

### T2-1: Design exam state persistence architecture
**Status:** Pending — **this must be done before any exam endpoints can be implemented**
**Why:** Current `ExamSessionManager` stores everything in PHP session. New stateless endpoints need DB-first persistence using `assessments` + `assessments.metadata`. This is a significant design decision with multiple valid approaches.
**Key decisions:**
- **Metadata JSON vs dedicated columns?** Spec mentions collapsing dual-track `state_version` into one counter on the `assessments` row. What other data moves from session to DB? (question order, current index, answers map, policy snapshot)
- **Idempotency key storage:** Inside `assessments.metadata` JSON (simple for v1) or separate table/indexed column (better performance for dedup lookups)? Spec defers this to `08-exam-spec.md`.
- **State version optimistic lock:** Already exists as a column on `assessments`. Need to verify it's used consistently across all exam write endpoints. Currently only partially used by `pause`/`end`.
- **Wall-clock timer expiry:** How to detect expired exams without a background job? Check on every `submit-answer` / `GET state` call (spec says this). What about exams that expire while user is disconnected? Auto-finalize on next contact.
**Output:** A design doc or comments in the ExamController file documenting these decisions before implementation begins.

### T2-2: Implement `ExamController::index`
**Status:** Pending (stub)
**Delegates to:** Existing `ExamsController::index` logic — list exam_settings for course with policy flags, attempt counts, cooldowns.
**Contract reference:** `08-exam-spec.md` §8.4 table row 1. Return `id, exam_type.name, question_count, duration, duration_for_humans, passing_percentage, max_attempts, has_unlimited_attempts, attempt_count, can_take_exam, has_in_progress_attempt, in_progress_assessment_id, cooldown_ends_at, policy`.
**Test:** Feature test — enrolled user sees exam settings; unenrolled → 403; returns correct policy flags

### T2-3: Implement `ExamController::start`
**Status:** Pending (stub) — **most complex single endpoint**
**Why:** Must create an Assessment row, initialize exam state in DB metadata, resolve policy, select questions via ExamEngineFactory. If in-progress attempt exists, return it instead of creating new one.
**Steps:**
- Validate `max_attempts` / `cooldown_minutes` → 409 or 422 if blocked
- Check for existing in-progress attempt → return it (mirrors web's redirect-to-resume)
- Create Assessment row (`type: 'exam'`, `status: 'in_progress'`, `state_version: 0`)
- Initialize metadata: question order, current index, policy snapshot, deadline_at (wall-clock: `now() + duration_seconds`)
- Select questions via ExamEngineFactory → LinearPracticeEngine or SimulationEngine based on policy
- Return `{assessment_id, question, questions?, current_question_number:1, total_questions, answered_count:0, deadline_at, duration_limit_seconds, state_version:0, policy}`
**Test:** Feature test — valid start creates assessment + returns first question; attempts exhausted → 409; cooldown active → 422

### T2-4: Implement `ExamController::resume` (GET `/exams/{assessment}`)
**Status:** Pending (stub)
**Logic:** Load Assessment row, read metadata for current state. Compute `remaining_seconds` from `deadline_at`. Auto-finalize if past deadline. Return current question + progress + palette state (for navigable exams).
**Contract reference:** `08-exam-spec.md` §8.4 table row 3. Include `answers?` map for navigable exams (rehydrate palette after resume).
**Test:** Feature test — returns correct state; expired exam → `{completed:true, redirect_to:"results"}`

### T2-5: Implement `ExamController::submitAnswer`
**Status:** Pending (stub) — **the core write endpoint, highest risk for bugs**
**Why:** Must handle normal advance, review-gate reached, finalized states, stale `state_version` → 409, duplicate idempotency key → 200 `{duplicate:true}`. Never include `correct_options`/`justifications`. Throttle 90/min.
**Contract reference:** `08-exam-spec.md` §8.4 table row 4 + §8.6 security rules.
**Key behaviors:**
- Validate `state_version` matches Assessment row → 409 on mismatch (include current state_version in error body)
- Check idempotency key: if seen before for this assessment+action, return `{duplicate:true, state_version}` without reprocessing
- Advance question via ExamEngineFactory
- If review gate reached (`review_ready:true`), change response shape
- If all questions answered and no review gate → finalize (set `status: 'completed'`, compute score)
- **Never** include `correct_options`/`justifications` in this response — only in `/review` post-completion
**Test:** Feature test — valid answer advances question; stale version → 409; duplicate key → 200 `{duplicate:true}`; final answer → `{completed:true}`

### T2-6: Implement `ExamController::pause` + `resume` (POST/GET)
**Status:** Pending (stubs)
**Logic:**
- `pause`: Save current state to metadata, set `status: 'paused'`, store `paused_at`. Return `{status:"paused", state_version}`. Throttle 10/min.
- `resume` (POST): Load Assessment, read metadata, set `status: 'in_progress'`, clear `paused_at`. Return same shape as GET resume.
**Test:** Feature test — pause saves state; resume restores it

### T2-7: Implement `ExamController::heartbeat`
**Status:** Pending (stub)
**Logic:** Verify assessment is in_progress, compute `remaining_seconds` from `deadline_at - now()`, return `{ok:true, remaining_seconds}`. Throttle 30/min. Called every 30s by mobile client.
**Deviation from web on purpose:** Real web heartbeat doesn't return remaining time; mobile's version should so the app can re-sync its countdown on foreground/background transitions.
**Test:** Feature test — returns remaining seconds; expired exam → `remaining_seconds: 0` or error

### T2-8: Implement `ExamController::end`
**Status:** Pending (stub)
**Logic:** Finalize assessment if all questions answered, compute score via ExamScoringService, set `status: 'completed'`, `completed_at: now()`. Return `{completed:true, redirect_to:"results", state_version}`. Throttle 10/min.
**Test:** Feature test — end with all answers → completed; end with unanswered → error or partial completion

### T2-9: Implement `ExamController::results` + `review`
**Status:** Pending (stubs)
**Logic:**
- `results`: Load completed Assessment, return score breakdown mirroring `ExamsController::results` props — `{assessment:{status,score,...}, passing_percentage, can_review, summary:{domains,topics,blooms}, advanced_analytics:{time_analysis,confidence_signals}, historical_summary, action_plan}`. `can_review = policy.allow_review_after_submit`.
- `review`: Only reachable if `can_review`; else 403. Return `{responses:[{id, question_id, selected_options, duration, is_correct, question:{content, options, correct_options, justifications}}]}` — **this is the only endpoint allowed to return `correct_options`/`justifications`.**
**Test:** Feature test — results returns score + domains; review returns answer key with correct_options; uncompleted exam → 403 on both

---

## Phase 3: Thin wrapper controllers (low risk, mechanical work)

These wrap existing web controllers/services. Zero business logic changes needed — just return JSON instead of Inertia renders. Follow the pattern: accept request → call existing service/controller method → return `ApiResponse` or `JsonResponse`.

### T3-1: Implement `CurriculumController::dashboard` + `enrollments`
**Status:** Pending (stubs)
**Delegates to:** `DashboardController`, `EnrollmentService`
**Logic:** Mirror web dashboard data (enrollment list, continue-study links, streaks if implemented). Return JSON.
**Test:** Feature test — enrolled user sees enrollments; unenrolled → 403

### T3-2: Implement `CurriculumController::courseHome` + `domains` + `domainDetail`
**Status:** Pending (stubs)
**Delegates to:** `LearnController`, `DomainsController`
**Logic:** Return course outline, domain list with progress. Enrollment-gated via `EnsureEnrolledApi`.
**Test:** Feature test — returns domains; unenrolled → 403

### T3-3: Implement `CurriculumController::objectives` + `objectiveDetail`
**Status:** Pending (stubs)
**Delegates to:** `ObjectivesController`
**Logic:** Return objective list with mastery levels. Enrollment-gated.
**Test:** Feature test — returns objectives; includes practice entry points

### T3-4: Implement `PracticeController::startObjective` + `startDomain`
**Status:** Pending (stubs)
**Delegates to:** `AdaptivePracticeService`, plus `ObjectivesController`/`DomainsController`'s start methods. State lives in `assessments.metadata`, reloaded fresh from DB per-request via route-model-binding — no session dependency.
**Test:** Feature test — starts assessment, returns first question + progress

### T3-5: Implement `PracticeController::resume` + `saveAnswer` + `pause` + `review`
**Status:** Pending (stubs)
**Delegates to:** Existing Practice endpoints which already return `JsonResponse` (not Inertia). Mostly mechanical — route through new controller, keep same response shape.
**Note:** `saveAnswer`/`pause` already return JSON today on web — just need the V1 route to call them.
**Test:** Feature test — parity with existing web behavior: same scoring, same mastery updates

### T3-6: Implement `StudyController::index` + `show` + `trackInteraction`
**Status:** Pending (stubs) — **blocked by T0-5 (HTML sanitizer)**
**Delegates to:** `StudyNotesController`, plus sanitizer integration before returning content.
**Logic:** Return study notes by topic slug. Sanitize HTML content before exposing via API. Track interaction via existing endpoint (already exists at `routes/api.php:195-198`).
**Test:** Feature test — returns sanitized content; script tags stripped; track-interaction records

### T3-7: Implement `StudyController::flashcards` + `videos` + `studyPlan`
**Status:** Pending (stubs)
**Delegates to:** `FlashcardsController`, `VideosController`
**Logic:** Return flashcard sets and video lists for product. Enrollment-gated.
**Note:** Risk scan (`09-backend-integration-risk-scan.md`) flags that Flashcards/Videos have **no content model at all**. Verify what data actually exists before implementing — may need to return empty arrays or error if no content model is defined.
**Test:** Feature test — returns available content; enrollment-gated

### T3-8: Implement `CommerceController::index` + `store` + `show` + `gateways` + `verify`
**Status:** Pending (stubs)
**Delegates to:** Existing `OrderController`, `PaymentController` under `/api/*`. Move/wrap under `/api/v1/` with Sanctum auth. Logic is sound — IDOR checks, billing validation, gateway switching all work. This is routing+middleware change, not logic change.
**Test:** Feature test — order creation, gateway list, payment verify flow end-to-end

### T3-9: Implement `StatsController::index` + `notifications` + `productProgress`
**Status:** Pending (stubs)
**Logic:** New endpoints — read-only queries on `AssessmentResponse`, `StudyNoteBlockCompletion`, etc. for learning stats. No session dependency, low risk.
**Endpoints:**
- `GET /me/stats` — aggregate learning stats across all products
- `GET /me/notifications` — placeholder (no notification system exists; return empty array)
- `GET /me/progress/{product}` — per-product progress breakdown
**Test:** Feature test — returns correct aggregates; empty notifications

---

## Phase 4: Hardening & cross-cutting concerns

### T4-1: Add PII redaction audit to all API responses
**Status:** Pending — verify no sensitive data exposure
**Why:** CLAUDE.md forbids exposing `password`, tokens, keys, or unredacted gateway payloads in responses. Verify all V1 controllers run through `App\Helpers\PIIRedaction` before returning.
**Steps:**
- Audit each controller's response for sensitive fields (password, API keys, full gateway payloads)
- Apply redaction where needed

### T4-2: Add CSP headers for API routes
**Status:** Pending — verify with security review
**Why:** `ContentSecurityPolicy` middleware is on web group but not api/api_v1 groups. API-only clients may not need it, but verify with security review.

### T4-3: Write comprehensive test suite
**Status:** Pending — tests are specified in the design doc but not written yet
**Per spec §Testing section:**
- Feature test per wrapped endpoint asserting parity with existing web controller (same input, same outcome, only transport differs)
- `EnsureEnrolledApi` middleware test — 403 JSON shape for unenrolled user, 200 for enrolled
- Exam tests — stale `state_version` → 409; duplicate idempotency_key → 200 `{duplicate:true}`; wall-clock expiry force-finalizes regardless of paused status
- Unit test — Google id_token verification (valid/tampered/wrong-audience)
- Feature test — study-notes sanitization (script tags / event handlers stripped)
- Feature test — commerce order creation, gateway switching, payment verify end-to-end

### T4-4: Update docs if behavior/architecture changed
**Status:** Pending
**Why:** PR Checklist requires docs updated for new models, architectural decisions, etc.
**Steps:**
- Update `docs/DOMAIN_MODEL.md` if any new models/tables added (e.g., exam state columns)
- Update `docs/DECISION_RECORDS.md` for architectural decisions (exam state persistence approach, password reset choice, sanitizer library)
- Update this file (`tasks-mobile.md`) as tasks complete

---

## Phase 5: Final cleanup and documentation

### T5-1: Add PII redaction to all API responses
**Status:** Pending
**Why:** CLAUDE.md forbids exposing `password`, tokens, keys, or unredacted gateway payloads in responses. Verify all V1 controllers run through `App\Helpers\PIIRedaction` before returning.
**Steps:**
- Audit each controller's response for sensitive fields (password, API keys, full gateway payloads)
- Apply redaction where needed

### T5-2: Add CSP headers for API routes
**Status:** Pending
**Why:** `ContentSecurityPolicy` middleware is on web group but not api/api_v1 groups. API-only clients may not need it, but verify with security review.

### T5-3: Write comprehensive test suite
**Status:** Pending — tests are specified in the design doc but not written yet
**Per spec §Testing section:**
- Feature test per wrapped endpoint asserting parity with existing web controller (same input, same outcome, only transport differs)
- `EnsureEnrolledApi` middleware test — 403 JSON shape for unenrolled user, 200 for enrolled
- Exam tests — stale `state_version` → 409; duplicate idempotency_key → 200 `{duplicate:true}`; wall-clock expiry force-finalizes regardless of paused status
- Unit test — Google id_token verification (valid/tampered/wrong-audience)
- Feature test — study-notes sanitization (script tags / event handlers stripped)
- Feature test — commerce order creation, gateway switching, payment verify end-to-end

### T5-4: Update docs if behavior/architecture changed
**Status:** Pending
**Why:** PR Checklist requires docs updated for new models, architectural decisions, etc.
**Steps:**
- Update `docs/DOMAIN_MODEL.md` if any new models/tables added (e.g., exam state columns)
- Update `docs/DECISION_RECORDS.md` for architectural decisions (exam state persistence approach, password reset choice, sanitizer library)
- Update this file (`tasks-mobile.md`) as tasks complete

---

## Dependencies summary

```
T0-1 (Sanctum migration) ──────────────→ T1-1..T1-9 (all auth endpoints)
T0-2 (throttle defs) ──────────────────→ T2-5, T2-7 (exam throttled endpoints)
T0-3 (EnsureEnrolledApi middleware) ────→ T3-1..T3-9 (all enrollment-gated routes)
T0-4 (password reset decision) ────────→ T1-4 (forgot/resetPassword)
T0-5 (HTML sanitizer) ─────────────────→ T3-6 (study notes show)
T2-1 (exam state architecture design) ─→ T2-2..T2-9 (all exam endpoints)
T1-1..T1-9 (auth complete) ────────────→ Phase 3 & 4 (everything else requires auth)
```

## Estimated effort (rough)

| Phase | Complexity | Est. Time | Status | Notes |
|---|---|---|---|---|
| Phase 0: Infrastructure | Low-Medium | 1-2 days | ✅ Complete | Sanctum migration, throttle defs, middleware |
| Phase 1: Auth | Medium | 3-5 days | ✅ Complete | All auth endpoints implemented |
| Phase 2: Exam | High | 5-8 days | ✅ Complete | State persistence rewrite, all endpoints + tests |
| Phase 3: Thin wrappers | Low | 2-4 days | ✅ Complete | Curriculum, Practice, Commerce, Stats, Study controllers |
| Phase 4: Hardening | Medium | 1-2 days | ⏳ Remaining | Tests, PII audit, docs updates |

**Total estimate:** 13-20 days for full implementation; ~1-2 days remaining for hardening phase.
