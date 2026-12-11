# Phase 03B.9 — Examination Result Management

Verified locally on 2026-12-11 in `C:\Users\HP\Herd\keystone-school-platform`; application commits `96fc2f5` and `8834d5e`.

## Scope implemented

- Added server-authoritative result readiness and calculation on the existing CBT attempt, approved-version, objective-mark and finalized-theory-mark records.
- Added immutable, versioned `ExaminationResultVersion` snapshots and append-only `ExaminationResultEvent` audit records. Snapshot marks cannot be overwritten; future corrections must create a new version through an explicitly approved correction workflow.
- Added the protected Administrative Results Centre at `/admin/results` with database-backed eligible/submitted/completed/pending/exception/review/approved/published summaries, session/grade/subject/status filters, pagination, review, audited return, withhold, approval and explicit publication actions. Term filtering remains unavailable because no approved term model exists yet.
- Added default-false `can_review_examination_results`, `can_approve_examination_results` and `can_publish_examination_results` capabilities. Public registration does not grant them.
- Added student `/student/results` and parent `/parent` released-result views. Results are limited to published snapshots, the authenticated student's own record, or an active verified `GuardianStudentLink`; revocation immediately removes parent access.
- Preserved the existing Fortify authentication, CBT attempts, objective marking, theory marking, homepage and unrelated portal workflows.

## Result lifecycle

Readiness is server-calculated and does not convert missing marks to zero. A submitted attempt must have an intact approved-version hash, completed objective marking, every theory question finalized, matching mark allocations and no unresolved flags/problem reports. A ready snapshot enters `awaiting_admin_review`, then may be `approved` and finally `published`. Invalid or unresolved records remain `marking_in_progress` or `exception`; `returned` and `withheld` are audited and never appear in student/parent release queries.

Published snapshots exclude answer keys, student answers and teacher annotations. Duplicate publication is rejected and publication metadata records the actor and server timestamp.

## Files changed

Backend:

- `database/migrations/2026_12_11_000027_create_examination_result_management_tables.php`
- `app/Models/ExaminationResultVersion.php`
- `app/Models/ExaminationResultEvent.php`
- `app/Models/ExaminationAttempt.php`
- `app/Models/User.php`
- `app/Policies/ExaminationResultVersionPolicy.php`
- `app/Providers/AppServiceProvider.php`
- `app/Services/ExaminationResultManagementService.php`
- `app/Services/AdministrativeWorkspaceService.php`
- `app/Http/Controllers/Staff/ExaminationResultController.php`
- `app/Http/Controllers/Student/StudentResultController.php`
- `app/Http/Controllers/Guardian/ParentWorkspaceController.php`
- `routes/web.php`

Frontend:

- `resources/js/pages/admin/Results.vue`
- `resources/js/pages/admin/Result.vue`
- `resources/js/pages/admin/Portal.vue`
- `resources/js/pages/student/Results.vue`
- `resources/js/layouts/student/StudentPortalLayout.vue`
- `resources/js/pages/parent/Dashboard.vue`

Tests and documentation:

- `tests/Feature/Examinations/ResultManagementTest.php`
- `docs/PHASE_03B9_RESULT_MANAGEMENT_RESULT.md`
- `docs/DEVELOPMENT_STATUS.md`
- `docs/CODEX_HANDOFF.md`
- `docs/DECISIONS.md`

## Database changes

Migration `2026_12_11_000027_create_examination_result_management_tables.php` adds three default-false result capabilities and creates `examination_result_versions` and `examination_result_events`. It was applied locally as migration batch 22. The result version has uniqueness on `(examination_attempt_id, version_number)` and indexes for moderation and released student reads.

## Verification

| Check | Result |
| --- | --- |
| Focused Phase 03B.9 Pest tests | Passed: 5 tests / 81 assertions |
| Complete Laravel/Pest suite | Passed: 235 tests / 2,499 assertions; one existing warning reported without a failing test |
| PHPStan | Passed: 0 errors |
| TypeScript/Vue | `npm run types:check` passed |
| Scoped Pint | Passed after formatting the changed PHP files |
| Production frontend build | Passed under Herd PHP 8.5; 3,770 modules transformed; only the existing optional `fontaine` notice and unresolved Phase 01W runtime image warning were reported |
| Repository-wide `npm run check` | Blocked before analysis by the preserved unrelated untracked Phase 01L4 preview's invalid `</br>` tag at line 1286; the new Vue pages were included in the check scan and TypeScript/build checks passed |
| Routes | Registered `/admin/results`, moderation actions, `/student/results` and existing `/parent` |
| Migration status | All migrations through `000027` report `Ran` locally |
| Browser QA | Inertia feature assertions and responsive CSS/build checks passed. Authenticated multi-width browser capture for the new result views remains a visual-review follow-up because no approved seeded result/admin/guardian credentials are kept in the repository. |

## Outstanding issues / approval boundaries

- A teacher mark-correction workflow is intentionally not invented here. Returned results are audited and immutable; an approved correction/revision workflow must create a new result version before any replacement publication.
- Cohort-wide regrading, grade bands, transcript rules, report-card layout, appeals and production retention/export policy remain separate decisions.
- No remote is configured. No push, deployment or production change was performed.
