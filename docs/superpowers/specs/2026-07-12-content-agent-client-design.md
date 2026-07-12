# Content Agent Client (MacBook) — Registration & Communication Design

*2026-07-12*

**Scope note**: this describes a project that lives *outside* the zziippee repo (a Python client running on Content Agent MacBooks). It is written here for convenience and is meant to be copied into that project's own repo. It covers **registration and communication only** — how the agent enrolls, authenticates, heartbeats, and exchanges tasks with the Laravel backend. How a task is actually performed (the AI generation/validation/regeneration work itself) is explicitly out of scope; `execute_task()` is a pluggable stub.

## Problem

Content Agents are MacBooks (M1/M3 Max) on the operator's LAN that need to: enroll themselves against the Laravel backend using the per-machine enrollment codes from the companion spec (`2026-07-12-content-agent-enrollment-design.md`), stay authenticated across restarts, report liveness, and pull/execute/report on tasks — all while surviving reboots, network blips, and long-running task execution without losing work or getting incorrectly marked offline.

## Assumptions (from the Laravel-side specs)

- Enrollment: `POST /api/agent/register` takes `{code, capabilities}`, returns a one-time `{id}|{secret}` bearer token. The code is single-use.
- All subsequent calls use `Authorization: Bearer {id}|{secret}`.
- Backend marks an agent `Offline` and releases its task after 120s without any authenticated request (`AgentRegistry::markOfflineInactiveAgents`).
- Task API: `POST /api/agent/heartbeat`, `POST /api/agent/tasks/claim`, `POST /api/agent/tasks/{id}/start`, `POST /api/agent/tasks/{id}/result` (per `docs/plans/2026-07-11-course-inventory-scheduler-design.md` §10).
- One active task per agent (backend's `AssignmentService` assumption).
- HTTPS is enforced by the backend when talking to production; plain HTTP is allowed for local/UAT LAN targets.

## Non-goals

- Task execution logic (AI generation/validation/regeneration) — pluggable, designed separately.
- Capability *auto-detection* — capabilities are a static, operator-edited local config.
- Google Sheets write-back credentials — explicitly flagged as a separate open question in the backend design doc, not addressed here.
- Private per-agent Reverb channel auth — deferred; this spec uses a public nudge channel instead (see below).

## Process model, enrollment, credential storage

- **Packaging**: installed as a `launchd` `LaunchAgent` (`~/Library/LaunchAgents/com.saazacademy.content-agent.plist`) with `RunAtLoad` + `KeepAlive`, so it starts on login and auto-restarts on crash. Enabling an agent is: install the plist once, drop in an enrollment code once — nothing manual after that.
- **First-run enrollment**, on every startup:
  1. Check macOS Keychain (via the `keyring` package, service name `content-agent`) for a stored bearer token.
  2. **Token found** → skip straight to the main loop.
  3. **No token** → look for a one-time enrollment code at `~/.content-agent/enrollment_code` (or an env var). POST `{code, capabilities}` to `/api/agent/register`. On success, store the returned token in Keychain immediately, then delete the local enrollment-code file so it can't be reused or leaked at rest.
  4. **No token and no code** → log an actionable error ("no enrollment code found at ~/.content-agent/enrollment_code") and exit non-zero; `launchd`'s `ThrottleInterval` prevents a restart hot-loop.
- **Capabilities**: a static local config dict (e.g. `{"platform": "macos-arm64", "chip": "M3 Max", "ram_gb": 64}`), edited by the operator, sent at register/heartbeat time. No detection logic.
- The bearer token and enrollment code are never written to disk in plaintext and never logged.

## Heartbeat & task communication

- **Main loop** (single active task at a time, matching the backend's one-task-per-agent assumption):
  1. Idle: poll `POST /api/agent/tasks/claim` every ~15s.
  2. On a claimed task: `POST /api/agent/tasks/{id}/start`, hand off to `execute_task(task) -> result` (out of scope), then `POST /api/agent/tasks/{id}/result` with `{status: "completed", counts, summary}` or `{status: "failed", error}`.
  3. Return to idle polling.
- **Heartbeat timer**, independent of the main loop's state: `POST /api/agent/heartbeat` every ~45s (well under the backend's 120s stale threshold). This runs *during* task execution too — `execute_task` can take minutes, and no other endpoint is hit in that window, so without an explicit heartbeat the backend would mark the agent offline and reassign its in-flight task mid-execution.
- **Reverb nudge**: subscribes (pusher-js-protocol client) to a **public**, unauthenticated `tasks-available` channel using Reverb's public app key — no bearer token involved, no Laravel-side auth changes required. On a nudge message, trigger an immediate claim attempt instead of waiting for the next poll tick. Websocket disconnects reconnect with exponential backoff; REST polling is unaffected by socket state either way, so a dead socket only costs latency (loses the "immediate" nudge), never correctness.

## Error handling & resilience

- Network failures on heartbeat/claim/poll: exponential backoff (5s → 60s cap), logged locally, loop retries indefinitely — the process never crashes on a network blip.
- A completed task's `result` POST failing transiently is retried with the same backoff *before* being discarded — a finished unit of (potentially expensive) work is not silently dropped.
- If `result` eventually succeeds but the server reports the task is no longer assigned to this agent (reclaimed by the 120s stale sweep after a long outage), log a warning and discard — this is an already-handled backend outcome, not an agent-side bug to work around.
- `SIGTERM` (launchd stop) while a task is mid-`execute_task`: let it finish and attempt to report the result within a grace period; if it can't finish in time, exit anyway. The backend's stale sweep reclaims the orphaned task after 120s — the agent doesn't need to explicitly release it.

## Logging

- Structured JSON lines to `~/Library/Logs/content-agent/agent.log`, size-rotated.
- Bearer token and enrollment code are never logged, mirroring the Laravel side never persisting them in plaintext.

## Testing (pytest)

- Enrollment flow against a mocked HTTP server (success, invalid/already-used code, no-code-no-token exit path).
- Keychain storage via `keyring`'s in-memory test backend.
- Retry/backoff timing (heartbeat, claim, result submission).
- Idle → claim → running → result state machine, including the "reclaimed by server" discard path.
- Reverb reconnect behavior (mocked socket).
- No live Laravel or Reverb instance required for any test.
