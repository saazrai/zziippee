# Mobile API (Sanctum) — Design Spec

**Date:** 2026-07-18  
**Status:** Proposed

## Overview

The native React Native mobile app (`zziippee-mobile`, separate repo) needs a
stateless, bearer-token JSON API. Today there is no Sanctum, no `/api/v1`,
and no mobile-facing API namespace at all — every existing route is
Inertia-rendered with session-cookie + CSRF auth.

This spec was written after two verification passes against this codebase
(not assumptions) from the mobile repo, both worth reading in full before
implementing:
- `/Users/saaz/Projects/mobile/docs/08-exam-spec.md` — deep dive that found
  Exam's live-attempt state lives in the PHP session (`ExamSessionManager`),
  not a DB row.
- `/Users/saaz/Projects/mobile/docs/09-backend-integration-risk-scan.md` —
  risk-scan of every other domain (Auth, Dashboard, Enrollments, Curriculum,
  Adaptive Practice, Study content) specifically hunting for the same kind of
  landmine. None found — those domains are DB-state-backed and can be wrapped
  without touching business logic.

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
| Auth | `Api\V1\AuthController` | `RegisteredUserController`, `AuthenticatedSessionController`, `EmailVerificationController`, `PasswordResetLinkController`, `NewPasswordController` |
| Dashboard / Enrollments | `Api\V1\CurriculumController@dashboard`, `@enrollments` | `DashboardController`, `EnrollmentService` |
| Enrollment gate | `EnsureEnrolledApi` middleware | Delegate straight to `EnsureUserEnrolled` — it already branches on `$request->expectsJson()` and returns a JSON 403 (`app/Http/Middleware/EnsureUserEnrolled.php:30-31`). Don't reimplement the check. |
| Curriculum | `Api\V1\CurriculumController@courseHome/domains/objective` | `LearnController`, `DomainsController`, `ObjectivesController` |
| Adaptive practice (objective + domain) | `Api\V1\PracticeController` | `AdaptivePracticeService`, plus `ObjectivesController`/`DomainsController`'s start/saveAnswer/pause/review methods. State already lives in `assessments.metadata`, reloaded fresh from DB per-request via route-model-binding — no session dependency. `saveAnswer`/`pause` already return `JsonResponse` today, not Inertia. |
| Study content | `Api\V1\StudyController` | `StudyNotesController`, `FlashcardsController`, `VideosController` |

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
  `SocialAuthController` does today.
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

## References

- `/Users/saaz/Projects/mobile/docs/03-api-contract.md` — full proposed
  route table for Auth, Dashboard, Curriculum, Practice, Study content
- `/Users/saaz/Projects/mobile/docs/08-exam-spec.md` — Exam's full contract,
  lifecycle, and security requirements
- `/Users/saaz/Projects/mobile/docs/09-backend-integration-risk-scan.md` —
  evidence behind the "thin wrapper is safe" claim, per domain
