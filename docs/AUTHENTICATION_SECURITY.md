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
