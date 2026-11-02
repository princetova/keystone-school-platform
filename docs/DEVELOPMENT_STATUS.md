# Keystone School Platform — Development Status

Last verified: 2026-11-02

Current phase: Phase 00 — Project Initialization

Phase status: Complete and verified

## Installed baseline

- Laravel Framework 13.39.0
- PHP 8.5.12 through Laravel Herd
- Composer 2.10.3
- Laravel Installer 5.32.0
- Vue 3 + TypeScript + Inertia.js 3
- Tailwind CSS 4
- Pest 5
- Node.js 26.7.0 and npm 11.19.0
- Git 2.55.0 for Windows
- Laravel Herd 2.0.4

## Completed work

- Generated the official Laravel Vue starter-kit project in the intended Herd path.
- Installed Composer and npm dependencies and retained the generated application structure.
- Initialized Git on branch `main`; the Laravel generator created its baseline commits.
- Configured a temporary SQLite database and ran the five generated migrations.
- Set the local application identity and Herd URL.
- Added repository governance, architecture, decision, status, and handoff documentation.
- Added root instructions for future coding agents.
- Removed the generator's temporary Pest migration plugin after its conversion step.
- Added a project-local PHPStan memory limit so the generated full test command succeeds under Herd.

## Recorded verification

| Check                        | Result                                                                          |
| ---------------------------- | ------------------------------------------------------------------------------- |
| `composer validate --strict` | Passed; `composer.json` is valid.                                               |
| `composer test`              | Passed: Pint, PHPStan with zero errors, and 40 Pest tests / 138 assertions.     |
| `npm run check`              | Passed: 74 files formatted correctly; 62 files with no lint warnings or errors. |
| `npm run types:check`        | Passed with no TypeScript errors.                                               |
| `npm run build`              | Passed; production assets generated.                                            |
| `php artisan migrate:status` | Passed; all five generated migrations report `Ran`.                             |
| Herd HTTP `/`                | HTTP 200.                                                                       |
| Herd HTTP `/login`           | HTTP 200.                                                                       |

## Current database

- Driver: SQLite
- File: `database/database.sqlite`
- Purpose: local framework verification only
- MySQL/MariaDB: no service or client executable detected during Phase 00
- Production database: not decided

## Known environment notes

- The machine-wide shell currently finds XAMPP PHP 8.2.12 before Herd, but Laravel 13 requires PHP 8.3 or newer. Project commands must use Herd PHP 8.5 as described in `AGENTS.md`.
- The frontend build reports a non-blocking notice that optimized font fallbacks need the optional `fontaine` package. No package was added because visual/font integration belongs to the next approved design phase.
- The first HTTP probe found Herd services stale. `herd restart` restored the site, after which `/` and `/login` returned HTTP 200.

## Explicitly not implemented

- public landing page or design system;
- school identity/authorization model;
- student, parent, teacher, administrative, alumni, library, quiz, or CBT modules;
- school business-domain database tables;
- final production database, hosting, deployment, or offline-exam architecture.

## Next approved task

Plan and design the Keystone Public Website design system and landing page. Do not begin other portals or business schemas without a new approved scope.
