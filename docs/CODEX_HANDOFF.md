# Keystone School Platform — Codex Handoff

Handoff prepared: 2026-11-02

Current branch: `main`

Repository: `C:\Users\HP\Herd\keystone-school-platform`

Local URL: `http://keystone-school-platform.test`

## Verified implementation state

The official Laravel 13 Vue starter kit is installed and verified with temporary SQLite storage. Required Phase 00 documentation and agent guardrails have been added. No school business feature or schema has been implemented.

Latest verified implementation commit: `9991fc208039bb9ca0e4a6526d09453b2f9aec4b` (`Initialize Keystone school platform`).

This handoff-only update is committed after that implementation checkpoint so the document can reference an immutable commit accurately.

## Verification evidence

- `composer validate --strict`: passed.
- `composer test`: passed Pint, PHPStan, and 40 Pest tests with 138 assertions.
- `npm run check`: passed formatting and lint checks.
- `npm run types:check`: passed.
- `npm run build`: passed.
- `php artisan migrate:status`: all five generated migrations ran.
- Herd `/` and `/login`: HTTP 200 after a Herd service restart.

## Environment and database

- Herd PHP 8.5.12 must be used; the machine-wide shell may otherwise select incompatible XAMPP PHP 8.2.12.
- SQLite is the temporary development database at `database/database.sqlite`.
- No MySQL or MariaDB service was detected or installed.
- `.env` exists locally and is ignored by Git.

## Outstanding issues and cautions

- Final production database, identity/authorization architecture, module boundaries, and offline-exam implementation remain undecided.
- The build's optional `fontaine` notice is non-blocking and should be addressed only as part of approved font/design-system work.
- The generated starter authentication is not the final school access model.
- Do not claim any public website or portal feature exists yet.

## Next approved task

Begin the Keystone Public Website design system and landing-page planning/design phase. Do not implement student, parent, teacher, admin, alumni, learning-hub, or CBT features under this handoff.

## Startup checklist for the next session

1. Read all files in `docs/` and the root `AGENTS.md`.
2. Inspect `git status`, the current branch, and recent commits.
3. Use Herd PHP/Composer commands, not the machine-wide XAMPP PHP.
4. Confirm the exact approved design task before modifying code.
