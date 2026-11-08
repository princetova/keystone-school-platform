# Phase 03B.6 — Student CBT Examination Interface and Attempt Engine

Date verified: 2026-11-08

Status: Implemented and technically verified. The scoped implementation commit is created after this report is integrated; `docs/CODEX_HANDOFF.md` records that commit in the follow-up continuity update.

## Implemented functionality

- Added an authenticated Student Portal examination workspace with Upcoming, Available, In Progress and Submitted / History groups. Queries are restricted to schedules for which the signed-in student has a materialized eligible enrollment.
- Added server-authorized examination starts. The start transaction rechecks the activated student identity, current eligibility, schedule window and approved-version SHA-256 fingerprint before creating an attempt.
- Bound every attempt permanently to the exact approved examination version. Student-facing props contain only question type, number, prompt and option text; correct keys, marks, review metadata and the full approved snapshot are never serialized.
- Added a database unique constraint for one attempt per schedule/student, row locking, and recovery from concurrent unique-start races. A duplicate request resumes the existing attempt instead of creating another.
- Added an immutable effective deadline equal to the earlier of `started_at + duration` and schedule closing time. Server-side writes enforce it independently of the browser timer.
- Added request-time deadline finalization plus the scheduled `examinations:finalize-expired` command every minute. Deadline finalization keeps only the last server-acknowledged answers and issues a receipt.
- Added objective answer persistence, typed theory persistence and durable normalized Pointer Events handwriting strokes. Handwriting data is stored separately from any future teacher annotation model.
- Added per-answer monotonic client sequences. Stale or out-of-order saves cannot overwrite a newer acknowledged answer.
- Added distinct question-review bookmarks and question-problem reports with controlled categories and optional explanations.
- Added manual submission confirmation with an unanswered count. Manual submission first flushes pending saves and stops if any answer lacks server acknowledgement. Confirmed submissions are idempotent and freeze all answer/review/report writes.
- Added a server-confirmed receipt view with the receipt identifier, submission time and manual/deadline reason.
- Connected the existing student dashboard Examination navigation to `/student/examinations` without changing the homepage, Fortify, passkeys, MFA, recovery or applicant authentication.

## Files changed

### Backend and database

- `app/Console/Commands/FinalizeExpiredExaminationAttempts.php`
- `app/Http/Controllers/Student/ExaminationAttemptController.php`
- `app/Http/Controllers/Student/ExaminationWorkspaceController.php`
- `app/Models/ExaminationApprovedVersion.php`
- `app/Models/ExaminationAttempt.php`
- `app/Models/ExaminationAttemptAnswer.php`
- `app/Models/ExaminationAttemptEvent.php`
- `app/Models/ExaminationQuestionFlag.php`
- `app/Models/ExaminationQuestionProblemReport.php`
- `app/Models/ExaminationSchedule.php`
- `app/Policies/ExaminationAttemptPolicy.php`
- `app/Providers/AppServiceProvider.php`
- `app/Services/ExaminationAttemptService.php`
- `database/migrations/2026_11_08_000016_create_examination_attempt_tables.php`
- `routes/console.php`
- `routes/web.php`

### Frontend

- `resources/css/keystone-cbt.css`
- `resources/js/pages/student/Dashboard.vue`
- `resources/js/pages/student/examinations/Attempt.vue`
- `resources/js/pages/student/examinations/Index.vue`
- `resources/js/pages/student/examinations/Receipt.vue`

### Tests and documentation

- `tests/Feature/Examinations/StudentCbtAttemptTest.php`
- `docs/PHASE_03B6_STUDENT_CBT_RESULT.md`
- `docs/DEVELOPMENT_STATUS.md`
- `docs/CODEX_HANDOFF.md`

No dependency, homepage, authentication architecture or teacher/admin examination-authoring file was changed. Existing unrelated homepage modifications and user-supplied packages were preserved and excluded from the scoped commit.

## Database changes

Migration `2026_11_08_000016_create_examination_attempt_tables.php` creates:

- `examination_attempts`: schedule, immutable approved-version reference, student owner, state, server timestamps, immutable deadline, submission reason and unique receipt;
- `examination_attempt_answers`: one row per attempt/question with objective, typed theory, handwriting, monotonic client sequence and server acknowledgement time;
- `examination_question_flags`: one review bookmark per attempt/question;
- `examination_question_problem_reports`: one categorized problem report per attempt/question;
- `examination_attempt_events`: append-only attempt/security timeline.

Important constraints include a unique schedule/student attempt, unique attempt/question answer, flag and report rows, a unique receipt, foreign keys and deadline/status indexes. The reviewed migration was previewed before application and reports `Ran` locally as SQLite batch 11.

## Authorization and security boundaries

- All routes use the existing `auth` and `verified` middleware group.
- `ExaminationAttemptPolicy` defaults to ownership through the activated `StudentRecord`; another eligible student receives HTTP 403 for the attempt.
- Starting an examination never trusts a registration number or client eligibility claim. It resolves the authenticated account's activated student record and server-side enrollment eligibility.
- The browser cannot choose an approved version, start time, deadline, official save time, submission time, receipt or submission reason.
- Correct answer keys and marks remain inside the server-side approved snapshot and are absent from Inertia student props.
- Submitted/deadline-finalized attempts are read-only. Teachers have no write access to student response rows in this phase.
- Full offline synchronization is deliberately not claimed. The UI says Saving to server, Server saved or Not saved and warns before leaving with unacknowledged work.

## Verification results

| Check                     | Exact result                                                                                                                                                                                                                                                                 |
| ------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Migration review          | Passed: `migrate --pretend` emitted the five intended tables and reviewed constraints only.                                                                                                                                                                                  |
| Migration application     | Passed: migration `000016` reports `Ran` in local SQLite batch 11.                                                                                                                                                                                                           |
| Routes                    | Passed: seven Student CBT routes registered under existing verified authentication.                                                                                                                                                                                          |
| Targeted Pest             | Passed: 11 tests / 91 assertions. Covers early/unauthorized/ineligible/tampered starts, duplicate attempts, isolation, hidden keys/marks, stale saves, objective/theory/handwriting recovery, review/report separation, idempotent freeze/receipt and deadline finalization. |
| Complete Laravel suite    | Passed: 151 tests / 1,284 assertions.                                                                                                                                                                                                                                        |
| Pint                      | Passed.                                                                                                                                                                                                                                                                      |
| PHPStan                   | Passed with 0 errors.                                                                                                                                                                                                                                                        |
| TypeScript                | `npm run types:check` passed.                                                                                                                                                                                                                                                |
| Scoped frontend check     | Passed for the three CBT pages, CBT stylesheet and modified Student Dashboard with no warnings or lint errors.                                                                                                                                                               |
| Production build          | Passed: 3,657 modules transformed in 8.41 seconds; optional `fontaine` notice only.                                                                                                                                                                                          |
| Browser QA                | Passed authenticated start/save/refresh/failure/retry/submit/receipt at 320, 390, 768, 1024 and 1440 CSS pixels. Every viewport had `scrollWidth === innerWidth`; timer, navigator, question and save state remained visible.                                                |
| Interruption/save failure | Passed: refresh recovered typed theory and Pointer Events strokes. Simulated network loss changed the visible state to Not saved; retry returned to Server saved before final submission.                                                                                    |
| Authentication regression | Full Laravel suite passed existing applicant, password, passkey, MFA and recovery tests. Login and student routing worked in authenticated browser QA.                                                                                                                       |
| Scope/whitespace          | `git diff --check` passed apart from Git's pre-existing CRLF notice on the unrelated modified `Welcome.vue`; that file was not staged.                                                                                                                                       |

Browser evidence is retained outside the repository under `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\verification\phase03b6-browser-qa`. The isolated QA database, credentials and screenshots are not project files and are not committed. The temporary server and temporary application config cache were stopped/removed after QA.

## Outstanding issues and deferred work

- Deployment must run Laravel's scheduler continuously for background deadline finalization. Request-time enforcement remains active even if the scheduler is delayed.
- Revalidate row locking, unique-race behavior, scheduler overlap and migration performance against the eventual production database; production database selection remains undecided.
- Full offline attempt capture/synchronization, IndexedDB recovery and reconnect conflict handling remain a separately approved milestone. This phase makes no offline-success claim.
- Marking, scoring, teacher annotations, results publication, examination monitoring/proctoring and question-bank integration are not implemented.
- The browser QA server was temporary and is stopped. The canonical configured development URL remains `http://keystone-school-platform.test`.

No additional architectural decision is required for this completed slice. Approval is required before adding offline examination behavior, marking/results, monitoring or a broader examination administration module.
