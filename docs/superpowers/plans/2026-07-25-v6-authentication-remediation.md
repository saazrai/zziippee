# V6 Authentication Remediation Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Close all 9 Gap/Partial findings from the `V6 Authentication` chapter of `docs/ASVS_5.0_Design_Coding_Controls.md` (ASVS controls 6.1.1, 6.1.2, 6.2.5, 6.2.11, 6.3.1, 6.3.2, 6.3.3, 6.4.1, 6.4.3).

**Architecture:** No new architectural layers. Password-policy and seeder fixes are small, targeted edits. MFA is implemented as TOTP (RFC 6238) using `pragmarx/google2fa` (core algorithm, framework-agnostic) + `bacon/bacon-qr-code` (QR rendering), following this app's existing hand-rolled Inertia auth pattern (`AuthenticatedSessionController`, `routes/auth.php`, `routes/settings.php`) rather than pulling in Laravel Fortify. MFA is **opt-in for regular users, mandatory for admin-panel access** (agreed rollout).

**Tech Stack:** Laravel 13, PHP 8.2+, Inertia.js v3 + Vue 3 + TypeScript, Pest 4, PostgreSQL.

## Global Constraints

- TDD mandatory: write the failing Pest/Vitest test before implementation code (per `CLAUDE.md`).
- No bolt-on migrations (`add_*`) — edit the original `create_*_table` migration. For UAT/prod (real data, can't `migrate:fresh`), an additional incremental migration is required to apply the same change to already-provisioned databases; guard it with `Schema::hasColumn()` checks so it's safe to run in dev too.
- Validation lives in Form Requests, not inline in controllers.
- Business logic lives in Services where non-trivial; simple CRUD-style settings updates stay in thin controllers, matching the existing `PasswordController`/`ProfileController` pattern.
- Run `./vendor/bin/pest`, `php artisan pint --test`, and `./vendor/bin/phpstan` before every commit.
- Mobile app (`app/Http/Controllers/Api/V1/AuthController.php`) MFA parity is **out of scope** for this plan — the mobile client would need a coordinated app-store release. Only Task 3 (mobile password-reset token leak) touches the mobile API; it's a pure backend fix with no client-side contract change beyond removing a field from the response.

---

### Task 1: Fix password composition policy (ASVS 6.2.5)

ASVS 6.2.5 explicitly **forbids** mandatory password composition rules (no required mix of upper/lower/number/symbol) — only length and breach-checking should be enforced. The current policy requires all four, which is a direct contradiction.

**Files:**
- Modify: `app/Providers/AuthServiceProvider.php`
- Modify: `tests/Feature/Auth/PasswordPolicyTest.php`
- Modify: `resources/js/pages/settings/Password.vue:26-70` (strength meter, not a hard requirement — becomes informational only)
- Modify: `resources/js/pages/auth/Register.vue` (remove any composition-requirement copy, if present)

**Interfaces:**
- Consumes: nothing new.
- Produces: `Password::defaults()` remains the single source of truth for password validation, used by `RegisterUserRequest`, `UpdatePasswordRequest`, `NewPasswordController`, `AuthController::updatePassword`/`resetPassword` — no signature changes, only the rule chain changes.

- [ ] **Step 1: Write the failing test — policy no longer requires composition**

Replace the four composition-requiring tests in `tests/Feature/Auth/PasswordPolicyTest.php` with tests asserting composition is *not* required:

```php
<?php

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

test('password policy enforces 12 character minimum', function () {
    $validator = Validator::make(['password' => 'Short1!'], [
        'password' => ['required', Password::defaults()],
    ]);

    expect($validator->fails())->toBeTrue();
    expect($validator->errors()->first('password'))->toContain('at least 12 characters');
});

test('password policy does not require mixed case', function () {
    $validator = Validator::make(['password' => 'alllowercasepassphrase'], [
        'password' => ['required', Password::defaults()],
    ]);

    expect($validator->passes())->toBeTrue();
});

test('password policy does not require numbers', function () {
    $validator = Validator::make(['password' => 'nonumbershereatall'], [
        'password' => ['required', Password::defaults()],
    ]);

    expect($validator->passes())->toBeTrue();
});

test('password policy does not require symbols', function () {
    $validator = Validator::make(['password' => 'nosymbolshereatall12'], [
        'password' => ['required', Password::defaults()],
    ]);

    expect($validator->passes())->toBeTrue();
});

test('password policy accepts any composition of at least 12 characters', function () {
    $passwords = [
        'correcthorsebatterystaple',
        'MyS3cur3P@ssw0rd!',
        '123456789012',
        'ALLCAPSNOTHINGELSE',
    ];

    foreach ($passwords as $password) {
        $validator = Validator::make(['password' => $password], [
            'password' => ['required', Password::defaults()],
        ]);

        expect($validator->passes())->toBeTrue("Password '{$password}' should be valid");
    }
});

test('password policy still rejects breached passwords', function () {
    $validator = Validator::make(['password' => 'password12345'], [
        'password' => ['required', Password::defaults()],
    ]);

    expect($validator->fails())->toBeTrue();
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `./vendor/bin/pest tests/Feature/Auth/PasswordPolicyTest.php`
Expected: FAIL — `password policy does not require mixed case` fails because the current `->mixedCase()->letters()->numbers()->symbols()` chain rejects `alllowercasepassphrase`.

- [ ] **Step 3: Remove composition requirements from the policy**

In `app/Providers/AuthServiceProvider.php`, replace the `boot()` method body:

```php
    public function boot(): void
    {
        // ASVS 5.0 V6.2.5: passwords of any composition must be permitted —
        // no rules limiting character types. Only length + breach-checking enforced.
        Password::defaults(function () {
            return Password::min(12)
                ->uncompromised();
        });
    }
```

Update the class doc comment above `boot()` to match (remove the "3 of: uppercase, lowercase, numbers, special characters" line).

- [ ] **Step 4: Run test to verify it passes**

Run: `./vendor/bin/pest tests/Feature/Auth/PasswordPolicyTest.php`
Expected: PASS (6 tests)

- [ ] **Step 5: Update the frontend strength meter to be informational, not blocking**

In `resources/js/pages/settings/Password.vue`, the submit button is currently disabled unless `passwordStrength.score < 3`. Change line ~358:

```diff
-                                    :disabled="form.processing || passwordStrength.score < 3 || !passwordsMatch"
+                                    :disabled="form.processing || form.password.length < 12 || !passwordsMatch"
```

The strength meter itself (score/feedback/color) can stay as an informational nudge — it no longer blocks submission on composition, only on the real 12-char minimum enforced server-side.

- [ ] **Step 6: Check the registration page for composition-requirement copy**

Read `resources/js/pages/auth/Register.vue` and remove any text/validation hints claiming uppercase/lowercase/number/symbol are required (e.g. a requirements checklist). Keep only the 12-character minimum hint.

- [ ] **Step 7: Run the full auth test suite and quality gate**

Run: `./vendor/bin/pest tests/Feature/Auth/ && php artisan pint --test app/Providers/AuthServiceProvider.php && ./vendor/bin/phpstan analyse app/Providers/AuthServiceProvider.php`
Expected: all PASS

- [ ] **Step 8: Commit**

```bash
git add app/Providers/AuthServiceProvider.php tests/Feature/Auth/PasswordPolicyTest.php resources/js/pages/settings/Password.vue resources/js/pages/auth/Register.vue
git commit -m "fix: stop requiring password character composition (ASVS 6.2.5)"
```

---

### Task 2: Fix seeded admin credential (ASVS 6.4.1, 6.3.2)

The seeder currently creates the super-admin account with a hardcoded, non-expiring password (`Hash::make('Password')`). Fix: generate a cryptographically random password that nobody knows, so the account is only accessible via the existing "Forgot Password" flow (already secure, already tested) — no new column, no new middleware, no new forced-reset system (YAGNI).

**Files:**
- Modify: `database/seeders/AdminUserSeeder.php`
- Test: `tests/Unit/Seeders/AdminUserSeederTest.php` (new)

**Interfaces:**
- Consumes: `Illuminate\Support\Str::random()`, `Hash::make()` (already imported).
- Produces: no new public interface — behavior-only change.

- [ ] **Step 1: Write the failing test**

```php
<?php

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Support\Facades\Hash;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('seeded admin password is not the literal default and is not guessable', function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->seed(AdminUserSeeder::class);

    $admin = User::where('email', 'saaz.rai@gmail.com')->firstOrFail();

    expect(Hash::check('Password', $admin->password))->toBeFalse();
});

test('seeding the admin user twice does not reset an already-changed password', function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->seed(AdminUserSeeder::class);

    $admin = User::where('email', 'saaz.rai@gmail.com')->firstOrFail();
    $admin->update(['password' => Hash::make('a-real-password-the-admin-chose')]);

    $this->seed(AdminUserSeeder::class);

    $admin->refresh();
    expect(Hash::check('a-real-password-the-admin-chose', $admin->password))->toBeTrue();
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `./vendor/bin/pest tests/Unit/Seeders/AdminUserSeederTest.php`
Expected: FAIL on the first test — `Hash::check('Password', $admin->password)` is currently `true`.

- [ ] **Step 3: Generate a random password in the seeder**

In `database/seeders/AdminUserSeeder.php`, change the `firstOrCreate` call:

```php
            $superAdmin = User::firstOrCreate(
                ['email' => 'saaz.rai@gmail.com'], // Search criteria
                [
                    'name' => 'Saaz Rai',
                    // Random, unknown password — this account is only ever accessed via the
                    // "Forgot Password" flow (Password::sendResetLink), never this literal value.
                    'password' => Hash::make(Str::random(40)),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );
```

Add `use Illuminate\Support\Str;` to the top of the file.

`firstOrCreate` already guarantees the password-generation branch only runs when the row doesn't exist yet, so re-running the seeder never overwrites an admin's real password (Step 2's second test covers this).

- [ ] **Step 4: Run test to verify it passes**

Run: `./vendor/bin/pest tests/Unit/Seeders/AdminUserSeederTest.php`
Expected: PASS (2 tests)

- [ ] **Step 5: Document the recovery path**

Add a comment block above the `firstOrCreate` call explaining how to actually log in as this account post-seed:

```php
            // To access this account after seeding, use "Forgot Password" at /forgot-password
            // with this email address — there is no known password for this account by design.
```

- [ ] **Step 6: Run quality gate**

Run: `php artisan pint --test database/seeders/AdminUserSeeder.php && ./vendor/bin/phpstan analyse database/seeders/AdminUserSeeder.php`
Expected: PASS

- [ ] **Step 7: Commit**

```bash
git add database/seeders/AdminUserSeeder.php tests/Unit/Seeders/AdminUserSeederTest.php
git commit -m "fix: seed admin account with a random unknown password (ASVS 6.4.1, 6.3.2)"
```

---

### Task 3: Stop leaking the mobile password-reset token (ASVS 6.4.3)

`AuthController::forgotPassword` currently returns the raw password-reset token directly in the JSON response body to anyone who submits a known/guessable email — no proof of mailbox ownership required. Fix: send the token via email (mirroring the web flow's `Password::sendResetLink`) instead of returning it.

**Files:**
- Modify: `app/Http/Controllers/Api/V1/AuthController.php:309-335` (`forgotPassword`)
- Test: `tests/Feature/Api/V1/PasswordResetTest.php` (new, or extend if a similar file exists — check first)

**Interfaces:**
- Consumes: `Illuminate\Support\Facades\Password` (already used elsewhere in the file for `Password::createToken`).
- Produces: `forgotPassword` response no longer contains `reset_token`; `resetPassword` (the sibling endpoint) is unchanged — it still validates a token, just one the user now receives by email instead of API response.

- [ ] **Step 1: Write the failing test**

```php
<?php

use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Illuminate\Auth\Notifications\ResetPassword;

test('mobile forgot password does not return the raw reset token', function () {
    Notification::fake();

    $user = User::factory()->create(['email' => 'reset-me@example.com']);

    $response = $this->postJson('/api/v1/auth/forgot-password', [
        'email' => 'reset-me@example.com',
    ]);

    $response->assertOk();
    $response->assertJsonMissing(['reset_token']);
    $response->assertJsonMissingPath('data.reset_token');

    Notification::assertSentTo($user, ResetPassword::class);
});

test('mobile forgot password returns the same generic response for unknown emails', function () {
    Notification::fake();

    $response = $this->postJson('/api/v1/auth/forgot-password', [
        'email' => 'nobody-registered@example.com',
    ]);

    $response->assertOk();
    $response->assertJsonMissing(['reset_token']);
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `./vendor/bin/pest --filter="mobile forgot password"`
Expected: FAIL — the current response includes `reset_token` in the JSON body.

- [ ] **Step 3: Rewrite `forgotPassword` to send an email instead of returning the token**

Replace the method body in `app/Http/Controllers/Api/V1/AuthController.php`:

```php
    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Always respond identically regardless of whether the email exists,
        // and always deliver the token via email — never in the API response
        // (ASVS 5.0 V6.4.3: the reset process must require proof of mailbox
        // ownership, not just knowledge of the email address).
        Password::sendResetLink($request->only('email'));

        return ApiResponse::success(null, 'If that email exists, a password reset link has been sent.');
    }
```

Remove the now-unused `Cache::put(...)` block and the `"password_reset_token_{$user->getAuthIdentifier()}"` cache key writer. Check whether `resetPassword` (the next method) reads from that same cache key — if so, update it to validate against Laravel's standard `Password::reset()` broker instead (the same mechanism the web `NewPasswordController` already uses), so the two endpoints stay consistent. Read the full `resetPassword` method body first (`app/Http/Controllers/Api/V1/AuthController.php:340+`) before editing it, since it must keep working with tokens delivered by email now.

- [ ] **Step 4: Run test to verify it passes**

Run: `./vendor/bin/pest --filter="mobile forgot password"`
Expected: PASS (2 tests)

- [ ] **Step 5: Run the full mobile auth test suite**

Run: `./vendor/bin/pest tests/Feature/Api/`
Expected: PASS — confirm `resetPassword`'s existing tests (if any) still pass against the new token-delivery mechanism; fix any that assumed the old cache-based flow.

- [ ] **Step 6: Run quality gate**

Run: `php artisan pint --test app/Http/Controllers/Api/V1/AuthController.php && ./vendor/bin/phpstan analyse app/Http/Controllers/Api/V1/AuthController.php`
Expected: PASS

- [ ] **Step 7: Commit**

```bash
git add app/Http/Controllers/Api/V1/AuthController.php tests/Feature/Api/V1/PasswordResetTest.php
git commit -m "fix: deliver mobile password-reset token via email, not API response (ASVS 6.4.3)"
```

---

### Task 4: Authentication security documentation + context-specific word list (ASVS 6.1.1, 6.1.2, 6.2.11, 6.3.1)

These four controls all resolve once one documentation artifact exists and is actually wired into the password validator: a design doc describing the rate-limiting/lockout strategy (6.1.1, and it closes 6.3.1's "per documented policy" gap), plus a documented, enforced list of context-specific words banned from passwords (6.1.2, enforced = 6.2.11).

**Files:**
- Create: `docs/AUTHENTICATION_SECURITY.md`
- Create: `app/Rules/NotContextSpecificWord.php`
- Modify: `app/Providers/AuthServiceProvider.php`
- Test: `tests/Unit/Rules/NotContextSpecificWordTest.php` (new)

**Interfaces:**
- Consumes: nothing new.
- Produces: `App\Rules\NotContextSpecificWord` — a `Illuminate\Contracts\Validation\ValidationRule` implementation, added to the `Password::defaults()` chain via `->rules([new NotContextSpecificWord])`.

- [ ] **Step 1: Write the failing test for the new validation rule**

```php
<?php

use App\Rules\NotContextSpecificWord;
use Illuminate\Support\Facades\Validator;

test('rejects passwords containing a banned context-specific word', function (string $password) {
    $validator = Validator::make(['password' => $password], [
        'password' => [new NotContextSpecificWord],
    ]);

    expect($validator->fails())->toBeTrue();
})->with([
    'zziippee2026',
    'SaazAcademy123456',
    'securestart-pass',
    'MyCompTIApassword',
]);

test('accepts passwords with no banned words', function () {
    $validator = Validator::make(['password' => 'correcthorsebatterystaple'], [
        'password' => [new NotContextSpecificWord],
    ]);

    expect($validator->passes())->toBeTrue();
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `./vendor/bin/pest tests/Unit/Rules/NotContextSpecificWordTest.php`
Expected: FAIL — class `App\Rules\NotContextSpecificWord` does not exist.

- [ ] **Step 3: Implement the rule**

```php
<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NotContextSpecificWord implements ValidationRule
{
    /**
     * Words that must not appear (case-insensitively) inside a password, per
     * the documented list in docs/AUTHENTICATION_SECURITY.md (ASVS 5.0 V6.1.2 / V6.2.11).
     *
     * @var list<string>
     */
    private const BANNED_WORDS = [
        'zziippee',
        'saazacademy',
        'securestart',
        'comptia',
        'isc2',
        'isaca',
        'eccouncil',
        'password',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $normalized = strtolower((string) $value);

        foreach (self::BANNED_WORDS as $word) {
            if (str_contains($normalized, $word)) {
                $fail('The :attribute must not contain easily guessable words related to this application.');

                return;
            }
        }
    }
}
```

- [ ] **Step 4: Run test to verify it passes**

Run: `./vendor/bin/pest tests/Unit/Rules/NotContextSpecificWordTest.php`
Expected: PASS (5 tests)

- [ ] **Step 5: Wire the rule into `Password::defaults()`**

In `app/Providers/AuthServiceProvider.php`:

```php
    public function boot(): void
    {
        Password::defaults(function () {
            return Password::min(12)
                ->uncompromised()
                ->rules([new \App\Rules\NotContextSpecificWord]);
        });
    }
```

- [ ] **Step 6: Add a regression test at the `Password::defaults()` level**

Add to `tests/Feature/Auth/PasswordPolicyTest.php`:

```php
test('password policy rejects the documented context-specific word list', function () {
    $validator = Validator::make(['password' => 'zziippee-super-secret'], [
        'password' => ['required', Password::defaults()],
    ]);

    expect($validator->fails())->toBeTrue();
});
```

Run: `./vendor/bin/pest tests/Feature/Auth/PasswordPolicyTest.php` — expect PASS.

- [ ] **Step 7: Write `docs/AUTHENTICATION_SECURITY.md`**

```markdown
# Authentication Security Design

*Last updated 2026-07-25 — closes ASVS 5.0 V6.1.1, V6.1.2, V6.2.11, V6.3.1*

## Rate limiting & anti-automation (ASVS V6.1.1, V6.3.1)

| Flow | Limit | Enforced by |
|---|---|---|
| Web/API login | 5 attempts per `email+ip` per minute, then locked out for the RateLimiter-computed backoff window | `App\Http\Requests\Auth\LoginRequest::ensureIsNotRateLimited()` |
| Admin-panel access by an authenticated-but-unauthorized user | 5 attempts per `user_id+ip` per 10 minutes, then HTTP 429 | `App\Http\Middleware\AdminAccess` |
| Email verification send/verify/resend | 3, 5, 2 requests per minute respectively | `routes/auth.php` `throttle:*` middleware |
| Password reset request/confirm | Laravel's standard password-broker throttle (60s between requests per email) | `Illuminate\Auth\Passwords\PasswordBroker` |

**Rationale for these thresholds:** 5 attempts/minute is tight enough to make online credential-stuffing economically unattractive against a single account while staying well above the false-positive rate for a legitimate user mistyping a password 2-3 times. The lockout is a rate-limit backoff, not an account lock — it self-clears, so it cannot be used to lock a legitimate user out indefinitely by an attacker deliberately failing their login (a denial-of-service vector this design explicitly avoids, per the ASVS note on "malicious account lockout").

**Deviation from NIST SP 800-63B:** none — this policy follows 800-63B §5.2.2's guidance to throttle rather than permanently lock.

## Context-specific word list (ASVS V6.1.2, V6.2.11)

Passwords may not contain (case-insensitively) any of the following, enforced by `App\Rules\NotContextSpecificWord` on every password-creation/change path via `Password::defaults()`:

- `zziippee` (product domain)
- `saazacademy` (brand)
- `securestart` (brand)
- `comptia`, `isc2`, `isaca`, `eccouncil` (certification vendors this platform covers — likely guesses given the product's subject matter)
- `password` (universally weak)

To add a word: append it to `App\Rules\NotContextSpecificWord::BANNED_WORDS` and add a corresponding test case to `tests/Unit/Rules/NotContextSpecificWordTest.php`. This is the single source of truth — do not duplicate this list elsewhere.
```

- [ ] **Step 8: Run the full auth test suite and quality gate**

Run: `./vendor/bin/pest tests/Feature/Auth/ tests/Unit/Rules/ && php artisan pint --test app/Rules/NotContextSpecificWord.php app/Providers/AuthServiceProvider.php && ./vendor/bin/phpstan analyse app/Rules/NotContextSpecificWord.php app/Providers/AuthServiceProvider.php`
Expected: PASS

- [ ] **Step 9: Commit**

```bash
git add docs/AUTHENTICATION_SECURITY.md app/Rules/NotContextSpecificWord.php app/Providers/AuthServiceProvider.php tests/Unit/Rules/NotContextSpecificWordTest.php tests/Feature/Auth/PasswordPolicyTest.php
git commit -m "docs+feat: document auth rate-limiting policy and enforce context-word blocklist (ASVS 6.1.1, 6.1.2, 6.2.11, 6.3.1)"
```

---

### Task 5: MFA — database schema and TOTP package

Foundation for Tasks 6-8. `App\Models\BaseModel` already hides `two_factor_secret`/`two_factor_recovery_codes` in `$hidden` (dormant scaffolding from a prior plan) — this task adds the actual columns and installs the TOTP library.

**Files:**
- Modify: `database/migrations/0001_01_01_000000_create_users_table.php` (source of truth — dev environments)
- Create: `database/migrations/2026_07_25_000000_sync_users_two_factor_columns.php` (idempotent incremental migration — UAT/prod, per CLAUDE.md's exception for environments with real data)
- Modify: `composer.json` (add `pragmarx/google2fa`, `bacon/bacon-qr-code`)
- Modify: `app/Models/User.php`

**Interfaces:**
- Produces: `users.two_factor_secret` (text, nullable, `encrypted` cast), `users.two_factor_recovery_codes` (text, nullable, `encrypted:array` cast), `users.two_factor_confirmed_at` (timestamp, nullable) — consumed by Tasks 6-8.

- [ ] **Step 1: Install the TOTP packages**

Run: `composer require pragmarx/google2fa:^8.0 bacon/bacon-qr-code:^3.0`
Expected: both added to `composer.json`/`composer.lock`, no version conflicts with Laravel 13/PHP 8.2+.

- [ ] **Step 2: Add the columns to the original `create_users_table` migration**

In `database/migrations/0001_01_01_000000_create_users_table.php`, inside the `users` `Schema::create` block, after the `password` line:

```php
            $table->string('password')->nullable(); // Nullable for OAuth users
            $table->text('two_factor_secret')->nullable(); // TOTP secret, encrypted at rest (see User::casts())
            $table->text('two_factor_recovery_codes')->nullable(); // JSON array of recovery codes, encrypted at rest
            $table->timestamp('two_factor_confirmed_at')->nullable(); // Set once enrollment is confirmed; null = MFA not enabled
```

- [ ] **Step 3: Write the UAT/prod incremental migration**

Per `CLAUDE.md`'s migration rules: dev resets via the edited original + `migrate:fresh`, but UAT/prod already ran the original migration and need a real ALTER TABLE. Guard with `Schema::hasColumn()` so this is safe to run anywhere (including a fresh dev DB that already has the columns from Step 2).

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration exists only to bring already-provisioned environments (UAT, production)
// in sync with the users table schema defined in 0001_01_01_000000_create_users_table.php,
// which is the single source of truth per CLAUDE.md's migration rules. Dev environments
// get these columns via `migrate:fresh` against the original file; this migration is a
// no-op there (Schema::hasColumn guards).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'two_factor_secret')) {
                $table->text('two_factor_secret')->nullable()->after('password');
            }
            if (! Schema::hasColumn('users', 'two_factor_recovery_codes')) {
                $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_secret');
            }
            if (! Schema::hasColumn('users', 'two_factor_confirmed_at')) {
                $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_recovery_codes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at']);
        });
    }
};
```

- [ ] **Step 4: Add casts and a helper to `User`**

In `app/Models/User.php`, add to `casts()`:

```php
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
```

Add to `$fillable`: `'two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at',`.

Add a helper method:

```php
    /**
     * Whether the user has confirmed MFA enrollment (ASVS 5.0 V6.3.3).
     */
    public function hasTwoFactorEnabled(): bool
    {
        return $this->two_factor_confirmed_at !== null;
    }
```

- [ ] **Step 5: Run `migrate:fresh` locally and verify**

Run: `php artisan migrate:fresh --seed` (dev only)
Expected: migrations run clean; `\Schema::hasColumn('users', 'two_factor_secret')` returns true in `php artisan tinker`.

- [ ] **Step 6: Write a regression test for the new columns/casts**

```php
<?php

use App\Models\User;

test('two factor columns are hidden and encrypted-cast', function () {
    $user = User::factory()->create([
        'two_factor_secret' => 'PLAINTEXTSECRET',
        'two_factor_recovery_codes' => ['code-one', 'code-two'],
    ]);

    $user->refresh();

    expect($user->two_factor_secret)->toBe('PLAINTEXTSECRET'); // decrypts transparently via cast
    expect($user->two_factor_recovery_codes)->toBe(['code-one', 'code-two']);
    expect($user->hasTwoFactorEnabled())->toBeFalse();

    $raw = \DB::table('users')->where('id', $user->id)->value('two_factor_secret');
    expect($raw)->not->toBe('PLAINTEXTSECRET'); // stored encrypted, not plaintext

    expect(array_key_exists('two_factor_secret', $user->toArray()))->toBeFalse(); // still hidden
});
```

- [ ] **Step 7: Run test to verify it passes**

Run: `./vendor/bin/pest tests/Unit/Models/UserTwoFactorTest.php`
Expected: PASS

- [ ] **Step 8: Run quality gate**

Run: `php artisan pint --test app/Models/User.php database/migrations/ && ./vendor/bin/phpstan analyse app/Models/User.php`
Expected: PASS

- [ ] **Step 9: Commit**

```bash
git add composer.json composer.lock database/migrations/0001_01_01_000000_create_users_table.php database/migrations/2026_07_25_000000_sync_users_two_factor_columns.php app/Models/User.php tests/Unit/Models/UserTwoFactorTest.php
git commit -m "feat: add MFA/TOTP database schema and pragmarx/google2fa dependency"
```

---

### Task 6: MFA — enrollment and management (settings page)

Users can enable/confirm/disable TOTP MFA from Account Settings, and view/regenerate recovery codes. This is the opt-in half of the rollout.

**Files:**
- Create: `app/Services/TwoFactorAuthenticationService.php`
- Create: `app/Http/Controllers/Settings/TwoFactorAuthenticationController.php`
- Create: `app/Http/Requests/Settings/ConfirmTwoFactorRequest.php`
- Modify: `routes/settings.php`
- Create: `resources/js/pages/settings/TwoFactorAuthentication.vue`
- Modify: `resources/js/layouts/Settings/Layout.vue` (add nav item)
- Test: `tests/Feature/Settings/TwoFactorAuthenticationTest.php`

**Interfaces:**
- Consumes: `User::hasTwoFactorEnabled()`, `two_factor_secret`/`two_factor_recovery_codes`/`two_factor_confirmed_at` (Task 5).
- Produces: `TwoFactorAuthenticationService::generateSecret(User $user): string`, `::verifyCode(User $user, string $code): bool`, `::generateRecoveryCodes(): array<string>` — consumed by Task 7 (login challenge) and Task 8 (admin enforcement check reads `hasTwoFactorEnabled()` directly, no new dependency).

- [ ] **Step 1: Write the failing service test**

```php
<?php

use App\Models\User;
use App\Services\TwoFactorAuthenticationService;

test('generates a valid base32 TOTP secret', function () {
    $service = app(TwoFactorAuthenticationService::class);
    $secret = $service->generateSecret();

    expect($secret)->toMatch('/^[A-Z2-7]+$/');
    expect(strlen($secret))->toBeGreaterThanOrEqual(16);
});

test('verifies a correct TOTP code and rejects an incorrect one', function () {
    $service = app(TwoFactorAuthenticationService::class);
    $secret = $service->generateSecret();

    $google2fa = new PragmaRX\Google2FA\Google2FA;
    $validCode = $google2fa->getCurrentOtp($secret);

    expect($service->verifyCode($secret, $validCode))->toBeTrue();
    expect($service->verifyCode($secret, '000000'))->toBeFalse();
});

test('generates 8 unique recovery codes', function () {
    $service = app(TwoFactorAuthenticationService::class);
    $codes = $service->generateRecoveryCodes();

    expect($codes)->toHaveCount(8);
    expect($codes)->toEqual(array_unique($codes));
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `./vendor/bin/pest tests/Unit/Services/TwoFactorAuthenticationServiceTest.php`
Expected: FAIL — class doesn't exist.

- [ ] **Step 3: Implement the service**

```php
<?php

namespace App\Services;

use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorAuthenticationService
{
    public function __construct(private readonly Google2FA $google2fa) {}

    public function generateSecret(): string
    {
        return $this->google2fa->generateSecretKey();
    }

    public function verifyCode(string $secret, string $code): bool
    {
        return $this->google2fa->verifyKey($secret, $code, 1); // 1 window = ±30s clock drift tolerance
    }

    public function qrCodeSvg(string $email, string $secret): string
    {
        $url = $this->google2fa->getQRCodeUrl('SaazAcademy', $email, $secret);

        $renderer = new \BaconQrCode\Renderer\ImageRenderer(
            new \BaconQrCode\Renderer\RendererStyle\RendererStyle(200),
            new \BaconQrCode\Renderer\Image\SvgImageBackEnd,
        );

        return (new \BaconQrCode\Writer($renderer))->writeString($url);
    }

    /**
     * @return list<string>
     */
    public function generateRecoveryCodes(): array
    {
        return collect(range(1, 8))
            ->map(fn () => Str::random(10).'-'.Str::random(10))
            ->all();
    }
}
```

Register `PragmaRX\Google2FA\Google2FA` in the container if not auto-resolvable (it has a no-arg constructor, so Laravel's auto-resolution handles it — no explicit binding needed).

- [ ] **Step 4: Run test to verify it passes**

Run: `./vendor/bin/pest tests/Unit/Services/TwoFactorAuthenticationServiceTest.php`
Expected: PASS (3 tests)

- [ ] **Step 5: Write the failing feature test for enrollment endpoints**

```php
<?php

use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

test('user can start MFA enrollment and receive a QR code', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('settings.two-factor.enable'));

    $response->assertOk();
    $user->refresh();
    expect($user->two_factor_secret)->not->toBeNull();
    expect($user->hasTwoFactorEnabled())->toBeFalse(); // not confirmed yet
});

test('user can confirm MFA enrollment with a valid code and receives recovery codes', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->post(route('settings.two-factor.enable'));
    $user->refresh();

    $validCode = (new Google2FA)->getCurrentOtp($user->two_factor_secret);

    $response = $this->actingAs($user)->post(route('settings.two-factor.confirm'), ['code' => $validCode]);

    $response->assertRedirect();
    $user->refresh();
    expect($user->hasTwoFactorEnabled())->toBeTrue();
    expect($user->two_factor_recovery_codes)->toHaveCount(8);
});

test('confirming with an invalid code fails and does not enable MFA', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->post(route('settings.two-factor.enable'));

    $response = $this->actingAs($user)->post(route('settings.two-factor.confirm'), ['code' => '000000']);

    $response->assertSessionHasErrors('code');
    expect($user->fresh()->hasTwoFactorEnabled())->toBeFalse();
});

test('user can disable MFA with their current password', function () {
    $user = User::factory()->create(['password' => bcrypt('correct-password-123456')]);
    $this->actingAs($user)->post(route('settings.two-factor.enable'));
    $user->refresh();
    $validCode = (new Google2FA)->getCurrentOtp($user->two_factor_secret);
    $this->actingAs($user)->post(route('settings.two-factor.confirm'), ['code' => $validCode]);

    $response = $this->actingAs($user->fresh())
        ->delete(route('settings.two-factor.disable'), ['current_password' => 'correct-password-123456']);

    $response->assertRedirect();
    expect($user->fresh()->hasTwoFactorEnabled())->toBeFalse();
    expect($user->fresh()->two_factor_secret)->toBeNull();
});
```

- [ ] **Step 6: Run test to verify it fails**

Run: `./vendor/bin/pest tests/Feature/Settings/TwoFactorAuthenticationTest.php`
Expected: FAIL — routes/controller don't exist yet.

- [ ] **Step 7: Implement the Form Request**

```php
<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmTwoFactorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'size:6'],
        ];
    }
}
```

- [ ] **Step 8: Implement the controller**

```php
<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\ConfirmTwoFactorRequest;
use App\Services\TwoFactorAuthenticationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class TwoFactorAuthenticationController extends Controller
{
    public function __construct(private readonly TwoFactorAuthenticationService $twoFactor) {}

    public function edit(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('settings/TwoFactorAuthentication', [
            'enabled' => $user->hasTwoFactorEnabled(),
        ]);
    }

    /**
     * Start enrollment: generate (or regenerate, if unconfirmed) a secret and return its QR code.
     */
    public function enable(Request $request)
    {
        $user = $request->user();
        $secret = $this->twoFactor->generateSecret();
        $user->update(['two_factor_secret' => $secret, 'two_factor_confirmed_at' => null]);

        return response()->json([
            'svg' => $this->twoFactor->qrCodeSvg($user->email, $secret),
            'secret' => $secret,
        ]);
    }

    public function confirm(ConfirmTwoFactorRequest $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->two_factor_secret || ! $this->twoFactor->verifyCode($user->two_factor_secret, $request->validated('code'))) {
            throw ValidationException::withMessages(['code' => 'The provided code is invalid.']);
        }

        $user->update([
            'two_factor_confirmed_at' => now(),
            'two_factor_recovery_codes' => $this->twoFactor->generateRecoveryCodes(),
        ]);

        return back();
    }

    public function disable(Request $request): RedirectResponse
    {
        $request->validate(['current_password' => ['required', 'current_password']]);

        $request->user()->update([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ]);

        return back();
    }
}
```

- [ ] **Step 9: Add routes**

In `routes/settings.php`, inside the existing `Route::middleware('auth')->group(...)`:

```php
    Route::get('settings/two-factor', [TwoFactorAuthenticationController::class, 'edit'])->name('settings.two-factor');
    Route::post('settings/two-factor/enable', [TwoFactorAuthenticationController::class, 'enable'])->name('settings.two-factor.enable');
    Route::post('settings/two-factor/confirm', [TwoFactorAuthenticationController::class, 'confirm'])->name('settings.two-factor.confirm');
    Route::delete('settings/two-factor', [TwoFactorAuthenticationController::class, 'disable'])->name('settings.two-factor.disable');
```

Add `use App\Http\Controllers\Settings\TwoFactorAuthenticationController;` to the top of the file.

- [ ] **Step 10: Run test to verify it passes**

Run: `./vendor/bin/pest tests/Feature/Settings/TwoFactorAuthenticationTest.php`
Expected: PASS (4 tests)

- [ ] **Step 11: Build the settings page**

Create `resources/js/pages/settings/TwoFactorAuthentication.vue` following `Password.vue`'s structure (`MainLayout` → `SettingsLayout` → card):

```vue
<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import MainLayout from '@/layouts/MainLayout.vue';
import SettingsLayout from '@/layouts/Settings/Layout.vue';
import { Button } from '@/components/shadcn/ui/button';
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import { Head, useForm } from '@inertiajs/vue3';
import axios from 'axios';
import { ref } from 'vue';

interface Props {
    enabled: boolean;
}

const props = defineProps<Props>();

const qrSvg = ref<string | null>(null);
const secret = ref<string | null>(null);
const recoveryCodes = ref<string[] | null>(null);
const enabled = ref(props.enabled);

const confirmForm = useForm({ code: '' });
const disableForm = useForm({ current_password: '' });

async function startEnrollment() {
    const response = await axios.post(route('settings.two-factor.enable'));
    qrSvg.value = response.data.svg;
    secret.value = response.data.secret;
}

function confirmEnrollment() {
    confirmForm.post(route('settings.two-factor.confirm'), {
        preserveScroll: true,
        onSuccess: () => {
            enabled.value = true;
            qrSvg.value = null;
            confirmForm.reset();
        },
    });
}

function disableTwoFactor() {
    disableForm.delete(route('settings.two-factor'), {
        preserveScroll: true,
        onSuccess: () => {
            enabled.value = false;
            disableForm.reset();
        },
    });
}
</script>

<template>
    <MainLayout>
        <Head title="Two-factor authentication" />
        <SettingsLayout>
            <div class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="space-y-6 p-6 sm:p-8">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Two-Factor Authentication</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Add an extra layer of security to your account using an authenticator app (Google Authenticator, 1Password, Authy).
                    </p>

                    <div v-if="enabled" class="space-y-4">
                        <p class="text-sm font-medium text-green-600 dark:text-green-400">Two-factor authentication is enabled.</p>
                        <form @submit.prevent="disableTwoFactor" class="space-y-3">
                            <Label for="current_password">Current password to disable</Label>
                            <Input id="current_password" v-model="disableForm.current_password" type="password" autocomplete="current-password" />
                            <InputError :message="disableForm.errors.current_password" />
                            <Button type="submit" variant="destructive" :disabled="disableForm.processing">Disable two-factor authentication</Button>
                        </form>
                    </div>

                    <div v-else class="space-y-4">
                        <Button v-if="!qrSvg" @click="startEnrollment">Enable two-factor authentication</Button>

                        <div v-else class="space-y-4">
                            <div v-html="qrSvg" class="w-fit rounded-xl border border-gray-200 p-4 dark:border-gray-700"></div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Scan this QR code with your authenticator app, or enter this code manually:
                                <code class="font-mono">{{ secret }}</code>
                            </p>
                            <form @submit.prevent="confirmEnrollment" class="space-y-3">
                                <Label for="code">Enter the 6-digit code from your app</Label>
                                <Input id="code" v-model="confirmForm.code" maxlength="6" inputmode="numeric" autocomplete="one-time-code" />
                                <InputError :message="confirmForm.errors.code" />
                                <Button type="submit" :disabled="confirmForm.processing">Confirm</Button>
                            </form>
                        </div>
                    </div>

                    <div v-if="recoveryCodes" class="rounded-xl border border-amber-300 bg-amber-50 p-4 dark:border-amber-700 dark:bg-amber-900/30">
                        <p class="mb-2 text-sm font-medium text-amber-900 dark:text-amber-200">
                            Save these recovery codes somewhere safe — each can be used once if you lose access to your authenticator app.
                        </p>
                        <ul class="grid grid-cols-2 gap-1 font-mono text-sm text-amber-900 dark:text-amber-200">
                            <li v-for="code in recoveryCodes" :key="code">{{ code }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </SettingsLayout>
    </MainLayout>
</template>
```

Note: `v-html="qrSvg"` here renders a QR SVG generated entirely server-side by `bacon/bacon-qr-code` from data this same request controls (the user's own email + freshly generated secret) — not user-supplied content, so it doesn't need `DOMPurify.sanitize()` per the CLAUDE.md `v-html` rule (that rule targets untrusted/user-authored content).

After `confirmEnrollment` succeeds, update the controller's `confirm` JSON/redirect to also flash `recoveryCodes` via `session()->flash()` so the page can display them once — read `HandleInertiaRequests` middleware's shared-props pattern first to wire this the way the rest of the app surfaces flash data (check `resources/js/pages/*.vue` for an existing `usePage().props.flash` pattern before inventing a new one).

- [ ] **Step 12: Add the settings nav item**

In `resources/js/layouts/Settings/Layout.vue`, add to `sidebarNavItems`:

```js
    {
        title: 'Two-Factor Auth',
        href: '/settings/two-factor',
        icon: '🛡️',
        description: 'Extra login security',
    },
```

- [ ] **Step 13: Run quality gate**

Run: `./vendor/bin/pest tests/Feature/Settings/ tests/Unit/Services/ && php artisan pint --test && ./vendor/bin/phpstan && npm run lint && npm run test`
Expected: PASS

- [ ] **Step 14: Commit**

```bash
git add app/Services/TwoFactorAuthenticationService.php app/Http/Controllers/Settings/TwoFactorAuthenticationController.php app/Http/Requests/Settings/ConfirmTwoFactorRequest.php routes/settings.php resources/js/pages/settings/TwoFactorAuthentication.vue resources/js/layouts/Settings/Layout.vue tests/Unit/Services/TwoFactorAuthenticationServiceTest.php tests/Feature/Settings/TwoFactorAuthenticationTest.php
git commit -m "feat: add opt-in TOTP two-factor authentication settings (ASVS 6.3.3, part 1)"
```

---

### Task 7: MFA — login challenge step

After password authentication, if the user has MFA enabled, require a TOTP (or recovery) code before completing the session — mirrors `AuthenticatedSessionController`'s existing pattern.

**Files:**
- Modify: `app/Http/Controllers/Auth/AuthenticatedSessionController.php`
- Create: `app/Http/Controllers/Auth/TwoFactorChallengeController.php`
- Create: `resources/js/pages/auth/TwoFactorChallenge.vue`
- Modify: `routes/auth.php`
- Test: `tests/Feature/Auth/TwoFactorChallengeTest.php`

**Interfaces:**
- Consumes: `TwoFactorAuthenticationService::verifyCode()` (Task 6).
- Produces: session key `login.2fa.user_id` — the *unconfirmed* intermediate auth state between password check and full login, consumed only within this task's controller.

- [ ] **Step 1: Write the failing test**

```php
<?php

use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

test('login redirects to two-factor challenge when MFA is enabled, without creating a full session', function () {
    $user = User::factory()->create(['password' => bcrypt('correct-password-123456')]);
    $user->forceFill([
        'two_factor_secret' => (new Google2FA)->generateSecretKey(),
        'two_factor_confirmed_at' => now(),
        'two_factor_recovery_codes' => ['recovery-code-one'],
    ])->save();

    $response = $this->post('/login', ['email' => $user->email, 'password' => 'correct-password-123456']);

    $response->assertRedirect(route('two-factor.challenge'));
    $this->assertGuest();
});

test('a valid TOTP code on the challenge completes login', function () {
    $user = User::factory()->create(['password' => bcrypt('correct-password-123456')]);
    $google2fa = new Google2FA;
    $secret = $google2fa->generateSecretKey();
    $user->forceFill([
        'two_factor_secret' => $secret,
        'two_factor_confirmed_at' => now(),
        'two_factor_recovery_codes' => ['recovery-code-one'],
    ])->save();

    $this->post('/login', ['email' => $user->email, 'password' => 'correct-password-123456']);

    $response = $this->post(route('two-factor.challenge.store'), ['code' => $google2fa->getCurrentOtp($secret)]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('an invalid code on the challenge does not complete login', function () {
    $user = User::factory()->create(['password' => bcrypt('correct-password-123456')]);
    $user->forceFill([
        'two_factor_secret' => (new Google2FA)->generateSecretKey(),
        'two_factor_confirmed_at' => now(),
        'two_factor_recovery_codes' => ['recovery-code-one'],
    ])->save();

    $this->post('/login', ['email' => $user->email, 'password' => 'correct-password-123456']);
    $response = $this->post(route('two-factor.challenge.store'), ['code' => '000000']);

    $response->assertSessionHasErrors('code');
    $this->assertGuest();
});

test('a recovery code on the challenge completes login and consumes the code', function () {
    $user = User::factory()->create(['password' => bcrypt('correct-password-123456')]);
    $user->forceFill([
        'two_factor_secret' => (new Google2FA)->generateSecretKey(),
        'two_factor_confirmed_at' => now(),
        'two_factor_recovery_codes' => ['recovery-code-one', 'recovery-code-two'],
    ])->save();

    $this->post('/login', ['email' => $user->email, 'password' => 'correct-password-123456']);
    $response = $this->post(route('two-factor.challenge.store'), ['recovery_code' => 'recovery-code-one']);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->two_factor_recovery_codes)->toBe(['recovery-code-two']);
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `./vendor/bin/pest tests/Feature/Auth/TwoFactorChallengeTest.php`
Expected: FAIL — challenge route/controller don't exist; login currently completes fully regardless of MFA status.

- [ ] **Step 3: Modify `LoginRequest::authenticate()` to stop short of a full session when MFA is enabled**

Read `app/Http/Requests/Auth/LoginRequest.php:41-54` again — `authenticate()` calls `Auth::attempt()`, which *does* log the user in immediately. Change the flow so `AuthenticatedSessionController::store()` checks the freshly authenticated user for MFA before finalizing:

In `app/Http/Controllers/Auth/AuthenticatedSessionController.php`:

```php
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();

        if ($user->hasTwoFactorEnabled()) {
            $userId = $user->id;
            Auth::guard('web')->logout(); // undo Auth::attempt()'s full login
            $request->session()->put('login.2fa.user_id', $userId);
            $request->session()->regenerate();

            return redirect()->route('two-factor.challenge');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
```

This keeps `LoginRequest::authenticate()` unchanged (password check + rate limiting stay exactly as they are — already covered by existing tests) and only adds a post-authentication branch, matching the "fold into the task whose deliverable needs it" guidance rather than touching the rate-limiting logic.

- [ ] **Step 4: Implement `TwoFactorChallengeController`**

```php
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TwoFactorAuthenticationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class TwoFactorChallengeController extends Controller
{
    public function __construct(private readonly TwoFactorAuthenticationService $twoFactor) {}

    public function create(Request $request): Response|RedirectResponse
    {
        if (! $request->session()->has('login.2fa.user_id')) {
            return redirect()->route('login');
        }

        return Inertia::render('auth/TwoFactorChallenge');
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('login.2fa.user_id');

        if (! $userId) {
            return redirect()->route('login');
        }

        $user = User::findOrFail($userId);

        $request->validate([
            'code' => ['nullable', 'string', 'size:6'],
            'recovery_code' => ['nullable', 'string'],
        ]);

        $verified = false;

        if ($request->filled('code')) {
            $verified = $this->twoFactor->verifyCode($user->two_factor_secret, $request->string('code'));
        } elseif ($request->filled('recovery_code')) {
            $codes = $user->two_factor_recovery_codes ?? [];
            if (in_array($request->string('recovery_code'), $codes, true)) {
                $verified = true;
                $user->update([
                    'two_factor_recovery_codes' => array_values(array_diff($codes, [$request->string('recovery_code')])),
                ]);
            }
        }

        if (! $verified) {
            throw ValidationException::withMessages(['code' => 'The provided code is invalid.']);
        }

        $request->session()->forget('login.2fa.user_id');
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
```

- [ ] **Step 5: Add routes**

In `routes/auth.php`, add a new `guest`-gated group (the user isn't fully authenticated during the challenge):

```php
    Route::get('two-factor-challenge', [TwoFactorChallengeController::class, 'create'])
        ->name('two-factor.challenge');

    Route::post('two-factor-challenge', [TwoFactorChallengeController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('two-factor.challenge.store');
```

Add `use App\Http\Controllers\Auth\TwoFactorChallengeController;` to the top of the file.

- [ ] **Step 6: Run test to verify it passes**

Run: `./vendor/bin/pest tests/Feature/Auth/TwoFactorChallengeTest.php`
Expected: PASS (4 tests)

- [ ] **Step 7: Run the full existing auth suite to check for regressions**

Run: `./vendor/bin/pest tests/Feature/Auth/`
Expected: PASS — confirm non-MFA login (the vast majority of users) is unaffected.

- [ ] **Step 8: Build the challenge page**

Create `resources/js/pages/auth/TwoFactorChallenge.vue`:

```vue
<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/shadcn/ui/button';
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const usingRecoveryCode = ref(false);
const form = useForm({ code: '', recovery_code: '' });

function submit() {
    form.post(route('two-factor.challenge.store'), { preserveScroll: true });
}
</script>

<template>
    <div class="flex min-h-screen items-center justify-center bg-gray-50 px-4 dark:bg-gray-900">
        <Head title="Two-factor authentication" />
        <div class="w-full max-w-sm space-y-6 rounded-3xl border border-gray-200 bg-white p-8 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Two-factor authentication</h1>

            <form v-if="!usingRecoveryCode" @submit.prevent="submit" class="space-y-4">
                <Label for="code">Enter the 6-digit code from your authenticator app</Label>
                <Input id="code" v-model="form.code" maxlength="6" inputmode="numeric" autocomplete="one-time-code" autofocus />
                <InputError :message="form.errors.code" />
                <Button type="submit" class="w-full" :disabled="form.processing">Verify</Button>
                <button type="button" class="text-sm text-brand-600 hover:underline" @click="usingRecoveryCode = true">
                    Use a recovery code instead
                </button>
            </form>

            <form v-else @submit.prevent="submit" class="space-y-4">
                <Label for="recovery_code">Enter one of your recovery codes</Label>
                <Input id="recovery_code" v-model="form.recovery_code" autocomplete="off" autofocus />
                <InputError :message="form.errors.code" />
                <Button type="submit" class="w-full" :disabled="form.processing">Verify</Button>
                <button type="button" class="text-sm text-brand-600 hover:underline" @click="usingRecoveryCode = false">
                    Use an authenticator code instead
                </button>
            </form>
        </div>
    </div>
</template>
```

- [ ] **Step 9: Run quality gate**

Run: `./vendor/bin/pest tests/Feature/Auth/ && php artisan pint --test && ./vendor/bin/phpstan && npm run lint`
Expected: PASS

- [ ] **Step 10: Commit**

```bash
git add app/Http/Controllers/Auth/AuthenticatedSessionController.php app/Http/Controllers/Auth/TwoFactorChallengeController.php resources/js/pages/auth/TwoFactorChallenge.vue routes/auth.php tests/Feature/Auth/TwoFactorChallengeTest.php
git commit -m "feat: add MFA login challenge step (ASVS 6.3.3, part 2)"
```

---

### Task 8: MFA — enforce for admin-panel access

Any account with `access admin panel` permission must have MFA enabled before reaching `/admin/*`. This is the mandatory half of the agreed rollout, closing 6.3.3 for the highest-risk accounts.

**Files:**
- Modify: `app/Http/Middleware/AdminAccess.php`
- Create: `resources/js/pages/admin/RequireTwoFactor.vue`
- Test: `tests/Feature/Admin/AdminAccessTwoFactorTest.php`

**Interfaces:**
- Consumes: `User::hasTwoFactorEnabled()` (Task 5), the `two-factor.challenge`/`settings.two-factor` routes (Tasks 6-7).
- Produces: none new — this is a pure enforcement gate.

- [ ] **Step 1: Write the failing test**

```php
<?php

use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

test('admin without MFA enabled is redirected to enroll instead of reaching the admin panel', function () {
    Permission::firstOrCreate(['name' => 'access admin panel']);
    $role = Role::firstOrCreate(['name' => 'test-admin']);
    $role->givePermissionTo('access admin panel');

    $admin = User::factory()->create();
    $admin->assignRole('test-admin');

    $response = $this->actingAs($admin)->get('/admin/dashboard');

    $response->assertRedirect(route('settings.two-factor'));
});

test('admin with MFA enabled reaches the admin panel normally', function () {
    Permission::firstOrCreate(['name' => 'access admin panel']);
    $role = Role::firstOrCreate(['name' => 'test-admin']);
    $role->givePermissionTo('access admin panel');

    $admin = User::factory()->create();
    $admin->assignRole('test-admin');
    $admin->forceFill(['two_factor_confirmed_at' => now(), 'two_factor_secret' => 'x'])->save();

    $response = $this->actingAs($admin)->get('/admin/dashboard');

    $response->assertOk();
});

test('non-admin users are unaffected by the MFA enforcement check', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/admin/dashboard');

    $response->assertNotFound(); // existing behavior: no admin permission => 404, not an MFA redirect
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `./vendor/bin/pest tests/Feature/Admin/AdminAccessTwoFactorTest.php`
Expected: FAIL — `AdminAccess` currently lets any user with the permission straight through regardless of MFA status.

- [ ] **Step 3: Add the enforcement check**

In `app/Http/Middleware/AdminAccess.php`, after the existing `is_active` check (before `return $next($request);`):

```php
        // ASVS 5.0 V6.3.3: MFA is mandatory for admin-panel access (opt-in for everyone else —
        // see docs/AUTHENTICATION_SECURITY.md for the rationale).
        if (! auth()->user()->hasTwoFactorEnabled()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Two-factor authentication is required for admin access.'], 403);
            }

            return redirect()->route('settings.two-factor')
                ->with('error', 'Two-factor authentication is required to access the admin panel. Please enable it below.');
        }

        return $next($request);
```

(Remove the old bare `return $next($request);` line it replaces.)

- [ ] **Step 4: Run test to verify it passes**

Run: `./vendor/bin/pest tests/Feature/Admin/AdminAccessTwoFactorTest.php`
Expected: PASS (3 tests)

- [ ] **Step 5: Run the full admin test suite to check for regressions**

Run: `./vendor/bin/pest tests/Feature/Admin/`
Expected: any existing admin tests that `actingAs($adminUser)` without setting `two_factor_confirmed_at` will now fail — this is expected fallout, not a bug. Update the shared admin-test setup (look for a base `AdminTestCase` trait/helper, e.g. `tests/Feature/Admin/` conventions or a `createAdminUser()` factory helper) to set `two_factor_confirmed_at => now()` by default so existing admin-panel tests keep passing without individually patching every test file. Search for how admin users are created across the admin test suite (`grep -rn "assignRole('super-admin')\|assignRole('admin')" tests/Feature/Admin/`) before deciding whether to fix it in a shared factory state or a shared helper — follow whichever pattern the test suite already uses.

- [ ] **Step 6: Update the `AdminUserSeeder` from Task 2 to pre-enable MFA**

Since the seeded admin now can't reach `/admin` without MFA, and their password is unknown-random (Task 2) — they'll set both up via "Forgot Password" then "Settings → Two-Factor Auth" on first real login. No seeder change needed; this is by design and should be called out in the seeder's doc comment from Task 2, Step 5:

```php
            // To access this account after seeding: use "Forgot Password" at /forgot-password,
            // then enable MFA at /settings/two-factor (required for admin-panel access).
```

- [ ] **Step 7: Run quality gate**

Run: `./vendor/bin/pest && php artisan pint --test && ./vendor/bin/phpstan`
Expected: PASS (full suite — this is the last task in the plan, so this is the final regression check for the whole chapter)

- [ ] **Step 8: Update the audit doc**

In `docs/ASVS_5.0_Design_Coding_Controls.md`, update the `V6 Authentication` section: flip 6.1.1, 6.1.2, 6.2.5, 6.2.11, 6.3.1, 6.3.2, 6.3.3, 6.4.1, 6.4.3 from their prior Gap/Partial status to ✅ Met (or the appropriate reduced status — e.g. 6.3.3 becomes Met given the documented opt-in/mandatory-for-admin rationale satisfies the control's "or a combination... requires documented rationale" allowance), update their Evidence/Notes cells to cite the new code, and update the V6 chapter summary line and the chapter-totals table in the Executive Summary accordingly.

- [ ] **Step 9: Commit**

```bash
git add app/Http/Middleware/AdminAccess.php database/seeders/AdminUserSeeder.php docs/ASVS_5.0_Design_Coding_Controls.md tests/Feature/Admin/AdminAccessTwoFactorTest.php
git commit -m "feat: enforce MFA for admin-panel access (ASVS 6.3.3, part 3)"
```

---

## Summary of controls closed by this plan

| Control | Closed by |
|---|---|
| 6.1.1 | Task 4 |
| 6.1.2 | Task 4 |
| 6.2.5 | Task 1 |
| 6.2.11 | Task 4 |
| 6.3.1 | Task 4 |
| 6.3.2 | Task 2 |
| 6.3.3 | Tasks 5-8 |
| 6.4.1 | Task 2 |
| 6.4.3 | Task 3 |
