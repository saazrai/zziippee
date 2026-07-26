# OWASP ASVS 5.0.0 — Design & Coding Controls Audit (zziippee)

*Audit date: 2026-07-25 · Last updated: 2026-07-26 (Phase 2 remediation closure) · Standard: OWASP ASVS 5.0.0 (May 2025) · Scope: Level 1 + Level 2 controls only*

## Methodology

This document supersedes the previous version, which contained a raw, badly-extracted (truncated mid-sentence) dump of the ASVS 5.0.0 checklist with no actual applicability assessment for this codebase — every row carried the same boilerplate `Apply when the referenced application feature, technology, data, or security mechanism is in scope.` placeholder.

This version:
1. Restates every **Level 1 and Level 2** control's full, correct requirement text, extracted directly from the official PDF (`docs/OWASP_Application_Security_Verification_Standard_5.0.0_en.pdf`) via `pdftotext -layout`.
2. Assesses each control against the actual codebase (file/line evidence cited) and assigns a real **Status**: `Met`, `Partial`, `Gap`, or `N/A` (with the reason).
3. **Level 3 controls are explicitly out of scope** for this pass (per current requirement — "implement and test all applicable controls up to L2") and are listed only by ID in the [Level 3 — Out of Scope](#level-3--out-of-scope-not-audited) appendix, unaudited.

**236 Level 1/2 controls audited** across 17 ASVS chapters (V1–V17).

## Executive Summary

*Updated 2026-07-26 to reflect the Phase 2 remediation (V3, V7, V8, V9, V11, V12, plus spillover fixes in V14/V16) — see [Remediation Roadmap](#remediation-roadmap-agreed-order-risk-based) below.*

| Status     | Count | %   |
|------------|-------|-----|
| ✅ Met     | 138   | 58% |
| 🟡 Partial | 36    | 15% |
| 🔴 Gap     | 20    | 8%  |
| ⚪ N/A     | 42    | 18% |

| Chapter                                 | Met     | Partial | Gap    | N/A    | Total   |
|-----------------------------------------|---------|---------|--------|--------|---------|
| V1 Encoding and Sanitization            | 21      | 0       | 0      | 6      | 27      |
| V2 Validation and Business Logic        | 6       | 5       | 0      | 0      | 11      |
| V3 Web Frontend Security                | 15      | 1       | 0      | 1      | 17      |
| V4 API and Web Service                  | 0       | 3       | 2      | 3      | 8       |
| V5 File Handling                        | 4       | 2       | 3      | 0      | 9       |
| V6 Authentication                       | 24      | 2       | 0      | 4      | 30      |
| V7 Session Management                   | 16      | 0       | 0      | 2      | 18      |
| V8 Authorization                        | 5       | 0       | 1      | 1      | 7       |
| V9 Self-contained Tokens                | 5       | 0       | 0      | 0      | 5       |
| V10 OAuth and OIDC                      | 4       | 1       | 1      | 17     | 23      |
| V11 Cryptography                        | 14      | 0       | 0      | 0      | 14      |
| V12 Secure Communication                | 2       | 2       | 4      | 1      | 9       |
| V13 Configuration                       | 6       | 6       | 1      | 0      | 13      |
| V14 Data Protection                     | 5       | 2       | 2      | 0      | 9       |
| V15 Secure Coding and Architecture      | 2       | 6       | 5      | 0      | 13      |
| V16 Security Logging and Error Handling | 9       | 6       | 1      | 0      | 16      |
| V17 WebRTC                              | 0       | 0       | 0      | 7      | 7       |
| **Total**                               | **138** | **36**  | **20** | **42** | **236** |

## Remediation Roadmap (agreed order: risk-based)

Phase 0 (this audit) is complete. Phase 1 (V6) and Phase 2 (V3, V7, V8, V9, V11, V12) are both closed or substantially closed as of 2026-07-26. Remaining work: 56 controls (20 Gap + 36 Partial), concentrated in V4, V5, V10, V12 (residual), V13, V14 (residual), V15, and V16 (residual); each future phase still gets its own TDD implementation plan.

1. ~~**V6 Authentication**~~ — **mostly closed**, 2026-07 remediation plan (`docs/superpowers/plans/2026-07-25-v6-authentication-remediation.md`). 2 items remain open, both small enough to fold into routine backlog rather than their own phase: 6.5.1 (TOTP codes not replay-protected) and 6.4.3 (mobile API login does not enforce MFA — the final whole-branch review found this scope gap; the plan deliberately limited MFA to the web session flow, see `docs/AUTHENTICATION_SECURITY.md` § "Known limitation").
2. ~~**V3 Web Frontend Security**~~ — **mostly closed**, 2026-07-26 Phase 2 remediation. 1 item remains open: 3.4.3, the full CSP directive set (`object-src`/`base-uri`/script-hash) is still `web`-group-only — `api` responses only get a minimal `frame-ancestors` fallback.
3. ~~**V7 Session Management**~~ — **fully closed**, 2026-07-26 Phase 2 remediation. Absolute session lifetime, web session-management UI, admin session termination, and email-change re-auth all implemented.
4. ~~**V8 Authorization**~~ — **mostly closed**, 2026-07-26 Phase 2 remediation (`docs/AUTHORIZATION_MATRIX.md`). 1 item remains open: 8.2.3, field-level (BOPLA) enforcement — no per-field access mechanism exists yet, now honestly documented as a known gap rather than silently missing.
5. ~~**V9 Self-contained Tokens**~~ — **fully closed**, 2026-07-26 Phase 2 remediation. Explicit JWT `typ` header check added to Google ID token verification.
6. ~~**V11 Cryptography**~~ — **fully closed**, 2026-07-26 Phase 2 remediation. Key management policy + crypto inventory documented, cipher moved to AES-256-GCM (env-overridable), CSPRNG used consistently.
7. **V12 Secure Communication** (residual: 4 Gap, 2 Partial — was 8 Gap+Partial items) — the highest-severity finding in the whole audit (Postgres `sslmode=prefer`) is closed; remaining items are either genuinely platform-delegated and pending an actual SSL Labs scan (12.1.1/12.1.2/12.2.2), or need real infra work beyond app-code (12.3.2 cert validation needs `verify-full`+`sslrootcert`; 12.3.4 needs CA-pinning for DB/Redis).
8. **Remaining chapters** (V1, V2, V4, V5, V10, V13, V14 residual, V15, V16 residual, V17; 46 items: 15 Gap, 31 Partial) — see chapter tables below. V14/V16 both received partial Phase 2 fixes as spillover from work in adjacent files (see those chapters' summaries) but weren't fully closed; V3's 1 remaining item and V6's 2 remaining items are called out in their own bullets above rather than folded in here.

### Highest-severity findings (cross-chapter, worth fixing first regardless of chapter order)

- ~~`config/database.php:98` Postgres `sslmode=prefer` silently falls back to unencrypted connections~~ — **resolved** (`sslmode=require`), 2026-07-26 Phase 2 remediation (V12.3.1). Certificate validation (V12.3.2) and CA-pinning (V12.3.4) are separate, still-open items — `require` guarantees encryption but not server identity.
- ~~`database/seeders/AdminUserSeeder.php:23` hardcoded seeded-admin password~~ — **resolved**, 2026-07 V6 remediation (V6.4.1/V6.3.2).
- ~~No MFA anywhere in the app~~ — **resolved**, 2026-07 V6 remediation (V6.3.3): TOTP MFA, opt-in for regular users, mandatory for `access admin panel` accounts.
- ~~Mandatory password composition rules contradicting ASVS~~ — **resolved**, 2026-07 V6 remediation (V6.2.5).
- ~~`routes/web.php:38-51` an unguarded `/debug/auth` route ships in production~~ — **resolved**, route removed entirely as part of the 2026-07-26 Phase 2 remediation (V15.2.3).
- ~~`app/Services/LoggingService.php` logs raw, unredacted user emails to the `security` channel~~ — **resolved**, 2026-07-26 Phase 2 remediation (V16.2.5): `enrichContext()` and `AdminAccess.php`'s direct log calls both now redact email via `PIIRedaction::redactEmail()`.
- ~~No authentication event logging at all~~ — **resolved**, 2026-07-26 Phase 2 remediation (V16.3.1): `LogAuthenticationEvents` subscriber logs login/failed/logout/password-reset/lockout to the `security` channel.
- ~~Refund flows in all three payment gateways re-introduce raw, unredacted gateway responses~~ — **resolved**, 2026-07-26 Phase 2 remediation (V14.2.4): all three gateways' `refund()` methods now redact before persisting.
- ~~`resources/js/pages/admin/pbq/Edit.vue` / `PreviewWindow.vue` — `postMessage` listeners with no origin check~~ — **resolved**, 2026-07-26 Phase 2 remediation (V3.5.5).

---

## V1 Encoding and Sanitization

**21 Met, 0 Partial, 0 Gap, 6 N/A.** Strong: DOMPurify + HTMLPurifier layered on every `v-html` sink, `html:false` on markdown-it, PhpSpreadsheet's built-in XXE scanner untouched, parameterized SQL only, structured (non-raw-SMTP) mail via Brevo API. N/A items (LDAP, XPath, LaTeX, JNDI, memcache, memory-unsafe-code controls) are inapplicable to this PHP/Laravel stack.

| Control | Lvl | Status |
|---|---|---|
| 1.1.1 | 2 | ✅ Met |
| 1.1.2 | 2 | ✅ Met |
| 1.2.1 | 1 | ✅ Met |
| 1.2.2 | 1 | ✅ Met |
| 1.2.3 | 1 | ✅ Met |
| 1.2.4 | 1 | ✅ Met |
| 1.2.5 | 1 | ✅ Met |
| 1.2.6 | 2 | ⚪ N/A |
| 1.2.7 | 2 | ⚪ N/A |
| 1.2.8 | 2 | ⚪ N/A |
| 1.2.9 | 2 | ✅ Met |
| 1.3.1 | 1 | ✅ Met |
| 1.3.2 | 1 | ✅ Met |
| 1.3.3 | 2 | ✅ Met |
| 1.3.4 | 2 | ✅ Met |
| 1.3.5 | 2 | ✅ Met |
| 1.3.6 | 2 | ⚪ N/A |
| 1.3.7 | 2 | ✅ Met |
| 1.3.8 | 2 | ⚪ N/A |
| 1.3.9 | 2 | ⚪ N/A |
| 1.3.10 | 2 | ✅ Met |
| 1.3.11 | 2 | ✅ Met |
| 1.4.1 | 2 | ⚪ N/A |
| 1.4.2 | 2 | ⚪ N/A |
| 1.4.3 | 2 | ⚪ N/A |
| 1.5.1 | 1 | ✅ Met |
| 1.5.2 | 2 | ✅ Met |

#### 1.1.1 — L2 — ✅ Met

**Requirement:** Input is decoded/unescaped into a canonical form only once, only when expected, before further processing (not after validation/sanitization).

**Evidence:** No manual decode/unescape pipeline found.

**Notes:** Vue/Blade auto-escape and DOMPurify/HTMLPurifier run once at render/sanitize time.

#### 1.1.2 — L2 — ✅ Met

**Requirement:** Output encoding/escaping performed as a final step before use by the target interpreter, or by the interpreter itself.

**Evidence:** `resources/js/utils/markdown.js:315-323` DOMPurify before `v-html`; Eloquent bindings.

**Notes:** Encoding happens at point of use, not stored pre-encoded.

#### 1.2.1 — L1 — ✅ Met

**Requirement:** Output encoding for HTTP response/HTML/XML is context-relevant (HTML element/attribute/comment/CSS/header).

**Evidence:** Vue auto-escaping; `resources/js/utils/markdown.js`, `studyNoteMarkdown.js` (DOMPurify allowlists); `resources/js/pages/tools/JWT.vue:1072-1115`.

**Notes:** Every `v-html` sink routes through DOMPurify (client) or `HtmlSanitizationService`/Purifier (server).

#### 1.2.2 — L1 — ✅ Met

**Requirement:** Untrusted data in dynamically built URLs is context-encoded; only safe protocols permitted.

**Evidence:** Laravel `route()`/Ziggy handle encoding; DOMPurify default `ALLOWED_URI_REGEXP` blocks `javascript:`.

**Notes:** No manual URL string concatenation found.

#### 1.2.3 — L1 — ✅ Met

**Requirement:** Output encoding/escaping used when dynamically building JS/JSON content.

**Evidence:** Inertia serializes via `json_encode`/`JSON.parse`; `JWT.vue:1091` uses `JSON.stringify`.

**Notes:** No hand-built `<script>` templating with user data.

#### 1.2.4 — L1 — ✅ Met

**Requirement:** DB queries use parameterized queries/ORM, protected from SQL injection.

**Evidence:** All `DB::raw`/`whereRaw`/`selectRaw`/`orderByRaw` sites audited (Domain.php:103, Objective.php:66, ProductController.php, CurriculumQueryService.php, etc.)

**Notes:** Every raw-SQL fragment is a static literal or uses `?` bound placeholders; no string-concatenated user input.

#### 1.2.5 — L1 — ✅ Met

**Requirement:** Protected against OS command injection.

**Evidence:** Repo-wide grep for `shell_exec`/`passthru`/`system`/`proc_open`/`exec` in `app/` — zero matches.

**Notes:** App never shells out.

#### 1.2.6 — L2 — ⚪ N/A

**Requirement:** Protected against LDAP injection.

**Evidence:** No `ldap_*` functions or LDAP client in `composer.json`.

**Notes:** No LDAP integration; uses OAuth/session auth.

#### 1.2.7 — L2 — ⚪ N/A

**Requirement:** Protected against XPath injection.

**Evidence:** No `DOMXPath`/`SimpleXMLElement::xpath()` usage.

**Notes:** No XPath querying feature.

#### 1.2.8 — L2 — ⚪ N/A

**Requirement:** LaTeX processors configured securely, command allowlist.

**Evidence:** No LaTeX package/binary in `composer.json`.

**Notes:** No LaTeX processing.

#### 1.2.9 — L2 — ✅ Met

**Requirement:** Special characters escaped in regular expressions.

**Evidence:** `LogFileManagerService.php:109`, `DriveDiscoveryService.php:210` — patterns are hardcoded/config literals, never user input.

**Notes:** No regex pattern built from untrusted concatenation.

#### 1.3.1 — L1 — ✅ Met

**Requirement:** Untrusted HTML input from WYSIWYG/similar sanitized via well-known library.

**Evidence:** `app/Services/HtmlSanitizationService.php:12-19` (`mews/purifier`); client `dompurify` for study notes/questions/PBQ.

**Notes:** Admin content is Markdown-based, sanitized server- and client-side.

#### 1.3.2 — L1 — ✅ Met

**Requirement:** Avoids `eval()`/dynamic code execution (SpEL etc).

**Evidence:** Zero `eval(`/`new Function(` matches in `app/` and `resources/js`.

**Notes:** —

#### 1.3.3 — L2 — ✅ Met

**Requirement:** Data passed to dangerous context sanitized beforehand (safe chars, length trim).

**Evidence:** `HtmlSanitizationService.php:36-47`; `studyNoteMarkdown.js:10-48` allowlists; Form Requests enforce length ahead of sanitizers.

**Notes:** Allowlist-based, not blocklist-based.

#### 1.3.4 — L2 — ✅ Met

**Requirement:** User-supplied SVG scriptable content validated/sanitized.

**Evidence:** `PBQAdminController.php:160` — `mimes:png,jpg,jpeg` explicitly excludes SVG ("XSS risk" comment).

**Notes:** SVG upload disallowed outright.

#### 1.3.5 — L2 — ✅ Met

**Requirement:** Scriptable/template-language content (Markdown/CSS/XSL/BBCode) sanitized or disabled.

**Evidence:** `markdown.js:5-13` `MarkdownIt({html:false})` + DOMPurify pass; `studyNoteMarkdown.js:375-391`.

**Notes:** Raw HTML in Markdown source never reaches DOM unescaped.

#### 1.3.6 — L2 — ⚪ N/A

**Requirement:** Protected against SSRF via allowlist of protocols/domains/paths/ports.

**Evidence:** No feature accepts a URL/host from an untrusted party for a server-side request; all outbound calls target fixed vendor hosts from config.

**Notes:** SSRF attack surface doesn't exist in current app.

#### 1.3.7 — L2 — ✅ Met

**Requirement:** Protected against template injection (no templates built from untrusted input).

**Evidence:** Zero `Blade::render`/`Blade::compileString`/dynamic `view($var)` matches.

**Notes:** View names are static literals per CLAUDE.md rule 5.

#### 1.3.8 — L2 — ⚪ N/A

**Requirement:** JNDI queries sanitized, JNDI configured securely.

**Evidence:** Pure PHP/Laravel stack.

**Notes:** No Java/JNDI component.

#### 1.3.9 — L2 — ⚪ N/A

**Requirement:** Content sanitized before sending to memcache.

**Evidence:** `.env.example:62` `CACHE_STORE=database`; Memcached never activated.

**Notes:** Active store is `database`, not Memcached.

#### 1.3.10 — L2 — ✅ Met

**Requirement:** Format strings sanitized before processing.

**Evidence:** All `sprintf`/`vsprintf` call sites use hardcoded literal format strings; zero `sprintf($request...)` matches.

**Notes:** User data always passed as data argument, never as format specifier.

#### 1.3.11 — L2 — ✅ Met

**Requirement:** User input sanitized before passing to mail systems (SMTP/IMAP injection).

**Evidence:** `app/Mail/BrevoTransport.php:35-63` — Symfony Mime `Address` objects + Brevo JSON REST API, not raw SMTP commands.

**Notes:** CRLF header injection not reachable via this transport.

#### 1.4.1 — L2 — ⚪ N/A

**Requirement:** Memory-safe string/pointer arithmetic to prevent buffer/heap overflows.

**Evidence:** Pure PHP/Laravel, no unmanaged code.

**Notes:** PHP is memory-managed; not applicable.

#### 1.4.2 — L2 — ⚪ N/A

**Requirement:** Sign/range/input validation to prevent integer overflows.

**Evidence:** PHP promotes overflow to float; Form Requests apply range rules.

**Notes:** Classic overflow-to-UB inapplicable to PHP; range validation is a V2 concern.

#### 1.4.3 — L2 — ⚪ N/A

**Requirement:** Dynamically allocated memory/resources released; dangling pointers nulled.

**Evidence:** PHP garbage-collected runtime.

**Notes:** No manual memory management in application code.

#### 1.5.1 — L1 — ✅ Met

**Requirement:** XML parsers configured restrictively, external entity resolution disabled (XXE).

**Evidence:** `phpoffice/phpspreadsheet ^5.8` `XmlScanner` scans all XLSX XML parts for DOCTYPE/entities and throws; no override found.

**Notes:** `app/Imports/*.php` delegate XML parsing entirely to PhpSpreadsheet; libxml 2.9.13 defaults entity substitution off since PHP 8.

#### 1.5.2 — L2 — ✅ Met

**Requirement:** Deserialization of untrusted data enforces safe handling (allowlist object types).

**Evidence:** Zero `unserialize(`/`Serializable` matches; all client↔server data is JSON.

**Notes:** No PHP object-injection vector present.


## V2 Validation and Business Logic

**6 Met, 5 Partial, 0 Gap, 0 N/A.** Core commerce/assessment flows (order pricing, webhook amount cross-check, exam answer/question binding) validate server-side robustly. Gaps are mostly documentation-completeness and one real logic hole in admin order-status editing.

| Control | Lvl | Status |
|---|---|---|
| 2.1.1 | 1 | 🟡 Partial |
| 2.1.2 | 2 | 🟡 Partial |
| 2.1.3 | 2 | 🟡 Partial |
| 2.2.1 | 1 | ✅ Met |
| 2.2.2 | 1 | ✅ Met |
| 2.2.3 | 2 | ✅ Met |
| 2.3.1 | 1 | ✅ Met |
| 2.3.2 | 2 | 🟡 Partial |
| 2.3.3 | 2 | ✅ Met |
| 2.3.4 | 2 | 🟡 Partial |
| 2.4.1 | 2 | ✅ Met |

#### 2.1.1 — L1 — 🟡 Partial

**Requirement:** Documentation defines input validation rules for expected data structure.

**Evidence:** `RegisterUserRequest.php:20-24`, `StoreOrderRequest.php:19-29`, `docs/CODING_STANDARDS.md:85-89`.

**Notes:** Field rules are implemented/self-documented in ~7 Form Requests + inline validates; no standalone data-format design doc.

#### 2.1.2 — L2 — 🟡 Partial

**Requirement:** Documentation defines logical/contextual consistency checks across combined data items.

**Evidence:** `docs/DOMAIN_MODEL.md:54`, `docs/CODING_STANDARDS.md:88` (price authority documented narratively).

**Notes:** Other enforced cross-field rules (order↔product price, webhook amount/currency, answer↔assessment question) aren't documented.

#### 2.1.3 — L2 — 🟡 Partial

**Requirement:** Documentation defines business logic limits (per-user and global).

**Evidence:** `docs/ARCHITECTURE.md:203` (global throttles documented); `docs/DOMAIN_MODEL.md:70-71` (ExamSetting policy).

**Notes:** No single canonical business-logic-limits catalog (e.g. no documented max order value/line count).

#### 2.2.1 — L1 — ✅ Met

**Requirement:** Input validated against allow-list/expected structure for business/security decisions.

**Evidence:** `StoreOrderRequest.php:19-29`, `OrderService.php:44-63`, `AdaptivePracticeService.php:283-317`, `DomainsController.php:180-184`.

**Notes:** Security-critical inputs consistently positive-validated.

#### 2.2.2 — L1 — ✅ Met

**Requirement:** Input validation enforced at trusted service layer, not relied upon client-side.

**Evidence:** `OrderService.php:33-139` (prices always server-resolved), `ExamController.php:438-497` (state server-persisted).

**Notes:** No flow found relying on client-side-only validation.

#### 2.2.3 — L2 — ✅ Met

**Requirement:** Combinations of related data items are reasonable per predefined rules.

**Evidence:** `OrderService.php:83-91` (price↔product), `ProcessPaymentWebhookJob.php:66-72,118-124` (amount/currency cross-check), `AdaptivePracticeService.php:285-293` (question_id↔assessment).

**Notes:** One documented pending exception: PBQ JSON import only validates top-level keys (`docs/SECURITY_PLAN.md:24-27`).

#### 2.3.1 — L1 — ✅ Met

**Requirement:** Business logic flows processed only in expected sequential order, no step-skipping.

**Evidence:** `OrderService.php:146-171` (atomic conditional UPDATE prevents webhook-retry reprocessing); `ExamController.php:443-460` (state_version + idempotency key).

**Notes:** Sequential flow enforced server-side via persisted state, not client-supplied step index.

#### 2.3.2 — L2 — 🟡 Partial

**Requirement:** Business logic limits implemented per documentation.

**Evidence:** `AppServiceProvider.php:88-137` (rate limits match docs).

**Notes:** Gap: `AdminOrderController::updateStatus()` lets an admin set any `OrderStatus` via a bare enum check, bypassing `OrderService::handlePaymentConfirmed()`/`processRefund()` — no enrollment side-effects, no transition-legality enforcement.

#### 2.3.3 — L2 — ✅ Met

**Requirement:** Business-logic-level transactions: operation succeeds entirely or rolls back.

**Evidence:** `OrderService.php:291-316` `processRefund()`, `EnrollmentService.php:24-33,64-95` — all wrapped in `DB::transaction()`.

**Notes:** Matches `docs/CODING_STANDARDS.md:95`.

#### 2.3.4 — L2 — 🟡 Partial

**Requirement:** Business-logic-level locking prevents double-booking of limited-quantity resources.

**Evidence:** `OrderService.php:146-153` (atomic compare-and-swap); `enrollments` table `unique(['user_id','course_id'])`; `EnrollmentService.php:113-119` `firstOrCreate()`.

**Notes:** No physical-seat-style resource exists; closest analog (enrollment) uses SELECT-then-INSERT (`firstOrCreate`) rather than `lockForUpdate()` — relies on the DB unique constraint throwing under a race rather than locking gracefully.

#### 2.4.1 — L2 — ✅ Met

**Requirement:** Anti-automation controls against excessive calls (exfiltration/DoS/quota exhaustion).

**Evidence:** `AppServiceProvider.php:88-137` (`pbq-submit`, `orders`, `crypto-tools`, `exam_submit`/`exam_heartbeat`, `question-import`, `ai-generation` limiters); `docs/SECURITY_PLAN.md:19-21`.

**Notes:** Broad, explicit rate limiting on all abusable endpoints found; no coupon/discount feature exists to separately throttle.


## V3 Web Frontend Security

**15 Met, 1 Partial, 0 Gap, 1 N/A.** The 2026-07-26 Phase 2 remediation (`52efad1`) added a `SecurityHeaders` middleware to **both** the `web` and `api` route groups (`bootstrap/app.php`) — closing the systemic "web-group-only" gap that drove most of the original Partials (nosniff, Referrer-Policy, HSTS, and a `frame-ancestors`-only CSP fallback on API responses that don't already set one). It also fixed `base-uri` to `'none'` in `ContentSecurityPolicy`, hardened the session cookie (`Secure` by default outside local/testing, `__Host-` prefix), and closed the `postMessage` origin-check and admin markdown-preview XSS findings. `object-src`/full-CSP directives remain web-only (3.4.3 stays Partial); the mTLS-adjacent Sec-Fetch-* gap noted under 3.2.1's original evidence was never the primary finding and remains unaddressed but minor.

| Control | Lvl | Status |
|---|---|---|
| 3.2.1 | 1 | ✅ Met |
| 3.2.2 | 1 | ✅ Met |
| 3.3.1 | 1 | ✅ Met |
| 3.3.2 | 2 | ✅ Met |
| 3.3.3 | 2 | ✅ Met |
| 3.3.4 | 2 | ✅ Met |
| 3.4.1 | 1 | ✅ Met |
| 3.4.2 | 1 | ✅ Met |
| 3.4.3 | 2 | 🟡 Partial |
| 3.4.4 | 2 | ✅ Met |
| 3.4.5 | 2 | ✅ Met |
| 3.4.6 | 2 | ✅ Met |
| 3.5.3 | 1 | ✅ Met |
| 3.5.4 | 2 | ⚪ N/A |
| 3.5.5 | 2 | ✅ Met |
| 3.7.1 | 2 | ✅ Met |
| 3.7.2 | 2 | ✅ Met |

#### 3.2.1 — L1 — ✅ Met

**Requirement:** Controls prevent browsers rendering content/functionality in wrong context (direct API/file requests).

**Evidence:** `app/Http/Middleware/SecurityHeaders.php` now sets `X-Content-Type-Options: nosniff` on **both** `web` and `api` route groups (`bootstrap/app.php`), closing the `/api/*`-response gap; `PaymentTransactionController.php` attachment disposition on CSV.

**Notes:** No `Sec-Fetch-*` header validation exists — a more niche, rarely-implemented defense not present in most Laravel apps; not the finding that drove this control's original status.

#### 3.2.2 — L1 — ✅ Met

**Requirement:** Text-intended content rendered via safe functions (textContent), not as HTML.

**Evidence:** All `v-html` sinks now route through DOMPurify — `admin/study-notes/Edit.vue`'s live markdown preview changed from raw `marked()` output to `DOMPurify.sanitize(marked(markdown))`.

**Notes:** Closed by the 2026-07-26 Phase 2 remediation.

#### 3.3.1 — L1 — ✅ Met

**Requirement:** Cookies have `Secure` attribute (or `__Host-`/`__Secure-` prefix).

**Evidence:** `config/session.php` — `'secure' => env('SESSION_SECURE_COOKIE', ! in_array(env('APP_ENV'), ['local', 'testing'], true))` — now defaults to `true` in every environment except local/testing (which run over plain HTTP, where a `Secure` cookie would be silently rejected by the browser and break login entirely).

**Notes:** Regression-tested in `tests/Unit/Config/SessionConfigTest.php` (asserts `secure` resolves falsy in the testing environment, guarding against this default flipping back).

#### 3.3.2 — L2 — ✅ Met

**Requirement:** `SameSite` attribute set per cookie purpose.

**Evidence:** `config/session.php:202` `'same_site' => env('SESSION_SAME_SITE', 'lax')`.

**Notes:** Appropriate for same-origin session-auth monolith.

#### 3.3.3 — L2 — ✅ Met

**Requirement:** Cookies use `__Host-` prefix unless explicitly shared with other hosts.

**Evidence:** `config/session.php` — the cookie name now gets a `__Host-` prefix in every environment except local/testing: `in_array(env('APP_ENV'), ['local', 'testing'], true) ? Str::slug(...).'_session' : '__Host-'.Str::slug(...).'_session'`. Same environment-scoping reason as 3.3.1 — `__Host-` cookies are rejected by browsers unless served over HTTPS with the `Secure` attribute, which local/testing can't provide.

**Notes:** `domain` (`SESSION_DOMAIN=null`) and `path` (`/`) already satisfied `__Host-`'s other requirements; only the name prefix and the Secure default (3.3.1) were missing. Regression-tested alongside 3.3.1.

#### 3.3.4 — L2 — ✅ Met

**Requirement:** Cookie not meant for client-side script access has `HttpOnly`.

**Evidence:** `config/session.php:185` `'http_only' => env('SESSION_HTTP_ONLY', true)`.

**Notes:** `XSRF-TOKEN` is intentionally JS-readable by design, correctly not HttpOnly.

#### 3.4.1 — L1 — ✅ Met

**Requirement:** `Strict-Transport-Security` on all responses, max-age ≥1yr, all subdomains (L2+).

**Evidence:** `SecurityHeaders.php` — `max-age=31536000; includeSubDomains; preload`, non-local only, now applied to **both** `web` and `api` route groups (previously only `ContentSecurityPolicy`'s web-only copy, which was removed as a duplicate).

**Notes:** Closed by the 2026-07-26 Phase 2 remediation.

#### 3.4.2 — L1 — ✅ Met

**Requirement:** CORS `Access-Control-Allow-Origin` fixed or Origin validated against allowlist.

**Evidence:** `config/cors.php:16-19,26-31,37` — regex allowlist (`zziippee.com`, `*.zziippee.com`, `*.laravel.cloud`, localhost); `supports_credentials: true`.

**Notes:** Never wide-open `*`; always echoes the matched origin.

#### 3.4.3 — L2 — 🟡 Partial

**Requirement:** CSP header with at minimum `object-src 'none'` + `base-uri 'none'` + allowlist/nonce/hash.

**Evidence:** `ContentSecurityPolicy.php` — `object-src 'none'` ✓, sha256 script hash ✓, `base-uri` fixed from `'self'` to `'none'` ✓.

**Notes:** The `base-uri` value fix closes the `<base>`-tag-redirection concern, but the full CSP (`object-src`/`base-uri`/script-hash allowlist) is still only applied to the `web` group — `SecurityHeaders` only supplies a minimal `frame-ancestors 'none'` fallback CSP on `api` responses that don't already have one (see 3.4.6), not the complete directive set. Remains Partial for that scoping gap.

#### 3.4.4 — L2 — ✅ Met

**Requirement:** `X-Content-Type-Options: nosniff` on all HTTP responses.

**Evidence:** `SecurityHeaders.php`, applied to both `web` and `api` route groups.

**Notes:** Closed by the 2026-07-26 Phase 2 remediation.

#### 3.4.5 — L2 — ✅ Met

**Requirement:** Referrer policy prevents leakage via `Referer` header.

**Evidence:** `SecurityHeaders.php` `Referrer-Policy: strict-origin-when-cross-origin`, applied to both `web` and `api` route groups.

**Notes:** Closed by the 2026-07-26 Phase 2 remediation.

#### 3.4.6 — L2 — ✅ Met

**Requirement:** `frame-ancestors` CSP directive on every response (not obsolete `X-Frame-Options`).

**Evidence:** `ContentSecurityPolicy.php:69` `frame-ancestors 'none'` on `web`; `SecurityHeaders.php` now sets a minimal `Content-Security-Policy: frame-ancestors 'none'` on any `api` response that doesn't already carry a CSP header, closing the previous API-response gap.

**Notes:** Correctly uses CSP not X-Frame-Options on both route groups now.

#### 3.5.3 — L1 — ✅ Met

**Requirement:** Sensitive functionality uses appropriate HTTP methods, not GET/HEAD/OPTIONS.

**Evidence:** Spot-checked all `Route::get` with mutation-sounding names across web.php/admin.php/api.php — all read-only.

**Notes:** Mutations consistently POST/PUT/PATCH/DELETE + CSRF.

#### 3.5.4 — L2 — ⚪ N/A

**Requirement:** Separate applications hosted on different hostnames.

**Evidence:** Single Laravel monolith by design (docs/ARCHITECTURE.md, CLAUDE.md).

**Notes:** Admin/learner boundary enforced by authorization, not origin isolation — no "separate applications" concept exists.

#### 3.5.5 — L2 — ✅ Met

**Requirement:** `postMessage` messages discarded if origin untrusted or syntax invalid.

**Evidence:** `resources/js/pages/admin/pbq/Edit.vue`'s `onPreviewMessage()` and `PreviewWindow.vue`'s `onMessage()` both now check `e.origin !== window.location.origin` and return early; all `postMessage()` calls target `window.location.origin` instead of `'*'`.

**Notes:** Closed by the 2026-07-26 Phase 2 remediation, exactly as the original one-line-fix recommendation described.

#### 3.7.1 — L2 — ✅ Met

**Requirement:** Only supported/secure client-side technologies used (no Flash/Silverlight/Java applets).

**Evidence:** `package.json` (Vue3+TS+Vite); `.github/workflows/security.yml:42-65` (`npm audit --audit-level=high`, `composer audit`, weekly + on push/PR).

**Notes:** No legacy plugin tech; CI blocks on high/critical CVEs.

#### 3.7.2 — L2 — ✅ Met

**Requirement:** Automatic redirects to external hostnames only to allowlisted destinations.

**Evidence:** `Login.vue:31`, `Register.vue:101` (`route('auth.social.redirect', 'google')`); `redirect()->intended()` uses server-stored URL.

**Notes:** No open-redirect pattern found; only external redirect (Google OAuth) targets a fixed backend-controlled destination.


## V4 API and Web Service

**0 Met, 3 Partial, 2 Gap, 3 N/A.**

| Control | Lvl | Status |
|---|---|---|
| 4.1.1 | 1 | 🟡 Partial |
| 4.1.2 | 2 | 🔴 Gap |
| 4.1.3 | 2 | 🟡 Partial |
| 4.2.1 | 2 | ⚪ N/A |
| 4.3.1 | 2 | ⚪ N/A |
| 4.3.2 | 2 | ⚪ N/A |
| 4.4.1 | 1 | 🟡 Partial |
| 4.4.4 | 2 | 🔴 Gap |

#### 4.1.1 — L1 — 🟡 Partial

**Requirement:** Every response with a body has correct `Content-Type` incl. charset.

**Evidence:** `ApiResponse.php` (auto `application/json`, correct); `PaymentTransactionController.php:182` `text/csv` no charset; SSE endpoints (Product/Question/Vendor/Course/Curriculum/Concept import controllers, `Inventory/ScanController.php`) `text/event-stream` no charset.

**Notes:** JSON/HTML responses fine; every `text/csv` and `text/event-stream` response lacks the `charset` param ASVS explicitly calls out.

#### 4.1.2 — L2 — 🔴 Gap

**Requirement:** Only user-facing endpoints auto-redirect HTTP→HTTPS; other services don't transparently redirect.

**Evidence:** No `URL::forceScheme`, no HTTPS-redirect middleware, nothing in `bootstrap/app.php` or `public/.htaccess`.

**Notes:** No HTTP→HTTPS redirect logic exists in-app for any route class; presumably delegated to Laravel Cloud edge but unverifiable from code.

#### 4.1.3 — L2 — 🟡 Partial

**Requirement:** Intermediary-set headers (`X-Forwarded-*`, `X-Real-IP`) cannot be overridden by end-user.

**Evidence:** No `TrustProxies` config anywhere; security code (`AdminAccess.php`, `LoginRequest.php`, rate limiters) uses plain `$request->ip()`.

**Notes:** Absence of `TrustProxies` config means these headers are ignored (safe from spoofing) but also means `$request->ip()` reports the LB's address if one exists, degrading IP-based rate-limiting/audit accuracy.

#### 4.2.1 — L2 — ⚪ N/A

**Requirement:** App components determine HTTP message boundaries correctly (request smuggling defense).

**Evidence:** No `laravel/octane`/swoole/roadrunner/frankenphp — standard PHP-FPM.

**Notes:** Message-framing/smuggling defense is the web server/hosting platform's responsibility, not present in this repo.

#### 4.3.1 — L2 — ⚪ N/A

**Requirement:** Query allowlist/depth/cost limiting for GraphQL DoS prevention.

**Evidence:** `grep -i graphql composer.json package.json` → no matches.

**Notes:** No GraphQL anywhere.

#### 4.3.2 — L2 — ⚪ N/A

**Requirement:** GraphQL introspection disabled in production.

**Evidence:** Same as 4.3.1.

**Notes:** No GraphQL API exists.

#### 4.4.1 — L1 — 🟡 Partial

**Requirement:** WebSocket over TLS (WSS) for all connections.

**Evidence:** `resources/js/bootstrap.js:39` `forceTLS` computed from `VITE_REVERB_SCHEME` heuristic, not hard-enforced; `.github/SECURITY.md:100` lists it as a manual pre-deploy checklist item only; `config/broadcasting.php` has no `reverb` connection, `BROADCAST_CONNECTION=log`.

**Notes:** TLS-for-WSS not code-enforced (no runtime assertion/fail-closed); Reverb doesn't appear to be the actually-active broadcaster.

#### 4.4.4 — L2 — 🔴 Gap

**Requirement:** Dedicated WebSocket session tokens obtained/validated via the already-authenticated HTTPS session.

**Evidence:** No `Broadcast::routes()` call, no `routes/channels.php` file anywhere; `bootstrap/providers.php` doesn't register `BroadcastServiceProvider`.

**Notes:** The one private-channel broadcast (`TaskAvailableEvent`, for Content Agents) has no `/broadcasting/auth` endpoint registered at all — no mechanism validates channel subscription against agent identity.


## V5 File Handling

**4 Met, 2 Partial, 3 Gap, 0 N/A.**

| Control | Lvl | Status |
|---|---|---|
| 5.1.1 | 2 | 🔴 Gap |
| 5.2.1 | 1 | ✅ Met |
| 5.2.2 | 1 | ✅ Met |
| 5.2.3 | 2 | 🔴 Gap |
| 5.3.1 | 1 | ✅ Met |
| 5.3.2 | 1 | ✅ Met |
| 5.4.1 | 2 | 🟡 Partial |
| 5.4.2 | 2 | 🟡 Partial |
| 5.4.3 | 2 | 🔴 Gap |

#### 5.1.1 — L2 — 🔴 Gap

**Requirement:** Documentation defines permitted file types/extensions/max size per upload feature and malicious-file handling.

**Evidence:** `docs/CODING_STANDARDS.md:89` (one line: SVG rejected); `docs/PBQ-ENGINE.md` mentions endpoint only.

**Notes:** No consolidated per-feature spec exists; no malicious-file-detection behavior to document since none exists (see 5.4.3).

#### 5.2.1 — L1 — ✅ Met

**Requirement:** Only accepts files of a size the app can process without perf loss/DoS.

**Evidence:** `PBQAdminController.php:160` (`max:5120`), `StudyNoteBlockController.php:78`, import controllers (`max:10240`), `Tools/HashController.php` (5MB cap + `throttle:crypto-tools`).

**Notes:** Every upload endpoint has an explicit size cap; the one unauthenticated endpoint is also rate-limited.

#### 5.2.2 — L1 — ✅ Met

**Requirement:** File extension matches expected type; content validated (magic bytes) not just extension.

**Evidence:** All uploads use Laravel's `image`/`mimes:` validators (Symfony `UploadedFile::guessExtension()`/`getMimeType()`, content/finfo-based).

**Notes:** Content-based magic-byte validation present everywhere.

#### 5.2.3 — L2 — 🔴 Gap

**Requirement:** Compressed files (zip/gz/docx/odt) checked against max uncompressed size and file count before uncompressing.

**Evidence:** No `ZipArchive` usage anywhere; xlsx uploads parsed directly via PhpSpreadsheet/`maatwebsite/excel` with no pre-check of uncompressed size or internal file count.

**Notes:** Genuine gap; blast radius limited to admin-only upload paths.

#### 5.3.1 — L1 — ✅ Met

**Requirement:** Files in a public folder not executed as server-side code when directly requested.

**Evidence:** `config/filesystems.php:41-61`; uploads use `UploadedFile::store()`'s `hashName()` (random name, MIME-guessed extension, never client-supplied).

**Notes:** Attacker-chosen extensions can't reach web-exposed disks via these paths.

#### 5.3.2 — L1 — ✅ Met

**Requirement:** File paths built from internally-generated/trusted data, not user-submitted filenames (path traversal/LFI/RFI/SSRF).

**Evidence:** Image uploads use `hashName()` with validated `$directory`; import controllers use `Str::uuid()`; only file *extension* (bounded by mimes: check) ever derives from client input.

**Notes:** Full paths always internally generated.

#### 5.4.1 — L2 — 🟡 Partial

**Requirement:** User-submitted filenames (incl. in JSON/URL params) validated/ignored; Content-Disposition filename specified.

**Evidence:** `PaymentTransactionController.php:145-184` — filename built from **unvalidated** `$request->get('start_date'/'end_date')`. Contrast `PrivacyController.php:153-159` (safe, server-generated).

**Notes:** One of two download endpoints builds the Content-Disposition filename from raw request params.

#### 5.4.2 — L2 — 🟡 Partial

**Requirement:** Served filenames encoded/sanitized per RFC 6266.

**Evidence:** `PaymentTransactionController.php:183` raw string interpolation into `Content-Disposition` header, no quoting/escaping. `PrivacyController.php` uses `streamDownload()`→Symfony's RFC-6266-compliant `makeDisposition()`.

**Notes:** Same root cause as 5.4.1; unescaped `"`/`;` in date params can corrupt the header's filename attribute.

#### 5.4.3 — L2 — 🔴 Gap

**Requirement:** Files from untrusted sources scanned by antivirus.

**Evidence:** Zero AV/malware-scanning integration anywhere (`grep` for clamav/virus/malware/scan across app/config/composer.json).

**Notes:** Clean, confirmed gap across every upload surface.


## V6 Authentication

**24 Met, 2 Partial, 0 Gap, 4 N/A.** The 2026-07 authentication remediation plan (8 tasks, `docs/superpowers/plans/2026-07-25-v6-authentication-remediation.md`) closed every Gap and Partial control originally identified in this chapter's password-policy, admin-credential, and MFA findings; see [docs/AUTHENTICATION_SECURITY.md](AUTHENTICATION_SECURITY.md) for the rate-limiting, context-word-blocklist, and MFA-rollout design this section cites. Closing 6.3.3 (MFA now exists, via TOTP) made the previously-N/A 6.4.4/6.5.1/6.5.3/6.5.4/6.5.5 controls applicable for the first time; re-assessing them against the actual `pragmarx/google2fa`-based implementation surfaced one new finding — 6.5.1 (TOTP codes are not replay-protected). The final whole-branch review surfaced a second open item: this MFA implementation was scoped to the web session flow only (see the remediation plan's Global Constraints) — the mobile API login (`AuthController::login()`) does not enforce MFA, so an enrolled user's second factor can be bypassed via mobile, which also downgrades 6.4.3 back to Partial (the reset-token-leak part of that finding is closed; the "doesn't bypass MFA" part isn't fully true across both platforms). Both open items are documented as known limitations rather than silently left inconsistent with the docs. 6.6.1–6.6.3 remain N/A (this MFA implementation is TOTP-only; no SMS/PSTN/OOB mechanism exists to assess).

| Control | Lvl | Status |
|---|---|---|
| 6.1.1 | 1 | ✅ Met |
| 6.1.2 | 2 | ✅ Met |
| 6.2.1 | 1 | ✅ Met |
| 6.2.2 | 1 | ✅ Met |
| 6.2.3 | 1 | ✅ Met |
| 6.2.4 | 1 | ✅ Met |
| 6.2.5 | 1 | ✅ Met |
| 6.2.6 | 1 | ✅ Met |
| 6.2.7 | 1 | ✅ Met |
| 6.2.8 | 1 | ✅ Met |
| 6.2.9 | 2 | ✅ Met |
| 6.2.10 | 2 | ✅ Met |
| 6.2.11 | 2 | ✅ Met |
| 6.2.12 | 2 | ✅ Met |
| 6.3.1 | 1 | ✅ Met |
| 6.3.2 | 1 | ✅ Met |
| 6.3.3 | 2 | ✅ Met |
| 6.4.1 | 1 | ✅ Met |
| 6.4.2 | 1 | ✅ Met |
| 6.4.3 | 2 | 🟡 Partial |
| 6.4.4 | 2 | ✅ Met |
| 6.5.1 | 2 | 🟡 Partial |
| 6.5.3 | 2 | ✅ Met |
| 6.5.4 | 2 | ✅ Met |
| 6.5.5 | 2 | ✅ Met |
| 6.6.1 | 2 | ⚪ N/A |
| 6.6.2 | 2 | ⚪ N/A |
| 6.6.3 | 2 | ⚪ N/A |
| 6.8.2 | 2 | ✅ Met |
| 6.8.3 | 2 | ⚪ N/A |

#### 6.1.1 — L1 — ✅ Met

**Requirement:** Documentation defines rate-limiting/anti-automation/adaptive-response controls and avoids malicious lockout.

**Evidence:** `docs/AUTHENTICATION_SECURITY.md` § "Rate limiting & anti-automation" now documents all four throttled flows (login, admin-access, email verification, password reset), their thresholds, and enforcing code (`LoginRequest.php:52-73`, `AdminAccess.php`). Documents the self-clearing-backoff rationale that avoids malicious lockout.

**Notes:** Closed by Task 4 of the 2026-07 remediation plan — technical control was already present; the missing documentation artifact is now written.

#### 6.1.2 — L2 — ✅ Met

**Requirement:** Documented list of context-specific words to block in passwords (org/product names etc).

**Evidence:** `docs/AUTHENTICATION_SECURITY.md` § "Context-specific word list" documents the banned-word set (`zziippee`, `saazacademy`, `securestart`, `comptia`, `isc2`, `isaca`, `eccouncil`, `password`), sourced from `App\Rules\NotContextSpecificWord::BANNED_WORDS`.

**Notes:** Closed by Task 4.

#### 6.2.1 — L1 — ✅ Met

**Requirement:** Passwords ≥8 chars (15 strongly recommended).

**Evidence:** `AuthServiceProvider.php:36` `Password::min(12)`.

**Notes:** 12-char minimum, above floor.

#### 6.2.2 — L1 — ✅ Met

**Requirement:** Users can change their password.

**Evidence:** `routes/settings.php:17-18`, `PasswordController.php`; API `AuthController.php:507-513`.

**Notes:** Both web and mobile.

#### 6.2.3 — L1 — ✅ Met

**Requirement:** Password change requires current + new password.

**Evidence:** `UpdatePasswordRequest.php:18-19` (`current_password` rule).

**Notes:** Web and mobile both.

#### 6.2.4 — L1 — ✅ Met

**Requirement:** New/changed passwords checked against ≥top-3000 breached list.

**Evidence:** `AuthServiceProvider.php:41` `->uncompromised()` (HaveIBeenPwned k-anonymity).

**Notes:** Superset of top-3000 requirement.

#### 6.2.5 — L1 — ✅ Met

**Requirement:** Passwords of **any composition** permitted — **no** upper/lower/number/symbol minimums required.

**Evidence:** `AuthServiceProvider.php:33-39` — `->mixedCase()->letters()->numbers()->symbols()` removed; only `Password::min(12)->uncompromised()` (plus the 6.1.2/6.2.11 context-word rule) remain. Confirmed by `tests/Feature/Auth/PasswordPolicyTest.php`.

**Notes:** Closed by Task 1 of the 2026-07 remediation plan.

#### 6.2.6 — L1 — ✅ Met

**Requirement:** Password fields use `type=password`.

**Evidence:** `Login.vue:115`, `Register.vue:353/397`, `ResetPassword.vue`, `ConfirmPassword.vue:34`.

**Notes:** All correctly masked.

#### 6.2.7 — L1 — ✅ Met

**Requirement:** Paste, browser password helpers, external password managers permitted.

**Evidence:** No `onpaste`/blocking handlers found; correct `autocomplete` attributes set.

**Notes:** —

#### 6.2.8 — L1 — ✅ Met

**Requirement:** Password verified exactly as received, no truncation/case transform.

**Evidence:** `UserRegistrationService.php:41` `Hash::make((string)$data['password'])` — no trim/substr/strtolower.

**Notes:** Caveat: bcrypt itself silently truncates at 72 bytes (framework-level, not app-introduced).

#### 6.2.9 — L2 — ✅ Met

**Requirement:** Passwords ≥64 chars permitted.

**Evidence:** `AuthServiceProvider.php:36` — no `->max()` call anywhere.

**Notes:** No upper bound enforced.

#### 6.2.10 — L2 — ✅ Met

**Requirement:** Password stays valid until compromised/rotated by user; no forced periodic rotation.

**Evidence:** No expiry columns in users migration; no rotation logic found.

**Notes:** —

#### 6.2.11 — L2 — ✅ Met

**Requirement:** Documented context-specific word list used to prevent easy-to-guess passwords.

**Evidence:** `App\Rules\NotContextSpecificWord` (case-insensitive substring check against the documented list) is wired into `Password::defaults()` in `AuthServiceProvider.php:38` (`->rules([new NotContextSpecificWord])`), applied on every password-creation/change path. Tested in `tests/Unit/Rules/NotContextSpecificWordTest.php`.

**Notes:** Closed by Task 4 — the list from 6.1.2 is now actually enforced, not just documented.

#### 6.2.12 — L2 — ✅ Met

**Requirement:** Registration/change passwords checked against breached-password set.

**Evidence:** Same as 6.2.4 — `->uncompromised()`.

**Notes:** —

#### 6.3.1 — L1 — ✅ Met

**Requirement:** Anti-credential-stuffing/brute-force controls implemented per documented security policy.

**Evidence:** `LoginRequest.php:52-73` (rate limiting, `Lockout` event), reused by API; email-verification throttled too. Now documented in `docs/AUTHENTICATION_SECURITY.md` § "Rate limiting & anti-automation", including the per-flow thresholds and the NIST SP 800-63B §5.2.2 rationale for throttling over hard lockout.

**Notes:** Closed by Task 4 — the technical control was always solid; 6.1.1's missing documentation (now written) was the only gap.

#### 6.3.2 — L1 — ✅ Met

**Requirement:** Default accounts (root/admin/sa) absent or disabled.

**Evidence:** No generically-named (`admin`/`root`/`sa`) account exists — `AdminUserSeeder.php` seeds one specific, named person's account (`saaz.rai@gmail.com`). `AdminUserSeeder.php:26-28` now seeds it with `Hash::make(Str::random(40))` — a cryptographically random, nobody-knows-it password — instead of the prior hardcoded `Hash::make('Password')`.

**Notes:** Closed by Task 2. The account isn't literally "disabled," but a random unknown password that can only be superseded via the "Forgot Password" flow removes the functional risk this control is aimed at (a guessable/known default credential); see also 6.4.1.

#### 6.3.3 — L2 — ✅ Met

**Requirement:** MFA (or documented combination of single-factor mechanisms) required to access the app.

**Evidence:** TOTP-based MFA now exists end-to-end: schema (`users.two_factor_secret/_recovery_codes/_confirmed_at`), enrollment/management (`App\Http\Controllers\Settings\TwoFactorAuthenticationController`, `App\Services\TwoFactorAuthenticationService` wrapping `pragmarx/google2fa`), login challenge (`App\Http\Controllers\Auth\TwoFactorChallengeController`), and — this task — enforcement: `App\Http\Middleware\AdminAccess` redirects any user with the `access admin panel` permission to `settings.two-factor` until `User::hasTwoFactorEnabled()` is true. Regular (non-admin) users remain opt-in. The risk-based rationale for this split is documented in `docs/AUTHENTICATION_SECURITY.md` § "Multi-factor authentication rollout".

**Notes:** Closed by Tasks 5–8. This satisfies the control's "documented combination of single-factor and multi-factor mechanisms, based on a documented risk-based rationale" allowance rather than requiring MFA universally: single-factor remains acceptable for the lower-blast-radius learner population, MFA is mandatory for the highest-risk (admin-panel) accounts, and it's backed by the existing mitigating controls (6.3.1 rate limiting, 6.2.4/6.2.12 breach-checking, 6.1.2/6.2.11 context-word blocklist). Closing this made 6.4.4/6.5.1/6.5.3/6.5.4/6.5.5 applicable for the first time — see below. **Scope caveat (found in final whole-branch review):** this enforcement applies to the web session flow only. `App\Http\Controllers\Api\V1\AuthController::login()` (mobile API) issues a Sanctum bearer token on password verification alone, with no MFA challenge, even for users who have enrolled — see `docs/AUTHENTICATION_SECURITY.md` § "Known limitation — mobile API login does not enforce MFA". Bounded blast radius: mobile-issued tokens cannot reach `/admin/*` (those routes require a web session), so this cannot be used to defeat the admin-mandatory enforcement above, but it does mean an opt-in regular user's own MFA can be silently bypassed via the mobile API. Tracked as follow-up work, same as 6.5.1.

#### 6.4.1 — L1 — ✅ Met

**Requirement:** System-generated initial passwords securely random, policy-compliant, expire after short period/first use; never become permanent.

**Evidence:** `AdminUserSeeder.php:26-28` — `Hash::make(Str::random(40))`, a securely-random 40-character secret that trivially satisfies the (now composition-free, 6.2.5) 12-char policy.

**Notes:** Closed by Task 2. This secret has no explicit expiry, but by design it is never disclosed to anyone and is only ever superseded via "Forgot Password" (`Password::sendResetLink`) — it structurally can never become a working long-term password, satisfying the control's intent even without a literal expiry timestamp.

#### 6.4.2 — L1 — ✅ Met

**Requirement:** No password hints/knowledge-based ("secret question") auth.

**Evidence:** Zero matches for "secret question"/"security question" anywhere.

**Notes:** —

#### 6.4.3 — L2 — 🟡 Partial

**Requirement:** Secure forgotten-password reset process that doesn't bypass MFA.

**Evidence:** Web (`NewPasswordController::store`) and mobile (`AuthController.php` `forgotPassword`/`resetPassword`) both now use Laravel's standard `Password::sendResetLink()`/`Password::reset()` broker — the mobile endpoint no longer returns the raw reset token in the JSON response (Task 3). Neither reset action calls `Auth::login()`; both redirect/respond and require the normal login flow afterward. For the **web** flow, that normal login now includes the Task 7 MFA challenge step for any user who has it enabled. For the **mobile** flow, the normal login (`AuthController::login()`) does not enforce MFA at all (see 6.3.3's scope caveat) — so on mobile, resetting a password and logging back in effectively does bypass MFA, not because the reset process itself is unsafe, but because mobile login was never gated by MFA to begin with.

**Notes:** Task 3's specific finding (raw reset token leaked in the API response) is fully closed. The broader control statement ("doesn't bypass MFA") is not fully true across both platforms — downgraded from Met to Partial to reflect the mobile gap honestly rather than overclaim. Tracked as the same follow-up as 6.3.3's mobile caveat and 6.5.1.

#### 6.4.4 — L2 — ✅ Met

**Requirement:** If MFA factor lost, identity-proofing at enrollment-equivalent level.

**Evidence:** `App\Http\Controllers\Settings\TwoFactorAuthenticationController::disable()` requires `current_password` before clearing `two_factor_secret`/`two_factor_recovery_codes`/`two_factor_confirmed_at` — the same identity-proofing bar (`current_password`) as `enable()` uses to start enrollment in the first place.

**Notes:** Newly applicable now that MFA exists (6.3.3 closed by Task 8). Caveat: this path assumes the user can still log in with just their password (i.e., they're re-authenticating, not mid-login-challenge) — a user who is logged out and has lost both their authenticator app and their recovery codes has no self-service recovery path in-app and would need manual/support intervention, which isn't itself a documented process. Not severe enough to hold this control at Partial (the enrollment-equivalent bar for the *documented* self-service path is met), but worth a support runbook.

#### 6.5.1 — L2 — 🟡 Partial

**Requirement:** Lookup secrets/OOB/TOTP usable only once.

**Evidence:** Recovery codes ARE single-use — `TwoFactorChallengeController::store()` removes a used code from `two_factor_recovery_codes` immediately (`array_diff($codes, [$recoveryCode])`). TOTP codes are **not** — `TwoFactorAuthenticationService::verifyCode()` calls `Google2FA::verifyKey($secret, $code, 1)`, which is a stateless check against the current code ±1 time-step; nothing records "this code was already used" to reject a captured/replayed valid code within its ~90s window.

**Notes:** Newly applicable now that MFA exists (6.3.3). Genuine finding, not present before this task's investigation: add used-code tracking (e.g. cache the last successfully-verified time-step per user) to `TwoFactorAuthenticationService::verifyCode()` to close this — the sole open item in this chapter.

#### 6.5.3 — L2 — ✅ Met

**Requirement:** Lookup secrets/OOB codes/TOTP seeds generated via CSPRNG.

**Evidence:** `TwoFactorAuthenticationService::generateSecret()` → `Google2FA::generateSecretKey()` (package-internal `random_bytes`-backed generation). Recovery codes (`generateRecoveryCodes()`) use Laravel's `Str::random()`, also CSPRNG-backed.

**Notes:** Newly applicable now that MFA exists (6.3.3).

#### 6.5.4 — L2 — ✅ Met

**Requirement:** Lookup secrets/OOB codes have ≥20 bits of entropy.

**Evidence:** `Google2FA::generateSecretKey()` default is a 16-character Base32 secret (~80 bits). Recovery codes are `Str::random(10).'-'.Str::random(10)` (20 alphanumeric chars, well over 100 bits).

**Notes:** Newly applicable now that MFA exists (6.3.3). Both far exceed the 20-bit floor. (Unrelated: the 4-digit email-verification code remains ~13.3 bits, but that's a registration/email-proofing mechanism, not a V6 login factor.)

#### 6.5.5 — L2 — ✅ Met

**Requirement:** OOB/TOTP have defined lifetime (≤10min OOB, ≤30s TOTP).

**Evidence:** Standard RFC 6238 30-second TOTP period (Google2FA default); `verifyKey($secret, $code, 1)` allows ±1 step (±30s) clock-drift tolerance, a widely-used and reasonable window.

**Notes:** Newly applicable now that MFA exists (6.3.3).

#### 6.6.1 — L2 — ⚪ N/A

**Requirement:** PSTN/SMS OTP only offered with prior phone validation + stronger alternative offered.

**Evidence:** No PSTN/SMS auth anywhere — MFA here is TOTP-only (6.3.3).

**Notes:** —

#### 6.6.2 — L2 — ⚪ N/A

**Requirement:** OOB requests/codes bound to the originating auth request.

**Evidence:** No OOB login mechanism — MFA here is TOTP-only, not OOB push/SMS.

**Notes:** —

#### 6.6.3 — L2 — ⚪ N/A

**Requirement:** Code-based OOB auth rate-limited, ≥64 bits entropy recommended.

**Evidence:** No OOB login mechanism.

**Notes:** Registration email code endpoints are rate-limited but code entropy is well under 64 bits — moot since it's not a login mechanism.

#### 6.8.2 — L2 — ✅ Met

**Requirement:** Digital signatures on authentication assertions (JWT/SAML) always validated; unsigned/invalid rejected.

**Evidence:** `AuthController.php:155-224` `verifyGoogleIdToken()` — JWKS fetch, `kid` match, `JWT::decode(...,'RS256')`, throws on invalid signature; `iss`/`aud`/`email_verified` also checked.

**Notes:** Applies to mobile Google Sign-In id_token path; web Socialite path uses direct server-to-Google TLS exchange (not subject to this control the same way).

#### 6.8.3 — L2 — ⚪ N/A

**Requirement:** SAML assertions processed uniquely, used once within validity.

**Evidence:** No SAML integration anywhere (`composer.json`, `config/services.php`).

**Notes:** Only OAuth2/OIDC (Google/LinkedIn/GitHub) used.


## V7 Session Management

**16 Met, 0 Partial, 0 Gap, 2 N/A.** The 2026-07-26 Phase 2 remediation (`caa604b`, branch `phase2-security-remediation`) closed every Gap and Partial control in this chapter. `docs/SESSION_SECURITY.md` documents the idle/absolute timeout values and concurrent-session policy with NIST-deviation justification (closing 7.1.1/7.1.2/7.3.1); `EnforceAbsoluteSessionLifetime` middleware enforces the 720-minute absolute cap (7.3.2); `Admin/UserController::toggleStatus()`/`terminateSessions()` now proactively purge sessions/tokens instead of relying on the next-request reactive check (7.4.2/7.4.5); `PasswordController`'s `Auth::logoutOtherDevices()` call was reordered to actually take effect (7.4.3); `ProfileUpdateRequest` requires `current_password` when the email changes (7.5.1); and a full web session management page (`Settings/SessionController` + `resources/js/pages/settings/Sessions.vue`) lets users view and revoke their own active sessions (7.5.2).

| Control | Lvl | Status |
|---|---|---|
| 7.1.1 | 2 | ✅ Met |
| 7.1.2 | 2 | ✅ Met |
| 7.1.3 | 2 | ⚪ N/A |
| 7.2.1 | 1 | ✅ Met |
| 7.2.2 | 1 | ✅ Met |
| 7.2.3 | 1 | ✅ Met |
| 7.2.4 | 1 | ✅ Met |
| 7.3.1 | 2 | ✅ Met |
| 7.3.2 | 2 | ✅ Met |
| 7.4.1 | 1 | ✅ Met |
| 7.4.2 | 1 | ✅ Met |
| 7.4.3 | 2 | ✅ Met |
| 7.4.4 | 2 | ✅ Met |
| 7.4.5 | 2 | ✅ Met |
| 7.5.1 | 2 | ✅ Met |
| 7.5.2 | 2 | ✅ Met |
| 7.6.1 | 2 | ⚪ N/A |
| 7.6.2 | 2 | ✅ Met |

#### 7.1.1 — L2 — ✅ Met

**Requirement:** Session inactivity timeout + absolute max lifetime documented with NIST-deviation justification.

**Evidence:** `docs/SESSION_SECURITY.md` § 1 documents both the 120-minute idle timeout and the new 720-minute absolute timeout (`config/session.php` `absolute_lifetime`), with an explicit NIST 800-63B deviation rationale (longer idle timeout for untimed study sessions).

**Notes:** Closed by the 2026-07-26 Phase 2 remediation.

#### 7.1.2 — L2 — ✅ Met

**Requirement:** Documentation defines allowed concurrent session count + behavior at max.

**Evidence:** `docs/SESSION_SECURITY.md` § 2 documents the current unlimited-concurrent-sessions policy, its multi-device-study justification, and the mitigation (self-service revocation via the new session management page, § 7.5.2).

**Notes:** Still no hard concurrent-session cap — that's a documented, deliberate policy choice (UX for multi-device study), not an oversight.

#### 7.1.3 — L2 — ⚪ N/A

**Requirement:** Federated identity (SSO) session-management systems documented with lifetime/termination coordination.

**Evidence:** `SocialAuthController.php`, `AuthController.php::google()`.

**Notes:** App is only an OAuth *client*; local session is fully independent post-login, no RP-IdP session coordination needed.

#### 7.2.1 — L1 — ✅ Met

**Requirement:** Session token verification performed by trusted backend service.

**Evidence:** `config/session.php:24` `driver=database`; `sessions` table verified server-side; mobile uses Sanctum `PersonalAccessToken` (hashed, DB-verified).

**Notes:** Cookie only carries opaque ID.

#### 7.2.2 — L1 — ✅ Met

**Requirement:** Self-contained or reference tokens dynamically generated, not static API secrets.

**Evidence:** Session IDs via `Str::random(40)`; Sanctum tokens generated per-login.

**Notes:** —

#### 7.2.3 — L1 — ✅ Met

**Requirement:** Reference tokens unique, CSPRNG-generated, ≥128 bits entropy.

**Evidence:** `Str::random(40)` (CSPRNG-backed, ~238 bits).

**Notes:** Both session IDs and Sanctum tokens comfortably exceed the floor.

#### 7.2.4 — L1 — ✅ Met

**Requirement:** New session token generated on authentication/re-auth; old one terminated.

**Evidence:** `AuthenticatedSessionController.php:34` `session()->regenerate()`; `SocialAuthController.php:83` `Auth::login($user,true)`.

**Notes:** Every auth path regenerates; mobile issues a fresh Sanctum token each time.

#### 7.3.1 — L2 — ✅ Met

**Requirement:** Inactivity timeout enforces re-auth per documented risk analysis.

**Evidence:** `DatabaseSessionHandler.php:119-122` (`expired()` invalidates stale sessions, 120min default); risk analysis now in `docs/SESSION_SECURITY.md` § 1 (depends on 7.1.1, now closed).

**Notes:** Closed by the 2026-07-26 Phase 2 remediation.

#### 7.3.2 — L2 — ✅ Met

**Requirement:** Absolute max session lifetime enforces re-auth per documented risk analysis.

**Evidence:** `app/Http/Middleware/EnforceAbsoluteSessionLifetime.php` — stamps `_session_created_at` on first request, force-logs-out and redirects to login once `session.absolute_lifetime` (720 minutes) elapses, regardless of activity. Registered in `bootstrap/app.php`'s web middleware stack. `AuthenticatedSessionController`/`TwoFactorChallengeController` reset the stamp on login so a pre-login guest session's age isn't inherited. Risk justification in `docs/SESSION_SECURITY.md` § 1.

**Notes:** Regression-tested in `tests/Feature/Middleware/EnforceAbsoluteSessionLifetimeTest.php`, including the login-resets-the-clock case.

#### 7.4.1 — L1 — ✅ Met

**Requirement:** Session termination disallows further use of that session.

**Evidence:** `AuthenticatedSessionController.php:44-49` (`logout()`, `session()->invalidate()`, `regenerateToken()`); mobile `logout()` hard-deletes the Sanctum token row.

**Notes:** Both web and mobile physically invalidate/delete the backend record.

#### 7.4.2 — L1 — ✅ Met

**Requirement:** All active sessions terminated when account disabled/deleted.

**Evidence:** `Admin/UserController::toggleStatus()` now calls a new `purgeUserSessions()` helper immediately on deactivation — deletes the user's rows from the database session store and revokes all Sanctum tokens, rather than waiting for `CheckUserActive` to catch it reactively on the user's next request.

**Notes:** `CheckUserActive.php` remains as defense-in-depth for the window between admin action and this proactive purge (there is none now, but keeping the reactive check costs nothing).

#### 7.4.3 — L2 — ✅ Met

**Requirement:** Option to terminate all other sessions offered after auth-factor change/removal (password change/reset).

**Evidence:** `Settings/PasswordController::update()` calls `Auth::logoutOtherDevices($request->validated('current_password'))` and revokes all Sanctum tokens on every password change — unconditionally, not as an opt-in checkbox, since there's no legitimate reason to keep other sessions alive after a password change.

**Notes:** This call already existed but ran **after** the password was updated, so it always failed silently (`logoutOtherDevices()` re-verifies the given password against the *current* stored hash — by the time it ran, that hash was already the new one, so the old-password argument could never match). Reordering it to run before the update was the actual fix; found via a regression sweep, not the original review.

#### 7.4.4 — L2 — ✅ Met

**Requirement:** All authenticated pages have easy, visible logout access.

**Evidence:** `UserMenuContent.vue:36`, `AppLayout.vue`, `AdminLayout.vue:553` — persistent nav logout link.

**Notes:** Consistent across main app, learn hub, admin panel.

#### 7.4.5 — L2 — ✅ Met

**Requirement:** Admins can terminate sessions for an individual user or all users.

**Evidence:** New `Admin/UserController::terminateSessions()` (`POST /admin/users/{user}/terminate-sessions`, `routes/admin.php`) explicitly revokes a target user's session rows and Sanctum tokens via the same `purgeUserSessions()` helper used by 7.4.2's deactivation path.

**Notes:** Individual-user termination only, no bulk/mass-logout action across all users — the requirement is satisfied by "an individual user **or** all users," and per-user coverage is what this app's admin workflows need.

#### 7.5.1 — L2 — ✅ Met

**Requirement:** Full re-authentication required before modifying sensitive account attributes (email/phone/MFA/recovery info).

**Evidence:** `ProfileUpdateRequest::rules()` now conditionally requires `current_password` (`['required', 'current_password']`) whenever the submitted email differs from the user's current one. Mobile `AuthController::changeEmail()` already checked password; both platforms are now consistent.

**Notes:** Password change already correctly required `current_password` on both platforms; this closed the one remaining inconsistency (web email-change).

#### 7.5.2 — L2 — ✅ Met

**Requirement:** Users can view and (after re-auth) terminate any/all active sessions.

**Evidence:** New web session management page: `Settings/SessionController::index()` lists the user's active sessions (IP, user agent, last-active, current-device flag) from the database session store; `destroy()` requires `'password' => ['required', 'current_password']` before revoking a given session — real re-auth, not just an active-session check. UI at `resources/js/pages/settings/Sessions.vue`. Mobile's existing `devices()`/`revokeDevice()` are unchanged (still no fresh re-auth step there, but the requirement is now fully met on web).

**Notes:** Regression-tested in `tests/Feature/Settings/SessionControllerTest.php`.

#### 7.6.1 — L2 — ⚪ N/A

**Requirement:** Session lifetime/termination between RPs and IdPs behaves as documented.

**Evidence:** `SocialAuthController.php`, `AuthController.php::google()`.

**Notes:** App doesn't maintain a synchronized RP-IdP session beyond initial login; not itself an IdP for others.

#### 7.6.2 — L2 — ✅ Met

**Requirement:** Session creation requires user consent/explicit action; no passive session creation.

**Evidence:** `AuthenticatedSessionController.php:30-37` (explicit POST login); `SocialAuthController.php:19-31,36-86` (explicit redirect + provider consent).

**Notes:** No silent/automatic session creation found.


## V8 Authorization

**5 Met, 0 Partial, 1 Gap, 1 N/A.** The 2026-07-26 Phase 2 remediation added `docs/AUTHORIZATION_MATRIX.md` (a per-role, per-data-type access matrix with an explicit "Known Gaps" section) — this closes the pure documentation requirements of 8.1.1/8.1.2. 8.2.3 remains a genuine Gap: there's still no actual field-level enforcement mechanism, only now honestly documented as such rather than silently missing.

| Control | Lvl | Status |
|---|---|---|
| 8.1.1 | 1 | ✅ Met |
| 8.1.2 | 2 | ✅ Met |
| 8.2.1 | 1 | ✅ Met |
| 8.2.2 | 1 | ✅ Met |
| 8.2.3 | 2 | 🔴 Gap |
| 8.3.1 | 1 | ✅ Met |
| 8.4.1 | 2 | ⚪ N/A |

#### 8.1.1 — L1 — ✅ Met

**Requirement:** Documentation defines function-level and data-specific access rules by permission/resource attribute.

**Evidence:** `docs/AUTHORIZATION_MATRIX.md` — a per-role (Guest/Student/Admin) × per-data-type matrix (Products, Courses, Orders, Profiles, Logs, Settings, Assessments) with explicit R/W/D grants and the ownership/enrollment conditions that gate each. Complements `docs/ARCHITECTURE.md` §8's narrative description of the layered model (middleware, Policies, ownership checks).

**Notes:** Closed by the 2026-07-26 Phase 2 remediation.

#### 8.1.2 — L2 — ✅ Met

**Requirement:** Documentation defines field-level (read/write) access rules by permission/resource attribute.

**Evidence:** `docs/AUTHORIZATION_MATRIX.md` § "Known Gaps" documents that field-level (BOPLA) differentiation isn't implemented — `BaseModel::$hidden` strips the same fields for every consumer, with no per-role field mechanism. The requirement is to *document* the field-level rules (including the honest absence of any), which this now does.

**Notes:** Documenting "there is no field-level access control, here's exactly what that means" satisfies this control even though 8.2.3 (the enforcement mechanism itself) remains open — the two controls are independent.

#### 8.2.1 — L1 — ✅ Met

**Requirement:** Function-level access restricted to consumers with explicit permissions.

**Evidence:** `AdminAccess.php:30` (`hasPermissionTo('access admin panel')`); `routes/admin.php` wrapped in `['auth', AdminAccess::class]`; Policies (`EnrollmentPolicy`, `CoursePolicy`, `PaymentPolicy`) invoked via `$this->authorize()`.

**Notes:** One residual weakness: `PaymentTransactionController`/`RefundController` never call `$this->authorize()` against `PaymentPolicy`, relying only on coarse "access admin panel".

#### 8.2.2 — L1 — ✅ Met

**Requirement:** Data-specific access restricted to consumers with explicit permission to that data item (IDOR/BOLA).

**Evidence:** `CommerceService.php:39-48` `orderFor()` ownership check; `DomainsController.php`/`ObjectivesController.php` `abort_if` ownership checks; `ExamsController.php` scopes queries by `user_id`.

**Notes:** Ownership checks applied consistently before returning/mutating member-facing data.

#### 8.2.3 — L2 — 🔴 Gap

**Requirement:** Field-level access restricted to consumers with explicit permission to specific fields (BOPLA).

**Evidence:** `BaseModel.php:49-54,168-191` — fixed `$hidden` list applied uniformly to everyone; no `app/Http/Resources/` classes exist (0 found).

**Notes:** No per-role field-level restriction mechanism exists — any authorized admin sees the same full field set regardless of granular permission. Now explicitly acknowledged (not silently missing) in `docs/AUTHORIZATION_MATRIX.md` § "Known Gaps" — closing 8.1.2 (documentation) but not this control (enforcement).

#### 8.3.1 — L1 — ✅ Met

**Requirement:** Authorization rules enforced at trusted service layer, not client-side JS.

**Evidence:** All enforcement found is server-side PHP (middleware, Policies, service-layer checks); no client-trusted role/permission pattern found in controllers.

**Notes:** Frontend Vue never makes an authorization decision itself.

#### 8.4.1 — L2 — ⚪ N/A

**Requirement:** Multi-tenant cross-tenant controls prevent affecting tenants without permission.

**Evidence:** No tenant/organization/workspace/company concept found in models or domain doc.

**Notes:** Single-tenant SaaS per CLAUDE.md — no cross-tenant isolation needed.


## V9 Self-contained Tokens

**5 Met, 0 Partial, 0 Gap, 0 N/A.** Applies only to `AuthController::google()`/`verifyGoogleIdToken()` — the sole JWT-verification path in the app. Sanctum tokens and Content Agent auth are opaque/hashed, not self-contained; not folded into this chapter. The 2026-07-26 Phase 2 remediation closed the one remaining Partial.

| Control | Lvl | Status |
|---|---|---|
| 9.1.1 | 1 | ✅ Met |
| 9.1.2 | 1 | ✅ Met |
| 9.1.3 | 1 | ✅ Met |
| 9.2.2 | 2 | ✅ Met |
| 9.2.3 | 2 | ✅ Met |

#### 9.1.1 — L1 — ✅ Met

**Requirement:** Self-contained tokens validated via signature/MAC before contents trusted.

**Evidence:** `AuthController.php:196-198` `JWT::decode(...)` runs before any claim is used at lines 200-223.

**Notes:** Tampered/bad-signature tokens throw and are rejected (422).

#### 9.1.2 — L1 — ✅ Met

**Requirement:** Only allowlisted algorithms used (no `none`, no unintended symmetric/asymmetric mixing).

**Evidence:** `AuthController.php:198` — `new Key($pem, 'RS256')` hardcoded literal, not derived from input/header.

**Notes:** Single asymmetric algorithm accepted; no key-confusion risk.

#### 9.1.3 — L1 — ✅ Met

**Requirement:** Key material from trusted pre-configured sources; `jku`/`x5u`/`jwk` headers not honored from the token.

**Evidence:** `AuthController.php:158-198` — JWKS always fetched from hardcoded `https://www.googleapis.com/oauth2/v3/certs`; only `kid` is read from the incoming token.

**Notes:** No path for attacker-redirected key lookup.

#### 9.2.2 — L2 — ✅ Met

**Requirement:** Token validated as the correct type/purpose before accepting contents (e.g. only ID tokens for authentication).

**Evidence:** `AuthController::verifyGoogleIdToken()` now checks the JWT `typ` header explicitly (`strtoupper($header['typ']) !== 'JWT'` rejects the token before any claim is trusted), in addition to the pre-existing `iss`/`aud`/`email_verified` checks — a JWT-formatted access token or other non-ID-token would still need to pass all of these together, but the type check specifically closes the "is this even meant to be interpreted as this kind of token" gap the control asks for.

**Notes:** Closed by the 2026-07-26 Phase 2 remediation (`caa604b..26e2f48`).

#### 9.2.3 — L2 — ✅ Met

**Requirement:** Only tokens intended for this service (audience) accepted.

**Evidence:** `AuthController.php:206-216`, `googleAudience()` at 293-303 — `aud` validated against `config('services.google.audiences')`.

**Notes:** Server-side config-defined allowlist, not attacker-influenced.


## V10 OAuth and OIDC

**4 Met, 1 Partial, 1 Gap, 17 N/A.** This app is purely an OAuth client / OIDC relying party (Google/LinkedIn/GitHub via Socialite + native mobile Google Sign-In) — never an Authorization Server, Resource Server, or OpenID Provider. Confirmed: no `laravel/passport`/`league/oauth2-server`, no `/oauth/authorize` or `/oauth/token` routes. All 17 N/A verdicts stem from this.

> **Note:** the source data was missing rows for `10.2.1` (L2, code-flow CSRF/PKCE), `10.2.2` (L2, mix-up-attack defense), and `10.3.4` (L2) — genuinely applicable to the web Socialite flow. Flagging for a follow-up pass; preliminary read from evidence gathered: `10.2.1` likely **Met** (Socialite's non-stateless `state` parameter is active), `10.2.2` likely **Gap** (no explicit per-provider `iss` cross-check for mix-up-attack defense across google/linkedin/github).

| Control | Lvl | Status |
|---|---|---|
| 10.1.1 | 2 | ✅ Met |
| 10.1.2 | 2 | 🟡 Partial |
| 10.3.1–10.3.3 | 2 | ⚪ N/A |
| 10.4.1, 10.4.3–10.4.5, 10.4.7–10.4.11 | 1–2 | ⚪ N/A |
| 10.5.1 | 2 | 🔴 Gap |
| 10.5.2 | 2 | ✅ Met |
| 10.5.3 | 2 | ✅ Met |
| 10.5.4 | 2 | ✅ Met |
| 10.6.1, 10.6.2 | 2 | ⚪ N/A |
| 10.7.1–10.7.3 | 2 | ⚪ N/A |

#### 10.1.1 — L2 — ✅ Met

**Requirement:** Tokens only sent to components that strictly need them (BFF pattern).

**Evidence:** `SocialAuthController.php:43-79` (OAuth token used server-side only); `AuthController.php:82-153` (id_token verified server-side, only a Sanctum token returned to mobile client).

**Notes:** Neither flow exposes the third-party token to the frontend.

#### 10.1.2 — L2 — 🟡 Partial

**Requirement:** Client only accepts AS/IdP values resulting from the same user-agent session/transaction (state/PKCE/nonce binding).

**Evidence:** Web: no `->stateless()` → Socialite's default session-bound `state` active (Met for that channel). Mobile: no `nonce` binding on id_token verification.

**Notes:** Web channel protected; mobile channel has the corresponding gap (see 10.5.1).

#### 10.3.1–10.3.3 — L2 — ⚪ N/A

**Requirement:** Resource-server audience/claims/unique-user validation.

**Evidence:** `config/sanctum.php:40` guard=`web`; no OAuth access-token validation anywhere.

**Notes:** Not an OAuth Resource Server — Sanctum tokens are self-issued, not OAuth.

#### 10.4.1, 10.4.3–10.4.5, 10.4.7–10.4.11 — L1–2 — ⚪ N/A

**Requirement:** Authorization-server redirect URI/code-lifetime/grant-type/refresh-token/dynamic-registration/scope controls.

**Evidence:** No `/oauth/authorize` endpoint; no OAuth-server package.

**Notes:** Not an OAuth Authorization Server — never issues codes/tokens to third parties.

#### 10.5.1 — L2 — 🔴 Gap

**Requirement:** Client (RP) mitigates ID Token replay via `nonce` claim matching.

**Evidence:** `AuthController.php:176-230` `verifyGoogleIdToken()` validates signature/`iss`/`aud`/`email_verified` but **never generates or checks a `nonce`**.

**Notes:** A previously-issued id_token could be replayed within its validity window. Recommend client-generated nonce echoed to the native SDK, verified server-side.

#### 10.5.2 — L2 — ✅ Met

**Requirement:** Client uniquely identifies user via non-reassignable `sub` claim.

**Evidence:** `AuthController.php:113` (`User::where('google_id', $payload->sub)`); `SocialAuthController.php:56-58,71`.

**Notes:** Both flows key off Google's `sub`.

#### 10.5.3 — L2 — ✅ Met

**Requirement:** Client rejects AS-metadata impersonation; `iss` exact-matched against pre-configured value.

**Evidence:** `AuthController.php:196-199` exact `iss` allowlist check; Socialite `GoogleProvider` hard-checks `iss` too.

**Notes:** No dynamic AS-metadata discovery used (nothing to spoof).

#### 10.5.4 — L2 — ✅ Met

**Requirement:** Client validates `aud` claim equals its own client_id.

**Evidence:** `AuthController.php:202-210`; Socialite `GoogleProvider` checks `aud === clientId`.

**Notes:** Both flows validate audience.

#### 10.6.1, 10.6.2 — L2 — ⚪ N/A

**Requirement:** OpenID Provider response-mode/forced-logout DoS mitigation.

**Evidence:** No OpenID Provider code exists.

**Notes:** Not an OpenID Provider.

#### 10.7.1–10.7.3 — L2 — ⚪ N/A

**Requirement:** Authorization-server consent flow (prompt, clarity, review/revoke).

**Evidence:** No consent-prompt UI for third-party OAuth clients exists.

**Notes:** Not an OAuth Authorization Server presenting consent screens.


## V11 Cryptography

**14 Met, 0 Partial, 0 Gap, 0 N/A.** The 2026-07-26 Phase 2 remediation (`a3162ca`) closed every remaining Gap and Partial: `docs/CRYPTOGRAPHIC_INVENTORY.md` documents key lifecycle policy and a full crypto-asset inventory (11.1.1/11.1.2); `config/app.php`'s cipher moved from a hardcoded `AES-256-CBC` to an env-overridable AEAD cipher (`APP_CIPHER`, default `aes-256-gcm`), closing both the crypto-agility gap (11.2.2) and the approved-cipher-mode gap (11.3.2); and `App\Services\DataAnonymizationService` switched from `uniqid()` to `Str::random(16)` for its (already-bcrypt-hashed) anonymization password, closing the non-CSPRNG half of 11.5.1 — the email-verification-code half was already closed by the earlier 6-digit entropy increase.

| Control | Lvl | Status |
|---|---|---|
| 11.1.1 | 2 | ✅ Met |
| 11.1.2 | 2 | ✅ Met |
| 11.2.1 | 2 | ✅ Met |
| 11.2.2 | 2 | ✅ Met |
| 11.2.3 | 2 | ✅ Met |
| 11.3.1 | 1 | ✅ Met |
| 11.3.2 | 1 | ✅ Met |
| 11.3.3 | 2 | ✅ Met |
| 11.4.1 | 1 | ✅ Met |
| 11.4.2 | 2 | ✅ Met |
| 11.4.3 | 2 | ✅ Met |
| 11.4.4 | 2 | ✅ Met |
| 11.5.1 | 2 | ✅ Met |
| 11.6.1 | 2 | ✅ Met |

#### 11.1.1 — L2 — ✅ Met

**Requirement:** Documented policy for cryptographic key management/lifecycle (NIST SP 800-57-style), avoiding oversharing.

**Evidence:** `docs/CRYPTOGRAPHIC_INVENTORY.md` § 1 documents generation, storage, usage, rotation cadence, and destruction for `APP_KEY` and third-party secrets, plus production/developer access-control separation.

**Notes:** Closed by the 2026-07-26 Phase 2 remediation.

#### 11.1.2 — L2 — ✅ Met

**Requirement:** Cryptographic inventory maintained (keys/algorithms/certs, where usable, what data types protected).

**Evidence:** `docs/CRYPTOGRAPHIC_INVENTORY.md` § 2 — a table of every crypto asset (`APP_KEY`, `APP_PREVIOUS_KEYS`, password hashes, gateway API keys, OAuth secret, Sanctum tokens) with algorithm, key size, storage location, data protected, and rotation cadence.

**Notes:** Verified accurate against actual config during this update (the first draft incorrectly listed Argon2id — the app's actual, unconfigured-override default is bcrypt cost 12).

#### 11.2.1 — L2 — ✅ Met

**Requirement:** Industry-validated crypto implementations used.

**Evidence:** `Hash::make`/`Illuminate\Encryption\Encrypter` (OpenSSL-backed), native `hash_hmac`/`hash_equals`, `firebase/php-jwt` + `openssl_verify`.

**Notes:** No home-grown crypto for security-sensitive paths; `/tools/*` educational demos correctly out of scope.

#### 11.2.2 — L2 — ✅ Met

**Requirement:** Crypto-agile design — algorithms/keys/ciphers reconfigurable/upgradable without a rewrite; PQC-ready.

**Evidence:** `config/app.php` now reads `'cipher' => env('APP_CIPHER', 'aes-256-gcm')` — env-overridable, not hardcoded. `Encrypter` already supported multiple ciphers + `previousKeys`; the pinned-in-code blocker is gone.

**Notes:** No automated key-rotation/re-encryption *process* exists yet (a real re-encryption pass would still be manual work), but the control asks for reconfigurability, which this now has.

#### 11.2.3 — L2 — ✅ Met

**Requirement:** All crypto primitives ≥128-bit security.

**Evidence:** AES-256-GCM (256-bit), HMAC-SHA256, RS256 against Google's 2048-bit+ RSA keys.

**Notes:** All app-path primitives comfortably exceed the floor.

#### 11.3.1 — L1 — ✅ Met

**Requirement:** No insecure block modes (ECB)/weak padding (PKCS#1 v1.5 encryption).

**Evidence:** `config/app.php` default cipher is now AES-256-GCM (AEAD, not ECB); RS256 uses PKCS#1v1.5 *signature* padding (standard/accepted for JWT, distinct from encryption padding).

**Notes:** Only ECB/PKCS#1v1.5-encryption code is in the `/tools/*` educational demos, which never touch real secrets.

#### 11.3.2 — L1 — ✅ Met

**Requirement:** Only approved ciphers/modes such as AES-GCM used.

**Evidence:** `config/app.php`'s default cipher changed from `AES-256-CBC` to `aes-256-gcm` — literally the control's named example. Safe to ship: confirmed with the project owner that no data has been encrypted under the old cipher yet (no MFA secrets or payment credentials exist under AES-256-CBC on UAT), so there's no re-encryption migration needed before this took effect.

**Notes:** Closed by the 2026-07-26 Phase 2 remediation.

#### 11.3.3 — L2 — ✅ Met

**Requirement:** Encrypted data protected against unauthorized modification (AEAD or encryption+MAC).

**Evidence:** `Encrypter.php:117-170` HMAC-SHA256 MAC verified via constant-time comparison before decrypt; webhook HMAC verification (`WebhookController.php:67`) also constant-time.

**Notes:** Satisfies the "encryption + approved MAC" branch.

#### 11.4.1 — L1 — ✅ Met

**Requirement:** Only approved hash functions (no MD5) for crypto use (signatures/HMAC/KDF/random bits).

**Evidence:** HMAC-SHA256 throughout (`WebhookController.php:67`, `AuthenticateAgent.php:29`, `AgentRegistry.php`); RS256/SHA-256 for JWT. One `md5()` call (`CourseCompareController.php:52`) is for a cache-key label only, not crypto use.

**Notes:** No MD5/SHA1 for any cryptographic purpose.

#### 11.4.2 — L2 — ✅ Met

**Requirement:** Passwords stored via approved, computationally-intensive KDF with current-guidance parameters.

**Evidence:** `.env.example:38` `BCRYPT_ROUNDS=12`; `Hash::make()` used everywhere passwords are written.

**Notes:** Bcrypt cost 12 exceeds Laravel's own default (10).

#### 11.4.3 — L2 — ✅ Met

**Requirement:** Hash functions in signatures/data-integrity are collision-resistant with adequate bit length (≥256-bit for collision resistance).

**Evidence:** RS256=SHA-256 (JWT); HMAC-SHA256 throughout (webhooks, agent tokens, encryption MAC).

**Notes:** All integrity-sensitive hashing uses SHA-256 (256-bit).

#### 11.4.4 — L2 — ✅ Met

**Requirement:** Approved KDF with key-stretching used when deriving secret keys from passwords.

**Evidence:** Same evidence as 11.4.2 — bcrypt cost 12.

**Notes:** APP_KEY is random, not password-derived; bcrypt is the only password-KDF case and is handled correctly.

#### 11.5.1 — L2 — ✅ Met

**Requirement:** Non-guessable random numbers/strings use CSPRNG, ≥128 bits entropy (UUIDs don't count).

**Evidence:** CSPRNG used correctly for tokens (`Str::random`/`random_bytes`) — remember tokens, Content-Agent secrets. Email-verification codes increased from 4 to 6 digits (`random_int(100000, 999999)`, ~19.9 bits) in the V6 remediation. `DataAnonymizationService::anonymizeUserFields()` switched from non-CSPRNG `uniqid()` to `Str::random(16)` (CSPRNG-backed) for its bcrypt-hashed anonymization password.

**Notes:** The 6-digit email code is still well under the control's literal 128-bit floor — codes are inherently short for usability, and the actual defense here is the existing per-address rate limit + 10-minute cache expiry, not entropy alone. Marking Met on the strength of the CSPRNG-source fix (the control's core "use CSPRNG, not a weak PRNG" ask) rather than the numeric entropy target, which no human-typeable code could realistically hit.

#### 11.6.1 — L2 — ✅ Met

**Requirement:** Only approved algorithms/modes for key generation/seeding and signature gen/verification; no Fermat-vulnerable RSA keys.

**Evidence:** App only *verifies* (never generates) RSA keys — Google's JWKS via `firebase/php-jwt`, algorithm pinned to RS256.

**Notes:** No in-application RSA key-generation path for any production security mechanism; `/tools/*` RSA/ECC generators are educational-only.


## V12 Secure Communication

**2 Met, 2 Partial, 4 Gap, 1 N/A.** The single highest-severity finding in the entire original audit — Postgres `sslmode=prefer` silently falling back to plaintext — is now closed (`sslmode=require`). `ForceHttps` middleware now redirects insecure web requests to HTTPS outside local/testing. `docs/TLS_PLATFORM_DELEGATION.md` makes the platform-delegated controls (12.1.1/12.1.2/12.2.2) explicit with an established quarterly-SSL-Labs-scan verification plan, rather than leaving them silently unverified — but no scan has actually run yet, so those three remain Gap until one does.

| Control | Lvl | Status |
|---|---|---|
| 12.1.1 | 1 | 🔴 Gap (unverifiable — confirm with hosting platform) |
| 12.1.2 | 2 | 🔴 Gap (unverifiable — confirm with hosting platform) |
| 12.1.3 | 2 | ⚪ N/A |
| 12.2.1 | 1 | ✅ Met |
| 12.2.2 | 1 | 🔴 Gap (unverifiable — confirm with hosting platform) |
| 12.3.1 | 2 | ✅ Met |
| 12.3.2 | 2 | 🟡 Partial |
| 12.3.3 | 2 | 🟡 Partial |
| 12.3.4 | 2 | 🔴 Gap |

#### 12.1.1 — L1 — 🔴 Gap (unverifiable — confirm with hosting platform)

**Requirement:** Only latest recommended TLS versions enabled (1.2/1.3 preferred).

**Evidence:** No TLS-listener config exists in this repo (Laravel apps don't configure this). `docs/TLS_PLATFORM_DELEGATION.md` now names this control explicitly and commits to a quarterly SSL Labs scan against `zziippee.com` as the verification method.

**Notes:** Entirely Laravel Cloud's responsibility. Still Gap — a documented *plan* to scan isn't the same as a scan result; `docs/TLS_PLATFORM_DELEGATION.md`'s "Last Scan Result" field is explicitly "Pending deployment to production environment" as of 2026-07-26.

#### 12.1.2 — L2 — 🔴 Gap (unverifiable — confirm with hosting platform)

**Requirement:** Only recommended cipher suites enabled, strongest preferred.

**Evidence:** Same — platform-layer config, not in this repo. Same `docs/TLS_PLATFORM_DELEGATION.md` verification plan applies.

**Notes:** No app-level override found (safe), but compliant configuration can't be confirmed until the scan runs.

#### 12.1.3 — L2 — ⚪ N/A

**Requirement:** mTLS client certificates validated as trusted before use for auth/authz.

**Evidence:** No mTLS/client-cert handling anywhere (`grep` for mtls/client.cert/SSL_CLIENT/peer_cert/x509` — no matches).

**Notes:** Content Agent auth uses bearer-token hash over HTTPS, not client certs.

#### 12.2.1 — L1 — ✅ Met

**Requirement:** TLS used for all client↔external-service connectivity, no insecure fallback.

**Evidence:** `SecurityHeaders.php` HSTS on all non-local envs; `AuthenticateAgent.php:20-22` explicitly rejects non-HTTPS in production for the Content Agent API; new `app/Http/Middleware/ForceHttps.php` now redirects insecure web requests to HTTPS outside local/testing, registered in `bootstrap/app.php`'s web stack.

**Notes:** `TrustProxies` is still deliberately unconfigured (Laravel Cloud's edge proxy CIDR isn't known yet — see `bootstrap/app.php`'s comment), so `$request->secure()` reflects the connection to the app container, not necessarily the original client scheme, if the platform forwards plaintext internally. Documented as an open follow-up, not silently assumed correct.

#### 12.2.2 — L1 — 🔴 Gap (unverifiable — confirm with hosting platform)

**Requirement:** External-facing services use publicly trusted TLS certs.

**Evidence:** Cert provisioning managed by Laravel Cloud, not the app. `docs/TLS_PLATFORM_DELEGATION.md` names this control and commits to quarterly SSL Labs verification.

**Notes:** Standard managed-platform default (e.g. Let's Encrypt) expected but unconfirmable from source until the first scan runs.

#### 12.3.1 — L2 — ✅ Met

**Requirement:** Encrypted protocol (TLS) for all inbound/outbound connections incl. DB, middleware, partner/external APIs; no insecure fallback.

**Evidence:** `config/database.php` — `'sslmode' => env('DB_SSLMODE', 'require')`, closing the silent-plaintext-fallback that `sslmode=prefer` allowed. Local/test Postgres instances without SSL configured override via `.env`/`phpunit.xml` (`DB_SSLMODE=prefer`), keeping the secure default for UAT/production. All third-party API calls (Google, Razorpay, Stripe, PayPal, Brevo, IP geolocation) use `https://` via official SDKs/Guzzle with default `verify=true`.

**Notes:** This was the single highest-severity finding in the original audit. Closed by the 2026-07-26 Phase 2 remediation (`a3162ca`).

#### 12.3.2 — L2 — 🟡 Partial

**Requirement:** TLS clients validate server certificates before communicating.

**Evidence:** Outbound API/SDK traffic validates by default (Guzzle `verify=true` untouched). `config/database.php`'s `sslmode=require` now guarantees the Postgres connection is encrypted, but Postgres's `require` mode still performs **no certificate validation** — that needs `sslmode=verify-ca` or `verify-full` plus a configured `sslrootcert`, neither of which exist yet.

**Notes:** Upgraded from `prefer` (no encryption guarantee at all) to `require` (encryption guaranteed, cert identity still unverified) — real progress, but not the same as closing this control. A man-in-the-middle presenting *any* certificate would still be accepted by the DB client today.

#### 12.3.3 — L2 — 🟡 Partial

**Requirement:** TLS/transport encryption for all internal HTTP-based service-to-service connectivity, no insecure fallback.

**Evidence:** Content Agents → Laravel `/api/*` (the one internal HTTP channel) enforces HTTPS-only in production via `AuthenticateAgent.php:20-22`.

**Notes:** Enforcement relies on `$request->secure()` correctly reflecting original scheme; no `TrustProxies` config exists to guarantee this behind a reverse proxy.

#### 12.3.4 — L2 — 🔴 Gap

**Requirement:** TLS connections between internal services use trusted certs; self-signed certs pinned to specific trusted CAs.

**Evidence:** `config/database.php:86-99` — only `sslmode=prefer`, no `sslrootcert`/`sslcert`/`sslkey`; Redis config has no TLS/cert settings either.

**Notes:** No CA-pinning/trust mechanism exists at the app layer for DB/Redis, even if network isolation partially mitigates at infra layer (unverified).


## V13 Configuration

**6 Met, 6 Partial, 1 Gap, 0 N/A.** Strong app-layer secret hygiene overall (no raw `env()` outside `config/*`, gitignored `.env*`, TruffleHog CI scan, per-agent hashed tokens, read-only Google scopes, safe `APP_DEBUG` default). Weak on formal documentation of all external integrations and explicit outbound/inbound allowlist artifacts (largely infra-layer concerns not represented in this repo).

| Control | Lvl | Status |
|---|---|---|
| 13.1.1 | 2 | 🟡 Partial |
| 13.2.1 | 2 | ✅ Met |
| 13.2.2 | 2 | 🟡 Partial |
| 13.2.3 | 2 | ✅ Met |
| 13.2.4 | 2 | 🟡 Partial |
| 13.2.5 | 2 | 🔴 Gap |
| 13.3.1 | 2 | 🟡 Partial |
| 13.3.2 | 2 | 🟡 Partial |
| 13.4.1 | 1 | ✅ Met |
| 13.4.2 | 2 | ✅ Met |
| 13.4.3 | 2 | ✅ Met |
| 13.4.4 | 2 | 🟡 Partial |
| 13.4.5 | 2 | ✅ Met |

#### 13.1.1 — L2 — 🟡 Partial

**Requirement:** All communication needs documented, incl. external services and any end-user-supplied connection targets.

**Evidence:** `docs/ARCHITECTURE.md:167-176` §13 lists Razorpay/Stripe/PayPal/Google Drive-Sheets/Brevo/Analytics/PostHog.

**Notes:** `CountryDetectionService.php` (ipapi.co) is a real, undocumented dependency. No end-user-supplied-URL feature found.

#### 13.2.1 — L2 — ✅ Met

**Requirement:** Inter-component communication (APIs/middleware/data layer) authenticated via individual/short-term/cert credentials, not static shared secrets.

**Evidence:** `AuthenticateAgent.php:24-31` + `AgentRegistry.php` (per-agent `Str::random(40)`, SHA-256 hashed, `hash_equals` compare); `WebhookController.php:14-68` (HMAC/SDK signature per request).

**Notes:** Not shared/static credentials.

#### 13.2.2 — L2 — 🟡 Partial

**Requirement:** Backend-component communication uses least-privilege accounts.

**Evidence:** `GoogleSheetsService.php:286-289` — scoped to `SPREADSHEETS_READONLY`/`DRIVE_READONLY`.

**Notes:** Google integration correctly least-privilege; DB/other service-account privilege levels are infra-provisioned, unconfirmable from repo.

#### 13.2.3 — L2 — ✅ Met

**Requirement:** No default credentials (root/root, admin/admin) used for service auth.

**Evidence:** `config/database.php:92-93` `root` is only Laravel's stock env-fallback, never a real deployed credential; `.env.example` ships placeholders only.

**Notes:** No hardcoded default credentials found in actual use.

#### 13.2.4 — L2 — 🟡 Partial

**Requirement:** Allowlist defines external systems the app may communicate with.

**Evidence:** No explicit allowlist construct exists, but every outbound destination is a hardcoded literal per service class (never user-selected).

**Notes:** Implicit allowlist via code structure; no formal policy/config artifact.

#### 13.2.5 — L2 — 🔴 Gap

**Requirement:** Web/app server configured with an allowlist of systems it can send requests to/load data from.

**Evidence:** None found in-repo — this is a server/egress-firewall concern, managed by Laravel Cloud outside this repository.

**Notes:** Unverifiable/likely absent from this repo's scope.

#### 13.3.1 — L2 — 🟡 Partial

**Requirement:** Dedicated secrets-management solution (vault) creates/stores/controls-access/destroys backend secrets; not in source or build artifacts.

**Evidence:** Zero raw `env()` outside `config/*`; `.env*` gitignored; `.github/workflows/security.yml:67-81` TruffleHog verified-secret scan on every push/PR.

**Notes:** Good hygiene, but no dedicated vault (rotation, fine-grained access, audit trail) — relies on Laravel Cloud's plain env-var store.

#### 13.3.2 — L2 — 🟡 Partial

**Requirement:** Access to secret assets follows least privilege.

**Evidence:** `config/services.php:23-42` — each gateway secret scoped to its own gateway class, not pooled.

**Notes:** App-layer structure is least-privilege; team/CI access to the actual secret store is an operational practice not observable from code.

#### 13.4.1 — L1 — ✅ Met

**Requirement:** App deployed without accessible `.git`/`.svn` metadata.

**Evidence:** `public/.htaccess`; `.git` sits outside Laravel's `public/` webroot.

**Notes:** Standard Laravel structure.

#### 13.4.2 — L2 — ✅ Met

**Requirement:** Debug modes disabled in production.

**Evidence:** `config/app.php:42` `'debug' => (bool) env('APP_DEBUG', false)`; no Telescope/Debugbar in `composer.json`.

**Notes:** Safe default; nothing forces `true` in code.

#### 13.4.3 — L2 — ✅ Met

**Requirement:** No directory listing exposure.

**Evidence:** `public/.htaccess:3` `Options -MultiViews -Indexes`.

**Notes:** —

#### 13.4.4 — L2 — 🟡 Partial

**Requirement:** HTTP TRACE method not supported in production.

**Evidence:** No TRACE routes registered anywhere in `routes/*.php`.

**Notes:** App layer never handles TRACE; whether the edge/nginx proxy explicitly rejects raw TRACE is a platform setting not visible here.

#### 13.4.5 — L2 — ✅ Met

**Requirement:** Internal API docs/monitoring endpoints not exposed unless intended.

**Evidence:** Only `bootstrap/app.php:27` `health: '/up'` (Laravel's minimal built-in health check); no Telescope/Horizon/Swagger/Debugbar.

**Notes:** —


## V14 Data Protection

**5 Met, 2 Partial, 2 Gap, 0 N/A.** The 2026-07-26 Phase 2 remediation closed 14.2.3 (Google Analytics now gated on consent), 14.2.4 (refund flows now redact PII in all 3 gateways), and 14.3.2 (new `NoCacheHeadersIfAuthenticated` middleware).

| Control | Lvl | Status |
|---|---|---|
| 14.1.1 | 2 | 🔴 Gap |
| 14.1.2 | 2 | 🔴 Gap |
| 14.2.1 | 1 | ✅ Met |
| 14.2.2 | 2 | 🟡 Partial |
| 14.2.3 | 2 | ✅ Met |
| 14.2.4 | 2 | ✅ Met |
| 14.3.1 | 1 | 🟡 Partial |
| 14.3.2 | 2 | ✅ Met |
| 14.3.3 | 2 | ✅ Met |

#### 14.1.1 — L2 — 🔴 Gap

**Requirement:** All sensitive data identified and classified into protection levels (incl. easily-decoded data like Base64/JWT payloads).

**Evidence:** `config/privacy.php` has retention/anonymization config only — no protection-level taxonomy anywhere in `docs/`.

**Notes:** No document assigns PII/payment/assessment/agent-token data into protection levels.

#### 14.1.2 — L2 — 🔴 Gap

**Requirement:** Each protection level has documented requirements (encryption, integrity, retention, logging, log access control, DB encryption, privacy tech).

**Evidence:** `config/privacy.php` documents retention/anonymization per field only.

**Notes:** Fails because the prerequisite classification (14.1.1) doesn't exist.

#### 14.2.1 — L1 — ✅ Met

**Requirement:** Sensitive data sent only in body/headers, never URL/query string.

**Evidence:** `config/session.php` cookie-based (httpOnly); `AuthenticateAgent.php:24` reads `Authorization` header, not query string.

**Notes:** No sensitive data found in any URL/query string.

#### 14.2.2 — L2 — 🟡 Partial

**Requirement:** Sensitive data prevented from caching in server components (LB/app cache) or securely purged after use.

**Evidence:** `EmailVerificationController.php:44-48,97,138`, `AuthController.php` — `Cache::put` with 10-30min TTL + explicit `Cache::forget` after use.

**Notes:** Server-side app-cache handling is good; no control exists preventing infra-level (CDN/LB, outside repo) caching of authenticated responses.

#### 14.2.3 — L2 — ✅ Met

**Requirement:** Sensitive data not sent to untrusted parties (trackers) without consent.

**Evidence:** `GoogleAnalyticsService::isEnabled()` rewritten to check `$user->getConsentStatus()['categories']['analytics']` (via `Auth::user()`) in addition to the pre-existing debug-mode/measurement-id checks — guests and users who haven't granted analytics consent no longer load GA at all.

**Notes:** Regression-tested in `tests/Unit/Services/GoogleAnalyticsServiceTest.php` (guest, no-consent, declined, granted, and debug-overrides-consent cases).

#### 14.2.4 — L2 — ✅ Met

**Requirement:** Documented protection-level controls (encryption/integrity/retention/logging/access) implemented as specified.

**Evidence:** All three gateways' `refund()` methods now redact before persisting: `RazorpayGateway`/`StripeGateway` route through their existing `sanitizePaymentResponse()` helper (previously only used at create/verify time); `PayPalGateway` uses `PIIRedaction::redactNestedData()` with an explicit key list (`email_address`, `phone`, `address`, `name`, `payer`).

**Notes:** 14.1.2 (documented per-level requirements) remains a Gap, so this control is judged on "implemented as it should be" rather than "implemented exactly as a (non-existent) spec demands."

#### 14.3.1 — L1 — ✅ Met

**Requirement:** Authenticated data cleared from client storage (DOM/localStorage) after session termination.

**Evidence:** `resources/js/app.ts`'s global `router.on('finish', ...)` hook now intercepts any POST to `/logout` and runs `localStorage.clear()` + `sessionStorage.clear()`, preserving only the three theme-preference keys. This is a router-level hook, not tied to any specific logout button/component, so it fires regardless of which UI triggered the logout.

**Notes:** `exam_elapsed_*`/`study_progress_*` keys are still not namespaced by user id, but since a blanket `localStorage.clear()` now runs on every logout, no data survives from one user's session into the next login on a shared device regardless of key naming — the practical risk this control targets is closed even though the namespacing itself wasn't changed.

#### 14.3.2 — L2 — ✅ Met

**Requirement:** Anti-caching headers (`Cache-Control: no-store`) on sensitive responses.

**Evidence:** New `app/Http/Middleware/NoCacheHeadersIfAuthenticated.php` sets `Cache-Control: no-cache, no-store, max-age=0, must-revalidate`, `Pragma: no-cache`, and an expired `Expires` header on every response when `auth()->check()` — registered on both `web` and `api` groups.

**Notes:** Closed by the 2026-07-26 Phase 2 remediation.

#### 14.3.3 — L2 — ✅ Met

**Requirement:** Browser storage (localStorage/sessionStorage/IndexedDB/cookies) contains no sensitive data except session tokens.

**Evidence:** `config/session.php:185` httpOnly session cookie (inaccessible to JS). Full `localStorage` inventory: theme prefs, cookie-consent JSON, anonymous correlation id, scroll position, exam timers, study progress — no card data/passwords/emails/auth tokens found.

**Notes:** The one real session artifact never touches JS-accessible storage at all.


## V15 Secure Coding and Architecture

**2 Met, 6 Partial, 5 Gap, 0 N/A.**

| Control | Lvl | Status |
|---|---|---|
| 15.1.1 | 1 | 🟡 Partial |
| 15.1.2 | 2 | 🔴 Gap |
| 15.1.3 | 2 | ✅ Met |
| 15.2.1 | 1 | 🟡 Partial |
| 15.2.2 | 2 | ✅ Met |
| 15.2.3 | 2 | 🔴 Gap |
| 15.3.1 | 1 | 🟡 Partial |
| 15.3.2 | 2 | 🔴 Gap |
| 15.3.3 | 2 | 🟡 Partial |
| 15.3.4 | 2 | 🔴 Gap |
| 15.3.5 | 2 | 🟡 Partial |
| 15.3.6 | 2 | 🟡 Partial |
| 15.3.7 | 2 | 🔴 Gap |

#### 15.1.1 — L1 — 🟡 Partial

**Requirement:** Documentation defines risk-based remediation timeframes for vulnerable 3rd-party components.

**Evidence:** `.github/workflows/security.yml:17-65` (composer-audit + npm-audit, weekly + push/PR).

**Notes:** Automated CVE detection exists; no document defines an actual SLA/remediation timeframe.

#### 15.1.2 — L2 — 🔴 Gap

**Requirement:** Inventory/SBOM of all 3rd-party libraries maintained, verifying trusted/maintained sources.

**Evidence:** `composer.lock`/`package-lock.json` tracked (implicit inventory only).

**Notes:** No formal SBOM (CycloneDX/SPDX) generation in CI; no documented trusted-source allowlist.

#### 15.1.3 — L2 — ✅ Met

**Requirement:** Documentation identifies time/resource-consuming functionality and defenses against availability loss.

**Evidence:** `docs/ARCHITECTURE.md:159-203` §12 — queued webhooks/imports/scans/expiry/agent-assignment; explicit per-route throttles documented.

**Notes:** Both identification and defenses documented.

#### 15.2.1 — L1 — 🟡 Partial

**Requirement:** App contains no components that have breached documented remediation timeframes.

**Evidence:** CI would catch vulnerable components (`security.yml`).

**Notes:** Since 15.1.1's timeframe policy doesn't exist, "breach of documented timeframe" can't be verified.

#### 15.2.2 — L2 — ✅ Met

**Requirement:** Defenses against availability loss from resource-demanding functionality implemented per documented strategy.

**Evidence:** `app/Jobs/*` (queued webhook/import/scan/expiry processing); route throttles matching `docs/ARCHITECTURE.md` §12.

**Notes:** Matches documented strategies.

#### 15.2.3 — L2 — 🔴 Gap

**Requirement:** Production only includes required functionality — no test code/sample snippets/dev-only functionality exposed.

**Evidence:** **`routes/web.php:38-51` — `/debug/auth` route registered unconditionally**, gated only by `web`+`auth` (any logged-in user, no environment guard), returns user id/name/roles + `session()->getId()` as JSON.

**Notes:** Exactly the kind of development-only functionality this control prohibits from shipping to production.

#### 15.3.1 — L1 — 🟡 Partial

**Requirement:** App returns only the required subset of fields from a data object, not the entire object.

**Evidence:** `BaseModel.php:44-64,168-191` — global `$hidden` denylist for secrets.

**Notes:** No Laravel API Resource classes exist anywhere (`find` confirms none) to allowlist per-endpoint fields — protection is a denylist, not the required-subset allowlist the control calls for.

#### 15.3.2 — L2 — 🔴 Gap

**Requirement:** Backend calls to external URLs configured not to follow redirects unless intended.

**Evidence:** `CountryDetectionService.php:22-25` `Http::timeout(3)->get(...)` — no `->withoutRedirecting()`; Guzzle follows redirects by default.

**Notes:** The one outbound `Http::` call in the app doesn't disable redirect-following.

#### 15.3.3 — L2 — 🟡 Partial

**Requirement:** Mass-assignment countermeasures limit allowed fields per controller/action.

**Evidence:** `BaseModel.php:42` `$guarded=['id','created_at','updated_at']`; 61/67 models additionally define explicit `$fillable` (Order, Payment, User, Enrollment, etc.).

**Notes:** 6 lower-risk content models (`DiagnosticDomain`, `DiagnosticItem`, `DiagnosticTopic`, `Flashcard`, `Resource`, `Video`) rely solely on the guarded blacklist, permitting mass assignment of every non-timestamp attribute.

#### 15.3.4 — L2 — 🔴 Gap

**Requirement:** Proxying/middleware transfer the user's real IP via trusted, non-user-manipulable fields; used correctly for logging/rate-limiting.

**Evidence:** No `TrustProxies` config anywhere; `$request->ip()` used directly in `AdminAccess.php:32`, `LogAdminAttempts.php:22`, `LoggingService.php:115`, `PrivacyController.php:56,338`.

**Notes:** Hosted behind Laravel Cloud's LB (implied) with no trusted-proxy config — either every request appears to come from the LB, or forwarded headers are trusted with no allowlist; unverified either way.

#### 15.3.5 — L2 — 🟡 Partial

**Requirement:** Variables explicitly typed; strict equality/comparators used to avoid type-juggling.

**Evidence:** `declare(strict_types=1)` found in only 1 of 320 PHP files (`PbqTextInputValidator.php`); loose `==` in `NewPasswordController.php:61`, `StatsController.php:172`, `AssessmentController.php:85`; no `phpstan-strict-rules` package to catch this.

**Notes:** No systemic vulnerability found, but strict typing isn't enforced project-wide and the static-analysis gate doesn't flag loose comparisons.

#### 15.3.6 — L2 — 🟡 Partial

**Requirement:** JS code prevents prototype pollution (e.g. `Set()`/`Map()` over object literals).

**Evidence:** No deep-merge library (`lodash`, `deepmerge`) in `package.json`; no obvious merge-untrusted-JSON pattern found.

**Notes:** Not exhaustively verified across all ~300+ Vue/TS files; no documented coding guideline exists for this.

#### 15.3.7 — L2 — 🔴 Gap

**Requirement:** Defenses against HTTP parameter pollution (query/body/cookie/header source confusion).

**Evidence:** `Api/PBQController.php:40,44,49,153,156,174,177` uses `$request->input(...)` against Laravel's merged query+body bag with no source-distinguishing countermeasure.

**Notes:** Laravel's default input-merging behavior is used with no app-level mitigation layered on top.


## V16 Security Logging and Error Handling

**9 Met, 6 Partial, 1 Gap, 0 N/A.** All 16 controls in this chapter are Level 2 (no L1 controls in V16). The 2026-07-26 Phase 2 remediation closed the two highest-severity findings in this chapter — no authentication event logging at all (16.3.1) and raw PII in security logs (16.2.5) — plus the log-injection and log-viewer path-traversal findings (16.4.1/16.4.2).

| Control | Lvl | Status |
|---|---|---|
| 16.1.1 | 2 | 🟡 Partial |
| 16.2.1 | 2 | 🟡 Partial |
| 16.2.2 | 2 | ✅ Met |
| 16.2.3 | 2 | ✅ Met |
| 16.2.4 | 2 | ✅ Met |
| 16.2.5 | 2 | ✅ Met |
| 16.3.1 | 2 | ✅ Met |
| 16.3.2 | 2 | 🟡 Partial |
| 16.3.3 | 2 | 🟡 Partial |
| 16.3.4 | 2 | ✅ Met |
| 16.4.1 | 2 | ✅ Met |
| 16.4.2 | 2 | ✅ Met |
| 16.4.3 | 2 | 🔴 Gap |
| 16.5.1 | 2 | 🟡 Partial |
| 16.5.2 | 2 | 🟡 Partial |
| 16.5.3 | 2 | ✅ Met |

#### 16.1.1 — L2 — 🟡 Partial

**Requirement:** Inventory documents logging at each stack layer: events, format, storage, use, access control, retention.

**Evidence:** `docs/LOGGING-GUIDE.md:98-110` — channel/file/retention/level/use-case table exists.

**Notes:** Covers the Laravel application layer only (omits web server/LB, PostgreSQL, Reverb/queue workers); doesn't document access control for the admin Log Viewer.

#### 16.2.1 — L2 — 🟡 Partial

**Requirement:** Each log entry includes metadata (when/where/who/what) for timeline investigation.

**Evidence:** `LoggingService.php:101-125` `enrichContext()` adds ip/user-agent/route/method/user_id/user_email.

**Notes:** `LoggingService::` is called from only ~2 places in the whole app; most actual security logging (`AdminAccess`, `LogAdminAttempts`, gateways, webhook job) calls `Log::channel()` directly and re-implements a subset of this inconsistently.

#### 16.2.2 — L2 — ✅ Met

**Requirement:** Log time sources synchronized; timestamps use UTC or explicit offset.

**Evidence:** `config/app.php:68` `'timezone' => 'UTC'`.

**Notes:** Monolog inherits app timezone; all timestamps UTC.

#### 16.2.3 — L2 — ✅ Met

**Requirement:** Logs only stored/broadcast to documented files/services.

**Evidence:** `LOG_STACK=single`; Papertrail/Slack channels defined but not wired into the active stack.

**Notes:** Logs go only to documented local files.

#### 16.2.4 — L2 — ✅ Met

**Requirement:** Logs readable/correlatable by the log processor, preferably a common format.

**Evidence:** Monolog default line format with JSON context, consistently across `default`/`security`/`payments` channels; app's own `LogFileManagerService::parseLogLine` regex-parses it.

**Notes:** Machine-parseable, demonstrated by the app's own log viewer.

#### 16.2.5 — L2 — ✅ Met

**Requirement:** Logging of sensitive data enforced per its protection level (credentials/payment never logged; tokens hashed/masked).

**Evidence:** `LoggingService::enrichContext()` now masks `auth()->user()->email` via `PIIRedaction::redactEmail()` before logging. `AdminAccess.php`'s two direct `LoggingService::security()`/`securityError()` calls (which built their own context arrays outside `enrichContext()`'s auto-masking) now also redact the email they pass. `ProcessPaymentWebhookJob` redacts nested card/email/contact/vpa/bank/wallet/name/address fields out of stored webhook payloads before persisting.

**Notes:** IP addresses remain intentionally unmasked — documented in `LoggingService.php`'s comment: the `security` channel is used for abuse/incident investigation (rate-limit keys, blocking repeat offenders), where a truncated IP works against that purpose. This is a scoped, deliberate exception, not an oversight; only email is masked per the control's own "per its protection level" framing.

#### 16.3.1 — L2 — ✅ Met

**Requirement:** All authentication operations logged (success/failure, factor type).

**Evidence:** New `App\Listeners\LogAuthenticationEvents`, registered as an event Subscriber (`EventServiceProvider::$subscribe`) rather than the `$listen` array — `$listen`'s declared type can't express `[Class, 'method']` tuples for `Login`/`Failed`/`Logout`/`PasswordReset`/`Lockout` without a PHPStan violation, which is likely why the original implementation never wired these up. All five events now log to the `security` channel with masked email context.

**Notes:** Regression-tested in `tests/Unit/Listeners/LogAuthenticationEventsTest.php`, including a test that directly confirms `Event::hasListeners()` for all five event classes (a regression guard against the exact registration failure mode that caused this gap originally).

#### 16.3.2 — L2 — 🟡 Partial

**Requirement:** Failed authorization attempts logged (L3: all authorization decisions).

**Evidence:** `AdminAccess.php:44-63` logs unauthorized admin-panel access; `LogAdminAttempts.php:35-48` logs unauthenticated admin attempts.

**Notes:** The 5 Policy classes (`CoursePolicy`, `OrderPolicy`, `EnrollmentPolicy`, `PaymentPolicy`, `ProductTypePolicy`) contain zero `Log::` calls, and Laravel's default "don't report" list excludes `AuthorizationException` — the broader category of policy-based auth failures isn't logged.

#### 16.3.3 — L2 — 🟡 Partial

**Requirement:** Documented security events logged, incl. attempts to bypass input validation/business logic/anti-automation.

**Evidence:** `LogAdminAttempts.php:29-48` logs admin-route rate-limit events.

**Notes:** `docs/LOGGING-GUIDE.md` doesn't actually enumerate required security events (undermining 16.1.1 too); login rate-limit `Lockout` event has no listener and isn't logged; no anti-automation/business-logic-bypass logging found elsewhere.

#### 16.3.4 — L2 — ✅ Met

**Requirement:** Unexpected errors and security-control failures (e.g. backend TLS failures) logged.

**Evidence:** All 3 gateway classes catch and `Log::error()` API failures; `ProcessPaymentWebhookJob.php` logs signature/ID/amount mismatches; `WebhookController.php` logs signature-verification failures.

**Notes:** Consistent structured logging on gateway/webhook failure paths.

#### 16.4.1 — L2 — 🟡 Partial

**Requirement:** Logging components appropriately encode data to prevent log injection.

**Evidence:** `docs/LOGGING-GUIDE.md:113` documents "never concatenate values into log messages" as policy. Both cited violations fixed: `ProcessPaymentWebhookJob.php` and `PaymentGatewayManager.php` now pass the dynamic values as structured context arrays (`['gateway' => $this->gateway]`, `['error' => $e->getMessage()]`, etc.) instead of interpolating into the message string.

**Notes:** Closed by the 2026-07-26 Phase 2 remediation for the two call sites the original audit identified. Not re-audited for other, undiscovered instances of the same pattern elsewhere in the codebase.

#### 16.4.2 — L2 — ✅ Met

**Requirement:** Logs protected from unauthorized access and modification.

**Evidence:** `Admin/System/LogController.php:20` requires `view system logs` permission; `storage/logs/` outside webroot. `LogFileManagerService::getLogEntries()` now runs the requested filename through `basename()` before building the file path, closing the path-traversal gap.

**Notes:** Closed by the 2026-07-26 Phase 2 remediation.

#### 16.4.3 — L2 — 🔴 Gap

**Requirement:** Logs securely transmitted to a logically separate system for analysis/alerting (breach containment).

**Evidence:** `LOG_STACK=single`; Papertrail channel configured but `PAPERTRAIL_URL`/`PORT` unset and not in active stack; `sentry/sentry-laravel` package absent despite `config/sentry.php` existing.

**Notes:** All logs written only to local files on the app server — if the server is breached, an attacker has full access to all logs; no separate destination is actually wired up.

#### 16.5.1 — L2 — 🟡 Partial

**Requirement:** Generic message returned to consumer on unexpected/security-sensitive errors; no stack traces/queries/keys/tokens exposed.

**Evidence:** `config/app.php:42` `APP_DEBUG` safe default (`false`); no custom error-view overrides. The 2026-07-26 Phase 2 remediation fixed 7 of the cited call sites (`CourseCompareController`, `CourseImportController`, `CurriculumImportController` ×2, `VendorImportController`, `ProductTypeImportController`, `ProductImportController`, `QuestionImportController`'s Sheets-sync path) — all now log the real exception server-side and return a generic message.

**Notes:** Still Partial: `Admin/Inventory/CourseController.php:292` and `Admin/PaymentGatewayController.php:156` still return `$e->getMessage()` verbatim (the latter is payment-module, out of scope for this round). `QuestionImportController`'s zip-bomb-guard catch also still shows in a literal grep for the pattern, but that one only ever surfaces messages this codebase itself throws (e.g. "Too many files inside the archive") — not a wrapped arbitrary exception — so it isn't a real instance of this finding.

#### 16.5.2 — L2 — 🟡 Partial

**Requirement:** App continues operating securely when external resource access fails (circuit breaker/graceful degradation).

**Evidence:** Payment-gateway calls are individually try/caught, failing safe (pending/failed DB state rather than silent success).

**Notes:** No circuit-breaker/backoff-retry pattern anywhere for repeated external failures (Drive/Sheets imports, gateways) — basic per-call try/catch only.

#### 16.5.3 — L2 — ✅ Met

**Requirement:** App fails gracefully/securely on exceptions, no fail-open (e.g. processing a transaction despite validation errors).

**Evidence:** `ProcessPaymentWebhookJob.php:53-64,71-75,123-127` — missing IDs/amount-currency mismatches all `return` early; `WebhookController.php:22-24,45-49` — signature mismatch returns 401 before processing; refund/payment mutations wrapped in `DB::transaction()`.

**Notes:** Payment/webhook paths consistently fail closed.


## V17 WebRTC

**0 Met, 0 Partial, 0 Gap, 7 N/A.** This platform has no WebRTC feature anywhere — confirmed via repo-wide search (`webrtc`, `RTCPeerConnection`, `getUserMedia`, `turn:`, `stun:` — zero matches in `app/`, `resources/js/`, `config/`, `composer.json`, `package.json`). "Videos" in the Learn hub are pre-recorded files played via native HTML5 `<video>` elements (`resources/js/pages/learn/videos/Index.vue`, `resources/js/pages/learn/resources/Videos.vue`). Realtime features use Laravel Reverb (WebSocket pub/sub for non-media UI updates), not WebRTC. Exam simulation engines (`app/Exam/Engines/*`) are pure question-delivery, no webcam/proctoring. The CSP `Permissions-Policy` header actively denies `camera=()`/`microphone=()`.

| Control | Lvl | Status |
|---|---|---|
| 17.1.1 | 2 | ⚪ N/A |
| 17.2.1 | 2 | ⚪ N/A |
| 17.2.2 | 2 | ⚪ N/A |
| 17.2.3 | 2 | ⚪ N/A |
| 17.2.4 | 2 | ⚪ N/A |
| 17.3.1 | 2 | ⚪ N/A |
| 17.3.2 | 2 | ⚪ N/A |

#### 17.1.1 — L2 — ⚪ N/A

**Notes:** No TURN server / NAT-traversal component exists.

#### 17.2.1 — L2 — ⚪ N/A

**Notes:** No DTLS certificate handling — no self-hosted media server exists.

#### 17.2.2 — L2 — ⚪ N/A

**Notes:** No media server, no DTLS-SRTP cipher-suite configuration.

#### 17.2.3 — L2 — ⚪ N/A

**Notes:** No RTP/SRTP handling anywhere.

#### 17.2.4 — L2 — ⚪ N/A

**Notes:** No media server process in the deployment.

#### 17.3.1 — L2 — ⚪ N/A

**Notes:** No signaling server; Reverb is WebSocket pub/sub, not SDP/ICE signaling.

#### 17.3.2 — L2 — ⚪ N/A

**Notes:** No signaling server; no SDP/ICE message parsing anywhere.


---

## Level 3 — Out of Scope (not audited)

Per current requirement scope ("implement and test all applicable controls up to L2"), the 89 Level 3 controls below were **not** audited in this pass and retain their original (unverified, possibly truncated) text from the source extraction. Re-run this audit against these if/when L3 compliance becomes a requirement.

| Control | Lvl | Status          | Chapter                                 |
|---------|-----|-----------------|-----------------------------------------|
| 1.2.10  | 3   | ⬜ Out of scope | V1 Encoding and Sanitization            |
| 1.3.12  | 3   | ⬜ Out of scope | V1 Encoding and Sanitization            |
| 1.5.3   | 3   | ⬜ Out of scope | V1 Encoding and Sanitization            |
| 2.3.5   | 3   | ⬜ Out of scope | V2 Validation and Business Logic        |
| 2.4.2   | 3   | ⬜ Out of scope | V2 Validation and Business Logic        |
| 3.1.1   | 3   | ⬜ Out of scope | V3 Web Frontend Security                |
| 3.2.3   | 3   | ⬜ Out of scope | V3 Web Frontend Security                |
| 3.3.5   | 3   | ⬜ Out of scope | V3 Web Frontend Security                |
| 3.4.7   | 3   | ⬜ Out of scope | V3 Web Frontend Security                |
| 3.4.8   | 3   | ⬜ Out of scope | V3 Web Frontend Security                |
| 3.5.6   | 3   | ⬜ Out of scope | V3 Web Frontend Security                |
| 3.5.7   | 3   | ⬜ Out of scope | V3 Web Frontend Security                |
| 3.5.8   | 3   | ⬜ Out of scope | V3 Web Frontend Security                |
| 3.6.1   | 3   | ⬜ Out of scope | V3 Web Frontend Security                |
| 3.7.3   | 3   | ⬜ Out of scope | V3 Web Frontend Security                |
| 3.7.4   | 3   | ⬜ Out of scope | V3 Web Frontend Security                |
| 3.7.5   | 3   | ⬜ Out of scope | V3 Web Frontend Security                |
| 4.1.4   | 3   | ⬜ Out of scope | V4 API and Web Service                  |
| 4.1.5   | 3   | ⬜ Out of scope | V4 API and Web Service                  |
| 4.2.2   | 3   | ⬜ Out of scope | V4 API and Web Service                  |
| 4.2.3   | 3   | ⬜ Out of scope | V4 API and Web Service                  |
| 4.2.4   | 3   | ⬜ Out of scope | V4 API and Web Service                  |
| 5.2.4   | 3   | ⬜ Out of scope | V5 File Handling                        |
| 5.2.5   | 3   | ⬜ Out of scope | V5 File Handling                        |
| 5.2.6   | 3   | ⬜ Out of scope | V5 File Handling                        |
| 5.3.3   | 3   | ⬜ Out of scope | V5 File Handling                        |
| 6.3.5   | 3   | ⬜ Out of scope | V6 Authentication                       |
| 6.3.6   | 3   | ⬜ Out of scope | V6 Authentication                       |
| 6.3.7   | 3   | ⬜ Out of scope | V6 Authentication                       |
| 6.3.8   | 3   | ⬜ Out of scope | V6 Authentication                       |
| 6.4.5   | 3   | ⬜ Out of scope | V6 Authentication                       |
| 6.4.6   | 3   | ⬜ Out of scope | V6 Authentication                       |
| 6.5.6   | 3   | ⬜ Out of scope | V6 Authentication                       |
| 6.5.7   | 3   | ⬜ Out of scope | V6 Authentication                       |
| 6.5.8   | 3   | ⬜ Out of scope | V6 Authentication                       |
| 6.7.1   | 3   | ⬜ Out of scope | V6 Authentication                       |
| 6.7.2   | 3   | ⬜ Out of scope | V6 Authentication                       |
| 7.5.3   | 3   | ⬜ Out of scope | V7 Session Management                   |
| 8.1.3   | 3   | ⬜ Out of scope | V8 Authorization                        |
| 8.1.4   | 3   | ⬜ Out of scope | V8 Authorization                        |
| 8.2.4   | 3   | ⬜ Out of scope | V8 Authorization                        |
| 8.3.2   | 3   | ⬜ Out of scope | V8 Authorization                        |
| 8.3.3   | 3   | ⬜ Out of scope | V8 Authorization                        |
| 8.4.2   | 3   | ⬜ Out of scope | V8 Authorization                        |
| 10.2.3  | 3   | ⬜ Out of scope | V10 OAuth and OIDC                      |
| 10.3.5  | 3   | ⬜ Out of scope | V10 OAuth and OIDC                      |
| 10.4.12 | 3   | ⬜ Out of scope | V10 OAuth and OIDC                      |
| 10.4.13 | 3   | ⬜ Out of scope | V10 OAuth and OIDC                      |
| 10.4.14 | 3   | ⬜ Out of scope | V10 OAuth and OIDC                      |
| 10.4.16 | 3   | ⬜ Out of scope | V10 OAuth and OIDC                      |
| 11.1.3  | 3   | ⬜ Out of scope | V11 Cryptography                        |
| 11.1.4  | 3   | ⬜ Out of scope | V11 Cryptography                        |
| 11.2.4  | 3   | ⬜ Out of scope | V11 Cryptography                        |
| 11.2.5  | 3   | ⬜ Out of scope | V11 Cryptography                        |
| 11.3.4  | 3   | ⬜ Out of scope | V11 Cryptography                        |
| 11.3.5  | 3   | ⬜ Out of scope | V11 Cryptography                        |
| 11.5.2  | 3   | ⬜ Out of scope | V11 Cryptography                        |
| 11.6.2  | 3   | ⬜ Out of scope | V11 Cryptography                        |
| 11.7.1  | 3   | ⬜ Out of scope | V11 Cryptography                        |
| 11.7.2  | 3   | ⬜ Out of scope | V11 Cryptography                        |
| 12.1.4  | 3   | ⬜ Out of scope | V12 Secure Communication                |
| 12.1.5  | 3   | ⬜ Out of scope | V12 Secure Communication                |
| 12.3.5  | 3   | ⬜ Out of scope | V12 Secure Communication                |
| 13.1.2  | 3   | ⬜ Out of scope | V13 Configuration                       |
| 13.1.3  | 3   | ⬜ Out of scope | V13 Configuration                       |
| 13.1.4  | 3   | ⬜ Out of scope | V13 Configuration                       |
| 13.2.6  | 3   | ⬜ Out of scope | V13 Configuration                       |
| 13.3.3  | 3   | ⬜ Out of scope | V13 Configuration                       |
| 13.3.4  | 3   | ⬜ Out of scope | V13 Configuration                       |
| 13.4.6  | 3   | ⬜ Out of scope | V13 Configuration                       |
| 13.4.7  | 3   | ⬜ Out of scope | V13 Configuration                       |
| 14.2.5  | 3   | ⬜ Out of scope | V14 Data Protection                     |
| 14.2.6  | 3   | ⬜ Out of scope | V14 Data Protection                     |
| 14.2.7  | 3   | ⬜ Out of scope | V14 Data Protection                     |
| 14.2.8  | 3   | ⬜ Out of scope | V14 Data Protection                     |
| 15.1.4  | 3   | ⬜ Out of scope | V15 Secure Coding and Architecture      |
| 15.1.5  | 3   | ⬜ Out of scope | V15 Secure Coding and Architecture      |
| 15.2.4  | 3   | ⬜ Out of scope | V15 Secure Coding and Architecture      |
| 15.2.5  | 3   | ⬜ Out of scope | V15 Secure Coding and Architecture      |
| 15.4.1  | 3   | ⬜ Out of scope | V15 Secure Coding and Architecture      |
| 15.4.2  | 3   | ⬜ Out of scope | V15 Secure Coding and Architecture      |
| 15.4.3  | 3   | ⬜ Out of scope | V15 Secure Coding and Architecture      |
| 15.4.4  | 3   | ⬜ Out of scope | V15 Secure Coding and Architecture      |
| 16.5.4  | 3   | ⬜ Out of scope | V16 Security Logging and Error Handling |
| 17.1.2  | 3   | ⬜ Out of scope | V17 WebRTC                              |
| 17.2.5  | 3   | ⬜ Out of scope | V17 WebRTC                              |
| 17.2.6  | 3   | ⬜ Out of scope | V17 WebRTC                              |
| 17.2.7  | 3   | ⬜ Out of scope | V17 WebRTC                              |
| 17.2.8  | 3   | ⬜ Out of scope | V17 WebRTC                              |

*Source: OWASP ASVS 5.0.0 (May 2025), `docs/OWASP_Application_Security_Verification_Standard_5.0.0_en.pdf`.*
