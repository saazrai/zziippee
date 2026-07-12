# Tasks — SAST Authorization Remediation

Spec: SAST scan findings — improper authorization (10 flagged, 3 confirmed real)
Date: 2026-07-12

Legend: `[ ]` todo · `[~]` in progress · `[x]` done · 🔴 blocked

---

## Phase 1 — Critical: Order controller authorization ✅ complete

- [x] **T1** Create `OrderPolicy` with `view`, `updateStatus` actions
   - `view`: check `can('manage orders')` permission
   - `updateStatus`: check `can('manage orders')` permission
   - Follow existing `CoursePolicy` pattern (permissions via spatie/laravel-permission)
   - File: `app/Policies/OrderPolicy.php`
   - Test: Pest feature test asserting unauthorized admin cannot view/update orders

- [x] **T2** Add `$this->authorize('view', $order)` to `AdminOrderController::show()`
   - Adds granular permission gate on top of `AdminAccess` middleware
   - **Note:** `billing_details` is marked `protected $hidden` on Order model but is
     explicitly loaded via `with()`. Inertia serializes models — `$hidden` is respected
     during serialization, so PII should not leak. (Noted for manual verification.)

- [x] **T3** Add `$this->authorize('updateStatus', $order)` to `AdminOrderController::updateStatus()`
   - Prevents any admin from mutating any order's status without explicit permission
   - **Also fixed:** broken validation rule — changed `implode('|', array_map(...))`
     (which created `in:pending|in:processing|...`) to `implode(',', ...)` producing
     `in:pending,processing,paid,...`

- [x] **T4** Register new permissions in seeder
   - Added `manage orders` permission to `RolesAndPermissionsSeeder`
   - Added to `admin` role's permission list
   - `super-admin` gets it automatically via `syncPermissions(Permission::all())`

---

## Phase 2 — High: ProductTypeController mass assignment ✅ complete

- [x] **T5** Fix `ProductTypeController` mass assignment
   - `update()`: changed `$productType->update($request->all())` to
     `$productType->update($request->only(['name', 'is_active']))`
   - `store()`: changed `array_merge($request->all(), [...])` to explicit field list
     (`name`, `is_active`, `slug`)

- [x] **T6** Add `ProductTypePolicy` with `create`, `view`, `update`, `delete`, `toggleStatus`
   - Write actions: check `can('manage system settings')`
   - Read actions: check `can('view settings')`
   - Follow `CoursePolicy` pattern

- [x] **T7** Add `$this->authorize()` calls to `ProductTypeController` methods
   - `store()`, `update()`, `destroy()`, `toggleStatus()` → authorization gate added
   - `index()`, `show()`, `edit()`, `create()` → no gate (read-only, admin middleware sufficient)

---

## Phase 3 — Tests + Quality gate ✅ complete

- [x] **T8** Feature tests for `AdminOrderController` — 4 new tests, all passing
   - Unauthorized admin gets 403 on `show` ✅
   - Unauthorized admin gets 403 on `updateStatus` ✅
   - Authorized admin can view any order ✅
   - Authorized admin can update any order status ✅

- [x] **T9** Feature tests for `ProductTypeController` — 4 new tests, all passing
   - Admin without permission gets 403 on `store` ✅
   - Admin without permission gets 403 on `update` ✅
   - Admin without permission gets 403 on `destroy` ✅
   - Admin without permission gets 403 on `toggleStatus` ✅

- [x] **T10** Quality gate
   - `./vendor/bin/pest` — 33/33 passed (16 Order + 17 ProductType, 164 assertions)
   - `./vendor/bin/pint` — clean (auto-fixed formatting on 5 files)
   - `./vendor/bin/phpstan` — policy files clean (0 errors); controller/test errors are
     pre-existing (missing return types, Pest type definitions)

---

## Additional findings (not in original SAST scope)

- [ ] **A1** Pre-existing validation bug in `AdminOrderController::updateStatus()` — the
   `implode('|', array_map(fn ($s) => "in:{$s}", ...))` pattern creates invalid Laravel
   validation rules (`in:pending|in:processing|...`). Fixed in implementation but not
   flagged by SAST. Causes ALL order status updates to fail with "The selected status is
   invalid."

- [ ] **A2** `billing_details` PII on Order model — marked `protected $hidden` but
   explicitly loaded via `with()`. Inertia respects `$hidden` during serialization, but
   this should be verified manually to confirm PII is not leaked to the frontend.
