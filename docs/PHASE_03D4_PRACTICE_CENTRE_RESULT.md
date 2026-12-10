# Phase 03D.4 — Past Questions & Practice Centre

Date: 2026-12-10  
Status: implemented locally; awaiting visual review and a PHP 8.4+ verification environment

## Scope delivered

Phase 03D.4 adds a separate, authenticated Past Questions and Practice Centre to the existing Student Learning Hub. It is not the official CBT examination system and does not import or expose official examination drafts, snapshots, answer keys or scripts.

Students with a current verified enrollment can browse only published questions for their enrolled grade and subject offerings, filter and paginate the catalogue, start an untimed objective session, save answers, submit once, and review the server-calculated result and explanations. Attempts and history are private to the owning student.

Authorized staff can create and edit draft questions, submit them for review, preview versions and inspect the immutable event history. A separate default-false publisher capability is required to publish or archive a question. Published and archived questions are locked; edits create a new version rather than rewriting a version already used by students.

## Files changed

- `database/migrations/2026_12_10_000022_create_practice_centre_tables.php`
- `app/Models/PracticeQuestion.php`
- `app/Models/PracticeQuestionVersion.php`
- `app/Models/PracticeQuestionOption.php`
- `app/Models/PracticeQuestionEvent.php`
- `app/Models/PracticeAttempt.php`
- `app/Models/PracticeAttemptQuestion.php`
- `app/Models/PracticeAttemptEvent.php`
- `app/Models/StudentRecord.php`
- `app/Models/User.php`
- `app/Policies/PracticeQuestionPolicy.php`
- `app/Providers/AppServiceProvider.php`
- `app/Services/PracticeCentreService.php`
- `app/Http/Requests/Practice/*`
- `app/Http/Controllers/Student/PracticeCentreController.php`
- `app/Http/Controllers/Staff/PracticeQuestionController.php`
- `routes/web.php`
- `resources/js/pages/student/LearningHub.vue`
- `resources/js/pages/student/PracticeCentre.vue`
- `resources/js/pages/student/PracticeSession.vue`
- `resources/js/pages/staff/practice/Index.vue`
- `resources/js/pages/staff/practice/Editor.vue`
- `resources/js/pages/staff/practice/Preview.vue`
- `resources/css/keystone-practice-centre.css`
- `tests/Feature/PracticeCentre/PracticeCentreTest.php`

## Database and authorization

Migration `2026_12_10_000022_create_practice_centre_tables.php` was reviewed and applied locally. It creates versioned questions/options, immutable question and attempt event timelines, student-scoped attempts and randomized option-order snapshots. It also adds `can_manage_practice_questions` and `can_publish_practice_questions`, both defaulting to false.

The service re-resolves the authenticated student's current enrollment on every catalogue, session, answer, submission and history operation. The server controls the eligible grade/subjects, session ownership, answer validation, scoring and submitted state. Duplicate submissions are idempotent. Correct answers and explanations are withheld until submission.

## Verification

| Check | Result |
| --- | --- |
| Focused Pest feature tests | Passed before final route/controller tightening: 3 tests, 75 assertions |
| PHP syntax check | Passed with PHP 8.2 parser for 17 new/changed PHP files |
| TypeScript | `npm run types:check` passed |
| Production build | Previously passed after the Phase 03D.4 frontend was added; the current environment now lacks the required Herd PHP 8.4.1+ executable, so the build cannot regenerate Wayfinder types in this turn |
| Full Laravel suite / PHPStan / Pint | Blocked in this environment because only PHP 8.2.12 is available while Composer requires PHP >= 8.4.1 |
| Migration and route review | Migration applied in the prior verification pass; student and staff route groups are present |
| Browser QA | Automated feature coverage and responsive CSS are present. An authenticated 1440/768/390 browser session was not available in this turn, so visual capture remains a follow-up |

The repository-wide Vite+ check also retains the existing unrelated obstruction: the user-owned untracked Phase 01L4 preview contains an invalid `</br>` tag. It was not modified or staged.

## Security boundaries

- Practice questions use dedicated tables and capabilities; official CBT tables and services remain untouched.
- Public registration cannot grant either practice capability.
- Students cannot choose another grade or subject outside their current verified enrollment.
- Student attempts, answers, scores and history are resource-scoped and server-authorized.
- Staff publication is separate from authoring and requires explicit rights/provenance confirmation.
- Question versions used by an attempt remain immutable through the attempt's version foreign key.

## Outstanding issues and approvals

- Run the full Laravel/PHPStan/Pint/build pipeline with the project's Herd PHP 8.4.1+ executable before calling this milestone fully verified.
- Capture authenticated responsive browser evidence at 1440, 768 and 390 CSS px.
- Approve the final editorial/rights workflow and any production media retention policy before importing external past-question material.
- Quiz Academy, timed challenges, teacher-assigned quizzes, offline practice and question analytics remain outside this milestone.

