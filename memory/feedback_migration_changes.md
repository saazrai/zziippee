---
name: Migration Dev Changes
description: Always modify original migration files in development
type: feedback
---

Always modify original migration files in development.

**Why:** This ensures migrations match the actual database state and prevents drift between dev and production.

**How to apply:** When working on migrations, edit the original migration files directly rather than creating new ones for dev-only changes.
