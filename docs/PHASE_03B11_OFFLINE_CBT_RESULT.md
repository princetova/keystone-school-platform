# Phase 03B.11 — Offline CBT and Reliable Answer Synchronization

## Result

Phase 03B.11 is implemented as a bounded continuity layer on the existing Laravel 13, Vue 3, TypeScript, Inertia 3 CBT workflow. The online examination path, authentication, eligibility, monitoring, marking and result publication boundaries remain intact.

This is a locally verified implementation checkpoint. It is not a production deployment, supervised pilot approval, or claim of full browser/device compatibility.

## Files changed

### Backend and database

- `app/Http/Controllers/Student/ExaminationAttemptController.php`
- `app/Models/ExaminationAnswerSyncOperation.php`
- `app/Models/ExaminationSubmissionIntent.php`
- `app/Services/OfflineExaminationSyncService.php`
- `database/migrations/2026_12_11_000028_create_examination_offline_sync_tables.php`
- `routes/web.php`

### Frontend and browser storage

- `resources/js/composables/useOfflineExam.ts`
- `resources/js/pages/student/examinations/Attempt.vue`
- `resources/css/keystone-cbt.css`
- `public/examination-sw.js`

### Tests and documentation

- `tests/Feature/Examinations/OfflineExaminationTest.php`
- `AGENTS.md`
- `docs/ARCHITECTURE.md`
- `docs/DECISIONS.md` (KSP-034)
- `docs/DEVELOPMENT_STATUS.md`
- `docs/CODEX_HANDOFF.md`
- `docs/PHASE_03B11_OFFLINE_CBT_RESULT.md`

No authentication, homepage, monitoring, marking, result, dependency or production configuration was replaced.

## Implemented behavior

1. An authorized in-progress attempt can request an offline package. The server verifies the approved-version hash and returns only the student-safe question content, server deadline and server time.
2. The browser stores the package and answer state in IndexedDB. Typed, objective, and handwriting-stroke payloads retain client sequence numbers and local synchronization state.
3. The service worker is deliberately narrow: it may cache only the authenticated attempt document after an explicit preparation message. It does not cache answer keys, marking data, results, broad assets, APIs or unrelated pages.
4. Pending answer operations carry UUIDs and are persisted server-side with a unique attempt/operation constraint. Retries are idempotent.
5. Server synchronization reuses the existing answer validation and persistence service, checks the approved version and deadline, prevents cross-student access through the existing policy, and returns acknowledged, stale or rejected states.
6. An offline submission creates a one-time submission intent. The UI remains pending until the server confirms the final submission and returns the authoritative receipt code.
7. Expired attempts remain server-controlled. A late synchronization request cannot extend a deadline or change a submitted attempt.

## Database changes

Migration `2026_12_11_000028_create_examination_offline_sync_tables.php` adds:

- `examination_answer_sync_operations`: attempt, operation UUID, question, client sequence, payload hash, state, failure reason and server acknowledgment time; unique by attempt and operation UUID.
- `examination_submission_intents`: one submission intent per attempt, unique intent UUID, pending/accepted state, receipt code and resolution timestamps.

The migration was applied successfully to the local SQLite database. Production locking, indexing and transaction behavior must be revalidated against the eventual production database.

## Verification

| Check                                                  | Result                                                                                                      |
| ------------------------------------------------------ | ----------------------------------------------------------------------------------------------------------- |
| Focused offline Pest tests                             | Passed: 5 tests / 23 assertions                                                                             |
| Complete Laravel Pest suite                            | Passed: 243 tests / 2,568 assertions; one existing warning                                                  |
| PHPStan under Herd PHP 8.5                             | Passed: zero errors                                                                                         |
| `npm run types:check`                                  | Passed                                                                                                      |
| Production `npm run build` with Herd PHP 8.5 on `PATH` | Passed; existing optional `fontaine` notice and one unresolved runtime media path remain non-blocking       |
| Repository-wide `npm run check`                        | Not claimed; preserved untracked Phase 01L.4 preview package contains malformed preview-only `</br>` markup |
| Browser/device offline QA                              | Not completed; no approved seeded credentials, supported-device matrix or graphics tablet was supplied      |

The focused tests cover safe preparation without answer keys, idempotent synchronization, duplicate prevention, receipt-backed submission, cross-student denial, submitted-attempt immutability, out-of-order client sequences, and deadline reconciliation.

## Security and recovery boundaries

- Authentication and authorization remain Laravel/Fortify and existing student attempt policies.
- The browser never decides eligibility, approved version, deadline, accepted answer, marking or final submission.
- Client-supplied sequences and operation identifiers are validation inputs, not authority. Server records and constraints decide accepted state.
- Shared-device risk remains: a supervised pilot must verify browser profile isolation, logout behavior, storage clearing and service-worker cleanup.
- Storage quota, private browsing, browser eviction, device power loss, clock drift and service-worker update behavior require explicit field testing.
- Handwriting data remains vector stroke payloads and is not converted to images or recognized text by this milestone.

## Pilot and production gates

Before a supervised pilot, the school must approve:

- supported browser and tablet versions, including actual graphics-tablet and touch behavior;
- storage-quota and eviction handling, shared-device wipe procedures and service-worker lifecycle checks;
- reconnection, duplicate retry, deadline-boundary, power-loss and browser-restart drills;
- invigilation and recovery procedures for local-only, synchronized, conflict and pending-submission states;
- monitoring/reconciliation procedures and data-retention/privacy review.

Until those checks are completed and accepted, this feature must not be described as pilot-ready or production-ready. No deployment, push or production configuration change was performed.

## Outstanding decisions

- Final supported browser/tablet matrix and graphics-tablet procurement.
- Production database and transaction/locking validation.
- Offline data retention, wipe and privacy policy for supervised devices.
- Operational pilot owner, invigilator recovery authority and incident procedures.
- Whether any future local examination server or broader offline capability is needed; neither is implemented here.
