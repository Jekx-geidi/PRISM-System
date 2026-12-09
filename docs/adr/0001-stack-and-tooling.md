# ADR 0001 — Stack, versions and tooling baseline

Status: accepted (M0, 2026-12-09). Approved by project owner in conversation; no stakeholder sign-off implied.

## Context
CLAUDE.md fixes Laravel + React + Inertia + TypeScript + PostgreSQL with pinned lockfiles. M0 needed concrete, mutually compatible versions and a test gate before any domain work.

## Decision
- **Scaffold:** official `laravel/react-starter-kit` from its `main` branch (commit 5610461b5276), the branch the Laravel installer uses. The Packagist stable tag (v1.0.1) was rejected: it targets Laravel 12 / Inertia 2.
- **Resolved versions** (exact versions in `composer.lock` / `package-lock.json`): PHP 8.4, Laravel 13, Inertia 3, Fortify, Wayfinder, React 19.2, Tailwind 4, Vite+ 1.8.0 (Vite 8.3, Vitest 5.1, oxlint, oxfmt), TypeScript 5, PHPUnit 12, Larastan (level 7), Pint, Playwright 1.65, axe-core 4.14.
- **Auth features kept:** email verification, registration, two-factor (staff MFA per SECURITY.md, enforced in M1), password confirmation. **Removed:** passkeys (not in spec), self-service account deletion (UF.md: no silent deletion).
- **Database:** PostgreSQL 18.7 (`postgres:18.7-alpine`) via `compose.yaml` for local dev; tests run on a separate `prism_test` database and fail if they fall back to SQLite. UUID primary keys from the first migration.
- **Package manager:** npm (pnpm workspace file removed). `.npmrc` keeps `ignore-scripts=true`.
- **Tests:** PHPUnit (kit default) instead of Pest — converting the kit's suite gave no functional benefit. Vitest + Testing Library + axe-core for components; Playwright at 360px with axe for browser smoke.
- **Gate:** `composer ci:check` runs vp check (format + lint), tsc, Vitest, build, Pint, Larastan, PHPUnit. `npm run e2e` runs Playwright.
- **CI:** GitLab CI (`.gitlab-ci.yml`) on `php:8.4.22-cli-bookworm` with Node 26.14.0 and Composer installed by checksum-verified scripts in `scripts/ci/`. Includes `composer audit` and `npm audit --audit-level=high`. No deploy jobs.
- **Secure defaults:** session cookies secure + encrypted by default (local `.env` opts out of secure for plain HTTP); private disk never served by a framework route.

## Consequences
- Vite+ is newer tooling than plain Vite/ESLint; if it becomes a problem, the kit's previous ESLint/Prettier setup is the fallback.
- The CI toolchain is installed on every run (slower); bake a CI image once the pipeline is stable.
- CI platform choice (GitLab) was made by the developer under blanket approval and can be switched.
