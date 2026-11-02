# Keystone School Platform — Development Status

Last verified: 2026-11-02

Current phase: Architecture governance alignment after Phase 01A

Phase status: Documentation update approved; Phase 01A remains technically verified historical work, but its visual direction is rejected

## Installed baseline

- Laravel Framework 13.39.0
- PHP 8.5.12 through Laravel Herd
- Composer 2.10.3
- Vue 3 + TypeScript + Inertia.js 3
- Tailwind CSS 4
- Pest 5
- Node.js 26.7.0 and npm 11.19.0

## Status distinction

- **Implemented functionality:** The Phase 01A homepage and public-site foundation remain in the repository.
- **Verified technical functionality:** The implementation checks recorded below apply to implementation commit `37d33e78f94313fdebaa593721aed27eeec6594b`.
- **Approved visual design:** None for the replacement homepage. The Phase 01A visual direction was rejected after implementation.
- **Superseded requirement:** KSP-009's requirement to build from the previously supplied school photography is superseded by KSP-011.
- **Replacement homepage:** Not designed, approved, or implemented.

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

- final production crest, approved school video, or student photography;
- approved replacement-homepage content, user-experience specification, design concept, components, motion, or visual assets;
- live admissions application, dates, fees, requirements, contact details, or social links;
- approved fee amounts, payment terms, discounts, availability, or an online payment flow;
- student, parent, teacher, administrative, alumni, library, quiz, or CBT portals;
- school business-domain database tables;
- final identity and authorization model;
- production database, hosting, deployment, or offline-exam implementation.

## Next approved task

Stop after the architecture-governance documentation milestone. Do not begin the replacement homepage redesign, remove the historical homepage, reuse the previous photographs, implement a portal, create a business schema, or start an offline-examination engine until a separate scope is approved.
