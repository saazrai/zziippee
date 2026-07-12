# Improvement Roadmap — 2026-07-12

Sequenced recommendations from the documentation + risk pass. Each item is tagged **[DOCS]** (documentation work) or **[CODE]** (code change — follows TDD + normal review). Risk references: [architecture-risk-2026-07-12.md](architecture-risk-2026-07-12.md).

## Immediate (this week — small, high leverage)

0. **[DOCS] Un-ignore `docs/` (H0).** Remove `/docs/` from `.gitignore` (keep targeted ignores for anything private, e.g. `docs/superpowers/`), then commit the documentation suite and the course-inventory design spec. Everything else in this roadmap assumes the docs are actually in the repo.
1. **[CODE] Fix CI test database (H1).** Add a postgres service to `.github/workflows/tests.yml` matching `phpunit.xml` (or parameterize DB env in the workflow); verify `phpstan.yml` YAML actually parses/runs. Until this is green, the coverage gate is fiction.
2. **[CODE] Delete tracked junk (M4).** Remove `create-command-`, `debug-flash.test.ts` (or move under `tests/js/`), `default-cache-store`, `* 2.disabled` page files (and then the `app.ts` glob exclusions), and decide `tests/Feature/DebugStorageTest.php` (commit properly or delete). Remove `/debug/auth` or gate it to local env.
3. **[DOCS] Add a root `README.md`** — one screen: what the product is, stack badges, link to `docs/ONBOARDING.md` and `CLAUDE.md`.
4. **[CODE] Consolidate order/payment routes (M1)** into one file; delete the acknowledged duplicates; feature tests assert the surviving names.
5. **[CODE] Fix the `app.ts` fallback path casing** (`pages/Admin/Dashboard.vue` → `pages/admin/Dashboard.vue`) and log-and-404 instead of silently rendering the dashboard for excluded pages (M2).

## Short-term (2–6 weeks)

6. **[CODE] Vitest for the money paths (H3).** Characterization tests for `Exam.vue` (timer/heartbeat/pause), checkout pages, and `PBQRenderer` before any refactor of them. Raise and enforce the Vitest coverage floor.
7. **[CODE] Extract crypto-tool logic to services (H4).** One service per tool (`app/Services/Tools/…`), controllers become thin; port existing behavior under tests first.
8. **[CODE] Split `ExamsController` (H2, first slice).** Move state transitions and response shaping into the existing `app/Exam` + `Exam*` services; target < 400 lines; behavior frozen by the current feature tests.
9. **[CODE] Drop duplicate frontend deps (M5):** pick `markdown-it` (already CSP-aligned with `html:false`) and remove `marked`; finish `radix-vue` → `reka-ui` migration; replace `moment` with date-fns or native `Intl`.
10. **[DOCS] Content Agent runbook + API reference** (register/heartbeat/claim/result payloads, token rotation, `AGENT_ENROLLMENT_SECRET` rotation procedure).
11. **[CODE] Guardrail tests for `BaseModel` magic (M3):** tests pinning slug-routing and `scopeActive` behavior per model that relies on them; a test asserting every model with a factory file is registered in `newFactory()`.

## Medium-term (1–3 months)

12. **[CODE] Decompose the giant Vue pages (H2):** `study-notes/Show.vue` → per-block-type child components (renderers already partially exist in `components/study-notes/`); `PBQBuilder.vue` → canvas/palette/inspector modules. Each extraction preceded by tests (item 6).
13. **[CODE] Unify the theming system (M5):** one source of truth for theme state (single composable), collapse `theme.css`/`neo-theme.css` layering, keep site/admin as variants not parallel systems.
14. **[CODE] Move queue+cache to Redis (M7)** in Laravel Cloud before the next marketing push; config is already scaffolded.
15. **[CODE] Convert `sidebarStore.js` to TS (L3);** remove redundant `AppServiceProvider` closure bindings (L4).
16. **[DOCS] Study-note block schema reference + ADMIN-GUIDE** (admin panel user guide, referenced by legacy docs but never written).
17. **[CODE] PBQ attempt retention policy** — scheduled pruning/anonymization of guest `pbq_attempts` (Security note).

## Long-term (3+ months / strategic)

18. **[CODE] CAT (adaptive) exam engine** — the seam exists (`ExamEngineInterface`, `ExamPolicyResolver` downgrade); implementing it removes the silent adaptive→linear behavior (L6).
19. **[CODE] Decide PayPal (L7):** productionize (refunds, SECURITY.md, tests) or delete the gateway class.
20. **[CODE] Import pipeline consolidation:** seven near-identical ImportRun/ImportError/SSE stacks (vendor/course/product/product-type/curriculum/concept/question) → one generic import-run framework; big win for maintainability, only after test coverage of current behavior.
21. **[DOCS→CODE] Public API strategy:** if a mobile app or partner integrations ever land, design a versioned token-auth API deliberately (ADR-001 consequence) instead of exposing the current session-oriented `/api`.
22. **[CODE] Coverage honesty pass (M6):** make the Vitest threshold binding in CI, add mutation-testing spot checks on `OrderService`/`EnrollmentService`/`WorksheetStatisticsService`.

## Sequencing Principles

- Documentation items are safe to do anytime; code items follow TDD and the [feature lifecycle](../FEATURE_DEVELOPMENT.md).
- Nothing in "Medium/Long" that refactors a surface listed in H2/H3 starts before its characterization tests (items 6, 11) exist.
- No architectural rewrites for preference: every [CODE] item above fixes a defect, a risk, or an acknowledged inconsistency — not style.
