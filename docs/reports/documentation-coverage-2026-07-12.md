# Documentation Coverage Report — 2026-07-12

Produced by the documentation-engineering pass that created the `docs/` engineering suite. Companion reports: [architecture-risk-2026-07-12.md](architecture-risk-2026-07-12.md) · [improvement-roadmap-2026-07-12.md](improvement-roadmap-2026-07-12.md).

## Files Created

| File | Contents |
|---|---|
| `docs/OPERATING_MANUAL.md` | Vision → release: philosophy, workflows, DoD, recovery |
| `docs/ARCHITECTURE.md` | Layers, lifecycles, auth/authz, purchase/learning/content flows, integrations, extension strategy |
| `docs/CODEBASE_GUIDE.md` | Per-directory purpose + allowed/forbidden imports |
| `docs/AI_AGENT_GUIDE.md` | AI working practices + pre-change checklist |
| `docs/FEATURE_DEVELOPMENT.md` | 10-stage lifecycle with required artifacts |
| `docs/CODING_STANDARDS.md` | Canonical standards (supersedes `CODING-STANDARDS.md`) |
| `docs/DOMAIN_MODEL.md` | All major domain objects, lifecycles, ownership rules |
| `docs/DECISION_RECORDS.md` | 13 initial ADRs inferred from the repository |
| `docs/ONBOARDING.md` | Day-one setup → first change |
| `docs/TESTING_GUIDE.md` | Philosophy, pyramid, factories, coverage, regression prevention |
| `docs/TROUBLESHOOTING.md` | Known problems/fixes by area (env, Vite, Laravel, queues, RBAC, Dusk, deploy) |
| `docs/GLOSSARY.md` | Business/technical/abbreviation vocabulary |
| `docs/reports/*-2026-07-12.md` | This report + risk report + roadmap |

## Files Updated

| File | Change |
|---|---|
| `CLAUDE.md` (root) | Rewritten as the concise AI operating guide (~230 lines) with directory map, forbidden practices, PR checklist, documentation map. Canonical migration rules and worksheet definitions preserved verbatim in intent. |
| `AGENTS.md` | Was a drifted duplicate of old CLAUDE.md ("28+ models" era). Now a pointer to CLAUDE.md + restated non-negotiables. |
| `docs/CLAUDE.md` | Was a **dangerously stale V1 (2025) file** that forbade payments/courses/study notes — the opposite of the current product. Replaced with a superseded-notice pointing to root CLAUDE.md. |
| `docs/CODING-STANDARDS.md` | Content folded into `CODING_STANDARDS.md`; replaced with a redirect stub. |

## Missing Information (could not be derived from the repository)

- **Seeded admin credentials policy** — ONBOARDING points at `AdminUserSeeder.php` rather than printing credentials.
- **Laravel Cloud configuration** (build commands, env vars per environment, cron/queue worker setup) lives outside the repo; deployment docs describe the model, not the console settings.
- **Content Agent client software** — the agent-side code (what runs on the MacBooks) is not in this repo; only the server API is documented.
- **Razorpay/Stripe account setup** and webhook registration steps (dashboard-side).
- **Reverb production topology** (host/scaling) — config exists, deployment specifics don't.

## Assumptions Made

- The Laravel Cloud UAT environment deploys the `uat` branch (inferred from current branch + SECURITY.md environments table).
- "SaazAcademy" (from the task brief) and "zziippee"/"SecureStart™" (from the repo/PRD) name the same platform; the glossary records all three.
- `docs/plans/archive/` reflects an intentional "archive delivered plans" convention (per recent commit history).
- The single-`alias()` middleware comment in `bootstrap/app.php` reflects a real constraint worth documenting as a rule.

## Repository Inconsistencies Found (documented, not silently fixed)

0. **⚠️ `/docs/` is gitignored** (`.gitignore:39`, introduced in commit `025b258`, 2026-05-27, inside an unrelated import-parsing fix). Docs tracked before that date still version-control normally, but everything since — including the canonical `docs/plans/2026-07-11-course-inventory-scheduler-design.md` referenced by CLAUDE.md, and this entire documentation suite — is invisible to git. **Resolution needed**: remove the `/docs/` line (after deciding whether anything under `docs/superpowers/` or `docs/plans/tasks.md` should stay private via targeted ignores), then `git add docs/`. Until then, "permanent engineering documentation" only exists on this machine.
1. **CI tests workflow has no database service**: `phpunit.xml` requires PostgreSQL (`zziippee_test`, user `saaz`), but `.github/workflows/tests.yml` provisions no postgres service and Dusk steps use SQLite env overrides. The Pest step likely cannot pass as written. (Risk report #2.)
2. **Duplicate route definitions**: `GET/POST /api/orders`, `/api/payments/*` are registered both in `routes/web.php` (api-prefix group) and `routes/api.php`; a comment in `api.php` acknowledges the duplication.
3. **`pages/Admin/Dashboard.vue` fallback path in `app.ts`** uses capital `Admin/` while the directory is lowercase `admin/` — works only via the case-insensitive resolver fallback.
4. **Committed junk files**: `create-command-`, `debug-flash.test.ts`, `default-cache-store` are tracked at the repo root; `resources/js/pages/**/* 2.disabled` macOS duplicate files exist and are specifically excluded in the `app.ts` glob.
5. **`/debug/auth` route** ships in `routes/web.php` (auth-gated but exposes session id/roles).
6. **Duplicate frontend libraries**: `markdown-it` + `marked`; `radix-vue` + `reka-ui`; `moment` (legacy) alongside modern date handling.
7. **Namespace oddity**: payment gateways in `App\Http\Services` while all other services are in `App\Services` (recorded as ADR-006 consequence).
8. **`User` model imports `PrivacyConsentService`** — the only model→service dependency (flagged as legacy exception in CODEBASE_GUIDE).
9. **`stores/sidebarStore.js`** is plain JS in an otherwise TS frontend.
10. **PHPStan workflow YAML indentation** (`.github/workflows/phpstan.yml`) appears misaligned in the steps list — verify it actually runs.
11. Docs previously contradicted the product (old `docs/CLAUDE.md` V1 scope) — now fixed.

## Suggested Future Documentation

- **Root `README.md`** — the repo has none; a short public-facing readme linking to `docs/ONBOARDING.md` (highest-value gap).
- **`docs/API_REFERENCE.md`** — endpoint-by-endpoint reference for `/api/*` including the Content Agent protocol (register/heartbeat/claim/start/result payloads).
- **Content Agent runbook** — how to enroll, operate, and debug an agent machine.
- **`docs/ADMIN-GUIDE.md`** — referenced by the old docs but does not exist; admin-panel user guide.
- **Study-note block schema reference** — the CISSP block template JSON schema should live in `docs/`, not only in prompts/memory.
- **Runbook for Laravel Cloud** — environment variables checklist per environment, deploy/rollback steps.
- OpenAPI spec generation is currently absent; consider only if `/api` ever becomes external.
