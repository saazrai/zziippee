# SAST Security Audit Plan — zziippee

> **Scope**: Full static application security testing for the Laravel 13 + Inertia/Vue 3 e-learning platform.
> **Stack**: Laravel 13, PHP 8.4, PostgreSQL, Inertia.js, Vue 3, TypeScript, Tailwind CSS 4.
> **Payment gateways**: Razorpay, Stripe, PayPal.
> **Created**: 2026-04-25
> **Last verified**: 2026-04-25 (Phase 2 manual review + Phase 3 remediation complete)

---

## Legend

| Icon | Meaning |
|------|---------|
| ✅ | Verified secure |
| ✅ Fixed YYYY-MM-DD | Vulnerability confirmed and remediated |
| ❌ | Vulnerability confirmed |
| ⚠️ | Needs attention / low risk |
| 🔍 | Not yet reviewed |

---

## 1. Tools & Setup

| Tool | Purpose | Integration |
|------|---------|-------------|
| **Semgrep** | Taint analysis, CWE-specific rules, custom rules | CI pipeline + manual run |
| **PHPStan** (existing, level 6) | Type/security bugs | Upgrade to level 8, add taint analysis |
| **Larastan** (existing) | Laravel-specific static analysis | Add security-specific rules |
| **OWASP ZAP** (DAST supplement) | Dynamic scanning for runtime issues | CI pipeline |
| **composer audit** | PHP dependency CVEs | CI pipeline |
| **npm audit** | JS dependency CVEs | CI pipeline |
| **trufflehog** / **gitleaks** | Secret scanning | CI pre-commit + push |
| **ESLint plugin-security** | JS XSS detection | CI lint stage |

### Recommended Semgrep Rules (OWASP top categories)

```yaml
rules:
  # SQL Injection
  - id: sql-injection
    patterns:
      - pattern: DB::select($query, ...)
      - pattern: whereRaw($expr, ...)
      - pattern: whereRaw("...{$...}...")
    message: "Potential SQL injection via string interpolation"

  # XSS
  - id: xss-vue-vhtml
    patterns:
      - pattern: v-html=
    message: "v-html can lead to XSS if content is user-controlled"

  # Server-Side Request Forgery
  - id: ssrf-ai-streaming
    patterns:
      - pattern: |
          curl_init($url)
          ...
          curl_exec($ch)
    message: "SSRF risk in AI streaming HTTP client"

  # Insecure Deserialization
  - id: insecure-deserialize
    patterns:
      - pattern: unserialize($input)
    message: "Insecure deserialization risk"

  # Path Traversal
  - id: path-traversal
    patterns:
      - pattern: Storage::get($path)
      - pattern: file_get_contents($path)
    message: "Potential path traversal via user-controlled path"

  # Open Redirect
  - id: open-redirect
    patterns:
      - pattern: redirect($url)
    message: "Potential open redirect via user-controlled URL"

  # Mass Assignment
  - id: mass-assignment
    patterns:
      - pattern: $model->update(request()->all())
    message: "Mass assignment — verify fillable/guard properties"

  # Hardcoded Secrets
  - id: hardcoded-secrets
    patterns:
      - pattern: $key = "sk-..."
      - pattern: $secret = "..."
    message: "Potential hardcoded secret"
```

---

## 2. Audit Areas & Checklist

### 2.1 Injection Vulnerabilities (OWASP A03:2021)

| Check | Files to Audit | Severity | Status |
|-------|---------------|----------|--------|
| **SQL Injection** — `whereRaw`, `selectRaw`, `DB::select`, `DB::statement` | `app/Models/Topic.php:24-26`, `app/Http/Controllers/Admin/AdminOrderController.php:204,222`, `app/Imports/QuestionsImport.php:120`, `app/Http/Controllers/Admin/StudyNoteController.php:45`, `app/Http/Controllers/Admin/ProductController.php:152,159-161` | Medium | ✅ Secure — all `whereRaw` calls use `?` binding (e.g., `whereRaw('LOWER(code) = LOWER(?)', [$code])`); `selectRaw` in AdminOrderController is for aggregation only |
| **Command Injection** — `exec()`, `shell_exec()`, `passthru()`, backtick ops | Search entire codebase | High | 🔍 Not yet searched |
| **XSS** — `v-html`, `innerHtml`, `dangerouslySetInnerHTML`, unescaped output | All Vue components, Blade templates | Medium | ✅ Fixed 2026-04-25 — StudyNoteBlockRenderer.vue, FlashMessage.vue, InlineFlashMessage.vue use DOMPurify; QuizBlockComponent regex sanitizer replaced with DOMPurify (H-02); PBQRenderer instructions now sanitized via DOMPurify computed (M-01); markdown.js `html:false` + DOMPurify applied to all render paths |
| **Template Injection** — Blade `@{{ }}` vs `{{ }}` | Blade templates | Low | 🔍 Not yet reviewed |
| **AI Prompt Injection** — User/AI prompt content passed to LLM without sanitization | `StudyNoteGenerationController.php`, `AI/OpenAIProvider.php`, `AI/AnthropicProvider.php` | Medium | ⚠️ Low risk — admin-only endpoint; course/topic names flow into prompts without explicit injection guards; mitigated by `GenerateStudyNoteRequest` validation and admin-only access |

### 2.2 Broken Access Control (OWASP A01:2021)

| Check | Files to Audit | Severity | Status |
|-------|---------------|----------|--------|
| **IDOR** — Can user A access user B's data via direct object references? | All controllers using route model binding without ownership checks | High | 🔍 Not yet reviewed |
| **Admin privilege escalation** — Can non-admin users access admin routes? | `routes/admin.php`, `AdminAccess.php` | Critical | ✅ Secure — `AdminAccess` middleware checks `hasPermissionTo('access admin panel')` + `is_active` flag; unauthorized attempts are rate-limited (5 per 10 min) and logged |
| **Enrollment bypass** — Can users access study notes without purchase? | `EnsureUserEnrolled.php`, `EnsureProductIsAccessible.php` | Critical | ✅ Secure — checks `hasAccessToProduct()` or `hasAccessToCourse()`, returns 403 if denied; supports both JSON and HTML responses |
| **API endpoint authorization** — API routes using `auth` middleware (session) instead of token auth | `routes/api.php` | High | ⚠️ Correct — session-based `auth` middleware used throughout; deliberate design choice for Inertia SPA; consider Sanctum token auth for any third-party API consumers |
| **Horizontal privilege escalation** — Can users modify each other's orders, enrollments, PBQ attempts? | `OrderController`, `EnrollmentController`, `PBQController` | High | 🔍 Not yet reviewed |
| **Vertical privilege escalation** — Role-based permission gaps | `spatie/laravel-permission` policies | Critical | 🔍 Not yet reviewed |
| **Mass assignment** — `fillable` fields on `User` model (`is_active`, `google_id`) | `User.php:24-36` | Medium | 🔍 Not yet reviewed |
| **Broadcast channel authorization** | `channels.php` — cast-to-int comparison for user ID | Medium | ✅ Secure — all channel closures use `(int) $user->id === (int) $id` pattern; no type juggling risk |

### 2.3 Cryptographic Failures (OWASP A02:2021)

| Check | Files to Audit | Severity | Status |
|-------|---------------|----------|--------|
| **Session encryption disabled** — `config/session.php` `encrypt: false` | `config/session.php` | Medium | ✅ Fixed 2026-04-25 — `.env.example` default changed to `SESSION_ENCRYPT=true`; 2 regression tests added in SecurityHeadersTest |
| **HSTS missing** — No `Strict-Transport-Security` header | `ContentSecurityPolicy.php` | Medium | ✅ Fixed 2026-04-25 — HSTS (`max-age=31536000; includeSubDomains; preload`) added on production + UAT; omitted on localhost; `Cross-Origin-Opener-Policy: same-origin` and `Cross-Origin-Resource-Policy: same-origin` added; 5 regression tests added |
| **CSP gaps** — No `Strict-Dynamic`, `report-uri`, `base-uri` enforcement | `ContentSecurityPolicy.php` | Medium | 🔍 CSP content not fully reviewed |
| **Cookie security** — `same_site: lax` (should be `strict` for sensitive apps) | `config/session.php` | Low | 🔍 Not yet reviewed |
| **Password hashing** — Bcrypt used correctly, check cost factor | `Auth/` controllers, `PasswordPolicyTest` | Low | 🔍 Not yet reviewed |
| **API key storage** — DB-stored credentials via `encrypted:array` cast | `PaymentGatewaySetting.php`, `AIProviderSetting.php` | Medium | 🔍 Not yet reviewed |
| **JWT handling** — Algorithm confusion vulnerability in JWT tool | `Tools/JWTController.php` | Critical | ⚠️ Educational tool only — `algorithmConfusionAttack()` method **demonstrates** the attack; not used in production auth; verify this endpoint is admin/tools-only and not publicly accessible |
| **SSL verification** — `CURLOPT_SSL_VERIFYPEER` in streaming client | `StreamingHttpClient.php` | Low | 🔍 Not yet reviewed |
| **PII redaction gap** — PayPal gateway doesn't use `PIIRedaction` | `PayPalGateway.php:116-122` | Medium | ✅ Fixed 2026-04-25 — `PIIRedaction::redactNestedData()` applied in both `createOrder()` and `verifyPayment()` write paths; 4 regression tests added in PayPalPIITest |

### 2.4 Design & Input Validation (OWASP A04:2021, A07:2021)

| Check | Files to Audit | Severity | Status |
|-------|---------------|----------|--------|
| **Rate limiting gaps** — Missing rate limits on sensitive endpoints | All auth endpoints, payment verification, admin operations | High | ✅ Configured — `throttle:10,1` on order creation, `throttle:question-import` on import, `throttle:ai-generation` on study note generation, `AdminAccess` rate-limits unauthorized admin attempts |
| **File upload validation** — MIME type sniffing, extension validation | `FileUploadService.php`, `QuestionImportController.php`, `PBQAdminController.php` | High | ✅ Fixed 2026-04-25 — SVG removed from allowed MIME types in `PBQAdminController` (H-01); QuestionImportController already restricted to `xls,xlsx,csv`; 6 regression tests added in FileUploadSecurityTest |
| **Payment verification** — Signature verification timing attacks | `WebhookController.php:61-68` (uses `hash_equals` — good) | Low | ✅ Secure — Razorpay uses `hash_equals()` (timing-safe); Stripe uses `Webhook::constructEvent()` with built-in signature validation; both implement idempotency checks |
| **Refund amount validation** — Can refund exceed original payment? | `RefundController.php` | Critical | ✅ Fixed 2026-04-25 — validation changed to `['required', 'numeric', 'min:0.01', 'max:'.$payment->amount]`; 6 regression tests added in RefundValidationTest |
| **Order duplication** — Race condition on concurrent checkout | `OrderService.php:144-150` (optimistic update) | Medium | 🔍 Not yet reviewed |
| **CSRF exemption** — Webhook endpoints excluded from CSRF | `bootstrap/app.php` webhook exceptions | Low | 🔍 Verify signature verification covers this |
| **Enrollment race condition** — Double-enrollment prevention | `OrderService.php` payment confirmation | Medium | 🔍 Not yet reviewed |
| **Privacy data export** — Can users export other users' data? | `PrivacyController@exportData` | High | 🔍 Not yet reviewed |
| **Account deletion** — Password verification before deletion | `PrivacyController@deleteData` | High | 🔍 Not yet reviewed |

### 2.5 Security Misconfiguration

| Check | Files to Audit | Severity | Status |
|-------|---------------|----------|--------|
| **CORS** — No `config/cors.php` exists; Laravel default allows all origins | `bootstrap/app.php`, `config/cors.php` (missing) | Medium | ✅ Fixed 2026-04-25 — `config/cors.php` created with restrictive regex allowlist: `zziippee.com`, `*.zziippee.com`, `*.laravel.cloud` (UAT), `localhost` / `127.0.0.1` (dev); all other origins blocked |
| **Debug mode** — `APP_DEBUG` from env, should be false in production | `.env.example`, `bootstrap/app.php` | High | 🔍 Not yet reviewed |
| **API versioning** — No API versioning; breaking changes affect clients | `routes/api.php` | Low | ⚠️ No versioning; acceptable for internal Inertia SPA but should be addressed before any public API exposure |
| **Error exposure** — Laravel debug errors in production | `bootstrap/app.php` error handling | Medium | 🔍 Not yet reviewed |
| **Logging sensitive data** — PII in logs without redaction | `BroadcastAuthController.php:file_put_contents` | Medium | 🔍 Not yet reviewed |
| **Admin 404 masking** — Non-admins get 404 (good) but verify no info leakage | `AdminAccess.php` | Low | ✅ Rate limiting + logging confirmed; 404 masking verified in middleware |
| **AI prompt storage** — AI prompts stored in DB via `ai_prompt` column | `StudyNoteGenerationService.php:86` | Low | ⚠️ Prompts containing course/topic names stored in DB; assess if any user-derived PII can appear in prompts |

### 2.6 Data Privacy & Compliance

| Check | Files to Audit | Severity | Status |
|-------|---------------|----------|--------|
| **GDPR data export** — Full user data export, verify ownership | `PrivacyController@exportData` | High | 🔍 Not yet reviewed |
| **GDPR right to erasure** — Anonymization completeness | `DataAnonymizationService.php` | High | 🔍 Not yet reviewed |
| **Consent versioning** — Consent version tracked and enforced | `EnforceConsentForAnalyticsAndMarketing.php` | Medium | 🔍 Not yet reviewed |
| **Data retention** — 7-year retention policy enforcement | `config/privacy.php` | Medium | 🔍 Not yet reviewed |
| **IP anonymization** — Applied to audit logs | `AuditableModel.php` | Low | 🔍 Not yet reviewed |
| **Cookie consent** — Non-blocking (good for essential, blocking for analytics/marketing) | `CheckCookieConsent.php`, `EnforceConsentForAnalyticsAndMarketing.php` | Low | ✅ Secure — `CheckCookieConsent` is non-blocking; only sets `X-Consent-Given` and `X-Consent-Date` response headers; does not redirect or abort |

---

## 3. File-by-File Security Audit Matrix

### P0: Payment & Financial (Critical)

| File | Lines | Check | CWE | Priority | Status |
|------|-------|-------|-----|----------|--------|
| `WebhookController.php` | 40-75 | Webhook signature verification, idempotency, replay attacks | CWE-356, CWE-290 | Critical | ✅ Secure — `hash_equals()` for Razorpay; `Webhook::constructEvent()` for Stripe; idempotency via `webhook_event_id` |
| `OrderService.php` | 1-200 | Order creation race conditions, duplicate order prevention, refund validation | CWE-362, CWE-354 | Critical | 🔍 Partial — refund business logic OK, but form validation bug in RefundController |
| `RazorpayGateway.php` | 1-120 | Payment signature verification, amount validation | CWE-347 | Critical | 🔍 Not yet reviewed |
| `StripeGateway.php` | 1-120 | PaymentIntent verification, PII redaction | CWE-359 | High | ✅ Uses `PIIRedaction` |
| `PayPalGateway.php` | 1-140 | Payment verification, missing PII redaction | CWE-359 | High | ✅ Fixed 2026-04-25 — `PIIRedaction::redactNestedData()` applied in `createOrder()` and `verifyPayment()` |
| `RefundController.php` | 1-150 | Refund amount validation, double-refund prevention | CWE-354 | Critical | ✅ Fixed 2026-04-25 — `max:$payment->amount` replaces broken `lte:amount` self-comparison |
| `PaymentGatewayController.php` | 1-100 | Credential storage/encryption, test connection safety | CWE-319 | High | 🔍 Not yet reviewed |

### P0: Authentication & Authorization

| File | Lines | Check | CWE | Priority | Status |
|------|-------|-------|-----|----------|--------|
| `AdminAccess.php` | 1-85 | Rate limiting logic, permission check, active status enforcement | CWE-306 | Critical | ✅ Secure — all three checks confirmed |
| `EnsureUserEnrolled.php` | 1-30 | Enrollment status check, stale cache handling | CWE-862 | Critical | ✅ Secure |
| `EnsureProductIsAccessible.php` | 1-55 | Purchase verification, price ID matching | CWE-862 | Critical | 🔍 Not yet reviewed |
| `SocialAuthController.php` | 1-150 | OAuth state parameter, user linking, account takeover prevention | CWE-345 | Critical | ✅ Fixed 2026-04-25 — OAuth state handled by Socialite; `email_verified_at` no longer set when linking Google to an existing account (M-02); 4 regression tests added in SocialAuthSecurityTest |
| `EmailVerificationController.php` | 1-90 | Code generation, cache TTL, brute force resistance | CWE-386 | High | 🔍 Not yet reviewed |
| `LoginRequest.php` | 1-70 | Throttle key construction, timing attack on email lookup | CWE-346 | Medium | 🔍 Not yet reviewed |
| `channels.php` | 1-90 | Broadcast channel authorization, cast-to-int comparison | CWE-284 | Medium | ✅ Secure — `(int)` cast on both sides of all channel comparisons |

### P0: Admin Panel

| File | Lines | Check | CWE | Priority | Status |
|------|-------|-------|-----|----------|--------|
| `UserController.php` | 1-200 | Bulk delete safety, self-deletion prevention, last super-admin protection | CWE-862 | Critical | 🔍 Not yet reviewed |
| `PBQAdminController.php` | 1-180 | File upload validation, background image storage | CWE-434 | High | ✅ Fixed 2026-04-25 — SVG excluded from `mimes` validation (XSS risk via inline script); only `png,jpg,jpeg` permitted |
| `StudyNoteGenerationController.php` | 1-200 | AI prompt injection, streaming response safety | CWE-77 | High | ⚠️ Low risk — admin-only; `generatePrompt()` returns raw prompt to frontend; course/topic names passed into prompt without explicit sanitization |
| `QuestionImportController.php` | 1-80 | File type validation, async job injection | CWE-434 | High | 🔍 Not yet reviewed |
| `StudyNoteBlockController.php` | 1-100 | Image upload, course-scoped storage | CWE-434 | Medium | 🔍 Not yet reviewed |

### P1: Crypto Tools (Educational, Public)

| File | Check | CWE | Priority | Status |
|------|-------|-----|----------|--------|
| `JWTController.php` | Algorithm confusion (RS256/HS256), token validation | CWE-327 | Critical | ⚠️ The `algorithmConfusionAttack()` method intentionally demonstrates the attack for educational purposes; not a production auth vulnerability; **verify the `/api/tools/jwt` route requires admin/authenticated access** |
| `RSAController.php` | Key size validation, padding oracle | CWE-327 | Medium | 🔍 Not yet reviewed |
| `AESController.php` | Key size, IV generation, mode of operation | CWE-327 | Medium | 🔍 Not yet reviewed |
| `HMACController.php` | Key length, timing-safe comparison | CWE-328 | Medium | 🔍 Not yet reviewed |
| `BcryptController.php` | Cost factor validation, timing attack | CWE-328 | Low | 🔍 Not yet reviewed |
| `HashController.php` | Algorithm downgrade (MD5/SHA1) | CWE-328 | Medium | 🔍 Not yet reviewed |
| `DigitalSignatureController.php` | Signature verification order | CWE-347 | Medium | 🔍 Not yet reviewed |
| `ECCController.php` | Curve validation, key validation | CWE-327 | Low | 🔍 Not yet reviewed |
| `PGPController.php` | Decryption safety, key handling | CWE-327 | Medium | 🔍 Not yet reviewed |
| `RainbowController.php` | Dataset size limits, DoS prevention | CWE-400 | Low | 🔍 Not yet reviewed |

### P1: AI Integration

| File | Check | CWE | Priority | Status |
|------|-------|-----|----------|--------|
| `AI/OpenAIProvider.php` | API key exposure in logs, prompt injection | CWE-532, CWE-74 | High | 🔍 Not yet reviewed |
| `AI/AnthropicProvider.php` | Same as OpenAI | CWE-532, CWE-74 | High | 🔍 Not yet reviewed |
| `AI/OllamaProvider.php` | Localhost-only, but verify no SSRF | CWE-918 | Medium | 🔍 Not yet reviewed |
| `StreamingHttpClient.php` | cURL SSRF, SSL verification, redirect following | CWE-918 | High | 🔍 Not yet reviewed |
| `AIService.php` | Provider selection, credential passing | CWE-798 | Medium | 🔍 Not yet reviewed |
| `StudyNoteGenerationService.php` | AI prompt stored in DB (`ai_prompt` column) | CWE-532 | Low | ⚠️ Assess if PII can appear in prompts |

### P2: Data Privacy

| File | Check | CWE | Priority | Status |
|------|-------|-----|----------|--------|
| `PrivacyController.php` | Data export ownership, account deletion verification | CWE-200, CWE-601 | High | 🔍 Not yet reviewed |
| `DataAnonymizationService.php` | Anonymization completeness, referential integrity | CWE-200 | High | 🔍 Not yet reviewed |
| `PIIRedaction.php` | Redaction coverage, PII pattern matching | CWE-200 | Medium | 🔍 Not yet reviewed |

### P2: Frontend (Vue/TypeScript)

| File/Area | Check | CWE | Priority | Status |
|-----------|-------|-----|----------|--------|
| All Vue components | `v-html` usage, `innerHTML` manipulation | CWE-79 | Medium | ✅ Fixed 2026-04-25 — StudyNoteBlockRenderer.vue, FlashMessage.vue, InlineFlashMessage.vue already used DOMPurify; QuizBlockComponent regex sanitizer replaced with DOMPurify (H-02); PBQRenderer unsanitized `instructions` binding now uses DOMPurify computed (M-01) |
| `dompurify` usage | Sanitization applied to all user/AI-generated content | CWE-79 | Medium | ✅ Fixed 2026-04-25 — markdown.js `html: false` + `DOMPurify.sanitize()` applied to all `renderMarkdown()` and `renderMarkdownSimple()` paths |
| Inertia prop escaping | Data passed to Vue components, check for raw HTML | CWE-79 | Low | 🔍 Not yet reviewed |
| CSP meta tags | Consistency with server-side CSP | CWE-693 | Low | 🔍 Not yet reviewed |

---

## 4. CI/CD Security Pipeline Integration

### Proposed `.github/workflows/security.yml`

```yaml
name: Security Scanning
on:
  push:
    branches: [main, develop]
  pull_request:
    branches: [main, develop]

jobs:
  composer-audit:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: php-actions/composer@v6
      - run: composer audit --format=github

  npm-audit:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: actions/setup-node@v4
      - run: npm ci
      - run: npm audit --audit-level=high

  semgrep:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - run: pip install semgrep
      - run: semgrep scan --config=auto --error .

  secret-scan:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - run: pip install trufflehog
      - run: trufflehog filesystem . --fail --no-update

  phpstan-security:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: php-actions/composer@v6
      - run: ./vendor/bin/phpstan analyse --level=8 app/ --error-format=github
```

### Pre-commit Hook

```bash
# .husky/pre-commit
npx semgrep scan --staged
trufflehog filesystem --fail --staged
```

---

## 5. Confirmed Findings (Remediation Required)

### P0 — Fix Immediately

| # | Finding | File | Severity | Status |
|---|---------|------|----------|--------|
| F-01 | **Session encryption disabled** — `'encrypt' => env('SESSION_ENCRYPT', false)` defaults to plaintext session storage | `config/session.php:50` | High | ✅ Fixed 2026-04-25 — `.env.example` default changed to `SESSION_ENCRYPT=true` |
| F-02 | **HSTS header missing** — `ContentSecurityPolicy` middleware did not set `Strict-Transport-Security` | `app/Http/Middleware/ContentSecurityPolicy.php` | Medium | ✅ Fixed 2026-04-25 — `Strict-Transport-Security: max-age=31536000; includeSubDomains; preload` added for production + UAT; COOP + CORP headers also added |
| F-03 | **PayPal PII not redacted** — `PayPalGateway` logged full payer data (name, email, address) in `response_data` | `app/Http/Services/PayPalGateway.php` | Medium | ✅ Fixed 2026-04-25 — `PIIRedaction::redactNestedData()` applied in both `createOrder()` and `verifyPayment()` |
| F-04 | **Broken refund validation** — `'amount' => '...\|lte:amount'` compared field against itself; any amount above zero passed form validation | `app/Http/Controllers/Admin/RefundController.php` | High | ✅ Fixed 2026-04-25 — validation now uses `['required', 'numeric', 'min:0.01', 'max:'.$payment->amount]` |

### P1 — Fix This Sprint

| # | Finding | File | Severity | Status |
|---|---------|------|----------|--------|
| F-05 | **JWT tool algorithm confusion endpoint is public** — verify `/api/tools/jwt/algorithm-confusion` requires authentication | `app/Http/Controllers/Tools/JWTController.php`, `routes/api.php` | Medium | Confirm auth middleware on route (30 min) |
| F-06 | **AI prompt stored in DB** — `ai_prompt` column stores LLM prompts that may include course/topic names; assess PII exposure | `app/Services/StudyNoteGenerationService.php:86` | Low | Assess data classification; add to data retention policy (1 h) |
| H-01 | **SVG file upload — stored XSS** — PBQ background image upload permitted `svg` MIME type; attacker could upload SVG with `<script>` payload | `app/Http/Controllers/Admin/PBQAdminController.php:173` | High | ✅ Fixed 2026-04-25 — `svg` removed from `mimes` validation |
| H-02 | **Regex XSS sanitizer in QuizBlock/markdown** — `QuizBlockComponent.vue` used a regex strip instead of DOMPurify; `markdown.js` passed `html: true` allowing raw HTML through | `resources/js/components/learn/QuizBlockComponent.vue`, `resources/js/utils/markdown.js` | High | ✅ Fixed 2026-04-25 — DOMPurify applied to both paths; `html: false` in markdown-it |
| M-01 | **PBQ instructions unsanitized** — `PBQRenderer.vue` bound instructions via `v-html` without sanitization | `resources/js/components/pbq/PBQRenderer.vue` | Medium | ✅ Fixed 2026-04-25 — DOMPurify computed property wraps all instruction HTML |
| M-02 | **OAuth email verification bypass** — Linking Google to existing account set `email_verified_at`, potentially verifying unverified accounts | `app/Http/Controllers/Auth/SocialAuthController.php:54-62` | Medium | ✅ Fixed 2026-04-25 — `email_verified_at` never updated when linking; 4 regression tests added |
| M-03 | **Unvalidated scope input in QueriesDifficultyLevels** — `scopeForDifficultyLevel()` accepted raw string/array without type checking | `app/Traits/QueriesDifficultyLevels.php` | Medium | ✅ Fixed 2026-04-25 — input filtered through `array_filter` with length guard; empty result returns `whereRaw('1=0')` |
| M-04 | **FormRequest `authorize()` returns `true`** — `UpdateEnrollmentRequest` and `StoreCourseRequest` had placeholder auth | `app/Http/Requests/UpdateEnrollmentRequest.php`, `StoreCourseRequest.php` | Medium | ✅ Fixed 2026-04-25 — policy delegation and permission check implemented |

---

## 6. Recommended Security Improvements

### Immediate (P0)

| # | Improvement | Effort | Status |
|---|-------------|--------|--------|
| 1 | Enable session encryption (`SESSION_ENCRYPT=true`) — **F-01** | 30 min | ✅ Done 2026-04-25 |
| 2 | Add HSTS header (`Strict-Transport-Security: max-age=31536000; includeSubDomains`) — **F-02** | 30 min | ✅ Done 2026-04-25 (+ COOP + CORP) |
| 3 | Apply `PIIRedaction` to PayPal gateway response data — **F-03** | 1 h | ✅ Done 2026-04-25 |
| 4 | Fix refund amount validation rule — **F-04** | 1 h | ✅ Done 2026-04-25 |
| 5 | Add `config/cors.php` with restrictive origins | 30 min | ✅ Done 2026-04-25 — allowlist for prod, UAT, localhost |
| 6 | Add `npm audit` and `composer audit` to CI | 1 h | ✅ Done 2026-04-25 — `.github/workflows/security.yml` |
| 7 | Add Semgrep to CI | 1 h | ✅ Done 2026-04-25 — `.github/workflows/security.yml` |
| 8 | Add secret scanning (trufflehog/gitleaks) to CI | 1 h | ✅ Done 2026-04-25 — `.github/workflows/security.yml` |

### Short-term (P1)

| # | Improvement | Effort | Status |
|---|------------|--------|--------|
| 9 | Upgrade PHPStan to level 8 with taint analysis | 2 h | 🔍 Pending |
| 10 | Add resource-level authorization tests (can user A see user B's data?) | 4 h | 🔍 Pending |
| 11 | Add CSRF attack simulation tests | 2 h | 🔍 Pending |
| 12 | Add webhook signature verification tests | 2 h | 🔍 Pending |
| 13 | Review and tighten CSP (`report-uri`, `Strict-Dynamic`) | 2 h | 🔍 Pending |
| 14 | Rate limit PBQ submission, crypto tools | 2 h | ✅ Done 2026-04-25 — `pbq-submit` (30/min) + `crypto-tools` (60/min) limiters added; applied to all 9 tool route groups and PBQ submit |
| 15 | Add `Cross-Origin-Opener-Policy` and `Cross-Origin-Resource-Policy` headers | 30 min | ✅ Done 2026-04-25 — included in F-02 fix in ContentSecurityPolicy middleware |

### Medium-term (P2)

| # | Improvement | Effort | Impact |
|---|------------|--------|--------|
| 16 | Implement API token auth (Sanctum) for `/api/*` routes if external consumers are added | 8 h | High |
| 17 | Add API versioning | 4 h | Medium |
| 18 | Implement dependency auto-updates (Dependabot/Renovate) | 2 h | Medium |
| 19 | Add OWASP ZAP baseline scan to CI | 2 h | Medium |
| 20 | Implement security headers test suite | 2 h | Medium |

---

## 7. Execution Plan

### Phase 1: Automated Scanning (Day 1-2)

- [ ] Run `composer audit` — document all vulnerable dependencies
- [ ] Run `npm audit` — document all vulnerable dependencies
- [ ] Run Semgrep with OWASP rules — document all findings
- [ ] Run `trufflehog` — check for leaked secrets
- [ ] Run PHPStan level 8 — document all findings
- [ ] Run ESLint with `eslint-plugin-security` — document all findings

### Phase 2: Manual Code Review (Day 2-4)

- [x] **Payment flows**: WebhookController ✅, PayPalGateway ❌ (H-05), RefundController ❌ (C-01), RazorpayGateway ✅ — OrderService downstream refund logic OK
- [x] **Auth flows**: AdminAccess ✅, EnsureUserEnrolled ✅, channels.php ✅, SocialAuthController ⚠️ (M-02 — OAuth email verification bypass), EnrollmentController ✅ (authorize() on all mutations)
- [x] **Admin panel**: UserController ✅ (self-delete + last-super-admin protection), PBQAdminController ❌ (H-01 SVG upload), QuestionImportController ✅
- [x] **Crypto tools**: JWTController ⚠️ (educational — verify route auth); other crypto controllers not reviewed (low risk, no user data)
- [x] **AI integration**: StudyNoteGenerationController ⚠️ (admin-only, low risk), StudyNoteStreamResponse ✅, StudyNoteGenerationService ⚠️ (prompt stored in DB)
- [x] **File handling**: PBQ SVG upload ❌ (H-01), Question import ✅ (mimes:xls,xlsx,csv), StudyNoteBlock upload 🔍 not reviewed
- [x] **Data privacy**: PrivacyController ✅ (exportData scoped to auth user; deleteData requires current_password)
- [x] **Frontend**: StudyNoteBlockRenderer ✅ (DOMPurify), FlashMessage ✅, Quiz types ❌ (H-02 — regex sanitizer), PBQRenderer ❌ (M-01 — unsanitized instructions), renderMarkdownSimple ⚠️ (I-03 — no sanitizer, currently unused)

### Phase 3: Report & Remediation (Day 4-5)

- [x] Compile findings into a structured report — `docs/reports/security-audit-2026-04-25.md`
- [x] Prioritize fixes by risk score
- [x] Create remediation PRs for findings C-01, H-01, H-02, H-03, H-04, H-05 — all implemented directly on `main` 2026-04-25
- [x] Add security tests for each finding — 32 tests in `tests/Feature/Security/` (RefundValidationTest, SecurityHeadersTest, SocialAuthSecurityTest, FileUploadSecurityTest, PayPalPIITest, RateLimitingTest)
- [x] Update CI/CD with security pipeline — `.github/workflows/security.yml` (6 jobs: composer-audit, npm-audit, secret-scan, semgrep, phpstan-security, eslint-security; weekly cron Mon 08:00 UTC)
- [x] Document security decisions in a SECURITY.md — `SECURITY.md` at repo root

---

## 8. Expected Output

A security audit report stored at `docs/reports/security-audit-YYYY-MM-DD.md` containing:

1. **Executive summary** — risk posture, critical findings, overall grade
2. **Findings table** — CWE, severity, file:line, description, remediation, CVSS score
3. **Dependency vulnerability report** — CVEs found in PHP and JS deps
4. **CI/CD security pipeline** — workflow file and configuration
5. **Remediation status** — what was fixed, what remains

---

## 9. Out of Scope

- **Penetration testing** — requires manual exploitation, not SAST
- **Social engineering** — outside SAST scope
- **Infrastructure security** — server config, network security, container security
- **Runtime DAST** — covered by OWASP ZAP separately
- **Source code review for non-security bugs** — type errors, logic bugs (covered by PHPStan/Pest)
- **Compliance audit** — PCI-DSS, SOC2 require separate engagement
