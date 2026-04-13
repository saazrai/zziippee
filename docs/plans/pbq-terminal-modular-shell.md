
# Plan: PBQ modular simulated terminal

## ⚠️ Authoritative Scope for Next Implementation

For the upcoming implementation PR:

- **Section C (Single-phase extraction spec)** is the ONLY source of truth.
- **Section A (Phased plan)** is a roadmap AFTER extraction is complete.
- **Section B (Production-grade spec)** is a future vision (v3+), NOT part of current work.

Implementers MUST follow Section C only.

---

## Context

The PBQ terminal today combines UI (`PBQTerminalModal.vue`) with command matching, built-ins (ping, nmap, ifconfig, …), and host policy in one place. The goal is a **maintainable, data-driven shell**: one Vue component for chrome, **TypeScript modules** for parsing and per-command behavior, **JSON** for scenario maps and overrides, with a **migration path** from the existing `commands[]` regex format.

**References:** `resources/js/components/PBQ/PBQTerminalModal.vue`, `resources/js/types/pbq.ts`, `public/data/CYSA1.json`.

---

## Goals

1. **Single UI surface** — scrollback, prompt/`hostname`, input, history, clear, instant/typewriter output stay in one Vue component.
2. **Modular execution** — tokenize once; dispatch by verb; each heavy command (ping, nmap, …) lives in its own module with unit tests.
3. **Flexible JSON** — maps (`hosts` / `ping_targets`), messages, optional declarative `commands` rows (verb + engine + flags + responses); legacy regex rows still load until migrated.
4. **Realistic flags** — e.g. `ping -c N host` affects number of simulated reply lines; bounds and errors match bash-ish expectations where useful.

**Non-goals (v1):** real subprocess execution, full GNU option parsing (`--option=value` everywhere), arbitrary scripting.

---

## Backward Compatibility Contract (MANDATORY)

Phase 1 must preserve **100% of existing PBQTerminalContent behavior**. The following fields MUST be supported via TerminalExecutionContext without removal or behavior change:

- ping_targets
- builtins
- additional_shell_verbs
- errorMessages
- clearCommand
- hostname / prompt

No feature or toggle from existing PBQs should break during extraction.

---

## Target architecture

**Extraction baseline (Section C) and shared layout:**

```
resources/js/terminal/
  resolve.ts
  tokenize.ts
  registry.ts
  normalizeConfig.ts
  types.ts
  commands/
  legacy/
  // shared helpers as needed (e.g. hostResolve.ts, formatPing.ts)
```

**Phase 2 (Section A):** add `parseFlags.ts` as the **generic** flag parser module. Until then, keep **existing ad hoc** flag handling (e.g. ping) unchanged inside command modules.

**Optional:** `index.ts` may re-export `resolveTerminalLine` / `normalizeTerminalConfig` for cleaner imports.

`PBQTerminalModal.vue` must not contain command-resolution logic beyond **calling the engine** (send input, render `TerminalResult`, handle scrollback/history/`clear` UI). **No** large `tryBuiltin*` blocks in the component after extraction.

---

## Type additions (TypeScript)

Extend or parallel `PBQTerminalContent` in `pbq.ts` (or `terminal/types.ts` + narrow at boundary):

- **`TerminalMapName`** / `maps: Record<string, Record<string, string>>`.
- **`DeclarativeCommand`** — `verb`, optional `engine`, `host_map`, `flags` spec, `responses` keyed by outcome (`public`, `unknown`, `internal`, `usage`, …).
- **`ParsedLine`** — `verb`, `tokens`, `flags: Record<string, unknown>`, `positionals: string[]`.
- **`TerminalResult`** — `{ lines: string[]; isError: boolean }`.

Keep **existing** `commands?: PBQTerminalCommandDef[]` during transition; `normalizeConfig` produces internal unified shape.

### Pre-Implementation Requirements (MANDATORY)

1. **TerminalResult scope (strict)**
   - MUST remain minimal:
     `{ lines: string[]; isError: boolean }`
   - Do NOT introduce `exitCode` in this phase

2. **Vue reactive state audit**
   - Review all `tryBuiltin*` and related helpers in `PBQTerminalModal.vue`
   - Identify usage of:
     - `this.*`
     - `ref()`, `reactive()`
     - direct mutation (e.g., pushing to arrays)
   - Refactor so all command logic:
     - returns `TerminalResult`
     - does NOT mutate Vue state directly

3. **Host resolution decision table (REQUIRED BEFORE CODING)**

   Define behavior in `hostResolve.ts` BEFORE implementation:

   | Input Type        | Condition                          | Result Type | Behavior |
   |------------------|------------------------------------|-------------|----------|
   | Internal host    | Exists in `maps.hosts`             | internal    | Use mapped IP |
   | Public host      | Not in map, valid domain (e.g. .com) | public      | Apply public policy |
   | Unknown host     | Not in map, not resolvable         | unknown     | Return error |
   | Malformed input  | Invalid hostname/IP format         | invalid     | Return usage/error |

   This table MUST define:
   - resolution type
   - output behavior
   - error messages

---

## Pre-Phase 1 Audit (REQUIRED)

Before extracting built-ins, audit `PBQTerminalModal.vue` for any command helpers (`tryBuiltin*`, `tryMatchCommand`) that **read or mutate Vue reactive state** (e.g., `this.*`, `ref`, `reactive`, pushing to arrays).

- If helpers are **pure** → safe to move as-is.
- If helpers **read props/state** → pass via `TerminalExecutionContext`.
- If helpers **mutate UI state** → refactor to return `TerminalResult` only; the Vue component handles rendering and state updates.

Do not start Phase 1.3 until all command helpers are side-effect free.

---

## Phase 1 — Extract without behavior change

| Step | Task | Done when |
|------|------|-----------|
| 1.1 | Create `resources/js/terminal/types.ts` with `ParsedLine`, `TerminalResult`, `TerminalExecutionContext` (config + maps + messages). | Types compile. |
| 1.2 | Implement `tokenize.ts` (trim, collapse spaces, split; no quoted strings in v1 — split on whitespace only). | Unit tests for basic lines. |
| 1.3 | Move **current** `tryMatchCommand` logic into `resolve.ts` calling **existing** functions moved verbatim into `commands/*.ts` (ping, nmap, …) — behavior copy-paste, minimal refactor. | CYSA1 terminal behaves identically in manual smoke test. |
| 1.4 | `PBQTerminalModal.vue` calls `resolveTerminalLine(line, ctx)` only. | No command-resolution logic remains in the modal beyond calling the engine. |

**Acceptance:** No user-visible change; all existing JSON PBQs work.

---

## Golden Parity Test (REQUIRED)

Create a fixed test file:

`tests/js/terminal/golden.test.ts`

Note:
- `ping -c` tests are part of Phase 2 and should be skipped during Phase 1 validation
- `clear` is validated via component/session state or a dedicated test hook, not only `TerminalResult` text (engine may return a sentinel; UI clears scrollback)

Include a deterministic set of commands (based on CYSA1 or primary PBQ):

```
ping candymancarl.local
ping -c 2 candymancarl.local
nmap candymancarl.local
ifconfig
unknowncmd
clear
```

All outputs must match pre-refactor behavior exactly.

---

## Phase 2 — Flag parsing for ping

Introduce the **generic `parseFlags` module** (`parseFlags.ts`) in this phase. Until Phase 2 lands, extraction (Section C) keeps **existing ad hoc** flag handling inside command modules unchanged.

| Step | Task | Done when |
|------|------|-----------|
| 2.1 | Add `parseFlags(tokens, spec) -> { flags, positionals, errors }` with spec: short key, optional long name, `int` + min/max/default. | Tests: `-c 4`, `-c4` (if supported), missing value, non-int, out of range. |
| 2.2 | `commands/ping.ts` uses `count` from flags; `formatPing.ts` emits **N** reply lines + stats footer. | `ping -c 2 host` shows 2 ICMP lines for internal host. |
| 2.3 | Unknown flags: per-command `unknownFlagBehavior` default `error` with template `ping: invalid option -- 'x'`. | Test coverage. |

**Acceptance:** Internal ping respects `-c`; policy paths (public/unknown) unchanged; defaults match current default count (e.g. 4) if `-c` omitted.

Note: nmap is NOT included in Phase 2. It will be implemented in Phase 3 after declarative JSON is stabilized.

---

## Phase 3 — Declarative JSON (v2) + normalizer

| Step | Task | Done when |
|------|------|-----------|
| 3.1 | Define v2 JSON subset in `pbq.ts` (optional `maps`, `messages`, `terminal_commands` or extend `PBQTerminalContent`). | Schema documented in this file’s appendix or inline JSDoc. |
| 3.2 | normalizeConfig.ts — if both legacy `commands` (regex) and v2 `terminal_commands` exist, execute **v2 first, then fallback to legacy**. This guarantees new behavior overrides old while preserving backward compatibility. | One fixture JSON loads and precedence tests pass. |
| 3.3 | Port **CYSA1** terminal section to v2 (or hybrid: v2 maps + declarative ping/nmap, responses for scans). | Parity test: same outputs for golden commands list. |
| 3.4 | Remove dead code paths from modal; keep `legacy/matchRegexCommands.ts` until all PBQs migrated. | Grep shows no duplicate ping logic in `.vue`. |

**Acceptance:** CYSA1 (or primary terminal PBQ) authored in v2; legacy still works for any unmigrated data.

---

## nmap Design Decision (REQUIRED)

nmap output must be **data-driven from JSON**, not synthesized.

- If `scans` or equivalent data exists → render from JSON
- If missing → return a minimal deterministic fallback (no randomness)

The engine handles:
- target resolution
- formatting

JSON remains the source of truth for scan results.

---

## Phase 4 — Hardening and docs

| Step | Task | Done when |
|------|------|-----------|
| 4.1 | Unit tests: `hostResolve`, `formatPing`, registry dispatch, legacy regex adapter. | CI green. |

Create/update: docs/PBQ-TERMINAL.md — include v2 schema, examples, and migration guide.

Regex safety (future): enforce max pattern length (e.g., 256 chars) and avoid nested quantifiers. Full ReDoS protection deferred to v2.

Runtime validation (v1): perform minimal checks at load time (e.g., required fields like hostname, maps shape). Defer full schema validation (e.g., Zod) to v2.

---

## Example v2 JSON fragment (author reference)

```json
{
  "type": "terminal",
  "hostname": "server1",
  "maps": {
    "hosts": {
      "candymancarl.local": "192.168.1.20"
    }
  },
  "messages": {
    "ping_public": "ICMP to public hosts is blocked.",
    "cmd_not_found": "bash: {{verb}}: command not found"
  },
  "terminal_commands": [
    {
      "verb": "ping",
      "engine": "ping",
      "host_map": "hosts",
      "flags": {
        "c": { "long": "count", "type": "int", "min": 1, "max": 10, "default": 4 }
      },
      "responses": {
        "public": { "text_key": "ping_public", "isError": true },
        "unknown": { "template": "ping: {{target}}: Name or service not known", "isError": true }
      }
    }
  ]
}
```

*`host_map` is stable; other fields follow `pbq.ts`.*

---

## Risks and mitigations

| Risk | Mitigation |
|------|------------|
| Regression on regex-only PBQs | Phase 1 parity + golden command list test; keep legacy adapter until migrated. |
| Over-flexible JSON hard to validate | Add Zod or JSON Schema in CI for terminal payload subset. |
| Exam integrity vs random output | Engines default deterministic; document no randomness in exam mode. |

---

## Suggested execution order for an agent

1. Phase 1 (extract + wire modal).  
2. Phase 2 (ping `-c`).  
3. Phase 3.1–3.2 (types + normalizer + one fixture).  
4. Phase 3.3 (CYSA1 port).  
5. Phase 3.4 + Phase 4.

---

## Completion checklist

- [ ] `resources/js/terminal/` exists with `resolve.ts`, `tokenize.ts`, `registry.ts`, `normalizeConfig.ts`, `types.ts`, `commands/`, `legacy/` (+ shared helpers as needed)
- [ ] `PBQTerminalModal.vue` delegates resolution to the terminal module; **no command-resolution logic** beyond calling the engine
- [ ] `ping -c N` works for internal hosts with bounded N
- [ ] CYSA1 (or designated PBQ) uses v2 config with parity
- [ ] Legacy regex `commands` still supported or all data migrated
- [ ] Unit tests cover tokenizer, flags, ping formatter, host resolve
- [ ] Author-facing example committed (this plan + short doc cross-link)

# Plan: PBQ Modular Simulated Terminal (Production-Grade Spec)

⚠️ This section is FUTURE DESIGN (v3+). Do NOT implement during current extraction phase.

## Purpose

This document defines a **production-grade, modular, extensible terminal simulation engine** for PBQ scenarios. It is designed to:

- Mimic **real bash behavior closely enough for exams (CySA+, Pentest+, etc.)**
- Support **stateful scenarios (scan → discover → act)**
- Be **fully modular** (add commands/features without breaking existing ones)
- Be **data-driven** (JSON controls behavior, not hardcoded logic)
- Be **testable and deterministic**

---

# Core Design Principles

1. **Single UI (Vue)** → Rendering only
2. **Execution Engine (TypeScript)** → Parsing + dispatch
3. **Environment Model (JSON)** → Defines reality
4. **Session State** → Tracks user progress
5. **Commands = Plug-ins** → Fully isolated modules

---

# Folder Structure (Final)

```
resources/js/terminal/
  index.ts
  types.ts
  resolve.ts
  registry.ts
  tokenize.ts
  parseFlags.ts
  pipes.ts
  state.ts
  env/
    hostResolve.ts
    filesystem.ts
  commands/
    ping/
      index.ts
      engine.ts
      formatter.ts
      schema.ts
    nmap/
    grep/
    cat/
    ls/
    whoami/
    history/
  legacy/
    matchRegexCommands.ts
  normalizeConfig.ts
```

---

# Core Types (MANDATORY)

## ParsedLine

```ts
ParsedLine {
  verb: string
  tokens: string[]
  flags: Record<string, any>
  positionals: string[]
  raw: string
}
```

---

## TerminalResult

```ts
TerminalResult {
  lines: string[]
  isError: boolean
}
```

---

## TerminalSessionState

```ts
TerminalSessionState {
  last_exit_code: number
  history: string[]
  current_user: string
  current_host: string
  privilege_level: "user" | "root"
  scanned_ports: Record<string, number[]>
}
```

---

## Environment

```ts
Environment {
  hosts: Record<string, Host>
  filesystem: Record<string, string>
  config: TerminalConfig
}
```

---

## Host

```ts
Host {
  hostname: string
  ip: string
  open_ports?: number[]
  services?: Record<number, string>
  firewall?: {
    allow_icmp?: boolean
    blocked_ports?: number[]
  }
}
```

---

## CommandContext

```ts
CommandContext {
  parsed: ParsedLine
  env: Environment
  state: TerminalSessionState
  stdin?: string
}
```

---

## CommandHandler Interface

```ts
interface CommandHandler {
  execute(ctx: CommandContext): TerminalResult
}
```

---

# Execution Flow

```
User Input
→ tokenize()
→ parseFlags()
→ split pipes
→ execute left
→ pass stdout as stdin to right
→ update state
→ return result
```

---

## normalizeTerminalConfig Execution

normalizeTerminalConfig MUST run:

- once per PBQ load
- memoized if config unchanged

Avoid re-running per command execution.

---

# Tokenizer Requirements (CRITICAL)

Must handle:

- Multiple spaces
- Leading/trailing spaces
- Flag order independence
- Empty input
- Quoted strings are NOT supported in v1 (explicit non-goal)

Example (ALL valid):

```
ping -c 4 host
ping host -c 4
ping    -c   4    host
```

---

# Flag Parsing Rules

Support:

- `-c 4`
- `-c4`
- Any order

Errors:

```
ping -c
→ option requires an argument -- 'c'

ping -z
→ invalid option -- 'z'
```

---

# Exit Codes (MANDATORY)

| Scenario | Code |
|--------|------|
| Success | 0 |
| General error | 1 |
| Invalid usage | 2 |
| Command not found | 127 |

Implement:

```
echo $?
```

---

# Pipe Support (MINIMAL V1)

## Logic

```
split line by "|"
execute left
pass output → stdin of right
```

---

## Requirements

- Only single pipe required (v1)
- Commands must support `stdin`
- Pipe passes newline-joined output: stdin = lines.join("\n")

---

# Virtual Filesystem

## JSON Example

```
filesystem: {
  "/etc/passwd": "...",
  "/var/log/auth.log": "...",
  "/home/user/file.txt": "..."
}
```

---

## Commands Using FS

- cat
- ls
- grep

---

## Edge Cases

```
cat missing.txt → No such file
cat /etc → Is a directory
```

---

# Command Design Pattern

Each command MUST follow:

```
index.ts      → handler
engine.ts     → logic
formatter.ts  → output
schema.ts     → flags
```

---

## help Command Strategy

help output should be **auto-generated from registered commands**, using optional metadata:

```
CommandDefinition {
  verb: string
  description?: string
}
```

If description is missing, fallback to generic text.

---

## Standard Error Templates

```
bash: {{verb}}: command not found
ping: invalid option -- '{{flag}}'
ping: option requires an argument -- '{{flag}}'
```

---

## Message Templating Rules

Use **mustache-style templates only**:

- `{{verb}}`
- `{{target}}`

Do NOT mix `$VAR` and `{{var}}` formats.

---

# Required Commands (v1)

| Command | Behavior |
|--------|--------|
| ping | -c support, ICMP logic |
| nmap | port scan from env |
| cat | read filesystem |
| ls | list directory |
| grep | filter stdin/file |
| whoami | return user |
| history | return state |

---

# Session State Updates

Every command must:

- update `history`

---

# Ctrl+C Behavior

On interrupt:

```
^C
```

Reset prompt.

---

# Scenario Config

```
terminal_config: {
  user: "analyst",
  hostname: "soc-01",
  allow_sudo: false,
  disabled_commands: ["curl"],
  command_delay_ms: {
    nmap: 1500
  }
}
```

---

# Disabled Commands

Must behave as:

```
bash: curl: command not found
```

---

# Objectives (Future Support)

```
objectives: [
  {
    id: "scan",
    validation: {
      type: "state",
      expected: { scanned_ports: { target: [22] } }
    }
  }
]
```

---

# Edge Cases (MANDATORY COVERAGE)

## Parsing
- multiple spaces
- empty input

## Commands
- unknown command
- missing args
- invalid flags

## Pipes
- empty output
- grep no match

## Filesystem
- file not found
- permission denied

## Network
- unknown host
- ICMP blocked

---

# Testing Requirements

Create test set:

```
ping host
ping -c 4 host
ping host -c 4
ping -c
ping -z
cat missing.txt
nmap target | grep open
echo $?
nmap target
ping -c 2 host
nmap target | grep open
history
```

---

# Implementation Order

1. Tokenizer
2. Command interface + registry
3. ping
4. exit codes
5. pipes
6. filesystem
7. grep
8. nmap

---

# Final Goal

Transform system from:

```
command → response
```

into:

```
command → parsed → validated → executed against environment → updates state → returns realistic output
```

---

# Key Insight

This is NOT a terminal.

This is a **simulation engine for cybersecurity training**.

Design everything for:
- extensibility
- realism
- determinism
- modularity
# PBQ Terminal Engine — Implementation Spec (Single Phase)

## Purpose

This document defines what must be implemented **now** for the PBQ terminal refactor.

Goal:
- Extract terminal logic from Vue
- Preserve 100% backward compatibility
- Introduce modular command handling
- Prepare for future extensibility (without implementing it now)

---

## Scope (What MUST be implemented)

### 1. Extract Execution Engine

Move all command logic out of `PBQTerminalModal.vue` into:

```
resources/js/terminal/
  resolve.ts
  tokenize.ts
  registry.ts
  normalizeConfig.ts
  types.ts
  commands/
  legacy/
  // shared helpers as needed (e.g. hostResolve.ts, formatPing.ts)
```

Vue should:
- Send input → engine
- Render output
- **No command-resolution logic** beyond calling the engine (orchestration stays in `terminal/*`)

---

### 2. Tokenizer (STRICT RULES)

- Trim input
- Collapse multiple spaces
- Split by whitespace
- Extract:
  - verb
  - tokens

### NOT supported (v1)
- Quoted strings
- Escaping

---

### 3. Command Dispatch


Flow:

```
input → tokenize → resolve → registry → command handler
```

Note:
- **`parseFlags.ts` (generic module) is NOT part of this extraction phase** — it is introduced in **Phase 2 (Section A)**.
- Extraction may keep **existing ad hoc** flag handling (e.g. ping) unchanged inside command modules until Phase 2 replaces it with the generic parser.

---

### 4. TerminalResult (MANDATORY STRUCTURE)

```ts
TerminalResult {
  lines: string[]
  isError: boolean
}
```

### UI Integration

- Vue renders using: `lines.join("\n")`
- no exitCode in this phase.

---

### 5. Backward Compatibility (CRITICAL)

The system MUST support all existing fields:

- ping_targets
- builtins
- additional_shell_verbs
- errorMessages
- clearCommand
- hostname / prompt

No behavior change allowed.

---

### 6. Legacy + New Handling (MANDATORY RULE)

If both exist:

- Attempt TypeScript registry handler (extracted command module, not v2 JSON)
- If handled → return result
- Else → fallback to legacy regex system

If same verb exists in both:
- New handler wins
- Legacy is NOT executed

---

### 7. Normalization

All configs must normalize to one structure:

- `ping_targets` → `maps.hosts` (default map when `maps` not provided)
- Commands must ONLY use normalized maps

---

### 8. Initial Commands (ONLY THESE)

Implement by extraction (no redesign):

- ping
- nmap
- ifconfig
- nslookup
- whoami
- help

Behavior must match existing system exactly.

---

### 9. Golden Test (MANDATORY)

Create:

```
tests/js/terminal/golden.test.ts
```

Test:

```
ping candymancarl.local
nmap candymancarl.local
ifconfig
unknowncmd
clear
```

Expected:
- EXACT same output as current system for commands that produce `TerminalResult` text

Note:
- **`clear`** is validated via **component/session state** or a **dedicated test hook**, not only `TerminalResult` text (the engine may return a sentinel; the UI clears scrollback).

---

### 10. Help Behavior

- Must remain unchanged
- Do NOT redesign

---

## Out of Scope (DO NOT IMPLEMENT NOW)

The following are intentionally excluded:

- Pipe support (`|`)
- Virtual filesystem (cat, ls, grep)
- echo $?
- Session state tracking
- Ctrl+C behavior
- **Generic `parseFlags` module** (Phase 2, Section A); extraction keeps existing ad hoc flag handling unchanged until then
- Declarative v2 JSON system
- Zod/schema validation
- Command metadata / auto-help
- Multi-line structured output beyond current behavior

These belong to future phases.

---

## Key Rule

Do NOT improve behavior.

This phase is **extraction + stabilization only**.

---

## Final Outcome

After implementation:

- Vue is clean (UI only)
- Commands are modular
- Behavior is unchanged
- System is ready for future expansion

---

## Summary

This is NOT a rewrite.

This is a **safe extraction layer** that enables future improvements.

Nothing more.