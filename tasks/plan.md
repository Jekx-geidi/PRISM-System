# Implementation task plan

Source: docs/IMPLEMENTATION.md milestones. Approved plan: M0 (proposed 2026-12-09, started via /build).
Status values: TODO, DONE, BLOCKED (reason).

## M0 — Repo bootstrap, version pinning, Docker local DB, CI
Exit gate: build and test baseline passing locally.

| # | Task | Acceptance | Status |
|---|---|---|---|
| M0-1 | Local prerequisites | PHP extensions pdo_pgsql, pgsql, intl, gd, sodium loaded; Composer installed; Docker daemon running | BLOCKED (awaiting user: php.ini edit + Composer install permission; Docker Desktop not running) |
| M0-2 | Git baseline | Repo initialised; spec package committed unchanged; .gitignore excludes secrets and build output | DONE |
| M0-3 | Scaffold Laravel + React starter kit | Kit scaffolded in temp dir and merged; README.md, CLAUDE.md, docs/, PROGRESS.md preserved | TODO (needs M0-1) |
| M0-4 | docker-compose | Pinned postgres image with dev + test DBs, Mailpit; bound to 127.0.0.1; .env.example has no secrets | TODO (needs M0-1) |
| M0-5 | Adapt kit to contracts | UUID users/sessions; pgsql default; self-service account deletion removed; database queue; private storage; secure cookies; UTC app timezone | TODO |
| M0-6 | Tooling and scripts | `composer check` (Pint, Larastan, Pest); `npm run check` (lint, types, Vitest, build); Playwright smoke at 360px with axe | TODO |
| M0-7 | Baseline tests | /up health; tests fail if not on PostgreSQL; auth tests pass with UUIDs; one component a11y test | TODO |
| M0-8 | CI config | Pipeline with Postgres service, composer audit, npm audit (platform pending user decision) | TODO (needs CI platform decision) |
| M0-9 | Records | docs/adr/0001-stack.md; PROGRESS.md with actual commands/results | TODO |

## Open decisions awaiting user (from M0 review)
- Conflict 1: registration creates pending resident row with given/family name (proposed).
- Conflict 2: Inertia page actions + /api JSON only for AI, notifications, insights, job polling (proposed).
- Conflict 3: Fortify 2FA columns on users, enforced for staff in M1 (proposed).
- CI platform: GitHub Actions / GitLab CI / none.
