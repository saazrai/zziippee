---
name: ls vs Glob for directory listings
description: Use Glob tool instead of Bash(ls:*) due to space characters in project path
type: feedback
---

Use Glob tool instead of Bash commands for file discovery, and quote paths properly in Bash commands.

**Why:** The project path contains space characters (Library/Mobile Documents/...), which can cause Bash commands to fail or produce incorrect results if not quoted.

**How to apply:** 1) Prefer Glob tool for file discovery/pattern matching. 2) When using Bash commands, always quote paths containing spaces (e.g., `ls "/path/with spaces"`).
