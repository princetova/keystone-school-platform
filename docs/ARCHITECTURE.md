# Keystone School Platform — Architecture

## Public refinement - KSP-048

The owner-authorized UI/performance update preserves Laravel/Vue/Inertia and all private service boundaries. Two duplicate overview sections were removed from The School, dedicated public pages remain, selected blue public surfaces use restrained glass styling, and original media is delivered through verified lossless derivatives where beneficial. Fingerprinted static build caching is separate from private no-store enquiry responses. No framework, database, authentication, portal or deployment topology change is introduced. Live implementation and measured limits: PUBLIC_REFINEMENT_PERFORMANCE_RESULT.md.

## Current Release 0.1 contact journey — KSP-047

The owner has replaced automatic Meta API delivery with **saved enquiry + independent email + parent-sent WhatsApp click-to-chat**. The backend creates a reference and durable email outbox, then a session-bound receipt opens the full draft for official Line 1 and offers Line 2 separately. The parent presses Send in each chosen conversation. WhatsApp notification metadata is `manual_required`; API calls are disabled by the approved fixed mode. Full details are reviewed only in the submitting session, with private headers/encrypted Inertia history, and a one-time browser marker prevents back/refresh loops. No new package, table or authentication system is introduced. Meta approval and Zapier are not release dependencies. See `RELEASE_01_CLICK_TO_CHAT_CONTRACT.md` and `RELEASE_01_CLICK_TO_CHAT_RESULT.md`; the API-only sections below are historical and superseded for this release.

## Release 0.1 public admissions increment — 17 December 2026

The accepted WhatsApp refinement sends complete enquiry details to both fixed school recipients from the server after the normal receipt response, with independently retried numbered parts for long messages. Two additive notification metadata columns preserve per-part uniqueness and failure recovery; no new provider or authentication system is introduced. The old reference-only template contract is superseded. Meta setup/approval and live delivery remain unverified; see `RELEASE_01_WHATSAPP_SETUP.md`.

The owner has authorized a public enquiry form and narrow, verified admissions-staff management in the existing Laravel/Vue/Inertia application (KSP-046). This extends the public-only release boundary for enquiry submission, receipt and existing Fortify staff authentication; all other portals, applicant registration and CBT remain closed. Three additive tables hold encrypted-contact enquiries, independently retried notification outboxes and audit history. A default-false, non-publicly-assignable user capability controls staff access through the existing authentication and Gate mechanisms. No new framework, authentication system, school-place decision or admissions requirements are introduced.

The exact hosted Release 0 MySQL identifier compatibility fix is reconciled in source. Release 0.1 is implemented and locally verified on `codex/release01-admissions`; deployment, actual recipient email delivery and production WhatsApp configuration must be reported separately. See `RELEASE_01_ADMISSIONS_CONTRACT.md`, `RELEASE_01_ADMISSIONS_RESULT.md` and `RELEASE_01_DEPLOYMENT.md`.

## Status language and current state

This document separates accepted decisions, implemented history, superseded requirements, and proposals. A proposal is not permission to implement it.

Phase 00 established the framework baseline. Phase 01A later implemented and technically verified a public homepage. Its visual direction was subsequently rejected, so the implementation is retained as historical work rather than an approved visual baseline.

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

- Preserve the approved Laravel 13, Vue 3, TypeScript, Inertia 3, and Tailwind CSS 4 foundation.
- Do not introduce microservices, replace the framework, or reorganize the application into a different architecture without an accepted decision.
- Do not add school-domain migrations until the relevant module and ownership rules are approved.
- Apply role- and resource-level authorization; a role name alone must not expose unrelated student or family data.
- Keep public, authenticated, and administrative content boundaries explicit.
- Preserve auditability for important administrative and assessment actions.
- Treat security, privacy, accessibility, recovery, and failure behavior as core requirements.
- Keep generated framework conventions unless a recorded decision justifies a change.

## Frontend direction

The replacement public experience is intended to be premium, editorial, sophisticated, interactive, educational, accessible, responsive, and distinctive. Approved typography is Lora Bold for headings and DM Sans for body and interface text.

The user and ChatGPT control UI/UX direction, composition, design-system approval, frontend component design, motion, typography, colours, and user-experience requirements. Codex may integrate approved frontend work but must not independently redesign it. Installed design skills are advisory only.

Previously uploaded school photographs must not determine the replacement homepage's content, composition, or design direction and must not be reused without explicit authorization. Asset selection or creation follows an approved design concept; generic stock photography is not an automatic substitute.

The existing Phase 01A homepage remains implemented and technically verified. It must not be treated as the approved visual baseline or removed before a separately approved replacement task.

## Database position

SQLite verifies the framework locally in Phase 00. No MySQL or MariaDB service was detected during initialization, and no database server was installed. The production database and deployment topology remain future decisions.

## Offline examination position

Phase 03B.11 accepts and implements a bounded offline-continuity architecture on the existing Laravel/Inertia CBT engine:

- the service worker may cache only the authenticated examination attempt document after a server-authorized preparation request;
- IndexedDB stores the attempt package, local typed/objective/handwriting answers, client sequences, pending operation identifiers, and a submission intent;
- synchronization sends bounded idempotent answer operations to Laravel, which reuses the existing answer validation and server-authoritative deadline/version checks;
- stale or rejected operations remain visible as conflicts, while a submission is successful only after the server returns a receipt;
- answer keys, marking data, published results, broad assets, and unrelated application pages are never cached by this feature.

This is an implementation checkpoint, not a production or pilot approval. Browser/storage support, graphics-tablet behavior, shared-device risks, outage recovery, invigilation procedures, and supervised pilot acceptance remain required before operational use. A school-local exam server, broad PWA caching, recognition services, and other offline infrastructure remain deferred.

## Growth expectations

Module boundaries, storage, indexing, authorization, and background processing must eventually support thousands of books, tens of thousands of questions, and additional school modules. Scale targets do not authorize premature microservices or speculative infrastructure.
