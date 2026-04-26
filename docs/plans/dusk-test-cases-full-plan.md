# Dusk Test Cases — Full Plan (All Areas)

> Generated: 2026-04-25
> Purpose: Comprehensive browser test coverage for the zziippee Laravel + Inertia + Vue 3 platform.
> Scope: All user-facing routes and admin flows not yet covered by Feature (Pest) tests.

---

## Consolidation Note

This document is the single source of truth after consolidating:

- `docs/plans/dusk-test-cases-full-plan.md`
- `docs/plans/dusk-test-cases-master-plan.md`

The master plan has been merged into this file and removed.

---

## Scope Summary

- Authentication and account flows
- Storefront and checkout flows
- Learn hub and study experience
- PBQ interactive flows
- Admin panel operations
- Security and compliance browser behaviors
- Cross-cutting UX/responsiveness checks

## Assumptions

- Existing browser coverage includes:
  - `tests/Browser/UserManagementTest.php`
  - `tests/Browser/CatalogManagementTest.php`
  - `tests/Browser/CatalogCISSPTest.php`
  - `tests/Browser/StorefrontEnrollmentTest.php`
- Feature/unit tests validate backend rules; Dusk focuses on end-to-end UI behavior.

## Priority Levels

- **P0**: Critical user journeys and revenue/security impact
- **P1**: High-value admin and learning workflows
- **P2**: Secondary UX, edge cases, and robustness checks

## Sequential Execution Todo (One Test at a Time)

Use this flow for every module (A, B, C, ...). Do not start the next test until the current one is green.

### Workflow Rules

- Pick one module (example: `A. AUTH FLOW`).
- Start with the first case only (example: `A1`).
- Write only that single test.
- Run only that single test.
- If it fails, fix and rerun until it passes.
- Move to `A2` only after `A1` is passing.
- Continue in order (`A3`, `A4`, ...) with the same gate.

### Command Pattern (Single-Test Execution)

```bash
php artisan dusk --filter=A1
php artisan dusk --filter=A2
```

If your test methods are named differently, use the exact method name in `--filter`.

### Master Execution Checklist (Tick As You Go)

Only tick a test after it is implemented and green.

#### A. AUTH FLOW
- [x] A1 — Guest sees login page with email/password form
- [x] A2 — Valid credentials log in and redirect to dashboard
- [x] A3 — Invalid password shows error, keeps email in field
- [x] A4 — "Forgot your password" link renders
- [x] A5 — Password reset email sent
- [x] A6 — User can register
- [x] A7 — Registration validation errors
- [x] A8 — Password confirmation screen renders
- [x] A9 — Invalid password rejected on confirm
- [x] A10 — Email verification prompt renders
- [x] A11 — User can verify email
- [x] A12 — Resend verification email
- [x] A13 — User can change password
- [x] A14 — User can delete their account
- [x] A15 — Google OAuth redirect works
- [x] A16 — Google OAuth callback with valid auth
- [x] A17 — Google OAuth callback with error
- [x] A18 — Logout works

#### B. PUBLIC CATALOG
- [x] B1 — Public catalog index renders
- [x] B2 — Active product shows in catalog
- [x] B3 — Inactive product returns 404
- [x] B4 — Product card links to detail
- [x] B5 — Only active vendors shown in catalog

#### C. STOREFRONT — CERTIFICATIONS
- [x] C1 — Guest redirected to login on `/certifications`
- [x] C2 — Authenticated user sees product cards
- [x] C3 — Product cards show active prices
- [x] C4 — "View & Enroll" button on non-enrolled product
- [x] C5 — "Start Learning" button on enrolled product
- [x] C6 — Clicking product card opens detail
- [x] C7 — Only active products shown
- [x] C8 — Vendor filter works

#### D. STOREFRONT — PRODUCT DETAIL
- [x] D1 — Product detail page renders
- [x] D2 — Enrolled user sees enrollment info
- [x] D3 — Non-enrolled user sees CTA
- [x] D4 — Course details expandable
- [x] D5 — Inactive product returns 404
- [x] D6 — Breadcrumb navigation works

#### E. CHECKOUT FLOW
- [x] E1 — Guest redirected to login on checkout
- [x] E2 — Checkout page renders with product info
- [x] E3 — Price selector changes selected price
- [x] E4 — Free product enrollment works
- [x] E5 — Enrolled user redirected to library
- [x] E6 — Inactive product returns 404 on checkout
- [x] E7 — Coming soon product returns 404

#### F. LEARNING HUB
- [ ] F1 — Learn hub index renders for enrolled user
- [ ] F2 — Unenrolled user blocked from learn
- [ ] F3 — Lessons page renders
- [ ] F4 — Domain breakdown renders
- [ ] F5 — Exams page renders
- [ ] F6 — Resources page renders
- [ ] F7 — Flashcards page renders
- [ ] F8 — Videos page renders
- [ ] F9 — Study notes index renders
- [ ] F10 — Study plan page renders
- [ ] F11 — Navigation between learn sub-pages works
- [ ] F12 — Back button returns to certifications

#### G. STUDY NOTES
- [ ] G1 — Study note show page renders
- [ ] G2 — Study note navigation between topics
- [ ] G3 — Study note table of contents works
- [ ] G4 — Study notes responsive layout

#### H. PBQ
- [ ] H1 — PBQ index page renders
- [ ] H2 — PBQ demo page renders
- [ ] H3 — PBQ assessment flow
- [ ] H4 — Submit PBQ answer
- [ ] H5 — PBQ attempt history visible

#### I. ADMIN — PRODUCTS
- [x] I1 — Product listing renders
- [x] I2 — Create product form renders
- [x] I3 — Create product success
- [x] I4 — Edit product form renders
- [x] I5 — Update product success
- [x] I6 — Toggle product status
- [x] I7 — Delete product guard (with enrollments)
- [x] I8 — Product validation errors
- [x] I9 — Product search works
- [x] I10 — Product filter by status

#### J. ADMIN — ORDERS
- [x] J1 — Order listing renders
- [x] J2 — Order detail renders
- [x] J3 — Order status update
- [x] J4 — Order search works
- [x] J5 — Order filter by status

#### K. ADMIN — ENROLLMENTS
- [x] K1 — Enrollment listing renders
- [x] K2 — Enrollment detail renders
- [x] K3 — Update enrollment status
- [x] K4 — Revoke enrollment
- [x] K5 — Reactivate enrollment
- [x] K6 — Filter by enrollment status

#### L. ADMIN — REFUNDS
- [ ] L1 — Refund listing renders
- [ ] L2 — Refund history renders
- [ ] L3 — Eligible payments filter

#### M. ADMIN — PAYMENT GATEWAY
- [ ] M1 — Payment gateway settings page renders
- [ ] M2 — Update gateway settings
- [ ] M3 — Webhook info displays

#### N. ADMIN — STUDY NOTES
- [x] N1 — Study notes index renders
- [x] N2 — Study notes create renders
- [x] N3 — Generate study notes flow
- [x] N4 — Study notes workspace renders
- [x] N5 — Edit study note renders
- [x] N6 — Show study note

#### O. ADMIN — PBQ BUILDER
- [ ] O1 — PBQ builder renders
- [ ] O2 — PBQ create flow
- [ ] O3 — PBQ edit flow
- [ ] O4 — PBQ duplicate
- [ ] O5 — PBQ delete

#### P. ADMIN — COURSE DIFFICULTY PROFILES
- [ ] P1 — Course difficulty profiles index renders
- [ ] P2 — Create course difficulty profile
- [ ] P3 — Edit course difficulty profile

#### Q. ADMIN — LEARNER PROGRESS
- [ ] Q1 — Learner progress index renders
- [ ] Q2 — Learner progress detail renders

#### R. ADMIN — USER TRACKING
- [ ] R1 — User tracking index renders
- [ ] R2 — User detail modal opens

#### S. ADMIN — VOUCHERS
- [ ] S1 — Voucher listing renders
- [ ] S2 — Create voucher
- [ ] S3 — Update voucher

#### T. ADMIN — SYSTEM / AUDITS
- [ ] T1 — Audit log listing renders
- [ ] T2 — Audit log detail renders
- [ ] T3 — System logs page renders

#### U. SETTINGS — PROFILE
- [ ] U1 — Profile page renders
- [ ] U2 — Update profile info
- [ ] U3 — Update fails with duplicate email
- [ ] U4 — Delete account requires password
- [ ] U5 — Delete account success
- [ ] U6 — Legacy `/profile` redirects

#### V. SETTINGS — APPEARANCE
- [ ] V1 — Appearance settings page renders
- [ ] V2 — Dark mode toggle works
- [ ] V3 — Light mode toggle works
- [ ] V4 — Theme preference persists

#### W. LEARN — COURSE FLOW
- [ ] W1 — Course home renders with modules
- [ ] W2 — Course exam page renders
- [ ] W3 — Course quiz page renders
- [ ] W4 — Course results page renders
- [ ] W5 — Course review page renders
- [ ] W6 — Initial assessment page renders

#### X. LEARN — STUDY NOTES ADMIN
- [ ] X1 — Study notes admin index
- [ ] X2 — Generate AI study notes
- [ ] X3 — Workspace block editing

#### Y. PRIVACY & COMPLIANCE
- [ ] Y1 — Privacy policy page renders
- [ ] Y2 — Terms of service page renders
- [ ] Y3 — Cookie policy page renders
- [ ] Y4 — Consent page renders for new user
- [ ] Y5 — User accepts consent and proceeds
- [ ] Y6 — User rejects consent (checkbox unchecked)
- [ ] Y7 — Cookie consent status page accessible
- [ ] Y8 — Update cookie preferences
- [ ] Y9 — Data export page renders
- [ ] Y10 — Account delete page accessible
- [x] Y11 — Guest accepts cookie banner

#### Z. PUBLIC — STATIC PAGES
- [ ] Z1 — Home page renders
- [ ] Z2 — About page renders
- [ ] Z3 — Privacy policy renders
- [ ] Z4 — Terms renders
- [ ] Z5 — Navigation links work
- [ ] Z6 — Footer links work
- [ ] Z7 — Mobile responsive nav (hamburger)

#### AA. LIBRARY
- [ ] AA1 — Library page renders
- [ ] AA2 — Course card navigates to learn
- [ ] AA3 — Empty library state
- [ ] AA4 — `/my-courses` redirects to `/dashboard`

#### BB. DASHBOARD
- [ ] BB1 — Dashboard renders for authenticated user
- [ ] BB2 — Guest redirected to login
- [ ] BB3 — Quick actions work

#### CC. ADMIN — LEARN CONTENT SETTINGS
- [ ] CC1 — Exam settings index renders
- [ ] CC2 — Create exam setting
- [ ] CC3 — Exam type listing renders
- [ ] CC4 — Create exam type
- [ ] CC5 — Question type listing renders
- [ ] CC6 — Create question type
- [ ] CC7 — Question level listing renders
- [ ] CC8 — Bloom level listing renders
- [ ] CC9 — Difficulty level listing renders
- [ ] CC10 — AI providers page renders

#### DD. TOOLS — RSA (DD1-*)
- [ ] DD1-1 — RSA page loads at `/tools/rsa` with title "RSA Encryption Lab" and all 5 panels visible
- [ ] DD1-2 — Key size buttons 1024 / 2048 / 3072 / 4096 all render
- [ ] DD1-3 — Default selected key size is 2048 (highlighted/active)
- [ ] DD1-4 — Selecting each key size highlights that button and de-selects previous
- [ ] DD1-5 — Generate Key Pair (1024-bit) → PEM keys appear and success toast fires
- [ ] DD1-6 — Generate Key Pair (2048-bit) → PEM keys appear and success toast fires
- [ ] DD1-7 — Generate Key Pair (3072-bit) → PEM keys appear and success toast fires
- [ ] DD1-8 — Generate Key Pair (4096-bit) → PEM keys appear and success toast fires
- [ ] DD1-9 — Generated public key textarea contains "BEGIN PUBLIC KEY" (X.509 PEM)
- [ ] DD1-10 — Generated private key textarea contains "BEGIN PRIVATE KEY" (PKCS8 PEM)
- [ ] DD1-11 — Success toast text is "RSA {n}-bit key pair generated and pre-filled."
- [ ] DD1-12 — Generated keys auto-fill all four panels (Sender pub key, Receiver priv key, Signer priv key, Verifier pub key)
- [ ] DD1-13 — Public key "Copy" button flashes "Copied!" and copies PEM text to clipboard
- [ ] DD1-14 — Public key "Download" button flashes "Downloaded!" and triggers `public_key.pem` download
- [ ] DD1-15 — "Use in Sender Panel" button fills sender public key field and flashes "Sent to Sender!"
- [ ] DD1-16 — "Use in Verifier Panel" button fills verifier public key field and flashes "Sent to Verifier!"
- [ ] DD1-17 — Private key "Copy" button flashes "Copied!" and copies PEM text to clipboard
- [ ] DD1-18 — Private key "Download" button flashes "Downloaded!" and triggers `private_key.pem` download
- [ ] DD1-19 — "Use in Receiver Panel" button fills receiver private key field and flashes "Sent to Receiver!"
- [ ] DD1-20 — "Use in Signer Panel" button fills signer private key field and flashes "Sent to Signer!"
- [ ] DD1-21 — Sender: OAEP (Recommended) padding mode button is selectable (activates highlight)
- [ ] DD1-22 — Sender: PKCS#1 v1.5 padding mode button is selectable (activates highlight)
- [ ] DD1-23 — Sender: character count label updates as user types in plaintext field
- [ ] DD1-24 — Sender: clicking Encrypt with empty plaintext shows inline error "Please enter a message to encrypt"
- [ ] DD1-25 — Sender: clicking Encrypt with empty public key shows inline error "Please paste the recipient's public key"
- [ ] DD1-26 — Sender: clicking Encrypt with invalid (non-PEM) public key shows PEM format error
- [ ] DD1-27 — Sender: Encrypt with OAEP → "Ciphertext (Base64)" output section appears with Base64 content
- [ ] DD1-28 — Sender: Encrypt with PKCS#1 v1.5 → "Ciphertext (Base64)" output section appears with Base64 content
- [ ] DD1-29 — Sender: Copy ciphertext button flashes "Copied!" and copies ciphertext to clipboard
- [ ] DD1-30 — Sender: "Send to Receiver" button auto-fills receiver ciphertext textarea and flashes "Sent to Receiver!"
- [ ] DD1-31 — Receiver: ciphertext field is filled and padding mode matches sender after "Send to Receiver"
- [ ] DD1-32 — Receiver: "Tamper Ciphertext" button is disabled when ciphertext textarea is empty
- [ ] DD1-33 — Receiver: "Tamper Ciphertext" button flips a character, shows red border on ciphertext field and tamper warning text
- [ ] DD1-34 — Receiver: OAEP and PKCS#1 v1.5 padding mode buttons both render and are selectable
- [ ] DD1-35 — Receiver: clicking Decrypt with empty ciphertext shows inline error "Please paste the ciphertext to decrypt"
- [ ] DD1-36 — Receiver: clicking Decrypt with empty private key shows inline error "Please paste your PEM private key"
- [ ] DD1-37 — Receiver: clicking Decrypt with invalid (non-PEM) private key shows PEM format error
- [ ] DD1-38 — Receiver: Decrypt correct ciphertext with matching key + OAEP → ✅ DECRYPTED badge (green border)
- [ ] DD1-39 — Receiver: Decrypt correct ciphertext with matching key + PKCS#1 v1.5 → ✅ DECRYPTED badge (green border)
- [ ] DD1-40 — Receiver: Decrypted plaintext textarea shows the original plaintext message
- [ ] DD1-41 — Receiver: Copy decrypted plaintext button flashes "Copied!" and copies plaintext
- [ ] DD1-42 — Receiver: Decrypt tampered ciphertext → ❌ DECRYPTION FAILED badge (red border)
- [ ] DD1-43 — Receiver: Decrypt with wrong padding mode (OAEP ciphertext + PKCS1 mode) → ❌ DECRYPTION FAILED
- [ ] DD1-44 — Receiver: Decrypt with a different (non-matching) key pair → ❌ DECRYPTION FAILED
- [ ] DD1-45 — Encrypt+Decrypt step visualizer card appears after a successful roundtrip
- [ ] DD1-46 — Step visualizer shows "Sender (Encrypting)" heading and numbered steps
- [ ] DD1-47 — Step visualizer shows "📡 Transmit Ciphertext" label between sender and receiver columns
- [ ] DD1-48 — Step visualizer shows "Receiver (Decrypting)" heading and numbered steps with green final step
- [ ] DD1-49 — Signer: PKCS#1 v1.5 (Standard) is the default selected padding mode
- [ ] DD1-50 — Signer: OAEP (Raw RSA) padding mode button is selectable (activates highlight)
- [ ] DD1-51 — Signer: character count label updates as user types in plaintext field
- [ ] DD1-52 — Signer: clicking Sign with empty plaintext shows inline error "Please enter a message to sign"
- [ ] DD1-53 — Signer: clicking Sign with empty private key shows inline error "Please paste your PEM private key"
- [ ] DD1-54 — Signer: clicking Sign with invalid (non-PEM) private key shows PEM format error
- [ ] DD1-55 — Signer: Sign with PKCS#1 v1.5 → "Signature (Base64)" output section appears with Base64 content
- [ ] DD1-56 — Signer: Sign with OAEP → "Signature (Base64)" output section appears with Base64 content
- [ ] DD1-57 — Signer: Copy signature button flashes "Copied!" and copies signature to clipboard
- [ ] DD1-58 — Signer: "Send to Verifier" button auto-fills verifier signature textarea and flashes "Sent to Verifier!"
- [ ] DD1-59 — Verifier: signature field is filled and padding mode matches signer after "Send to Verifier"
- [ ] DD1-60 — Verifier: "Tamper Signature" button is disabled when signature textarea is empty
- [ ] DD1-61 — Verifier: "Tamper Signature" button flips a character, shows red border on signature field and tamper warning text
- [ ] DD1-62 — Verifier: OAEP and PKCS#1 v1.5 padding mode buttons both render and are selectable
- [ ] DD1-63 — Verifier: clicking Verify with empty signature shows inline error "Please enter the signature to verify"
- [ ] DD1-64 — Verifier: clicking Verify with empty public key shows inline error "Please paste the sender's public key"
- [ ] DD1-65 — Verifier: clicking Verify with invalid (non-PEM) public key shows PEM format error
- [ ] DD1-66 — Verifier: Verify valid PKCS#1 v1.5 signature with matching key → ✅ VALID SIGNATURE badge (green border)
- [ ] DD1-67 — Verifier: Verify valid OAEP signature with matching key → ✅ VALID SIGNATURE badge (green border)
- [ ] DD1-68 — Verifier: Recovered plaintext textarea shows the original signed message
- [ ] DD1-69 — Verifier: Copy recovered plaintext button flashes "Copied!" and copies text
- [ ] DD1-70 — Verifier: Verify tampered signature → ❌ INVALID SIGNATURE badge (red border)
- [ ] DD1-71 — Verifier: Verify with wrong padding mode → ❌ INVALID SIGNATURE or inline error
- [ ] DD1-72 — Verifier: Verify with a different (non-matching) public key → ❌ INVALID SIGNATURE
- [ ] DD1-73 — Sign+Verify step visualizer card appears after a successful sign + verify roundtrip
- [ ] DD1-74 — Sign/Verify visualizer shows "Signer (Signing)" heading and numbered amber steps
- [ ] DD1-75 — Sign/Verify visualizer shows "Sign & Verify Signature" label between columns
- [ ] DD1-76 — Sign/Verify visualizer shows "Verifier (Verifying)" heading and numbered orange steps with green final step
- [ ] DD1-77 — Global success toast can be dismissed by clicking the ✕ button
- [ ] DD1-78 — Global error toast appears on network/server error and can be dismissed by clicking the ✕ button
- [ ] DD1-E2E-1 — Full encrypt→decrypt roundtrip with OAEP: plaintext in == plaintext out
- [ ] DD1-E2E-2 — Full encrypt→decrypt roundtrip with PKCS#1 v1.5: plaintext in == plaintext out
- [ ] DD1-E2E-3 — Full sign→verify roundtrip with PKCS#1 v1.5: signed text == recovered text
- [ ] DD1-E2E-4 — Full sign→verify roundtrip with OAEP: signed text == recovered text

#### DD. TOOLS — AES (DD2-*)
- [ ] DD2-1 — AES page loads with "AES Encryption Lab" heading
- [ ] DD2-2 — Both Encrypt and Decrypt panels visible
- [ ] DD2-3 — ECB security warning absent on load; appears when ECB selected; disappears when mode changed
- [ ] DD2-4 — Encrypt: CBC/GCM/CTR/ECB mode buttons all selectable; CTR/GCM auto-lock padding to NONE
- [ ] DD2-5 — Encrypt: PKCS7/NONE padding buttons; disabled for CTR and GCM
- [ ] DD2-6 — Encrypt: 128/192/256-bit key size buttons selectable
- [ ] DD2-7 — Encrypt: Generate key populates field; length matches selected key size and format
- [ ] DD2-8 — Encrypt: Key format dropdown (hex/base64/text) works
- [ ] DD2-9 — Encrypt: IV field visible for CBC/GCM/CTR; hidden for ECB; Generate + format dropdown work
- [ ] DD2-10 — Encrypt: base64/hex output format buttons selectable; character count updates
- [ ] DD2-11 — Encrypt: empty plaintext → error "Please enter a message."
- [ ] DD2-12 — Encrypt: empty key → error "Please enter or generate a key."
- [ ] DD2-13 — Encrypt: success shows Ciphertext output, Copy button, "Send to Decryptor" button, success toast
- [ ] DD2-14 — Send to Decryptor syncs ciphertext + all 9 params; success toast fires
- [ ] DD2-15 — Decrypt: Tamper button disabled when empty; flips byte, shows red border + warning block + error toast
- [ ] DD2-16 — Decrypt: base64/hex ciphertext format buttons selectable
- [ ] DD2-17 — Decrypt: all 4 modes, padding (disabled for CTR/GCM), key sizes selectable
- [ ] DD2-18 — Decrypt: key format selector (no Generate); IV hidden for ECB; IV format selector
- [ ] DD2-19 — Decrypt: plaintext/base64 output format selectable
- [ ] DD2-20 — Decrypt: empty ciphertext → error "Please enter ciphertext."
- [ ] DD2-21 — Decrypt: empty key → error "Please enter the decryption key."
- [ ] DD2-22 — Decrypt: success → ✅ DECRYPTED badge, plaintext matches original, Copy works, success toast
- [ ] DD2-23 — Decrypt: wrong key or tampered GCM ciphertext → ❌ DECRYPTION FAILED badge
- [ ] DD2-24 — Step visualizer hidden by default; appears after encrypt + decrypt with correct headings and transmit badge
- [ ] DD2-25 — Global success/error toasts dismissable with ✕
- [ ] DD2-E2E-1 — CBC+PKCS7+128-bit roundtrip: encrypt → Send → decrypt → plaintext matches
- [ ] DD2-E2E-2 — GCM+NONE+128-bit roundtrip: encrypt → Send → decrypt → plaintext matches
- [ ] DD2-E2E-3 — CTR+NONE+256-bit roundtrip: encrypt → Send → decrypt → plaintext matches
- [ ] DD2-E2E-4 — ECB+PKCS7 roundtrip: encrypt → Send → decrypt → plaintext matches
- [ ] DD2-E2E-5 — hex output format roundtrip: encrypt (hex) → Send → decrypt → plaintext matches

#### DD. TOOLS — AES legacy smoke (superseded)
- [x] DD2 — AES smoke: encrypt+panel sync (legacy, superseded by DD2-* above)

#### DD. TOOLS — Bcrypt (DD3-*)
- [ ] DD3-1 — Bcrypt page loads at `/tools/bcrypt` with "BCrypt Tools" heading and all 3 panels visible
- [ ] DD3-2 — Password input renders in Generate Hash panel
- [ ] DD3-3 — Cost factor control renders with default value (10); +/- adjustment buttons present
- [ ] DD3-4 — Cost + button increments cost factor up to maximum 15; button disabled at 15
- [ ] DD3-5 — Cost - button decrements cost factor down to minimum 4; button disabled at 4
- [ ] DD3-6 — Visual progress bar updates as cost factor changes
- [ ] DD3-7 — Cost description text updates to reflect strength (e.g., "Low / Medium / High")
- [ ] DD3-8 — "Generate Hash" button disabled when password field is empty
- [ ] DD3-9 — "Generate Hash" button enabled when password is entered
- [ ] DD3-10 — Clicking "Generate Hash" produces a hash in the output field
- [ ] DD3-11 — Generated hash starts with "$2y$" (BCrypt format identifier)
- [ ] DD3-12 — Generated hash contains the selected cost factor (e.g., "$2y$10$")
- [ ] DD3-13 — Copy hash button flashes "Copied!" and copies hash to clipboard
- [ ] DD3-14 — Hash Anatomy section is hidden before first hash generation
- [ ] DD3-15 — Hash Anatomy section appears after first hash generation
- [ ] DD3-16 — Hash Anatomy: Version field shows "$2y$"
- [ ] DD3-17 — Hash Anatomy: Cost field shows the currently selected cost value
- [ ] DD3-18 — Hash Anatomy: Salt field shows a 22-character base64-encoded string
- [ ] DD3-19 — Hash Anatomy: Hash field shows a 31-character hash string
- [ ] DD3-20 — Verify Hash panel: hash input and password input both render
- [ ] DD3-21 — Verify Hash: "Verify" button disabled when hash field is empty
- [ ] DD3-22 — Verify Hash: "Verify" button disabled when password field is empty
- [ ] DD3-23 — Verify Hash: "Verify" button enabled when both hash and password fields are filled
- [ ] DD3-24 — Verify Hash: correct password → ✓ Match badge displayed
- [ ] DD3-25 — Verify Hash: wrong password → ✗ No Match badge displayed
- [ ] DD3-26 — Verify Hash: result shows masked hash (truncated + asterisks)
- [ ] DD3-27 — Cost factor 4 generates a valid hash that verifies correctly
- [ ] DD3-28 — Cost factor 15 generates a valid hash that verifies correctly
- [ ] DD3-E2E-1 — Full roundtrip (default cost): generate → copy hash → paste → verify → ✓ Match
- [ ] DD3-E2E-2 — Wrong password roundtrip: generate hash → verify with wrong password → ✗ No Match
- [ ] DD3-E2E-3 — Cost 4 roundtrip: generate → verify → ✓ Match
- [ ] DD3-E2E-4 — Cost 12 roundtrip: generate → verify → ✓ Match

#### DD. TOOLS — HMAC (DD4-*)
- [ ] DD4-1 — HMAC page loads at `/tools/hmac` with correct heading and all panels visible
- [ ] DD4-2 — Key Generator: 16/32/64 byte buttons all render
- [ ] DD4-3 — Key Generator: selecting 16 bytes highlights that button
- [ ] DD4-4 — Key Generator: selecting 32 bytes highlights that button
- [ ] DD4-5 — Key Generator: selecting 64 bytes highlights that button
- [ ] DD4-6 — Key Generator: clicking Generate produces a hex key in the hex output area
- [ ] DD4-7 — Key Generator: clicking Generate produces a base64 key in the base64 output area
- [ ] DD4-8 — Key Generator: 16-byte → hex key is 32 chars; 32-byte → 64 chars; 64-byte → 128 chars
- [ ] DD4-9 — Key Generator: Copy hex key button flashes "Copied!" and copies key
- [ ] DD4-10 — Key Generator: Copy base64 key button flashes "Copied!" and copies key
- [ ] DD4-11 — Key Generator: Download hex key button triggers file download
- [ ] DD4-12 — Key Generator: Download base64 key button triggers file download
- [ ] DD4-13 — Key Generator: "Use in Sender" button fills sender key textarea and shows success flash
- [ ] DD4-14 — Key Generator: "Use in Receiver" button fills receiver key textarea and shows success flash
- [ ] DD4-15 — Sender: message textarea renders
- [ ] DD4-16 — Sender: character counter shows "0 / 10,000" initially and increments as user types
- [ ] DD4-17 — Sender: key hex textarea renders
- [ ] DD4-18 — Sender: SHA256/SHA1/SHA512 algorithm buttons all render
- [ ] DD4-19 — Sender: SHA256 selected by default (highlighted/active)
- [ ] DD4-20 — Sender: clicking SHA1 highlights SHA1 and de-selects SHA256
- [ ] DD4-21 — Sender: clicking SHA512 highlights SHA512
- [ ] DD4-22 — Sender: Submit disabled when message is empty
- [ ] DD4-23 — Sender: Submit disabled when key is empty
- [ ] DD4-24 — Sender: HMAC hex output area renders after successful compute
- [ ] DD4-25 — Sender: HMAC base64 output area renders after successful compute
- [ ] DD4-26 — Sender: Copy HMAC hex button flashes "Copied!"
- [ ] DD4-27 — Sender: Download HMAC hex button triggers download
- [ ] DD4-28 — Sender: "Send to Receiver" fills receiver message + received HMAC textarea + success toast
- [ ] DD4-29 — Sender: non-hex key input → inline hex validation error shown
- [ ] DD4-30 — Receiver: message textarea renders
- [ ] DD4-31 — Receiver: "Tamper Message" button renders
- [ ] DD4-32 — Receiver: "Tamper Message" flips first character case (uppercase ↔ lowercase)
- [ ] DD4-33 — Receiver: tamper warning text appears after tamper
- [ ] DD4-34 — Receiver: received HMAC textarea renders
- [ ] DD4-35 — Receiver: key textarea renders
- [ ] DD4-36 — Receiver: SHA256/SHA1/SHA512 algorithm buttons render
- [ ] DD4-37 — Receiver: "Verify HMAC" disabled when message is empty
- [ ] DD4-38 — Receiver: "Verify HMAC" disabled when HMAC is empty
- [ ] DD4-39 — Receiver: "Verify HMAC" disabled when key is empty
- [ ] DD4-40 — Receiver: valid HMAC → ✅ VALID HMAC badge displayed
- [ ] DD4-41 — Receiver: tampered message → ❌ INVALID HMAC badge displayed
- [ ] DD4-42 — Receiver: HMAC comparison section shows received HMAC value
- [ ] DD4-43 — Receiver: HMAC comparison section shows computed HMAC value
- [ ] DD4-44 — Receiver: comparison indicator shows ✓ (green) for match, ✗ (red) for mismatch
- [ ] DD4-45 — Receiver: Copy received HMAC button flashes "Copied!"
- [ ] DD4-46 — Receiver: Copy computed HMAC button flashes "Copied!"
- [ ] DD4-47 — Step visualization hidden before any operation
- [ ] DD4-48 — Step visualization appears after sender produces result
- [ ] DD4-E2E-1 — SHA256 roundtrip: generate 32-byte key → compute → Send → Verify → ✅ VALID HMAC
- [ ] DD4-E2E-2 — SHA512 roundtrip → ✅ VALID HMAC
- [ ] DD4-E2E-3 — SHA1 roundtrip → ✅ VALID HMAC
- [ ] DD4-E2E-4 — Tamper attack: valid HMAC sent → Tamper Message → Verify → ❌ INVALID HMAC

#### DD. TOOLS — JWT (DD5-*)
- [ ] DD5-1 — JWT page loads at `/tools/jwt` with heading and two tabs (JWT Encoder / JWT Decoder) visible
- [ ] DD5-2 — JWT Encoder tab is active by default
- [ ] DD5-3 — Clicking "JWT Decoder" tab switches to decoder view
- [ ] DD5-4 — All 13 algorithm buttons render: HS256, HS384, HS512, RS256, RS384, RS512, ES256, ES384, ES512, PS256, PS384, PS512, EdDSA-Ed25519
- [ ] DD5-5 — HS256 highlighted as default selected algorithm
- [ ] DD5-6 — Selecting HS384 highlights HS384 and de-selects HS256
- [ ] DD5-7 — HS256/HS384/HS512 modes show a "Secret" text input field and "Random" button
- [ ] DD5-8 — "Random" button fills secret field with a random value
- [ ] DD5-9 — RS256/RS384/RS512 modes show a private key textarea and "Generate Key Pair" button
- [ ] DD5-10 — ES256/ES384/ES512 modes show a private key textarea and "Generate Key Pair" button
- [ ] DD5-11 — PS256/PS384/PS512 modes show a private key textarea and "Generate Key Pair" button
- [ ] DD5-12 — EdDSA-Ed25519 mode shows a private key textarea and "Generate Key Pair" button
- [ ] DD5-13 — "Generate Key Pair" (RS256) fills private key textarea with PEM content
- [ ] DD5-14 — Header JSON editor renders with default `{"alg":"...", "typ":"JWT"}` content
- [ ] DD5-15 — "Reset" on header restores default header JSON
- [ ] DD5-16 — Payload JSON editor renders with example claims pre-filled on mount
- [ ] DD5-17 — "Reset" on payload restores default payload JSON
- [ ] DD5-18 — "Sign & Encode JWT" with HS256 + secret → token output appears
- [ ] DD5-19 — Generated token displayed in three color-coded parts (rose=header, violet=payload, sky=signature)
- [ ] DD5-20 — Copy token button flashes "Copied!" and copies the full token string
- [ ] DD5-21 — "Send to Decoder" fills decoder token textarea and switches to Decoder tab
- [ ] DD5-22 — Generation steps section appears after signing
- [ ] DD5-23 — Validation: invalid JSON in header → inline error shown, encode blocked
- [ ] DD5-24 — Validation: invalid JSON in payload → inline error shown, encode blocked
- [ ] DD5-25 — RS256 encode: Generate Key Pair → Sign → token rendered (3 parts)
- [ ] DD5-26 — ES256 encode: Generate Key Pair → Sign → token rendered
- [ ] DD5-27 — Decoder: "Example" button loads a pre-built HS256 JWT into token textarea
- [ ] DD5-28 — Decoder: pasting a JWT auto-decodes after debounce (no button press needed)
- [ ] DD5-29 — Decoder: color legend (rose=header, violet=payload, sky=signature) visible
- [ ] DD5-30 — Decoder: algorithm selector renders (same 13 options)
- [ ] DD5-31 — Decoder: header panel "JSON" sub-tab shows raw decoded header JSON
- [ ] DD5-32 — Decoder: header panel "Claims Breakdown" sub-tab shows key-value table
- [ ] DD5-33 — Decoder: payload panel "JSON" sub-tab shows raw decoded payload JSON
- [ ] DD5-34 — Decoder: payload panel "Claims Breakdown" shows key-value table
- [ ] DD5-35 — Decoder: date claims (iat/exp/nbf) show human-readable dates in Claims Breakdown
- [ ] DD5-36 — Decoder: valid exp shows "Valid" badge; expired exp shows "Expired" badge
- [ ] DD5-37 — Decoder: signature verification — HS* shows "Secret" input field
- [ ] DD5-38 — Decoder: signature verification — RS*/ES* shows public key textarea
- [ ] DD5-39 — Decoder: "Verify" + correct HS256 secret → "VALID SIGNATURE" status badge
- [ ] DD5-40 — Decoder: "Verify" + wrong secret → "INVALID SIGNATURE" status badge
- [ ] DD5-41 — Decoder: verification steps collapsible section appears after verify
- [ ] DD5-42 — Decoder: "Clear" button resets token textarea and clears decoded panels
- [ ] DD5-E2E-1 — HS256 encode → Send to Decoder → auto-decode → verify with same secret → VALID
- [ ] DD5-E2E-2 — HS256 encode → Send to Decoder → verify with wrong secret → INVALID
- [ ] DD5-E2E-3 — RS256: Generate Key Pair → encode → Send to Decoder → header+payload decoded
- [ ] DD5-E2E-4 — Example token → Claims Breakdown → standard fields (sub/iat/exp) all visible

#### DD. TOOLS — PGP (DD6-*)
- [ ] DD6-1 — PGP page loads at `/tools/pgp` with heading and all panels visible
- [ ] DD6-2 — Key Generation: name input renders
- [ ] DD6-3 — Key Generation: email input renders
- [ ] DD6-4 — Key Generation: passphrase input renders
- [ ] DD6-5 — Key Generation: RSA algorithm button renders and is selected by default
- [ ] DD6-6 — Key Generation: 2048/4096 key size buttons render
- [ ] DD6-7 — Key Generation: 2048 selected by default (highlighted)
- [ ] DD6-8 — Key Generation: selecting 4096 highlights 4096
- [ ] DD6-9 — Key Generation: "Generate Key Pair" disabled when name/email/passphrase fields are empty
- [ ] DD6-10 — Key Generation: "Generate Key Pair" enabled when all required fields filled
- [ ] DD6-11 — Key Generation: "Reset" button clears form inputs and output keys
- [ ] DD6-12 — Generate → public key textarea shows "-----BEGIN PGP PUBLIC KEY BLOCK-----"
- [ ] DD6-13 — Generate → private key textarea shows "-----BEGIN PGP PRIVATE KEY BLOCK-----"
- [ ] DD6-14 — Key Generation: success toast fires after key generation
- [ ] DD6-15 — "Never share your private key" warning visible near private key output
- [ ] DD6-16 — Public key: Copy button flashes "Copied!" and copies armored key
- [ ] DD6-17 — Public key: Download button triggers `.asc` file download
- [ ] DD6-18 — Public key: "Use in Sender" fills sender recipient public key textarea
- [ ] DD6-19 — Private key: Copy button flashes "Copied!" and copies armored key
- [ ] DD6-20 — Private key: Download button triggers `.asc` file download
- [ ] DD6-21 — Private key: "Use in Receiver" fills receiver private key textarea
- [ ] DD6-22 — Sender panel: file input renders (click to select file)
- [ ] DD6-23 — Sender panel: file name and size shown after file selected
- [ ] DD6-24 — Sender panel: recipient public key textarea renders
- [ ] DD6-25 — Sender panel: "Also sign" checkbox renders (unchecked by default)
- [ ] DD6-26 — Sender panel: "Encrypt File" disabled without a file selected
- [ ] DD6-27 — Sender panel: "Encrypt File" disabled without public key entered
- [ ] DD6-28 — Sender panel: validation error shown when file missing on submit
- [ ] DD6-29 — Sender panel: validation error shown when public key missing on submit
- [ ] DD6-30 — Sender panel: Encrypt success → encrypted file download button appears
- [ ] DD6-31 — Sender panel: internal encryption steps list renders after success
- [ ] DD6-32 — Receiver panel: .pgp file input renders
- [ ] DD6-33 — Receiver panel: private key textarea renders
- [ ] DD6-34 — Receiver panel: passphrase input renders
- [ ] DD6-35 — Receiver panel: "Verify signature" checkbox renders
- [ ] DD6-36 — Receiver panel: "Decrypt File" disabled without file + private key
- [ ] DD6-37 — Receiver panel: validation error shown when file missing
- [ ] DD6-38 — Receiver panel: validation error shown when private key missing
- [ ] DD6-39 — Receiver panel: Decrypt success → ✅ badge rendered
- [ ] DD6-40 — Receiver panel: Decrypt with wrong key/passphrase → ❌ badge rendered
- [ ] DD6-41 — Receiver panel: "Download Decrypted File" button appears after success
- [ ] DD6-42 — Receiver panel: signature verification result shown when "Verify signature" checked
- [ ] DD6-E2E-1 — 2048-bit: generate keys → Use in Sender + Receiver → Encrypt → Decrypt → ✅
- [ ] DD6-E2E-2 — 4096-bit: same E2E flow → ✅
- [ ] DD6-E2E-3 — Wrong passphrase: generate → encrypt → decrypt with wrong passphrase → ❌

#### DD. TOOLS — Digital Signature (DD7-*)
- [ ] DD7-1 — Digital Signature page loads at `/tools/digital-signature` with "Digital Signature Lab" heading
- [ ] DD7-2 — Key size buttons 1024/2048/3072/4096 all render (violet-themed)
- [ ] DD7-3 — 2048 highlighted as default selected key size
- [ ] DD7-4 — Selecting each key size highlights it and de-selects the previous
- [ ] DD7-5 — Generate Key Pair (1024) → success toast "1024-bit key pair generated and pre-filled."
- [ ] DD7-6 — Generate Key Pair (2048) → success toast "2048-bit key pair generated and pre-filled."
- [ ] DD7-7 — Generate Key Pair (3072) → success toast "3072-bit key pair generated and pre-filled."
- [ ] DD7-8 — Generate Key Pair (4096) → success toast "4096-bit key pair generated and pre-filled."
- [ ] DD7-9 — Generated keys auto-fill sender private key textarea + receiver public key textarea
- [ ] DD7-10 — "Use in Receiver Panel" button fills receiver public key textarea and shows flash
- [ ] DD7-11 — "Use in Sender Panel" button fills sender private key textarea and shows flash
- [ ] DD7-12 — Sender: message textarea renders
- [ ] DD7-13 — Sender: character count shows "0 / 10,000" initially and increments on input
- [ ] DD7-14 — Sender: private key textarea renders
- [ ] DD7-15 — Sender: SHA256/SHA384/SHA512 algorithm buttons render
- [ ] DD7-16 — Sender: SHA256 highlighted as default
- [ ] DD7-17 — Sender: clicking SHA384 highlights SHA384
- [ ] DD7-18 — Sender: clicking SHA512 highlights SHA512
- [ ] DD7-19 — Sender: "Sign Message" disabled when message field is empty
- [ ] DD7-20 — Sender: "Sign Message" disabled when private key field is empty
- [ ] DD7-21 — Sender: inline validation error when submit attempted with empty fields
- [ ] DD7-22 — Sender: Message Hash output section renders after successful sign
- [ ] DD7-23 — Sender: Digital Signature Base64 output section renders after successful sign
- [ ] DD7-24 — Sender: Copy Message Hash button flashes "Copied!"
- [ ] DD7-25 — Sender: Copy Digital Signature button flashes "Copied!"
- [ ] DD7-26 — Sender: "Send to Receiver" fills receiver message + signature textarea + shows success flash
- [ ] DD7-27 — Receiver: message textarea renders (pre-filled after "Send to Receiver")
- [ ] DD7-28 — Receiver: "Tamper Message" button renders
- [ ] DD7-29 — Receiver: "Tamper Message" flips case of first alphabetic character
- [ ] DD7-30 — Receiver: tamper warning banner visible after tamper action
- [ ] DD7-31 — Receiver: Signature Base64 textarea renders (pre-filled)
- [ ] DD7-32 — Receiver: Public key textarea renders (pre-filled)
- [ ] DD7-33 — Receiver: SHA256/SHA384/SHA512 algorithm buttons render
- [ ] DD7-34 — Receiver: "Verify Signature" disabled with empty fields
- [ ] DD7-35 — Receiver: inline validation error when verifying with missing fields
- [ ] DD7-36 — Receiver: valid signature → ✅ VALID SIGNATURE badge (green border)
- [ ] DD7-37 — Receiver: tampered message → ❌ INVALID SIGNATURE badge (red border)
- [ ] DD7-38 — Receiver: Hash Comparison — received message hash shown
- [ ] DD7-39 — Receiver: Hash Comparison — decrypted signature hash shown
- [ ] DD7-40 — Receiver: Hash Comparison — match indicator (✓ green for match, ✗ red for mismatch)
- [ ] DD7-41 — Receiver: Copy received hash button flashes "Copied!"
- [ ] DD7-42 — Receiver: Copy decrypted signature hash button flashes "Copied!"
- [ ] DD7-43 — Step Visualizer hidden before any sign/verify operation
- [ ] DD7-44 — Step Visualizer appears after sign or verify operation
- [ ] DD7-45 — Step Visualizer: "Sender (Signing)" heading with blue-themed numbered steps
- [ ] DD7-46 — Step Visualizer: "📡 Transmit Message + Signature" badge between columns
- [ ] DD7-47 — Step Visualizer: "Receiver (Verifying)" heading with emerald-themed numbered steps
- [ ] DD7-48 — Step Visualizer: final step shows green check on VALID, red X on INVALID
- [ ] DD7-49 — Global success toast dismissable via ✕ button
- [ ] DD7-E2E-1 — SHA256: generate → sign → Send to Receiver → verify → ✅ VALID SIGNATURE
- [ ] DD7-E2E-2 — Tamper attack: sign → send → Tamper Message → verify → ❌ INVALID SIGNATURE
- [ ] DD7-E2E-3 — SHA384 roundtrip → ✅ VALID SIGNATURE
- [ ] DD7-E2E-4 — Wrong public key: sign → verify with mismatched key → ❌ INVALID SIGNATURE

#### DD. TOOLS — ECC (DD8-*)
- [ ] DD8-1 — ECC page loads at `/tools/ecc` with "ECC (Elliptic Curve Cryptography) Learning Tool" heading
- [ ] DD8-2 — Educational intro card visible on page load
- [ ] DD8-3 — Curve selector: prime256v1/secp256k1/secp384r1 buttons render
- [ ] DD8-4 — prime256v1 selected by default (highlighted)
- [ ] DD8-5 — Selecting secp256k1 highlights it and de-selects prime256v1
- [ ] DD8-6 — Selecting secp384r1 highlights it
- [ ] DD8-7 — "Generate ECC Key Pair" button renders
- [ ] DD8-8 — Generate (prime256v1) → public key PEM textarea renders with "BEGIN PUBLIC KEY"
- [ ] DD8-9 — Generate (prime256v1) → private key PEM textarea renders with EC private key header
- [ ] DD8-10 — Success toast includes the curve name (e.g., "prime256v1 key pair generated")
- [ ] DD8-11 — Generated keys auto-fill ECDH Alice and Bob panels
- [ ] DD8-12 — Public key: Copy button flashes "Copied!"
- [ ] DD8-13 — Public key: Download button triggers file download
- [ ] DD8-14 — Public key: "Use in Sender Panel" fills ECDSA sender key field
- [ ] DD8-15 — Private key: Copy button flashes "Copied!"
- [ ] DD8-16 — Private key: Download button triggers file download
- [ ] DD8-17 — secp384r1 key generation → keys appear, success toast contains "secp384r1"
- [ ] DD8-18 — secp256k1 key generation → keys appear, success toast contains "secp256k1"
- [ ] DD8-19 — ECDSA Sender: private key textarea renders
- [ ] DD8-20 — ECDSA Sender: message textarea renders with char count
- [ ] DD8-21 — ECDSA Sender: "Sign" button disabled when key or message empty
- [ ] DD8-22 — ECDSA Sender: Sign → Signature Base64 output appears
- [ ] DD8-23 — ECDSA Sender: Copy signature button flashes "Copied!"
- [ ] DD8-24 — ECDSA Sender: "Send to Receiver" fills receiver message + signature + success flash
- [ ] DD8-25 — ECDSA Receiver: public key textarea renders (pre-filled after Send)
- [ ] DD8-26 — ECDSA Receiver: message textarea renders (pre-filled)
- [ ] DD8-27 — ECDSA Receiver: signature textarea renders (pre-filled)
- [ ] DD8-28 — ECDSA Receiver: Verify valid signature → ✓ VALID SIGNATURE (green)
- [ ] DD8-29 — ECDSA Receiver: Verify with tampered message → ✗ INVALID SIGNATURE (red)
- [ ] DD8-30 — ECDSA Receiver: Verify with wrong public key → ✗ INVALID SIGNATURE
- [ ] DD8-31 — ECDH: Alice panel — private key textarea renders
- [ ] DD8-32 — ECDH: Alice panel — Alice's public key textarea (readonly) + Copy button
- [ ] DD8-33 — ECDH: Alice panel — "Bob's public key" input textarea renders
- [ ] DD8-34 — ECDH: Alice panel — "Compute Shared Secret" button renders
- [ ] DD8-35 — ECDH: Alice panel — secret output renders after Compute
- [ ] DD8-36 — ECDH: separator label "⬇️ Shared secret derived" visible
- [ ] DD8-37 — ECDH: Bob panel — same structure (priv key, pub key readonly, Alice's pub key input, Compute, output)
- [ ] DD8-38 — ECDH: after both compute → "✓ Shared Secrets Match!" comparison box appears
- [ ] DD8-39 — ECDH: Alice's secret value == Bob's secret value after full ECDH flow
- [ ] DD8-40 — "How ECC Works" educational card visible with 3 numbered flow steps
- [ ] DD8-41 — ECC vs RSA comparison table visible on page
- [ ] DD8-E2E-1 — prime256v1: generate → ECDSA sign → send → verify → ✓ VALID
- [ ] DD8-E2E-2 — secp384r1: generate → ECDSA sign → send → verify → ✓ VALID
- [ ] DD8-E2E-3 — prime256v1: generate → ECDH: Alice compute + Bob compute → "Shared Secrets Match!"
- [ ] DD8-E2E-4 — secp256k1: ECDH → secrets match
- [ ] DD8-E2E-5 — ECDSA tamper: sign → Send → flip message char → verify → ✗ INVALID SIGNATURE

#### DD. TOOLS — Hash (DD9-*)
- [ ] DD9-1 — Hash page loads at `/tools/hash` with "Hash Generator" heading
- [ ] DD9-2 — Two tabs visible: "Multi-File Hash" and "Text Hash"
- [ ] DD9-3 — "Multi-File Hash" tab active by default
- [ ] DD9-4 — Algorithm Selection card visible with 8 algorithm rows (MD5/SHA1/SHA256/SHA384/SHA512/SHA224/SHA3-256/SHA3-512)
- [ ] DD9-5 — Each algorithm row shows a checkbox, name, bit-length badge, and description
- [ ] DD9-6 — SHA256 checked by default
- [ ] DD9-7 — Clicking any unchecked algorithm checkbox checks it; clicking checked one unchecks it
- [ ] DD9-8 — "Select All" button checks all 8 algorithms simultaneously
- [ ] DD9-9 — "Deselect All" button unchecks all 8 algorithms simultaneously
- [ ] DD9-10 — Selected count display updates as algorithms are toggled
- [ ] DD9-11 — File tab: drag-and-drop zone renders with instructional text
- [ ] DD9-12 — File tab: clicking drop zone opens native file picker
- [ ] DD9-13 — File tab: selected file name and size shown after file chosen
- [ ] DD9-14 — File tab: up to 5 files selectable; exceeding limit triggers an error
- [ ] DD9-15 — File tab: "Calculate Hash" disabled when no file selected
- [ ] DD9-16 — File tab: "Calculate Hash" disabled when no algorithm selected
- [ ] DD9-17 — File tab: Calculate → HASH RESULTS panel renders
- [ ] DD9-18 — File tab: results show processing time
- [ ] DD9-19 — File tab: results show "Copy All" button
- [ ] DD9-20 — File tab: per-file result shows file name
- [ ] DD9-21 — File tab: per-algorithm result row shows algorithm name + hash value
- [ ] DD9-22 — File tab: individual "Copy" per algorithm result flashes "Copied!"
- [ ] DD9-23 — File tab: "Clear Results" button removes all results from panel
- [ ] DD9-24 — Clicking "Text Hash" tab switches to text tab view
- [ ] DD9-25 — Text tab: dark terminal-style textarea renders
- [ ] DD9-26 — Text tab: character count shown and updates as user types
- [ ] DD9-27 — Text tab: "[CALCULATE HASH]" green button renders
- [ ] DD9-28 — Text tab: "[CALCULATE HASH]" disabled without text input
- [ ] DD9-29 — Text tab: "[CALCULATE HASH]" disabled without algorithm selected
- [ ] DD9-30 — Text tab: Calculate → HASH RESULTS panel renders
- [ ] DD9-31 — Text tab: MD5 hash of known text is 32-character hex
- [ ] DD9-32 — Text tab: SHA256 hash of known text is 64-character hex
- [ ] DD9-33 — Text tab: SHA512 hash of known text is 128-character hex
- [ ] DD9-34 — Text tab: SHA3-256 hash of known text is 64-character hex
- [ ] DD9-35 — Text tab: Copy All copies all hash results to clipboard
- [ ] DD9-36 — Text tab: "Clear Results" clears results panel
- [ ] DD9-37 — Educational sidebar: "WHAT IS HASHING" section always visible
- [ ] DD9-38 — Educational sidebar: "ALGORITHM COMPARISON" section visible
- [ ] DD9-39 — Educational sidebar: "CONSISTENCY GUARANTEE" section visible
- [ ] DD9-40 — Educational sidebar: "SECURITY NOTES" section visible
- [ ] DD9-E2E-1 — Select MD5+SHA256 → hash text "hello" → two rows: MD5 32 chars, SHA256 64 chars
- [ ] DD9-E2E-2 — Select all 8 algorithms → hash text → exactly 8 result rows appear
- [ ] DD9-E2E-3 — SHA256 → hash text → Copy result → clipboard contains exactly 64 hex characters
- [ ] DD9-E2E-4 — File hash: select .txt file → SHA256 → Calculate → result shows file name + 64-char hash

#### DD. TOOLS — Rainbow Table (DD10-*)
- [ ] DD10-1 — Rainbow Table page loads at `/tools/rainbow` with "Rainbow Table Simulation" heading
- [ ] DD10-2 — Amber educational alert "What is a Rainbow Table?" visible on load
- [ ] DD10-3 — Hash Input section visible with hash textarea
- [ ] DD10-4 — MD5 (Vulnerable) and SHA-1 (Vulnerable) algorithm buttons render
- [ ] DD10-5 — MD5 selected by default (highlighted)
- [ ] DD10-6 — Clicking SHA-1 highlights SHA-1 and de-selects MD5
- [ ] DD10-7 — 9 Sample Hash buttons render in the Hash Input section
- [ ] DD10-8 — Clicking a Sample Hash button fills the hash textarea with that hash value
- [ ] DD10-9 — Clicking a Sample Hash button sets the algorithm to match the sample
- [ ] DD10-10 — Spot-check 3 sample buttons (1, 5, 9) — all fill hash textarea correctly
- [ ] DD10-11 — Salt toggle checkbox renders (unchecked by default)
- [ ] DD10-12 — Enabling Salt toggle shows description about salt preventing rainbow table attacks
- [ ] DD10-13 — "Lookup Hash" button renders
- [ ] DD10-14 — "Lookup Hash" button disabled when hash textarea is empty
- [ ] DD10-15 — "Lookup Hash" with empty hash fires toast error "Please enter a hash"
- [ ] DD10-16 — "Lookup Hash" with invalid format fires toast error about hash format
- [ ] DD10-17 — MD5 known sample hash → Lookup → Result panel shows green border + "Hash Found!" heading
- [ ] DD10-18 — Found result shows lookup time
- [ ] DD10-19 — Found result shows input hash
- [ ] DD10-20 — Found result shows "Plaintext Password" label with the cracked password value (bold)
- [ ] DD10-21 — Found result shows matched hash identical to the input
- [ ] DD10-22 — SHA-1 sample hash → Lookup → "Hash Found!" result
- [ ] DD10-23 — Unknown MD5 hash (not in dataset) → Lookup → "not in dataset" message shown
- [ ] DD10-24 — Salt enabled + known MD5 hash → Lookup → salt protection message shown
- [ ] DD10-25 — "Try Another Hash" reset button appears after lookup result
- [ ] DD10-26 — "Try Another Hash" clears result panel and resets hash textarea
- [ ] DD10-27 — Lookup Visualization section hidden before first lookup
- [ ] DD10-28 — Lookup Visualization appears after a lookup with numbered step cards
- [ ] DD10-29 — Visualization steps show correct algorithm name
- [ ] DD10-30 — "Understanding Rainbow Tables" section with 4 concept cards always visible
- [ ] DD10-E2E-1 — MD5 sample 1 → Lookup → Found → "Try Another Hash" → state fully reset
- [ ] DD10-E2E-2 — SHA-1 sample → Lookup → "Hash Found!" with plaintext displayed
- [ ] DD10-E2E-3 — Salt enabled → MD5 known hash → Lookup → salt protection result (no match)

#### EE. ADMIN — INSTRUCTORS
- [ ] EE1 — Instructor listing renders
- [ ] EE2 — Create instructor

#### FF. ADMIN — DIAGNOSTICS
- [ ] FF1 — Diagnostics index renders

#### GG. ADMIN — ANALYTICS
- [ ] GG1 — Admin dashboard renders
- [ ] GG2 — Admin sidebar navigation works

#### HH. LEARN — FLASHCARDS INTERACTION
- [ ] HH1 — Flashcard flip animation
- [ ] HH2 — Flashcard navigation

#### II. LEARN — VIDEO PLAYBACK
- [ ] II1 — Video list renders

#### JJ. STOREFRONT — CHECKOUT SUCCESS / ORDER STATUS
- [ ] JJ1 — Order status page renders
- [ ] JJ2 — Non-owner gets 403
- [ ] JJ3 — Guest redirected on order status
- [ ] JJ4 — Order from library renders with payment

#### KK. STOREFRONT — ORDER HISTORY
- [ ] KK1 — Order history page renders
- [ ] KK2 — Order detail link works

#### LL. PBQ — SESSION FLOW
- [ ] LL1 — Start PBQ session
- [ ] LL2 — Save PBQ progress
- [ ] LL3 — Submit PBQ for scoring

#### MM. CROSS-BROWSER RESPONSIVENESS
- [ ] MM1 — Mobile nav hamburger
- [ ] MM2 — Mobile certifications layout
- [ ] MM3 — Mobile learn sidebar collapses
- [ ] MM4 — Tablet layout
- [ ] MM5 — Desktop layout intact

#### NN. ADMIN — CATALOG COURSE LEVELS
- [ ] NN1 — Course levels index renders
- [ ] NN2 — Create course level
- [ ] NN3 — Toggle course level status

#### OO. ADMIN — CATALOG VENDORS
- [ ] OO1 — Vendor listing with logos
- [ ] OO2 — Remove vendor logo

#### PP. END-TO-END: COMPLETE PURCHASE FLOW
- [ ] PP1 — Guest browses catalog → registers → enrolls
- [ ] PP2 — Guest browses → logs in → enrolls
- [ ] PP3 — Authenticated user browses → purchases → learns
- [ ] PP4 — Password reset flow
- [ ] PP5 — Privacy consent gate flow

#### PP.1 END-TO-END: FREE ENROLLMENT FLOW
- [ ] PP.1-1 (plan id: PP1)
- [ ] PP.1-2 (plan id: PP2)

#### QQ. ADMIN — LEARN STUDY NOTES WORKSPACE
- [ ] QQ1 — Workspace renders
- [ ] QQ2 — Add study note block
- [ ] QQ3 — Edit study note block
- [ ] QQ4 — Delete study note block

#### RR. AUTH — SOCIAL LOGIN EDGE CASES
- [ ] RR1 — Existing google_id user auto-login
- [ ] RR2 — New Google user registered via OAuth
- [ ] RR3 — OAuth callback with error parameter

#### SS. LEARN — STUDY NOTES READING
- [ ] SS1 — Study note renders with rich content
- [ ] SS2 — Study note topic navigation
- [ ] SS3 — Study note progress tracking

#### TT. ADMIN — QUESTION IMPORT
- [ ] TT1 — Question import page renders
- [ ] TT2 — Import questions from file

#### UU. LEARN — COURSE PROGRESS
- [ ] UU1 — Course progress page renders
- [ ] UU2 — Progress tracking visible

Gate condition for every step: **Current test must be green before next test starts.**

---

## Existing Dusk Tests (Already Written)

| File | What It Covers |
|------|----------------|
| `tests/Browser/UserManagementTest.php` | Admin user listing, search, toggle status, profile view/update, auth redirect |
| `tests/Browser/CatalogManagementTest.php` | Admin catalog: course CRUD, search, filter, toggle status |
| `tests/Browser/StorefrontEnrollmentTest.php` | Storefront: certifications redirect, View&Enroll button, Start Learning, free enrollment |
| `tests/Browser/MasterDataTest.php` | Unverified — audit when running Dusk suite |
| `tests/Browser/CatalogCISSPTest.php` | CISSP-specific catalog flow |

---

## A. AUTH FLOW (Dusk)

**File:** `tests/Browser/AuthFlowTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| A1 | Guest sees login page with email/password form | `GET /login` | Page renders, "SecureStart" branding visible, email field, password field, "Remember me" checkbox, "Forgot your password?" link present |
| A2 | Valid credentials log in and redirect to dashboard | `POST /login` | Enter valid email/password → redirect to `/dashboard`, flash success message |
| A3 | Invalid password shows error, keeps email in field | `POST /login` | Enter wrong password → red error text "These credentials do not match our records", email field pre-filled |
| A4 | "Forgot your password" link renders | `GET /forgot-password` | Page renders, email input, "Reset Password" button |
| A5 | Password reset email sent | `POST /forgot-password` | Enter email → "We have emailed your password reset link" flash message |
| A6 | User can register | `GET /register` → `POST /register` | Fill name/email/password → create user → redirect to `/login` with "Registered." flash |
| A7 | Registration validation errors | `POST /register` | Submit empty form → validation errors for name, email, password, password_confirmation |
| A8 | Password confirmation screen renders | `GET /confirm-password` | Page renders, password input |
| A9 | Invalid password rejected on confirm | `POST /confirm-password` | Wrong password → "The password field is incorrect." error |
| A10 | Email verification prompt renders | `GET /email/verify` | Page renders, "Resend verification email" button |
| A11 | User can verify email | `GET /email/verify/{id}/{hash}` | Click verification link → redirect to `/dashboard`, "Verified." success flash |
| A12 | Resend verification email | `POST /email/verification-notification` | Click "Resend" → "Verification link sent!" flash |
| A13 | User can change password | `POST /settings/password` | Enter current + new password → "Password updated." success, old password no longer works |
| A14 | User can delete their account | `DELETE /settings/profile` | Enter password → account deleted → redirect to `/`, guest state |
| A15 | Google OAuth redirect works | `GET /oauth/google` | Redirect to Google OAuth URL (302) |
| A16 | Google OAuth callback with valid auth | `GET /auth/google/callback` | Simulate Google callback → redirect to `/dashboard` |
| A17 | Google OAuth callback with error | `GET /auth/google/callback?error=access_denied` | Redirect to `/login` with error flash |
| A18 | Logout works | `POST /logout` | Click logout → redirect to `/`, guest state, session destroyed |

---

## B. PUBLIC CATALOG (Dusk)

**File:** `tests/Browser/CatalogPublicTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| B1 | Public catalog index renders | `GET /catalog` | Page renders, product cards visible, no auth required |
| B2 | Active product shows in catalog | `GET /catalog/{product-slug}` | Product detail page renders, course info, vendor info, prices |
| B3 | Inactive product returns 404 | `GET /catalog/inactive-slug` | 404 page rendered |
| B4 | Product card links to detail | `GET /catalog` | Click product card → navigate to `/catalog/{slug}`, product name visible |
| B5 | Only active vendors shown in catalog | `GET /catalog` | Active vendor logos/names visible, inactive vendor not visible |

---

## C. STOREFRONT — CERTIFICATIONS (Dusk)

**File:** `tests/Browser/StorefrontCertificationsTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| C1 | Guest redirected to login on `/certifications` | `GET /certifications` | Redirect to `/login` |
| C2 | Authenticated user sees product cards | `GET /certifications` | Product cards with images, names, descriptions visible |
| C3 | Product cards show active prices | `GET /certifications` | Price text visible on each card |
| C4 | "View & Enroll" button on non-enrolled product | `GET /certifications` | Indigo "View & Enroll" button visible on non-enrolled product card |
| C5 | "Start Learning" button on enrolled product | `GET /certifications` | Green "Start Learning" button visible on enrolled product card |
| C6 | Clicking product card opens detail | `GET /certifications` | Click card → navigate to `/certifications/{slug}`, product name visible |
| C7 | Only active products shown | `GET /certifications` | Inactive product not visible in listing |
| C8 | Vendor filter works | `GET /certifications` | Filter by vendor → only selected vendor products shown |

---

## D. STOREFRONT — PRODUCT DETAIL (Dusk)

**File:** `tests/Browser/ProductDetailTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| D1 | Product detail page renders | `GET /certifications/{slug}` | Product name, description, course info, vendor info, prices visible |
| D2 | Enrolled user sees enrollment info | `GET /certifications/{slug}` | Enrollment status badge visible (status, purchase date) |
| D3 | Non-enrolled user sees CTA | `GET /certifications/{slug}` | "Enroll" or "Buy Now" button visible |
| D4 | Course details expandable | `GET /certifications/{slug}` | Expand course details → show exam duration, level, vendor |
| D5 | Inactive product returns 404 | `GET /certifications/inactive` | 404 page |
| D6 | Breadcrumb navigation works | `GET /certifications/{slug}` | Click "Catalog" breadcrumb → navigate to `/catalog` |

---

## E. CHECKOUT FLOW (Dusk)

**File:** `tests/Browser/CheckoutFlowTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| E1 | Guest redirected to login on checkout | `GET /checkout/{slug}` | Redirect to `/login` |
| E2 | Checkout page renders with product info | `GET /checkout/{slug}` | Product name, price, "Enroll" button visible |
| E3 | Price selector changes selected price | `GET /checkout/{slug}` | Select different price tier → price updates on page |
| E4 | Free product enrollment works | `POST /checkout/{slug}` | Click "Enroll" → redirect to `/order-status/{order-number}`, success message |
| E5 | Enrolled user redirected to library | `GET /checkout/{slug}` | Already enrolled → redirect to `/library` |
| E6 | Inactive product returns 404 on checkout | `GET /checkout/inactive` | 404 page |
| E7 | Coming soon product returns 404 | `GET /checkout/coming-soon` | 404 page |

---

## F. LEARNING HUB (Dusk)

**File:** `tests/Browser/LearnHubTest.php`

> Covers: `/learn/{product}`, `/learn/{product}/lessons`, `/learn/{product}/domains`, `/learn/{product}/exams`, `/learn/{product}/resources`, `/learn/{product}/flash-cards`, `/learn/{product}/videos`, `/learn/{product}/study-notes`, `/learn/{product}/study-plan`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| F1 | Learn hub index renders for enrolled user | `GET /learn/{product}` | Product home page renders, learning modules listed |
| F2 | Unenrolled user blocked from learn | `GET /learn/{product}` | Redirect to `/certifications/{slug}` or similar |
| F3 | Lessons page renders | `GET /learn/{product}/lessons` | Lesson list rendered, lesson titles visible |
| F4 | Domain breakdown renders | `GET /learn/{product}/domains` | Domain cards with progress indicators |
| F5 | Exams page renders | `GET /learn/{product}/exams` | Exam list rendered |
| F6 | Resources page renders | `GET /learn/{product}/resources` | Resource cards rendered |
| F7 | Flashcards page renders | `GET /learn/{product}/flash-cards` | Flashcard list rendered |
| F8 | Videos page renders | `GET /learn/{product}/videos` | Video list rendered |
| F9 | Study notes index renders | `GET /learn/{product}/study-notes` | Study note list rendered |
| F10 | Study plan page renders | `GET /learn/{product}/study-plan` | Study plan rendered |
| F11 | Navigation between learn sub-pages works | Any learn sub-page | Click sidebar link → navigate to correct sub-page |
| F12 | Back button returns to certifications | `GET /learn/{product}` | Click "Back to Certifications" → navigate to `/certifications/{slug}` |

---

## G. STUDY NOTES (Dusk)

**File:** `tests/Browser/StudyNotesTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| G1 | Study note show page renders | `GET /learn/{product}/study-notes/{topic}` | Note content rendered, topic title visible |
| G2 | Study note navigation between topics | `GET /learn/{product}/study-notes/{topic}` | "Next" and "Previous" buttons visible, click navigates to adjacent topic |
| G3 | Study note table of contents works | `GET /learn/{product}/study-notes/{topic}` | Click TOC item → scroll to section |
| G4 | Study notes responsive layout | `GET /learn/{product}/study-notes/{topic}` | Mobile viewport shows collapsible sidebar |

---

## H. PBQ (Dusk)

**File:** `tests/Browser/PBQTest.php`

> Covers: `/pbqs`, `/assessments/pbqs`, PBQ detail, PBQ session flow

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| H1 | PBQ index page renders | `GET /pbqs` | PBQ list rendered |
| H2 | PBQ demo page renders | `GET /pbq` | Demo page renders |
| H3 | PBQ assessment flow | `GET /assessments/pbqs` | Assessment page renders, question navigation |
| H4 | Submit PBQ answer | `POST /pbqs/{id}/submit` | Submit answer → response received |
| H5 | PBQ attempt history visible | `GET /pbqs/attempts` | Attempt list rendered |

---

## I. ADMIN — PRODUCTS (Dusk)

**File:** `tests/Browser/AdminProductTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| I1 | Product listing renders | `GET /admin/products` | Product table rendered, products listed |
| I2 | Create product form renders | `GET /admin/products/create` | Form renders with all fields |
| I3 | Create product success | `POST /admin/products` | Fill form → success flash → product listed |
| I4 | Edit product form renders | `GET /admin/products/{id}/edit` | Form pre-populated with product data |
| I5 | Update product success | `PUT/PATCH /admin/products/{id}` | Modify fields → success flash → updated values visible |
| I6 | Toggle product status | `POST /admin/products/{id}/toggle-status` | Toggle → status updated, success flash |
| I7 | Delete product guard (with enrollments) | `DELETE /admin/products/{id}` | Product with enrollments cannot be deleted → error message |
| I8 | Product validation errors | `POST /admin/products` | Submit invalid → validation errors displayed |
| I9 | Product search works | `GET /admin/products` | Search by name → filtered results |
| I10 | Product filter by status | `GET /admin/products` | Filter active → only active products shown |

---

## J. ADMIN — ORDERS (Dusk)

**File:** `tests/Browser/AdminOrderTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| J1 | Order listing renders | `GET /admin/orders` | Order table rendered |
| J2 | Order detail renders | `GET /admin/orders/{id}` | Order details with items, payment, customer |
| J3 | Order status update | `PATCH /admin/orders/{id}` | Change status → success flash → updated status visible |
| J4 | Order search works | `GET /admin/orders` | Search by order number → filtered results |
| J5 | Order filter by status | `GET /admin/orders` | Filter by "paid" → only paid orders shown |

---

## K. ADMIN — ENROLLMENTS (Dusk)

**File:** `tests/Browser/AdminEnrollmentTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| K1 | Enrollment listing renders | `GET /admin/enrollments` | Enrollment table rendered |
| K2 | Enrollment detail renders | `GET /admin/enrollments/{id}` | Enrollment details visible |
| K3 | Update enrollment status | `POST /admin/enrollments/{id}/update-status` | Change status → success flash |
| K4 | Revoke enrollment | `POST /admin/enrollments/{id}/revoke` | Enrollment revoked → success flash |
| K5 | Reactivate enrollment | `POST /admin/enrollments/{id}/reactivate` | Enrollment reactivated → success flash |
| K6 | Filter by enrollment status | `GET /admin/enrollments` | Filter by "active" → only active shown |

---

## L. ADMIN — REFUNDS (Dusk)

**File:** `tests/Browser/AdminRefundTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| L1 | Refund listing renders | `GET /admin/refunds` | Refund table rendered |
| L2 | Refund history renders | `GET /admin/refunds/{id}` | Refund details with history |
| L3 | Eligible payments filter | `GET /admin/refunds?eligible=true` | Only eligible payments shown |

---

## M. ADMIN — PAYMENT GATEWAY (Dusk)

**File:** `tests/Browser/AdminPaymentGatewayTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| M1 | Payment gateway settings page renders | `GET /admin/payment-gateway` | Settings form rendered |
| M2 | Update gateway settings | `POST /admin/payment-gateway` | Update credentials → success flash → settings saved |
| M3 | Webhook info displays | `GET /admin/payment-gateway` | Webhook URLs visible per gateway |

---

## N. ADMIN — STUDY NOTES (Dusk)

**File:** `tests/Browser/AdminStudyNotesTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| N1 | Study notes index renders | `GET /admin/content/study-notes` | Index page rendered |
| N2 | Study notes create renders | `GET /admin/content/study-notes/create` | Create form rendered |
| N3 | Generate study notes flow | `POST /admin/content/study-notes/generate` | AI generation triggered → success |
| N4 | Study notes workspace renders | `GET /admin/learn/{product}/study-notes` | Workspace with topic navigation rendered |
| N5 | Edit study note renders | `GET /admin/content/study-notes/{id}/edit` | Edit form rendered |
| N6 | Show study note | `GET /admin/content/study-notes/{id}` | Note detail rendered |

---

## O. ADMIN — PBQ BUILDER (Dusk)

**File:** `tests/Browser/AdminPBQBuilderTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| O1 | PBQ builder renders | `GET /admin/pbq-builder` | Builder interface rendered |
| O2 | PBQ create flow | `POST /admin/pbqs` | Create PBQ → success → PBQ listed |
| O3 | PBQ edit flow | `GET /admin/pbq-builder/{id}` | Builder loads with PBQ data |
| O4 | PBQ duplicate | `POST /admin/pbqs/{id}/duplicate` | Duplicate created → success |
| O5 | PBQ delete | `DELETE /admin/pbqs/{id}` | PBQ deleted → success |

---

## P. ADMIN — COURSE DIFFICULTY PROFILES (Dusk)

**File:** `tests/Browser/AdminCourseDifficultyTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| P1 | Course difficulty profiles index renders | `GET /admin/course-difficulty-profiles` | List rendered |
| P2 | Create course difficulty profile | `POST /admin/course-difficulty-profiles` | Create → success |
| P3 | Edit course difficulty profile | `PATCH /admin/course-difficulty-profiles/{id}` | Update → success |

---

## Q. ADMIN — LEARNER PROGRESS (Dusk)

**File:** `tests/Browser/AdminLearnerProgressTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| Q1 | Learner progress index renders | `GET /admin/learner-progress` | Progress table rendered |
| Q2 | Learner progress detail renders | `GET /admin/learner-progress/{id}` | Detail page rendered |

---

## R. ADMIN — USER TRACKING (Dusk)

**File:** `tests/Browser/AdminUserTrackingTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| R1 | User tracking index renders | `GET /admin/user-tracking` | Tracking data rendered |
| R2 | User detail modal opens | `GET /admin/users` | Click user → modal opens with details |

---

## S. ADMIN — VOUCHERS (Dusk)

**File:** `tests/Browser/AdminVouchersTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| S1 | Voucher listing renders | `GET /admin/vouchers` | Voucher table rendered |
| S2 | Create voucher | `POST /admin/vouchers` | Create → success |
| S3 | Update voucher | `PATCH /admin/vouchers/{id}` | Update → success |

---

## T. ADMIN — SYSTEM / AUDITS (Dusk)

**File:** `tests/Browser/AdminSystemTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| T1 | Audit log listing renders | `GET /admin/audits` | Audit log table rendered |
| T2 | Audit log detail renders | `GET /admin/audits/{id}` | Audit detail rendered |
| T3 | System logs page renders | `GET /admin/system` | Logs rendered |

---

## U. SETTINGS — PROFILE (Dusk)

**File:** `tests/Browser/SettingsProfileTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| U1 | Profile page renders | `GET /settings/profile` | Form with name, email visible |
| U2 | Update profile info | `PATCH /settings/profile` | Update name/email → success flash → updated values visible |
| U3 | Update fails with duplicate email | `PATCH /settings/profile` | Use existing email → validation error |
| U4 | Delete account requires password | `DELETE /settings/profile` | Wrong password → error, account persists |
| U5 | Delete account success | `DELETE /settings/profile` | Correct password → account deleted → redirect to `/` |
| U6 | Legacy `/profile` redirects | `GET /profile` | 301 redirect to `/settings/profile` |

---

## V. SETTINGS — APPEARANCE (Dusk)

**File:** `tests/Browser/SettingsAppearanceTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| V1 | Appearance settings page renders | `GET /settings/appearance` | Theme selector rendered |
| V2 | Dark mode toggle works | `PATCH /settings/appearance` | Switch to dark → dark mode active (check CSS class or data attribute) |
| V3 | Light mode toggle works | `PATCH /settings/appearance` | Switch to light → light mode active |
| V4 | Theme preference persists | `GET /settings/appearance` | Refresh page → last selected theme retained |

---

## W. LEARN — COURSE FLOW (Dusk)

**File:** `tests/Browser/LearnCourseFlowTest.php`

> Covers: `/learn/{product}` course home, `/learn/{product}/course/*` sub-pages

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| W1 | Course home renders with modules | `GET /learn/{product}` | Course modules, progress bar, start button |
| W2 | Course exam page renders | `GET /learn/{product}/course/exam` | Exam interface rendered |
| W3 | Course quiz page renders | `GET /learn/{product}/course/quiz` | Quiz interface rendered, question navigation |
| W4 | Course results page renders | `GET /learn/{product}/course/results` | Score, domain breakdown, recommendations |
| W5 | Course review page renders | `GET /learn/{product}/course/review` | Detailed review with explanations |
| W6 | Initial assessment page renders | `GET /learn/{product}/initial-assessment` | Assessment flow rendered |

---

## X. LEARN — STUDY NOTES ADMIN (Dusk)

**File:** `tests/Browser/LearnStudyNotesAdminTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| X1 | Study notes admin index | `GET /admin/content/study-notes` | Index page with course list |
| X2 | Generate AI study notes | `POST /admin/content/study-notes/generate` | AI generation triggered → "Generating..." → success |
| X3 | Workspace block editing | `GET /admin/learn/{product}/study-notes` | Topic workspace loads and supports block editing workflow |

---

## Y. PRIVACY & COMPLIANCE (Dusk)

**File:** `tests/Browser/PrivacyComplianceTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| Y1 | Privacy policy page renders | `GET /privacy` | Policy content rendered |
| Y2 | Terms of service page renders | `GET /terms` | Terms content rendered |
| Y3 | Cookie policy page renders | `GET /cookies` | Cookie policy content rendered |
| Y4 | Consent page renders for new user | `GET /privacy/consent` | Consent form rendered, "I Agree" button |
| Y5 | User accepts consent and proceeds | `POST /privacy/consent` | Click "I Agree" → redirect to intended page, consent recorded |
| Y6 | User rejects consent (checkbox unchecked) | `POST /privacy/consent` | Uncheck → error message "You must accept the privacy policy" |
| Y7 | Cookie consent status page accessible | `GET /privacy/settings` | Settings page with cookie preferences |
| Y8 | Update cookie preferences | `POST /legal/privacy/cookie-consent` | Toggle cookies → success flash |
| Y9 | Data export page renders | `GET /privacy/export` | Export form/page rendered |
| Y10 | Account delete page accessible | `GET /privacy/delete` | Delete account form rendered |
| Y11 | Guest accepts cookie banner | `GET /catalog` | Cookie banner visible → click "Accept All Cookies" → banner closes and consent saved in localStorage |

---

## Z. PUBLIC — STATIC PAGES (Dusk)

**File:** `tests/Browser/StaticPagesTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| Z1 | Home page renders | `GET /` | "SecureStart" branding, product cards, navigation |
| Z2 | About page renders | `GET /about` | About content rendered |
| Z3 | Privacy policy renders | `GET /privacy` | Policy content rendered |
| Z4 | Terms renders | `GET /terms` | Terms content rendered |
| Z5 | Navigation links work | `GET /` | Click nav links → correct pages load |
| Z6 | Footer links work | `GET /` | Click footer links → correct pages load |
| Z7 | Mobile responsive nav (hamburger) | `GET /` | Small viewport → hamburger menu works |

---

## AA. LIBRARY (Dusk)

**File:** `tests/Browser/LibraryTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| AA1 | Library page renders | `GET /library` | Enrolled courses listed |
| AA2 | Course card navigates to learn | `GET /library` | Click course → navigate to `/learn/{product}` |
| AA3 | Empty library state | `GET /library` | No enrollments → "No courses yet" message |
| AA4 | `/my-courses` redirects to `/dashboard` | `GET /my-courses` | 301 redirect to `/dashboard` |

---

## BB. DASHBOARD (Dusk)

**File:** `tests/Browser/DashboardTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| BB1 | Dashboard renders for authenticated user | `GET /dashboard` | Dashboard content rendered |
| BB2 | Guest redirected to login | `GET /dashboard` | Redirect to `/login` |
| BB3 | Quick actions work | `GET /dashboard` | Click "Browse Catalog" → navigate to `/catalog` |

---

## CC. ADMIN — LEARN CONTENT SETTINGS (Dusk)

**File:** `tests/Browser/AdminMasterDataTest.php`

> Covers: exam settings, exam types, question types, question levels, bloom levels, difficulty levels, AI providers

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| CC1 | Exam settings index renders | `GET /admin/exam-settings` | Table rendered |
| CC2 | Create exam setting | `POST /admin/exam-settings` | Create → success |
| CC3 | Exam type listing renders | `GET /admin/exam-types` | Table rendered |
| CC4 | Create exam type | `POST /admin/exam-types` | Create → success |
| CC5 | Question type listing renders | `GET /admin/master/question-types` | Table rendered |
| CC6 | Create question type | `POST /admin/master/question-types` | Create → success |
| CC7 | Question level listing renders | `GET /admin/master/question-levels` | Table rendered |
| CC8 | Bloom level listing renders | `GET /admin/master/blooms` | Table rendered |
| CC9 | Difficulty level listing renders | `GET /admin/master/difficulty-levels` | Table rendered |
| CC10 | AI providers page renders | `GET /admin/master/ai-providers` | Provider configuration cards rendered |

---

## DD. TOOLS (Dusk)

**Files:** `tests/Browser/Tools/*ToolTest.php`

> Covers: RSA, AES, Bcrypt, HMAC, JWT, PGP, Digital Signature, ECC, Hash, Rainbow Table

### DD1 — RSA Tool (82 test cases, file: `tests/Browser/Tools/RsaToolTest.php`)

#### Key Generation (Section 1)

| # | Test | What to Assert |
|---|------|----------------|
| DD1-1 | Page load | `/tools/rsa` renders with heading "RSA Encryption Lab" and all 5 section cards visible |
| DD1-2 | Key size buttons render | Four buttons labeled `1024`, `2048`, `3072`, `4096` are all visible |
| DD1-3 | Default key size | `2048` button is highlighted/active on page load |
| DD1-4 | Key size selection | Clicking each size highlights that button and de-selects the previous one |
| DD1-5 | Generate 1024-bit | Keys appear, success toast "RSA 1024-bit key pair generated and pre-filled." |
| DD1-6 | Generate 2048-bit | Keys appear, success toast "RSA 2048-bit key pair generated and pre-filled." |
| DD1-7 | Generate 3072-bit | Keys appear, success toast "RSA 3072-bit key pair generated and pre-filled." |
| DD1-8 | Generate 4096-bit | Keys appear, success toast "RSA 4096-bit key pair generated and pre-filled." |
| DD1-9 | Public key PEM format | Generated public key textarea contains `BEGIN PUBLIC KEY` (X.509 / SPKI) |
| DD1-10 | Private key PEM format | Generated private key textarea contains `BEGIN PRIVATE KEY` (PKCS8) |
| DD1-11 | Auto-fill all panels | After generation, Sender pub key, Receiver priv key, Signer priv key, Verifier pub key are all pre-filled |
| DD1-12 | Public key Copy | Copy button flashes "Copied!" and clipboard receives PEM text starting with `BEGIN PUBLIC KEY` |
| DD1-13 | Public key Download | Download button flashes "Downloaded!" and triggers `public_key.pem` file download |
| DD1-14 | Use in Sender Panel | Button fills Sender's public key textarea, flashes "Sent to Sender!" |
| DD1-15 | Use in Verifier Panel | Button fills Verifier's public key textarea, flashes "Sent to Verifier!" |
| DD1-16 | Private key Copy | Copy button flashes "Copied!" and clipboard receives PEM text starting with `BEGIN PRIVATE KEY` |
| DD1-17 | Private key Download | Download button flashes "Downloaded!" and triggers `private_key.pem` file download |
| DD1-18 | Use in Receiver Panel | Button fills Receiver's private key textarea, flashes "Sent to Receiver!" |
| DD1-19 | Use in Signer Panel | Button fills Signer's private key textarea, flashes "Sent to Signer!" |

#### Sender — Encrypt Message (Section 2)

| # | Test | What to Assert |
|---|------|----------------|
| DD1-20 | OAEP padding selectable | "OAEP (Recommended)" button highlights when clicked |
| DD1-21 | PKCS#1 v1.5 padding selectable | "PKCS#1 v1.5" button highlights when clicked |
| DD1-22 | Character count | Counter below plaintext textarea increments as user types |
| DD1-23 | Validation: empty plaintext | Clicking Encrypt with no plaintext shows error "Please enter a message to encrypt" |
| DD1-24 | Validation: empty public key | Clicking Encrypt with no public key shows error "Please paste the recipient's public key" |
| DD1-25 | Validation: invalid PEM | Clicking Encrypt with non-PEM text in public key field shows PEM format error |
| DD1-26 | Encrypt with OAEP | "Ciphertext (Base64)" label and Base64 output textarea appear |
| DD1-27 | Encrypt with PKCS#1 v1.5 | "Ciphertext (Base64)" label and Base64 output textarea appear |
| DD1-28 | Copy ciphertext | Copy button flashes "Copied!" and copies ciphertext to clipboard |
| DD1-29 | Send to Receiver | Button fills Receiver's ciphertext textarea and flashes "Sent to Receiver!" |

#### Receiver — Decrypt Message (Section 3)

| # | Test | What to Assert |
|---|------|----------------|
| DD1-30 | Auto-fill from Send | After "Send to Receiver", ciphertext field is populated and padding mode matches sender |
| DD1-31 | Tamper button disabled | "Tamper Ciphertext" button is disabled when ciphertext textarea is empty |
| DD1-32 | Tamper Ciphertext | Flips one char in ciphertext, shows red border on textarea, tamper warning text appears |
| DD1-33 | OAEP padding selectable | "OAEP (Recommended)" button highlights when clicked |
| DD1-34 | PKCS#1 v1.5 padding selectable | "PKCS#1 v1.5" button highlights when clicked |
| DD1-35 | Validation: empty ciphertext | Error "Please paste the ciphertext to decrypt" |
| DD1-36 | Validation: empty private key | Error "Please paste your PEM private key" |
| DD1-37 | Validation: invalid PEM | PEM format error shown in panel |
| DD1-38 | Decrypt success (OAEP) | ✅ DECRYPTED badge with green border appears |
| DD1-39 | Decrypt success (PKCS#1 v1.5) | ✅ DECRYPTED badge with green border appears |
| DD1-40 | Decrypted plaintext correct | Decrypted text in output textarea matches the original plaintext |
| DD1-41 | Copy decrypted plaintext | Copy button flashes "Copied!" and copies plaintext |
| DD1-42 | Decrypt tampered ciphertext | ❌ DECRYPTION FAILED badge with red border appears |
| DD1-43 | Decrypt wrong padding mode | OAEP ciphertext + PKCS1 mode → ❌ DECRYPTION FAILED |
| DD1-44 | Decrypt mismatched key | Ciphertext from key-pair A, private key from key-pair B → ❌ DECRYPTION FAILED |

#### Encrypt/Decrypt Step Visualizer (Section 6)

| # | Test | What to Assert |
|---|------|----------------|
| DD1-45 | Visualizer appears | Step-by-Step Visualization card visible after successful encrypt + decrypt roundtrip |
| DD1-46 | Sender steps heading | "Sender (Encrypting)" heading present with numbered step cards |
| DD1-47 | Transmit label | "📡 Transmit Ciphertext" badge visible between the two columns |
| DD1-48 | Receiver steps heading | "Receiver (Decrypting)" heading present; final step card has green styling |
| DD1-49 | Visualizer hidden by default | Visualizer card is NOT present before any encrypt/decrypt operation |

#### Signer — Sign with Private Key (Section 4)

| # | Test | What to Assert |
|---|------|----------------|
| DD1-50 | Default padding | PKCS#1 v1.5 (Standard) is highlighted/active on page load |
| DD1-51 | OAEP padding selectable | "OAEP (Raw RSA)" button highlights when clicked |
| DD1-52 | Character count | Counter below plaintext textarea increments as user types |
| DD1-53 | Validation: empty plaintext | Error "Please enter a message to sign" |
| DD1-54 | Validation: empty private key | Error "Please paste your PEM private key" |
| DD1-55 | Validation: invalid PEM | PEM format error shown in panel |
| DD1-56 | Sign with PKCS#1 v1.5 | "Signature (Base64)" label and Base64 output textarea appear |
| DD1-57 | Sign with OAEP | "Signature (Base64)" label and Base64 output textarea appear |
| DD1-58 | Copy signature | Copy button flashes "Copied!" and copies signature to clipboard |
| DD1-59 | Send to Verifier | Button fills Verifier's signature textarea and flashes "Sent to Verifier!" |

#### Verifier — Verify with Public Key (Section 5)

| # | Test | What to Assert |
|---|------|----------------|
| DD1-60 | Auto-fill from Send | After "Send to Verifier", signature field is populated and padding mode matches signer |
| DD1-61 | Tamper button disabled | "Tamper Signature" button is disabled when signature textarea is empty |
| DD1-62 | Tamper Signature | Flips one char in signature, shows red border on textarea, tamper warning text appears |
| DD1-63 | OAEP padding selectable | "OAEP (Raw RSA)" button highlights when clicked |
| DD1-64 | PKCS#1 v1.5 padding selectable | "PKCS#1 v1.5 (Standard)" button highlights when clicked |
| DD1-65 | Validation: empty signature | Error "Please enter the signature to verify" |
| DD1-66 | Validation: empty public key | Error "Please paste the sender's public key" |
| DD1-67 | Validation: invalid PEM | PEM format error shown in panel |
| DD1-68 | Verify success (PKCS#1 v1.5) | ✅ VALID SIGNATURE badge with green border appears |
| DD1-69 | Verify success (OAEP) | ✅ VALID SIGNATURE badge with green border appears |
| DD1-70 | Recovered plaintext correct | Recovered text in output textarea matches the original signed plaintext |
| DD1-71 | Copy recovered plaintext | Copy button flashes "Copied!" and copies recovered text |
| DD1-72 | Verify tampered signature | ❌ INVALID SIGNATURE badge with red border appears |
| DD1-73 | Verify wrong padding mode | PKCS1 signature + OAEP mode → ❌ INVALID SIGNATURE or inline error |
| DD1-74 | Verify mismatched public key | Signature from key-pair A, public key from key-pair B → ❌ INVALID SIGNATURE |

#### Sign/Verify Step Visualizer (Section 7)

| # | Test | What to Assert |
|---|------|----------------|
| DD1-75 | Visualizer appears | Sign & Verify Visualization card visible after successful sign + verify roundtrip |
| DD1-76 | Signer steps heading | "Signer (Signing)" heading present with numbered amber step cards |
| DD1-77 | Transmit label | "Sign & Verify Signature" badge visible between the two columns |
| DD1-78 | Verifier steps heading | "Verifier (Verifying)" heading present; final step card has green styling |

#### Global Notifications

| # | Test | What to Assert |
|---|------|----------------|
| DD1-79 | Success toast dismissal | ✕ button on green success toast closes it |
| DD1-80 | Error toast dismissal | ✕ button on red error toast closes it |

#### End-to-End Roundtrips

| # | Test | What to Assert |
|---|------|----------------|
| DD1-E2E-1 | Encrypt→Decrypt OAEP | generate → encrypt (OAEP) → Send to Receiver → decrypt → decrypted text == original |
| DD1-E2E-2 | Encrypt→Decrypt PKCS#1 v1.5 | generate → encrypt (PKCS1) → Send to Receiver → decrypt → decrypted text == original |
| DD1-E2E-3 | Sign→Verify PKCS#1 v1.5 | generate → sign (PKCS1) → Send to Verifier → verify → recovered text == original |
| DD1-E2E-4 | Sign→Verify OAEP | generate → sign (OAEP) → Send to Verifier → verify → recovered text == original |

---

### DD2 — AES Tool (76 test cases, file: `tests/Browser/Tools/AesToolTest.php`)

#### Page Load & Global UI

| # | Test | What to Assert |
|---|------|----------------|
| DD2-1 | Page load | `/tools/aes` renders with heading "AES Encryption Lab" |
| DD2-2 | Both panels visible | "Encrypt" and "Decrypt" card headings both present |
| DD2-3 | ECB warning absent | No ECB security banner on page load (default mode is CBC) |
| DD2-4 | ECB warning — encrypt panel | Selecting ECB in Encrypt panel shows red "ECB mode is insecure" banner |
| DD2-5 | ECB warning — decrypt panel | Selecting ECB in Decrypt panel shows red "ECB mode is insecure" banner |
| DD2-6 | ECB warning disappears | Switching away from ECB (either panel) hides the banner |

#### Encrypt Panel — Cipher Mode

| # | Test | What to Assert |
|---|------|----------------|
| DD2-7 | CBC default | CBC button is highlighted/active on page load |
| DD2-8 | GCM selectable | Clicking GCM highlights it |
| DD2-9 | CTR selectable | Clicking CTR highlights it |
| DD2-10 | ECB selectable | Clicking ECB highlights it |
| DD2-11 | CTR auto-locks padding | Selecting CTR disables both padding buttons and sets padding to NONE |
| DD2-12 | GCM auto-locks padding | Selecting GCM disables both padding buttons and sets padding to NONE |
| DD2-13 | CBC re-enables padding | Switching back to CBC (from CTR/GCM) re-enables PKCS7/NONE padding buttons |

#### Encrypt Panel — Padding

| # | Test | What to Assert |
|---|------|----------------|
| DD2-14 | PKCS7 default | PKCS7 button is highlighted on page load |
| DD2-15 | NONE selectable | NONE padding button highlights when clicked (CBC or ECB mode) |
| DD2-16 | Helper text visible | "CTR and GCM modes require NONE padding." hint text present |

#### Encrypt Panel — Key Size

| # | Test | What to Assert |
|---|------|----------------|
| DD2-17 | 128-bit default | 128-bit button is highlighted on page load |
| DD2-18 | 192-bit selectable | Clicking 192-bit highlights it |
| DD2-19 | 256-bit selectable | Clicking 256-bit highlights it |

#### Encrypt Panel — Key Field

| # | Test | What to Assert |
|---|------|----------------|
| DD2-20 | Generate key (hex) | "Generate" button fills key input with hex string; 128-bit → 32 hex chars |
| DD2-21 | Generate key (192-bit) | Generated hex key is 48 chars (24 bytes) |
| DD2-22 | Generate key (256-bit) | Generated hex key is 64 chars (32 bytes) |
| DD2-23 | Key format: base64 | Switching format dropdown to base64 then Generate produces base64-encoded key |
| DD2-24 | Key format: text | Switching format dropdown to text is selectable (no length enforcement) |

#### Encrypt Panel — IV Field

| # | Test | What to Assert |
|---|------|----------------|
| DD2-25 | IV shown for CBC | IV field and Generate button visible when mode is CBC |
| DD2-26 | IV shown for GCM | IV field visible when mode is GCM |
| DD2-27 | IV shown for CTR | IV field visible when mode is CTR |
| DD2-28 | IV hidden for ECB | IV field not present when mode is ECB |
| DD2-29 | Generate IV | "Generate" button fills IV input with a hex string |
| DD2-30 | IV format selector | hex/base64/text options all present and selectable |

#### Encrypt Panel — Output Format & Character Count

| # | Test | What to Assert |
|---|------|----------------|
| DD2-31 | base64 output default | base64 button is highlighted on page load |
| DD2-32 | hex output selectable | hex button highlights when clicked |
| DD2-33 | Character count | Counter below plaintext textarea updates as user types |

#### Encrypt Panel — Validations

| # | Test | What to Assert |
|---|------|----------------|
| DD2-34 | Empty plaintext | Clicking Encrypt shows global error "Please enter a message." |
| DD2-35 | Empty key | Clicking Encrypt with plaintext but no key shows global error "Please enter or generate a key." |

#### Encrypt Panel — Results

| # | Test | What to Assert |
|---|------|----------------|
| DD2-36 | Ciphertext output (base64) | After encrypt, "Ciphertext (base64)" label and non-empty base64 textarea appear |
| DD2-37 | Ciphertext output (hex) | Switching to hex output then encrypting shows "Ciphertext (hex)" label with hex content |
| DD2-38 | Copy ciphertext | Copy button copies ciphertext content |
| DD2-39 | Success toast | "Message encrypted successfully." toast appears after successful encrypt |

#### Send to Decryptor

| # | Test | What to Assert |
|---|------|----------------|
| DD2-40 | Ciphertext synced | "Send to Decryptor" fills decrypt ciphertext textarea with encrypt output |
| DD2-41 | All params synced | mode, padding, key size, key, key format, IV, IV format, ciphertext format all match encrypt panel |
| DD2-42 | Toast on send | "Ciphertext and parameters sent to Decryptor panel." success toast appears |

#### Decrypt Panel — Tamper Button

| # | Test | What to Assert |
|---|------|----------------|
| DD2-43 | Tamper disabled | "Tamper" button is disabled when ciphertext textarea is empty |
| DD2-44 | Tamper flips byte | Clicking Tamper modifies ciphertext content, shows red border on textarea |
| DD2-45 | Tamper warning block | "Ciphertext tampered" warning block with description appears below ciphertext |
| DD2-46 | Tamper error toast | Error toast fires with "Ciphertext tampered! Decryption will fail…" message |

#### Decrypt Panel — Ciphertext Format

| # | Test | What to Assert |
|---|------|----------------|
| DD2-47 | base64 default | base64 button highlighted on page load |
| DD2-48 | hex selectable | hex button highlights when clicked |

#### Decrypt Panel — Mode, Padding, Key Size, Key, IV

| # | Test | What to Assert |
|---|------|----------------|
| DD2-49 | All 4 modes selectable | CBC / GCM / CTR / ECB buttons all present and clickable in decrypt panel |
| DD2-50 | Padding locked for CTR/GCM | Padding buttons disabled when decrypt mode is CTR or GCM |
| DD2-51 | All 3 key sizes selectable | 128-bit / 192-bit / 256-bit all clickable in decrypt panel |
| DD2-52 | Key format selector | hex/base64/text dropdown present (no Generate button on decrypt side) |
| DD2-53 | IV hidden for ECB | IV field not shown when decrypt mode is ECB |
| DD2-54 | IV format selector | hex/base64/text options present for IV in decrypt panel |
| DD2-55 | Output format | plaintext (default) and base64 output format buttons both selectable |

#### Decrypt Panel — Validations

| # | Test | What to Assert |
|---|------|----------------|
| DD2-56 | Empty ciphertext | Global error "Please enter ciphertext." |
| DD2-57 | Empty key | Global error "Please enter the decryption key." |

#### Decrypt Panel — Results

| # | Test | What to Assert |
|---|------|----------------|
| DD2-58 | Decrypt success | ✅ DECRYPTED badge with green border appears |
| DD2-59 | Plaintext correct | Decrypted Plaintext textarea shows the original encrypted message |
| DD2-60 | Copy plaintext | Copy button copies decrypted plaintext |
| DD2-61 | Success toast | "Message decrypted successfully." toast appears |
| DD2-62 | Output: base64 | Switching output format to base64 shows base64-encoded plaintext in textarea |
| DD2-63 | Decrypt failure (wrong key) | ❌ DECRYPTION FAILED badge with red border and error message |
| DD2-64 | Decrypt tampered GCM | Tamper → Decrypt with GCM → ❌ DECRYPTION FAILED (GCM auth fails) |
| DD2-65 | Decrypt wrong IV | Using wrong IV with CBC → ❌ DECRYPTION FAILED or garbled output |

#### Step Visualizer

| # | Test | What to Assert |
|---|------|----------------|
| DD2-66 | Hidden by default | Step-by-Step Visualization card not present before any encrypt/decrypt |
| DD2-67 | Appears after encrypt | Visualizer card appears after a successful encrypt |
| DD2-68 | Encrypting heading | "Encrypting" section heading with numbered orange step cards |
| DD2-69 | Transmit badge | "🔐 Transmit Ciphertext" badge visible between columns |
| DD2-70 | Decrypting heading | "Decrypting" section heading with numbered amber step cards after successful decrypt |
| DD2-71 | Final step green | Last decrypt step card has green styling |

#### Global Notifications

| # | Test | What to Assert |
|---|------|----------------|
| DD2-72 | Success toast dismissal | ✕ button on green toast closes it |
| DD2-73 | Error toast dismissal | ✕ button on red toast closes it |

#### End-to-End Roundtrips

| # | Test | What to Assert |
|---|------|----------------|
| DD2-E2E-1 | CBC + PKCS7 + 128-bit (hex key) | generate key+IV → encrypt → Send → decrypt → plaintext in == plaintext out |
| DD2-E2E-2 | CBC + PKCS7 + 256-bit | generate key+IV → encrypt → Send → decrypt → plaintext matches |
| DD2-E2E-3 | GCM + NONE + 128-bit | generate key+IV → encrypt → Send → decrypt → plaintext matches |
| DD2-E2E-4 | CTR + NONE + 128-bit | generate key+IV → encrypt → Send → decrypt → plaintext matches |
| DD2-E2E-5 | ECB + PKCS7 + 128-bit | generate key → encrypt (no IV) → Send → decrypt → plaintext matches |
| DD2-E2E-6 | hex output format roundtrip | encrypt with hex output → Send → decrypt → plaintext matches |

---

---

### DD3 — Bcrypt Tool (32 test cases, file: `tests/Browser/Tools/BcryptToolTest.php`)

#### Generate Hash Panel

| # | Test | What to Assert |
|---|------|----------------|
| DD3-1 | Page load | `/tools/bcrypt` renders with "BCrypt Tools" heading; Generate Hash, Hash Anatomy, and Verify Hash panels visible |
| DD3-2 | Password input | Password text input renders in Generate Hash panel |
| DD3-3 | Cost factor control | Cost factor number renders with default value (10); `+` and `−` adjustment buttons present |
| DD3-4 | Cost + button | Increments cost factor toward 15; button becomes disabled exactly at 15 |
| DD3-5 | Cost − button | Decrements cost factor toward 4; button becomes disabled exactly at 4 |
| DD3-6 | Progress bar | Visual progress bar width/fill updates as cost factor changes |
| DD3-7 | Cost description | Text label changes to reflect strength level (e.g., "Low", "Moderate", "High") |
| DD3-8 | Generate disabled when empty | "Generate Hash" button disabled when password field is empty |
| DD3-9 | Generate enabled when filled | "Generate Hash" button enabled once password is entered |
| DD3-10 | Generate produces output | Clicking "Generate Hash" renders a hash string in the output area |
| DD3-11 | BCrypt format prefix | Generated hash starts with `$2y$` |
| DD3-12 | Cost in hash | Generated hash contains the selected cost factor (e.g., `$2y$10$`) |
| DD3-13 | Copy hash button | Flashes "Copied!" and copies hash to clipboard |

#### Hash Anatomy Section

| # | Test | What to Assert |
|---|------|----------------|
| DD3-14 | Hidden initially | Hash Anatomy section not visible before any hash generation |
| DD3-15 | Appears after generation | Hash Anatomy section visible after first Generate Hash |
| DD3-16 | Version field | Shows `$2y$` |
| DD3-17 | Cost field | Shows the currently selected cost factor number |
| DD3-18 | Salt field | Shows a 22-character base64-encoded string |
| DD3-19 | Hash field | Shows a 31-character hash string |

#### Verify Hash Panel

| # | Test | What to Assert |
|---|------|----------------|
| DD3-20 | Panel renders | Hash input and password input both present in Verify Hash panel |
| DD3-21 | Disabled: no hash | "Verify" button disabled when hash field is empty |
| DD3-22 | Disabled: no password | "Verify" button disabled when password field is empty |
| DD3-23 | Enabled: both filled | "Verify" button enabled when both fields have content |
| DD3-24 | ✓ Match | Correct password against generated hash → "✓ Match" badge displayed |
| DD3-25 | ✗ No Match | Wrong password → "✗ No Match" badge displayed |
| DD3-26 | Masked hash | Result area shows a masked/truncated hash representation |
| DD3-27 | Cost 4 roundtrip | Cost factor 4 → generate hash → verify correct password → ✓ Match |
| DD3-28 | Cost 15 roundtrip | Cost factor 15 → generate hash → verify correct password → ✓ Match |

#### E2E Roundtrips

| # | Test | What to Assert |
|---|------|----------------|
| DD3-E2E-1 | Full roundtrip | Generate (default cost) → copy hash → paste into Verify → same password → ✓ Match |
| DD3-E2E-2 | Wrong password | Generate hash → verify with wrong password → ✗ No Match |
| DD3-E2E-3 | Cost 4 E2E | Generate at cost 4 → verify correct password → ✓ Match |
| DD3-E2E-4 | Cost 12 E2E | Generate at cost 12 → verify correct password → ✓ Match |

---

### DD4 — HMAC Tool (52 test cases, file: `tests/Browser/Tools/HmacToolTest.php`)

#### Key Generator Section

| # | Test | What to Assert |
|---|------|----------------|
| DD4-1 | Page load | `/tools/hmac` renders with heading; Key Generator, Sender, Receiver, and Step Visualization panels visible |
| DD4-2 | Byte size buttons | 16/32/64 byte buttons all render |
| DD4-3 | 16-byte selection | Clicking 16 highlights that button |
| DD4-4 | 32-byte selection | Clicking 32 highlights that button |
| DD4-5 | 64-byte selection | Clicking 64 highlights that button |
| DD4-6 | Generate → hex output | Clicking Generate produces a hex key in the hex output area |
| DD4-7 | Generate → base64 output | Clicking Generate produces a base64 key in the base64 output area |
| DD4-8 | Key length accuracy | 16-byte → 32 hex chars; 32-byte → 64 hex chars; 64-byte → 128 hex chars |
| DD4-9 | Copy hex key | Button flashes "Copied!" and copies hex key to clipboard |
| DD4-10 | Copy base64 key | Button flashes "Copied!" and copies base64 key to clipboard |
| DD4-11 | Download hex key | Button triggers file download |
| DD4-12 | Download base64 key | Button triggers file download |
| DD4-13 | Use in Sender | Button fills sender key textarea and shows success flash |
| DD4-14 | Use in Receiver | Button fills receiver key textarea and shows success flash |

#### Sender Panel

| # | Test | What to Assert |
|---|------|----------------|
| DD4-15 | Message textarea | Message input textarea renders |
| DD4-16 | Character counter | Shows "0 / 10,000" initially; increments as user types |
| DD4-17 | Key textarea | Hex key input textarea renders |
| DD4-18 | Algorithm buttons | SHA256/SHA1/SHA512 buttons all render |
| DD4-19 | SHA256 default | SHA256 highlighted/active on page load |
| DD4-20 | SHA1 selectable | Clicking SHA1 highlights SHA1, de-selects SHA256 |
| DD4-21 | SHA512 selectable | Clicking SHA512 highlights SHA512 |
| DD4-22 | Disabled: empty message | Compute button disabled when message is empty |
| DD4-23 | Disabled: empty key | Compute button disabled when key is empty |
| DD4-24 | HMAC hex output | HMAC hex result renders after successful compute |
| DD4-25 | HMAC base64 output | HMAC base64 result renders after successful compute |
| DD4-26 | Copy HMAC hex | Button flashes "Copied!" |
| DD4-27 | Download HMAC hex | Button triggers file download |
| DD4-28 | Send to Receiver | Fills receiver message + received HMAC textarea; success toast fires |
| DD4-29 | Hex key validation | Non-hex key input → inline hex validation error shown |

#### Receiver Panel

| # | Test | What to Assert |
|---|------|----------------|
| DD4-30 | Message textarea | Message input textarea renders |
| DD4-31 | Tamper button | "Tamper Message" button renders |
| DD4-32 | Tamper action | Flips first character case (uppercase ↔ lowercase) |
| DD4-33 | Tamper warning | Red tamper warning text appears after tamper |
| DD4-34 | Received HMAC field | Received HMAC textarea renders |
| DD4-35 | Key textarea | Key input textarea renders |
| DD4-36 | Algorithm buttons | SHA256/SHA1/SHA512 buttons render |
| DD4-37 | Disabled: empty message | Verify button disabled when message empty |
| DD4-38 | Disabled: empty HMAC | Verify button disabled when HMAC empty |
| DD4-39 | Disabled: empty key | Verify button disabled when key empty |
| DD4-40 | ✅ VALID HMAC | Valid HMAC → "✅ VALID HMAC" badge displayed |
| DD4-41 | ❌ INVALID HMAC | Tampered message → "❌ INVALID HMAC" badge displayed |
| DD4-42 | Comparison: received HMAC | HMAC comparison section shows received HMAC value |
| DD4-43 | Comparison: computed HMAC | HMAC comparison section shows computed HMAC value |
| DD4-44 | Comparison indicator | ✓ green for match; ✗ red for mismatch |
| DD4-45 | Copy received HMAC | Button flashes "Copied!" |
| DD4-46 | Copy computed HMAC | Button flashes "Copied!" |

#### Step Visualization

| # | Test | What to Assert |
|---|------|----------------|
| DD4-47 | Hidden before operation | Step visualization not visible before any send/verify |
| DD4-48 | Appears after sender | Step visualization card appears after sender produces result |

#### E2E Roundtrips

| # | Test | What to Assert |
|---|------|----------------|
| DD4-E2E-1 | SHA256 full flow | Generate 32-byte key → compute SHA256 HMAC → Send → Verify → ✅ VALID HMAC |
| DD4-E2E-2 | SHA512 roundtrip | Same flow with SHA512 → ✅ VALID HMAC |
| DD4-E2E-3 | SHA1 roundtrip | Same flow with SHA1 → ✅ VALID HMAC |
| DD4-E2E-4 | Tamper attack | Valid HMAC sent → Tamper Message → Verify → ❌ INVALID HMAC |

---

### DD5 — JWT Tool (46 test cases, file: `tests/Browser/Tools/JwtToolTest.php`)

#### Page Load + Tab Navigation

| # | Test | What to Assert |
|---|------|----------------|
| DD5-1 | Page load | `/tools/jwt` renders with heading; "JWT Encoder" and "JWT Decoder" tabs visible |
| DD5-2 | Encoder active by default | JWT Encoder tab highlighted/active on page load |
| DD5-3 | Tab switch to Decoder | Clicking "JWT Decoder" tab switches to decoder view |

#### Encoder — Algorithm Selection

| # | Test | What to Assert |
|---|------|----------------|
| DD5-4 | All 13 algorithms render | HS256, HS384, HS512, RS256, RS384, RS512, ES256, ES384, ES512, PS256, PS384, PS512, EdDSA-Ed25519 all visible |
| DD5-5 | HS256 default | HS256 highlighted/active on page load |
| DD5-6 | Algorithm switching | Selecting HS384 highlights HS384, de-selects HS256 |
| DD5-7 | HS* secret input | HS256/HS384/HS512 show "Secret" text input and "Random" button |
| DD5-8 | Random button | Fills secret field with a random generated value |
| DD5-9 | RS* key pair | RS256/RS384/RS512 show private key textarea + "Generate Key Pair" button |
| DD5-10 | ES* key pair | ES256/ES384/ES512 show private key textarea + "Generate Key Pair" button |
| DD5-11 | PS* key pair | PS256/PS384/PS512 show private key textarea + "Generate Key Pair" button |
| DD5-12 | EdDSA key pair | EdDSA-Ed25519 shows private key textarea + "Generate Key Pair" button |
| DD5-13 | Generate Key Pair (RS256) | Private key textarea fills with PEM content containing "BEGIN PRIVATE KEY" |

#### Encoder — Header / Payload / Sign

| # | Test | What to Assert |
|---|------|----------------|
| DD5-14 | Header editor | Header JSON editor renders with default `{"alg":"...", "typ":"JWT"}` |
| DD5-15 | Header reset | "Reset" restores header to default JSON |
| DD5-16 | Payload editor | Payload JSON editor renders with example claims pre-filled on mount |
| DD5-17 | Payload reset | "Reset" restores payload to default JSON |
| DD5-18 | Sign & Encode (HS256) | "Sign & Encode JWT" with HS256 + secret → token output renders |
| DD5-19 | 3-color token | Token displayed in three color-coded segments (rose=header, violet=payload, sky=signature) |
| DD5-20 | Copy token | Button flashes "Copied!" and copies full token string |
| DD5-21 | Send to Decoder | Fills decoder token textarea and switches to Decoder tab |
| DD5-22 | Generation steps | Steps section appears after signing |
| DD5-23 | Header JSON validation | Invalid JSON in header → inline error shown, encode blocked |
| DD5-24 | Payload JSON validation | Invalid JSON in payload → inline error shown, encode blocked |
| DD5-25 | RS256 encode | Generate Key Pair → Sign → 3-part token rendered |
| DD5-26 | ES256 encode | Generate Key Pair → Sign → 3-part token rendered |

#### Decoder — Token Input + Display

| # | Test | What to Assert |
|---|------|----------------|
| DD5-27 | Example button | Loads a pre-built HS256 demo JWT into token textarea |
| DD5-28 | Auto-decode on paste | Pasting a valid JWT auto-decodes without pressing a button (after debounce) |
| DD5-29 | Color legend | Rose=header, violet=payload, sky=signature legend visible |
| DD5-30 | Algorithm selector | 13-option algorithm selector renders in decoder |

#### Decoder — Header / Payload Panels

| # | Test | What to Assert |
|---|------|----------------|
| DD5-31 | Header JSON sub-tab | "JSON" tab shows raw decoded header JSON |
| DD5-32 | Header Claims sub-tab | "Claims Breakdown" tab shows key-value table |
| DD5-33 | Payload JSON sub-tab | "JSON" tab shows raw decoded payload JSON |
| DD5-34 | Payload Claims sub-tab | "Claims Breakdown" tab shows key-value table |
| DD5-35 | Date claims | iat/exp/nbf display human-readable dates in Claims Breakdown |
| DD5-36 | exp badge | Valid exp shows "Valid" badge; expired exp shows "Expired" badge |

#### Decoder — Signature Verification

| # | Test | What to Assert |
|---|------|----------------|
| DD5-37 | HS* secret field | Signature verification section shows "Secret" input for HS* algorithms |
| DD5-38 | RS*/ES* public key | Signature verification section shows public key textarea for asymmetric algorithms |
| DD5-39 | VALID SIGNATURE | Verify with correct HS256 secret → "VALID SIGNATURE" status badge |
| DD5-40 | INVALID SIGNATURE | Verify with wrong secret → "INVALID SIGNATURE" status badge |
| DD5-41 | Verification steps | Collapsible steps section appears after verify |
| DD5-42 | Clear button | Resets token textarea and clears decoded panels |

#### E2E Roundtrips

| # | Test | What to Assert |
|---|------|----------------|
| DD5-E2E-1 | HS256 full flow | Encode → Send to Decoder → auto-decode → Verify with same secret → VALID |
| DD5-E2E-2 | Wrong secret | Encode → Send → Verify with wrong secret → INVALID |
| DD5-E2E-3 | RS256 flow | Generate Key Pair → Encode → Send to Decoder → header+payload decoded correctly |
| DD5-E2E-4 | Example → Claims | Example button → Claims Breakdown → sub/iat/exp fields all visible |

---

### DD6 — PGP Tool (45 test cases, file: `tests/Browser/Tools/PgpToolTest.php`)

#### Key Generation Panel

| # | Test | What to Assert |
|---|------|----------------|
| DD6-1 | Page load | `/tools/pgp` renders with heading; Key Generation, Sender, and Receiver panels visible |
| DD6-2 | Name input | Name text input renders |
| DD6-3 | Email input | Email text input renders |
| DD6-4 | Passphrase input | Passphrase input renders |
| DD6-5 | RSA algorithm | RSA algorithm button renders and is selected by default |
| DD6-6 | Key size buttons | 2048/4096 buttons render |
| DD6-7 | 2048 default | 2048 highlighted on page load |
| DD6-8 | 4096 selectable | Selecting 4096 highlights 4096, de-selects 2048 |
| DD6-9 | Generate disabled when empty | "Generate Key Pair" disabled when name/email/passphrase fields are empty |
| DD6-10 | Generate enabled when filled | Button enabled when all required fields are filled |
| DD6-11 | Reset button | Clears form inputs and any output key textareas |
| DD6-12 | Public key output | Generate → public key textarea shows `-----BEGIN PGP PUBLIC KEY BLOCK-----` |
| DD6-13 | Private key output | Generate → private key textarea shows `-----BEGIN PGP PRIVATE KEY BLOCK-----` |
| DD6-14 | Success toast | Success toast fires after key generation |
| DD6-15 | Never-share warning | "Never share your private key" warning visible near private key output |
| DD6-16 | Copy public key | Flashes "Copied!" and copies armored public key |
| DD6-17 | Download public key | Triggers `.asc` file download |
| DD6-18 | Use in Sender | Fills sender panel's recipient public key textarea |
| DD6-19 | Copy private key | Flashes "Copied!" and copies armored private key |
| DD6-20 | Download private key | Triggers `.asc` file download |
| DD6-21 | Use in Receiver | Fills receiver panel's private key textarea |

#### Sender — Encrypt File Panel

| # | Test | What to Assert |
|---|------|----------------|
| DD6-22 | File input renders | File selection input renders in Sender panel |
| DD6-23 | File name shown | File name and size shown after file selected |
| DD6-24 | Recipient public key field | Recipient public key textarea renders |
| DD6-25 | Also sign checkbox | "Also sign" checkbox renders, unchecked by default |
| DD6-26 | Disabled: no file | "Encrypt File" disabled without a file selected |
| DD6-27 | Disabled: no key | "Encrypt File" disabled without public key entered |
| DD6-28 | Validation: no file | Inline validation error when submitting without file |
| DD6-29 | Validation: no key | Inline validation error when submitting without public key |
| DD6-30 | Encrypt success | Encrypted file download button appears after success |
| DD6-31 | Encryption steps | Internal encryption steps list renders after success |

#### Receiver — Decrypt File Panel

| # | Test | What to Assert |
|---|------|----------------|
| DD6-32 | PGP file input | .pgp file input renders in Receiver panel |
| DD6-33 | Private key field | Private key textarea renders |
| DD6-34 | Passphrase field | Passphrase input renders |
| DD6-35 | Verify signature checkbox | "Verify signature" checkbox renders |
| DD6-36 | Disabled: no file+key | "Decrypt File" disabled without file + private key |
| DD6-37 | Validation: no file | Inline error when file missing |
| DD6-38 | Validation: no key | Inline error when private key missing |
| DD6-39 | ✅ badge | Decrypt success → ✅ badge rendered |
| DD6-40 | ❌ badge | Decrypt with wrong key/passphrase → ❌ badge rendered |
| DD6-41 | Download decrypted file | Download button appears after successful decrypt |
| DD6-42 | Signature verification result | Signature result shown when "Verify signature" checked and file was signed |

#### E2E Roundtrips

| # | Test | What to Assert |
|---|------|----------------|
| DD6-E2E-1 | 2048-bit E2E | Generate 2048-bit keys → Use in Sender + Receiver → Encrypt → Decrypt → ✅ |
| DD6-E2E-2 | 4096-bit E2E | Same flow with 4096-bit keys → ✅ |
| DD6-E2E-3 | Wrong passphrase | Generate → encrypt → decrypt with wrong passphrase → ❌ |

---

### DD7 — Digital Signature Tool (53 test cases, file: `tests/Browser/Tools/DigitalSignatureToolTest.php`)

#### Key Generation

| # | Test | What to Assert |
|---|------|----------------|
| DD7-1 | Page load | `/tools/digital-signature` renders with "Digital Signature Lab" heading; Key Gen, Sender, Receiver panels visible |
| DD7-2 | Key size buttons | 1024/2048/3072/4096 buttons all render (violet-themed) |
| DD7-3 | 2048 default | 2048 highlighted on page load |
| DD7-4 | Key size selection | Selecting each size highlights it, de-selects previous |
| DD7-5 | Generate 1024-bit | Success toast "1024-bit key pair generated and pre-filled." |
| DD7-6 | Generate 2048-bit | Success toast "2048-bit key pair generated and pre-filled." |
| DD7-7 | Generate 3072-bit | Success toast "3072-bit key pair generated and pre-filled." |
| DD7-8 | Generate 4096-bit | Success toast "4096-bit key pair generated and pre-filled." |
| DD7-9 | Auto-fill panels | Generated keys fill sender private key + receiver public key textareas |
| DD7-10 | Use in Receiver Panel | Fills receiver public key textarea; shows confirmation flash |
| DD7-11 | Use in Sender Panel | Fills sender private key textarea; shows confirmation flash |

#### Sender — Sign Message

| # | Test | What to Assert |
|---|------|----------------|
| DD7-12 | Message textarea | Message input renders |
| DD7-13 | Char count | Shows "0 / 10,000" initially; increments on input |
| DD7-14 | Private key textarea | Private key input renders |
| DD7-15 | Algorithm buttons | SHA256/SHA384/SHA512 all render |
| DD7-16 | SHA256 default | SHA256 highlighted on page load |
| DD7-17 | SHA384 selectable | Clicking SHA384 highlights it |
| DD7-18 | SHA512 selectable | Clicking SHA512 highlights it |
| DD7-19 | Disabled: empty message | "Sign Message" disabled when message empty |
| DD7-20 | Disabled: empty key | "Sign Message" disabled when private key empty |
| DD7-21 | Inline validation | Error shown when submit attempted with empty required fields |
| DD7-22 | Message Hash output | Output section renders after successful sign |
| DD7-23 | Signature output | Digital Signature Base64 output renders after sign |
| DD7-24 | Copy Message Hash | Button flashes "Copied!" |
| DD7-25 | Copy Signature | Button flashes "Copied!" |
| DD7-26 | Send to Receiver | Fills receiver message + signature textarea; shows success flash |

#### Receiver — Verify Signature

| # | Test | What to Assert |
|---|------|----------------|
| DD7-27 | Message textarea | Renders (pre-filled after Send to Receiver) |
| DD7-28 | Tamper button | "Tamper Message" button renders |
| DD7-29 | Tamper action | Flips case of first alphabetic character in message |
| DD7-30 | Tamper warning | Red tamper warning banner visible after tamper |
| DD7-31 | Signature textarea | Renders (pre-filled) |
| DD7-32 | Public key textarea | Renders (pre-filled) |
| DD7-33 | Algorithm buttons | SHA256/SHA384/SHA512 render |
| DD7-34 | Disabled: empty fields | "Verify Signature" disabled when any required field is empty |
| DD7-35 | Inline validation | Error shown when verifying with empty fields |
| DD7-36 | ✅ VALID SIGNATURE | Valid signature → badge with green border |
| DD7-37 | ❌ INVALID SIGNATURE | Tampered message → badge with red border |
| DD7-38 | Hash Comparison: received | Received message hash displayed in comparison section |
| DD7-39 | Hash Comparison: decrypted | Decrypted signature hash displayed |
| DD7-40 | Match indicator | ✓ green for hash match; ✗ red for mismatch |
| DD7-41 | Copy received hash | Button flashes "Copied!" |
| DD7-42 | Copy signature hash | Button flashes "Copied!" |

#### Step Visualizer

| # | Test | What to Assert |
|---|------|----------------|
| DD7-43 | Hidden before operation | Step Visualizer not visible before any sign/verify |
| DD7-44 | Appears after operation | Step Visualizer visible after sign or verify |
| DD7-45 | Sender heading | "Sender (Signing)" heading with blue-themed numbered steps |
| DD7-46 | Transmit badge | "📡 Transmit Message + Signature" badge between columns |
| DD7-47 | Receiver heading | "Receiver (Verifying)" heading with emerald-themed numbered steps |
| DD7-48 | Final step indicator | Final step shows green check for VALID, red X for INVALID |
| DD7-49 | Toast dismissible | Global success toast dismissable via ✕ button |

#### E2E Roundtrips

| # | Test | What to Assert |
|---|------|----------------|
| DD7-E2E-1 | SHA256 full flow | Generate → sign → Send to Receiver → verify → ✅ VALID SIGNATURE |
| DD7-E2E-2 | Tamper attack | Sign → send → Tamper Message → verify → ❌ INVALID SIGNATURE |
| DD7-E2E-3 | SHA384 roundtrip | Generate → sign (SHA384) → verify → ✅ VALID SIGNATURE |
| DD7-E2E-4 | Wrong public key | Sign → verify with mismatched key → ❌ INVALID SIGNATURE |

---

### DD8 — ECC Tool (46 test cases, file: `tests/Browser/Tools/EccToolTest.php`)

#### Page Load + Key Generation

| # | Test | What to Assert |
|---|------|----------------|
| DD8-1 | Page load | `/tools/ecc` renders with "ECC (Elliptic Curve Cryptography) Learning Tool" heading |
| DD8-2 | Educational intro card | Educational intro card visible on page load |
| DD8-3 | Curve buttons | prime256v1/secp256k1/secp384r1 buttons all render |
| DD8-4 | prime256v1 default | prime256v1 highlighted on page load |
| DD8-5 | secp256k1 selectable | Clicking highlights secp256k1, de-selects prime256v1 |
| DD8-6 | secp384r1 selectable | Clicking highlights secp384r1 |
| DD8-7 | Generate button | "Generate ECC Key Pair" button renders |
| DD8-8 | Public key output | Generate → public key PEM textarea renders with "BEGIN PUBLIC KEY" |
| DD8-9 | Private key output | Generate → private key PEM textarea renders with EC private key header |
| DD8-10 | Success toast | Toast includes the curve name (e.g., "prime256v1 key pair generated") |
| DD8-11 | Auto-fill ECDH | Generated keys auto-fill Alice and Bob ECDH panels |
| DD8-12 | Copy public key | Flashes "Copied!" |
| DD8-13 | Download public key | Triggers file download |
| DD8-14 | Use in Sender Panel | Fills ECDSA sender's key field |
| DD8-15 | Copy private key | Flashes "Copied!" |
| DD8-16 | Download private key | Triggers file download |
| DD8-17 | secp384r1 generation | Keys render; success toast contains "secp384r1" |
| DD8-18 | secp256k1 generation | Keys render; success toast contains "secp256k1" |

#### ECDSA Sign / Verify

| # | Test | What to Assert |
|---|------|----------------|
| DD8-19 | Sender: private key | Private key textarea renders |
| DD8-20 | Sender: message | Message textarea with char count renders |
| DD8-21 | Sender: Sign disabled | "Sign" disabled when key or message empty |
| DD8-22 | Sender: Sign output | Signature Base64 output appears after Sign |
| DD8-23 | Sender: Copy signature | Flashes "Copied!" |
| DD8-24 | Sender: Send to Receiver | Fills receiver message + signature textareas; success flash |
| DD8-25 | Receiver: public key | Public key textarea renders (pre-filled after Send) |
| DD8-26 | Receiver: message | Message textarea renders (pre-filled) |
| DD8-27 | Receiver: signature | Signature textarea renders (pre-filled) |
| DD8-28 | ✓ VALID SIGNATURE | Verify valid signature → green "VALID SIGNATURE" indicator |
| DD8-29 | ✗ INVALID (tampered msg) | Tampered message → red "INVALID SIGNATURE" indicator |
| DD8-30 | ✗ INVALID (wrong key) | Verify with wrong public key → "INVALID SIGNATURE" |

#### ECDH Section

| # | Test | What to Assert |
|---|------|----------------|
| DD8-31 | Alice: private key | Private key textarea renders in Alice panel |
| DD8-32 | Alice: public key (readonly) | Alice's public key textarea (readonly) + Copy button |
| DD8-33 | Alice: Bob's public key | "Bob's public key" input textarea renders |
| DD8-34 | Alice: Compute button | "Compute Shared Secret" button renders |
| DD8-35 | Alice: secret output | Secret output renders after Alice computes |
| DD8-36 | Separator | "⬇️ Shared secret derived" separator visible |
| DD8-37 | Bob panel | Same structure as Alice: priv key, pub key readonly, counterparty input, Compute, output |
| DD8-38 | Secrets match | After both compute → "✓ Shared Secrets Match!" comparison box appears |
| DD8-39 | Secret equality | Alice's secret value == Bob's secret value |

#### Educational Content

| # | Test | What to Assert |
|---|------|----------------|
| DD8-40 | How ECC Works card | Card visible with 3 numbered flow steps |
| DD8-41 | ECC vs RSA table | Comparison table visible on page |

#### E2E Roundtrips

| # | Test | What to Assert |
|---|------|----------------|
| DD8-E2E-1 | prime256v1 ECDSA | Generate → sign → send → verify → ✓ VALID |
| DD8-E2E-2 | secp384r1 ECDSA | Generate → sign → send → verify → ✓ VALID |
| DD8-E2E-3 | prime256v1 ECDH | Generate → Alice compute + Bob compute → "Shared Secrets Match!" |
| DD8-E2E-4 | secp256k1 ECDH | Generate → ECDH → secrets match |
| DD8-E2E-5 | ECDSA tamper | Sign → send → flip message char → verify → ✗ INVALID SIGNATURE |

---

### DD9 — Hash Tool (44 test cases, file: `tests/Browser/Tools/HashToolTest.php`)

#### Page Load + Algorithm Selection

| # | Test | What to Assert |
|---|------|----------------|
| DD9-1 | Page load | `/tools/hash` renders with "Hash Generator" heading |
| DD9-2 | Tabs visible | "Multi-File Hash" and "Text Hash" tabs both render |
| DD9-3 | File tab default | "Multi-File Hash" tab active on page load |
| DD9-4 | Algorithm card | Algorithm Selection card shows 8 rows (MD5/SHA1/SHA256/SHA384/SHA512/SHA224/SHA3-256/SHA3-512) |
| DD9-5 | Algorithm row contents | Each row has checkbox, name, bit-length badge, and description |
| DD9-6 | SHA256 default | SHA256 checkbox checked on page load |
| DD9-7 | Individual toggle | Clicking unchecked algorithm checks it; clicking checked unchecks it |
| DD9-8 | Select All | Checks all 8 algorithms |
| DD9-9 | Deselect All | Unchecks all 8 algorithms |
| DD9-10 | Selected count | Count label updates as algorithms are toggled |

#### File Tab

| # | Test | What to Assert |
|---|------|----------------|
| DD9-11 | Drop zone | Drag-and-drop zone renders with instructional text |
| DD9-12 | File picker | Clicking drop zone opens native file picker |
| DD9-13 | File name shown | Selected file name and size shown after picking |
| DD9-14 | Multi-file up to 5 | Up to 5 files selectable; exceeding limit triggers error |
| DD9-15 | Disabled: no file | "Calculate Hash" disabled when no file selected |
| DD9-16 | Disabled: no algorithm | "Calculate Hash" disabled when no algorithm selected |
| DD9-17 | Results panel | HASH RESULTS panel renders after calculation |
| DD9-18 | Processing time | Results show processing time |
| DD9-19 | Copy All button | "Copy All" button renders in results |
| DD9-20 | File name in results | Per-file result shows the file name |
| DD9-21 | Hash value per algorithm | Per-algorithm row shows algorithm name + hash value |
| DD9-22 | Per-result copy | Individual "Copy" per algorithm result flashes "Copied!" |
| DD9-23 | Clear Results | Removes all results from the panel |

#### Text Tab

| # | Test | What to Assert |
|---|------|----------------|
| DD9-24 | Tab switch | Clicking "Text Hash" tab activates text tab view |
| DD9-25 | Terminal textarea | Dark terminal-style textarea renders |
| DD9-26 | Char count | Character count shown; updates as user types |
| DD9-27 | Calculate button | "[CALCULATE HASH]" green button renders |
| DD9-28 | Disabled: no text | Button disabled without text input |
| DD9-29 | Disabled: no algorithm | Button disabled without algorithm selected |
| DD9-30 | Text results panel | HASH RESULTS panel renders after text calculation |
| DD9-31 | MD5 output length | MD5 hash of known text is 32-character hex |
| DD9-32 | SHA256 output length | SHA256 hash of known text is 64-character hex |
| DD9-33 | SHA512 output length | SHA512 hash of known text is 128-character hex |
| DD9-34 | SHA3-256 output length | SHA3-256 hash of known text is 64-character hex |
| DD9-35 | Copy All | Copies all hash results to clipboard |
| DD9-36 | Clear Results (text) | Clears text results panel |

#### Educational Sidebar

| # | Test | What to Assert |
|---|------|----------------|
| DD9-37 | What Is Hashing | Section visible |
| DD9-38 | Algorithm Comparison | Section visible |
| DD9-39 | Consistency Guarantee | Section visible |
| DD9-40 | Security Notes | Section visible |

#### E2E Roundtrips

| # | Test | What to Assert |
|---|------|----------------|
| DD9-E2E-1 | MD5 + SHA256 | Select both → hash text "hello" → two rows: MD5 32 chars, SHA256 64 chars |
| DD9-E2E-2 | All 8 algorithms | Select all → hash text → exactly 8 result rows appear |
| DD9-E2E-3 | SHA256 copy | SHA256 → hash text → Copy → clipboard contains exactly 64 hex chars |
| DD9-E2E-4 | File hash | Select .txt file → SHA256 → Calculate → result shows file name + 64-char hash |

---

### DD10 — Rainbow Table Tool (33 test cases, file: `tests/Browser/Tools/RainbowTableToolTest.php`)

#### Page Load + Hash Input

| # | Test | What to Assert |
|---|------|----------------|
| DD10-1 | Page load | `/tools/rainbow` renders with "Rainbow Table Simulation" heading |
| DD10-2 | Educational alert | Amber "What is a Rainbow Table?" alert visible on load |
| DD10-3 | Hash textarea | Hash input textarea renders in Hash Input section |
| DD10-4 | Algorithm buttons | "MD5 (Vulnerable)" and "SHA-1 (Vulnerable)" buttons render |
| DD10-5 | MD5 default | MD5 highlighted on page load |
| DD10-6 | SHA-1 selectable | Clicking SHA-1 highlights SHA-1, de-selects MD5 |
| DD10-7 | Sample hash buttons | 9 Sample Hash buttons render |
| DD10-8 | Sample fills textarea | Clicking a Sample Hash button fills the hash textarea with that hash |
| DD10-9 | Sample sets algorithm | Clicking a Sample Hash button sets the algorithm to match the sample |
| DD10-10 | Sample spot-check | Samples 1, 5, and 9 each fill hash textarea with non-empty values |
| DD10-11 | Salt toggle | Salt checkbox renders (unchecked by default) |
| DD10-12 | Salt description | Enabling salt shows description about salt preventing rainbow table attacks |
| DD10-13 | Lookup button | "Lookup Hash" button renders |
| DD10-14 | Lookup disabled | "Lookup Hash" button disabled when hash textarea is empty |
| DD10-15 | Validation: empty | Lookup with empty hash → toast error "Please enter a hash" |
| DD10-16 | Validation: invalid format | Lookup with invalid format → toast error about hash format |

#### Lookup Results

| # | Test | What to Assert |
|---|------|----------------|
| DD10-17 | MD5 found | MD5 known sample hash → green border + "Hash Found!" heading in result panel |
| DD10-18 | Lookup time shown | Result shows lookup time |
| DD10-19 | Input hash shown | Result shows the input hash |
| DD10-20 | Plaintext shown | Result shows "Plaintext Password" label + cracked password value (bold) |
| DD10-21 | Matched hash | Result shows matched hash identical to the input |
| DD10-22 | SHA-1 found | SHA-1 sample hash → "Hash Found!" result |
| DD10-23 | Not in dataset | Unknown MD5 hash (not in dataset) → "not in dataset" message shown |
| DD10-24 | Salt protection | Salt enabled + known MD5 hash → salt protection message (no match) |
| DD10-25 | Try Another Hash | Reset button appears after any lookup result |
| DD10-26 | Reset clears state | "Try Another Hash" clears result panel and resets hash textarea |

#### Lookup Visualization + Educational

| # | Test | What to Assert |
|---|------|----------------|
| DD10-27 | Visualization hidden | Lookup Visualization not visible before first lookup |
| DD10-28 | Visualization appears | Numbered step cards render after a lookup |
| DD10-29 | Correct algorithm name | Visualization steps display the correct algorithm name |
| DD10-30 | Understanding section | "Understanding Rainbow Tables" section with 4 concept cards always visible |

#### E2E Roundtrips

| # | Test | What to Assert |
|---|------|----------------|
| DD10-E2E-1 | MD5 full flow | Sample 1 → Lookup → "Hash Found!" → "Try Another Hash" → state fully reset |
| DD10-E2E-2 | SHA-1 found | SHA-1 sample → Lookup → "Hash Found!" with plaintext |
| DD10-E2E-3 | Salt protection | Enable salt → known MD5 hash → Lookup → salt protection result |

---

## EE. ADMIN — INSTRUCTORS (Dusk)

**File:** `tests/Browser/AdminInstructorsTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| EE1 | Instructor listing renders | `GET /admin/instructors` | Table rendered |
| EE2 | Create instructor | `POST /admin/instructors` | Create → success |

---

## FF. ADMIN — DIAGNOSTICS (Dusk)

**File:** `tests/Browser/AdminDiagnosticsTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| FF1 | Diagnostics index renders | `GET /admin/diagnostics` | Diagnostics dashboard rendered |

---

## GG. ADMIN — ANALYTICS (Dusk)

**File:** `tests/Browser/AdminAnalyticsTest.php`

> Note: These pages are `.disabled` in the codebase, but the admin dashboard itself should render.

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| GG1 | Admin dashboard renders | `GET /admin/dashboard` | Admin dashboard with metrics rendered |
| GG2 | Admin sidebar navigation works | `GET /admin/dashboard` | Sidebar groups (Overview/User/Catalog/Learn/System) navigate to valid routes |

---

## HH. LEARN — FLASHCARDS INTERACTION (Dusk)

**File:** `tests/Browser/LearnFlashcardsTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| HH1 | Flashcard flip animation | `GET /learn/{product}/flash-cards` | Click card → flips to show answer |
| HH2 | Flashcard navigation | `GET /learn/{product}/flash-cards` | Next/Previous buttons navigate correctly |

---

## II. LEARN — VIDEO PLAYBACK (Dusk)

**File:** `tests/Browser/LearnVideosTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| II1 | Video list renders | `GET /learn/{product}/videos` | Video thumbnails/titles rendered |

---

## JJ. STOREFRONT — CHECKOUT SUCCESS / ORDER STATUS (Dusk)

**File:** `tests/Browser/OrderStatusTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| JJ1 | Order status page renders | `GET /order-status/{order_number}` | Order details, items, payment status rendered |
| JJ2 | Non-owner gets 403 | `GET /order-status/{other_order}` | 403 forbidden |
| JJ3 | Guest redirected on order status | `GET /order-status/{order}` | Redirect to `/login` |
| JJ4 | Order from library renders with payment | `GET /order-status/{order}` | Payment info loaded |

---

## KK. STOREFRONT — ORDER HISTORY (Dusk)

**File:** `tests/Browser/OrderHistoryTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| KK1 | Order history page renders | `GET /commerce/order-history` (or similar) | Order list rendered |
| KK2 | Order detail link works | `GET /commerce/order-history` | Click order → navigate to order status page |

---

## LL. PBQ — SESSION FLOW (Dusk)

**File:** `tests/Browser/PBQSessionTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| LL1 | Start PBQ session | `POST /api/pbq-sessions` | Session created → redirect to session page |
| LL2 | Save PBQ progress | `PATCH /api/pbq-sessions/{id}/progress` | Progress saved → success response |
| LL3 | Submit PBQ for scoring | `POST /api/pbq-sessions/{id}/submit` | Submitted → score displayed |

---

## MM. CROSS-BROWSER RESPONSIVENESS (Dusk)

**File:** `tests/Browser/ResponsiveTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| MM1 | Mobile nav hamburger | `GET /` | Small viewport → hamburger menu works, menu opens/closes |
| MM2 | Mobile certifications layout | `GET /certifications` | Product cards stack vertically on mobile |
| MM3 | Mobile learn sidebar collapses | `GET /learn/{product}` | Sidebar collapses on mobile |
| MM4 | Tablet layout | `GET /certifications` | Product grid shows 2 columns on tablet |
| MM5 | Desktop layout intact | `GET /certifications` | Product grid shows correct columns on desktop |

---

## NN. ADMIN — CATALOG COURSE LEVELS (Dusk)

**File:** `tests/Browser/AdminCourseLevelsTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| NN1 | Course levels index renders | `GET /admin/catalog/course-levels` | Table rendered |
| NN2 | Create course level | `POST /admin/catalog/course-levels` | Create → success |
| NN3 | Toggle course level status | `POST /admin/catalog/course-levels/{id}/toggle-status` | Status toggled → success |

---

## OO. ADMIN — CATALOG VENDORS (Dusk)

**File:** `tests/Browser/AdminVendorLogoTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| OO1 | Vendor listing with logos | `GET /admin/catalog/vendors` | Vendor table/cards with logos rendered |
| OO2 | Remove vendor logo | `POST /admin/catalog/vendors/{id}/remove-logo` | Logo removed → success |

---

## PP. END-TO-END: COMPLETE PURCHASE FLOW (Dusk)

**File:** `tests/Browser/PurchaseFlowTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| PP1 | Guest browses catalog → registers → enrolls | `GET /catalog` → `GET /register` → `POST /register` → `GET /checkout/{slug}` → `POST /checkout` | Full funnel: browse → register → enroll → success |
| PP2 | Guest browses → logs in → enrolls | `GET /catalog` → `GET /login` → `POST /login` → `GET /checkout/{slug}` → `POST /checkout` | Full funnel: browse → login → enroll → success |
| PP3 | Authenticated user browses → purchases → learns | `GET /certifications` → `GET /checkout/{slug}` → `POST /checkout` → `GET /order-status` → `GET /library` → `GET /learn/{product}` | Full purchase-to-learn flow |
| PP4 | Password reset flow | `GET /forgot-password` → `POST /forgot-password` → `GET /reset-password/{token}` → `POST /reset-password` | Complete password reset journey |
| PP5 | Privacy consent gate flow | `GET /dashboard` → `GET /privacy/consent` → `POST /consent` → `GET /dashboard` | User hits consent gate → accepts → proceeds to dashboard |

---

## PP.1 END-TO-END: FREE ENROLLMENT FLOW (Dusk)

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| PP1 | Free product enrollment from catalog | `GET /certifications` → click "View & Enroll" → `GET /checkout/{slug}` → `POST /checkout` → `GET /order-status` | Click through → free enrollment → order status shown |
| PP2 | Free product enrollment from product detail | `GET /certifications/{slug}` → click "Enroll" → `GET /checkout/{slug}` → `POST /checkout` → `GET /order-status` | Same flow from product detail page |

---

## QQ. ADMIN — LEARN STUDY NOTES WORKSPACE (Dusk)

**File:** `tests/Browser/AdminStudyNotesWorkspaceTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| QQ1 | Workspace renders | `GET /admin/learn/{product}/study-notes` | Workspace with study note topics rendered |
| QQ2 | Add study note block | `POST /admin/content/study-notes/{studyNote}/blocks` | Add block → block appears in note |
| QQ3 | Edit study note block | `PATCH /admin/content/study-notes/{studyNote}/blocks/{block}` | Edit → updated content visible |
| QQ4 | Delete study note block | `DELETE /admin/content/study-notes/{studyNote}/blocks/{block}` | Block removed → success |

---

## RR. AUTH — SOCIAL LOGIN EDGE CASES (Dusk)

**File:** `tests/Browser/SocialAuthEdgeCasesTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| RR1 | Existing google_id user auto-login | `GET /auth/google/callback?google_id=...` | User with existing google_id logged in → redirect to `/dashboard` |
| RR2 | New Google user registered via OAuth | `GET /auth/google/callback` | New user created → redirect to `/privacy/consent` |
| RR3 | OAuth callback with error parameter | `GET /auth/google/callback?error=access_denied` | Redirect to `/login` with error flash |

---

## SS. LEARN — STUDY NOTES READING (Dusk)

**File:** `tests/Browser/LearnStudyNotesReadTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| SS1 | Study note renders with rich content | `GET /learn/{product}/study-notes/{topic}` | Title, content blocks, images visible |
| SS2 | Study note topic navigation | `GET /learn/{product}/study-notes/{topic}` | Click "Next Topic" → new topic loads |
| SS3 | Study note progress tracking | `GET /learn/{product}/study-notes/{topic}` | Progress indicator updates as user scrolls |

---

## TT. ADMIN — QUESTION IMPORT (Dusk)

**File:** `tests/Browser/AdminQuestionImportTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| TT1 | Question import page renders | `GET /admin/content/questions/import` | Import form with file upload |
| TT2 | Import questions from file | `POST /admin/content/questions/import` | File uploaded → questions imported → success |

---

## UU. LEARN — COURSE PROGRESS (Dusk)

**File:** `tests/Browser/LearnCourseProgressTest.php`

| # | Test | Route | What to Assert |
|---|------|-------|-----------------|
| UU1 | Course progress page renders | `GET /courses/progress` | Progress dashboard rendered |
| UU2 | Progress tracking visible | `GET /courses/progress` | Completed/total items shown |

---

## Summary by Module

| Module | Dusk File | Test Count | Priority |
|--------|-----------|------------|----------|
| Auth Flow | `AuthFlowTest.php` | 18 | P0 |
| Public Catalog | `CatalogPublicTest.php` | 5 | P0 |
| Storefront Certifications | `StorefrontCertificationsTest.php` | 8 | P0 |
| Product Detail | `ProductDetailTest.php` | 6 | P0 |
| Checkout Flow | `CheckoutFlowTest.php` | 7 | P0 |
| Learning Hub | `LearnHubTest.php` | 12 | P1 |
| Study Notes (Learn) | `StudyNotesTest.php` | 4 | P1 |
| PBQ | `PBQTest.php` | 5 | P1 |
| Admin Products | `AdminProductTest.php` | 10 | P1 |
| Admin Orders | `AdminOrderTest.php` | 5 | P1 |
| Admin Enrollments | `AdminEnrollmentTest.php` | 6 | P1 |
| Admin Refunds | `AdminRefundTest.php` | 3 | P2 |
| Admin Payment Gateway | `AdminPaymentGatewayTest.php` | 3 | P2 |
| Admin Study Notes | `AdminStudyNotesTest.php` | 6 | P2 |
| Admin PBQ Builder | `AdminPBQBuilderTest.php` | 5 | P2 |
| Admin Course Difficulty | `AdminCourseDifficultyTest.php` | 3 | P2 |
| Admin Learner Progress | `AdminLearnerProgressTest.php` | 2 | P2 |
| Admin User Tracking | `AdminUserTrackingTest.php` | 2 | P2 |
| Admin Vouchers | `AdminVouchersTest.php` | 3 | P2 |
| Admin System/Audits | `AdminSystemTest.php` | 3 | P2 |
| Settings Profile | `SettingsProfileTest.php` | 6 | P1 |
| Settings Appearance | `SettingsAppearanceTest.php` | 4 | P1 |
| Learn Course Flow | `LearnCourseFlowTest.php` | 6 | P1 |
| Learn Study Notes Admin | `LearnStudyNotesAdminTest.php` | 3 | P2 |
| Privacy & Compliance | `PrivacyComplianceTest.php` | 10 | P1 |
| Static Pages | `StaticPagesTest.php` | 7 | P1 |
| Library | `LibraryTest.php` | 4 | P1 |
| Dashboard | `DashboardTest.php` | 3 | P1 |
| Admin Master Data | `AdminMasterDataTest.php` | 10 | P2 |
| Tools — RSA | `Tools/RsaToolTest.php` | 82 (DD1-1 … DD1-E2E-4) | P2 |
| Tools — AES | `Tools/AesToolTest.php` | 76 (DD2-1 … DD2-E2E-5) | P2 |
| Tools — Bcrypt | `Tools/BcryptToolTest.php` | 32 (DD3-1 … DD3-E2E-4) | P2 |
| Tools — HMAC | `Tools/HmacToolTest.php` | 52 (DD4-1 … DD4-E2E-4) | P2 |
| Tools — JWT | `Tools/JwtToolTest.php` | 46 (DD5-1 … DD5-E2E-4) | P2 |
| Tools — PGP | `Tools/PgpToolTest.php` | 45 (DD6-1 … DD6-E2E-3) | P2 |
| Tools — Digital Signature | `Tools/DigitalSignatureToolTest.php` | 53 (DD7-1 … DD7-E2E-4) | P2 |
| Tools — ECC | `Tools/EccToolTest.php` | 46 (DD8-1 … DD8-E2E-5) | P2 |
| Tools — Hash | `Tools/HashToolTest.php` | 44 (DD9-1 … DD9-E2E-4) | P2 |
| Tools — Rainbow Table | `Tools/RainbowTableToolTest.php` | 33 (DD10-1 … DD10-E2E-3) | P2 |
| Admin Instructors | `AdminInstructorsTest.php` | 2 | P2 |
| Admin Diagnostics | `AdminDiagnosticsTest.php` | 1 | P2 |
| Admin Analytics | `AdminAnalyticsTest.php` | 2 | P2 |
| Learn Flashcards | `LearnFlashcardsTest.php` | 2 | P2 |
| Learn Videos | `LearnVideosTest.php` | 1 | P2 |
| Order Status | `OrderStatusTest.php` | 4 | P1 |
| Order History | `OrderHistoryTest.php` | 2 | P1 |
| PBQ Session | `PBQSessionTest.php` | 3 | P2 |
| Responsive | `ResponsiveTest.php` | 5 | P2 |
| Admin Course Levels | `AdminCourseLevelsTest.php` | 3 | P2 |
| Admin Vendor Logo | `AdminVendorLogoTest.php` | 2 | P2 |
| **E2E: Purchase Flow** | `PurchaseFlowTest.php` | 5 | P0 |
| **E2E: Free Enrollment** | `PurchaseFlowTest.php` (PP1) | 2 | P0 |
| Admin Study Notes Workspace | `AdminStudyNotesWorkspaceTest.php` | 4 | P2 |
| Social Auth Edge Cases | `SocialAuthEdgeCasesTest.php` | 3 | P1 |
| Learn Study Notes Read | `LearnStudyNotesReadTest.php` | 3 | P1 |
| Admin Question Import | `AdminQuestionImportTest.php` | 2 | P2 |
| Learn Course Progress | `LearnCourseProgressTest.php` | 2 | P2 |

### Grand Total: ~779+ test cases across 52 test files (Tools: DD1-DD10 expanded to 509 cases total)

---

## Priority Breakdown

### P0 — Critical User Journeys (Implement First)
- Auth Flow (login, register, password reset, logout)
- Public Catalog
- Storefront Certifications
- Product Detail
- Checkout Flow
- E2E Purchase Flow
- E2E Free Enrollment

### P1 — Important Features
- Learning Hub
- Study Notes (Learn)
- PBQ
- Admin Products / Orders / Enrollments
- Settings (Profile + Appearance)
- Privacy & Compliance
- Static Pages
- Library
- Dashboard
- Order Status
- Order History
- Social Auth Edge Cases
- Learn Study Notes Read

### P2 — Nice to Have / Admin-Only
- Admin Refunds / Payment Gateway / Study Notes
- Admin PBQ Builder / Course Difficulty
- Admin Learner Progress / User Tracking
- Admin Master Data (all types)
- Tools
- Admin Vendor Logo
- Responsive Testing
- Admin Question Import
- Learn Flashcards / Videos / Course Progress
