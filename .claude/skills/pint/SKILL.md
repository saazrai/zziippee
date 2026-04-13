---
name: pint
description: Run Laravel Pint (PHP code formatter) and ESLint/Prettier on the frontend. Fixes code style across the project.
argument-hint: "[--test] [php|js|all]"
allowed-tools: Bash(./vendor/bin/pint*), Bash(npm run lint*), Bash(npm run format*)
disable-model-invocation: true
---

Run code formatting and linting based on the arguments.

## Arguments

$ARGUMENTS

## Rules

- No args or `all`: run both PHP and JS formatters
- `php`: `./vendor/bin/pint`
- `js`: `npm run format && npm run lint`
- `--test` or `test`: `./vendor/bin/pint --test` (check only, no changes)
- `php --test`: `./vendor/bin/pint --test`

## Default (no args) — run in sequence

1. `./vendor/bin/pint`
2. `npm run format`
3. `npm run lint`

Show a summary of files changed. If `--test` is used, list files that would be changed without modifying them.
