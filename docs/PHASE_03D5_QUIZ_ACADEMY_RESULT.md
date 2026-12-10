# Phase 03D.5 — Quiz Academy

Date: 2026-12-10  
Status: implemented and locally verified  
Application checkpoints: `b5af3ea` (`feat(quiz): add quiz academy`) and `25c06bf` (`fix(quiz): finalize expired sessions on resume`)

## Phase 03D.4 verification gate

The compatible Herd interpreter was located at `C:\Users\HP\.config\herd\bin\php85\php.exe` and reports PHP 8.5.13. Migration `2026_12_10_000022_create_practice_centre_tables.php` is applied locally as batch 17.

Before Quiz Academy work, the complete Laravel suite passed with 214 tests and 2,165 assertions. The focused Practice Centre suite passed with 3 tests and 75 assertions. PHPStan and targeted Pint passed, `npm run types:check` passed, the scoped Vite Plus check passed, and the production build completed with 3,746 transformed modules. The known global frontend-check obstruction remains the unrelated untracked Phase 01L4 preview's invalid `</br>` tag; no user-owned package was changed.

## Quiz Academy delivered

Quiz Academy is available from the Student Learning Hub at `/student/quiz-academy` and uses the existing published, versioned practice-question bank. No duplicate question bank or separate authentication system was introduced.

Functional modes:

- Quick Practice — short subject-focused quiz.
- Topic Challenge — subject and topic-scoped quiz.
- Timed Challenge — 5, 10 or 15 minutes, with a server-created deadline.

Students receive a dashboard with authorized subjects/topics, available modes, real activity totals, score trend data only when recorded attempts exist, and private quiz history. Mixed Revision, Personal Challenge and Teacher-Assigned Quiz are shown as planned extensions and are not functional.

Quiz attempts reuse `practice_attempts`, `practice_attempt_questions` and immutable version snapshots. The new migration `2026_12_10_000023_add_quiz_academy_fields_to_practice_attempts.php` adds mode, duration, server deadline, expiration state and review marks. Timed submission, answer saving and review actions are server-authorized; refreshes cannot restart the deadline. Correct answers and explanations remain hidden until finalization. Submitted and expired attempts are idempotent and private to the owning student.

## Files added or modified

- `database/migrations/2026_12_10_000023_add_quiz_academy_fields_to_practice_attempts.php`
- `app/Models/PracticeAttempt.php`
- `app/Models/PracticeAttemptQuestion.php`
- `app/Services/PracticeCentreService.php`
- `app/Services/QuizAcademyService.php`
- `app/Http/Requests/Quiz/StartQuizRequest.php`
- `app/Http/Requests/Quiz/SaveQuizAnswerRequest.php`
- `app/Http/Requests/Quiz/MarkQuizReviewRequest.php`
- `app/Http/Controllers/Student/QuizAcademyController.php`
- `routes/web.php`
- `resources/js/pages/student/QuizAcademy.vue`
- `resources/js/pages/student/QuizSession.vue`
- `resources/js/pages/student/LearningHub.vue`
- `resources/css/keystone-practice-centre.css`
- `tests/Feature/QuizAcademy/QuizAcademyTest.php`
- Existing Practice Centre PHP/Vue/CSS files were formatted or tightened only where required to support shared attempt modes, deadlines and review marks.

## Verification results

| Check | Result |
| --- | --- |
| Targeted Quiz Academy Pest tests | Passed: 3 tests, 54 assertions |
| Practice Centre + Quiz Academy regression | Passed: 6 tests, 129 assertions |
| Complete Laravel suite | Passed: 217 tests, 2,219 assertions |
| PHPStan | Passed, 0 errors |
| Laravel Pint | Passed for all changed PHP files |
| TypeScript | `npm run types:check` passed |
| Scoped frontend check | Passed: 8 files, no warnings or lint errors |
| Production build | Passed: 3,750 modules transformed; Wayfinder types generated |
| Migration status | 000022 and 000023 both `Ran` (batches 17 and 18) |
| Browser QA | Passed at 1440, 768 and 390 CSS px; Quiz Academy rendered, expected mode text was present, and document width did not exceed viewport |

Browser evidence is stored in `docs/screenshots/phase03d5/browser-qa.json`.

The build retains two pre-existing non-blocking notices: optional `fontaine` is not installed, and one Phase 01W media reference remains runtime-resolved. Neither was introduced by Quiz Academy.

## Security and product boundaries

- Student access is resolved through the existing verified current enrollment and subject offerings.
- Attempt ownership is checked on every show, answer, review and submit operation.
- The server calculates scores from the stored question version; browser values are never trusted.
- Timed deadlines are stored and evaluated server-side; the browser countdown is presentation only.
- Official CBT examinations, unpublished practice questions, answer keys and scripts remain isolated.
- Quiz scores are separate from official academic results.
- Future modes remain truthful unavailable states until their own workflows are approved.

## Outstanding issues

- Production database, retention, notifications and analytics policy remain deferred.
- Offline quiz/examination behavior is not implemented.
- The global Vite Plus check should remain scoped until the user-owned malformed preview package is corrected separately.
