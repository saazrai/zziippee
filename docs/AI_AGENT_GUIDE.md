# AI Agent Guide

*Version 1.0 · Last updated 2026-07-12*

How AI coding agents (Claude, GPT, Qwen, Gemma, DeepSeek, Mistral, Codex-style) should work in this repository. Written for small context windows: each section stands alone. The condensed rules live in [CLAUDE.md](../CLAUDE.md) — read that first if you read nothing else.

## How to Think

- **The codebase is the source of truth.** Docs (including this one) can lag; when doc and code disagree, trust code and flag the doc.
- **You are extending an existing system, not designing a new one.** Match the patterns already present in the directory you're editing. Novelty is a cost, not a feature.
- **One canonical owner per rule.** Before writing a business rule, search for where it already lives (service, enum, policy). Call it; never copy it.
- **Smallest correct change.** Prefer editing one service method over restructuring a module. Refactors are separate, explicitly-scoped tasks.

## How to Explore

1. Start from the route: find the URL in `routes/*.php` → note the middleware stack → open the controller → follow into services/models.
2. For a domain concept, read [DOMAIN_MODEL.md](DOMAIN_MODEL.md), then the model file (relations + helpers tell you the shape).
3. For a page, map the Inertia name: `Inertia::render('learn/exams/Index')` → `resources/js/pages/learn/exams/Index.vue`.
4. Read one sibling before writing: creating an admin CRUD controller? Read an existing one in `app/Http/Controllers/Admin/Master/` first. Creating a Vue admin page? Read a sibling under `pages/admin/`.

## How to Search

- Route name → definition: `grep -rn "name('admin.users" routes/`
- Where a model is mutated: `grep -rn "Enrollment::create\|->revoke()" app/`
- Frontend usage of an endpoint: `grep -rn "route('api.orders" resources/js/`
- Who listens to an event: check `AppServiceProvider::boot()` (events are wired there, not auto-discovered).
- Which migration owns a table: `ls database/migrations | grep <table>` — every table has exactly one `create_*` file.
- Prefer exact strings from the code (route names, class names) over conceptual keywords.

## How to Modify Code

1. **Write the failing test first** (non-negotiable — see [TESTING_GUIDE.md](TESTING_GUIDE.md)). Pest for HTTP/domain, Vitest for Vue/composables. Run it; confirm it fails for the expected reason.
2. Implement the minimum. Follow the layering: validation → Form Request; logic → service; response → Inertia or `ApiResponse`.
3. Run the focused test, then the quality gate:
   ```bash
   ./vendor/bin/pest --filter=<name>        # fast loop
   ./vendor/bin/pest && php artisan pint --test && ./vendor/bin/phpstan   # before done
   npm run lint && npm run test             # if JS touched
   ```
4. Never claim success without command output proving it.

## How to Avoid Regressions

- Run the Feature tests for every area your change touches, not just the new test (`./vendor/bin/pest tests/Feature/<Area>`).
- Changing a model? Grep for its scopes/helpers usage; `BaseModel` magic (`scopeActive`, slug route keys) means behavior can shift from an added column.
- Changing shared Vue components (`components/shadcn/ui/`, layouts)? They're used by hundreds of pages — check usages before altering props/behavior.
- Changing middleware or `bootstrap/app.php`? The `alias()` call replaces the entire map — never add a second `alias()` call.
- Changing routes? Route order matters (specific before wildcard); run the routes' feature tests.

## Rules by Change Type

### Small changes (≤ ~3 files)
- TDD loop, quality gate, done. No design doc needed.

### Large refactors
- Not started unilaterally. Require: an ADR entry in [DECISION_RECORDS.md](DECISION_RECORDS.md) or a plan doc in `docs/plans/`, green suite before AND after, no behavior change mixed with the refactor.

### Database migrations
- **Read [CLAUDE.md § Migration Rules](../CLAUDE.md#migration-rules-critical--read-before-touching-databasemigrations) first.** Summary: edit the original `create_*` migration; never create bolt-ons; `migrate:fresh --seed` locally to verify; never fresh UAT/prod.
- Update the corresponding factory and seeder in the same change.

### Laravel (backend)
- New endpoint = route (+ correct middleware/throttle) + Form Request + controller method + service logic + feature test.
- Reuse enums for statuses; add `label()` cases when adding enum cases.
- Long-running work → queued job; user feedback via import-run pattern if it's an import.
- Log through `LoggingService` with context arrays; security-relevant events → `security` channel.

### Vue (frontend)
- Naming: PascalCase `.vue`, camelCase `.ts`, lowercase dirs (`npm run lint:naming`).
- `<script setup lang="ts">` with typed `defineProps`. Complex prop shapes get interfaces in `resources/js/types/`.
- Use Ziggy `route('name')`, never hardcoded URLs. Use existing `services/*.ts` for XHR.
- Any `v-html` must be `DOMPurify.sanitize()`d. Tailwind utilities over new CSS files; respect both theme systems (site + admin).

### API changes
- `/api/*` consumers are internal (Inertia pages, PBQ engine, Content Agents). Grep `resources/js/services/` and agent docs for consumers before changing a response shape.
- Keep the `ApiResponse` envelope; keep throttles; remember some groups need `web` middleware for session/CSRF (see comments in `routes/api.php`).

### Breaking changes
- A change is breaking if it alters: a JSON response shape consumed by JS/agents, a route name (Ziggy — grep `route('...')` in `resources/js`), an event payload, a worksheet/Drive convention, or an enum's stored string values. For enums: never change stored values; add new cases.
- Breaking changes require: consumer sweep + simultaneous update of all consumers + tests on both sides.

### Performance
- Eager-load relations on list endpoints (`with([...])`); watch for N+1 in loops over relations.
- Paginate admin lists. Queue anything > a second. Don't add caching speculatively — measure first.

### Security
- Every new route: correct middleware (`auth`, `verified`, `admin`, `enrolled`) + throttle for abusable endpoints.
- Ownership checks on user-scoped resources. Policies for admin-manageable models.
- No secrets/PII in logs, responses, or serialized models (`BaseModel` strips known keys, but don't rely on it). Gateway payloads through `PIIRedaction`.
- Never weaken CSP, CSRF (webhooks already excepted), or signature verification.

### Testing
- See [TESTING_GUIDE.md](TESTING_GUIDE.md). Factories for setup (register in `BaseModel::newFactory()`); `RefreshDatabase` is already applied via `tests/Pest.php`.

### Reviewing
- When reviewing (or receiving review), verify claims against code — run the test, read the line. Agree because it's correct, not because it was suggested.

### Documentation updates
- New model/domain concept → [DOMAIN_MODEL.md](DOMAIN_MODEL.md). Architectural decision → [DECISION_RECORDS.md](DECISION_RECORDS.md). New directory/pattern → [CODEBASE_GUIDE.md](CODEBASE_GUIDE.md). Operating-rule change → [CLAUDE.md](../CLAUDE.md). Keep each fact in one doc; link from others.

## AI Checklist (run before every code change)

```
[ ] I found and read the existing code this change touches (route → controller → service → model)
[ ] I checked for an existing canonical implementation of this rule/behavior
[ ] I know which tests cover this area, and I wrote a failing test first
[ ] Migration change? I edited the original create_* file, no bolt-on
[ ] New/changed route? Middleware + throttle + ownership check decided deliberately
[ ] Response shape changes? I swept all consumers (resources/js, agents)
[ ] I ran: pest (focused + area), pint --test, phpstan  [+ lint/test/build if JS touched]
[ ] I updated the docs that own any changed fact
[ ] My summary reports actual command results, not assumptions
```
