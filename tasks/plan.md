# Implementation task plan

Source: docs/IMPLEMENTATION.md milestones. Approved plan: M0 (proposed 2026-12-09, started via /build).
Status values: TODO, DONE, BLOCKED (reason).

## M0 — Repo bootstrap, version pinning, Docker local DB, CI
Exit gate: build and test baseline passing locally.

| # | Task | Acceptance | Status |
|---|---|---|---|
| M0-1 | Local prerequisites | PHP extensions pdo_pgsql, pgsql, intl, gd, sodium loaded; Composer installed; Docker daemon running | DONE |
| M0-2 | Git baseline | Repo initialised; spec package committed unchanged; .gitignore excludes secrets and build output | DONE |
| M0-3 | Scaffold Laravel + React starter kit | Kit scaffolded in temp dir and merged; README.md, CLAUDE.md, docs/, PROGRESS.md preserved | DONE |
| M0-4 | docker-compose | Pinned postgres image with dev + test DBs, Mailpit; bound to 127.0.0.1; .env.example has no secrets | DONE |
| M0-5 | Adapt kit to contracts | UUID users/sessions; pgsql default; self-service account deletion removed; database queue; private storage; secure cookies; UTC app timezone | DONE |
| M0-6 | Tooling and scripts | `composer ci:check` = vp check (fmt+lint), tsc, Vitest, build, Pint, Larastan, PHPUnit; `npm run e2e` Playwright smoke at 360px with axe (PHPUnit kept instead of Pest) | DONE |
| M0-7 | Baseline tests | /up health; tests fail if not on PostgreSQL; auth tests pass with UUIDs; one component a11y test | DONE |
| M0-8 | CI config | Pipeline with Postgres service, composer audit, npm audit (GitLab CI) | DONE (verified locally in same image; no GitLab remote yet) |
| M0-9 | Records | docs/adr/0001-stack-and-tooling.md; PROGRESS.md with actual commands/results | DONE |

## M1 — Auth, roles, registry, audit, mobile shell
Exit gate: R01/R02/R09/R10 tests.

| # | Task | Acceptance | Status |
|---|---|---|---|
| M1-1 | Roles and disabling | Role tables, role middleware, disabled accounts lose access | DONE |
| M1-2 | Audit log | Append-only in DB; correlation ID; no personal content | DONE |
| M1-3 | Registry schema and registration | Pending resident created with account | DONE |
| M1-4 | Registry UI | Secretary CRUD/search/link; verify/reject under lock; own profile only | DONE |
| M1-5 | Admin accounts | Invite, roles, disable; last-admin guard | DONE |
| M1-6 | Staff MFA | Staff routes require confirmed 2FA | DONE |
| M1-7 | Shell and PWA | 360px shell, offline banner, SW public-only cache, logout clears caches | DONE |
| M1-8 | Seeder and e2e | Synthetic seed; Playwright role/offline/logout | DONE |

## Decisions (approved by user 2026-12-09: "yes everything")
- Conflict 1: registration creates pending resident row with given/family name (proposed).
- Conflict 2: Inertia page actions + /api JSON only for AI, notifications, insights, job polling (proposed).
- Conflict 3: Fortify 2FA columns on users, enforced for staff in M1 (proposed).
- CI platform: GitLab CI (chosen by Claude on 2026-12-09 after blanket approval; user may switch).
