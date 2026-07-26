# TLS Platform Delegation

This document addresses ASVS 5.0 Chapter 12 controls that are delegated to the underlying hosting platform (Laravel Cloud) rather than implemented in the application source code.

## Delegated Controls

The following controls cannot be verified via the source code in this repository:

- **V12.1.1**: Use strong, modern cryptographic ciphers for all TLS connections.
- **V12.1.2**: Ensure that TLS certificates are valid, not expired, and issued by a trusted CA.
- **V12.2.2**: Ensure that the server prefers strong cipher suites and does not support weak ones.
- **V12.3.4**: Ensure that HSTS is enforced globally at the edge (though we also enforce it via application middleware as defense-in-depth).

## Platform Responsibility (Laravel Cloud)

Our application is hosted on Laravel Cloud. The platform handles:
1. **TLS Termination**: All incoming traffic hits the Laravel Cloud load balancers, which terminate the TLS connection before forwarding traffic to the application containers.
2. **Certificate Provisioning**: Certificates are automatically provisioned and rotated via Let's Encrypt.
3. **Cipher Suites**: The load balancers are configured by Laravel Cloud to use modern, secure cipher suites (typically scoring an A+ on SSL Labs).

## Verification Plan

Because these configurations are abstracted away by the PaaS, they must be verified via external scanning tools rather than code review.

**Requirement**: A quarterly scan using [SSL Labs Server Test](https://www.ssllabs.com/ssltest/) or an equivalent tool must be performed against `zziippee.com` to ensure the platform continues to meet ASVS V12 requirements.

**Last Scan Result**: *Pending deployment to production environment.*
