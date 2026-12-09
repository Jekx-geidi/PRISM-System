# Claude Code instructions — Project PRISM
Read README.md and every file in docs/ before editing. Treat PRD as scope baseline, Database as schema contract and Backend as API contract. Report conflicts instead of guessing. No city administrator, multi-tenancy, native app, VMS, finance, medical records, online payments or autonomous AI decisions in MVP.

Use Laravel + React + Inertia + TypeScript + PostgreSQL; select mutually compatible supported versions and pin lockfiles. Use session auth, CSRF, policies, Form Requests, transactions, private storage and queued jobs. Never trust client roles or ownership IDs. Use synthetic seed data only. Never commit secrets or send raw personal records to an AI provider.

Start by inspecting repository and git status. If empty, propose bootstrap commands and verify prerequisites. Preserve existing work. Implement one milestone at a time; write migrations, policies, feature tests and UI tests together. Run tests, lint, typecheck and build. Record commands and actual results in PROGRESS.md, including failures and remaining risks. Ask before destructive commands, production deployments, external spending or real-data imports. Do not fabricate tests or stakeholder approvals. Do not push without explicit permission.

Definition of done: acceptance criteria met, negative authorization tests pass, mobile UI verified, accessibility checked, documentation updated and no unresolved critical security issue. Use mock AI provider in tests; live provider requires explicit configuration and privacy approval.
