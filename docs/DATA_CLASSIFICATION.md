# Data Classification Policy

This document fulfills ASVS 5.0 controls **V14.1.1** and **V14.1.2**.

## 1. Data Classification Levels

All data handled by the application is classified into one of the following levels:

1. **Authentication Data (Highest Sensitivity)**
   - Passwords, OAuth tokens, API keys, MFA secrets, active Session IDs.
2. **Financial Data (High Sensitivity)**
   - Payment intent IDs, order history, internal product supplier costs. (Note: Raw PCI data like credit card numbers are NEVER stored or processed by our servers).
3. **Personally Identifiable Information / PII (High Sensitivity)**
   - User email addresses, IP addresses, names, location data.
4. **Content & Operational Data (Medium Sensitivity)**
   - User assessment scores, course progress, proprietary quiz content, system logs.
5. **Public Data (Low Sensitivity)**
   - Course catalogs, public product descriptions, vendor marketing materials.

## 2. Protection Requirements by Level

### Authentication Data
- **Storage**: Must be hashed (bcrypt/Argon2) if verifiable (passwords), or encrypted at rest (AES-256-GCM) if reversible (OAuth tokens, 2FA secrets).
- **In Transit**: TLS 1.2+ required.
- **Logging**: Never logged. Secrets must be masked or redacted.
- **Retention**: Deleted immediately upon user account deletion or token revocation.

### Financial Data
- **Storage**: Stored in cleartext but protected by strict role-based access control (RBAC).
- **In Transit**: TLS 1.2+ required.
- **Logging**: Logged with transaction IDs for auditability, but never exposing full provider tokens.
- **Retention**: Retained for 7 years for tax/compliance purposes, then anonymized.

### PII (Personally Identifiable Information)
- **Storage**: Stored in cleartext but protected by strict RBAC.
- **In Transit**: TLS 1.2+ required.
- **Logging**: Must be redacted (e.g., `s***@g***.com`) in all application logs (except dedicated security/audit logs where IP/User ID are necessary).
- **Retention**: Hard deleted or permanently anonymized upon user account deletion.

### Content & Operational Data
- **Storage**: Standard database storage.
- **In Transit**: TLS 1.2+ required.
- **Logging**: Standard logging permitted.
- **Retention**: Retained indefinitely to maintain historical analytics, unless specifically requested for deletion.

### Public Data
- **Storage**: Standard database storage, often cached globally.
- **In Transit**: TLS 1.2+ required.
- **Logging**: Standard logging.
- **Retention**: Indefinite.

## 3. Data Disposal

When a user requests account deletion, the system performs a hard delete of their `users` row. Thanks to cascading foreign keys, all associated PII, Authentication Data, and Content/Operational Data are permanently destroyed. Any remaining records (like Orders) are anonymized to break the link to the individual.
