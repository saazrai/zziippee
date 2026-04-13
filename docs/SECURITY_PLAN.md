# Security Remediation Plan - Phase 2 (Updated)

## Context

This plan addresses vulnerabilities identified during the security audit. We have successfully completed the most critical items (Phase 1 and Critical Phase 2 failures). 

**Current Status**: 🔴 Critical risks are remediated. 🟡 Medium/Low risks remain.

---

## ✅ Completed Tasks

### 1. Fix IDOR in Order API (CRITICAL)
- **Status**: Fixed
- **Action**: Added ownership verification in `OrderController::show`.

### 2. Fix File Upload Logic Bug (MEDIUM)
- **Status**: Fixed
- **Action**: Defined `$extension` in `VendorController@store` and `@update` to prevent crashes.

### 3. Rate Limiting on Order API (HIGH)
- **Status**: Fixed
- **Action**: Added `throttle:10,1` middleware to `api.orders.store` to prevent payment gateway abuse.

### 4. Enhance Security Headers (LOW)
- **Status**: Fixed
- **Action**: Added `X-Content-Type-Options`, `Referrer-Policy`, and `Permissions-Policy` to `ContentSecurityPolicy` middleware.

---

## ⏳ Pending Tasks

### 5. Deep Validation for PBQ JSON Import (MEDIUM)
**File**: `app/Http/Controllers/Admin/Catalog/PBQController.php`
**Issue**: Current validation only checks for top-level keys. Nested `components` and `scoring` are not validated.
**Fix**: Implement a recursive validator or JSON schema check to ensure the internal structure is valid.

### 6. Remove Redundant Search Escaping (MEDIUM)
**File**: `app/Http/Controllers/Admin/AdminOrderController.php`
**Issue**: Use of `addslashes()` corrupts searches and is unnecessary due to Eloquent's prepared statements.
**Fix**: Remove `addslashes` and use the raw search term.

### 7. Optimize PII Redaction Hashing (LOW)
**File**: `app/Helpers/PIIRedaction.php`
**Issue**: `Hash::make()` (Bcrypt) is too slow for log anonymization.
**Fix**: Replace with `hash('sha256', ...)` for better performance.

---

## Implementation Order

| Priority | Task | Estimated Time | Status |
|----------|------|----------------|--------|
| 🟡 Medium | 5. Deep PBQ Validation | 2-3 hours | ⏳ Pending |
| 🟡 Medium | 6. Clean up Search Escaping | 15 minutes | ⏳ Pending |
| 🟢 Low | 7. Optimize PII Hashing | 15 minutes | ⏳ Pending |

---

## Success Criteria

1. [x] Authenticated users cannot access orders they do not own.
2. [x] Admin logo uploads no longer cause 500 errors.
3. [x] API order creation is rate-limited.
4. [x] Browser security headers are strictly enforced.
5. [ ] PBQ imports are rejected if the internal JSON structure is invalid.
6. [ ] Admin order search works correctly for strings with special characters.
7. [ ] PII redaction operates with minimal CPU overhead.
