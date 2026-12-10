# Progress
Status: M0 complete (2026-12-09), awaiting review before M1. No PRISM domain features yet; Laravel starter kit baseline only.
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

### 2026-12-09 — M0-5 Adapt kit to contracts (DONE) — commits 93893e4, e19c9a1, d0eecdb, df4a682
- Tests now run on PostgreSQL `prism_test` (guard test was RED on sqlite/:memory:, then GREEN).
- UUID primary keys for users and sessions (RED: id `1`, column type not uuid). Kit's profile validation took `?int $userId` — broke email uniqueness with UUIDs (4 kit tests + Larastan caught it); fixed to `?string`.
- Self-service account deletion removed (route, controller method, form request, UI). Negative test: DELETE /settings/profile → 405, user still exists (RED: was 302).
- Private disk `serve` disabled (RED: `storage.local` route existed). Session `secure` and `encrypt` default to true; `.env.example` sets `SESSION_SECURE_COOKIE=false` for local HTTP only.
- App timezone UTC and database queue were already kit defaults.
- Result: 48/48 PHPUnit, Pint pass, Larastan 0 errors.

### 2026-12-09 — M0-6 Tooling (DONE) — commit 6c87cc1
- Vitest 5.1.1 (bundled with Vite+), jsdom 31.0.1, @testing-library/react 16.3.3, axe-core 4.14.1, @playwright/test 1.65.2, @axe-core/playwright 4.14.1 (exact pins). Chromium headless shell 159 installed via `npx playwright install chromium`.
- `npm test` → 3/3 (InputError: message, empty, axe). jsdom cannot evaluate colour contrast (warning printed); contrast is covered by Playwright.
- `npm run e2e` → 3/3 at 360px (labelled fields, no horizontal scroll, axe WCAG 2.2 A/AA).
- Mutation checks: uppercasing InputError text fails the component test; removing the email label association fails the e2e label test. **Finding:** axe did not flag the unlinked label (placeholder counts as an accessible name), so explicit label assertions are needed in future UI tests.
- `composer ci:check` extended to run vp check, tsc, Vitest, build, Pint, Larastan, PHPUnit.

### 2026-12-09 — M0-7 Baseline tests (DONE) — commit 5b25015
- Added /up health test. Baseline: 49/49 PHPUnit.

### 2026-12-09 — M0-8 GitLab CI (DONE, verified locally only) — commit 96d669b
- `.gitlab-ci.yml` (`checks`, `audit`); toolchain script verifies Composer installer SHA-384 and Node tarball SHA-256.
- No GitLab remote exists, so the pipeline has **not run on GitLab**. Instead the same job ran locally: `php:8.4.22-cli-bookworm` + `postgres:18.7-alpine` service (trust auth, alias `postgres`), on a clean `git archive` export.
- Clean-checkout runs failed three times before passing — each a real defect hidden by local state:
  1. `tsc`: 35× TS2307 — Wayfinder files are generated/gitignored. Fix: `ci:check` generates them first.
  2. Vitest startup error — Laravel Vite plugin refuses to run when CI=true. Fix: under Vitest load only React plugin + `@` alias.
  3. Larastan crashed at 128M memory. Fix: `--memory-limit=1G` in composer script.
- Final local run: vp check pass, tsc pass, Vitest 3/3, build pass, Pint pass, Larastan no errors, PHPUnit 49/49 (142 assertions), Playwright 3/3, `composer audit` no advisories, `npm audit` 0 vulnerabilities.

### 2026-12-09 — M0-9 Records (DONE)
- docs/adr/0001-stack-and-tooling.md; README "Local development" section (`composer dev` not exercised yet); removed kit's `README.md export-ignore` from `.gitattributes`.
- Final local gate on Windows: `composer ci:check` → all pass, PHPUnit 49/49; `npm run e2e` → 3/3.

## M0 exit gate: MET locally (build and test baseline passing). Not yet run on a GitLab runner.

### Remaining risks / follow-ups
- Pipeline unverified on real GitLab until a remote and runner exist; toolchain installs on every run (slow) — bake a CI image later.
- `.env.example` has `SESSION_SECURE_COOKIE=false` for local dev; production must override. Consider a boot-time guard in M5 hardening.
- Vite+ is new tooling; fallback is ESLint/Prettier.
- Kit pages (welcome, dashboard, settings, appearance) and Fortify registration are generic; PRISM registration (given/family name → pending resident) and role model arrive in M1.
- `npm install` warns `yuku-core`/`yuku-parser` deprecated (transitive via Vite+); no vulnerabilities reported.
- Composer lives in `%LOCALAPPDATA%\composer-bin` (user PATH); `C:\PHP\php.ini` changed machine-wide (backup kept).
- Untracked `logos/` not committed pending branding decision.
- Open spec decisions in docs/DECISIONS.md still block real data, issuance and production.

### Next: M1 (after review) — auth, roles, registry, audit, mobile shell (R01/R02/R09/R10).

## M1 — Auth, roles, registry, audit, mobile shell (R01/R02/R09/R10)

### 2026-12-09 — Slices (all DONE)
| Slice | Commit | What |
|---|---|---|
| 1 Roles and disabling | 0a6ae29 | `roles`/`user_roles` tables, Role enum, `role:` middleware; disabled accounts rejected at login and logged out mid-session |
| 2 Audit | 1399ea1 | Append-only `audit_events` (Postgres triggers block UPDATE/DELETE/TRUNCATE); correlation ID middleware and `X-Correlation-Id`; IDs and codes only, no personal content |
| 3 Registry schema and registration | 9aa31e1 | households/residents with status check constraints; registration creates user, resident role and a pending resident in one transaction (Conflict 1) |
| 4 Registry UI | fa9ea64 | Secretary: search/create/edit residents, households, verify/reject/link under `lockForUpdate` (409 when not pending); resident sees own profile only; non-owners get 404 |
| 5 Admin | 5e9e3c3 | Invite staff (reset link after commit), change staff roles, disable/enable; last-active-admin guard; multi-role requires documented approval |
| 6 Staff MFA | b43d935, 16f2755 | Staff routes require confirmed 2FA (`staff.mfa`, Conflict 3) |
| 7 Shell and PWA | 3397f39 | Mobile shell with skip link and bottom nav, offline banner, manifest, service worker caching public assets only, cache clear on logout, Inertia error pages |
| 8 Seeder and e2e | bcc6e37, f61e036 | Synthetic demo seeder (refuses production); Playwright role/offline/logout tests; CI reseeds before e2e |

### Commands and actual results (2026-12-09, local, Windows 11, Docker Postgres 18.7)
- `php artisan migrate:fresh --seed` → seeded; `User::count()` = 6 (synthetic `@prism.test` accounts only).
- `composer ci:check` first run → **FAILED**: Larastan `larastan.noEnvCallsOutsideOfConfig` at DatabaseSeeder.php:29. Fixed by moving `SEED_PASSWORD` to `config/prism.php` (commit f61e036).
- `composer ci:check` rerun → vp check passed (72 files linted), tsc 0 errors, Vitest 3 files / 10 tests passed, build OK, Pint passed, Larastan 0 errors.
- `php artisan test` → 117 passed, 394 assertions.
- `npm run e2e` (mobile-360, axe) → 9 passed.

### Acceptance coverage (automated)
- R01: registration → pending resident; email verification; staff invite; disabled accounts lose access; cannot self-assign roles (roles never read from the request on registration). Tests: `Auth/RegistrationTest`, `Identity/*`, `Admin/UserAdministrationTest`.
- R02: secretary create/search/link; resident sees own profile only; IDOR returns 404. Tests: `Registry/*`.
- R09: 360px shell, axe checks, offline banner and form blocking, offline fallback page, no private pages cached. Tests: `tests/e2e/shell.spec.ts`, `offline-banner.test.tsx`.
- R10: audit rows for registry views and mutations, append-only enforced in the DB, private storage not served. Tests: `Audit/AuditLogTest`, `PrivateStorageTest`. Upload validation is covered with attachments in M3.

### NOT RUN / not verified
- UAT TC-01, TC-02, TC-09, TC-10 with real users: NOT RUN.
- PWA install on a real Android/iOS device over HTTPS: NOT RUN (manifest and SW verified in desktop Chromium only).
- GitLab pipeline on a real runner: NOT RUN (no remote).

### Deviations
- Backend.md suggests an `app/Domain/*` layout; standard Laravel folders (`app/Actions`, `app/Policies`, `app/Http/...`) used instead to stay close to the starter kit. No behavioural difference.
- Bottom nav shows only built features; Services/Requests/AI/Concerns/Projects/Insights entries arrive with their milestones.
- Cebuano/Filipino strings on `offline.html` and the privacy notice on registration are DRAFT and need review by a native speaker and the Data Protection Officer.

### Remaining risks
- Inline theme script (blade layout) and inline `onclick` in offline.html need a CSP nonce or refactor (M5).
- `SESSION_SECURE_COOKIE=false` in `.env.example` for local dev; add a production boot guard (M5).
- Staff flows past the 2FA redirect are covered by PHP feature tests, not browser tests.
- Placeholder icons; `logos/` left untracked pending branding decision.

## M1 exit gate: MET locally (R01/R02/R09/R10 automated tests passing). Real-device and UAT items NOT RUN.

### Next: M2 — certificates, PDF, public verification, notifications (R03/R11/R12).

## 2026-12-09 — Auth redesign (PRISMS brief) and Paknaan zones

### Changes
- Login and registration redesigned in Blade per the "PRISMS Authentication UI/UX Redesign" brief: 45/55 desktop split with brand panel, single column on mobile, "Welcome back" sign-in, numbered 3-step indicator, inline validation (`resources/js/modules/validation.js`), required markers, data kept between steps, compact residency-verification notice. Auth logic, routes, rules and schema unchanged.
- Registration sitio list replaced with the 25 Paknaan zones supplied by the project owner (`config/prism.php`). Field label now "Zone (sitio)"; stored column is still `sitio`.

### Commands and results
- `vendor/bin/pint --test` → passed. `vendor/bin/phpstan analyse` → 0 errors.
- `php artisan test` → 230 passed, 789 assertions.
- `npx vp check` → passed after `vp check --fix` (formatting). `npx tsc --noEmit` → 0 errors. `npx vp test run` → 45 passed.
- `npx playwright test` first run → **9 failed**: the label's sr-only "(required)" polluted accessible names (removed; inputs carry `required`), and `getByLabel` matched the aria-hidden "*" (switched to `getByRole` by accessible name). Cache test raced the logout redirect (now waits for navigation). Rerun → 11 passed.

### Open items
- The zone list has 25 names although the message said 24; confirm against the barangay secretary's official list.
- Middle name and suffix not added: no columns, and a schema change needs approval.
- Booking and reporting appear in brand-panel copy with a pilot caveat; those features are not built yet.

## 2026-12-10 — Local run, Supabase database, booking scope v2.2, B1

### Environment
- Windows machine had no Docker or PostgreSQL. Installed PostgreSQL 18.7 (service) and Mailpit (SMTP 1025, UI http://127.0.0.1:8026) via winget; enabled `pdo_pgsql`, `pgsql`, `sodium` in `C:\laravel\php\php.ini` (backup `php.ini.bak-prism`). Node is 24, not the documented 26; `npm install` rewrote `package-lock.json` (left uncommitted).
- Project owner moved the app database to Supabase (Session pooler `aws-1-ap-south-1`, PostgreSQL 17.12, `DB_SSLMODE=require`); the direct `db.*` host is IPv6-only and unreachable here. All migrations applied there; not seeded. Row-level security is on for every public table.
- Tests must never touch Supabase: a gitignored `.env.testing` points PHPUnit at local `prism_test`.
- `config/database.php` pgsql now pins the session `timezone` to UTC: the local server defaulted to Asia/Kuala_Lumpur, which shifted every timestamp by 8 hours.

### Scope change
- "PRISMS Service Booking & Staff Assignment PRD v2.2" approved by the project owner: R13–R16 and milestones B1–B3 added to PRD, Database, ERD, Backend, UF, SECURITY, DECISIONS, IMPLEMENTATION, TRACEABILITY and UAT. Booking coexists with R03. Any non-resident role can be assigned services (no new role). Blotter Extract and CFA seeded inactive. Fees display-only. Admin may view appointment data (SECURITY.md exception).

### B1 — service catalog, staff assignments, availability (R13/R14)
- Migration `2026_12_10_000100_create_booking_catalog_tables`: `services`, `staff_service_assignments`, `staff_availability`, `staff_unavailability`, `office_closures` with check constraints.
- Actions `ServiceCatalog`, `StaffScheduling`; `ServicePolicy`, `UserPolicy::manageSchedule`; Form Requests under `app/Http/Requests/Booking`; admin controllers and routes under `/admin/services`, `/admin/staff`, `/admin/office-closures`; pages `admin/services/index`, `admin/staff/index`, `admin/staff/show`; admin tab bar; More-page links.
- Seeder: 9 v2.2 services (synthetic descriptions), demo assignments, Mon–Fri 08:00–12:00/13:00–17:00 hours.

### Commands and results
- `php artisan test` → 259 passed, 985 assertions (baseline before B1: 230 passed). One new test was order-dependent on a random name and failed once; fixed and rerun three times green.
- `vendor/bin/pint --test` → passed. `vendor/bin/phpstan analyse` → first run 4 errors (list types, factory name, seeder offsets), fixed → 0 errors.
- `npx tsc --noEmit` → 0 errors. `npx vp check` → passed after `vp check --fix` (formatting). `npx vp test run` → 45 passed. `npm run build` → succeeded.
- `php artisan migrate --force` on Supabase → B1 migration applied.

### Not run / open items
- Playwright and mobile/accessibility checks for the new admin pages: NOT RUN. The e2e suite targets the dev database, which is now the unseeded Supabase project; admin pages also sit behind staff 2FA.
- Removing a staff member's service assignment does not yet move their future appointments; handled with reassignment in B3.
- B2 (resident booking, routing, overlap exclusion constraint) and B3 (staff dashboard, reassignment) not started.
- Catalog, requirements, durations, office hours and assignments await Barangay Paknaan validation (DECISIONS.md).

## 2026-12-10 — B2: resident booking, routing, overlap prevention (R15)

### Changes
- Migration `2026_12_10_000200_create_appointments_table`: `appointments` with status/range/version checks and a `btree_gist` exclusion constraint (no overlapping active appointments per staff member, any service).
- `Availability` slot engine (shared by slot listing and booking): staff working-window grid, future times only, booking horizon (`PRISM_BOOKING_HORIZON_DAYS`, default 30), office closures, absences and existing appointments.
- `BookAppointment`: locks the service's staff rows in id order, re-checks the slot, routes to the free staff member with the fewest appointments that day (tie: week, then id); exclusion violation (23P01) → `SlotUnavailableException` (409 JSON, field error on the page). Resident cannot hold two overlapping appointments. Idempotency-Key supported.
- `AppointmentWorkflow::cancelByResident` (own, confirmed, before start, version-checked).
- `AppointmentPolicy` (verified residents; others' IDs → 404). Routes `/bookings`, `/bookings/create`, `/bookings/{id}`, `/bookings/{id}/cancel`, `GET /api/services`, `GET /api/services/{id}/slots` (no staff identities).
- Pages `bookings/index`, `bookings/create`, `bookings/show`; resident nav "Bookings" enabled; home tiles link to bookable services and show upcoming appointments; appointment notifications (resident confirmed, staff assigned/cancelled).
- `App\Models\Concerns\StoresUtc` on `Appointment` and `StaffUnavailability`: Laravel stored local (Manila) date-times without converting, 8 hours off. Other models still have this hazard if given non-UTC values.

### Commands and results
- `php artisan test` → 278 passed, 1124 assertions. First runs failed: test setup (verified residents need verifier), a stored-timezone bug (fixed with `StoresUtc`), and cancel of another resident's appointment returning 403 instead of 404 (fixed).
- `vendor/bin/pint --test` → passed after fixing import order in the new test. `vendor/bin/phpstan analyse` → 0 errors.
- `npx tsc --noEmit` → 0 errors. `npx vp check` → passed after `--fix`. `npx vp test run` → 45 passed. `npm run build` → succeeded.
- `php artisan migrate --force` on Supabase → applied; `btree_gist` created in `public`; RLS on.

### Not run / open items
- True parallel-request concurrency test NOT RUN; covered by row locks plus the database exclusion constraint test and a sequential conflict test.
- Playwright, mobile and accessibility checks for the booking pages: NOT RUN (Supabase unseeded).
- Supabase's advisor may warn that `btree_gist` lives in `public`; moving it to `extensions` is optional.
- B3 (staff schedule/dashboard, check-in to completion, no-show, walk-ins, admin reassignment) not started; staff-side appointment notification links wait for it.

## 2026-12-10 — Vercel deployment (requested by project owner)

### Changes
- `vercel.json` + `api/index.php` for the community `vercel-php@0.9.0` runtime (PHP 8.5; no `gd`). Assets are prebuilt locally (`npm run build`) because Vercel's build image has no PHP for the Wayfinder plugin. Caches and compiled views go to `/tmp`; logs to stderr; queue `sync`; mail `log`.
- `config/prism.php` `trusted_proxies` (`TRUSTED_PROXIES`), applied in `AppServiceProvider` via `TrustProxies::at()`; unset locally.
- `.vercelignore`; `/.vercel` added to `.gitignore`.
- The owner's token is team-scoped, so the Vercel CLI cannot use it; env vars and the deployment were created via the REST API (one-off script outside the repo). APP_KEY and DB_PASSWORD stored as sensitive.

### Results
- Production deployment `dpl_5Ub52aE2V5uixScPM6qkBzV4HLtU` → READY; alias https://prism-system-jekjek110805s-projects.vercel.app.
- Every route returns 302 to Vercel SSO: the project has Vercel Authentication on (`all_except_custom_domains`). App responses behind it were NOT verified (no access from this session).

### Open items / risks
- Production mail is `log` only: new residents cannot receive the email-verification link, so self-registration cannot complete. Needs a real mail provider.
- Supabase is unseeded and the seeder refuses production: there is no admin account yet.
- No queue worker or scheduler; uploads and certificate PDFs cannot persist (read-only filesystem, no object storage); no `gd`.
- GitHub-triggered builds still use the project's Vite preset and will fail until the project settings match `vercel.json`.
- M5 security items (CSP, production cookie guard) remain open; synthetic data only.

### 2026-12-10 — Vercel root URL fix
- Issue: `/` and `/index.php` on prism-system-nine.vercel.app were served as the static `public/index.php` file (browser downloaded it; standard Laravel front controller, no secrets in it).
- Fix: `vercel.json` routes `/` and `/index.php` to `api/index.php` before the filesystem handler.
- Deployed `dpl_DWZi3FyFJqanCUdgtC2HufnBMzJZ` via REST API; verified `/`, `/index.php`, `/login` return `text/html` 200 and `/` renders the PRISMS landing page.
- Seeded Supabase (was empty) with the synthetic demo seeder: 6 accounts, 24 residents, 9 services. Used a random `SEED_PASSWORD` (not the default `password`) because the site is public; password given to the user, not stored in the repo.
- Verified on prism-system-nine.vercel.app: `resident.verified@prism.test` and `admin@prism.test` log in (302 → /home, /home 200).

### 2026-12-10 — New logo and palette
- Source: `logos/` (Gemini JPEGs). Mark keyed out of the flat light-blue version; wordmark keyed out of the baked-in checkerboard (PIL).
- Replaced: `public/favicon.png`, `public/apple-touch-icon.png`, `public/icons/*` (192, 512, maskable, apple 180), `public/images/prism-emblem-{128,320}.png`; added `public/images/prism-mark.png` (transparent) and `prism-wordmark.png` (not yet used). `AppLogoIcon` now renders the mark. Service worker cache bumped to `prism-v2`; manifest `theme_color` `#183090`.
- Palette (sampled from logo): navy `#183090` (primary, brand-green), deep `#122472`, gold `#f3b641`/`#dfa02e`, sky `#2980e2`, leaf `#316949`, tint `#eef5ff` (accent). Old green-theme hard-coded colours in welcome, auth/app layouts, splash, public layout and resident home swapped to the navy/gold equivalents. Success-state greens (status badges, toasts, "sent" messages) unchanged.
- Results: `npx tsc --noEmit` pass; `npx vp check` pass; `npm run build` pass. `php artisan test`: 276/278 — 2 ShellTest failures caused by pre-existing uncommitted edits (welcome mobile menu "Create an account" link; untracked `app-splash.blade.php` without `standalone:grid`), not by this change. `npx vp test run`: all 12 files fail to load ("Vitest failed to find the current suite"); test tooling issue, configs unchanged — needs investigation. Not visually verified in a browser (Playwright browsers not installed). Not deployed.

### 2026-12-10 — Local speed
- Measured: local pages 3–5 s; Supabase (ap-south-1, Mumbai) ~300 ms per query, ~1.5 s per new connection; Vercel functions ran in iad1 (US East).
- Local: enabled OPcache for PHP CLI in `C:\laravel\php\php.ini` (backup in session scratchpad); `.env` SESSION_DRIVER/CACHE_STORE `database` → `file`. Result: `/` and `/login` 0.3–0.5 s.
- `vercel.json`: `"regions": ["bom1"]` (Mumbai, same region as the database; not yet deployed).
- Decided 2026-12-10: keep the Mumbai Supabase project (no Singapore migration).

### 2026-12-10 — Gmail SMTP (live site)
- Fixed `.env` typo (`x DB_HOST`, BOM) that stopped Laravel loading it.
- Gmail credentials kept in gitignored `.env.mail`; local `.env` stays on Mailpit.
- Local test send via smtp.gmail.com:587 succeeded ("SENT OK").
- Vercel env (production + preview): MAIL_MAILER=smtp, MAIL_SCHEME=smtp, MAIL_HOST=smtp.gmail.com, MAIL_PORT=587, MAIL_USERNAME, MAIL_PASSWORD (sensitive), MAIL_FROM_ADDRESS, MAIL_FROM_NAME=PRISMS. Redeployed current production (`dpl_AevM7Hw9vLVjQVdaR8ho3fWym2eX`, READY).
- Live check: POST /forgot-password for the user's own account returned 302 with no error; delivery to be confirmed by the user's inbox.

### 2026-12-10 — Branded email template
- Published only the mail components we change: `resources/views/vendor/mail/html/{header,message}.blade.php` and `themes/default.css` (others fall back to the framework).
- Header: PRISM mark (`public/images/prism-mark-96.png`) + "PRISMS" + gold line; theme recoloured to navy `#183090` / tint `#eef5ff`; footer names Paknaan PRISMS and says it is an automated pilot message.
- `config/prism.php` `mail_logo_url` (`MAIL_LOGO_URL`), default `APP_URL/images/prism-mark-96.png`.
- Vercel env: `APP_URL` → https://prism-system-nine.vercel.app (old value was the login-protected alias, so email links and the logo would not open for residents); `MAIL_LOGO_URL` set. Takes effect on the next deploy.
- Tests: `php artisan test --filter="Verif|Password|Mail"` 37/37 passed. Sample verification email sent to local Mailpit; not checked in Gmail/Outlook rendering yet.
- Local `.env` switched from Mailpit to Gmail SMTP at the user's request (same credentials as `.env.mail`). Verified: direct send via smtp.gmail.com and a queued mail processed by the worker (RUNNING → DONE, 0 failed). Tests still use the array mailer.
- Email logo now embedded inline (CID `prism-logo@prisms`, attached by a `MessageSending` listener in AppServiceProvider) so it shows before/without the site being reachable. Sample verification email sent to the user's USJR address via Gmail (test user not saved, so its link is not usable). phpstan/pint pass on the provider.
