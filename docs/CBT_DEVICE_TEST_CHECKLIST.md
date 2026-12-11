# CBT Device and Browser Test Checklist

## Purpose

This checklist is the controlled test record for the Keystone offline-CBT pilot. It is a preparation document, not evidence that the tests have passed. Every executed row requires an operator, date/time in Africa/Lagos, device/browser version, synthetic account identifier, evidence reference and result.

## Test prerequisites

- Use only the isolated local/staging environment and synthetic examination records.
- Use school-approved synthetic student, teacher and administrator accounts with normal Fortify authentication, verification and authorization.
- Record the browser name/version, operating-system version, device model, network condition and attempt identifier.
- Do not use real student data, persistent shared passwords or production credentials.
- Keep the browser developer tools/network controls available for controlled offline transitions.

## Minimum fixture set

| Fixture                   | Required state                                                                       |
| ------------------------- | ------------------------------------------------------------------------------------ |
| Student A                 | Verified, activated, enrolled and eligible for the synthetic scheduled examination   |
| Student B                 | Separate verified, activated student; not authorized for Student A's attempt         |
| Examination teacher       | Verified active teacher assigned to the exact academic offering                      |
| Examination administrator | Verified administrative account with examination approval capability                 |
| Synthetic examination     | Approved version containing objective, typed-theory and handwriting-theory questions |
| Schedule                  | Open, time-bounded schedule with known deadline and server receipt behavior          |

## Browser/network scenarios

Record `PASS`, `FAIL`, `BLOCKED` or `NOT RUN`; never convert an unperformed check into a pass.

| ID   | Scenario                                          | Evidence required                                      |
| ---- | ------------------------------------------------- | ------------------------------------------------------ |
| B-01 | Student A starts an authorized examination online | Attempt ID and server record                           |
| B-02 | Offline preparation completes                     | Preparation response and browser status                |
| B-03 | Network is disconnected after preparation         | Network-control timestamp                              |
| B-04 | Objective answer is saved offline                 | IndexedDB record and local sequence                    |
| B-05 | Typed theory answer is saved offline              | IndexedDB payload and rendered text                    |
| B-06 | Handwriting strokes are drawn offline             | Stroke count/shape capture and local record            |
| B-07 | Attempt page refreshes while offline              | Recovered answer values and sequence numbers           |
| B-08 | Network reconnects                                | Reconnection timestamp and request trace               |
| B-09 | Pending operations synchronize                    | Server operation rows and acknowledgment states        |
| B-10 | Older and newer operations arrive out of order    | Server answer sequence and conflict result             |
| B-11 | Duplicate operation is retried                    | One server operation row and same acknowledgment       |
| B-12 | Offline submission intent is created              | Pending intent record; no false success message        |
| B-13 | Reconnected submission receives receipt           | Immutable submitted attempt and receipt code           |
| B-14 | Deadline expires while offline                    | Server finalization reason and rejected late operation |
| B-15 | Browser crash/restart recovery is attempted       | Recovery log and remaining local state                 |

## Shared-device and security scenarios

| ID   | Scenario                                              | Pass condition                                                            |
| ---- | ----------------------------------------------------- | ------------------------------------------------------------------------- |
| S-01 | Student A logs out and Student B logs in              | Student B cannot open A's attempt or answers                              |
| S-02 | Cached attempt URL is revisited without authorization | No private examination document is exposed                                |
| S-03 | IndexedDB is inspected under another attempt/account  | No cross-attempt records are returned to the UI                           |
| S-04 | Two tabs open the same attempt                        | Sequences, conflicts and receipt state remain consistent                  |
| S-05 | Session expires during synchronization                | Request is rejected; local pending state is not silently deleted          |
| S-06 | Service worker updates                                | Superseded CBT caches are removed and current cache policy remains narrow |
| S-07 | Storage quota/private browsing failure                | Clear failure state; online save path remains available where possible    |
| S-08 | Attempt ID is changed in a request                    | Existing Laravel policy denies access                                     |

## Responsive authenticated views

Run the applicable authenticated checks at 1440px, 768px and 390px CSS widths for:

- Student Examination Centre and active attempt.
- Staff examination interface/script workspace.
- Administrative Monitoring Centre.
- Student Results.
- Parent Results, using only an authorized linked synthetic student.

Capture screenshots only after the account and fixture are approved. Check no horizontal overflow, readable status states, keyboard focus, handwriting canvas usability, deadline visibility and error/recovery messaging.

## Graphics-tablet checklist

With an approved physical tablet and stylus, record the device model, driver/firmware and browser. Test pen detection, calibration, accuracy, stroke continuity, latency, eraser, undo, redo, offline persistence, refresh recovery, reconnection, teacher-side rendering and red-pen marking. A touchscreen or mouse result cannot substitute for a graphics-tablet result.

## Evidence record

Store only synthetic evidence in the approved local QA location. Each record should include:

- scenario ID and result;
- operator and supervised session ID;
- date/time in Africa/Lagos;
- browser/device/network details;
- attempt ID and synthetic account labels;
- screenshot or trace path;
- relevant server operation, attempt and submission-intent IDs; and
- deviations, recovery action and reviewer sign-off.

No row may be marked passed without both client evidence and authoritative server/database evidence where the scenario changes server state.
