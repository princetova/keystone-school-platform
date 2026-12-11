# Phase 03B.8 — Digital Theory Marking Result

Date: 2026-12-11
Status: Implemented and locally verified
Scope: Existing teacher examination-script workspace only

Local checkpoint: `8f6d39f` (`feat(cbt): add digital theory marking workspace`); no remote is configured and nothing was pushed or deployed.

## Browser QA checkpoint

The earlier CDP login stall was diagnosed without weakening authentication. The fixture password had initially been double-hashed by the model cast, and Laravel's `artisan serve` child process also discarded the temporary `DB_*` variables. The isolated harness now uses plaintext fixture passwords, verified email timestamps, a temporary SQLite database, a direct PHP server/router with the isolated environment, and the real Fortify `/login` endpoint. No MFA, email verification or authorization bypass was introduced.

Authenticated browser checks passed for `/staff`, `/admin` and `/teacher/examinations/scripts` at 1440, 768 and 390 CSS pixels. The checks recorded no horizontal overflow or console errors, loaded the official crest, confirmed reduced-motion durations, and verified the staff/admin mobile menu open plus Escape/focus return behavior. Temporary accounts, database, browser profiles and server processes were removed after the run. The teacher scripts route intentionally has no mobile menu when the existing layout does not render one.

## Implemented functionality

- Extended the existing teacher script page with question-level theory marking.
- Added read-only typed responses and an immutable handwritten-response layer.
- Added a separate SVG annotation layer with red pen strokes, tick, cross, underline, circle, eraser, text-comment marker, undo and redo controls. Teacher annotations are serialized independently from `examination_attempt_answers.handwriting_strokes` and remain aligned to a normalized 1000×700 surface when resized.
- Added fractional and whole marks with server-side maximum and non-negative validation.
- Added comments, draft persistence and reopen support.
- Added per-question lifecycle states: `unmarked`, `marking_in_progress` (reserved for future active-session signaling), `draft_saved`, `teacher_finalized`, and `awaiting_admin_review`.
- Finalizing a question is transactional, idempotence-safe and audited through immutable examination-attempt events. When every theory question is finalized, the records move to `awaiting_admin_review`.
- Existing objective marking remains unchanged. No combined score is released to students or parents, and no administrative approval/release workflow was added.

## Authorization and privacy

`ExaminationAttemptPolicy::markTeacherScript` requires a verified email, active teacher identity, submitted attempt and an active current teaching assignment for the exact academic offering. The server ignores browser-supplied maximum marks and question type; it reads both from the immutable approved-version snapshot. Finalized theory marks cannot be silently updated. Submitted student answer rows remain protected by the existing immutability guard, and student-facing controllers do not load or expose theory marks.

## Database

Migration `2026_12_11_000026_create_examination_theory_marks_table.php` was reviewed and applied locally as batch 21. It stores one row per attempt/question, the authorized teacher, immutable-answer reference, maximum/awarded marks, lifecycle status, comments, structured annotations, draft/finalization timestamps and finalizer. Existing attempt events provide the append-only audit trail.

## Files changed

- `app/Http/Controllers/Teacher/ExaminationScriptController.php`
- `app/Models/ExaminationAttempt.php`
- `app/Models/ExaminationTheoryMark.php`
- `app/Policies/ExaminationAttemptPolicy.php`
- `app/Services/ExaminationTheoryMarkingService.php`
- `database/migrations/2026_12_11_000026_create_examination_theory_marks_table.php`
- `resources/js/pages/teacher/examinations/Script.vue`
- `resources/js/pages/teacher/examinations/Scripts.vue`
- `resources/css/keystone-examination-scripts.css`
- `routes/web.php`
- `tests/Feature/Examinations/TheoryMarkingTest.php`

## Verification

| Check | Result |
| --- | --- |
| Focused theory-marking Pest tests | Passed: 2 tests / 36 assertions |
| Complete Laravel suite | Passed: 230 tests / 2,418 assertions under Herd PHP 8.5 |
| PHPStan | Passed: 0 errors |
| TypeScript (`npm run types:check`) | Passed |
| Scoped Pint check | Passed |
| Production build | Passed: 3,761 modules; existing unresolved `/media/phase01w/keystone-admissions-students-seamless.webp` warning only |
| Repository-wide `npm run check` | Blocked by unrelated untracked Phase 01L4 preview `Keystone_Phase01L4_Final_Frontend_For_Codex/preview/Keystone_Homepage_FINAL_01L4.html:1286` invalid `</br>`; no application files were changed by that check |
| Authenticated browser QA | Passed for staff/admin/scripts at 1440/768/390; screenshots in the temporary harness evidence directory |

## Known limitations and next milestone

This phase provides teacher marking and prepares records for later moderation. It does not implement administrative review, correction workflows, result publication, student/parent release, handwriting recognition, cloud media storage or offline synchronization. The next examination milestone should specify administrative moderation and explicit correction/audit rules before any release path is built.
