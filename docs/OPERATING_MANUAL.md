# Operating Manual

*Version 1.0 · Last updated 2026-07-12*

The master manual for how the zziippee project operates. Start here; every section links to a deeper document. Audience: engineers and AI coding agents.

Related: [CLAUDE.md](../CLAUDE.md) (condensed AI operating guide) · [ARCHITECTURE.md](ARCHITECTURE.md) · [FEATURE_DEVELOPMENT.md](FEATURE_DEVELOPMENT.md) · [ONBOARDING.md](ONBOARDING.md)

## 1. Project Vision

Sell certification exam prep to IT security professionals (CompTIA, ISC2, ISACA, EC-Council) as one-time purchases with fixed access durations (1/6/12 months), and make the study experience good enough that learners pass: structured notes, adaptive practice, realistic exam simulation, and CompTIA-style PBQs. Full product context: [PRD.md](PRD.md).

## 2. Business Goals

- 35%+ guest→registration conversion; 70%+ checkout completion (PRD targets).
- 50+ certification courses across target vendors.
- Content production at scale via the AI-assisted content pipeline (Google Sheets + Content Agents), not manual authoring.
- Free crypto tools (`/tools/*`) as top-of-funnel acquisition.

## 3. Architecture Philosophy

- **Modular monolith.** One Laravel app serves everything — public site, learn hub, admin panel, APIs. No microservices.
- **Inertia over API-first.** Pages are server-driven; Vue is the view layer. JSON endpoints exist only where XHR is genuinely needed (PBQ engine, checkout, agents).
- **Three planes for content** (see [plans/2026-07-11-course-inventory-scheduler-design.md](plans/2026-07-11-course-inventory-scheduler-design.md)):
  - Google Drive/Sheets = **source of truth** for course content spreadsheets.
  - Laravel = **management/control plane** (inventory, statistics, task queue, import front door).
  - Content Agents (MacBooks) = **execution plane** (AI generate/validate/regenerate tasks).
- **Canonical rules live in one place.** Worksheet row definitions → `WorksheetStatisticsService`. Exam policy → `ExamPolicyResolver`. Status transitions → enums + owning models/services. Duplication of a rule is a bug.
- **Prefer boring Laravel.** Eloquent directly (no repository layer), Form Requests, policies, events, queued jobs, scheduled commands. New patterns require an ADR ([DECISION_RECORDS.md](DECISION_RECORDS.md)).

## 4. Development Philosophy

- **TDD, always.** Red → Green → Refactor. See [TESTING_GUIDE.md](TESTING_GUIDE.md).
- **Follow the neighborhood.** New code should look like the code around it — same naming, same layering, same response shapes.
- **Small, verifiable steps.** Each change keeps the quality gate green (tests + Pint + PHPStan + ESLint).
- **Document decisions, not just code.** Behavior changes update docs; architectural choices get ADRs.
- **Security is a feature.** Ownership checks, throttles, PII redaction, CSP — see [../.github/SECURITY.md](../.github/SECURITY.md).

## 5. Technology Stack

See the stack table in [CLAUDE.md](../CLAUDE.md#stack). Notable specifics:

- PostgreSQL everywhere, including tests (`zziippee_test` database — not SQLite).
- Queue driver: `database`; scheduler runs `ExpireUnpaidOrdersJob` (5 min) and content-agent task assignment (1 min) — `routes/console.php`.
- Mail through Brevo via custom transport.
- AI providers configured in `config/ai.php` (OpenAI / Anthropic / Ollama, per-task provider+model overrides).

## 6. Folder Layout

See the [Directory Map in CLAUDE.md](../CLAUDE.md#directory-map) and the full per-directory guide in [CODEBASE_GUIDE.md](CODEBASE_GUIDE.md).

## 7. Coding Workflow

1. Sync and branch: `git checkout main && git pull && git checkout -b feat/<slug>` (use the `uat` branch as base only when hotfixing UAT).
2. Explore the target area before editing (see [AI_AGENT_GUIDE.md](AI_AGENT_GUIDE.md) for exploration tactics).
3. TDD loop per unit of behavior.
4. Quality gate before every commit:
   ```bash
   ./vendor/bin/pest && php artisan pint --test && ./vendor/bin/phpstan
   npm run lint && npm run test && npm run build
   ```
5. Conventional-style commit prefixes used in this repo: `feat:`, `fix:`, `refactor:`, `docs:`, `test:`, `chore:`.

## 8. How Features Are Added

Full lifecycle with required artifacts: [FEATURE_DEVELOPMENT.md](FEATURE_DEVELOPMENT.md). Summary: idea → analysis (read PRD/domain docs) → plan (design doc in `docs/plans/` for large features) → failing tests → implementation → review → docs → release.

## 9. How Bugs Are Fixed

1. Reproduce. For HTTP/domain bugs, write a failing Pest feature test that captures the bug; for UI, a failing Vitest test (or Dusk if flow-level).
2. Diagnose root cause — do not patch symptoms. Check logs (`storage/logs/`, `LoggingService` structured context, `security` channel for auth issues).
3. Fix minimally; the regression test now passes.
4. Sweep for the same bug class elsewhere (e.g., a missing ownership check usually isn't unique).
5. Quality gate; PR references the symptom and root cause.

## 10. Testing Workflow

See [TESTING_GUIDE.md](TESTING_GUIDE.md). Quick facts:

- Pest Feature/Unit use `RefreshDatabase` against PostgreSQL `zziippee_test`.
- CI (`.github/workflows/tests.yml`) enforces **PHP coverage ≥ 80%** (`pest --coverage --min=80`), runs Vitest with coverage, and runs Dusk browser tests after building assets.
- Lint CI (`lint.yml`) runs Pint, Prettier, ESLint. Static analysis CI (`phpstan.yml`) runs Larastan.

## 11. Deployment Workflow

- Hosting: **Laravel Cloud**. Production = `zziippee.com`; UAT = `zziippee.laravel.cloud` (deploys from the `uat` branch). Dev = localhost.
- There is no deploy workflow in this repo — Laravel Cloud builds/deploys from pushed branches. CI on GitHub (`lint`, `phpstan`, `tests`, `security` workflows) gates `develop`/`main` pushes and PRs.
- Migrations on deployed environments are **incremental only**; never `migrate:fresh` an environment with real data (including UAT). Fix migration tracking drift with targeted `migrations`-table corrections.
- Secrets/env are managed in Laravel Cloud per environment, mirroring `.env.example` keys.

## 12. Release Workflow

1. Feature branches → PR → `main` (or `uat` for UAT verification first). CI green is mandatory.
2. UAT branch deploys to `zziippee.laravel.cloud`; verify flows there (checkout with test gateway keys, learn hub, admin).
3. Promote to `main` → production deploy via Laravel Cloud.
4. Post-release: watch logs and payment webhooks; see §17 Recovery.

## 13. AI Workflow

AI agents contribute under the rules in [AI_AGENT_GUIDE.md](AI_AGENT_GUIDE.md) and [CLAUDE.md](../CLAUDE.md) (Claude) / [AGENTS.md](../AGENTS.md) (Codex — points to the same rules). Non-negotiables for AI-authored changes: TDD, migration rules, no new architecture without an ADR, quality gate before claiming done.

Separately, the **product itself** uses AI: Content Agents execute generate/validate/regenerate tasks against course worksheets (`app/Services/Scheduler/`, `app/Jobs/Scheduler/`, `config/ai.php`). Don't confuse the two when reading code.

## 14. Review Workflow

- Every PR gets a review (human or AI-assisted). Reviewers verify: tests-first evidence, layering (logic in services, thin controllers), authorization, migration convention, doc updates.
- Reviewer feedback is verified before implementing — push back with evidence if a suggestion is wrong; don't blindly apply.
- The PR checklist in [CLAUDE.md](../CLAUDE.md#pull-request-checklist) is the merge bar.

## 15. Definition of Done

A change is done when ALL are true:

1. Failing test was written first and now passes; full relevant suite green.
2. `php artisan pint --test`, `./vendor/bin/phpstan`, `npm run lint`, `npm run test`, `npm run build` all clean.
3. No forbidden practices introduced ([CLAUDE.md](../CLAUDE.md#forbidden-practices)).
4. Docs updated where behavior/architecture/domain changed.
5. PR checklist satisfied; CI green.
6. For user-facing flows: manually exercised on local (and UAT for risky changes).

## 16. Common Mistakes

| Mistake | Correct behavior |
|---|---|
| Creating `add_x_to_y_table` migration | Edit the original `create_*` migration ([CLAUDE.md](../CLAUDE.md#migration-rules-critical--read-before-touching-databasemigrations)) |
| `migrate:fresh` on UAT | Incremental migration + targeted tracking fix |
| Putting business logic in controllers | Move to `app/Services/` |
| Duplicating worksheet/status definitions | Reference the canonical service/enum |
| Returning JSON from a web controller (or Inertia from API) | Web → Inertia, API → `ApiResponse` JSON |
| Forgetting `enrolled`/`admin` middleware on new routes | Copy the middleware stack from sibling routes |
| New Vue file in camelCase or TS file in PascalCase | `npm run lint:naming` enforces PascalCase.vue / camelCase.ts |
| Using `env()` outside `config/` | Add a config key, read via `config()` |
| Testing against SQLite | Tests require local PostgreSQL `zziippee_test` |
| Trusting client-supplied amounts/status in checkout | Server computes prices; webhooks + signature verification are the source of truth |

## 17. Recovery Procedures

- **Migration drift** ("column already exists" on deploy): compare real schema vs `migrations` table; insert/delete the tracking row for the affected migration rather than editing schema. Never reset the environment.
- **Stuck queue jobs**: `php artisan queue:failed` / `queue:retry`; imports write per-run error rows (`*_import_errors` tables) — check those before re-running.
- **Payment webhook missed**: payments stay `pending`; `ExpireUnpaidOrdersJob` expires unpaid orders after the window. Re-verify via gateway dashboard; `PaymentController::verify` handles client-side confirmation.
- **Enrollment wrongly revoked/expired**: admin panel → Enrollments → reactivate (`EnrollmentController::reactivate`), which is audited.
- **Content agent offline mid-task**: `AgentRegistry::markOfflineInactiveAgents()` (scheduled, 120 s heartbeat timeout) releases stuck tasks back to pending automatically.
- **Bad deploy**: redeploy previous commit from Laravel Cloud; DB rollbacks are avoided — write forward-fix migrations.

## 18. Expected Quality Bar

- PHP coverage ≥ 80% enforced in CI; PHPStan level 6 with zero errors; Pint/Prettier/ESLint clean.
- No known-broken windows: don't add code that emits deprecation warnings, console errors, or PHPStan baseline entries.
- Accessibility and mobile responsiveness on user-facing pages (Tailwind responsive utilities; keyboard operability for interactive components).
- Performance: eager-load relations for list pages (see `Product` queries in `routes/web.php` home route for the pattern); paginate admin tables; queue anything slower than a request should be.
