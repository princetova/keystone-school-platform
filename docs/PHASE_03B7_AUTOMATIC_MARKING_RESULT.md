# Phase 03B.7 — Automatic Objective Marking Result

Date: 2026-12-11  
Application commit: `6981701` (`feat(cbt): add automatic objective marking`)  
Branch: `main`  
Remote: none configured; no push or deployment performed

## Outcome

Phase 03B.7 is implemented on the existing Laravel/Inertia CBT engine. When a submitted or deadline-finalized attempt is finalized, the server loads the exact immutable approved examination version pinned to that attempt, verifies its content hash, evaluates every objective question, awards the approved decimal mark allocation, gives zero to unanswered/incorrect responses and records an idempotent marking run plus per-question outcomes.

Automatic marking never reads a browser-provided score or answer key. A completed marking run cannot be processed twice. Invalid version integrity, malformed answer keys, unsupported question data and other marking exceptions produce a failed run and immutable attempt event without releasing a score. Failed runs retain an explicit error code for authorized follow-up.

Submitted answer rows are now immutable after finalization. Original typed theory text and handwriting stroke data remain preserved; theory grading, red-pen annotation and result release remain outside this milestone.

## Teacher script management

Verified active teachers can use:

- `/teacher/examinations/scripts` — submitted scripts from current active teaching assignments;
- `/teacher/examinations/scripts/{attempt}` — one authorized script with original responses, objective status, objective marks and reported question problems.

The policy requires a verified active teacher and a current assigned teaching relationship for the attempt's exact academic offering. Other teachers, students and unrelated staff receive authorization denial. The interface reuses the existing Teacher Portal shell, official crest, Lora/DM Sans, Keystone palette, sharp surfaces, selective glass treatment and reduced-motion behavior.

Students continue to receive only the existing server receipt after submission. Marking runs, objective answer keys, internal outcomes and unreleased scores are not included in student props.

## Database changes

Migration `2026_12_11_000025_create_examination_marking_tables.php` was reviewed and applied locally as batch 20. It adds:

- `examination_marking_runs`: one version-pinned, status-tracked run per attempt, including totals, retry count and failure details;
- `examination_objective_marks`: per-question awarded/max marks and outcome, unique within the run.

The existing examination drafts, approved versions, schedules, eligibility, attempts, answers, problem reports and audit events remain in use. No second examination engine or result-release system was introduced.

## Verification

| Check | Result |
| --- | --- |
| Phase 03B.7 focused feature tests | **Passed — 5 tests, 63 assertions** |
| CBT + approval/scheduling + marking regression | **Passed — 26 tests, 229 assertions** |
| Complete Laravel/Pest suite | **Passed — 228 tests, 2,382 assertions** |
| PHPStan (`--memory-limit=512M`) | **Passed — 0 errors** |
| TypeScript (`npm run types:check`) | **Passed** |
| Scoped Vite Plus check | **Passed — no warnings or lint errors** |
| Laravel Pint (changed PHP files) | **Passed** |
| Production frontend build | **Passed — 3,761 modules transformed** |
| Migration status | **Passed — migration 000025 is applied, no pending migration** |
| Route/HTTP smoke | **Passed — script routes registered; `/login` 200; unauthenticated script access 302 to `/login`** |
| Repository-wide `npm run check` | **Blocked by preserved unrelated untracked Phase 01L4 preview `</br>` syntax error at line 1286** |

Automated tests cover fractional marks, unanswered questions, approved-version pinning, duplicate processing, integrity failure, deadline/manual finalization, cross-teacher and student isolation, unreleased scores, immutable submitted answers and original theory/handwriting preservation.

## Portal browser verification (Part A)

The existing session configuration was inspected: the application uses the database session driver by default, a root-path cookie, an environment-controlled domain (unset for local HTTP), SameSite Lax and HTTP-only cookies. Fortify uses the existing CSRF-protected `/login` route and the verified-account middleware/capability gates remain unchanged.

An isolated temporary SQLite database, temporary verified teacher/administrator fixtures, temporary Laravel server and headless Chrome target were created. The CDP harness reached the login page and target successfully, but stalled during the login interaction before the URL changed to `/staff` or `/admin`; no authenticated screenshots or viewport assertions were captured. The harness was retried after removing a navigation-context synchronization issue, with the same pre-render limitation. Temporary databases, accounts, browser profiles and servers were cleaned up; the development server and real records were not modified. Authenticated browser QA is therefore **not claimed as passed**. Feature tests and HTTP authorization checks remain green.

## Outstanding issues and next milestone

1. Diagnose the remaining CDP login synchronization issue or use an approved browser fixture runner, then capture `/staff` and `/admin` at 1440, 768 and 390 CSS pixels with focus, reduced-motion, crest, overflow and console assertions.
2. Phase 03B.8 requires a separate approved theory-marking and result-release specification before any manual marks, annotations or student result exposure are added.
3. Production queue/retry monitoring and notification policy for failed marking runs remain deployment concerns; no production infrastructure was changed.
