# Phase 03H.1 — Authenticated Browser QA Result

Date: 2026-12-12  
Branch: `main`  
Baseline/application commit: `d831076` (`docs(qa): record phase 03g6 unified portal review`)

## Scope and safety boundary

This was a verification-only run. The Phase 03H.1 request explicitly authorized a disposable local protocol using fictional identities. A temporary SQLite database, database-backed sessions and synthetic school records were created outside the repository. No production database, real account, real credential, payment, deployment or authentication bypass was used. The temporary database, seed script and credential manifest were removed after the run; the temporary `.env.testing` file was also removed.

The application code, routes, migrations, authentication configuration and approved homepage were not changed.

## Browser journeys observed

The local Laravel server was run on `http://127.0.0.1:8123` with Herd PHP 8.5 and the isolated database. The in-app browser authenticated synthetic accounts and visited these routes at its effective mobile viewport of approximately 319 CSS px (the browser capability did not expose a controllable viewport API in this run):

- Student A: `/student`, `/student/academics`, `/student/assignments`, `/student/timetable`, `/student/lessons`, `/student/learning-hub`, `/student/library`, `/student/practice-centre`, `/student/quiz-academy`, `/student/examinations`, `/student/results`, `/notifications`.
- Parent A (linked to Student A): `/parent`, `/parent/fees`, `/notifications`. Student A identity, current class/session, published timetable and synthetic notification were visible; no invented results or fees were shown.
- Parent B (no active child link): the attempted parent workspace did not expose a child record and was rejected by the protected relationship boundary.
- Teacher A (assigned): `/staff`, `/teacher`, `/staff/timetable`, `/staff/lessons`, `/teacher/assignments`, `/teacher/examinations/scripts`, `/notifications`. The authorized teaching assignment, timetable and published assignment were visible. `/staff/announcements` returned `403` because the synthetic teacher did not have the announcement capability.
- Teacher B (unassigned): `/teacher/assignments`, `/staff/timetable`, `/staff/lessons` loaded with zero authorized assignments/blocks and no Student A assignment data.
- Administrator: `/admin`, `/staff/academics`, `/admin/results`, `/admin/examinations/monitoring`, `/admin/timetables`, `/admin/announcements`, `/admin/finance` all loaded with the synthetic administrator's explicit capabilities.
- Finance officer: `/admin/finance` loaded; `/admin` returned `403`, confirming separation from the full administrative portal.

The applicant account browser journey was not completed after the in-app browser session became unavailable. Applicant coverage remains represented by the existing admissions feature tests, not by a new browser assertion in this run.

## Layout and interaction evidence

- Every visited successful portal page rendered a main content region and had no measured horizontal overflow at the effective mobile viewport (`document.documentElement.scrollWidth <= innerWidth` for the recorded pages).
- The student, parent, teacher, admin and finance views retained the official crest, existing typography and sharp-edged portal surfaces.
- Existing stored browser evidence for 1440/768/390 widths, keyboard mobile-menu behavior, reduced-motion handling and crest loading was reviewed from `docs/screenshots/` and the Phase 03G.6 report. A new controllable 1440/768/390 capture was not possible because the available in-app browser exposed no viewport capability during this run.
- No screenshot files were written to the repository. No application mutation journey was performed.

## Automated verification

| Check | Result |
|---|---|
| Complete Pest/Laravel suite | **259 tests, 2,704 assertions — passed** |
| PHPStan | **0 errors — passed** |
| TypeScript (`npm run types:check`) | **passed** |
| Production build with Herd PHP 8.5 | **passed; 3,808 modules** |
| `git diff --check` | **passed** |
| `npm run check` | **blocked before completion by preserved untracked Phase 01L4 preview `</br>` syntax error** |
| `vendor/bin/pint --test` | **reports pre-existing findings in preserved untracked Phase 01N package files and existing `routes/web.php` import ordering** |

The production build also repeated the known optional `fontaine` notice and an existing runtime media-path resolution notice for `/media/phase01w/keystone-admissions-students-seamless.webp`; neither blocked the build.

## Findings

- No P0 or P1 application defect was identified.
- Server-side role and resource isolation behaved as expected for linked/unlinked guardians, assigned/unassigned teachers, full administrators and finance-only staff.
- The synthetic fixture initially attempted guarded mass assignment for capability columns. This was corrected in the temporary seed script only; no repository model or application code was modified.
- Applicant browser capture, explicit keyboard traversal, console-log capture and fresh desktop/tablet viewport screenshots remain follow-up evidence gaps, not claims of completion.

## Cleanup and handoff

The temporary server was stopped, the disposable SQLite database and seed artifacts were deleted, and `.env.testing` was removed. The repository remains on `main` with only the pre-existing untracked assets/packages listed by Git status. No commit, push or deployment was performed for this QA run.

Recommended next step: run the same synthetic protocol through a maintained Playwright/CDP harness that can set 1440/768/390 CSS viewports, capture screenshots and console logs, and include the applicant journey before treating authenticated browser QA as fully closed.
