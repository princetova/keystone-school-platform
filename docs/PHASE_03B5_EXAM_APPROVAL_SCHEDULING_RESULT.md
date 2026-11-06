# Phase 03B.5 — Admin Examination Approval and Scheduling

Date: 2026-11-06

Implementation commit: `aaf47fd261159eb7360a4e01a913f782f18dcd69` (`Build Phase 03B.5 exam approval scheduling`)

Assignment-start HEAD: `ca8c49629e57968b5004c18314dc5d744433b686` (`Document Phase 03B.4 verification handoff`)

## Result

Phase 03B.5 is implemented and technically verified. Authorized staff can review submitted teacher papers, approve an exact immutable version, return a paper for corrections, reject it with an audited reason, and schedule an approved version. Eligible students see schedule metadata only. No examination question, option, correct answer, marking detail or private review note is sent to the Student Portal, and no student attempt/start workflow was added.

The protected staff entry point is `/staff/examinations`. It inherits the existing `auth` and `verified` middleware and additionally requires the new default-false `can_approve_examinations` capability.

## Files changed in the implementation commit

### Authorization, backend and domain

- `app/Actions/Fortify/CreateNewUser.php`
- `app/Http/Controllers/Staff/ExaminationApprovalController.php`
- `app/Http/Controllers/Student/StudentActivationController.php`
- `app/Http/Controllers/Student/StudentWorkspaceController.php`
- `app/Http/Controllers/Teacher/ExaminationController.php`
- `app/Http/Controllers/Teacher/TeacherActivationController.php`
- `app/Models/ExaminationApprovedVersion.php`
- `app/Models/ExaminationDraft.php`
- `app/Models/ExaminationReviewEvent.php`
- `app/Models/ExaminationSchedule.php`
- `app/Models/ExaminationScheduleEligibility.php`
- `app/Models/User.php`
- `app/Policies/ExaminationDraftPolicy.php`
- `app/Providers/AppServiceProvider.php`
- `app/Services/ExaminationApprovalService.php`
- `routes/web.php`

### Database

- `database/migrations/2026_11_06_000014_create_examination_approval_scheduling_tables.php`
- `database/migrations/2026_11_06_000015_create_examination_eligibility_events_table.php`

### Frontend

- `resources/css/keystone-examination-approval.css`
- `resources/css/keystone-student-portal.css`
- `resources/js/pages/staff/examinations/Index.vue`
- `resources/js/pages/student/Dashboard.vue`
- `resources/js/pages/teacher/examinations/Editor.vue`

### Automated tests

- `tests/Feature/Examinations/ExaminationApprovalSchedulingTest.php`

## Functionality genuinely working

- Submitted papers appear in a protected approval centre with teacher, subject, grade, session, examination type, duration, marks, revision, warnings, full question/option preview, objective keys and theory marks.
- Only a verified user with the explicit default-false examination-approval capability can enter the centre or invoke its decision/scheduling actions. A teacher account does not gain approval power from teacher status or assignment ownership.
- Public applicant registration and student/teacher activation explicitly set the approval capability to false. No public or email-derived privilege path exists.
- Return and rejection require a reason. Teachers can see the recorded decision and correction reason in their existing editor. Returned papers can be edited, revalidated and resubmitted; approved, rejected and scheduled papers remain read-only to their teacher.
- Approval creates an immutable snapshot containing exact metadata, question order, theory/objective content, options, answer keys and marks. The snapshot has a SHA-256 content hash and is uniquely tied to the approved draft revision.
- Review events are append-only and retain actor, action, source state, target state, draft revision, time, reason and context.
- Scheduling is allowed only for an approved version. Opening/closing input is interpreted in `Africa/Lagos` and stored through Laravel's UTC application boundary. Opening must precede closing and the full duration must fit inside the availability window.
- Overlapping schedules for the same academic offering are rejected inside the scheduling transaction. Duplicate decisions and duplicate schedules are rejected.
- The server derives `scheduled`, `available` and `closed` from server time. A future attempt may receive only the lesser of its approved duration and any later approved attempt policy; this phase enforces that the complete duration fits before closing and does not create attempts.
- Eligibility is derived from a verified current student enrollment matching the schedule's academic session and grade. Current eligibility is uniquely materialized per schedule/student and each evaluation is appended to an audit table; changed enrollments are marked ineligible before opening when the workspace refreshes.
- The Student Portal exposes only subject, title, opening/closing date-time, duration and derived status for eligible schedules. It exposes no paper content and offers no fake start button.
- The staff screen preserves the official crest, Lora/DM Sans, deep navy/royal blue/gold, sharp surfaces, selective glass, visible focus, semantic controls, responsive layout and a reduced-motion path.

## Database changes

Migration `000014` adds:

- default-false `users.can_approve_examinations`;
- append-only `examination_review_events`;
- immutable `examination_approved_versions`;
- `examination_schedules`; and
- `examination_schedule_eligibilities`.

Migration `000015` adds append-only `examination_eligibility_events` so eligibility changes remain auditable rather than silently overwriting the current materialized result.

The migrations use foreign keys, unique approved-version/revision constraints, one schedule per approved version, one materialized eligibility per schedule/student, and indexes for review timelines, schedule conflicts and student eligibility. `migrate --pretend` passed before application. Migration `000014` ran locally as SQLite batch 9 and `000015` as batch 10; both report `Ran`.

## Verification results

| Verification                 | Exact result                                                                                                                                                                                                                           |
| ---------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| PHP syntax                   | Passed for all Phase 03B.5 PHP files.                                                                                                                                                                                                  |
| Migration review/application | `migrate --pretend` passed. Migrations `000014` and `000015` applied and report `Ran`.                                                                                                                                                 |
| Routes                       | Three `/staff/examinations` routes are inside existing `auth` + `verified` middleware and the `can:approve-examinations` gate.                                                                                                         |
| Targeted Pest                | Passed: 10 tests / 75 assertions.                                                                                                                                                                                                      |
| Complete Laravel suite       | Passed: 140 tests / 1,193 assertions.                                                                                                                                                                                                  |
| PHPStan                      | Passed with 0 errors.                                                                                                                                                                                                                  |
| Scoped Pint                  | Passed for all changed Phase 03B.5 PHP files.                                                                                                                                                                                          |
| TypeScript                   | `npm run types:check` passed.                                                                                                                                                                                                          |
| Scoped frontend check        | Vite+ formatting passed for five scoped Vue/CSS files; three analyzable Vue files had no warnings or lint errors.                                                                                                                      |
| Production build             | Passed: 3,650 modules transformed in 8.71 seconds; optional `fontaine` notice only.                                                                                                                                                    |
| Responsive browser QA        | Authenticated hidden Chrome passed `/staff/examinations` at 320, 390, 768, 1024 and 1440 CSS pixels. Correct route/title/heading and crest rendered; reduced motion was active; no horizontal overflow or server-error state occurred. |
| Cleanup                      | Disposable QA user count returned 0; hidden server, Chrome listener and isolated browser profile were removed.                                                                                                                         |
| Staged scope                 | `git diff --cached --check` passed before commit; the 24-file application commit excluded all unrelated homepage edits and user-supplied packages.                                                                                     |

The targeted tests cover guest/default-deny/teacher denial, public privilege injection, approval, immutable snapshots, duplicate decisions, return/reason/teacher correction visibility, rejection, invalid duration windows, overlap prevention, enrollment-derived eligibility, enrollment change auditing, Africa/Lagos/server-time boundaries, and metadata-only student exposure. The complete suite covers existing applicant, student, teacher, passkey, MFA, recovery, attendance, enrollment and authoring regressions.

Repository-wide `npm run check` is not claimed as passed because it continues to scan the preserved untracked Phase 01L.4 integration package and stops on its known malformed preview-only `</br>`. The scoped application files pass formatting and lint, and the package was not modified.

## Security boundaries

- Examination approval is a separate capability; teacher assignment, email, registration number and public registration never grant it.
- Every decision and schedule mutation is server-authorized and executed transactionally with row locking. Database uniqueness provides an additional duplicate barrier.
- The teacher's mutable draft and the immutable approved version are separate records. Scheduling references only the approved version.
- Student queries are owner-scoped by the authenticated student record and enrollment-derived eligibility. Only schedule metadata is serialized to the Student Portal.
- The approved snapshot, answer keys and review notes remain server-side and are never included in student props.
- All lifecycle comparisons use server time. Browser-supplied success flags or client clock values are not trusted.

## Outstanding issues and decisions requiring approval

- The final staff role/permission administration model remains deferred. There is deliberately no public UI or hardcoded account for granting `can_approve_examinations`; trusted provisioning must be handled by a separately approved staff-access workflow.
- This phase creates no student attempt, start action, answer storage, autosave, submission, marking, results or offline CBT behavior. Those require their own approved architecture and must preserve the distinction between locally saved, synchronized and server-confirmed submission.
- Schedule cancellation/rescheduling, notification delivery, accommodations/extra time and publication policy are not approved and were not invented.
- State materialization is refreshed on protected staff/student access; a deployment scheduler/queue strategy should be approved before attempt delivery depends on background state changes.
- Revalidate transaction locking, time-zone storage and conflict behavior against the eventual production database. SQLite remains the temporary local database.
- The existing unrelated homepage modifications and untracked user assets remain outside this commit and untouched.

No examination content is exposed to students before an approved opening time. In this milestone, no examination content is exposed to students at any time because the attempt/delivery engine remains intentionally absent.
