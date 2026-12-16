# Phase 03H.4 — hybrid submission incident

Date: 16 December 2026. Branch: `main`; HEAD inspected: `9a003ba38872228aaec742fb8075f9a18acdb3c8`. Changes are uncommitted. No push, deployment or merge. The separate theory-selection worktree and port 8144 were not modified.

## Actual findings

Two independent defects were reproduced and corrected:

1. **The Submit button could be clipped at laptop sizes.** The fixed-height desktop attempt container hid overflow, while the question layout subtracted only the 78-pixel header. It ignored the offline-status and hybrid-instruction banners. Even after scrolling the question panel to its bottom, the button began at y=769.66 in a 1366×768 viewport, and y=627.05 in a 1280×600 viewport. The button existed and was enabled, but remained outside the visible viewport. A 1440×900 window showed it. Mobile had a naturally scrollable page.
2. **Offline autosave failed after recovery initialization.** `useOfflineExam.saveAnswer` copied Vue reactive answer fields into IndexedDB, including proxied stroke arrays (even empty arrays). Native `IDBObjectStore.put` threw `DataCloneError: [object Object] could not be cloned`. The existing save handler caught the error and marked the answer `not_saved`. Submission correctly refused to freeze unacknowledged answers, so no submission request was sent. This could be missed by tests clicking immediately after load, before offline readiness, when the direct HTTP save path was still active.

Hybrid mode itself was not requiring digital theory. The existing controller, offline question package and student UI correctly limited this paper to its three objective questions; paper theory remains a separate teacher assessment. Submission validates confirmation, authorizes the owning student, and uses the unchanged idempotent server finalization/receipt service.

## Original test records and preservation

Read-only SQLite observations were taken before application changes, using `mode=ro` and query-only connections. No model call or diagnostic request was used to reset or submit the original attempt.

| Field | Observed original value |
| --- | --- |
| Attempt / schedule / approved version | 1 / 1 / 1 |
| Actual paper title | SYNTHETIC QA — Hybrid English |
| Response mode / provided questions | Hybrid; 3 objective, 1 paper theory |
| Enrollment | Current Senior One enrollment; eligible for the scheduled offering |
| Draft / schedule state | Available; approved version already scheduled |
| Actual schedule duration | **45 minutes**, not the reported 60 |
| Started | 16 December 2026, 02:14:48 Africa/Lagos |
| Authoritative deadline | **16 December 2026, 02:59:48 Africa/Lagos** |
| Attempt status at the last captured read-only observation | `in_progress` |
| Server-saved answer rows | 0 |
| Submitted time / receipt | Both null |
| Existing event | Question 3 was marked for review |

The original attempt was not already finalized at investigation time. Its deadline, duration, schedule, approval, eligibility and enrollment were not changed. No duplicate original attempt was created. No original answers, scripts, marks or records were edited to force success.

The owner identified Google Chrome, then reported closing the student tab and clarified that Submit was not visible. The closed tab's console/local in-memory choices could not be recovered directly. Console/network behavior was reproduced in isolated headless Chromium using the same application and a read-only backup of the synthetic database. Original Laravel logs contained no new incident-time application exception; the old log entry concerned the earlier environment bootstrap, not submission. The browser autosave error is caught client-side and therefore does not produce a Laravel exception.

A subsequent layout-only inspection of the original authenticated attempt blocked all answer, heartbeat, start and submission requests; only page reads and offline-package preparation were allowed. It confirmed the clipping geometry without editing examination records. It did not click final submission.

## Small corrections

- `resources/js/composables/useOfflineExam.ts`: capture the existing answer fields as detached JSON-compatible data before the asynchronous IndexedDB transaction. Use that one revision for both the saved answer and queued operation. Reactive proxies no longer reach IndexedDB; client sequence, operation ID, strokes and server acknowledgement semantics remain intact.
- `resources/css/keystone-cbt.css`: use a flex-column attempt container, non-shrinking header/status/instruction bands, and a remaining-height question layout with `min-height: 0`. This accounts for wrapped banner height and makes the existing footer controls reachable. No new submission route or redesigned public interface.

No changes to Laravel submission/marking services, controllers, routes, schemas, authentication, server timers, offline idempotency rules or receipt generation were needed. No new dependency was installed. Public page source and media were not changed; the standard production bundle was rebuilt to deliver the fixes.

## Regression and successful receipt evidence

New tests:

- `tests/Browser/hybrid-offline-submission.cjs`: waits for **Offline readiness confirmed**, answers all three objective questions, verifies server acknowledgement, submits through the real confirmation dialog, requires a visible receipt, and retries the existing submission to verify the same receipt. Captures IndexedDB and browser errors. It only permits disposable localhost port 8154.
- `tests/Browser/hybrid-submit-layout.cjs`: verifies the enabled Submit button is inside the viewport, not clipped/covered, keyboard reachable and opens its existing confirmation dialog at 1440×900, 1366×768, 1280×600 and 390×844. It blocks answer/heartbeat/submission mutations during the layout check and targets only the diagnostic copy.

Final successful diagnostic submission receipt:

**`7eeb4be1-6207-4c4c-b477-46fca55c5531`**

Three objective answers were acknowledged; no electronic theory answer was required. There were zero IndexedDB errors and zero uncaught page errors. Repeating the authenticated submission returned the same receipt. This receipt belongs only to the isolated diagnostic copy. It must not be represented as the original owner's receipt.

An earlier successful diagnostic run also produced `e8fb6c05-4881-4580-8344-00812e6524b4`; its read-only archived database proof records 3 objective answer rows, 0 theory rows and the unchanged deadline. The disposable diagnostic fixture was recreated from a read-only backup for final layout/regression testing; the original database was never restored, reset or reseeded.

| Final check | Result |
| --- | --- |
| Focused hybrid/offline/student CBT Pest | **18 passed, 166 assertions** |
| Complete main-application Pest suite | **261 passed, 2,756 assertions** |
| TypeScript | Passed |
| Production frontend build | Passed, **3,825 modules**, 25.43 seconds for final layout build |
| Scoped formatting/lint | Passed for the changed composable, CBT CSS and two browser regression scripts; zero warnings/errors after correcting the test instrumentation |
| Real browser objective autosave / submit / receipt / repeat submit | Passed on disposable port 8154 |
| Browser viewport and keyboard regression | **4 viewport cases passed**, no clipping |
| Git diff check | Passed |

Earlier diagnostics included a test expecting only HTTP 303 for a successful POST redirect. Laravel also correctly returns HTTP 302; the test now accepts either and still requires the authoritative receipt. That assertion was a test expectation issue, not a failed server submission.

The known optional `fontaine` and runtime media-resolution build notices remain non-blocking. No repository-wide formatting changes or unrelated test expansion was performed.

## Owner continuation in Chrome

1. Open **http://127.0.0.1:8134/student/examinations/attempts/1**. Sign in with the existing synthetic student credentials if asked. This resumes the same attempt; do not create another account or attempt.
2. Closing the browser does not pause the server timer. The deadline remains **02:59:48 Africa/Lagos on 16 December 2026**. No extension or reset was made.
3. Re-enter any objective choices that never synchronized. At the captured observation, the server had no answer rows. The closed tab's unsaved in-memory selections cannot be assumed to have survived. Wait for **Synchronized with server** and no pending-answer warning.
4. Scroll the question panel to its bottom. **Submit examination** is now reachable at laptop sizes. Select it, then **Confirm final submission**.
5. Confirm that **Your objective examination is submitted** and a receipt code appear. Paper theory stays pending the teacher's separate paper-script marking workflow. Do not interpret paper-theory incompleteness as an objective-submission failure.
6. If a receipt is already shown, keep it and continue to the assigned teacher's submitted scripts. If the authoritative deadline has passed, preserve whatever automatic-finalization receipt is shown; do not reset/reopen the attempt or edit its deadline to force another submission. A further test would need a fresh authorized synthetic examination workflow.

The original attempt was left for the owner to submit. No original successful submission is claimed without observing its receipt. Original state snapshots can be refreshed through read-only diagnostics; they are observations, not commands that finalize anything.

## Local evidence and rerunning

Evidence folder: `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\submission-investigation`.

- `state-before.json`, `state-current.json`: original read-only observations, containing no answer keys or unpublished marks.
- `reproduction-before.json`: native IndexedDB clone errors, failed-save message and no submission request.
- `layout-before.json`: original clipping measurements.
- `layout-after.json`: final viewport/keyboard checks.
- `reproduction-after.json`, `submission-receipt-after.png`: final successful diagnostic browser receipt/network record.
- `receipt-database-proof.json`, `receipt-proof.sqlite`: earlier diagnostic receipt proof; local only, never staged.
- `build-final.log`: final production build result.

Browser tests use the installed bundled Playwright runtime without introducing a project dependency. For another run, provide a fresh disposable synthetic fixture on port 8154 with an in-progress attempt 1, three objectives and one paper theory, plus its local credentials file at `runtime/private/accounts.json`. Do not run them against port 8134 or 8144, and do not copy expired original records then alter their deadlines.

```powershell
$env:KEYSTONE_PLAYWRIGHT_MODULE='C:\Users\HP\.cache\codex-runtimes\codex-primary-runtime\dependencies\node\node_modules\playwright'
$env:KEYSTONE_SUBMISSION_QA_ROOT='C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\submission-investigation'
& 'C:\Users\HP\.cache\codex-runtimes\codex-primary-runtime\dependencies\node\bin\node.exe' tests/Browser/hybrid-submit-layout.cjs
& 'C:\Users\HP\.cache\codex-runtimes\codex-primary-runtime\dependencies\node\bin\node.exe' tests/Browser/hybrid-offline-submission.cjs
```

Changed files for this incident: the two source files, two new browser tests, this report, `docs/CODEX_HANDOFF.md` and `docs/DEVELOPMENT_STATUS.md`. Earlier unrelated uncommitted documentation and untracked packages/assets were preserved. No commit, branch merge, push or deployment.
