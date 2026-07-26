# TLS Platform Delegation

This document addresses ASVS 5.0 Chapter 12 controls that are delegated to the underlying hosting platform (Laravel Cloud) rather than implemented in the application source code.

## Delegated Controls

The following controls cannot be verified via the source code in this repository:

- **V12.1.1**: Only latest recommended TLS versions enabled (1.2/1.3 preferred).
- **V12.1.2**: Only recommended cipher suites enabled, strongest preferred.
- **V12.2.2**: External-facing services use publicly trusted TLS certs.

HSTS is enforced at the application layer regardless of edge configuration — see `app/Http/Middleware/SecurityHeaders.php` — as defense-in-depth; this isn't itself a delegated control.

## Platform Responsibility (Laravel Cloud)

Our application is hosted on Laravel Cloud. The platform handles:
1. **TLS Termination**: All incoming traffic hits the Laravel Cloud load balancers, which terminate the TLS connection before forwarding traffic to the application containers.
2. **Certificate Provisioning**: Certificates are automatically provisioned and rotated via Let's Encrypt.
3. **Cipher Suites**: The load balancers are configured by Laravel Cloud to use modern, secure cipher suites (typically scoring an A+ on SSL Labs).

## Verification Plan

Because these configurations are abstracted away by the PaaS, they must be verified via external scanning tools rather than code review.

**Requirement**: A quarterly scan using [SSL Labs Server Test](https://www.ssllabs.com/ssltest/) or an equivalent tool must be performed against `zziippee.com` to ensure the platform continues to meet ASVS V12 requirements.

**Last Scan Result**: *Pending deployment to production environment.*
