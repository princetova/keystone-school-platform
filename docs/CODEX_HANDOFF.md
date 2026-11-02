# Keystone School Platform — Codex Handoff

Handoff prepared: 2026-11-02

Current branch: `main`

Repository: `C:\Users\HP\Herd\keystone-school-platform`

Local URL: `http://keystone-school-platform.test`

Repository HEAD inspected at assignment start: `777e0f8dfc3329c76a5c74eee372e0e7fcf99c77` (`Update pricing table handoff`).

Latest verified implementation commit: `37d33e78f94313fdebaa593721aed27eeec6594b` (`Add public fee transparency table`).

Latest architecture-documentation milestone: `5245ef1` (`Adopt permanent development contract`). This is a documentation-only commit and has not been represented as application-level verification.

## Verified implementation state

Phase 01A produced a technically verified public homepage and reusable public-site foundation. Its visual direction was subsequently rejected, and KSP-009's requirement to use the previously supplied school photographs is superseded by KSP-011.

The existing homepage remains implemented as historical work. It is not the approved visual baseline for the replacement homepage and must not be removed or redesigned without a separately approved task. The previous photographs must not direct or be reused in the replacement design without explicit authorization.

The generated authentication flow remains intact. No portal, business schema, live admissions workflow, or school-domain data model has been added.

## Accepted governance changes

- KSP-009 is marked Superseded.
- KSP-010 adopts `docs/DEVELOPMENT_CONTRACT.md` as the permanent contract.
- KSP-011 records the replacement-homepage asset policy and preserves Phase 01A as history rather than an approved visual baseline.
- KSP-012 records frontend design authority and the advisory status of installed design skills.
- `AGENTS.md` now requires the contract and enforces pre-task review, change control, verification, continuity, and conflict handling.
- Planning-only roadmap, portal, database, security, and offline-architecture documents now exist and explicitly do not authorize implementation.

## Historical application verification

The following results apply to implementation commit `37d33e78f94313fdebaa593721aed27eeec6594b`. They were not rerun for the documentation milestone.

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

## Documentation milestone verification

- `npm run check`: passed; all 87 files were correctly formatted and 68 source files had no warnings or lint errors before the core documentation commit.
- `git diff --check`: passed.
- Staged-file inspection confirmed that the core milestone changed only `AGENTS.md` and `docs/`.
- KSP-009 is recorded as Superseded, and `AGENTS.md` references `docs/DEVELOPMENT_CONTRACT.md` as its first required document.
- The planning documents label proposals and unresolved architecture as non-authoritative.
- No Vue, Laravel, route, migration, authentication, styling, dependency, asset, or database file was modified.
- Application tests, type checks, production builds, and browser tests were not rerun because the milestone is documentation-only.

## Environment and database

- Herd PHP 8.5.12 must be used; the machine-wide shell may otherwise select incompatible XAMPP PHP 8.2.12. The verified executable is `C:\Users\HP\.config\herd\bin\php85\php.exe`.
- SQLite is the temporary development database at `database/database.sqlite`.
- `.env` exists locally and is ignored by Git.
- Canonical configured URL: `http://keystone-school-platform.test`.
- Working review URL for this handoff: `http://127.0.0.1:8010` from a temporary `php artisan serve` process.
- `herd status` reports NGINX and PHP 8.5 active, but the canonical port 80 host refused connections after restart during final QA. Treat this as a local Herd environment issue; the application itself passed through the temporary server.

## Outstanding issues and cautions

- The replacement homepage does not yet have an approved content and user-experience specification, visual concept, component design, motion specification, or asset plan.
- The former Phase 01A visual direction is rejected even though its implementation remains technically functional and preserved in Git.
- Previously supplied school photographs must not be reused for the replacement design without explicit authorization; do not substitute generic stock photography automatically.
- The extracted crest is a low-resolution temporary reference, not the final production logo.
- No approved school video, student photography, admissions details, contact details, or social links have been supplied.
- The build's optional `fontaine` notice is non-blocking.
- The generated starter authentication is not the final school access model.
- The 21st MCP is configured but `API_KEY_21ST` is not available in this environment. The fee section is an original Vue adaptation of the public [Scalable Pricing Table](https://docs.21st.dev/%40shadcnspace/components/pricing-02) pattern, not MCP-generated code.
- The fee section is a disclosure structure only. No fee amounts, payment terms, discounts, availability, or payment workflow are approved or implemented.
- Final production database, identity/authorization architecture, module boundaries, and offline-exam implementation remain undecided.
- The user-supplied repack folder and ZIP remain untracked and must not be deleted or committed without explicit instruction.

## Next approved task

Stop after the documentation milestone. Do not begin the replacement homepage redesign, remove the historical homepage, reuse the previous photographs, implement another public page or portal, create a school business schema, or begin the offline-examination engine without a new approved scope.

## Startup checklist for the next session

1. Read `AGENTS.md` and `docs/DEVELOPMENT_CONTRACT.md` first, followed by the remaining files in `docs/`.
2. Inspect the current Git HEAD and compare it with verified implementation commit `37d33e78f94313fdebaa593721aed27eeec6594b` and architecture-documentation milestone `5245ef1`.
3. Ignore and preserve `KEYSTONE_Phase01_Approved_Assets_REPACK/` and its ZIP unless the user explicitly changes their status.
4. Use `C:\Users\HP\.config\herd\bin\php85\php.exe` when PHP 8.5 is not otherwise resolved.
5. Recheck the canonical Herd host before starting a preview; use `php artisan serve` only as a temporary fallback.
6. Treat the planning documents as non-authoritative until their decisions are separately accepted.
7. Wait for a separately approved task before changing the historical Phase 01A implementation or starting the replacement homepage.
