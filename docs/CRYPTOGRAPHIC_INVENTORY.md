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
| `APP_KEY` | AES-256-GCM (env-overridable via `APP_CIPHER`, default `aes-256-gcm`) | 256-bit | `.env` / Env Vars | Session cookies, `EncryptedCast` DB columns, MFA secrets | Annual / On-Compromise |
| `APP_PREVIOUS_KEYS` | Laravel's built-in key-rotation mechanism (`config/app.php:104`) | 256-bit | `.env` / Env Vars | Decrypting data written under a prior `APP_KEY`/cipher during rotation | Not currently populated — no data has been encrypted under a prior key yet; available for the eventual AES-256-CBC → GCM migration (see V11.2.2) |
| Password Hashes | Bcrypt, cost 12 (`.env.example` `BCRYPT_ROUNDS=12`; Laravel's default hash driver — no `HASH_DRIVER` override configured) | N/A (adaptive work factor, not a fixed key size) | Database (`users` table) | User authentication | N/A (user-rotated) |
| Stripe Secret Key | N/A (API Key) | > 128-bit | `.env` / Env Vars | Payment Gateway Access | Annual |
| Razorpay Key Secret| N/A (API Key)| > 128-bit | `.env` / Env Vars | Payment Gateway Access | Annual |
| Google OAuth Secret| N/A (API Key)| > 128-bit | `.env` / Env Vars | Google Login | Annual |
| Sanctum Personal Access Tokens | SHA-256 | 256-bit | Database (`personal_access_tokens`) | Mobile API Access | Expiry-based (no Passport in use — Sanctum only) |

*Note: TLS certificates and cipher suites are managed by the Laravel Cloud platform layer.*
