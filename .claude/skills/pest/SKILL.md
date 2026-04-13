---
name: pest
description: Run Pest tests for this Laravel project. Supports filtering by file, group, or test name.
argument-hint: "[--filter=TestName] [path/to/test] [--coverage]"
allowed-tools: Bash(php artisan test*), Bash(./vendor/bin/pest*)
disable-model-invocation: true
---

Run the Pest test suite for this project using the arguments provided.

## Arguments

$ARGUMENTS

## Rules

- No args: `php artisan test`
- Filter by name: `php artisan test --filter=$ARGUMENTS`
- Specific file: `./vendor/bin/pest $ARGUMENTS`
- With coverage: `php artisan test --coverage`
- Parallel: `php artisan test --parallel`

Choose the most appropriate command based on $ARGUMENTS. If $ARGUMENTS contains a file path, use `./vendor/bin/pest`. If it looks like a test name or class name, use `--filter`.

## Project test structure

- `tests/Unit/` — unit tests
- `tests/Feature/` — feature/integration tests
- Uses Pest v4 with pest-plugin-laravel v4
- PHPUnit 12 under the hood

Always show full output. On failure, identify the failing assertion and suggest a fix.
