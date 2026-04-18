# Test Plan — zziippee

## Overview

PHP/Pest feature tests and Laravel Dusk browser tests for the application.

---

## ✅ Completed Tests

### Auth

| File | Tests |
|------|-------|
| `tests/Feature/Auth/AuthenticationTest.php` | Login screen renders; valid credentials log in; invalid password rejected; users can logout |
| `tests/Feature/Auth/RegistrationTest.php` | Registration screen renders; valid data creates user |
| `tests/Feature/Auth/PasswordResetTest.php` | Reset link screen renders; reset link email sent; password can be reset |
| `tests/Feature/Auth/PasswordConfirmationTest.php` | Confirmation screen renders; password confirmed correctly; invalid password rejected |
| `tests/Feature/Auth/EmailVerificationTest.php` | Verification prompt rendered; email can be verified; invalid signature blocked |
| `tests/Feature/Auth/PasswordPolicyTest.php` | Password policy rules enforced |
| `tests/Feature/Auth/SocialAuthTest.php` | Google redirect works; invalid provider → 404; callback error → login with flash; existing google_id user logged in |

### Admin

| File | Tests |
|------|-------|
| `tests/Feature/Admin/AdminDashboardTest.php` | Admin dashboard access and metrics |
| `tests/Feature/Admin/UserManagementTest.php` | User listing, search, create, update, disable, delete |
| `tests/Feature/Admin/ProductTest.php` | Product CRUD, validation (dates, prices, access_type), status toggle, delete guard on enrollments |
| `tests/Feature/Admin/ProductTypeTest.php` | ProductType CRUD, name uniqueness, status toggle, delete guard, JSON API, product count |
| `tests/Feature/Admin/OrderTest.php` | Order listing, filters, status update, stats (revenue, avg value) |
| `tests/Feature/Admin/EnrollmentTest.php` | Enrollment listing, filters, status update, revoke, reactivate, expire, stats |
| `tests/Feature/Admin/RefundTest.php` | Refund listing, gateway/date filters, eligible payments, refund history |
| `tests/Feature/Admin/PaymentGatewayTest.php` | Gateway settings update, credential encryption, preserve-on-blank, webhook info per gateway |
| `tests/Feature/Admin/SecurityAndPermissionsTest.php` | Permission checks and role access |
| `tests/Feature/Admin/SystemLogsTest.php` | System log access and display |
| `tests/Feature/Admin/ExamSettingTest.php` | Exam settings management |
| `tests/Feature/Admin/QuestionTypeTest.php` | Question type CRUD |
| `tests/Feature/Admin/QuestionLevelTest.php` | Question level CRUD |
| `tests/Feature/Admin/BloomLevelTest.php` | Bloom level CRUD |
| `tests/Feature/Admin/DifficultyLevelTest.php` | Difficulty level CRUD |
| `tests/Feature/Admin/ExamTypeTest.php` | Exam type CRUD |
| `tests/Feature/Admin/PBQCreationTest.php` | PBQ creation via admin builder |
| `tests/Feature/Admin/PBQValidationTest.php` | PBQ validation rules |
| `tests/Feature/Admin/PBQAttemptTest.php` | PBQ attempt recording |
| `tests/Feature/Admin/PBQScoringTest.php` | PBQ scoring logic |
| `tests/Feature/Admin/PBQAvailabilityTest.php` | PBQ availability/publish states |
| `tests/Feature/Admin/Catalog/CourseTest.php` | Course CRUD, slug, status |
| `tests/Feature/Admin/Catalog/CourseLevelTest.php` | Course level management |
| `tests/Feature/Admin/Catalog/DomainTest.php` | Domain management |
| `tests/Feature/Admin/Catalog/TopicTest.php` | Topic management |

### Storefront

| File | Tests |
|------|-------|
| `tests/Feature/Storefront/CertificationsIndexTest.php` | Guest redirect; 200 with products/vendors props; active_prices included; user_enrollment populated for enrolled, null for non-enrolled; inactive products excluded; only active vendors |
| `tests/Feature/Storefront/CheckoutTest.php` | Guest redirect; 200 for available product; productIds/selectedPriceId/allPrices/items props; price_id param selects price; fallback to first active price; enrolled user redirected to library; inactive/coming_soon/closed product returns 404 |
| `tests/Feature/Storefront/ProductShowTest.php` | Authenticated user views active product; nested course and course.vendor; enrolled user has userEnrollment prop; non-enrolled null; inactive returns 404 |
| `tests/Feature/Storefront/OrderEnrollmentTest.php` | Unauthenticated returns 401; free enrollment returns success/free/order; enrollment record status active; order record status paid total 0; missing product_price_ids returns 422; inactive product returns 422 |
| `tests/Feature/Storefront/OrderStatusTest.php` | Order owner 200; non-owner 403; guest redirected; order prop with items.product and payment loaded |

### Other Feature Tests

| File | Tests |
|------|-------|
| `tests/Feature/CatalogRoutesTest.php` | Public catalog index reachable; show renders active product; 404 for inactive; named route registered |
| `tests/Feature/DashboardTest.php` | Guest redirected to login; authenticated user can view dashboard |
| `tests/Feature/WebhookTest.php` | Razorpay: valid sig dispatches job, invalid sig 401, duplicate event skipped, missing sig 401. Stripe: same set + empty body handled |
| `tests/Feature/AuditLoggingTest.php` | Audit log creation and retrieval |
| `tests/Feature/AbilityTest.php` | User ability system |
| `tests/Feature/PrivacyConsentTest.php` | GDPR consent flow |
| `tests/Feature/Settings/ProfileUpdateTest.php` | Profile name/email update |
| `tests/Feature/Settings/PasswordUpdateTest.php` | Password change with old password confirmation |

### Unit Tests

| File | Tests |
|------|-------|
| `tests/Unit/UserTest.php` | User model behaviour |
| `tests/Unit/UserAbilityServiceTest.php` | Ability service logic |
| `tests/Unit/PrivacySettingTest.php` | Privacy settings model |
| `tests/Unit/DataAnonymizationServiceTest.php` | Anonymisation service |
| `tests/Unit/BaseModelTest.php` | Base model traits |
| `tests/Unit/Services/PrivacyConsentServiceTest.php` | Consent service |
| `tests/Unit/Services/PBQComponentServiceTest.php` | PBQ component service |
| `tests/Unit/Services/LogFileManagerServiceTest.php` | Log manager service |
| `tests/Unit/Services/PbqTextInputValidatorTest.php` | PBQ text input validator |

### Browser (Dusk)

| File | Tests |
|------|-------|
| `tests/Browser/UserManagementTest.php` | Admin panel user management flow |
| `tests/Browser/CatalogManagementTest.php` | Admin panel catalog management (vendors, courses, course levels) |

---

## ⚠️ Broken / Stale Tests — Action Required

| File | Problem | Action |
|------|---------|--------|
| `tests/Feature/Admin/PBQResultsController.php` | File named `PBQResultsController.php` instead of `PBQResultsControllerTest.php` — Pest will not discover it | **✅ Already fixed** - Renamed to `PBQResultsControllerTest.php` |
| `tests/Browser/AssessmentFlowTest.php` | **Entirely stale.** References routes `assessments.index`, `assessments.results`, path `/diagnostics`, UI text "Start Free Assessment", "SecureStart" — none of which exist in the current app | **✅ Already fixed** - Deleted; replaced with `StorefrontEnrollmentTest.php` |
| `tests/Browser/SampleDuskTest.php` | Duplicate of homepage smoke test; no real assertions | **✅ Already fixed** - Deleted |
| `tests/Browser/MasterDataTest.php` | Unverified — must be run against current app to assess validity | Audit when running Dusk suite |

---

## 🔲 TODO — Missing Tests

These are **not yet written** and represent the current test coverage gap.

### Priority 1: Browser (Dusk) — Storefront

#### `tests/Browser/StorefrontEnrollmentTest.php` (NEW)
Replaces the stale `AssessmentFlowTest.php`.

- [ ] Unauthenticated user visiting `/certifications` is redirected to login
- [ ] Authenticated non-enrolled user sees indigo "View & Enroll" button on certifications card
- [ ] Authenticated enrolled user sees green "Start Learning" button on their enrolled course card
- [ ] Clicking "View & Enroll" navigates to the product detail page
- [ ] Clicking "Start Learning" navigates to the learn hub
- [ ] Enrolled user navigating to `/checkout/{product}` is redirected to library
- [ ] User can complete a free enrollment from the checkout page and is shown order status

---

## Test Coverage Summary

| Module | Status | Files |
|--------|--------|-------|
| Auth (email + OAuth) | ✅ Complete | 7 files |
| Admin: Orders | ✅ Complete (fix import) | `OrderTest.php` |
| Admin: Enrollments | ✅ Complete (fix import) | `EnrollmentTest.php` |
| Admin: Refunds | ✅ Complete | `RefundTest.php` |
| Admin: Products | ✅ Complete | `ProductTest.php` |
| Admin: Product Types | ✅ Complete | `ProductTypeTest.php` |
| Admin: Payment Gateways | ✅ Complete | `PaymentGatewayTest.php` |
| Admin: Users | ✅ Complete | `UserManagementTest.php` |
| Admin: PBQ | ✅ Complete | 5 files |
| Admin: Catalog | ✅ Complete | 4 files |
| Admin: Master Data | ✅ Complete | 5 files |
| Public Catalog | ✅ Complete | `CatalogRoutesTest.php` |
| Dashboard | ✅ Complete | `DashboardTest.php` |
| Webhooks | ✅ Complete | `WebhookTest.php` |
| Privacy / Audit | ✅ Complete | 2 files |
| Settings | ✅ Complete | 2 files |
| Unit | ✅ Complete | 9 files |
| Browser: Admin | ✅ Complete | 2 files |
| Browser: Storefront | ✅ Complete | `StorefrontEnrollmentTest.php` |
| Storefront: Certifications Index | ✅ Complete | `CertificationsIndexTest.php` |
| Storefront: Checkout | ✅ Complete | `CheckoutTest.php` |
| Storefront: Product Show | ✅ Complete | `ProductShowTest.php` |
| Storefront: Order / Enrollment API | ✅ Complete | `OrderEnrollmentTest.php` |
| Storefront: Order Status | ✅ Complete | `OrderStatusTest.php` |

---

## ✅ Fixes Applied

1. **Added missing import to `OrderTest.php` and `EnrollmentTest.php`:**
   ```php
   use App\Http\Middleware\CheckUserActive;
   ```

2. **Renamed `PBQResultsController.php` → `PBQResultsControllerTest.php`** so Pest discovers it.

3. **Deleted `Browser/AssessmentFlowTest.php`** — replaced with `StorefrontEnrollmentTest.php`.

4. **Deleted `Browser/SampleDuskTest.php`** — superseded by other browser tests.

5. **Created `tests/Browser/StorefrontEnrollmentTest.php`** — new Dusk tests for storefront enrollment flow.
