# Keystone School Platform — Architecture

## Status language

This document separates accepted Phase 00 decisions from proposals. A proposal is not permission to implement it.

## Accepted Phase 00 baseline

- Laravel 13 on PHP 8.3 or newer; the current Herd runtime is PHP 8.5.
- Official Laravel Vue starter kit with Vue 3, TypeScript, Inertia.js, Tailwind CSS, and Laravel authentication scaffolding.
- Pest as the testing framework.
- npm for JavaScript dependency management and the generated Vite Plus build scripts.
- SQLite as a temporary local verification database.
- Laravel Herd as the local web runtime.
- Git plus repository documentation as the continuity and audit baseline.

The generated authentication screens and tables are framework scaffolding. They do not settle the final identity, multi-role, guardian, staff, or resource-authorization architecture.

## Current runtime shape

```text
Browser
  -> Laravel Herd / NGINX
  -> Laravel 13 application
  -> Inertia responses
  -> Vue 3 + TypeScript client
  -> SQLite development database
```

Important generated areas remain in their standard locations:

- `app/` — Laravel application code;
- `resources/js/` — Vue, TypeScript, Inertia pages, layouts, and components;
- `routes/` — application route definitions;
- `database/` — migrations, factories, seeders, and temporary SQLite data;
- `tests/` — Pest test suites; and
- `public/` — public entry point and generated build output.

## Architectural guardrails

- Do not add school-domain migrations until the relevant module and ownership rules are approved.
- Apply role- and resource-level authorization; a role name alone must not expose unrelated student or family data.
- Keep public, authenticated, and administrative content boundaries explicit.
- Preserve auditability for important administrative and assessment actions.
- Treat security, privacy, accessibility, recovery, and failure behavior as core requirements.
- Keep generated framework conventions unless a recorded decision justifies a change.

## Frontend direction

The eventual public experience is intended to be editorial, cinematic, interactive, accessible, responsive, and distinctive. Approved typography is Lora Bold for headings and DM Sans for body/interface text. Phase 00 records that direction but does not redesign the starter kit or install additional visual/animation libraries.

## Database position

SQLite verifies the framework locally in Phase 00. No MySQL or MariaDB service was detected during initialization, and no database server was installed. The production database and deployment topology remain future decisions.

## Offline examination position

Offline examination continuity is a confirmed product requirement, but its implementation architecture is not yet approved. PWA caching, IndexedDB, vector-stroke storage, a school-local exam server, synchronization protocols, and handwriting libraries remain proposals requiring dedicated prototypes and decisions.

## Growth expectations

Module boundaries, storage, indexing, authorization, and background processing must eventually support thousands of books, tens of thousands of questions, and additional school modules. Scale targets do not authorize premature microservices or speculative infrastructure.
