# Keystone School Platform — Codex Handoff

Handoff prepared: 2026-11-03

Current branch: `main`

Repository: `C:\Users\HP\Herd\keystone-school-platform`

Local URL: `http://keystone-school-platform.test`

Repository HEAD inspected at assignment start: `56791aa848a7c1320ae1eda28798e5aebc011e44` (`Update Phase 01B integration handoff`).

Latest verified implementation commit: `1134e02c3ca66cc919f061956418b7ad7c8a65f4` (`Integrate final Phase 01L.4 homepage`).

Latest architecture-documentation milestone: `5245ef1` (`Adopt permanent development contract`). This is a documentation-only commit and has not been represented as application-level verification.

Phase 01B verified implementation commit: `4649602b17df8ec9f41fee5287c5c7ef4ea7dc58`. It integrates the user-approved Keystone UI Revision 02 public navigation and hero.

## Phase 01L.4 final homepage integration

Verified implementation commit: `1134e02c3ca66cc919f061956418b7ad7c8a65f4`.

- Integrated the complete approved homepage after preserving the Phase 01B header, hero, navigation, mobile focus management, `/` route, `PublicLayout`, and `/login` behavior.
- Added Our School, Academics, Digital Learning, Student Life, Campus, News & Events, Admissions, and Alumni in the approved order.
- Installed the official user-supplied crest at `public/media/branding/keystone-crest.png`. It remains byte-identical to the package: 311 × 328 RGBA PNG, SHA-256 `E3FCE95E11A6E568EF5ACEAC3A8D49D1EC559DA7C97FB6771873B32ABA4FC53C`.
- Replaced standalone K brand placeholders with the crest while preserving normal text labels such as `K / 06`.
- Replaced the oversized historical footer with one compact, sharp-edged frosted-glass footer containing the official crest, motto, grouped section links, `/login`, copyright, and back-to-top control.
- Added exactly one News & Events marquee with a 34-second cycle, gradual fades at both ends, hover/focus pause, reduced-motion stop, screen-reader-safe duplicated content, and an opaque fallback.
- Preserved truthful empty states for public news/events and planned-feature language. No school photographs, stock photography, routes, dependencies, backend systems, authentication, database schema, or unrelated component changed.

### Phase 01L.4 verification

- Package `SHA256SUMS.txt` passed before integration.
- Targeted Vite+ format/lint passed for 22 integrated Vue/CSS files with no warnings or lint errors.
- `npm run types:check` passed.
- `npm run build` passed: 3,609 modules transformed in 7.80 seconds; the optional `fontaine` notice remains non-blocking.
- Full `composer test` under Herd PHP 8.5 passed Pint, PHPStan with zero errors, and 44 Pest tests / 163 assertions.
- Browser QA passed at 1440, 1200, 768, 390, and 320 CSS px with no horizontal overflow or duplicate IDs.
- Header desktop/two-row/mobile modes, mobile focus trapping and Escape return, all header section anchors, hero state controls, Academics selector/graph control, Digital Learning pagination, truthful empty states, and `/login` passed.
- Six crest placements resolved to the supplied 311 × 328 source without distortion; no former campus/student image was referenced.
- Desktop footer measured 384px high and mobile footer 604px, with one render, `border-radius: 0`, live `blur(21px) saturate(1.25)` glass, and the approved compact content.
- One marquee rendered with a 34-second track and a `0–10% / 90–100%` two-sided fade mask. Hover/focus pause, reduced-motion stop, and solid fallback rules are present.
- Browser console inspection recorded no application warnings or errors. `/` and `/login` returned operational pages.
- Before/after desktop and mobile captures were recorded during browser QA for visual comparison.
- Repository-wide `npm run check` is not claimed as passed: it scans untracked extracted package source and stopped on the package's malformed preview-only `</br>` tag. Integrated project files pass the targeted formatter/linter; the source package remains unmodified.

## Phase 01B approved UI integration

- Replaced only the approved public-facing Vue files and added the isolated public stylesheet: `Welcome.vue`, `PublicHeader.vue`, `PublicFooter.vue`, `PublicLayout.vue`, and `keystone-public.css`.
- Preserved the `/` Inertia route, `/login`, starter authentication, dependencies, shared UI primitives, backend code, and the historical assets.
- Preserved Lora Bold, DM Sans, targeted glassmorphism with opaque fallbacks, responsive navigation modes, keyboard focus management, reduced-motion CSS, and the approved navigation labels.
- No former school photograph or generic stock photograph is referenced by the integrated files.
- The public section anchors are temporary destinations only. No additional public pages or homepage sections were implemented.

### Phase 01B verification

- Targeted Vite+ formatting and lint passed for all five integrated project files.
- `npm run types:check` passed.
- `npm run build` passed: 3,586 modules transformed in 9.38 seconds; the optional `fontaine` notice remains non-blocking.
- `PublicHomepageTest` passed: 3 tests / 21 assertions.
- Browser QA passed at 1440 × 900, 1200 × 900, 768 × 900, and 390 × 844 with no horizontal overflow.
- Large desktop horizontal navigation, medium desktop two-row navigation, and tablet/mobile expandable navigation behaved as specified.
- Mobile keyboard focus trapping, Escape close/focus return, anchor navigation, and the interactive learning-state control passed.
- Live glassmorphism was confirmed in the review browser; reduced-motion and no-`backdrop-filter` fallback rules were verified in CSS. Runtime reduced-motion emulation was unavailable.
- `/login` loaded the existing authentication controls successfully.
- Repository-wide `npm run check` also scans the untracked extracted reference package, so it is not claimed as passing. The targeted check of the five integrated project files passed, and the untracked source copy was not modified.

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

- Phase 01L.4 is integrated for the complete homepage and awaits final visual approval. Additional public pages are not approved or implemented.
- The former Phase 01A visual direction is rejected even though its implementation remains technically functional and preserved in Git.
- Previously supplied school photographs must not be reused for the replacement design without explicit authorization; do not substitute generic stock photography automatically.
- The official supplied crest is approved and integrated at 311 × 328 pixels. Replace it later only with a school-approved higher-resolution source.
- No approved school video, campus/student photography, admissions details, contact details, or social links have been supplied.
- The build's optional `fontaine` notice is non-blocking.
- Repository-wide `npm run check` continues to scan untracked extracted package folders and currently stops on the Phase 01L.4 preview-only malformed `</br>` tag. Do not edit the user-supplied package merely to satisfy the repository-wide scan.
- The generated starter authentication is not the final school access model.
- No fee amounts, payment terms, discounts, availability, or payment workflow are approved or implemented. The historical Phase 01A fee work is not rendered by the Phase 01L.4 homepage.
- Final production database, identity/authorization architecture, module boundaries, and offline-exam implementation remain undecided.
- The user-supplied asset repack, Phase 01B package, Phase 01L.1 review ZIP, Phase 01L.4 ZIP/extracted folder, and unrelated `BATCH-removebg-preview.png` files remain untracked and must not be deleted or committed without explicit instruction.

## Next approved task

Stop after the Phase 01L.4 homepage integration for final visual review. Do not implement additional public pages, portals, school business schemas, or the offline-examination engine without a new approved scope.

## Startup checklist for the next session

1. Read `AGENTS.md` and `docs/DEVELOPMENT_CONTRACT.md` first, followed by the remaining files in `docs/`.
2. Inspect the current Git HEAD and compare it with the latest verified Phase 01L.4 implementation commit recorded near the top of this handoff.
3. Ignore and preserve all user-supplied ZIPs, extracted package folders, and unrelated untracked branding files unless the user explicitly changes their status.
4. Use `C:\Users\HP\.config\herd\bin\php85\php.exe` when PHP 8.5 is not otherwise resolved.
5. Recheck the canonical Herd host before starting a preview; use `php artisan serve` only as a temporary fallback.
6. Treat the planning documents as non-authoritative until their decisions are separately accepted.
7. Wait for final Phase 01L.4 visual review and a separately approved task before implementing another public page or portal.
