# Onboarding

*Version 1.0 · Last updated 2026-07-12*

Goal: productive in one day. Follow top to bottom. Companion docs: [OPERATING_MANUAL.md](OPERATING_MANUAL.md) · [CODEBASE_GUIDE.md](CODEBASE_GUIDE.md) · [TROUBLESHOOTING.md](TROUBLESHOOTING.md).

## 1. Prerequisites

- PHP 8.2+ (project CI uses 8.4), Composer 2
- Node 22 + npm
- **PostgreSQL** running locally (required — tests will not run on SQLite)
- Google Chrome (only for Dusk browser tests)

## 2. Environment Setup

```bash
git clone <repo> zziippee && cd zziippee
composer install
npm install
cp .env.example .env
php artisan key:generate

# Database (match .env / phpunit.xml credentials or adjust them)
createdb zziippee
createdb zziippee_test          # used by Pest (see phpunit.xml)

php artisan migrate:fresh --seed   # seeds roles/permissions, admin users, master data
```

Minimum `.env` for local work: `DB_*` (PostgreSQL), `APP_URL=http://localhost:8000`. Optional until you touch those areas: Razorpay/Stripe test keys, `GOOGLE_SHEETS_CREDENTIALS` (service-account JSON at `storage/app/google/service-account.json`), `BREVO_API_KEY`, AI provider keys (`config/ai.php`), `AGENT_ENROLLMENT_SECRET`.

## 3. Run It

```bash
php artisan serve     # backend on :8000
npm run dev           # Vite on :5173 (separate terminal)
```

Open http://localhost:8000. Log in with the seeded admin (see `database/seeders/AdminUserSeeder.php` for credentials). Admin panel: `/admin`. Queue work runs via the `database` driver — start `php artisan queue:work` when testing imports/webhooks; scheduled jobs need `php artisan schedule:work`.

## 4. Repository Walkthrough (30 minutes, in order)

1. [CLAUDE.md](../CLAUDE.md) — rules of the road (migrations! TDD!).
2. [ARCHITECTURE.md](ARCHITECTURE.md) — layers + the purchase/learning/content flows.
3. [DOMAIN_MODEL.md](DOMAIN_MODEL.md) — the object map.
4. Trace one flow in code: `routes/web.php` home route → `pages/Index.vue` → `/catalog` → `CheckoutController` → `OrderService` → `WebhookController` → `CreateEnrollmentsOnPayment`.
5. Skim `bootstrap/app.php` (middleware) and `AppServiceProvider` (bindings, events, rate limiters).

## 5. Development Workflow

Branch from `main` → TDD loop → quality gate → PR. Details: [FEATURE_DEVELOPMENT.md](FEATURE_DEVELOPMENT.md). The non-negotiables:

- Failing test first, always ([TESTING_GUIDE.md](TESTING_GUIDE.md)).
- Schema changes edit the original `create_*` migration, then `php artisan migrate:fresh --seed` (dev only).
- Before pushing: `./vendor/bin/pest && php artisan pint --test && ./vendor/bin/phpstan && npm run lint && npm run test && npm run build`.

## 6. How to Debug

- **Logs**: `storage/logs/laravel.log`; security events in the security channel; `php artisan pail` for live tailing.
- **Auth state**: `GET /debug/auth` (auth-required JSON dump of user/roles) — dev aid, don't rely on it in tests.
- **DB**: `php artisan tinker` for quick model poking.
- **Frontend**: Vue devtools + the Inertia page object (`$page.props`); flash messages come via shared `flash` props.
- **Failed queue jobs**: `php artisan queue:failed` / `queue:retry all`; import failures land in `*_import_errors` tables and the admin import UIs.

## 7. How to Test

```bash
./vendor/bin/pest                          # all PHP
./vendor/bin/pest tests/Feature/Learn      # one area
./vendor/bin/pest --filter=test_name       # one test
npm run test                               # Vitest
php artisan dusk                           # browser tests (Chrome, app running)
```

## 8. Where Things Live (quick answers)

| Looking for... | Go to |
|---|---|
| A page you saw in the browser | route in `routes/*.php` → `Inertia::render('x/Y')` → `resources/js/pages/x/Y.vue` |
| Business rule | `app/Services/` (search first — it probably exists) |
| Status values | `app/Enums/` |
| Validation | `app/Http/Requests/` |
| Who creates enrollments | `EnrollmentService` via payment events — never controllers |
| Exam mechanics | `app/Exam/` + `Learn/ExamsController` |
| Content pipeline | `app/Services/Inventory/`, `app/Services/Scheduler/`, design doc in `plans/` |
| Shared Vue primitives | `resources/js/components/shadcn/ui/` |

Full map: [CODEBASE_GUIDE.md](CODEBASE_GUIDE.md).

## 9. Your First Change (suggested exercise)

Pick a tiny admin CRUD tweak (e.g. a new column on a master-data index page): write the failing Pest feature test → adjust controller/page → green → quality gate. You'll touch routes, a controller, an Inertia page, and the test suite — the whole loop in miniature.

## 10. How to Avoid the Classic Mistakes

Read [OPERATING_MANUAL.md §16 Common Mistakes](OPERATING_MANUAL.md#16-common-mistakes) and [CLAUDE.md § Forbidden Practices](../CLAUDE.md#forbidden-practices). The three that bite newcomers: bolt-on migrations, business logic in controllers, and testing against the wrong database (it must be `zziippee_test` on PostgreSQL).
