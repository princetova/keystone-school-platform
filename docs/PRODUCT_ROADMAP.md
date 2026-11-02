# Keystone School Platform — Product Roadmap

Status: Planning only

This document organizes approved direction and future planning areas. It does not authorize implementation. Only an accepted decision and an explicitly approved task may move an item into implementation.

## Status language

- **Implemented** — present in the repository.
- **Technically verified** — relevant checks were executed and recorded for a specific commit.
- **Design approved** — the user and ChatGPT have accepted the visual and experience specification.
- **Approved for implementation** — an explicit task authorizes implementation.
- **Proposed** — requires review and does not authorize implementation.
- **Future capability** — part of the product vision without an approved delivery specification.
- **Superseded** — retained for history but no longer governs new work.

## Completed historical milestones

### Phase 00 — Repository initialization

- Laravel 13 and the official Vue starter foundation were initialized.
- PHP 8.5, Vue 3, TypeScript, Inertia 3, Tailwind CSS 4, Pest, Herd, Git, and temporary SQLite were verified.
- Final production data, identity, hosting, and offline-examination architectures remained deferred.

### Phase 01A — First public homepage iteration

- A public design foundation and homepage were implemented and technically verified.
- The iteration used the previously supplied school photographs.
- Its visual direction was subsequently rejected and is not the approved baseline for the replacement homepage.
- The implementation remains in Git history and must not be removed without a separately approved task.

## Current milestone

### Architecture governance alignment

- Adopt the permanent development contract.
- Supersede the former school-photography requirement.
- Align architecture, status, decision, and handoff documentation.
- Create planning-only specifications without inventing implementation decisions.

## Next proposed planning milestone

### Replacement public homepage content and user-experience specification

Before any redesign or implementation, the specification should define:

- audiences and user needs;
- approved school content and claims;
- page purpose, hierarchy, and journeys;
- accessibility and responsive behavior;
- motion intent;
- component and design-system requirements;
- visual-asset purposes and approval rules; and
- acceptance criteria.

This milestone is proposed only. The present documentation task does not authorize the redesign.

## Future planning areas

The confirmed ecosystem includes the following areas, but their sequence, scope, and implementation are not yet approved:

- identity and access;
- student, parent, teacher, and authorized administration portals;
- public admissions and authenticated admissions operations;
- examinations and offline-capable CBT;
- Keystone Learning Hub, digital library, past questions, Quiz Academy, and learning resources;
- communications and content publishing;
- finance and school operations; and
- alumni experiences.

Each area must be planned portal-by-portal and must define users, journeys, data, permissions, failure behavior, security, integrations, and acceptance criteria before implementation.

## Prioritization labels

Future specifications should classify scope as:

- **Essential** — required for a safe and usable first release;
- **Enhancement** — valuable after the essential workflow is stable; or
- **Future capability** — intentionally deferred and not marketed as operational.
