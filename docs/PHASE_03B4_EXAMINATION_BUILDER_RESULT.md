# Phase 03B.4 — Teacher Examination Builder and Word-to-CBT Import

Date: 2026-11-06

Implementation commit: `5523ed2a3d93149dc9226429a5f13f0df3150ee6` (`Build Phase 03B.4 examination authoring`)

Assignment-start HEAD: `079bfac83cd71ea401899275b5ef445d3cf9cb44` (`Document Phase 03B.3A verification handoff`)

## Result

Phase 03B.4 is implemented and technically verified as a teacher-authoring slice. It adds no administrative approval, publication, scheduling, student examination delivery, attempts or marking.

The teacher entry points are:

- `/teacher/examinations`
- `/teacher/examinations/{examination}/edit`

Both remain inside the existing `auth` and `verified` middleware group. Server-side policy and service checks additionally require an active school-authorized teacher and an active teaching assignment to the exact academic offering.

## Files changed in the implementation commit

### Backend and authorization

- `app/Http/Controllers/Teacher/ExaminationController.php`
- `app/Http/Controllers/Teacher/ExaminationImportController.php`
- `app/Models/AcademicOffering.php`
- `app/Models/ExaminationDraft.php`
- `app/Models/ExaminationDraftRevision.php`
- `app/Models/ExaminationImportAsset.php`
- `app/Models/ExaminationImportJob.php`
- `app/Models/ExaminationQuestion.php`
- `app/Models/ExaminationQuestionOption.php`
- `app/Models/TeacherRecord.php`
- `app/Policies/ExaminationDraftPolicy.php`
- `app/Providers/AppServiceProvider.php`
- `app/Services/DocxExaminationParser.php`
- `app/Services/ExaminationDraftService.php`
- `app/Services/ExaminationImportService.php`
- `routes/web.php`

### Database

- `database/migrations/2026_11_06_000012_create_examination_draft_tables.php`
- `database/migrations/2026_11_06_000013_create_examination_import_tables.php`

### Frontend

- `resources/css/keystone-examination-builder.css`
- `resources/css/keystone-teacher-portal.css`
- `resources/js/pages/teacher/Dashboard.vue`
- `resources/js/pages/teacher/examinations/Index.vue`
- `resources/js/pages/teacher/examinations/Editor.vue`

### Template and tests

- `docs/KEYSTONE_EXAMINATION_WORD_TEMPLATE.md`
- `tests/Feature/Teacher/ExaminationBuilderTest.php`

The result/continuity documentation is updated in a separate documentation commit so that the verified implementation commit remains precise.

## Functionality genuinely working

- Teachers can list and create drafts only for offerings in their active teaching assignments.
- A second teacher cannot read or change another teacher's draft.
- Revoking the matching assignment blocks further editing and submission immediately.
- Draft metadata includes type, title, duration, expected objective/theory counts and expected total marks.
- Teachers can create, edit and remove objective questions, add/remove options, set the correct option, create theory questions/subquestions, assign marks and reorder top-level paper questions with keyboard-operable buttons.
- The editor supplies a responsive paper preview, validation issue summary and immutable revision history.
- Validation checks expected question counts, objective option/key integrity, theory parent/subquestion mark rules, non-empty content and total marks.
- A valid paper can move from `draft` to `ready_for_review`, then to `submitted_for_approval`. Submission makes it read-only.
- DOCX files matching `KEYSTONE EXAMINATION TEMPLATE V1` can be uploaded to private local storage, parsed into a review job and explicitly confirmed by the teacher.
- External DOCX relationships are detected, blocked and never fetched. Macros, unsafe archive paths, excessive entry counts, oversized expansion and malformed Office XML are rejected safely.
- Embedded assets are stored privately with media metadata and review warnings. Equations/drawings are detected and flagged; their meaning and placement are not guessed.
- Duplicate question numbers, missing/invalid answer keys and count mismatches are surfaced for correction. Failed imports cannot replace the draft; confirmed imports cannot be confirmed again.

## Database changes

Migration `000012` adds:

- `examination_drafts`
- `examination_questions`
- `examination_question_options`
- `examination_draft_revisions`

Migration `000013` adds:

- `examination_import_jobs`
- `examination_import_assets`

The schema uses foreign keys, unique draft question numbering, unique option keys/sequences, indexed paper ordering and unique revision numbers. Imported source documents and embedded assets remain on Laravel's private `local` disk, not under `public/`.

`migrate --pretend` passed before application. Both migrations ran locally as SQLite batch 8 and `migrate:status` reports every migration `Ran`.

## Verification results

| Verification             | Exact result                                                                                                                                                                                       |
| ------------------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| PHP syntax               | Passed for all staged Phase 03B.4 PHP files.                                                                                                                                                       |
| Migration preview        | Passed for both Phase 03B.4 migrations.                                                                                                                                                            |
| Route review             | 12 examination routes found; all inherit existing `auth` + `verified` middleware.                                                                                                                  |
| Targeted Pest            | Passed: 6 tests / 68 assertions.                                                                                                                                                                   |
| Complete Composer gate   | Passed: Pint, PHPStan with 0 errors, 130 Pest tests / 1,118 assertions.                                                                                                                            |
| TypeScript               | `npm run types:check` passed.                                                                                                                                                                      |
| Scoped frontend check    | Passed formatting and lint with no warnings for Phase 03B.4 Vue/CSS files.                                                                                                                         |
| Production build         | Passed: 3,647 modules transformed in 17.98 seconds. Optional `fontaine` notice only.                                                                                                               |
| Authenticated browser QA | Passed at 1440×900, 768×900, 390×844 and 320×800. Correct route/title/heading, official crest, 48 enabled focusable controls, private import and validation gate rendered; no horizontal overflow. |
| Cleanup                  | Disposable QA user count was 0 after cleanup; temporary data, server, Chrome processes/profile and QA ports were removed.                                                                          |

The targeted Pest coverage includes owner/assignment scope, cross-teacher denial, validation, lifecycle locking, revoked assignments, private valid import, blocked external relationships, explicit/reused confirmation, malformed/duplicate/oversized documents and immutable revisions. The complete suite covers existing applicant, student, teacher, passkey, MFA, recovery and staff-attendance regressions.

Repository-wide `npm run check` is not claimed as passed because it scans preserved untracked integration-package source and stops on the known invalid `</br>` in `Keystone_Phase01L4_Final_Frontend_For_Codex/preview/Keystone_Homepage_FINAL_01L4.html`. The scoped application files pass Vite+ formatting/lint, and the user-supplied package was not changed.

## Security boundaries

- Registration or identity text never grants examination access.
- Access depends on the authenticated verified account, active teacher record, draft ownership and active exact-offering assignment.
- Submitted drafts and drafts whose assignment is revoked cannot be mutated by their teacher.
- Import files are private, fingerprinted with SHA-256 and bounded before parsing.
- XML is parsed with network access disabled; external relationships are reported but never retrieved.
- Teacher review and explicit confirmation are mandatory before extracted content replaces current questions.
- The system does not claim imported equations, drawings, answer keys or marks are correct merely because parsing succeeded.

## Outstanding issues and deferred work

- Administrative review/approval, rejection/return-for-correction, publication and scheduling are not implemented.
- Students cannot see or attempt these papers; timing, autosave, offline continuity, submission, marking and results remain deferred.
- The parser is deliberately template-driven rather than a promise to understand arbitrary Word layouts.
- Embedded images/equations are retained and flagged but are not automatically placed into the structured question body. A future approved media/equation editor is required.
- Production object storage, retention, malware scanning/antivirus integration and production-database verification remain deployment decisions.
- The final staff role/permission model remains deferred; this phase reuses the existing assignment-scoped teacher authority.
- The repository-wide frontend check remains obstructed by the unrelated preserved untracked preview file described above.

No decision currently blocks review of this milestone. Any expansion into approval, publishing, student CBT delivery or marking requires a separately approved phase.
