# Security Policy

## Supported Environments

| Environment | Domain | Support |
|-------------|--------|---------|
| Production | zziippee.com | Active |
| UAT | zziippee.laravel.cloud | Active |
| Development | localhost | Dev only |

## Reporting a Vulnerability

**Do not create a public GitHub issue for security vulnerabilities.**

Email **saaz.rai@gmail.com** with:
- A description of the vulnerability
- Steps to reproduce
- Potential impact
- Any suggested remediation

You will receive an acknowledgement within 48 hours. Critical issues will be triaged within 24 hours.

---

## Security Architecture

### Authentication
- **Email + password** via Laravel Breeze with bcrypt hashing
- **Google OAuth** via Laravel Socialite (state parameter handled by Socialite)
- Sessions are encrypted at rest (`SESSION_ENCRYPT=true`)
- Session cookies use `SameSite=Lax` (Laravel default)
- Admin routes require `access admin panel` permission + active account status (`is_active=true`)

### Authorization
- RBAC via `spatie/laravel-permission` (roles: super-admin, admin, moderator, user)
- Enrollment gate (`EnsureUserEnrolled` middleware) on all `/learn/*` routes
- Policy classes for Enrollment, Payment, Course — enforced in controllers with `$this->authorize()`
- Admin access failures are rate-limited (5 per 10 min) and logged

### Payment Security
- **Razorpay**: HMAC-SHA256 webhook signature via `hash_equals()` (timing-safe)
- **Stripe**: `Webhook::constructEvent()` with signature verification
- **PayPal**: Payment captured and verified via PayPal API
- All gateways apply `PIIRedaction` to `response_data` before DB persistence
- Webhook idempotency enforced via `webhook_event_id` uniqueness check (Stripe)

### Content Security
- `Content-Security-Policy` header enforced on all responses
- `X-Content-Type-Options: nosniff`
- `Strict-Transport-Security: max-age=31536000; includeSubDomains; preload` (non-local)
- `Cross-Origin-Opener-Policy: same-origin`
- `Cross-Origin-Resource-Policy: same-origin`
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Permissions-Policy: geolocation=(), microphone=(), camera=()`

### XSS Prevention
- All `v-html` bindings go through `DOMPurify.sanitize()` (StudyNoteBlockRenderer, FlashMessage, PBQRenderer)
- Markdown rendered via `markdown-it` with `html: false` + DOMPurify on output
- SVG file uploads are blocked on all upload endpoints

### File Uploads
- PBQ background images: `mimes:png,jpg,jpeg` — SVG excluded
- Question imports: `mimes:xls,xlsx,csv` with 10 MB limit
- All uploads go through Laravel's MIME validation (`getimagesize()` for images)

### Rate Limiting
| Endpoint | Limit | Key |
|----------|-------|-----|
| Order creation | 10/min | user/IP |
| AI study note generation | 20/min | user/IP |
| Question import | 5/min | user/IP |
| PBQ answer submission | 30/min | user/IP |
| Crypto tools | 60/min | IP |
| Admin access failures | 5/10min | IP |

### CORS
CORS is configured in `config/cors.php`. Allowed origins:
- `https://zziippee.com` and `*.zziippee.com`
- `https://*.laravel.cloud` (UAT)
- `http://localhost:*` and `http://127.0.0.1:*` (dev only)

### Data Privacy
- GDPR data export scoped to authenticated user (`$request->user()`)
- Account deletion requires `current_password` verification
- PII redacted from payment gateway response data before storage
- Cookie consent tracked with version, IP, and user agent
- 7-year data retention policy enforced via `config/privacy.php`

---

## Production Deployment Checklist

Before every production deployment, verify:

- [ ] `APP_DEBUG=false` in production `.env`
- [ ] `APP_ENV=production` in production `.env`
- [ ] `SESSION_ENCRYPT=true` in production `.env`
- [ ] `SESSION_DRIVER=database` (not `file` or `cookie`)
- [ ] All payment gateway webhook secrets configured
- [ ] `REVERB_SCHEME=https` if using WebSockets
- [ ] Writable storage paths have correct permissions (`775`)
- [ ] `php artisan config:cache` and `route:cache` run post-deploy
- [ ] CI security pipeline passes (composer audit, npm audit, semgrep, trufflehog)

---

## Security CI Pipeline

The `.github/workflows/security.yml` pipeline runs on every push to `main`/`develop` and weekly:

| Job | Tool | What it checks |
|-----|------|----------------|
| `composer-audit` | `composer audit` | PHP dependency CVEs |
| `npm-audit` | `npm audit --audit-level=high` | JS dependency CVEs |
| `secret-scan` | TruffleHog | Leaked secrets in git history |
| `semgrep` | Semgrep (OWASP + PHP + JS rules) | SAST — injection, auth, XSS |
| `phpstan-security` | PHPStan level 6 | Type-level bugs |
| `eslint-security` | eslint-plugin-security | JS-specific security patterns |

---

## Known Intentional Design Decisions

| Area | Decision | Reason |
|------|----------|--------|
| Session auth on `/api/*` | Session-based `auth` middleware, not Sanctum tokens | All consumers are the same-origin Inertia SPA; token auth would add complexity without security benefit |
| No CORS needed for Inertia | `config/cors.php` is restrictive but not blocking | Inertia pages are server-rendered; browser never makes cross-origin requests to the app |
| JWT tool routes public | `/tools/jwt/*` requires no auth | Educational public tools; rate-limited at 60/min/IP |
| OAuth does not auto-verify email | Linking Google to an unverified account does not set `email_verified_at` | Prevents email verification bypass |

---

## Audit History

| Date | Type | Report |
|------|------|--------|
| 2026-04-25 | SAST (manual + automated) | `docs/reports/security-audit-2026-04-25.md` |
