# Testing Guide

*Version 1.0 · Last updated 2026-07-12*

Testing philosophy, layers, and mechanics. TDD is mandatory in this repository — see the workflow below. Related: [CODING_STANDARDS.md](CODING_STANDARDS.md) · [AI_AGENT_GUIDE.md](AI_AGENT_GUIDE.md).

## Philosophy

- **Tests are written first** (Red → Green → Refactor). A bugfix starts with a regression test that fails on current code. Implementation code without a prior failing test is a process violation.
- Tests run against **real PostgreSQL** (`zziippee_test`) with `RefreshDatabase` — high production parity by design (ADR-009).
- Test behavior through the closest realistic boundary: HTTP feature tests for flows, unit tests for pure logic, component tests for Vue.

## Test Pyramid (as practiced here)

```
        Browser (Dusk)          tests/Browser/   ~27 files — critical user journeys, tools
      Feature (Pest+HTTP)       tests/Feature/   ~85 files — THE WORKHORSE: routes, authz, flows
    Unit (Pest)                 tests/Unit/      ~25 files — services, enums, jobs, models
  JS (Vitest, jsdom)            tests/js/        components, composables, terminal
```

**Default choice**: Pest **Feature** test for anything with an HTTP surface or domain flow; **Unit** for pure logic (e.g. services holding canonical rules like `WorksheetStatisticsService`); **Vitest** for Vue components/composables; **Dusk** only for genuinely browser-dependent behavior (drag-and-drop, terminal).

## Setup & Configuration

- `tests/Pest.php` binds `TestCase` + `RefreshDatabase` to `Feature/` and `Unit/`, and `DuskTestCase` to `Browser/` — you never add the trait yourself.
- `phpunit.xml` defines the test env: `zziippee_test` DB, `array` cache/mail, `sync` queue, auditing ON, bcrypt rounds 4, `AGENT_ENROLLMENT_SECRET=test-agent-enrollment-secret`.
- Vitest: `vite.config.ts` `test` block — jsdom, globals, setup file `tests/js/setup.ts`, coverage to `tests/coverage`.

## Writing PHP Tests (Pest)

```php
it('revokes enrollments when a refund is processed', function () {
    $order = Order::factory()->paid()->create();          // factories, not manual inserts
    $enrollment = Enrollment::factory()->for($order)->create();

    event(new RefundProcessedEvent($order));

    expect($enrollment->fresh()->isRevoked())->toBeTrue();
});
```

Conventions:
- Factories for all setup; states for variants. **Register new factories in `BaseModel::newFactory()`** or `factory()` returns null.
- Seeders are not run per-test; seed the specific rows the test needs (roles/permissions tests call the seeder explicitly where required).
- Test authorization explicitly: every new route gets at least (a) happy path, (b) unauthenticated/unauthorized rejection, (c) ownership/enrollment boundary where applicable.
- Feature tests hit routes by name: `$this->get(route('learn.exams.index', $product))`.
- Time-sensitive logic: freeze with `travel()`/`Carbon::setTestNow()`.

## Writing JS Tests (Vitest)

```ts
import { mount } from '@vue/test-utils';
import AppShell from '@/components/AppShell.vue';

it('renders slot content', () => {
    const wrapper = mount(AppShell, { slots: { default: 'hello' } });
    expect(wrapper.text()).toContain('hello');
});
```

- Location mirrors source: `tests/js/components/`, `tests/js/composables/`, `tests/js/terminal/`, `tests/js/pages/`.
- jsdom + globals are on; Ziggy/Inertia need stubbing (see existing tests + `tests/js/setup.ts` for patterns).

## Browser Tests (Dusk)

- `tests/Browser/` with page objects in `Browser/Pages/`; screenshots/console output land in `Browser/screenshots|console`.
- Run: app serving locally, then `php artisan dusk` (headless per `DUSK_HEADLESS=true`; chromedriver pinned in package.json).
- Reserve for flows Pest can't cover (real drag-and-drop, terminal interaction, multi-page journeys).

## Factories, Seeders, Fixtures

- **Factories** (`database/factories/`, 30): the unit of test data. Keep them minimal-valid; add states for meaningful variants (`->paid()`, `->revoked()`).
- **Seeders**: reference/master data for running the app (`DatabaseSeeder` chain). Tests that need roles call `RolesAndPermissionsSeeder` explicitly.
- **Fixtures**: PBQ/worksheet JSON payloads belong next to their tests; prefer building via factories where a model exists.

## Running Tests

```bash
./vendor/bin/pest                              # everything (Feature+Unit; Browser excluded unless dusk env ready)
./vendor/bin/pest tests/Feature/Storefront     # one directory
./vendor/bin/pest --filter='revokes enrollments'
./vendor/bin/pest --coverage --min=80          # what CI runs
npm run test / npm run test:watch / npm run test:coverage
php artisan dusk
```

## Coverage Expectations

- **PHP: ≥ 80% enforced in CI** (`tests.yml`). Don't game it — cover the branches that matter (authz denials, failure paths, enum transitions).
- **JS**: coverage tracked in CI; the suite is young (8 files vs ~100k LOC) — every new component/composable ships with tests, and touching an untested one means adding at least a characterization test.

## Regression Prevention

- Every bug gets a permanently-named regression test before the fix.
- Sweep the bug class: a missing ownership check or unescaped render is rarely unique — grep siblings and cover them too.
- Changed a shared component/service? Run the full directory of dependent tests, not just your new one.
- CI is the backstop, not the first line: the full local quality gate (pest + pint + phpstan + eslint + vitest + build) runs before every push.
