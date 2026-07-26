# Input Validation & Business Logic Limits

This document fulfills ASVS 5.0 controls **V2.1.1**, **V2.1.2**, and **V2.1.3**.

## 1. Input Validation Strategy

Our application relies on Laravel's Form Request Validation as the primary defense against invalid input.

### Core Principles
- **Strict Typing**: All inputs must have explicit types defined in the validation rules (e.g., `string`, `integer`, `boolean`, `array`).
- **Length Limits**: Every string input must have a `max:` rule corresponding to the database column size.
- **Whitelist Enforcement**: Where applicable, inputs must be validated against a whitelist using the `in:` rule or `Rule::in()`.
- **Sanitization**: Validation happens *before* sanitization. Data must be rejected if structurally invalid rather than silently mutated.

## 2. Business Logic Limits

To prevent resource exhaustion and logic abuse, the following limits are enforced across the application:

| Feature | Limit | Implementation |
|---------|-------|----------------|
| **User Passwords** | Max 128 characters | Enforced in `Password::defaults()` and validation requests. |
| **Email Addresses** | Max 255 characters, standard RFC format | Enforced via `email:rfc,dns` and DB column limits. |
| **PBQ Imports** | Max 500 rows per batch | Checked via spreadsheet row count before job dispatch. |
| **Session Lifetime** | 12 Hours Absolute Maximum | Enforced by `EnforceAbsoluteSessionLifetime` middleware. |
| **Failed Logins** | 5 attempts per minute per IP | Laravel RateLimiter in `AuthenticateSession`. |
| **Admin Panel Access** | 50 attempts per 15 minutes | Enforced by `LogAdminAttempts` middleware. |

## 3. Cross-Field Consistency (V2.1.2)

When validating complex requests, cross-field consistency must be verified:
- **Date Ranges**: `starts_at` must always be `before_or_equal:ends_at`.
- **Order Discounts**: If `discount_percent` > 0, `price` must be recalculated server-side. Client-supplied totals are *never* trusted; the backend recalculates all cart totals based on product IDs.
- **Status Transitions**: Entities with states (like Orders) must validate that the requested state transition is legally permissible from the current state.
