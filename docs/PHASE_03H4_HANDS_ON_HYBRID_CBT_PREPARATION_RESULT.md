# Phase 03H.4 — Hands-On Hybrid CBT testing preparation

Date: 2026-12-15. Status: **local environment prepared; owner's full browser workflow pending**. No feature development, public redesign, push or deployment.

## Public website checkpoint

- Branch: `main`.
- HEAD inspected before checkpoint: `45017f0a977ef083fe7eaaabbb8ad996c08ad654`.
- Local commit: **`9a003ba38872228aaec742fb8075f9a18acdb3c8`**.
- Message: `feat(public): checkpoint owner-approved Phase 01W restoration`.
- Owner acceptance of all seven public pages is recorded as KSP-041. Their appearance is protected.
- Reviewed/staged 59 restoration/media/documentation files. No app/controllers, routes, authentication, migrations, configuration, dependencies, credentials, ZIPs or unrelated user assets were staged. Existing automated tests were run; no test file was changed for this frontend checkpoint.
- `git diff --cached --check` passed. Tracked working tree/index were clean immediately after committing. All 23 unrelated untracked items were preserved. Nothing was pushed or deployed.
- Full video originals are included locally. Two presentation files exceed 100 MB; a future GitHub push requires a separately reviewed media-storage approach. No LFS/dependency/storage architecture change was introduced.

The exact checkpoint file list is reproducible with `git show --name-only --format= 9a003ba38872228aaec742fb8075f9a18acdb3c8`.

## Implementation inspected before account creation

| Requirement | Actual existing implementation | Evidence and remaining boundary |
| --- | --- | --- |
| Teacher targeting by assigned class/subject | `ExaminationDraftService::assignedOfferings/assertAssigned`, `ExaminationDraftPolicy`, `teacher/examinations/Index.vue` and `Editor.vue` restrict authoring to current teaching assignments. | Existing examination builder/assignment tests passed. Owner selector/interaction test pending. |
| Student registration and verified class enrollment | School-issued activation and permanent registration numbers; current school-authorized `StudentEnrollment`; staff academic management. | Existing activation/enrollment tests passed. Synthetic accounts are already verified/activated; setup does not demonstrate invitation delivery or activation. |
| Student eligibility | `ExaminationApprovalService::refreshEligibility`, `ExaminationAttemptService::start`: session/grade match, current enrollment, opening/closing time and approved-snapshot integrity. | Eligibility/CBT tests passed. HTTP fixture shows Senior One student sees paper, Senior Two student does not. |
| Completed scripts in teacher workspace | `ExaminationScriptController::index/show`, `ExaminationAttemptPolicy::viewTeacherScript` restrict submitted scripts to active assigned teachers. | Automatic objective marking tests cover script/teacher isolation. No completed script seeded; owner must submit. |
| Student reports of faulty questions | Student Attempt interface, `/student/examinations/attempts/{attempt}/reports/{questionIndex}`, `ExaminationAttemptService::reportProblem`; teacher Script receives `problem_reports`. Monitoring records reports as well. | Reports are visible on submitted scripts. No separate responsible-teacher notification workflow or problem-resolution route/service/UI was found. `ExaminationResultManagementService::readiness` blocks results with reports. Reporting and clean publication should be tested on separate papers. No database deletion workaround is supplied. |
| Teacher/staff attendance | `StaffAttendanceService`, teacher Attendance and protected staff administration: signed nonce/Ed25519 attestation, replay/duplicate prevention, server time, Lagos dates, exceptions and audited corrections. | Software tests passed. School verifier deployment and reporting-point/lodge coverage remain unverified. Strict enforcement stays OFF. No invented hardware, verifier or successful check-in is seeded. |
| Automatic objective marking | `ExaminationObjectiveMarkingService`; marks pinned to approved snapshot, automatic finalization marking, immutable submitted answers. | Objective marking and hybrid tests passed. Owner submission/inspection pending. |
| Paper theory score entry | Hybrid response mode, printable teacher paper master, `HybridExaminationService` and teacher script assessment save/finalize with limits/authorization. | Hybrid tests passed; paper theory is marked by a teacher, not OCR/automatic paper marking. Owner paper-handling session pending. |
| Combined calculation | `ExaminationResultManagementService` requires completed objective marking and finalized paper assessment; missing theory is not zero. | Hybrid feature test covers 40 objective + 45 paper = 85/100. Owner's own calculation check pending. |
| Admin approval/publication | `/admin/results`, `Staff/ExaminationResultController`, explicit review/approve/publish capabilities, version/audit trail; owning student and verified linked guardian see published records. | Result management tests passed. Owner moderation, publication and reads pending. |

Tests proving backend interactions are not proof that the owner has completed the browser flow. No browser examination workflow or real-device/offline acceptance is claimed.

## Isolated local environment

URL: **http://127.0.0.1:8134/login** — server left running for the owner's session, loopback only.

Folder: `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\phase03h4-hybrid-cbt`.

- Reuses the existing Laravel application/vendor/public bundle; no second Laravel installation or authentication system.
- Dedicated `private\synthetic.sqlite`, separate storage/cache/views/logs, random application key and `keystone_phase03h4_session` cookie. Normal `.env` is not loaded. Bootstrap guards abort if the selected database/storage/cookie/enforcement differs from the isolated configuration.
- No production credentials/services loaded; mail uses the in-memory `array` transport. No school/student records are copied.
- Existing Fortify password authentication, CSRF, verified-email checks, policies/capabilities remain active. No auto-login, impersonation, skipped authentication, development role grant route or public credentials endpoint was added.
- Fictional accounts: Administrator; Tessa Tutor (Teacher); Sam Sample (Student, `KS/KS/26/9001`); Pat Sample (explicitly linked Parent); Alex Elsewhere (negative-control Student, `KS/KS/26/9002`, different class).
- Synthetic session 2026/2027, Senior One/Senior Two classes, English offering and separate Literacy Workshop offering for Word-import practice. Teacher is assigned only to the two Senior One offerings; Alex's Senior Two offering is unassigned to that teacher.
- One approved available hybrid English paper, 45-minute attempt duration, open until **2026-12-22 18:06 Africa/Lagos**. One empty Word-import draft for the independently assigned Literacy offering avoids schedule overlap with English.
- No attempts, marks, result versions, publication or successful attendance records prefilled. Restart does not reset deadlines or reuse a submitted attempt.
- Draft attendance point and today's synthetic workday only, with enforcement OFF, no verifier and no claim of tested physical coverage.
- Router serves existing public assets, denies PHP/harness paths and normal `/storage/` uploads; private runtime is outside the public root.

### Access and operating instructions

Open local `private\ACCOUNT_ACCESS.txt` for temporary passwords. This file is outside Git/public roots; no password is included in this report. Use separate browser profiles or sign out between roles. The guide explains import, admin approval/scheduling, online objective answers, paper theory, teacher scripts, score finalization, admin publication, student/parent reads and separate report/attendance checks.

Owner guide: `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\phase03h4-hybrid-cbt\OWNER_TESTING_GUIDE.md`.

Sample Word examination: `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\phase03h4-hybrid-cbt\Sample_Hybrid_English_Examination.docx` (teacher import material containing answer keys).

Start:

```powershell
& 'C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\phase03h4-hybrid-cbt\Start-Testing.ps1'
```

Stop:

```powershell
& 'C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\phase03h4-hybrid-cbt\Stop-Testing.ps1'
```

Both start/stop were exercised successfully. Scripts check port/PID ownership, start hidden, retain synthetic data and leave other servers alone. Existing normal login at `http://127.0.0.1:8123/login` still returns 200. Keep the laptop on for availability; restart after reboot as needed. After the paper's closing date, create a fresh authorized synthetic schedule. No destructive reset script is supplied.

## Database and verification

No new migration or application schema was authored. **45 existing migrations** were applied in batch 1 only to the new synthetic SQLite file; `migrate:status` confirms through `2026_12_13_000033_add_hybrid_examination_mode`. Normal migrations/seeders were not run. Normal database SHA-256 initially, and still matching after isolated setup/auth checks:

`652E47401B4D43B3CB0D53C6A16DD54FC4472AAF0B9955A5CEBAA8D2B45ED6E4`.

**Final integrity caveat:** after requesting the normal application's `/login` on port 8123 to confirm availability, its final database hash was `1E71B0095B145781CEB09195056D6F81F6ADE5DD5DA789B8B715816E9306A801`. The normal application uses database-backed sessions, so even this guest page request can persist a session. This exceeded the intended strict no-write normal-database boundary. No normal migration, seeder, synthetic-account creation or school-record write was performed, but byte-for-byte unchanged status cannot be claimed and the exact row-level difference was not established without a prior database snapshot. No attempt was made to delete sessions or restore an old database, which could overwrite unrelated activity. All synthetic records remain isolated. Future readiness checks must target only port 8134.

| Check executed this assignment | Exact outcome |
| --- | --- |
| Herd PHP 8.5 `vendor/bin/pest --compact` | **261 passed; 2,756 assertions; 32.884 seconds** after production build finished. An earlier run overlapped a build and encountered a transient missing hashed font file; the stable sequential run passed. |
| `npm run types:check` | Passed. |
| `npm run build` with Herd PHP available to child processes | Passed; **3,825 modules**. Existing optional `fontaine` and runtime-resolved public media notices remain non-blocking. |
| Staged `git diff --check` before public commit | Passed. |
| `verify_access.py` | **64 checks passed**: real Fortify logins for all five accounts, registration-number password login, wrong-password denial, CSRF 419 without token, guest protection, unrelated role 403, teacher/admin readiness pages, production bundle assets, eligibility filtering, no listing answer keys and private harness URLs unavailable. No examination attempt started/submitted. |
| `inspect_environment.php` | **12 checks passed**: external DB/storage/cookie, zero attempts/results, teacher ownership and student/parent denial, eligible/ineligible class controls, disabled attendance and no fake check-ins/verifier. |
| Actual `DocxExaminationParser` on sample | **4 questions; 0 errors; 0 warnings**, 3 objective questions totaling 40 and 1 theory totaling 60. |
| PHP `-l` on five harness PHP files | All passed. |
| Start → stop → restart | Passed; synthetic fixtures retained and no attempt/deadline reset. Server remains running. |
| Normal and isolated login requests | HTTP **200** for both ports 8123 and 8134. |

No fresh repository-wide formatting/lint/PHPStan run is claimed for this preparation, which changes no application PHP/TypeScript. Prior restoration report lint history is not presented as a new run.

Sample Word visual rendering was attempted with the documents renderer, but failed with **`FileNotFoundError: LibreOffice soffice.exe was not found on PATH`**. The sample's real import contract/content passed. Word pagination/visual rendering remains unverified; no new package or desktop renderer was installed.

## Files changed and private artifacts

Repository changes after the public checkpoint (intentionally uncommitted):

- `docs/PHASE_03H4_HANDS_ON_HYBRID_CBT_PREPARATION_RESULT.md` (this report).
- `docs/DEVELOPMENT_STATUS.md`.
- `docs/CODEX_HANDOFF.md`.

External harness source and owner artifacts, all under the external folder above:

- `IMPLEMENTATION_AUDIT.md`, `OWNER_TESTING_GUIDE.md`.
- `bootstrap.php`, `router.php`, `setup.php`, `prepare_import_target.php` (idempotent pre-session fixture refinement).
- `Start-Testing.ps1`, `Stop-Testing.ps1`.
- `inspect_environment.php`, `verify_access.py`.
- `create_sample.py`, `Sample_Hybrid_English_Examination.docx`, `create_access_note.py`.
- Generated local-only `private` files: SQLite, runtime key/marker, account JSON/access note, seed manifest, migration/readiness evidence, server PID; generated `cache` and `storage`. Credentials/DB/logs are not staged or committed. Rendering intermediates, if any, are not deliverables.

No approved public frontend, authentication, backend, route, migration or dependency changed after the checkpoint. The normal database session-write caveat is recorded above. No portal or CBT feature was developed.

## Pending owner tests and future approvals

1. Owner's actual end-to-end browser session, responsive usability, paper custody/mark entry, publication and guardian reads remain pending. No full-browser pass is claimed.
2. Faulty-question report resolution/notification and safe moderation require a separate approved implementation task. A report remains an exception, not something to erase to force release.
3. Real attendance verification infrastructure and coverage testing/approval remain outstanding; strict enforcement stays off.
4. Real-device/offline reliability, passkey/MFA browser ceremonies and email delivery are not demonstrated by the five password-readiness checks. Existing authentication/regression tests passed in the full suite.
5. Finalized paper-score correction policy, grade bands/transcripts and production operation remain outside this preparation.

Stop here for the owner's manual testing. No further feature development, public redesign, remote push or deployment is authorized by this preparation.
