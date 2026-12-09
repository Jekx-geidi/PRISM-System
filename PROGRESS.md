# Progress
Status: M0 in progress. No application code yet.
Record milestone, commit, commands, actual results, blockers and next steps here. Task list: tasks/plan.md.

## M0 — Repo bootstrap

### 2026-12-09 — Environment check (actual results)
- `php --version` → PHP 8.4.22 ZTS x64. Loaded: fileinfo, mbstring, openssl, zip, curl. **Not loaded:** pdo_pgsql, pgsql, intl, gd, sodium (DLLs present in C:\PHP\ext; commented out in C:\PHP\php.ini).
- `composer --version` → not found.
- `node --version` → v26.14.0; `npm --version` → 11.21.3; pnpm broken (not used).
- `docker --version` → 29.10.1; `docker info` → daemon not reachable (Docker Desktop not running).
- `git --version` → 2.56.1.windows.1. psql not installed (will use container).

### 2026-12-09 — M0-2 Git baseline (DONE)
- `git init -b main`; spec package committed unchanged as `3c13bbc`.
- Added .gitignore (excludes .env*, vendor, node_modules, build output, local agent settings) and tasks/plan.md.
- Note: global `core.autocrlf` emits LF→CRLF warnings; a .gitattributes will come with the Laravel scaffold (M0-3).
- No tests applicable (no code).

### 2026-12-09 — M0-1 Local prerequisites (DONE, user approved)
- Backed up `C:\PHP\php.ini` → `C:\PHP\php.ini.bak-prism-20261209`; uncommented gd, intl, pdo_pgsql, pgsql, sodium. `php -m` now lists all five.
- `winget install Composer.Composer` → "No package found". Installed instead via official installer into `%LOCALAPPDATA%\composer-bin`, SHA-384 verified against composer.github.io/installer.sig (match). `composer --version` → 2.11.3. Directory appended to user PATH (new terminals).
- Started Docker Desktop; `docker info` → engine 29.10.1.

### 2026-12-09 — M0-3 Scaffold (DONE)
- `composer create-project laravel/react-starter-kit` (default stable) gave an outdated v1.0.1 kit (Laravel 12, Inertia 2, Vite 6) — discarded.
- Used `composer create-project laravel/react-starter-kit kit dev-main --no-scripts` (the branch the Laravel installer uses; main @ 5610461b5276). Resolved: Laravel 13 (`^13.17`), Inertia 3, Fortify (2FA), Wayfinder, React 19.2, Tailwind 4, Vite+ 1.8.0 (`vp` toolchain: oxlint/oxfmt), TypeScript 5.x, PHPUnit 12, Larastan level 7, Pint.
- Ran the kit's own feature selector (chisel) non-interactively keeping email verification, registration, 2FA, password confirmation; **removed passkeys** (not in spec). Then `composer remove laravel/chisel`.
- Removed `pnpm-workspace.yaml` (npm is the package manager; `package-lock.json` committed) and `.github/` (CI will be GitLab, M0-8).
- Merged into repo via tar; collision check found none; existing spec files untouched. `.gitignore` merged — the kit's version ignored `/CLAUDE.md` and `/.claude`; those rules were dropped.
- Formatter (`vp check`) excluded from `**/*.md` so spec docs are never reformatted.
- **Deviation from plan:** kept PHPUnit (kit default) instead of converting to Pest — avoids rewriting all kit tests for no functional gain.
- Kit baseline, actual results (still SQLite in-memory, before PRISM adaptations):
  - `php artisan test` before `npm run build` → 30/42 passed, 12 failed with `ViteManifestNotFoundException` (expected: no build yet).
  - `npm run build` → success. `php artisan test` → **42/42 passed**.
  - `vendor/bin/pint --test` → passed. `vendor/bin/phpstan analyse` → 0 errors.
  - `npm run check` (vp fmt+lint) → pass, 65 files formatted / 60 linted, no warnings. `npm run types:check` → pass.
- Untracked `logos/` (5 PNGs added by the user at 11:16–11:30) left in place and **not committed** — branding/official adoption is an open decision.

### Blockers / open
- None blocking M0. Conflicts 1–3 approved for M1.

### 2026-12-09 — M0-4 Local services (DONE)
- `compose.yaml`: `postgres:18.7-alpine` (digest at pull: sha256:4239b4ee…), `axllent/mailpit:v1.34.1`; all ports bound to 127.0.0.1. Port 8025 already in use on this machine, so Mailpit UI is on 8026.
- Password comes from gitignored `.env` (`${DB_PASSWORD:?}` — compose refuses to start without it). `.env.example` has DB_PASSWORD empty; local `.env` got a random 36-hex value.
- `docker/postgres/init/01-create-test-database.sh` creates `prism_test` on first init (LF enforced by `.gitattributes`).
- Actual: `docker compose up -d --wait` → both containers healthy; `psql` → PostgreSQL 18.7; databases `prism`, `prism_test` present; Mailpit UI HTTP 200; `php artisan db:show` → pgsql 18.7, 0 tables.
