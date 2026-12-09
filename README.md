# Project PRISM — MVP engineering package
Paknaan Resident Information and Smart Management Sy | v0.1 proposed baseline | 2026-12-09

Mobile-first Laravel PWA for Barangay Paknaan only. This is a specification package, not a running application or approved government policy. All workflows and targets require stakeholder validation.

## Start here
1. Read CLAUDE.md, BRD and PRD.
2. Resolve blocking decisions in docs/DECISIONS.md before real-data deployment.
3. Implement milestones in docs/IMPLEMENTATION.md using the contracts in Database, Backend, Frontend and AI.
4. Execute UAT and record actual evidence; do not mark tests passed without execution.

## Index
BRD: business case; PRD: requirements; UIS: interface specification; UXS: experience specification; UF: user flows; ERD: entity relationships; Database: schema; Backend: endpoints; Frontend: components; AI: chatbot and analyzer; SECURITY: privacy and threat controls; UAT: acceptance tests; IMPLEMENTATION: milestones; DEPLOYMENT: operations; DECISIONS: unresolved questions; TRACEABILITY: requirements mapping.

## Local development (verified 2026-12-09, Windows 11)
Prerequisites: PHP 8.4 with pdo_pgsql, pgsql, intl, gd, sodium, zip; Composer 2; Node 26; Docker. Synthetic data only.
```sh
cp .env.example .env            # then set DB_PASSWORD to any local value
docker compose up -d --wait     # Postgres 18.7 (dev + prism_test) and Mailpit (UI http://127.0.0.1:8026)
composer install && npm install
php artisan key:generate && php artisan migrate
composer dev                    # app, queue, logs and Vite (kit script; not yet exercised in M0)
```

## Synthetic demo accounts

After seeding the local development database, use the following fictional accounts. The password is `password` by default, or the value configured through `SEED_PASSWORD`. These accounts are for local development, CI and UAT rehearsal only; the seeder refuses to run in production.

| Role | Name | Email |
|---|---|---|
| Admin | Ada Admin | `admin@prism.test` |
| Captain | Cora Captain | `captain@prism.test` |
| Secretary | Sam Secretary | `secretary@prism.test` |
| Councilor | Cris Councilor | `councilor@prism.test` |
| Verified resident | Vera Verified | `resident.verified@prism.test` |
| Pending resident | Pia Pending | `resident.pending@prism.test` |

Staff accounts are prompted to enable two-factor authentication on their first use.

Quality gate: `composer ci:check` (format, lint, tsc, Vitest, build, Pint, Larastan, PHPUnit on PostgreSQL). Browser smoke: `npx playwright install chromium` once, then `npm run e2e`. CI: `.gitlab-ci.yml`. Stack decisions: docs/adr/0001-stack-and-tooling.md. Status: PROGRESS.md.
