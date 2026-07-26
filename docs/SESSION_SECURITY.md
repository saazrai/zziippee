# Session Management Policy

This document fulfills ASVS 5.0 controls **V7.1.1** and **V7.1.2**.

## 1. Session Lifetimes & Timeouts (V7.1.1)

The application implements a two-tier session timeout strategy:

- **Idle Timeout**: 120 minutes. If a user is inactive for 2 hours, their session cookie expires.
- **Absolute Timeout**: 12 hours (720 minutes). Regardless of activity, the user's session is forcibly terminated 12 hours after initial authentication.

### NIST 800-63B Deviations
NIST 800-63B recommends a 15-30 minute idle timeout and a 12-hour absolute timeout for AAL2 (Authenticator Assurance Level 2). Our idle timeout is longer (120 minutes) as an explicitly accepted business risk. Because the platform involves long-form study sessions where users may read a single page or take an untimed assessment without interacting with the server for extended periods, a 15-minute timeout would severely degrade the user experience. 

## 2. Concurrent Session Policy (V7.1.2)

- **Current State**: The application currently **does not limit** the number of concurrent active sessions a user can have.
- **Justification**: Users frequently study across multiple devices (e.g., watching a course on a laptop while doing PBQs on an iPad). Restricting to a single concurrent session causes disruptive logouts when switching contexts.
- **Mitigation & Future Plans**: Users can actively monitor and manually revoke active sessions from their account settings. Future iterations will cap maximum concurrent sessions (e.g., 5 devices) rather than restricting to 1, maintaining UX while capping risk.

## 3. Session Revocation Events

A user's session(s) are immediately invalidated upon the following events:
- User clicks "Log Out" (invalidates current session only).
- User changes their password (invalidates **all** other active sessions).
- User email address is changed.
- Administrator suspends or deletes the user's account (invalidates **all** active sessions instantly).
