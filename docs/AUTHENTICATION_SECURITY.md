# Authentication Security Design

*Last updated 2026-07-26 — closes ASVS 5.0 V6.1.1, V6.1.2, V6.2.11, V6.3.1, V6.3.3*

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

## Multi-factor authentication rollout (ASVS V6.3.3)

MFA (TOTP via `pragmarx/google2fa`, `App\Services\TwoFactorAuthenticationService`) is **opt-in for regular users, mandatory for accounts with the `access admin panel` permission**:

| Population | MFA requirement | Enforced by |
|---|---|---|
| Regular (non-admin) users | Opt-in — enroll any time from Account Settings | `App\Http\Controllers\Settings\TwoFactorAuthenticationController`, `resources/js/pages/settings/TwoFactorAuthentication.vue` |
| Any user authenticating who *has* enrolled | Challenge step required at login before the session is promoted | `App\Http\Controllers\Auth\TwoFactorChallengeController`, gated on session-only `login.2fa.user_id` |
| Admin-panel users (`access admin panel` permission) | **Mandatory** — blocked from `/admin/*` until enrolled | `App\Http\Middleware\AdminAccess` (checks `User::hasTwoFactorEnabled()`; redirects to `settings.two-factor` with a flash message if not enabled) |

**Rationale for the split, not requiring MFA universally:** admin-panel accounts hold the highest blast radius in this system — catalog, question banks, orders/payments, refunds, and other users' PII — so they are the accounts where credential compromise does the most damage and where mandating a second factor is proportionate. Forcing MFA on every learner account at this stage would add friction to the paid-course purchase and study flow for a population whose accounts, if compromised, expose only that single learner's own data. This is the ASVS V6.3.3 "documented combination of single-factor and multi-factor mechanisms, based on a documented risk-based rationale" allowance: single-factor (password, or password + OAuth) remains acceptable for regular users; MFA is mandatory wherever the `access admin panel` permission is held. The rollout can be tightened to mandatory-for-everyone later without further design changes — the enrollment/challenge machinery already exists for any user.
