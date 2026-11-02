# Keystone School Platform — Development Status

Last verified: 2026-11-02

Current phase: Phase 01A — Public Website Design System and Homepage

Phase status: Homepage iteration complete and ready for architectural and visual review

## Installed baseline

- Laravel Framework 13.39.0
- PHP 8.5.12 through Laravel Herd
- Composer 2.10.3
- Vue 3 + TypeScript + Inertia.js 3
- Tailwind CSS 4
- Pest 5
- Node.js 26.7.0 and npm 11.19.0

## Completed Phase 01A work

- Verified the approved asset repack without deleting or replacing Laravel's existing `public` directory.
- Copied the six approved files into `public/media/keystone/` and verified that every image decodes successfully.
- Added the public-site color, spacing, typography, focus, motion, and reduced-motion foundations.
- Applied Lora Bold to editorial headings and DM Sans to public body and interface text.
- Added a dedicated public layout with a skip link, responsive navigation, mobile menu, portal-login link, and footer.
- Rebuilt the homepage as a premium, editorial, photo-led experience covering the school promise, learning, the planned digital ecosystem, student life, campus, and an admissions preview.
- Used only the supplied campus photography. The crest is explicitly described in code and copy as a temporary reference.
- Added a still-image hero component that can accept an approved video source later without fabricating footage now.
- Added a responsive, three-column fee-disclosure section adapted from a public 21st pricing-table pattern. It keeps all amounts and terms explicitly pending until the school supplies approved figures.
- Added a Fees navigation item and corrected mobile-menu section navigation so the target scroll happens after the overlay releases the page.
- Added restrained scroll reveals, a passive visibility fallback, and full reduced-motion support.
- Kept future portal and assessment capabilities clearly labelled as planned rather than operational.
- Preserved the generated authentication implementation and confirmed that the public portal link reaches `/login`.
- Added homepage feature coverage for the Inertia page, login route, and all six media files.

## Approved public assets

- `campus-courtyard-portrait.webp`
- `campus-facade-landscape.webp`
- `campus-entrance-portrait.webp`
- `campus-panorama.webp`
- `campus-night-original.webp`
- `crest-extracted-reference.png` — temporary reference only, not the final production crest

The source repack directory and ZIP remain untracked user-supplied material and were not modified or committed.

## Recorded verification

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

## Current database

- Driver: SQLite
- File: `database/database.sqlite`
- Purpose: local framework verification only
- Production database: not decided

## Known environment notes

- The machine-wide shell finds XAMPP PHP 8.2 before Herd. Project commands must prepend Herd's PHP 8.5 path as documented in `AGENTS.md`.
- The build reports a non-blocking notice that optimized font fallbacks can use the optional `fontaine` package. The bundled Lora and DM Sans files build and render correctly without it.
- The Herd host became unresponsive during the final browser pass. The complete homepage and login flow were therefore re-verified through a temporary `php artisan serve` instance at `http://127.0.0.1:8010`; the canonical Herd URL remains configured as `http://keystone-school-platform.test`.

## Explicitly not implemented

- final production crest, approved school video, or student photography;
- live admissions application, dates, fees, requirements, contact details, or social links;
- approved fee amounts, payment terms, discounts, availability, or an online payment flow;
- student, parent, teacher, administrative, alumni, library, quiz, or CBT portals;
- school business-domain database tables;
- final identity and authorization model;
- production database, hosting, deployment, or offline-exam implementation.

## Next approved task

Stop for architectural and visual review of this homepage iteration. Do not begin a portal, business schema, live admissions flow, or a second public page until a new scope is approved.
