# Keystone School Platform — Development Status

Last verified: 2026-11-03

Current phase: Phase 01L.4 final homepage integration

Phase status: Complete approved homepage frontend integrated and technically verified; awaiting final visual review

## Current Phase 01L.4 implementation

- Retained the verified Phase 01B header, hero, navigation, mobile focus management, `/` route, Inertia layout mapping, and `/login` integration.
- Added the approved homepage sections in order: Our School, Academics, Digital Learning, Student Life, Campus, News & Events, Admissions, and Alumni.
- Replaced placeholder chapter blocks with the complete approved sections while keeping truthful planned-feature language and empty public news/event states.
- Installed the official 311 × 328 RGBA crest at `public/media/branding/keystone-crest.png` without alteration. Its SHA-256 is `E3FCE95E11A6E568EF5ACEAC3A8D49D1EC559DA7C97FB6771873B32ABA4FC53C`.
- Replaced standalone brand-placeholder K marks in the header, hero, Digital Learning reader, News illustration, Admissions illustration, and footer with the official crest.
- Replaced the historical oversized footer with the supplied compact, sharp-edged frosted-glass footer. It renders once through `PublicLayout` and preserves the motto, copyright, in-page navigation, `/login`, and back-to-top link.
- Added exactly one 34-second News & Events marquee with two-sided fade, hover/focus pause, reduced-motion stop, accessible one-time description, hidden duplicate groups, and an opaque fallback.
- Added no campus/student photographs, stock images, routes, dependencies, backend code, authentication changes, migrations, or database schemas.

## Phase 01L.4 verification

| Check                             | Result                                                                                                                                         |
| --------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- |
| Package integrity                 | Passed: every supplied file matched `SHA256SUMS.txt`; the copied crest hash matches the package exactly.                                       |
| Targeted Vite+ formatting/lint    | Passed for all 22 integrated Vue/CSS files; no warnings or lint errors.                                                                        |
| `npm run types:check`             | Passed with no TypeScript errors.                                                                                                              |
| `npm run build`                   | Passed: 3,609 modules transformed and production assets generated in 7.80 seconds. The optional `fontaine` notice remains non-blocking.        |
| `composer test` with Herd PHP 8.5 | Passed: Pint, PHPStan with zero errors, and 44 Pest tests / 163 assertions.                                                                    |
| 1440 × 900 browser QA             | Passed: complete section order, official crest, single marquee, compact 384px footer, sharp glass shell, interactions, fonts, and no overflow. |
| 1200 × 900 browser QA             | Passed: intended two-row navigation, complete content, sharp footer, and no overflow.                                                          |
| 768 × 900 browser QA              | Passed: expandable glass menu, focus trap, Escape close/focus return, anchor navigation, and no overflow.                                      |
| 390 × 844 browser QA              | Passed: hero, Academics, reader, marquee, full section stack, compact 604px footer, official crest, and no overflow.                           |
| 320 × 800 browser QA              | Passed: no horizontal overflow, no duplicate IDs, correct section order, and readable responsive footer/navigation.                            |
| Motion/glass fallbacks            | Passed: reduced-motion rules, marquee hover/focus pause, two-sided mask, and no-`backdrop-filter` fallbacks verified.                          |
| Authentication regression         | Passed: `/login` loaded the existing email/password, remember-me, passkey, reset-password, and registration controls with no console errors.   |

Repository-wide `npm run check` is not recorded as passed because Vite+ also scans the untracked user-supplied extracted integration packages. It stopped on malformed preview-only HTML in `Keystone_Phase01L4_Final_Frontend_For_Codex/preview/Keystone_Homepage_FINAL_01L4.html` (`</br>`). The 22 integrated application files passed the targeted formatter/linter; the untracked package source was preserved unchanged.

## Installed baseline

- Laravel Framework 13.39.0
- PHP 8.5.12 through Laravel Herd
- Composer 2.10.3
- Vue 3 + TypeScript + Inertia.js 3
- Tailwind CSS 4
- Pest 5
- Node.js 26.7.0 and npm 11.19.0

## Status distinction

- **Implemented functionality:** The Phase 01L.4 complete public homepage is integrated; Phase 01A remains preserved in Git history.
- **Verified technical functionality:** Phase 01L.4 verification is recorded above; the implementation commit is recorded in `CODEX_HANDOFF.md` after commit creation.
- **Approved visual design:** Phase 01L.4 is the approved homepage integration baseline under KSP-014.
- **Superseded requirement:** KSP-009's requirement to build from the previously supplied school photography is superseded by KSP-011.
- **Replacement homepage:** Integrated and technically verified, pending final visual review rather than production-readiness approval.

## Historical Phase 01A implementation

- Verified the approved asset repack without deleting or replacing Laravel's existing `public` directory.
- Copied the six approved files into `public/media/keystone/` and verified that every image decodes successfully.
- Added the public-site color, spacing, typography, focus, motion, and reduced-motion foundations.
- Applied Lora Bold to editorial headings and DM Sans to public body and interface text.
- Added a dedicated public layout with a skip link, responsive navigation, mobile menu, portal-login link, and footer.
- Rebuilt the homepage as a premium, editorial, photo-led experience covering the school promise, learning, the planned digital ecosystem, student life, campus, and an admissions preview.
- Used the supplied campus photography under the now-superseded KSP-009. The crest was explicitly described in code and copy as a temporary reference.
- Added a still-image hero component that can accept an approved video source later without fabricating footage now.
- Added a responsive, three-column fee-disclosure section adapted from a public 21st pricing-table pattern. It keeps all amounts and terms explicitly pending until the school supplies approved figures.
- Added a Fees navigation item and corrected mobile-menu section navigation so the target scroll happens after the overlay releases the page.
- Added restrained scroll reveals, a passive visibility fallback, and full reduced-motion support.
- Kept future portal and assessment capabilities clearly labelled as planned rather than operational.
- Preserved the generated authentication implementation and confirmed that the public portal link reaches `/login`.
- Added homepage feature coverage for the Inertia page, login route, and all six media files.

The items above describe implemented and technically verified history. They do not indicate approval of the former visual direction.

## Completed architecture-governance work

- Adopted the permanent development contract through KSP-010.
- Superseded KSP-009 and recorded the new frontend asset policy in KSP-011.
- Recorded frontend design authority and the advisory status of installed design skills in KSP-012.
- Expanded `AGENTS.md` with mandatory review, change-control, verification, continuity, and conflict-handling rules.
- Added planning-only roadmap, portal, database, security, and offline-architecture documents.
- Corrected stale Phase 00 and Phase 01A status language without deleting implementation history.

## Historical Phase 01A assets

- `campus-courtyard-portrait.webp`
- `campus-facade-landscape.webp`
- `campus-entrance-portrait.webp`
- `campus-panorama.webp`
- `campus-night-original.webp`
- `crest-extracted-reference.png` — temporary reference only, not the final production crest

The files remain part of the historical implementation. They are not approved for reuse in the replacement homepage without explicit authorization. The source repack directory and ZIP remain untracked user-supplied material and were not modified or committed.

## Recorded application verification

These results belong to the verified Phase 01A implementation commit `37d33e78f94313fdebaa593721aed27eeec6594b`. They must not be attributed to later documentation-only commits as newly executed application checks.

| Check                        | Result                                                                                       |
| ---------------------------- | -------------------------------------------------------------------------------------------- |
| Approved media inspection    | Passed; all six files decode and the served copies return HTTP 200.                          |
| `composer validate --strict` | Passed.                                                                                      |
| `composer test`              | Passed: Pint, PHPStan, and 43 Pest tests / 159 assertions.                                   |
| `npm run check`              | Passed formatting and lint checks.                                                           |
| `npm run types:check`        | Passed with no TypeScript errors.                                                            |
| `npm run build`              | Passed; production assets generated with Lora and DM Sans.                                   |
| `php artisan migrate:status` | Passed; all five generated migrations report `Ran`.                                          |
| Browser desktop QA           | Passed at 1440 × 900; no horizontal overflow, correct fonts, navigation and images verified. |
| Browser mobile QA            | Passed at 390 × 844; fee columns stack, no overflow, and menu navigation reaches `#fees`.    |
| Authentication regression    | Passed; the homepage portal link opens the existing `/login` page.                           |

## Documentation milestone verification

- Scope inspection confirms that only `AGENTS.md` and files under `docs/` are changed.
- `npm run check` passed after formatting the decision-log table: all 87 files were correctly formatted and 68 source files had no warnings or lint errors.
- `git diff --check` passed.
- Application tests, type checks, builds, and browser tests were not rerun because this milestone changes documentation only. The application results above remain historical evidence for implementation commit `37d33e78f94313fdebaa593721aed27eeec6594b`, not evidence for the documentation commit.

## Current database

- Driver: SQLite
- File: `database/database.sqlite`
- Purpose: local framework verification only
- Production database: not decided

## Known environment notes

- The machine-wide shell finds XAMPP PHP 8.2 before Herd. The verified Herd executable is `C:\Users\HP\.config\herd\bin\php85\php.exe`; use it directly when `herd php` or `php` does not resolve to PHP 8.5.
- The build reports a non-blocking notice that optimized font fallbacks can use the optional `fontaine` package. The bundled Lora and DM Sans files build and render correctly without it.
- The Herd host became unresponsive during the final browser pass. The complete homepage and login flow were therefore re-verified through a temporary `php artisan serve` instance at `http://127.0.0.1:8010`; the canonical Herd URL remains configured as `http://keystone-school-platform.test`.

## Explicitly not implemented

- a higher-resolution replacement for the supplied official crest, approved school video, or approved campus/student photography;
- additional public pages beyond the homepage;
- live admissions application, dates, fees, requirements, contact details, or social links;
- published school news, event records, alumni profiles, testimonials, or verified facilities claims;
- approved fee amounts, payment terms, discounts, availability, or an online payment flow;
- student, parent, teacher, administrative, alumni, library, quiz, or CBT portals;
- school business-domain database tables;
- final identity and authorization model;
- production database, hosting, deployment, or offline-exam implementation.

## Next approved task

Stop after the Phase 01L.4 homepage integration for final visual review. Do not implement additional public pages, backend modules, portals, business schemas, or the offline-examination engine until a separate scope is approved.
