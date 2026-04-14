---
name: Prefer dedicated tools over Bash for file operations
description: Default to Read/Glob/Grep for file ops, only use Bash when no dedicated tool exists
type: feedback
---

**Rule:** Default to Read/Glob/Grep for all file operations. Only reach for Bash when there's genuinely no dedicated tool available.

**Why:** 
- Dedicated tools (Read, Glob, Grep) are safer, more reliable, and provide better user experience
- Bash commands with file paths containing spaces trigger security heuristics (backslash-escaped whitespace)
- Dedicated tools are purpose-built and don't have these path-escaping issues

**How to apply:** 
- File reading → Use `Read`
- File searching by pattern → Use `Glob`
- Content searching → Use `Grep`
- Only use `Bash` for system commands, terminal operations, or when no dedicated tool exists
