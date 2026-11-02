# Keystone School Platform — Codex Handoff

Handoff prepared: 2026-11-02

Current branch: `main`

Repository: `C:\Users\HP\Herd\keystone-school-platform`

Local URL: `http://keystone-school-platform.test`

## Verified implementation state

Phase 01A now has a verified public homepage and reusable public-site foundation. The implementation uses the approved school photography, Lora and DM Sans, a dedicated responsive public layout, restrained motion with reduced-motion support, and a photo-first hero that can accept approved video later. The homepage now also includes a responsive fee-transparency comparison section with all amounts and terms explicitly marked as pending approval.

Latest verified implementation commit: `37d33e78f94313fdebaa593721aed27eeec6594b` (`Add public fee transparency table`).

The generated authentication flow remains intact. No portal, business schema, live admissions workflow, or school-domain data model has been added.

## Verification evidence

- Approved asset inspection: all six copied images decode successfully; each returns HTTP 200 from the review server.
- `composer validate --strict`: passed.
- `composer test`: passed Pint, PHPStan with zero errors, and 43 Pest tests with 159 assertions.
- `npm run check`: passed; all 81 files are correctly formatted and 68 source files have no warnings or errors.
- `npm run types:check`: passed.
- `npm run build`: passed with Lora and DM Sans bundled; the optional `fontaine` notice remains non-blocking.
- Focused `PublicHomepageTest`: passed 3 tests with 21 assertions.
- `php artisan migrate:status`: all five generated migrations report `Ran`.
- Browser QA: passed at 1440 × 900 and 390 × 844 with no horizontal overflow; the fee columns render as three columns on desktop and stack on mobile.
- Interaction QA: the Fees navigation item, mobile-menu section scrolling, scroll reveals, and the portal-login route passed. No browser warnings or errors were recorded during the mobile pass.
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
- The 21st MCP is configured but `API_KEY_21ST` is not available in this environment. The fee section is an original Vue adaptation of the public [Scalable Pricing Table](https://docs.21st.dev/%40shadcnspace/components/pricing-02) pattern, not MCP-generated code.
- The fee section is a disclosure structure only. No fee amounts, payment terms, discounts, availability, or payment workflow are approved or implemented.
- Final production database, identity/authorization architecture, module boundaries, and offline-exam implementation remain undecided.
- The user-supplied repack folder and ZIP remain untracked and must not be deleted or committed without explicit instruction.

## Next approved task

Stop for architectural and visual review of the Phase 01A homepage. Do not begin another public page, portal, school business schema, or live admissions flow without a new approved scope.

## Startup checklist for the next session

1. Read all files in `docs/` and the root `AGENTS.md`.
2. Inspect `git status`, branch `main`, and commit `37d33e78f94313fdebaa593721aed27eeec6594b`.
3. Ignore and preserve `KEYSTONE_Phase01_Approved_Assets_REPACK/` and its ZIP unless the user explicitly changes their status.
4. Use Herd PHP/Composer commands, not the machine-wide XAMPP PHP.
5. Recheck the canonical Herd host before starting a preview; use `php artisan serve` only as a temporary fallback.
6. Wait for the user's architectural and visual review before modifying the Phase 01A implementation.
