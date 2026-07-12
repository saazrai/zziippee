# Architecture Risk Report — 2026-07-12

Findings from a full-repository documentation pass, ranked by severity. Each item states evidence and impact; remediation sequencing is in [improvement-roadmap-2026-07-12.md](improvement-roadmap-2026-07-12.md). Severity: 🔴 High · 🟠 Medium · 🟡 Low.

## 🔴 High

### H0 — The `docs/` directory is gitignored
`.gitignore:39` (`/docs/`, added in commit `025b258`, 2026-05-27, within an unrelated fix) means no documentation created since May is version-controlled — including the canonical course-inventory design spec that CLAUDE.md cites and this entire engineering-docs suite. Knowledge exists only on one machine; clones and CI never see it. **Fix**: remove the ignore line (add targeted ignores for anything genuinely private, e.g. `docs/superpowers/`), commit the docs.

### H1 — CI test job cannot run against its configured database
`.github/workflows/tests.yml` runs `./vendor/bin/pest --coverage --min=80`, but `phpunit.xml` targets PostgreSQL `127.0.0.1:5432` (`zziippee_test`, user `saaz`) and the workflow defines **no postgres service**; Dusk steps override to SQLite instead. Either CI tests are red/skipped or they run in a configuration production never sees. **Impact**: the 80%-coverage gate and the whole regression backstop may be silently non-functional. Also verify `.github/workflows/phpstan.yml` — its step indentation looks malformed.

### H2 — God controllers / god components
- `app/Http/Controllers/Learn/ExamsController.php` — **1,412 lines**; exam orchestration, state handling, and response shaping in one class despite the `app/Exam` engine subsystem existing.
- `resources/js/pages/learn/study-notes/Show.vue` — **3,224 lines**; `admin/PBQBuilder.vue` — **3,145**; `components/pbq/PBQRenderer.vue` — 1,503; `learn/exams/Exam.vue` — 1,405.
- `app/Services/CurriculumImportService.php` (1,085) and `Admin/Catalog/CourseController.php` (1,065).
**Impact**: highest-traffic, highest-risk surfaces (exams, checkout content, PBQs) are the hardest to modify safely; small-model AI agents will fail here most often.

### H3 — Frontend test coverage is near-zero
~99k lines of TS/Vue across 544 components/pages vs **8 Vitest test files**. The exam player, checkout pages, study-note renderer, and PBQ builder have no JS tests. Dusk (27 files) covers some journeys but is slow and not run locally by default. **Impact**: refactoring H2's giant components is currently unsafe.

### H4 — Business logic embedded in crypto tool controllers
`Tools/JWTController` (690 lines), `AESController` (413), `PGP/ECC/HMAC` similar — cryptographic operations implemented directly in controllers, contradicting the services convention. Includes deliberately offensive-adjacent educational endpoints (`tamper`, `algorithm-confusion`) — fine as teaching tools, but logic this sensitive should be service-isolated and heavily tested.

## 🟠 Medium

### M1 — Duplicate/parallel route surfaces for orders & payments
`/api/orders` + `/api/payments/*` defined in both `routes/web.php` (api-prefix group) and `routes/api.php`; `api.php` contains a comment admitting the duplication. Route collisions resolve by registration order — fragile and confusing for agents. Consolidate to one file.

### M2 — Silent failure modes in the Inertia page resolver
`app.ts`: (a) excluded pages fall back to rendering `./pages/Admin/Dashboard.vue` (path uses a nonexistent capital-`A` directory, saved only by the case-insensitive fallback); (b) case-insensitive resolution masks casing bugs that will surface on Linux builds; (c) glob exclusions for `* 2.vue` macOS duplicate files (`* 2.disabled` files are committed).

### M3 — `BaseModel` attribute-based magic
`getRouteKeyName()` switches to `slug` when the attribute exists; `scopeActive()` picks among `is_active`/`active`/`status` by inspection; factories must be manually registered in a `match`. Adding an innocuous column can change routing/scoping behavior; forgetting factory registration breaks tests obscurely. Documented in ADR-004; deserves guardrail tests.

### M4 — Tracked junk and debug artifacts
Committed: `create-command-`, `debug-flash.test.ts`, `default-cache-store` (root), `* 2.disabled` page duplicates, untracked `tests/Feature/DebugStorageTest.php`, `/debug/auth` route in `web.php` (auth-gated, but leaks `session_id` and exists in production routing). `content/*.xlsx` course sources sit in the working tree.

### M5 — Frontend dependency duplication & legacy weight
`markdown-it` **and** `marked`; `radix-vue` **and** `reka-ui` (successor); `moment` (~70 KB, legacy) alongside `@vueuse`; two theme systems (`theme.css` + `neo-theme.css`, site vs admin theme attributes) with theme logic split between `app.ts`, `config/theme.ts`, and `useTheme`/`useAppearance` composables. Bundle size and agent confusion both suffer.

### M6 — Coverage gate honesty
PHP CI demands 80% coverage (H1 permitting), but heavyweight areas (import services, ExamsController internals, gateway error paths) rely on integration-level assertions; Vitest coverage min is soft (`--min=50` passed as arg to a script that may not enforce). Verify the gates actually bind.

### M7 — Queue/cache on `database` driver in production
Webhooks, imports, scans, and agent assignment all flow through the `jobs` table; cache also DB-backed. Fine at current scale; a load spike (marketing push) contends with OLTP on the same PostgreSQL. No Redis in the active path despite config scaffolding.

## 🟡 Low

- **L1** — `App\Http\Services` namespace for gateways (vs `App\Services`) — historical; documented, keep consistent.
- **L2** — `User` → `PrivacyConsentService` import: only model→service edge; contain as legacy.
- **L3** — `stores/sidebarStore.js` plain JS; `debug-flash.test.ts` at root instead of `tests/js/`.
- **L4** — `AppServiceProvider` closure bindings for constructor-injectable services (`new FilterBuilderService`) — needless; Laravel auto-resolution suffices.
- **L5** — Route-name asymmetries (`tools.ds.*` vs `tools.digital-signature`), inspirational-quote prop shared to every Inertia page (minor payload).
- **L6** — `ExamPolicyResolver` silently downgrades adaptive→linear_locked; correct per ADR-007 but surprising without reading the factory comment.
- **L7** — PayPal gateway implemented but absent from SECURITY.md's primary narrative and unsupported for refunds — clarify product intent or remove.
- **L8** — `phpunit.xml` hardcodes a real-looking local username/password for the test DB; harmless but invites env drift among contributors.

## Test Gaps (summary)

| Area | Gap |
|---|---|
| Exam player (`Exam.vue`, heartbeat/pause/resume) | No JS tests; feature tests cover HTTP only |
| PBQ builder + renderer | Dusk-only, minimal |
| Checkout UI + gateway failure paths | Happy-path weighted |
| Import services (Curriculum 1,085 lines) | Partial unit coverage |
| Scheduler edge cases (agent dies mid-task, double-claim) | `TaskQueue` has tests; race-condition coverage unverified |

## Security Notes

Overall posture is strong (CSP, signature-verified webhooks, timing-safe compares, PII redaction, audited models, rate limiting — see SECURITY.md). Residual concerns: `/debug/auth` (M4), crypto-tool compute endpoints as DoS magnets (throttled 60/min — acceptable), guest PBQ submissions creating unbounded `pbq_attempts` rows (throttled 30/min; consider retention policy), and `AGENT_ENROLLMENT_SECRET` as a single shared enrollment credential (rotation procedure undocumented).

## Performance Notes

- Largest pages (study-notes Show at 3.2k lines) ship heavy single chunks; code-splitting within the page (block-type renderers) would help.
- Morph-heavy question attachment (`resolvedQuestions()` across 5 pivot paths) is the query hot spot for quizzes — watch for N+1 when touching practice flows.
- `database` cache/queue (M7) is the first scale bottleneck; Redis is the pre-provisioned escape hatch.
