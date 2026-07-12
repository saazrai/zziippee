# Content Agent Enrollment & Token Hardening — Design

*2026-07-12*

## Problem

Content Agents (MacBooks on the user's LAN) currently self-register against `POST /api/agent/register` using one shared, static secret (`AGENT_ENROLLMENT_SECRET`) distributed out-of-band to every machine. This has three problems:

1. **No per-machine provisioning.** Any machine holding the shared secret can register under any name; revoking one machine means rotating the secret for all of them.
2. **No lost-token recovery.** A MacBook whose stored bearer token is lost or wiped has no path back in — re-registering the same name requires presenting the *current* token, which is exactly what's missing.
3. **Token comparison isn't hardened.** `AuthenticateAgent` looks the agent up via `Agent::where('api_token_hash', $hashed)`, doing SQL equality directly against a hashed secret rather than a constant-time comparison on a non-secret lookup key.

The Laravel app (Laravel Cloud) can be reached over the public internet (production) or over the same LAN as the agents (local/UAT), so any credential-bearing request must be safe in both topologies.

## Goals

- An admin can provision a specific named MacBook ahead of time and hand it a one-time enrollment code.
- An admin can recover a MacBook that lost its token without knowing the old token.
- Bearer-token and enrollment-code comparisons never do SQL/string equality directly against attacker-suppliable secret material.
- Enrollment-sensitive requests can't cross the public internet unencrypted.
- Agents follow server-published timing policy rather than hardcoding intervals that can drift out of sync between the two independently-deployed projects.
- Laravel records enough version/platform data at registration to show "agent X is running an old build" in the admin dashboard later, without designing that dashboard now.

## Non-goals

- Reverb/websocket auth for agents (tracked as a separate open item in `docs/plans/2026-07-11-course-inventory-scheduler-design.md`).
- Changing the pull-based task-claim (`TaskQueue`) or push-assign (`AssignmentService`) mechanics.
- mTLS or IP allowlisting.
- Hard protocol-version gating (rejecting an agent whose `protocol_version` doesn't match) — `protocol_version` is recorded for future use, not enforced yet.
- Admin dashboard UI for surfacing agent version/upgrade status — the data is captured here, the dashboard is a separate follow-up.

## Data model

Edit the existing `database/migrations/2026_07_12_000000_create_agent_tables.php` in place (no bolt-on migration, per this repo's migration rules):

```php
Schema::create('agents', function (Blueprint $table) {
    $table->id();
    $table->string('name')->unique();
    $table->string('api_token_hash', 64)->nullable()->unique();   // renamed from api_token; null until redeemed
    $table->string('enrollment_code_hash', 64)->nullable();       // null once redeemed / consumed
    $table->timestamp('enrollment_code_created_at')->nullable();
    $table->string('status', 32)->default('pending');             // was 'offline'
    $table->json('capabilities')->nullable();
    $table->json('metadata')->nullable();
    $table->timestamp('last_seen_at')->nullable();
    $table->timestamps();
});
```

- `api_token_hash` and `enrollment_code_hash` store only the SHA-256 hash of the **secret half** of a split `{id}|{secret}` token — never the plaintext, never the whole token.
- `AgentStatus` enum gains a `Pending` case: `Pending | Online | Busy | Offline`. Every agent row now exists (created by an admin) before any MacBook ever calls the API.
- `agent_tasks` is unchanged.
- **Deployment note**: `uat` already has real `agents` rows (this migration has likely already run there). Per CLAUDE.md's migration rules, the implementation plan must include a small incremental migration for UAT/production that renames `api_token` → `api_token_hash` and adds the new columns, plus any needed `migrations`-table correction — this spec edits the canonical `create_*` file for dev `migrate:fresh`, the incremental catch-up migration is an implementation-time artifact, not a second bolt-on left in the tree long-term.

## Enrollment & recovery flow

### Admin side (`Admin/Inventory/AgentsController.php` + `Agents.vue`, currently read-only — gains write actions)

- **Add Agent**: admin enters a name → `POST /admin/inventory/agents` creates the row (`status: Pending`), generates `{agent_id}|{32-char-secret}`, stores `sha256(secret)` in `enrollment_code_hash`, returns the plaintext code once for the admin to copy into the MacBook's config. Never persisted or logged in plaintext.
- **Reset enrollment** (also the lost-token recovery path — works on an agent in any status): `POST /admin/inventory/agents/{agent}/reset-enrollment` — immediately nulls `api_token_hash` (old token revoked right away; a lost token is treated as possibly compromised, not merely missing), generates a fresh enrollment code the same way, sets `status: Pending`. Any in-flight tasks assigned to that agent are released back to `Pending`, reusing the existing `AgentRegistry` offline-release logic (same path as the 120s stale sweep).

### Agent (MacBook) side

- `POST /api/agent/register` request body becomes `{code, capabilities, agent_version, protocol_version, platform}` — no `name` field and no `X-Agent-Enrollment-Secret` header; the code identifies which pre-created agent slot it belongs to. `agent_version`/`protocol_version`/`platform` are optional (a malformed/old client that omits them still enrolls); if present they're stored verbatim into the existing `metadata` json column — no new columns needed, `metadata` already exists on `agents` for exactly this kind of extensible, non-authorization data.
- Server parses `agent_id` out of the code, loads that `Agent`, `hash_equals()`s the secret against `enrollment_code_hash`. On match (inside one transaction): generates the real bearer token (`{agent_id}|{40-char-secret}`), stores its hash in `api_token_hash`, clears `enrollment_code_hash`/`enrollment_code_created_at` (single-use), sets `status: Online`, `last_seen_at: now`, merges any version/platform fields into `metadata`, returns `{token, policy}` (see Timing policy below) once.
- On mismatch, unknown id, or already-consumed code: `422` with one generic message — deliberately not distinguishing failure modes, to avoid leaking which case occurred.
- The `AGENT_ENROLLMENT_SECRET` config value and `X-Agent-Enrollment-Secret` header are removed entirely.
- `POST /api/agent/heartbeat` gains the same optional `agent_version`/`protocol_version`/`platform` fields (merged into `metadata` the same way) and returns `{status: "ok", policy}` instead of an empty ack. Other task endpoints are unchanged apart from the token-parsing change below.
- `protocol_version` is stored and available for the dashboard, but no hard version-gating logic is introduced here (there's only ever been one protocol version so far) — deferred until an actual incompatible second version exists to gate against.

## Token format, comparison, and transport

`AuthenticateAgent` middleware:

```php
public function handle(Request $request, Closure $next): Response
{
    if (app()->environment('production') && ! $request->secure()) {
        abort(403, 'HTTPS required.');
    }

    [$id, $secret] = explode('|', $request->bearerToken() ?? '', 2) + [null, null];
    $agent = $id ? Agent::find($id) : null;

    if (! $agent || ! $agent->api_token_hash || ! hash_equals($agent->api_token_hash, hash('sha256', (string) $secret))) {
        abort(401, 'Invalid agent token.');
    }

    $agent->forceFill(['last_seen_at' => now()])->save();
    $request->attributes->set('agent', $agent);

    return $next($request);
}
```

- Lookup is by numeric `id` (indexed, non-secret) instead of `WHERE api_token_hash = ?`; the only comparison against attacker-suppliable secret material is the `hash_equals()` call — matching Laravel Sanctum's own `id|secret` token pattern. This removes SQL equality on a hashed secret entirely.
- The `production`-only HTTPS gate fits the LAN/public split: agents hitting the public `zziippee.com` endpoint are always forced over TLS; local/UAT LAN boxes without a cert keep working over plain HTTP.
- The same `{id}|{secret}` shape and `hash_equals()` treatment applies to enrollment-code redemption.

## Timing policy (server-driven)

The offline threshold is currently a hardcoded default argument (`AgentRegistry::markOfflineInactiveAgents(int $inactiveSeconds = 120)`), and the agent-client spec independently hardcodes its own heartbeat/claim intervals against that number. Two independently-versioned, independently-deployed projects hardcoding the same assumption is exactly the kind of coupling that silently breaks when one side changes — so the value moves to config, and both `register` and `heartbeat` responses publish it:

- New `config/agents.php`: `heartbeat_interval` (default `45`), `claim_interval` (default `15`), `offline_after` (default `120`, replacing the hardcoded `120` in `AgentRegistry::markOfflineInactiveAgents()` — the method's default parameter reads from this config instead).
- Both `POST /api/agent/register` and `POST /api/agent/heartbeat` responses include:
  ```json
  {
      "policy": {
          "heartbeat_interval": 45,
          "claim_interval": 15,
          "offline_after": 120
      }
  }
  ```
- The client treats these as authoritative once received, but keeps its own local defaults for the very first boot (before any successful response) and if a future response ever omits the field — the server dictating timing shouldn't mean a malformed/older response can hang the client with no fallback.

## Error handling & edge cases

- Redeeming an already-consumed or unknown code → `422`, generic message, no enumeration of agent names/ids.
- Any authenticated call with a token whose agent was reset → `401`; the agent must re-run enrollment with the new code.
- Resetting an agent with in-flight tasks → tasks release to `Pending` via the existing `AgentRegistry` release path; no new release logic needed.
- Two machines racing to redeem the same code → clearing `enrollment_code_hash` happens in the same transaction as issuing the token, so the loser finds it already null and gets the generic `422`.
- A `Pending` agent that's never been redeemed has `last_seen_at = null`; `AgentRegistry::markOfflineInactiveAgents()` filters `last_seen_at < now() - offline_after`, which is `NULL` (not true) in Postgres for an unset timestamp regardless of the configured threshold, so unredeemed agents are correctly excluded from the stale-offline sweep. Verified against the existing query, no change needed there.

## Testing

- Pest feature tests: admin creates agent → code returned once → redeem succeeds → status `Online`; redeeming the same code again fails.
- Reset-enrollment: old token rejected immediately post-reset; new code redeems to a working new token; in-flight task released back to `Pending`.
- `AuthenticateAgent`: valid `id|secret` passes; tampered secret rejected; malformed token (no `|`) rejected; HTTP rejected under `production` env, allowed otherwise.
- Existing `AgentRegistry` / `TaskQueue` / heartbeat tests updated for the renamed column and new default status; no behavioral change expected there.
- `register`/`heartbeat` responses include `policy` sourced from `config('agents.*')`; changing config values changes the response without a code change.
- `register`/`heartbeat` with `agent_version`/`protocol_version`/`platform` present persists them into `metadata`; omitting them still succeeds (backward compatible with an older client).
