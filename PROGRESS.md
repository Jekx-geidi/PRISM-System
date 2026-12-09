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

### Blockers
- M0-1: needs user permission to edit C:\PHP\php.ini (machine-wide) and install Composer, and Docker Desktop started.
- M0-8: CI platform not chosen.
- Spec conflicts 1–3 (see tasks/plan.md) need confirmation before M1.
