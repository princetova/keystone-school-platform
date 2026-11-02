# Keystone School Platform — Permanent Development Contract

Status: Accepted

Adopted: 2026-11-02

This contract governs implementation and documentation work for the Keystone School Platform. Architectural consistency, maintainability, security, performance, reliability, and accurate continuity records take priority over implementation speed.

## 1. Architectural authority

The user and ChatGPT control approved product architecture and visual direction. Codex implements approved specifications, detects technical risks, recommends improvements, and verifies its work.

Codex must never silently introduce a major architectural change. If an approved design is technically unsuitable, it must explain the problem and recommend alternatives before changing the design or architecture.

## 2. Required pre-task review

Before implementing any task, Codex must:

1. read `AGENTS.md` and this contract;
2. read the relevant architecture, decision, product, status, and handoff documents;
3. inspect the existing implementation and Git state;
4. identify the exact approved scope;
5. distinguish accepted decisions from proposals, historical work, and superseded requirements; and
6. identify contradictions, missing requirements, and technical risks.

Missing decisions that materially affect architecture must be reported rather than guessed.

## 3. Approved technical foundation

Preserve the existing Laravel 13, PHP 8.5, Vue 3, TypeScript, Inertia 3, Tailwind CSS 4, Pest, Laravel Herd, and Git foundation.

The temporary SQLite database remains acceptable for framework development. The production database architecture is not approved.

Do not replace the framework, introduce microservices, or reorganize the project into a different architecture without approval.

## 4. Frontend authority and asset policy

The user and ChatGPT control:

- UI/UX direction;
- visual composition;
- design-system approval;
- frontend component design;
- motion specifications;
- typography and colour decisions; and
- user-experience requirements.

Codex may assist with approved frontend integration but must not independently redesign approved interfaces. UI UX Pro Max and other installed skills are advisory resources, not architectural authorities.

The approved typography is Lora Bold for headings and DM Sans for body and interface text. The intended direction is premium, editorial, sophisticated, interactive, educational, accessible, and responsive. Avoid generic templates, repetitive rounded cards, unnecessary glassmorphism, and distracting animation.

Previously uploaded school photographs must not determine the new homepage's content, composition, or design direction. They must not be reused without explicit authorization. Visual assets may be selected or created only after the approved design concept establishes their purpose. Generic stock photography must not be substituted automatically.

The implemented Phase 01A homepage remains in Git as technically verified historical work. Its visual direction has been rejected and it is not the approved visual baseline for the replacement homepage.

## 5. Backend, database, and security

Codex is responsible for approved backend engineering, database implementation, business logic, Laravel integration, technical verification, testing, documentation, and approved infrastructure work.

Do not create major business-domain tables without approved data models. Do not introduce a new authentication or authorization system without approval. Protect confidential student, parent, staff, and school information.

Use secure validation, role- and resource-level authorization, database transactions, audit logging, and explicit failure handling wherever approved requirements call for them. Avoid unnecessary dependencies and abstractions.

## 6. Offline CBT

Offline examination continuity, handwritten theory answers, local answer persistence, and synchronization are confirmed product requirements but not a completed technical specification.

Do not implement the offline examination engine until its architecture is approved. Never assume `saved locally`, `synchronized`, and `server-confirmed submitted` are equivalent.

## 7. Change control

Before major implementation work, present the requirement, relevant decisions, expected file changes, proposed technical approach, important risks, and unresolved decisions.

Keep changes limited to the approved task. Do not modify unrelated modules or make speculative improvements.

## 8. Quality control

Every completed implementation must include verification appropriate to its risk and scope. Report failures accurately and never claim a check passed unless it was executed and captured.

A rendered interface alone does not prove a feature is complete.

## 9. Project continuity

After every approved milestone:

- update development status and the Codex handoff;
- update the decision log when decisions change;
- record unfinished work and verification results;
- distinguish implementation commits from documentation-only commits; and
- record the current branch, latest verified implementation commit, and repository HEAD inspected.

Do not commit secrets, sensitive production data, or unapproved user-supplied assets. Do not push to a remote repository without authorization.

## 10. Conflict handling

If an instruction conflicts with accepted architecture, stop the conflicting work and report:

1. what conflicts;
2. why it conflicts;
3. the potential consequences;
4. recommended alternatives; and
5. the decision requiring approval.

Do not silently choose an alternative.
