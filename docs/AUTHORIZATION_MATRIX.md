# Authorization Matrix

This document fulfills ASVS 5.0 controls **V8.1.1** and **V8.1.2**.

## Core Principle: Default Deny

All access to data and functionality within the application is **DENIED by default**. Access is only granted when explicitly authorized by a Policy, Gate, or Role-based middleware.

If a user's role or permission cannot be determined, or if an endpoint is missing authorization checks, the system fails closed (HTTP 403 Forbidden or HTTP 401 Unauthorized).

## Roles

1. **Guest**: Unauthenticated user.
2. **Student**: Authenticated user with standard access.
3. **Admin (Super Admin)**: Authenticated user with elevated permissions and `access admin panel` ability.

## Matrix

| Data Type / Domain | Guest | Student | Admin | Notes |
|--------------------|-------|---------|-------|-------|
| **Public Products**| Read  | Read    | R/W/D | Read only if `is_active=true` |
| **Internal Product Data** | None | None | Read/Write | Only admin-panel routes can create/update products at all; no product endpoint currently differentiates *which fields* a viewer sees by role (see Known Gaps) |
| **Courses & Content** | None | Read | R/W/D | Students can only read content for which they have an active `Enrollment` |
| **Orders/Payments**| None  | Read (Own) | Read (All) | Students can only view orders where `user_id == auth()->id()` |
| **User Profiles (PII)** | None | Read/Write (Own) | Read/Write (All) | Password changes require current password |
| **System Logs**    | None  | None    | Read  | Accessible only via `/admin/system/logs` |
| **Settings**       | None  | None    | R/W   | Global platform settings |
| **Assessments**    | None  | Read/Write (Own) | Read (All) | Students create/update their own attempt records |

## Known Gaps

- **Field-level (BOPLA) access control (ASVS V8.2.3) is not implemented.** `BaseModel::$hidden` (`password`, `remember_token`, `two_factor_secret`, `two_factor_recovery_codes`) strips the same fields for *every* consumer — there's no mechanism today for "admin sees field X, student doesn't" on a per-field basis. Any endpoint that needs that distinction currently has to build it ad hoc (e.g. via a dedicated Resource class) rather than relying on a shared pattern.
