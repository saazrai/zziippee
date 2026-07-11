# Tool Pages Refactoring

**Date:** 2026-04-23
**Scope:** Crypto tool pages (RSA, AES, JWT, ECC, HMAC, DigitalSignature, Hash, RainbowTable, Bcrypt)

---

## Status

| # | Item | Priority | Status |
|---|------|----------|--------|
| 1 | Add `type="button"` to all native `<button>` elements | P0 | ✅ Done |
| 2 | Replace `alert()` calls in RainbowTable.vue with toast | P0 | ✅ Done |
| 3 | Refactor all tool files to use `useTools` composable | P1 | ✅ Done |
| 4 | RainbowTable.vue — replace inline fetch with `post` helper | P1 | ✅ Done |
| 5 | Fix ECC.vue `prefillSenderPublicKey` bug | P1 | ✅ Done |
| 6 | Remove dead code from ECC.vue | P1 | ✅ Done |
| 7 | Remove dead code from JWT.vue | P1 | ✅ Done |
| 8 | Fix DigitalSignature.vue success message | P2 | ✅ Done |
| 9 | Fix Hash.vue description | P2 | ✅ Done |

---

## P0 — Critical Fixes

### 1. ✅ Add `type="button"` to all native `<button>` elements

**Problem:** Native `<button>` elements without `type` default to `type="submit"`, which can accidentally trigger form submissions when placed inside forms.

**Files affected:** JWT.vue, Hash.vue, Bcrypt.vue

**Approach:** Added `type="button"` to all native `<button>` elements. The other files (RSA, ECC, HMAC, DigitalSignature, AES, RainbowTable) use shadcn `<Button>` components which already default to `type="button"`.

**Files modified:**
- `resources/js/pages/tools/JWT.vue` — 28 buttons
- `resources/js/pages/tools/Hash.vue` — 9 buttons
- `resources/js/pages/tools/Bcrypt.vue` — 5 buttons

---

### 2. ✅ Replace `alert()` calls in RainbowTable.vue with toast notifications

**Problem:** Four `alert()` calls in the `lookupHash` function block the UI thread and don't match the project's toast-based notification pattern.

**Approach:** Imported `useFlash` composable, replaced all four `alert()` calls with `showToast()` (the error variant from `useFlash`).

**File modified:**
- `resources/js/pages/tools/RainbowTable.vue`

---

## P1 — Code Consolidation

### 3. ✅ Refactor all tool files to use `useTools` composable

**Problem:** Eight tool files independently duplicated the same utility functions: `flashButton`, `copyText`, `downloadText`, `csrfToken`, `post`, and in some cases `isPem`, `truncate`, `showError`, `showSuccess`.

**Approach:** Created `resources/js/composables/useTools.ts` exporting `flashButton`, `flashState`, `copyText`, `downloadText`, `csrfToken`, `post`, `isPem`, `truncate`. Each file now imports from shared composables:
- `useFlash` — for toast notifications (success/error)
- `useTools` — for `copyText`, `downloadText`, `isPem`, `truncate`, `post`, `csrfToken`

The inline helper definitions were removed and replaced with direct ref assignments (e.g., `error.value = msg` instead of `showError(msg)`).

**Files modified:**

| File | Helpers removed | Imports added |
|------|----------------|---------------|
| RSA.vue | flashButton, copyText, downloadText, csrfToken, post, isPem, showError, showSuccess | `useFlash`, `copyText`/`downloadText`/`isPem` from `useTools` |
| ECC.vue | flashButton, copyText, downloadText, csrfToken, post, isPem, truncateString, showError, showSuccess | `useFlash`, `copyText`/`downloadText`/`isPem`/`truncate` from `useTools` |
| JWT.vue | flashButton, copyText, csrfToken, post, showError, showSuccess | `useFlash`, `copyText` from `useTools` |
| HMAC.vue | flashButton, copyText, downloadText, csrfToken, post, truncate | `useFlash`, `copyText`/`downloadText`/`truncate` from `useTools` |
| DigitalSignature.vue | flashButton, copyText, downloadText, csrfToken, post, isPem, showError, showSuccess | `useFlash`, `copyText`/`downloadText`/`isPem` from `useTools` |
| AES.vue | csrfToken, post, copyText, showError, showSuccess | `useFlash`, `copyText`/`downloadText` from `useTools` |

**Note:** Hash.vue and Bcrypt.vue already used their own patterns (axios-based `toolService` for Hash, `useFlash` directly for Bcrypt) and did not need refactoring.

---

### 4. ✅ RainbowTable.vue — Replace inline fetch with `post` helper

**Problem:** The `lookupHash` function had a hand-rolled `csrfToken()` call and `fetch()` block that duplicated the shared `post()` helper.

**Approach:** Removed the inline `csrfToken` extraction and `fetch` call. Replaced with `post('tools.rainbow.lookup', {...})`.

**File modified:**
- `resources/js/pages/tools/RainbowTable.vue`

---

## P1 — Bug Fixes

### 5. ✅ Fix ECC.vue `prefillSenderPublicKey` bug

**Bug:** The function set `senderPrivateKey.value = generatedPrivateKey.value` instead of `senderPublicKey.value = generatedPublicKey.value`. The function name clearly indicated it should populate the public key field.

**Fix:** Changed to set `senderPublicKey` with `generatedPublicKey` and updated flash key from `'use-priv-key'` to `'use-pub-key'`.

**File modified:**
- `resources/js/pages/tools/ECC.vue`

---

### 6. ✅ Remove dead code from ECC.vue

**Dead code removed:**
- `generateAliceKeyPair()` — defined but never called from template; auto-generated keys come from `generateKeys()` instead
- `generateBobKeyPair()` — same issue
- Their auto-calls at the bottom of the script block

**File modified:**
- `resources/js/pages/tools/ECC.vue`

---

### 7. ✅ Remove dead code from JWT.vue

**Dead code removed:**
- `verifyTokenInput` ref — kept in sync with `decodeTokenInput` via a `watch`, but never had its own template bindings. The `runVerify` function fell back to `decodeTokenInput` anyway.
- `safeParseHeader` computed — defined but never referenced in the template or script.

**Fix:** Removed the `verifyTokenInput` ref, its `watch`, and the `safeParseHeader` computed. Updated `runVerify` to use `decodeTokenInput.value` directly.

**File modified:**
- `resources/js/pages/tools/JWT.vue`

---

## P2 — Wording & Content Fixes

### 8. ✅ Fix DigitalSignature.vue success message

**Problem:** The success flash showed `"RSA ${keySize.value}-bit key pair generated and pre-filled."` on a page not specific to RSA.

**Fix:** Removed the "RSA" prefix — now reads `"${keySize.value}-bit key pair generated and pre-filled."`.

**File modified:**
- `resources/js/pages/tools/DigitalSignature.vue`

---

### 9. ✅ Fix Hash.vue description

**Problem:** The page description at line 258 read `"MD5, SHA1, SHA256, SHA384, SHA512"` but the tool also supports SHA224, SHA3-256, and SHA3-512.

**Fix:** Updated to `"MD5, SHA1, SHA224, SHA256, SHA384, SHA3"`.

**File modified:**
- `resources/js/pages/tools/Hash.vue` — line 258

---

## Files Modified (Summary)

| File | Lines Changed (approx) | Category |
|------|----------------------|----------|
| `resources/js/composables/useTools.ts` | ~108 (new file) | P1 |
| `RainbowTable.vue` | ~30 | P0, P1 |
| `RSA.vue` | ~61 | P1 |
| `ECC.vue` | ~106 | P1, P1 bug |
| `JWT.vue` | ~50 | P0, P1 |
| `HMAC.vue` | ~33 | P1 |
| `DigitalSignature.vue` | ~34 | P1, P2 |
| `AES.vue` | ~48 | P1 |
| `Hash.vue` | ~10 | P0, P2 |
| `Bcrypt.vue` | ~5 | P0 |

**Total:** 9 files modified + 1 new file. All 9 items complete.

## Verification

- All native `<button>` elements across affected files have `type="button"` ✅
- All toast notifications use `useFlash()` instead of `alert()` ✅
- No duplicate helper functions remain in any tool file ✅
- ECC `prefillSenderPublicKey` correctly sets the public key ✅
- `generateAliceKeyPair` / `generateBobKeyPair` dead code removed from ECC ✅
- DigitalSignature success message no longer says "RSA" ✅
- JWT.vue dead refs (`verifyTokenInput`, `safeParseHeader`) — ✅ removed
- Hash.vue page description — ✅ updated to include SHA224 and SHA3
