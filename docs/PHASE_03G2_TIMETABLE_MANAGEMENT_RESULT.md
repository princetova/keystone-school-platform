# Phase 03G.2 — Timetable Management Result

Date: 2026-12-11
Branch: `main`
Repository: `C:\Users\HP\Herd\keystone-school-platform`

## Implemented

- Added the minimal `school_terms` model/table because no approved school-term record existed.
- Added configurable `timetable_blocks` for Monday–Sunday, teaching periods, breaks, assembly and other non-teaching blocks. Opening times remain data-driven.
- Added versioned `timetables`, `timetable_entries` and append-only `timetable_events` with the lifecycle `draft → ready_for_review → approved → published → archived`, plus returned drafts.
- Added explicit default-false `can_manage_timetables`, `can_review_timetables` and `can_publish_timetables` capabilities and gates.
- Added protected administrative routes for term/block configuration, timetable creation, entry authoring and explicit review/publish transitions under `/admin/timetables`.
- Added conflict validation for class overlaps, assigned-teacher overlaps, invalid grade/session offerings, invalid teacher assignments and teaching placed in non-teaching blocks. Transactions and row locks protect version creation and transitions; adjacent periods remain valid.
- Added published-only, enrollment-scoped student `/student/timetable`, assigned-teacher-scoped staff `/staff/timetable`, and a verified linked-child timetable section in `/parent`.
- Added responsive sharp-edged timetable views with Lora/DM Sans, selective glass surfaces, mobile daily fallback, keyboard-safe links/buttons and reduced-motion CSS.
- Kept examination scheduling/CBT tables and workflows separate.

## Files changed

Application files include the new timetable migration, `SchoolTerm`, `Timetable`, `TimetableBlock`, `TimetableEntry`, `TimetableEvent`, `TimetableService`, staff/admin/student controllers, capability gates, portal service links, portal layout links, Vue timetable pages, parent dashboard timetable data/section and `resources/css/keystone-timetable.css`. Focused coverage is in `tests/Feature/Timetables/TimetableWorkflowTest.php`.

## Verification

- Migration `2026_12_11_000030_create_timetable_management_tables.php` applied locally as batch 25.
- Focused timetable tests: **2 passed, 18 assertions**.
- Complete Laravel/Pest suite: **247 passed, 2,617 assertions**.
- PHPStan: **passed, 0 errors**.
- TypeScript (`npm run types:check`): **passed**.
- Production frontend build with Herd PHP 8.5: **passed**; 3,792 modules transformed. Vite reports one pre-existing unresolved Phase 01W media reference that remains a runtime URL.
- Scoped Pint over all Phase 03G.2 PHP files and touched tracked files: **passed**.
- The Composer `test` wrapper still scans unrelated user-owned untracked Phase 01N package files and reports their pre-existing formatting violations; direct Pest, PHPStan and scoped Pint pass. Those packages were not modified.
- No authenticated browser QA was claimed because no approved seeded staff/student/parent/admin credentials were available. The responsive implementation is covered by the frontend build, focused Inertia assertions and breakpoint/reduced-motion CSS.

## Boundaries and outstanding decisions

- No approved room model exists in the current architecture. Room assignment and room-conflict validation are intentionally omitted rather than inventing a free-text room system; this requires a separate approved room/facilities milestone.
- No hardware/network/location concern is introduced by this phase. Timetables are academic schedule data only.
- A richer editor for bulk block creation, cloning an existing published version and drag-and-drop ordering remains a future UI refinement; published versions are preserved and new changes use a new version row.

