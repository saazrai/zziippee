# Security Audit Report — zziippee
**Date**: 2026-04-25
**Scope**: Full SAST — `app/`, `resources/js/`, `routes/`, `config/`
**Stack**: Laravel 13 / PHP 8.4 / Vue 3 / TypeScript / PostgreSQL
**Auditor**: Automated pattern scan + manual code review

---

## Executive Summary

| Severity | Count |
|----------|-------|
| 🔴 Critical | 1 |
| 🟠 High | 5 |
| 🟡 Medium | 4 |
| 🔵 Informational | 4 |

Overall risk posture: **Medium-High**. No trivially exploitable RCE or unauthenticated data exfiltration found. The most impactful issues are a broken refund validation rule (financial logic bypass), SVG upload XSS (stored XSS on PBQ pages via admin uploads), a regex-only XSS sanitizer covering all quiz question rendering, and missing HSTS + session encryption — both standard hardening gaps. All payment webhook verification is sound. Admin access controls are correctly layered.

---

## Findings

---

### Critical 🔴

#### C-01 — Broken Refund Amount Validation (Financial Logic Bypass)
**File**: `app/Http/Controllers/Admin/RefundController.php:86`
**CWE**: CWE-354 — Improper Validation of Integrity Check Value

The `process()` method validates the refund amount with:
```php
'amount' => 'required|numeric|min:0.01|lte:amount',
```
`lte:amount` is a Laravel rule that compares the field's value against *another field in the request* named `amount` — i.e., it compares the amount to itself, which is always true. The rule does **not** compare against `$payment->amount`. A well-formed refund request bypasses this check and reaches `OrderService::processRefund()` with any amount.

`OrderService` does contain a downstream ceiling check (`$refundedSoFar >= $payment->amount`), but the form validation layer is broken, meaning any admin submitting a crafted request could trigger unexpected states before the service layer runs.

**Fix**: Replace `lte:amount` with a custom rule or an after-validation check:
```php
$request->validate([
    'amount' => ['required', 'numeric', 'min:0.01', 'max:'.$payment->amount],
    'reason' => 'nullable|string|max:255',
]);
```

---

### High 🟠

#### H-01 — SVG Upload Allowed Without Content Sanitization (Stored XSS)
**File**: `app/Http/Controllers/Admin/PBQAdminController.php:173`
**CWE**: CWE-434 — Unrestricted Upload of File with Dangerous Type

The PBQ background image upload allows SVG files:
```php
'image' => 'required|image|mimes:png,jpg,jpeg,svg|max:5120',
```
SVG files are XML and can embed JavaScript (`<script>`, `onload=`, `href="javascript:"`). Laravel's `image` rule uses PHP's `getimagesize()` which accepts SVGs but does not inspect SVG content. The uploaded file is served directly via `Storage::url()`, meaning any admin who can upload a PBQ background can embed XSS that fires for any user viewing that PBQ.

**Fix**: Either remove SVG from allowed types, or run SVGs through a server-side sanitizer (e.g., `enshrined/svg-sanitize`) before storing:
```php
// Option A — remove SVG
'image' => 'required|image|mimes:png,jpg,jpeg|max:5120',
```

---

#### H-02 — Regex-Only XSS Sanitizer on All Quiz Question Rendering
**File**: `resources/js/utils/markdown.js:33-37` + `markdown-it` config `html: true`
**CWE**: CWE-79 — Improper Neutralization of Input During Web Page Generation

`markdown.js` configures `markdown-it` with `html: true` (raw HTML in markdown is preserved) then applies a homegrown regex sanitizer instead of DOMPurify:
```js
// DOMPurify is not a dependency in this project.
// Use a lightweight regex-based sanitizer for common attack vectors.
return html
  .replace(/<script[^>]*>[\s\S]*?<\/script>/gi, '')
  .replace(/<iframe[^>]*>[\s\S]*?<\/iframe>/gi, '')
  .replace(/on\w+\s*=\s*["'][^"']*["']/gi, '')
  .replace(/on\w+\s*=\s*\S+/gi, '');
```
This misses many XSS vectors: `<img src=x onerror=...>`, `<a href="javascript:...">`, `<form action="...">`, `<object>`, `<embed>`, `<base href>`, CSS `url()` injection, and mutation-XSS bypasses. Every quiz question type (Type1–Type7, Review variants) renders question content and answer options through this function via `v-html`.

**Additionally**, `renderMarkdownSimple()` (same file, line 76) skips the sanitizer entirely and is exported — a future developer calling it with user content gets zero sanitization.

**Fix**:
```bash
npm install dompurify
npm install @types/dompurify  # TypeScript
```
```js
import DOMPurify from 'dompurify';

export function renderMarkdown(content, isDark = false) {
    if (!content) return '';
    const html = md.render(content);
    return DOMPurify.sanitize(applyThemeStyling(html, isDark));
}
```
Also change `markdown-it` config to `html: false` unless raw HTML in question content is intentional.

---

#### H-03 — Session Encryption Disabled by Default
**File**: `config/session.php:50`
**CWE**: CWE-311 — Missing Encryption of Sensitive Data

```php
'encrypt' => env('SESSION_ENCRYPT', false),
```
Session data (user ID, flash messages, CSRF state) is stored in plaintext in the database. If the session store is compromised (e.g., DB dump, replica access), session data is readable without the app key.

**Fix**: Set `SESSION_ENCRYPT=true` in `.env` and `.env.example`. Alternatively change the default:
```php
'encrypt' => env('SESSION_ENCRYPT', true),
```

---

#### H-04 — HSTS Header Missing
**File**: `app/Http/Middleware/ContentSecurityPolicy.php` (bottom of `handle()`)
**CWE**: CWE-319 — Cleartext Transmission of Sensitive Information

The middleware sets CSP, `X-Content-Type-Options`, `Referrer-Policy`, and `Permissions-Policy` but not `Strict-Transport-Security`. Without HSTS, browsers will make the first request over HTTP and are vulnerable to SSL stripping attacks.

**Fix** — add before `return $response`:
```php
if (!app()->environment('local')) {
    $response->headers->set(
        'Strict-Transport-Security',
        'max-age=31536000; includeSubDomains; preload'
    );
}
```

---

#### H-05 — PayPal Gateway Logs Full Payer PII
**File**: `app/Http/Services/PayPalGateway.php:55, 126`
**CWE**: CWE-359 — Exposure of Private Personal Information to an Unauthorized Actor

Both `createOrder()` and `verifyPayment()` persist the full PayPal API response (which includes payer name, email, shipping address) directly to `response_data`:
```php
'response_data' => $paypalOrder->toArray(),   // line 55
'response_data' => $paypalOrder ? $paypalOrder->toArray() : [],  // line 126
```
`RazorpayGateway` and `StripeGateway` both `use App\Helpers\PIIRedaction` and redact this field before storage. PayPal does not.

**Fix**:
```php
use App\Helpers\PIIRedaction;

// In createOrder():
'response_data' => PIIRedaction::redact($paypalOrder->toArray()),

// In verifyPayment():
'response_data' => PIIRedaction::redact($paypalOrder ? $paypalOrder->toArray() : []),
```

---

### Medium 🟡

#### M-01 — PBQ Instructions Rendered via `v-html` Without Sanitization
**File**: `resources/js/components/pbq/PBQRenderer.vue:45`
**CWE**: CWE-79

```vue
<p v-html="currentInstructions" />
```
`currentInstructions` is computed directly from `props.pbq.instructions` (a DB field editable by admins) with no sanitization:
```ts
const currentInstructions = computed(() => {
  if (hasSteps.value) {
    const stepInstr = props.pbq.steps![currentStep.value].instructions;
    if (stepInstr) return stepInstr;
  }
  return props.pbq.instructions;
});
```
PBQs are admin-created content, so the attack surface is limited to a compromised admin account. However the `StudyNoteBlockRenderer.vue` pattern (DOMPurify) should be applied consistently.

**Fix**:
```ts
import DOMPurify from 'dompurify';

const currentInstructions = computed(() => {
  const raw = hasSteps.value
    ? (props.pbq.steps![currentStep.value].instructions || props.pbq.instructions)
    : props.pbq.instructions;
  return DOMPurify.sanitize(raw ?? '');
});
```

---

#### M-02 — Social Login Bypasses Email Verification for Existing Unverified Accounts
**File**: `app/Http/Controllers/Auth/SocialAuthController.php:54-60`
**CWE**: CWE-287 — Improper Authentication

When a user exists with a matching email but no `google_id`, the callback sets:
```php
'email_verified_at' => $user->email_verified_at ?? now(),
```
If the user registered via email/password but never verified, this OAuth flow silently marks their email as verified and logs them in — bypassing the verification gate. An attacker who controls a Google account with a target email address would gain authenticated access to the target's account, including any enrollments and payment history.

**Fix**: Do not auto-verify email via OAuth if it was unverified:
```php
// Only link google_id, do not touch email_verified_at
$user->update([
    'google_id' => $socialUser->getId(),
    'avatar' => $socialUser->getAvatar(),
]);
```
Or, if auto-verifying via trusted OAuth is intentional, document the decision explicitly.

---

#### M-03 — `QueriesDifficultyLevels` Trait — JSONB Operator Interpolation
**File**: `app/Traits/QueriesDifficultyLevels.php:24-31`
**CWE**: CWE-89 — SQL Injection (low confidence)

The JSONB operator query interpolates a string of `?` placeholders:
```php
$placeholders = implode(',', array_fill(0, count($levels), '?'));
return $query->whereRaw(
    "difficulty_levels ?| array[{$placeholders}]::text[]",
    $levels
);
```
The `{$placeholders}` only interpolates the count of `?` markers (safe), and actual values are bound as parameters. However, the input `$levels` array is never validated before reaching this method — callers must ensure `$levels` contains only valid enum strings. If a controller passes unsanitized request input, the parameterized binding prevents SQL injection but application logic errors could still occur.

**Fix**: Validate `$levels` values against a known enum before calling the scope:
```php
$validLevels = DifficultyLevel::pluck('name')->all();
$levels = array_intersect($request->input('levels', []), $validLevels);
```

---

#### M-04 — `UpdateEnrollmentRequest::authorize()` Returns `true` Unconditionally
**File**: `app/Http/Requests/UpdateEnrollmentRequest.php:13-16`

```php
// In a real application, you would check permissions here
return true;
```
The comment signals this was left as a placeholder. Authorization is enforced in the controller body via `$this->authorize('update', $enrollment)`, so there is no current bypass. The risk is that a future developer using this FormRequest in a different context would get no protection from the FormRequest layer.

**Fix**: Either remove the comment and implement the check, or document that authorization is handled in the controller:
```php
public function authorize(): bool
{
    return $this->user()?->can('update', $this->route('enrollment')) ?? false;
}
```

---

### Informational 🔵

#### I-01 — JWT Tool Algorithm Confusion Demo is Educational, Not a Production Vulnerability
**File**: `app/Http/Controllers/Tools/JWTController.php`

The `algorithmConfusionAttack()` method intentionally demonstrates the RS256→HS256 confusion attack pattern for educational purposes. This is not a vulnerability in the platform's own authentication. **Action required**: verify the `/api/tools/jwt/*` routes require at minimum `auth` middleware so unauthenticated users cannot use the tool.

---

#### I-02 — Bulk Delete Excludes All Super-Admins; Singular Delete Only Protects Last One
**File**: `app/Http/Controllers/Admin/UserController.php:221-238` vs `278-296`

`destroy()` (singular) only blocks deletion if the target is the *last* super-admin. `bulkDelete()` excludes all super-admins. The inconsistency is low-risk but could allow an admin to delete all-but-one super-admin accounts via the single-delete path. Consider applying the same logic in both paths.

---

#### I-03 — `renderMarkdownSimple` Exported Without Sanitization
**File**: `resources/js/utils/markdown.js:76`

Currently unused in components, but exported. If a future component uses it with user/AI content via `v-html`, there is zero sanitization. Wrap it in a sanitizer or add a JSDoc warning.

---

#### I-04 — `StoreCourseRequest` and `CreatePaymentRequest` `authorize()` Return `true`
**File**: `app/Http/Requests/StoreCourseRequest.php:14`, `app/Http/Requests/CreatePaymentRequest.php:17`

Both are protected by route-level middleware (admin gate and `auth` respectively), so there is no bypass. The placeholder `return true` without a comment creates confusion. Acceptable as-is if the middleware chain is the single authorization point; add a comment confirming this.

---

## Clean Areas ✅

| Area | Verdict |
|------|---------|
| SQL injection — all `whereRaw` calls | ✅ Parameterized (`?` binding throughout) |
| Webhook signature verification | ✅ Razorpay: `hash_equals()`; Stripe: `Webhook::constructEvent()` |
| Webhook idempotency | ✅ `webhook_event_id` dedup on Stripe path |
| Admin access control | ✅ Permission check + `is_active` + rate-limiting in `AdminAccess` middleware |
| Enrollment access gate | ✅ `EnsureUserEnrolled` checks `hasAccessToProduct/Course()`, returns 403 |
| Broadcast channel auth | ✅ `(int)` cast on both sides of all comparisons |
| Rate limiting | ✅ `throttle:10,1` on orders; `throttle:ai-generation`; admin rate-limit on unauthorized attempts |
| StudyNoteBlockRenderer XSS | ✅ All `v-html` uses `DOMPurify.sanitize()` |
| FlashMessage / InlineFlashMessage XSS | ✅ DOMPurify applied |
| PBQ file upload MIME validation | ✅ `mimes:png,jpg,jpeg,svg` + `max:5120` (SVG sanitization issue tracked separately) |
| Question import file validation | ✅ `mimes:xls,xlsx,csv` + `max:10240` |
| Refund double-refund check | ✅ `OrderService` checks `$refundedSoFar >= $payment->amount` |
| UserController bulk delete | ✅ Excludes current user + all super-admins |
| PrivacyController `deleteData` | ✅ Requires `current_password` validation |
| PrivacyController `exportData` | ✅ `$request->user()` — always scoped to authenticated user |
| EnrollmentController authorization | ✅ `$this->authorize('update/revoke/reactivate/expire', $enrollment)` on all mutating actions |
| Command injection | ✅ No `exec`, `shell_exec`, `system`, `passthru` outside `StreamingHttpClient` cURL |
| Hardcoded credentials | ✅ None found |
| Mass assignment — no unguarded models | ✅ No `$guarded = []` found |

---

## Remediation Priority

| # | Finding | Severity | Effort | Owner |
|---|---------|----------|--------|-------|
| 1 | C-01 — Fix refund validation rule `lte:amount` | 🔴 Critical | 30 min | Backend |
| 2 | H-01 — Remove SVG from PBQ upload or sanitize | 🟠 High | 1 h | Backend |
| 3 | H-02 — Replace regex sanitizer with DOMPurify in `markdown.js` | 🟠 High | 2 h | Frontend |
| 4 | H-03 — Enable session encryption (`SESSION_ENCRYPT=true`) | 🟠 High | 15 min | DevOps |
| 5 | H-04 — Add HSTS header to `ContentSecurityPolicy.php` | 🟠 High | 30 min | Backend |
| 6 | H-05 — Apply `PIIRedaction` to PayPal gateway | 🟠 High | 1 h | Backend |
| 7 | M-01 — Sanitize PBQ instructions in `PBQRenderer.vue` | 🟡 Medium | 1 h | Frontend |
| 8 | M-02 — Don't auto-verify email on OAuth link for unverified accounts | 🟡 Medium | 1 h | Backend |
| 9 | M-03 — Validate difficulty level inputs before scope call | 🟡 Medium | 1 h | Backend |
| 10 | M-04 — Fix `UpdateEnrollmentRequest::authorize()` | 🟡 Medium | 30 min | Backend |

---

## Dependency Audit (Pending)

The following automated scans have **not yet been run**. They should be executed as Phase 1 of the audit plan:

```bash
composer audit                        # PHP dependency CVEs
npm audit --audit-level=high          # JS dependency CVEs
trufflehog filesystem . --fail        # Secret scanning
./vendor/bin/phpstan analyse --level=8 app/   # Type-level security bugs
```

---

## Files Audited

```
app/Http/Controllers/Admin/RefundController.php
app/Http/Controllers/Admin/StudyNoteGenerationController.php
app/Http/Controllers/Admin/QuestionImportController.php
app/Http/Controllers/Admin/PBQAdminController.php
app/Http/Controllers/Admin/UserController.php
app/Http/Controllers/Admin/EnrollmentController.php
app/Http/Controllers/Auth/SocialAuthController.php
app/Http/Controllers/Legal/PrivacyController.php
app/Http/Controllers/Tools/JWTController.php
app/Http/Controllers/WebhookController.php
app/Http/Middleware/ContentSecurityPolicy.php
app/Http/Middleware/AdminAccess.php
app/Http/Middleware/EnsureUserEnrolled.php
app/Http/Middleware/CheckCookieConsent.php
app/Http/Services/PayPalGateway.php
app/Http/Services/RazorpayGateway.php (header only)
app/Http/Requests/ (all — authorize() pattern check)
app/Traits/QueriesDifficultyLevels.php
app/Imports/LessonsImport.php, TopicsImport.php, MultipleSheetImport.php
config/session.php
routes/api.php
routes/admin.php
resources/js/utils/markdown.js
resources/js/components/learn/StudyNoteBlockRenderer.vue
resources/js/components/quiz-types/ (Type1–Type7 + Review variants)
resources/js/components/pbq/PBQRenderer.vue
resources/js/components/FlashMessage.vue
resources/js/components/InlineFlashMessage.vue
```
