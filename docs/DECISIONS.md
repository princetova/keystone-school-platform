# Keystone School Platform — Decision Log

Only decisions marked **Accepted** authorize implementation. Proposed or deferred items require review.

| ID      | Date       | Status   | Decision                                                                                                                                           | Rationale                                                                                                                                                             |
| ------- | ---------- | -------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| KSP-001 | 2026-11-02 | Accepted | Git and repository documentation are the source of truth.                                                                                          | Development must survive AI-session replacement and preserve a verifiable implementation history.                                                                     |
| KSP-002 | 2026-11-02 | Accepted | Initialize with Laravel 13 and the official Vue starter kit using Vue 3, TypeScript, Inertia.js, and Tailwind CSS.                                 | This is the approved Phase 00 application baseline.                                                                                                                   |
| KSP-003 | 2026-11-02 | Accepted | Retain the official authentication starter kit as scaffolding only.                                                                                | The school's final identity, multi-role, and authorization design needs a dedicated specification.                                                                    |
| KSP-004 | 2026-11-02 | Accepted | Use Pest for baseline automated testing.                                                                                                           | It is supported by the official generator and provides the approved initial test harness.                                                                             |
| KSP-005 | 2026-11-02 | Accepted | Use SQLite temporarily for Phase 00 local verification.                                                                                            | No MySQL/MariaDB service is configured; the production database decision is intentionally deferred.                                                                   |
| KSP-006 | 2026-11-02 | Accepted | Do not implement school business schemas or portal interfaces during Phase 00.                                                                     | Those require approved portal specifications and designs.                                                                                                             |
| KSP-007 | 2026-11-02 | Accepted | Reserve Lora Bold for headings and DM Sans for body/interface text in the future design system.                                                    | This is the approved visual identity direction; applying it belongs to the design phase.                                                                              |
| KSP-008 | 2026-11-02 | Accepted | Give the generated PHPStan command a project-local 512 MB limit.                                                                                   | Herd PHP's 128 MB default caused parallel analysis to exhaust memory; the project-local option makes `composer test` repeatable without changing system PHP settings. |
| KSP-009 | 2026-11-02 | Accepted | Build Phase 01A only from approved school photography, treat the extracted crest as temporary, and label unbuilt platform capabilities as planned. | The public site must remain authentic and must not present fabricated media, an interim crest, or future portal capabilities as final or operational.                 |

## Proposals and deferred decisions

The following are not approved implementation choices yet:

- modular-monolith domain organization and exact module boundaries;
- final production database and hosting topology;
- PWA, IndexedDB, synchronization, and school-local examination server architecture;
- graphics-tablet versus direct-touch hardware support;
- vector handwriting/drawing libraries and optional recognition services;
- cloud/private object storage strategy; and
- finalized identity, role, guardian, staff, and resource-authorization models.

## Decision process

For a major change, document the problem, constraints, considered options, trade-offs, recommendation, and migration impact. Obtain approval before changing implementation, then update this log and the handoff.
