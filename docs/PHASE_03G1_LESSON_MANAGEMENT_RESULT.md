# Phase 03G.1 — Teacher Lesson Management & Student Learning Materials

Status: implemented and locally verified on 2026-12-11. No remote push or deployment.

## Implemented

- Added database-backed lessons, immutable lesson versions, private resources, append-only lesson events and student lesson progress.
- Added the explicit default-false `can_review_lessons` and `can_publish_lessons` capabilities and staff-portal gates.
- Added teacher authoring at `/staff/lessons`, scoped to active current-session teaching assignments. Drafts can be saved, previewed through the editor, resubmitted after feedback and attached to validated private files or safe HTTP(S) links.
- Added the reviewed lifecycle: `draft` → `submitted` → `under_review` → `approved` → `published`, plus `returned` and `archived`. Published versions are not editable.
- Added student lesson register/reader at `/student/lessons`. Published lessons are limited server-side to the authenticated student's current verified enrollment. Progress is server-backed and student-scoped.
- Added protected resource download routes; files remain on Laravel's private local disk and executable extensions are rejected by request validation.
- Linked lesson management into the unified staff workspace and the student academic workspace without changing assignments, Digital Library, Practice Centre, Quiz Academy or CBT routes.

## Files changed

Backend: `database/migrations/2026_12_11_000029_create_lesson_management_tables.php`, lesson models, policy, `LessonWorkflowService`, staff/student controllers, lesson requests, `User`, `AppServiceProvider`, `StaffWorkspaceService`, academic workspace controller and `routes/web.php`.

Frontend: `resources/js/pages/staff/lessons/{Index,Editor}.vue`, `resources/js/pages/student/{Lessons,Lesson}.vue`, `resources/css/keystone-lessons.css`, existing teacher/student navigation and academic subject views.

Tests: `tests/Feature/Lessons/LessonWorkflowTest.php`.

## Verification

- Migration reviewed with `artisan migrate --pretend`, then applied locally as migration batch 29.
- Targeted lesson feature tests: 2 passed / 31 assertions.
- Complete Laravel suite: 245 passed / 2,599 assertions.
- PHPStan: 0 errors.
- Targeted Pint: passed.
- `npm run types:check`: passed.
- Production `npm run build`: passed with Herd PHP 8.5; Wayfinder generated route types. Existing unresolved runtime media warning for `/media/phase01w/keystone-admissions-students-seamless.webp` remains unrelated.
- Repository-wide `npm run check` could not complete because preserved untracked user packages contain an invalid `</br>` tag in `Keystone_Phase01L4_Final_Frontend_For_Codex/preview/Keystone_Homepage_FINAL_01L4.html`; those files were not modified.
- No authenticated browser QA was claimed because no approved seeded staff/student credentials were supplied.

## Boundaries and outstanding issues

- Lesson editing is intentionally structured text rather than a rich HTML editor; content sanitization and richer authoring require a separately approved design.
- Reviewer feedback UI is represented by the protected workflow and persisted feedback field; a dedicated review queue/filter and feedback form can be expanded in a later milestone.
- Resource malware scanning, production object storage/retention, copyright/rights metadata, notifications and offline lesson access remain deferred.
- The local working tree retains unrelated user-owned packages/assets and they were not staged.
