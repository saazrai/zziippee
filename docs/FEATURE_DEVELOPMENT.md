# Feature Development Lifecycle

*Version 1.0 · Last updated 2026-07-12*

The lifecycle of a feature in zziippee, from idea to post-release, with required artifacts per stage. Condensed workflow: [CLAUDE.md § Feature Workflow](../CLAUDE.md#feature-workflow).

## Stage Overview

| # | Stage | Required artifact | Skippable for small changes? |
|---|---|---|---|
| 1 | Idea | Problem statement (issue/PR description) | No |
| 2 | Analysis | Notes referencing PRD + affected domain objects | Yes, if scope is obvious |
| 3 | Planning | Design doc in `docs/plans/` | Yes, unless multi-day / new subsystem |
| 4 | Architecture review | ADR in [DECISION_RECORDS.md](DECISION_RECORDS.md) | Yes, unless new pattern/layer/dependency |
| 5 | Implementation | Failing-test-first commits | Never |
| 6 | Testing | Green quality gate | Never |
| 7 | Review | PR + checklist | Never |
| 8 | Documentation | Updated docs (see matrix below) | Only if nothing documented changed |
| 9 | Release | UAT verification for risky changes | Depends on risk |
| 10 | Post-release | Log/webhook watch, follow-up issues | Depends on risk |

## 1. Idea

State the user problem and the expected outcome. Check [PRD.md](PRD.md) for alignment — features serving neither learners, admins, nor the content pipeline need explicit justification.

## 2. Analysis

- Identify affected domain objects ([DOMAIN_MODEL.md](DOMAIN_MODEL.md)) and flows ([ARCHITECTURE.md](ARCHITECTURE.md) §9–10, §14).
- Find the closest existing feature and read its implementation end-to-end — it defines the pattern you'll follow.
- List consumers of anything you'll change (routes, JSON shapes, events, shared components).

## 3. Planning

For substantial features, write a design doc in `docs/plans/` named `YYYY-MM-DD-<slug>-design.md`. The house style (see `2026-07-11-course-inventory-scheduler-design.md` as the exemplar) includes: purpose, scope in/out, decisions made, assumptions, data model, flows, error handling, testing, phasing.

## 4. Architecture Review

Needed only when introducing: a new layer/pattern, a new external dependency, a new integration, or a change to a canonical rule's owner. Record it as an ADR ([DECISION_RECORDS.md](DECISION_RECORDS.md) format). Otherwise skip.

## 5. Implementation

- Branch: `feat/<slug>` from `main` (or `uat` when the work targets UAT verification first).
- Strict TDD per behavior slice: failing test → minimum code → refactor. See [TESTING_GUIDE.md](TESTING_GUIDE.md).
- Typical backend slice: migration edit (if schema) → factory → Form Request → route → controller → service → feature test.
- Typical frontend slice: Vitest test (component/composable) → page/component → wire via Ziggy/services.
- Follow [CODING_STANDARDS.md](CODING_STANDARDS.md); check [CLAUDE.md § Forbidden Practices](../CLAUDE.md#forbidden-practices).

## 6. Testing

Quality gate (all must pass):

```bash
./vendor/bin/pest
php artisan pint --test
./vendor/bin/phpstan
npm run lint && npm run format:check && npm run lint:naming
npm run test
npm run build
```

Plus manual verification of the actual user flow locally (`php artisan serve` + `npm run dev`). For payment/enrollment/exam changes, verify on UAT before production.

## 7. Review

Open a PR against `main` with: what/why, test evidence, screenshots for UI, and the [PR checklist](../CLAUDE.md#pull-request-checklist). CI (lint, phpstan, tests, security workflows) must be green.

## 8. Documentation

| You changed... | Update |
|---|---|
| Domain objects / relationships | [DOMAIN_MODEL.md](DOMAIN_MODEL.md) |
| A flow, layer, or integration | [ARCHITECTURE.md](ARCHITECTURE.md) |
| Directory structure or import rules | [CODEBASE_GUIDE.md](CODEBASE_GUIDE.md) |
| An operating rule / convention | [CLAUDE.md](../CLAUDE.md) + [CODING_STANDARDS.md](CODING_STANDARDS.md) |
| Made an architectural decision | [DECISION_RECORDS.md](DECISION_RECORDS.md) |
| Vocabulary (new term/status) | [GLOSSARY.md](GLOSSARY.md) |
| A known failure mode / fix | [TROUBLESHOOTING.md](TROUBLESHOOTING.md) |

## 9. Release

Merge → Laravel Cloud deploys the branch's environment (`uat` → UAT, `main` → production). Deployed environments receive **incremental** migrations only. See [OPERATING_MANUAL.md §11–12](OPERATING_MANUAL.md#11-deployment-workflow).

## 10. Post-Release

- Watch `storage/logs` (or Laravel Cloud log stream) and, for commerce changes, gateway dashboards + webhook deliveries.
- Verify the flow once in production for high-risk features.
- File follow-up issues for anything deferred; archive the plan doc to `docs/plans/archive/` when fully delivered (existing convention).
