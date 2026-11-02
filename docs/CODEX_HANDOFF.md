# Keystone School Platform — Codex Handoff

Handoff prepared: 2026-11-02

Current branch: `main`

Repository: `C:\Users\HP\Herd\keystone-school-platform`

Local URL: `http://keystone-school-platform.test`

## Verified implementation state

Phase 01A now has a verified public homepage and reusable public-site foundation. The implementation uses the approved school photography, Lora and DM Sans, a dedicated responsive public layout, restrained motion with reduced-motion support, and a photo-first hero that can accept approved video later.

Latest verified implementation commit: `2a7f93eaa87271828b5c292063cecdf06ae973e6` (`Build Phase 01A public homepage`).

The generated authentication flow remains intact. No portal, business schema, live admissions workflow, or school-domain data model has been added.

## Verification evidence

- Approved asset inspection: all six copied images decode successfully; each returns HTTP 200 from the review server.
- `composer validate --strict`: passed.
- `composer test`: passed Pint, PHPStan with zero errors, and 43 Pest tests with 159 assertions.
- `npm run check`: passed; 80 files are correctly formatted and 67 source files have no lint warnings or errors.
- `npm run types:check`: passed.
- `npm run build`: passed with Lora and DM Sans bundled; the optional `fontaine` notice remains non-blocking.
- `php artisan migrate:status`: all five generated migrations report `Ran`.
- Browser QA: passed at 1440 × 900 and 390 × 844 with no horizontal overflow.
- Interaction QA: mobile menu, section navigation, scroll reveals, and the portal-login route passed.
- Temporary review server `/` and `/login`: HTTP 200.

## Environment and database

- Herd PHP 8.5.12 must be used; the machine-wide shell may otherwise select incompatible XAMPP PHP 8.2.12.
- SQLite is the temporary development database at `database/database.sqlite`.
- `.env` exists locally and is ignored by Git.
- Canonical configured URL: `http://keystone-school-platform.test`.
- Working review URL for this handoff: `http://127.0.0.1:8010` from a temporary `php artisan serve` process.
- `herd status` reports NGINX and PHP 8.5 active, but the canonical port 80 host refused connections after restart during final QA. Treat this as a local Herd environment issue; the application itself passed through the temporary server.

## Outstanding issues and cautions

- The extracted crest is a low-resolution temporary reference, not the final production logo.
- No approved school video, student photography, admissions details, contact details, or social links have been supplied.
- The build's optional `fontaine` notice is non-blocking.
- The generated starter authentication is not the final school access model.
- Final production database, identity/authorization architecture, module boundaries, and offline-exam implementation remain undecided.
- The user-supplied repack folder and ZIP remain untracked and must not be deleted or committed without explicit instruction.

## Next approved task

Stop for architectural and visual review of the Phase 01A homepage. Do not begin another public page, portal, school business schema, or live admissions flow without a new approved scope.

## Startup checklist for the next session

1. Read all files in `docs/` and the root `AGENTS.md`.
2. Inspect `git status`, branch `main`, and commit `2a7f93eaa87271828b5c292063cecdf06ae973e6`.
3. Ignore and preserve `KEYSTONE_Phase01_Approved_Assets_REPACK/` and its ZIP unless the user explicitly changes their status.
4. Use Herd PHP/Composer commands, not the machine-wide XAMPP PHP.
5. Recheck the canonical Herd host before starting a preview; use `php artisan serve` only as a temporary fallback.
6. Wait for the user's architectural and visual review before modifying the Phase 01A implementation.
