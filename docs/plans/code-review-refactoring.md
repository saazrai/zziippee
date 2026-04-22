# Code Review & Refactoring Implementation Plan (v2.0)

## 🛠 Implementation Standards

To ensure consistency and maintainability, all refactoring must adhere to these standards:

### 1. Dependency Injection (DI)
- **No Static Helpers:** Avoid creating `static` methods in services. 
- **Constructor Injection:** All services must be injected via the controller constructor.
- **Interface-Based:** Depend on interfaces for external integrations (e.g., `PaymentGatewayInterface`).

### 2. Naming Conventions
- **Services:** Must end with the suffix `Service` (e.g., `PrivacyConsentService`).
- **Enums:** PascalCase for names and cases (e.g., `EnrollmentStatus::Active`).
- **Action Verbs:** Standardize on `updateStatus()`, `revoke()`, and `markAsExpired()`.

---

## 🏗 Architectural Refactoring Domains

### Domain 1: Type Safety & Validation
*Goal: Eliminate magic strings and centralize input validation.*

**1.1 Implement Explicit Enum Classes**
Replace magic strings with PHP 8.1 Enums.
- **Target Enums:** 
    - `app/Enums/EnrollmentStatus.php` (Active, Completed, Revoked, Expired, Suspended)
    - `app/Enums/PaymentStatus.php` (Captured, Authorized, Completed, Failed)
    - `app/Enums/PaymentGateway.php` (Razorpay, Stripe, Paypal)
    - `app/Enums/OrderStatus.php` (Pending, Processing, Shipped, Delivered, Cancelled)

**1.2 Transition to Form Request Validation**
Move inline `$request->validate()` calls to dedicated `FormRequest` classes to shrink controllers.
- **Priority Requests:** `StoreCourseRequest`, `UpdateEnrollmentRequest`, `CreatePaymentRequest`.
- **Requirement:** Add strict sanitization for descriptions and format checks for image URLs.

---

### Domain 2: Security & Authorization
*Goal: Move from ad-hoc permission checks to a centralized authorization layer.*

**2.1 Implement Authorization Policies**
Extract logic from controllers into Laravel Policy classes to ensure granular, reusable permission checks.
- **Target Policies:** `EnrollmentPolicy`, `CoursePolicy`, `PaymentPolicy`.
- **Pattern:** Use `$this->authorize('update', $course)` instead of manual role checks.

**2.2 API Versioning Strategy**
Prevent breaking changes for frontend/mobile consumers by introducing versioned routing.
- **Action:** Route names follow `api.*` convention without version prefix since all API consumers are controlled by this team.

---

### Domain 3: Architectural Decoupling
*Goal: Move business logic out of controllers and into testable units.*

**3.1 Service Layer Extraction**
Extract complex logic into stateless services:
- `FilterBuilderService`: Centralize complex search/filter logic (replacing duplicate query patterns).
- `FileUploadService`: Handle logo uploads and deletions (eliminating duplication in `VendorController`).
- `PBQComponentService`: Simplify nested loop logic in `PBQAdminController::saveComponentPosition()`.
- `PrivacyConsentService`: Consolidate overlapping consent logic from the `User` model.
- `LogFileManagerService`: Isolate file system I/O from `LogController`.

**3.2 Event-Driven Side Effects**
Decouple primary actions from secondary effects (emails, notifications, logging) using Events/Listeners.
- **Target Events:**
    - `EnrollmentCreated` $\rightarrow$ trigger welcome email.
    - `PaymentConfirmed` $\rightarrow$ trigger access grant.
    - `RefundProcessed` $\rightarrow$ trigger revocation.

---

### Domain 4: Data & Performance
*Goal: Optimize database access and resource discovery.*

**4.1 Database Indexing Optimization**
Audit and implement indexes on columns used in `WHERE` and `JOIN` clauses.
- **Targets:** `status`, `created_at`, `user_id`, `course_id`, `vendor_id`.
- **Requirement:** Identify composite index opportunities for frequent multi-column filters.

**4.2 Dynamic Model Discovery**
Replace hard-coded model lists in `AuditController` with a configuration file (`config/audit.php`) or a `Auditable` trait for auto-discovery.

---

### Domain 5: API & UI Contracts
*Goal: Standardize how the system communicates with the frontend.*

**5.1 Response Consistency**
Establish a strict contract for return types to prevent frontend guessing.
- **Inertia (Web):** Standardize `Inertia::render()` with consistent prop naming.
- **JSON (API):** Standardize error/success envelopes: `['success' => bool, 'data' => ..., 'message' => string]`.

**5.2 Standardized Error Handling**
- **Web:** Unified session flash messages (`->with('error', '...')`).
- **API:** Unified JSON error responses with correct HTTP status codes.

**5.3 Observability Gap**
Implement structured logging and error tracking.
- **Action:** Transition from `Log::info()` to structured context arrays.
- **Integration:** Plan for Sentry/Honeybadger integration for real-time error monitoring.

---

## 🧪 Testing & Verification Strategy

**Mandatory Workflow for every refactor:**

1. **Golden Master Baseline:** Capture existing SQL output or JSON responses for the logic being changed.
2. **Isolated Unit Testing:** Write Pest/PHPUnit tests for the new Service or Enum in isolation.
3. **The Integration Swap:** Replace controller logic with service call and verify against the Golden Master.
4. **Full Regression:** Run the entire test suite to ensure zero side effects in dependent modules.

---

## 🚀 Phased Execution Roadmap

### Phase 1: Stability & Type Safety (Low Risk)
- [ ] Implement all identified Enums (Domain 1.1)
- [ ] Transition to Form Request classes (Domain 1.2)
- [ ] Standardize Response/Error contracts (Domain 5.1, 5.2)
- [ ] Standardize action naming verbs.

### Phase 2: Security & Infrastructure (Medium Risk)
- [ ] Implement Authorization Policies (Domain 2.1)
- [ ] Build `FilterBuilder` and `FileUpload` services (Domain 3.1)
- [ ] Implement API Versioning (Domain 2.2)
- [ ] Apply Database Indexes (Domain 4.1)

### Phase 3: Structural Decoupling (High Risk)
- [ ] Extract `PBQ`, `Privacy`, and `Log` services (Domain 3.1)
- [ ] Migrate side-effects to Event/Listener patterns (Domain 3.2)
- [ ] Refactor bloated controllers into the new service architecture.
- [ ] Implement structured observability/logging (Domain 5.3)

---

## 📉 Risk & Impact Matrix

| Priority | Item | Impact | Risk | Mitigation |
|----------|------|--------|------|------------|
| **Critical**| Authorization Policies | Security | High | Audit all existing `gate` checks before swap |
| **Critical**| Enum Integration | Stability | Low | Global search & replace with automated tests |
| **High**   | Service Extraction | Maint. | Medium | Golden Master tests for business logic |
| **High**   | Form Requests | Bloat | Low | Parallel validation checks during transition |
| **Medium** | DB Indexing | Perf. | Medium | Test on staging with production-sized dataset |
| **Medium** | Event Patterns | Testing | Medium | Unit tests for listeners in isolation |
| **Low**     | API Versioning | DX | Low | N/A — routes are unversioned |
