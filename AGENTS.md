# Keystone School Platform Agent Instructions

This repository is the source of truth for the Keystone British Schools platform. AI-session memory and installed skills are supplementary and must never override the repository, Git history, accepted decisions, or the permanent development contract.

## Required pre-task review

Before any implementation, documentation, configuration, infrastructure, or dependency task:

1. Read `docs/DEVELOPMENT_CONTRACT.md`.
2. Read `docs/PROJECT_VISION.md`, `docs/ARCHITECTURE.md`, and `docs/DECISIONS.md`.
3. Read the relevant planning specifications for the task.
4. Read `docs/DEVELOPMENT_STATUS.md` and `docs/CODEX_HANDOFF.md`.
5. Inspect the current branch, recent commits, working tree, and existing implementation. Preserve unrelated user changes.
6. Identify the exact approved scope, applicable decisions, contradictions, missing requirements, and technical risks.
7. Keep accepted requirements, proposals, deferred decisions, historical work, and superseded requirements clearly separated.

Do not invent a missing decision. If it materially affects architecture or product behavior, report it and wait for approval.

## Architecture and product authority

- The user and ChatGPT retain authority over product requirements, UI/UX direction, and major architecture decisions.
- Do not replace Laravel, introduce microservices, reorganize the application into a different architecture, or make a major framework, persistence, authentication, authorization, offline, deployment, dependency, or module-boundary change without an accepted decision.
- Preserve Laravel's official generated structure unless an accepted decision says otherwise.
- The official authentication starter kit is scaffolding, not the final school identity and authorization model.
- Do not create school business-domain tables, placeholder portals, or speculative screens without an approved specification.

## Frontend authority

- The user and ChatGPT control UI/UX direction, visual composition, design-system approval, frontend component design, motion specifications, typography, colours, and experience requirements.
- Codex may implement or integrate an approved frontend specification, but it must not independently redesign an approved interface.
- UI UX Pro Max and all other installed skills are advisory resources, not architectural or design authorities.
- Approved typography is Lora Bold for headings and DM Sans for body and interface text.
- The visual direction is premium, editorial, sophisticated, interactive, educational, accessible, and responsive. Avoid generic dashboard templates, repetitive rounded cards, unnecessary glassmorphism, and distracting motion.
- Previously uploaded school photographs must not determine the new homepage's content, composition, or design direction and must not be reused without explicit authorization.
- Select or create visual assets only after an approved design concept establishes their purpose. Do not automatically substitute generic stock photography.
- The existing Phase 01A homepage is retained as technically verified historical work, not as an approved visual baseline. Do not remove or redesign it without a separate approved task.

## Backend, data, and security

- Codex is responsible for approved backend engineering, database implementation, business logic, Laravel integration, technical verification, testing, documentation, and approved infrastructure work.
- Do not create major business-domain tables before their data models, ownership, retention, and authorization rules are approved.
- Do not introduce a new authentication or authorization system without approval.
- Protect confidential student, parent, staff, and school information. Never commit `.env`, credentials, API keys, passwords, private records, or production data.
- Apply secure validation, role- and resource-level authorization, transactions, audit logging, and failure handling wherever the approved requirements call for them.
- Avoid unnecessary dependencies and abstractions.

## Offline examinations

- Phase 03B.11 accepts a staged offline CBT continuity architecture: a restricted attempt-document service worker cache, IndexedDB local answer persistence, explicit pending-operation synchronization, and server-confirmed submission intents.
- This approval is limited to the implemented Phase 03B.11 boundaries. Do not add broad PWA caching, answer-key/marking-data caching, school-local exam servers, continuous location tracking, or other offline infrastructure without a new accepted decision.
- Never treat `saved locally`, `synchronized`, and `server-confirmed submitted` as equivalent states.
- Never display a successful submission state until the authoritative server has confirmed it.
- The server remains authoritative for identity, eligibility, approved version, deadlines, accepted answers, submission, marking, and results. Pilot and production readiness require separate browser/device testing and operational approval.

## Change control

Before major implementation work, present:

- the requirement being implemented;
- relevant accepted decisions;
- files expected to change;
- the proposed technical approach; and
- important risks and unresolved decisions.

Keep work limited to the approved task. Do not modify unrelated modules or make speculative improvements.

## Local environment

- The canonical Herd URL is `http://keystone-school-platform.test`.
- Herd provides PHP 8.5. The machine-wide shell may resolve XAMPP PHP 8.2, which is incompatible with Laravel 13.
- The verified executable is `C:\Users\HP\.config\herd\bin\php85\php.exe`. Use it directly when `herd php` or `php` does not resolve to PHP 8.5.
- Do not change system software or global configuration without authorization.
- SQLite is the temporary development database. The production database remains undecided.

## Quality control

- Run checks appropriate to the approved change. For the complete application baseline, use `composer test`, `npm run check`, `npm run types:check`, and `npm run build` with Herd PHP 8.5 available to child processes.
- Report exactly what ran and what passed. A focused check is not evidence that the full suite passed.
- A rendered interface is not sufficient evidence that a feature is complete. Verify the approved behavior, failure states, accessibility, responsiveness, and integration boundaries that are in scope.
- Do not transfer earlier test results to a new commit unless the relevant checks were rerun.

## Project continuity

- Update `docs/DEVELOPMENT_STATUS.md` and `docs/CODEX_HANDOFF.md` after every approved implementation milestone.
- Update `docs/DECISIONS.md` whenever a decision is accepted, superseded, or deprecated.
- Record the current branch, latest verified implementation commit, repository HEAD inspected, completed work, captured verification, outstanding issues, and next approved task.
- Documentation-only commits must not be represented as application-verified commits.
- Do not push, create a remote repository, publish the application, or commit untracked user assets without explicit authorization.

## Conflict handling

If an instruction conflicts with accepted architecture, stop the conflicting implementation and report:

1. the conflicting instructions or decisions;
2. why they conflict;
3. the potential consequences;
4. recommended alternatives; and
5. the decision requiring approval.

Do not silently select an alternative.
