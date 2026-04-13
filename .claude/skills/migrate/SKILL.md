---
name: migrate
description: Run Laravel migrations for this project. Supports optional flags like --fresh, --seed, --rollback. Uses PostgreSQL (zziippee).
argument-hint: "[--fresh] [--seed] [--rollback] [--step=N]"
allowed-tools: Bash(php artisan migrate*)
disable-model-invocation: true
---

Run the appropriate Laravel migration command based on the arguments provided.

## Arguments

$ARGUMENTS

## Rules

- Default (no args): `php artisan migrate`
- `--fresh` or `fresh`: `php artisan migrate:fresh`
- `--fresh --seed` or `fresh seed`: `php artisan migrate:fresh --seed`
- `--seed`: `php artisan migrate --seed`
- `--rollback`: `php artisan migrate:rollback`
- `--rollback --step=N`: `php artisan migrate:rollback --step=N`
- `--status`: `php artisan migrate:status`

## Seeder context

The main seeder is `DatabaseSeeder`. Domain-specific seeders live in `database/seeders/`.

Always show the full output. If a migration fails, show the error clearly and suggest a fix.
