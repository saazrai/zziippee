---
name: migration-dev-changes
description: Always modify original migration files in development rather than creating new migrations
type: feedback
---

**Rule:** Never create new migrations in development. Always modify the original migration file.

**Why:** Creating new migrations in development creates unnecessary migration files that should have been part of the original migration. This keeps the migration history clean and avoids having to run unnecessary migrations in production.

**How to apply:** When adding a column or change to a table that already has a migration file, edit that original migration file instead of running `php artisan make:migration` to create a new one.
