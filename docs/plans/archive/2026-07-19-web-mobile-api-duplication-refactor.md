# Web / Mobile-API Business-Logic Duplication — Refactor Plan

**Date started**: 2026-07-19
**Status**: Archived — implementation superseded this inventory on 2026-07-19
**Priority**: High for items in §1 (scoring/mastery/security drift), Medium for the rest

---

## Archive disposition

The active correctness risks identified here were resolved before this plan was archived:

- adaptive-practice mastery persistence and pre-answer answer-key exposure now use `AdaptivePracticeService`;
- mobile exam timing, expiry, and weighted selection use `ExamSessionService`;
- study-note HTML is sanitized by `HtmlSanitizationService` on both web and mobile;
- registration uses the shared `UserRegistrationService` and API Form Request;
- dashboard, curriculum reads, course outlines, commerce operations, study-note interactions, and exam access policy now have shared service owners.

The controller-specific response adapters remain deliberately separate because Inertia and JSON have different contracts. The previous status, “Scoped, not started,” was stale at archival time.

Verification at archival: focused feature/unit suites covering each refactor passed, and Pint passed. The repository-wide Pest run remains blocked by pre-existing admin-suite failures and a 128 MB XLSX-fixture memory exhaustion; PHPStan completes only with a higher memory limit and reports existing repository-wide findings outside this refactor.

---

## Background

`docs/superpowers/specs/2026-07-18-mobile-api-sanctum-design.md` set out to build the
native-mobile Sanctum API (`app/Http/Controllers/Api/V1/*`, `routes/api_v1.php`) as a **thin
JSON wrapper over existing services — new controllers, zero duplicated logic** — with Exam
called out as the one domain needing genuinely new design (DB-first state instead of
session-based state).

In practice, most `Api/V1` controllers re-implement the web controllers' query and business
logic inline rather than delegating to them or to a shared service. This was first noticed
when comparing the `questions_count`/latest-assessment-score logic shown on
`/learn/{course}/practice-quiz` (`Learn/ObjectivesController::index()`) against
`Api\V1\CurriculumController::objectives()` — the two are byte-for-byte the same query,
copy-pasted. A full inventory across all seven `Api/V1` controllers found the pattern repeats
everywhere, and in several places the copies have already drifted from their web originals in
ways that produce incorrect or inconsistent behavior for mobile users, not just duplicated
code.

This doc is the inventory and the fix sequencing. No code has been changed yet.

## Why this matters beyond style

Per `CLAUDE.md` coding rule #4, canonical business rules must live in exactly one service.
Several of the findings below are not cosmetic — they are the mobile app silently computing a
different answer than the web app for the same underlying state (mastery scores, exam
timers, weighted question selection). Every future change to one of these rules has to
remember to update both copies, and this inventory shows that discipline has already failed
at least four times.

---

## 1. High-severity findings (fix first — correctness/security drift, not just duplication)

These are cases where the mobile copy doesn't just duplicate the web logic, it has already
diverged from it.

| # | Where | What's wrong |
|---|---|---|
| 1 | `Learn/ObjectivesController.php:428-580` (`processAdaptiveAnswer`) vs `Api/V1/PracticeController.php:363-433,602-690` | Web calls `LearnerProficiencyService::recomputeForObjective(...)` when an adaptive session completes (web line ~544-551). The API's copy of `processAdaptiveAnswer` never calls it — confirmed no `LearnerProficiencyService` reference anywhere in `PracticeController.php`. **Mobile-completed adaptive quizzes never update the learner's mastery record**, which the objectives index and dashboards both read. |
| 2 | `Learn/ObjectivesController.php:582-600` vs `Api/V1/PracticeController.php:695-711` (`formatAdaptiveQuestion`) | Both unconditionally include `correct_options`/`justifications` in the current/next adaptive question payload — an answer-key leak. The mobile-API design spec's own later addendum flags this as needing "a real fix"; the fix was never applied to either surface, and the API duplicated the still-broken version. |
| 3 | `Learn/ExamsController.php:523-581` (`pause`) vs `Api/V1/ExamController.php:574-617` | Web's `pause()` persists `duration_seconds` via a shared `computeAuthoritativeElapsedSeconds()` helper before marking the assessment paused. The API's `pause()` sets `status: paused` and bumps `state_version` but **never persists elapsed duration** — resuming a paused mobile exam does not correctly freeze the wall-clock timer. |
| 4 | `Learn/ExamsController.php` expiry check vs `Api/V1/ExamController.php:377-391` (`isAssessmentExpired`) | Web's expiry check accounts for session `total_elapsed` plus wall-clock diff; the API's only checks `now()->diffInSeconds($assessment->started_at)`, with no accounting for time already spent paused. Combined with #3, a paused-then-resumed mobile exam can expire early. |
| 5 | `Learn/ExamsController.php:445-463` (`submitAnswer`, weighted-domain injection) vs `Api/V1/ExamController.php:486-487` | Web dynamically extends `question_ids` via `ExamQuestionSelectionService::selectNextWeightedQuestionId()` for weighted/simulation exams. The API hardcodes `'use_weighted_selection' => false, 'weighted_domains' => []` — **any simulation-style weighted exam taken on mobile silently behaves like a plain linear exam**. |
| 6 | `Learn/StudyNotesController.php::show` (no sanitization) vs `Api/V1/StudyController.php:86-168,430-443` (`sanitizeHtml`) | The spec asked for server-side sanitization before exposing study-note HTML via API. The API added a hand-rolled regex blocklist (strips `<script>`, `on*=`, `javascript:`); it is not a real sanitizer (no HTMLPurifier/DOMPurify — see `CLAUDE.md` forbidden-practices rule on raw `v-html`) and is easy to bypass. Worse, **the web path that serves the same content is still completely unsanitized**, so the vulnerability the spec meant to close remains open on the original surface. |
| 7 | `Api/OrderController.php` + `Api/PaymentController.php` vs `Api/V1/CommerceController.php` | The spec explicitly said commerce should be "a routing+middleware change, not a logic change" (existing controllers re-mounted under Sanctum). Instead `CommerceController::store/index/show/gateways/verify` (lines 20-288) are **full parallel reimplementations** of `Api/OrderController`/`Api/PaymentController`, differing only in response envelope shape. Two independently-maintained copies of order validation, free-checkout handling, and payment verification/ownership checks. |
| 8 | `Auth/RegisteredUserController.php::store` vs `Api/V1/AuthController.php:34-77` (`register`) | Web sets `country_code` via `CountryDetectionService::detectFromIp()`; the API's inline-validated registration omits it entirely — **mobile-registered users get a null country code**, which may affect downstream pricing/currency logic. API also validates inline instead of via a Form Request (violates `CLAUDE.md` coding rule #3). |
| 9 | `Learn/ObjectivesController.php::index` (uses `LearnerProficiencyService::summaryForProduct()`) vs `Api/V1/CurriculumController.php::objectives` | Web's objective list includes a mastery/proficiency summary per objective; the API's version omits it — mobile gets no mastery data on this screen at all. |
| 10 | `Learn/ObjectivesController.php::show` (uses `AdaptivePracticeService::computeBounds()` → `adaptiveBounds`) vs `Api/V1/CurriculumController.php::objectiveDetail` | Same omission pattern — mobile has no way to know min/max adaptive question bounds up front. |

## 2. Medium-severity findings (consolidate, lower urgency)

Straight query/logic duplication without an active correctness bug found yet, but same
single-source-of-truth violation:

- **Dashboard**: `DashboardController::index` vs `CurriculumController::dashboard` — identical enrollment/best-avg-score/recent-results queries, copy-pasted.
- **Course outline**: `LearnController::show/courseOutlineForProduct` vs `CurriculumController::courseHome/buildCourseOutline` — copy-pasted outline builder. Notably, `App\Services\CourseOutlineService` **already exists** and is used correctly by `StudyNotesController`; neither `LearnController` nor `CurriculumController` uses it, so this is a pre-existing triplication, not something the mobile API introduced — fixing it should route all three through the one service.
- **Domains**: `DomainsController::index/show` vs `CurriculumController::domains/domainDetail` — identical question-count, latest-assessment-grouping, and best-score queries.
- **Exam access/finalize helpers**: `ExamsController::buildExamAccessState/finalizeAssessment` vs `ExamController.php:113-140,396-406` — copy-pasted private methods (the finalize formula also independently diverged, see §1 #3-4).
- **Linear scoring**: the `round(correct/total*100, 2)` formula is duplicated inline in three places (web Domains, web Objectives, API Practice) rather than one helper.
- **Review payload assembly**: duplicated across `ObjectivesController::review`, `DomainsController::review`, and `PracticeController::review` (question+response join, `OptionShuffler::shuffle`).
- **Exam performance summaries**: `ExamsController::buildPerformanceSummaries` vs `ExamController.php:821-891` — not identical, the API's is a stripped-down parallel rebuild missing objective/bloom-level breakdowns, so mobile and web return different shapes for "the same assessment."
- **Study interaction tracking**: `StudyNotesController::trackInteraction/validateQuizAnswer` vs `StudyController.php:173-227,403-423` — verbatim duplicate including the original code comment.
- **Study index**: `StudyController::index` rebuilds its own topic/note listing via raw `DB::table` joins instead of using `CourseOutlineService` (same root cause as the course-outline finding above).
- **Password update**: `Settings/PasswordController::update` vs `AuthController::updatePassword` — identical validation/hashing, low risk but same pattern.
- **Best/avg score formula**: computed a third time in `StatsController` (lines 38-47), independently of the Dashboard/Curriculum copies above.
- **Order/payment gateway list**: `Api/OrderController::getGateways` vs `CommerceController::gateways` — identical query (part of the Commerce duplication in §1 #7).

## 3. Where the intended pattern was actually followed (model to replicate)

- **Exam engine core** — `ExamEngineFactory`, `LinearPracticeEngine`/`SimulationEngine`, `ExamStateGuardService` (idempotency key, `state_version`), `ExamPolicyResolver`: both `ExamsController` (web) and `ExamController` (API) route answer submission and state transitions through these shared classes correctly. The divergence in Exam is confined to the *private helper methods around* the engine (access-state, finalize, expiry, weighted-selection) — not the engine itself.
- **`AdaptivePracticeService`** (`computeBounds`, `firstQuestion`, `nextQuestion`, `isDone`, `computeMastery`): both web and API call this identically for the actual adaptive-selection algorithm. The one gap is the missing `recomputeForObjective` call afterward (§1 #1) — the service usage itself is correct.
- **`OrderService`/`PaymentGatewayManager`**: the underlying payment/order state machine is shared correctly even inside the duplicated Commerce controllers (§1 #7) — the duplication there is in the surrounding validation/response-shaping, not the payment logic.

These three are the templates to follow when consolidating everything else: controllers
should look like these, calling one shared service/class, not reimplementing query logic
inline.

## 4. Recommended sequencing

1. **Commerce** (§1 #7) — cleanest fix: delete `CommerceController`'s reimplemented bodies and delegate to the existing `Api\OrderController`/`Api\PaymentController` methods (or extract the shared body into one service both call). Lowest risk, highest duplication-to-effort ratio.
2. **Practice correctness bugs** (§1 #1, #2) — missing `LearnerProficiencyService::recomputeForObjective` call and the answer-key leak. These are data-correctness/security bugs already in production behavior, not refactor-shaped; fix the logic first (in the shared service), then have both controllers call it.
3. **Exam timer/weighted-selection gaps** (§1 #3, #4, #5) — needs care given the `state_version`/idempotency contracts already in place; extract `computeAuthoritativeElapsedSeconds`, the pause/expiry logic, and weighted-selection wiring into shared methods both controllers call, rather than fixing the API copy in place.
4. **Study sanitization** (§1 #6) — replace the regex blocklist with a real sanitizer (e.g. HTMLPurifier) applied at one shared point, and confirm the web path gets the same treatment rather than leaving it open.
5. **Auth gaps** (§1 #8) — add `country_code` detection to the API registration path; move its inline validation into a Form Request per coding rule #3.
6. **Curriculum/Objectives/Domains/Dashboard read paths** (§1 #9, #10, §2) — consolidate into shared query/service methods (e.g. a `CurriculumQueryService`) that both `Learn/*` web controllers and `Api/V1/CurriculumController` call; route both through the existing `CourseOutlineService` for outline building instead of the two ad-hoc copies (three, counting `StudyController::index`).
7. **Remaining medium items** (§2 tail — review payload assembly, linear scoring formula, best/avg score formula) — mechanical consolidation once the above are settled, since they're not currently causing incorrect behavior.

Each step should follow the existing TDD workflow: a regression test that pins the *correct*
(web) behavior, then make the API path produce the same result via the shared
service/method — per `CLAUDE.md`, never by duplicating the fix into the API controller a
second time.
