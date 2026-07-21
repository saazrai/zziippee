# Coding Standards

*Version 1.1 · Last updated 2026-07-18*

Canonical standards for all code in this repository. Supersedes `CODING-STANDARDS.md` (kept as a pointer). Enforced by tooling where possible: Pint (`pint.json`, laravel preset), PHPStan level 6 (`phpstan.neon`), ESLint + Prettier (+ tailwind & organize-imports plugins), `npm run lint:naming`. Pint + PHPStan run on staged PHP files via `.husky/pre-commit` (in addition to `.github/workflows/phpstan.yml`/`lint.yml` in CI) — a belt-and-suspenders setup after both gates were separately found silently non-functional for months (see `docs/TROUBLESHOOTING.md` §Composer / PHP). If you ever suspect a gate isn't actually running (no output, instant pass on code you know is broken), verify it directly — `git hook run pre-commit` for the local hook — rather than trusting a green check.

Related: [CLAUDE.md](../CLAUDE.md) (condensed rules) · [AI_AGENT_GUIDE.md](AI_AGENT_GUIDE.md) · [TESTING_GUIDE.md](TESTING_GUIDE.md)

## PHP Conventions

- PHP 8.2+ features encouraged where already used: constructor promotion, readonly properties, `match`, backed enums, first-class callables.
- Declare parameter and return types everywhere; PHPStan level 6 must pass with `treatPhpDocTypesAsCertain: false`.
- PHPDoc only where types can't express it (`@return array<string, mixed>`, generics on factories/collections).
- Formatting is Pint's `laravel` preset — never hand-format against it. `database/seeders/StudyNotes` and `Questions` are excluded (generated content).

## Laravel Conventions

- **Controllers**: thin; one area namespace (see [CODEBASE_GUIDE.md](CODEBASE_GUIDE.md)). Web → `Inertia::render('area/Page')`; API → JSON via `ApiResponse`. Never mix in one controller method.
- **Validation**: Form Requests in `app/Http/Requests/<Area>/`. No inline `$request->validate()` in new code.
- **Business logic**: services in `app/Services/` (payment gateways in `app/Http/Services/`). One concern per service; inject via constructor; register bindings in `AppServiceProvider` only when construction needs configuration.
- **Models**: extend `BaseModel`; explicit `$fillable`; casts via `casts()` method (new style) or `$casts`; relations with return types (`: BelongsTo`, not bare); helper predicates (`isPaid()`) over status string checks. Register factories in `BaseModel::newFactory()`. Untyped relation methods aren't just a lint nit — Larastan can't see them as relations at all without a native return type, which cascades into unrelated "undefined property"/"relation not found" errors everywhere the relation is used (see `docs/TROUBLESHOOTING.md` §Composer / PHP).
- **Enums**: string-backed, in `app/Enums/`, with `label()`, `values()`, `options()` helpers. Never compare against bare status strings; never change stored enum values.
- **Events**: explicit registration in `AppServiceProvider::boot()` (no auto-discovery reliance).
- **Migrations**: consolidated `create_*` files only — full rules in [CLAUDE.md](../CLAUDE.md#migration-rules-critical--read-before-touching-databasemigrations).
- **Routes**: named `domain.resource.action` (`admin.catalog.vendors.index`, `learn.exams.start`); throttles declared at the route; specific routes before wildcard siblings.
- **Config**: `env()` only inside `config/*.php`; app code reads `config('key')`.

## Vue Conventions

- Vue 3 `<script setup lang="ts">` exclusively.
- Typed `defineProps<{...}>()` / `defineEmits`; complex shapes as interfaces in `resources/js/types/`.
- State: component-local `ref`/`reactive`; cross-component → Pinia store; server data → Inertia props. No ad-hoc global state.
- HTTP: Inertia `router`/`useForm` for navigation and form posts; `resources/js/services/*.ts` (axios) for JSON endpoints. **No axios calls directly in components.**
- Routes via Ziggy `route('name', params)` — never hardcoded URL strings.
- `v-html` requires `DOMPurify.sanitize()`. Markdown via markdown-it with `html: false`.
- Imports use the `@/` alias only — no relative `../../` paths. Case-sensitive paths (Linux builds fail on case mismatch: `@/components/...`, not `@/Components/...`).

## TypeScript Conventions

- `strict` toolchain: ESLint typescript config + `vue-tsc` in `npm run validate`. Avoid `any`; prefer `unknown` + narrowing.
- Shared/global types in `resources/js/types/`; Ziggy types generated (`ziggy.d.ts`).
- Files camelCase (`useExamTimer.ts`); Vue files PascalCase (`PBQCard.vue`); directories lowercase — enforced by `npm run lint:naming`.

## Tailwind Conventions

- Tailwind 4 utilities only; no inline `style=` attributes (also blocked by CSP in places); no new bespoke CSS files — extend `resources/css/*.css` theme layers if truly needed.
- Class order handled by prettier-plugin-tailwindcss.
- House style: `rounded-2xl` for cards/surfaces; support both site theme (`.dark`/`data-theme`) and admin theme (`data-admin-theme`) when styling shared components.
- Compose variants with `cn()` (`lib/utils.ts`) and class-variance-authority as done in `components/shadcn/ui/`.

## Naming Summary

| Thing | Convention | Example |
|---|---|---|
| PHP class / enum | PascalCase | `WorksheetStatisticsService` |
| PHP method | camelCase | `enrollUserFromOrder` |
| DB table/column | snake_case | `study_note_blocks.sort_order` |
| Route name | dot.notation | `learn.exams.results` |
| Vue file | PascalCase.vue | `PBQRenderer.vue` |
| TS file | camelCase.ts | `orderService.ts` |
| JS directory | lowercase | `study-notes/` |
| Migration | `create_x_table` only | `create_orders_table` |
| Events / Listeners / Jobs | `XxxEvent` / verb-phrase / `XxxJob` | `PaymentConfirmedEvent`, `CreateEnrollmentsOnPayment`, `ExpireUnpaidOrdersJob` |

## Comments

- Prefer self-documenting names over comments; keep functions small and single-purpose.
- Comment only constraints code can't express: route-ordering requirements, middleware quirks, canonical-source pointers (existing style: see `routes/api.php`).
- No commented-out code; delete it (git remembers).

## Error Handling

- Fail fast with explicit exceptions; domain exceptions where meaningful (`AIGenerationException`).
- Controllers: let framework exceptions render (404 via model binding, 403 via `authorize`/`abort_if`); don't wrap everything in try/catch.
- Services doing external I/O (gateways, Drive, AI providers) catch provider exceptions, log with context, and return/raise a domain-level result — never leak raw SDK payloads to responses.
- Import pipelines record failures as `*_import_errors` rows instead of aborting the whole run.

## Logging

Use `LoggingService` with structured context arrays; full guide: [LOGGING-GUIDE.md](LOGGING-GUIDE.md).

- Include ids (`user_id`, `order_id`), never PII beyond what's operationally needed, never secrets/tokens.
- Security events (auth failures, admin-access denials) → `security` channel (see `AdminAccess` for the pattern).

## Validation

- All request input validated via Form Requests, including admin endpoints.
- Server is authoritative for money: prices come from `ProductPrice`, never from client input.
- File uploads via `FileUploadService`; SVG uploads are rejected.

## Database Access

- Eloquent only — no `DB::raw`/hand-written SQL in controllers; complex queries live in services or model scopes.
- Eager-load (`with(...)`) on list pages; select only needed columns for embedded relations (see the home route's `course:id,name,code,vendor_id` pattern).
- Transactions around multi-model writes (order + items + payment).
- No direct DB queries from the frontend layer, ever (obvious, but historically stated).

## Performance

- Paginate all admin index pages; limit public lists.
- Queue anything slow (imports, webhook processing, scans). Sync queue only in tests.
- Heavy compute endpoints get throttles (crypto tools 60/min).
- Frontend: pages are code-split via the Inertia glob; avoid importing heavyweight libs into shared layouts.

## Security

Full policy: [../.github/SECURITY.md](../.github/SECURITY.md). In-code essentials:

- Middleware stack correct on every new route; ownership checks on user-scoped resources; policies for admin-managed models.
- CSRF on all state-changing web routes (webhooks are the only registered exceptions); signature verification on all webhooks; timing-safe comparisons (`hash_equals`).
- `PIIRedaction` before persisting gateway payloads or exporting user data.
- Never disable CSP; never echo secrets; `BaseModel` strips sensitive keys from serialization but is a safety net, not a design.

## Accessibility

- Interactive elements are real `<button>`/`<a>`; keyboard operability for drag-and-drop alternatives (PBQ builder provides dropdown interaction).
- Form inputs labeled (@tailwindcss/forms styling); color is never the only signal; maintain contrast in both themes.
- Headless/reka-ui primitives already handle focus management — prefer them over hand-rolled popovers/menus.

## Testing Expectations

- TDD (Red → Green → Refactor) for every feature and bugfix — details in [TESTING_GUIDE.md](TESTING_GUIDE.md).
- CI enforces PHP coverage ≥ 80%; services and core logic must have direct tests; every HTTP endpoint has at least a happy-path + authorization feature test.

## Forbidden (carried forward, still binding)

- Bolt-on migrations · relative imports · inline styles · direct DB queries in the view layer · deleting existing functionality without approval · disabling CSRF/auth/validation · magic status strings instead of enums.
