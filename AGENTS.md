# AGENTS.md

*Version 1.0 · Last updated 2026-07-12*

Guidance for Codex-style and other AI coding agents working in this repository.

**The canonical AI operating guide is [CLAUDE.md](CLAUDE.md).** It is agent-agnostic despite the filename — follow it exactly: project overview, stack, commands, directory map, coding rules, **migration rules (critical)**, forbidden practices, feature workflow, and PR checklist.

Deeper documentation (architecture, domain model, testing, standards, onboarding, troubleshooting) is indexed in [CLAUDE.md § Documentation Map](CLAUDE.md#documentation-map) and lives in `docs/`. Agent-specific working practices (how to explore, search, modify, and verify): [docs/AI_AGENT_GUIDE.md](docs/AI_AGENT_GUIDE.md).

Non-negotiables, restated for skimmers:

1. TDD — failing test before implementation, always.
2. Migrations — edit the original `create_*_table` file; never create `add_x_to_y` bolt-ons; never `migrate:fresh` UAT/production.
3. Quality gate before done: `./vendor/bin/pest && php artisan pint --test && ./vendor/bin/phpstan` (+ `npm run lint && npm run test && npm run build` when JS is touched).
4. Web controllers return Inertia; API controllers return JSON. Business logic lives in `app/Services/`.

This file intentionally contains no further detail — a single source of truth prevents the drift this file previously suffered from.
