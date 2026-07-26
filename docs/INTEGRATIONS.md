# External Integrations

This document outlines the security architecture for external integrations, fulfilling ASVS 5.0 Chapter 13 requirements.

## 1. Payment Gateways (Stripe & Razorpay)

The application integrates with Stripe and Razorpay for payment processing.

### API Key Configurations
- **Storage**: All API keys, secrets, and webhook tokens are stored in `.env` and loaded into Laravel's `config/services.php` at runtime.
- **Exposure**: Server-to-server API keys (e.g., Stripe Secret Key, Razorpay Key Secret) are **never** exposed to the frontend or version control.
- **Client Keys**: Only publishable/public keys are passed to the frontend Vue application.

### Webhook Security
Webhooks from payment providers must be authenticated to prevent spoofing.
- **HMAC Validation**: All incoming webhooks must contain a cryptographic signature in the headers.
- **Implementation**: We use standard signature validation (e.g., Stripe's `Webhook::constructEvent`, Razorpay's `Utility::verifyWebhookSignature`).
- **Idempotency**: Webhook handlers process events idempotently to prevent replay attacks causing duplicate side effects (like double-crediting an order).

## 2. Token Storage Policies

- **Provider Tokens**: Third-party access tokens (e.g., OAuth tokens from Google, GitHub) are stored securely in the database.
- **Encryption**: If a token grants highly sensitive access, it must be encrypted at rest using Laravel's `Crypt` facade or `EncryptedCast`.
- **Validation**: When connecting to an external service, we use explicit TLS connections with strict certificate validation. We **do not** disable TLS verification (`CURLOPT_SSL_VERIFYPEER = false` is prohibited).

## 3. Webhook Egress

If the application sends webhooks to external customers:
- We sign the payload using HMAC-SHA256.
- The webhook delivery payload includes a timestamp and a signature header.
- TLS is mandated for all destination URLs.

## References

- [Stripe Webhook Security](https://stripe.com/docs/webhooks/signatures)
- [Razorpay Webhook Validation](https://razorpay.com/docs/webhooks/validate-test/)
