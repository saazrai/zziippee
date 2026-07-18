# Mobile API (Sanctum) — Design Spec

**Date:** 2026-07-18
**Status:** Proposed

## Overview

**Update (2026-07-18, later same day):** four more spec docs were written
after this one, each a deeper per-domain pass than the risk-scan below —
**read them before implementing, not just this doc.** Two contain findings
that change scope, not just detail:
- `/Users/saaz/Projects/mobile/docs/12-practice-spec.md` §12.1 — Practice has
  its own answer-key leak (`ObjectivesController::quiz()`/`saveAnswer()`
  include `correct_options`/`justifications` in the *current* question
  payload, before the learner answers). This needs a real fix, same
  category as Exam's original session-state issue, and isn't mentioned
  anywhere below.
- `/Users/saaz/Projects/mobile/docs/13-study-content-spec.md` §13.1 —
  Flashcards and Videos have **no backend content model at all** (no
  `Flashcard`/`Video` migration exists) — this is net-new feature work, not
  API-wrapping, and §3.6 below understates it.
- `/Users/saaz/Projects/mobile/docs/10-auth-account-spec.md` and
  `/Users/saaz/Projects/mobile/docs/11-home-courses-progress-spec.md` have
  the exact request/response shapes and field-level corrections for Auth,
  Account, Dashboard, Enrollments, and Curriculum that this doc's §3.1/§3.2
  only sketch — including a real correction to how enrollment access is
  actually gated (`Order`/`OrderItem` paid status, not `Enrollment.status`).

The native React Native mobile app (`zziippee-mobile`, separate repo) needs a
stateless, bearer-token JSON API. Today there is no Sanctum, no `/api/v1`,
and no mobile-facing API namespace at all — every existing route is
Inertia-rendered with session-cookie + CSRF auth.

This spec was originally written after two verification passes against this
codebase (not assumptions) from the mobile repo:
- `/Users/saaz/Projects/mobile/docs/08-exam-spec.md` — deep dive that found
  Exam's live-attempt state lives in the PHP session (`ExamSessionManager`),
  not a DB row.
- `/Users/saaz/Projects/mobile/docs/09-backend-integration-risk-scan.md` —
  risk-scan of every other domain (Auth, Dashboard, Enrollments, Curriculum,
  Adaptive Practice, Study content) specifically hunting for the same kind of
  landmine. None found — those domains are DB-state-backed and can be wrapped
  without touching business logic. **This risk-scan only checked for
  session-state issues** — it's not a complete picture; see the four docs
  listed above for what it missed.

**Key finding driving this spec's shape:** most of the mobile API is a thin
JSON wrapper over existing services — new controllers, zero duplicated logic.
Exam is the one domain that needs an actual state-persistence change before
it can be wrapped at all.

## Architecture

### New: Sanctum installation

- `composer require laravel/sanctum`
- `HasApiTokens` trait on `User`
- Confirmed absent today — no Sanctum in `composer.json`/`composer.lock`, no
  `HasApiTokens` on any model. This is from-scratch work, not partially done.

### New: `/api/v1` route group

- `routes/api_v1.php`, registered with prefix `api/v1`
- Protected group middleware: `auth:sanctum` + `throttle:api`
- Public (no-token) endpoints outside that group: register, login, Google
  sign-in, email verification code send/verify, forgot-password

### Per-domain controllers — thin wrappers, verified low-risk

| Domain | New controller | Delegates to (existing, unchanged) |
|---|---|---|
| Auth | `Api\V1\AuthController` | `RegisteredUserController`, `AuthenticatedSessionController`, `EmailVerificationController`, `PasswordResetLinkController`, `NewPasswordController`, `Settings\PasswordController`, `SocialAuthController` (id_token verification — new code) |
| Dashboard / Enrollments | `Api\V1\CurriculumController@dashboard`, `@enrollments` | `DashboardController`, `EnrollmentService` |
| Enrollment gate | `EnsureEnrolledApi` middleware | Delegate straight to `EnsureUserEnrolled` — it already branches on `$request->expectsJson()` and returns a JSON 403 (`app/Http/Middleware/EnsureUserEnrolled.php:30-31`). Don't reimplement the check. |
| Curriculum | `Api\V1\CurriculumController@courseHome/domains/objective` | `LearnController`, `DomainsController`, `ObjectivesController` |
| Adaptive practice (objective + domain) | `Api\V1\PracticeController` | `AdaptivePracticeService`, plus `ObjectivesController`/`DomainsController`'s start/saveAnswer/pause/review methods. State already lives in `assessments.metadata`, reloaded fresh from DB per-request via route-model-binding — no session dependency. `saveAnswer`/`pause` already return `JsonResponse` today, not Inertia. |
| Study content | `Api\V1\StudyController` | `StudyNotesController`, `FlashcardsController`, `VideosController` |
| Commerce / Payments | `Api\V1\CommerceController` | `OrderController`, `PaymentController` (mirrors existing `/api/*` endpoints under Sanctum auth) |
| Progress & Stats | `Api\V1\StatsController` (new) | Queries on `AssessmentResponse`, `StudyNoteBlockCompletion`, etc. for learning stats |
| PBQ | Reuse existing `PBQController`/`PBQSessionController` under Sanctum auth | Already JSON; move from `/api/*` to `/api/v1/pbqs*` and change middleware from `web,auth` → `auth:sanctum` |

None of these require changing the underlying service or controller logic —
new controllers call the same methods and return the standard `ApiResponse`
envelope / JSON Resources instead of `Inertia::render()`.

### Exam — not a thin wrapper

Current: `ExamSessionManager` stores question order, current index, answers,
and resolved policy in the PHP session (key `learn_exam_state_{product_id}`),
only mirroring a trimmed snapshot to `assessments.metadata` as a fallback. A
bearer-token client can't participate in that session.

Required: persist that state to the `assessments` row as the **primary**
store instead of the session, while reusing `ExamEngineFactory` →
`LinearPracticeEngine`/`SimulationEngine`, `ExamScoringService`,
`ExamPolicyResolver`, and `ExamStateGuardService` unchanged. The full
endpoint-by-endpoint contract, corrected lifecycle diagram, and security
requirements (state_version optimistic lock, idempotency-key handling,
server-authoritative wall-clock timer) are already specced in
`docs/08-exam-spec.md` §8.4–§8.6 in the mobile repo — implement against that,
don't re-derive it here.

### Two net-new pieces (unrelated to the wrapper/rework split)

- **Google `id_token` verification.** `SocialAuthController` today only
  implements server-side redirect/callback OAuth via Socialite — no path
  verifies a client-supplied `id_token` from the native Google Sign-In SDK.
  New code needed in `Api\V1\AuthController@google`: verify token
  signature/audience, then find-or-create/link the user the same way
   `SocialAuthController` does today. The library `firebase/php-jwt` (^7.0) is
  already installed in composer.json and can be used for verification.
- **Study-notes sanitization.** No HTML sanitizer exists anywhere in the
  study-notes pipeline — `StudyNotesController::show` passes block content
  straight through unsanitized. Add server-side sanitization before exposing
  this via API; the mobile client renders it as trusted markdown.

## Data Flow (auth token issuance)

```
Mobile app → POST /api/v1/auth/login {email, password, device_name}
    → Api\V1\AuthController delegates to existing credential-check logic
    → Sanctum issues a personal access token scoped to device_name
    → 200 {token, user, enrollments[]}
Mobile app → stores token in Keychain/Keystore (expo-secure-store), never AsyncStorage
Mobile app → every later call: Authorization: Bearer <token>
    → auth:sanctum resolves user → existing services run unchanged
    → 401 on any call → mobile client clears token, routes to login
```

## Error Handling

| Scenario | Behaviour |
|---|---|
| Missing/invalid/expired token | `401` — mobile client clears token, routes to login |
| Enrollment check fails | `403` via `EnsureEnrolledApi` → `EnsureUserEnrolled`'s existing JSON branch |
| Validation failure | `422`, `{message, errors: {field: [...]}}` |
| Exam `state_version` conflict | `409`, `{message, state_version}` (docs/08 §8.6) |
| Exam idempotency-key replay | `200`, `{duplicate: true, state_version}` — no reprocessing |

## Config

- `config/sanctum.php` — token abilities/expiry. v1 plan is a long-lived token
   + re-login on 401 (no refresh-token pair yet — can be added later without
  changing mobile screens).
- `.env`: `GOOGLE_IOS_CLIENT_ID`, `GOOGLE_WEB_CLIENT_ID` — needed for
   `id_token` audience verification.
- **Throttle adjustments required** (see §6): exam endpoints need elevated rate
  limits matching their web equivalents:
    - Submit answer: ≥ 90/min (web uses `throttle:90,1`)
    - Heartbeat: ≥ 30/min (web uses `throttle:30,1`)
    - Pause / End: ≥ 10/min (web uses `throttle:10,1`)
  Default `throttle:api` is 60/min — too restrictive for exam submit-answer.
- Reuse the existing `App\Http\Responses\ApiResponse` envelope — don't
  introduce a second response shape for the mobile API.

## Testing

- **Feature:** one Pest test per wrapped endpoint asserting **parity with the
  existing web controller** — same input, same scoring/mastery/enrollment
  outcome, only the transport (JSON vs Inertia) differs. This is what catches
  mobile/web behavior drift.
- **Feature:** `EnsureEnrolledApi` — 403 JSON shape for an unenrolled user,
   200 for an enrolled one.
- **Feature (Exam):** stale `state_version` → 409; duplicate
   `idempotency_key` → 200 `{duplicate:true}` with no double-scoring;
  wall-clock expiry force-finalizes regardless of paused status.
- **Unit:** Google `id_token` verification — valid token → user
  created/linked; tampered/wrong-audience token → rejected.
- **Feature:** study-notes sanitization — script tags / event handlers
  stripped from returned content.
- **Feature (Commerce):** order creation, gateway switching, and payment verify
  flow end-to-end with Sanctum auth.

## Risks & Considerations (new section)

### 6.1 Exam state migration strategy (high risk)

The exam module must shift from session-based to DB-first state persistence.
This is the most complex part of the spec. Key risks:

- **Data loss during transition**: Existing active sessions in PHP session are
  lost when the app restarts if DB hasn't become authoritative. Consider a
  dual-write migration period or flush stale sessions before going live.
- **Concurrent modification**: The `state_version` column exists but is only
  partially used. All exam write endpoints must validate and bump it consistently.
- **Idempotency keys**: Currently stored inside the session array; moving to DB
  means either storing them in `assessments.metadata` (JSON, fine for v1) or
  creating a separate table. The spec defers this decision to `08-exam-spec.md`.

### 6.2 Device management (medium risk)

The spec does not currently address Sanctum token lifecycle on the client side:
- No endpoint for listing active devices/tokens
- No endpoint for revoking specific device tokens
- No "log out all devices" action

These should be added as fast-follow items: `GET /auth/devices`,
`DELETE /auth/devices/{token_id}`, `POST /auth/logout-all`.

### 6.3 Password reset for mobile clients (medium risk)

Laravel's default flow sends an email with a web URL to an Inertia page.
For mobile, the spec should clarify:
- **Option A**: Deep-link via universal link — email contains a URL like
   `zziippee://reset-password?token=...&email=...` that opens the app
- **Option B**: Token-in-JSON — return the reset token+email in JSON so the
  app can display it or handle the flow entirely within the app

### 6.4 Commerce endpoints (low risk)

Commerce endpoints (`OrderController`, `PaymentController`) already exist under
`/api/*` with `web,auth` middleware. They need to be moved/wrapped under
`/api/v1/` with Sanctum auth. The existing logic is sound — IDOR checks,
billing validation, gateway switching all work. This is a routing+middleware
change, not a logic change.

### 6.5 Progress/stats endpoints (low risk)

No dedicated progress or stats endpoints exist. New endpoints need to be built:
- `GET /me/stats` — aggregate learning stats across all products
- `GET /learn/{product}/progress` — per-product progress breakdown

These are read-only queries on existing models; no session dependency, low risk.

### 6.6 Notifications system (out of scope for v1)

The `Notifiable` trait exists on User but there is no notification table or
endpoint. If push notifications are planned, a basic notification system with
a paginated `GET /me/notifications` endpoint would need to be designed and
implemented separately. Marked as out of scope for v1.

### 6.7 Search (out of scope for v1)

No search functionality exists in the codebase. If mobile users need course or
content search, this is greenfield work not included in v1.

### 6.8 Review/rating system (out of scope for v1)

No user-to-product review/rating system exists. If required by mobile, this
is entirely new backend work not scoped to v1.

## References

Read the mobile repo's [`docs/README.md`](/Users/saaz/Projects/mobile/docs/README.md)
for the full index and reading order. Directly relevant to this spec:

- `/Users/saaz/Projects/mobile/docs/03-api-contract.md` — original proposed
  route table (now corrected inline per the docs below)
- `/Users/saaz/Projects/mobile/docs/08-exam-spec.md` — Exam's full contract,
  lifecycle, and security requirements
- `/Users/saaz/Projects/mobile/docs/09-backend-integration-risk-scan.md` —
  session-state risk-scan (see its own 2026-07-18 update note — it's pass 1,
  not the complete picture)
- `/Users/saaz/Projects/mobile/docs/10-auth-account-spec.md` — exact
  request/response shapes for Auth + Account, including the
  verify-before-register ordering constraint
- `/Users/saaz/Projects/mobile/docs/11-home-courses-progress-spec.md` —
  Dashboard/Enrollments/Curriculum/Progress, including the real
  enrollment-gating correction (Order-paid status, not `Enrollment.status`)
  and which Home-screen features are real vs. need building
- `/Users/saaz/Projects/mobile/docs/12-practice-spec.md` — **read §12.1
  before touching `ObjectivesController`** — the answer-key-leak fix
- `/Users/saaz/Projects/mobile/docs/13-study-content-spec.md` — Study Notes'
  real (heterogeneous) content shapes and the sanitization gap; confirms
  Flashcards/Videos have no content model to wrap
