# Cryptographic Inventory & Key Management

This document fulfills ASVS 5.0 controls **V11.1.1** and **V11.1.2**.

## 1. Key Management Policy (V11.1.1)

### Lifecycle Stages
1. **Generation**: All keys must be generated using cryptographically secure pseudorandom number generators (CSPRNG). E.g., `php artisan key:generate`.
2. **Storage**: Keys are never stored in source control. They are injected via environment variables at runtime (`.env` in dev, Laravel Cloud Secrets in production).
3. **Usage**: Keys are only loaded into memory when required and never logged.
4. **Rotation**: Secrets are rotated annually, or immediately if suspected of compromise.
5. **Destruction**: Old keys are overwritten in the secret manager and permanently purged from backups after 90 days.

### Access Controls
- **Production Secrets**: Accessible only to the DevOps lead and automated CI/CD pipelines.
- **Developer Secrets**: Local `.env` files only; developers do not have access to production keys.

---

## 2. Cryptographic Asset Inventory (V11.1.2)

| Asset Name | Algorithm | Key Size | Storage Location | Data Protected | Rotation Cadence |
|------------|-----------|----------|------------------|----------------|------------------|
| `APP_KEY` | AES-256-GCM | 256-bit | `.env` / Env Vars | Session cookies, `EncryptedCast` DB columns, MFA secrets | Annual / On-Compromise |
| `APP_PREVIOUS_KEYS` | AES-256-CBC | 256-bit | `.env` / Env Vars | Legacy encrypted DB columns | Retired (read-only) |
| Password Hashes | Argon2id | 256-bit | Database (`users` table) | User authentication | N/A (User rotated) |
| Stripe Secret Key | N/A (API Key) | > 128-bit | `.env` / Env Vars | Payment Gateway Access | Annual |
| Razorpay Key Secret| N/A (API Key)| > 128-bit | `.env` / Env Vars | Payment Gateway Access | Annual |
| Google OAuth Secret| N/A (API Key)| > 128-bit | `.env` / Env Vars | Google Login | Annual |
| Laravel Passport/Sanctum Tokens | SHA-256 | 256-bit | Database (`personal_access_tokens`) | API Access | Expiry-based |

*Note: TLS certificates and cipher suites are managed by the Laravel Cloud platform layer.*
