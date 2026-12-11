# Phase 03B.10 — Examination Monitoring Centre

## Scope

Implemented the protected, observation-only Examination Monitoring Centre at `/admin/examinations/monitoring` on the existing Laravel/Inertia CBT records. No second examination system, answer viewer, force-submit control, timer extension, reset, reopen, or answer mutation was introduced.

## Implemented functionality

- Added the `monitor-examinations` gate. Access requires a verified user with both `can_access_administrative_portal` and the explicit `can_approve_examinations` capability; ordinary staff and teachers remain denied by default.
- Added server-derived examination groups (upcoming, active, completed, attention) and participation totals from eligible students and unique attempts.
- Added paginated student monitoring with search and status filtering. The payload contains identity needed for authorized operations, timestamps, submission state and problem-report metadata only; it never includes approved question content, answer keys, answer text or handwriting.
- Added status derivation: `not_started`, `in_progress_recent`, `in_progress_stale`, `submitted`, `finalized_by_deadline`, and `requires_attention`. A stale contact is an operational signal only and is not treated as cheating or proof that a student stopped answering.
- Added a server-authoritative heartbeat endpoint for an active, authorized attempt. It updates `last_activity_at` only, is throttled, cannot alter answers or extend deadlines, and finalizes an expired attempt through the existing deadline path.
- Added a 20-second authorized polling refresh that pauses while the tab is hidden and displays a visible stale-data warning after a failed refresh.
- Added responsive, keyboard-accessible admin UI with sharp-edged selective glass surfaces, Lora/DM Sans, status text plus color, reduced-motion support, and mobile-safe table overflow.
- Added a non-invasive 30-second heartbeat call to the existing student CBT attempt page.

## Files changed

- `config/keystone.php`
- `app/Models/ExaminationScheduleEligibility.php`
- `app/Providers/AppServiceProvider.php`
- `app/Services/AdministrativeWorkspaceService.php`
- `app/Services/ExaminationAttemptService.php`
- `app/Services/ExaminationMonitoringService.php`
- `app/Http/Controllers/Staff/ExaminationMonitoringController.php`
- `app/Http/Controllers/Student/ExaminationAttemptController.php`
- `routes/web.php`
- `resources/js/pages/admin/examinations/Monitoring.vue`
- `resources/js/pages/student/examinations/Attempt.vue`
- `tests/Feature/Examinations/ExaminationMonitoringTest.php`
- this report plus the status, handoff and decision documents

No migration was required: `examination_attempts.last_activity_at` already existed and is updated under the existing attempt transaction. No database schema or authentication system was duplicated.

## Verification

Implementation checkpoints: `922070d` and the eligible-student isolation fix `06e8a54`.

| Check | Result |
| --- | --- |
| Focused Pest monitoring test | Passed: 3 tests / 46 assertions |
| Complete Laravel suite | Passed: 238 tests / 2,545 assertions; 1 existing warning |
| PHPStan (`composer types:check`) | Passed: 0 errors |
| Scoped Pint on Phase 03B.10 files | Passed |
| TypeScript (`npm run types:check`) | Passed |
| Production build with Herd PHP 8.5 | Passed: 3,773 modules transformed |
| Route registration | Passed for monitoring and heartbeat routes |
| `npm run check` | Blocked before analysis by an unrelated untracked Phase 01L.4 preview `</br>` syntax error at `Keystone_Phase01L4_Final_Frontend_For_Codex/preview/Keystone_Homepage_FINAL_01L4.html:1286`; no user package was modified |
| Authenticated browser QA | Automated Inertia coverage passed. A real authenticated multi-width browser capture remains pending approved seeded credentials; no production or real student records were used. |

## Security and limitations

- Monitoring is read-only by design. It does not make a connectivity judgment about cheating, does not track devices, and does not expose private answers.
- Problem reports and review flags are surfaced as metadata only. A full administrative problem-resolution workflow remains a separate milestone.
- The current explicit authorization reuses the approved examination-administrator capability (`can_approve_examinations`) together with the administrative-portal gate. A distinct monitoring-officer capability can be introduced later if the school approves that role boundary.
- Polling is intentionally simple and controlled; WebSockets, background jobs, forced actions, proctoring, webcam, keystroke and continuous-location collection remain out of scope.

## Next approved milestone

Review the Monitoring Centre with school operations and approve any separate workflow for resolving problem reports or other exceptional examination actions before adding operational controls.
