# CBT Examination Recovery Procedure

## Scope and authority

This procedure applies to the controlled Keystone offline-CBT pilot only. The server remains authoritative for identity, eligibility, approved version, deadlines, accepted answers, submission, marking and results. Invigilators must not grant unlimited time, edit answers, bypass authorization or approve late answers outside an approved administrative decision.

## State language

- **Saved Locally:** the device has stored the answer, but the server has not acknowledged it.
- **Synchronized:** the server has acknowledged the answer operation.
- **Conflict:** the server rejected or marked the operation stale; the answer requires review.
- **Submitted:** the server returned the authoritative submission receipt.

Never describe Saved Locally or Synchronized as submitted.

## Roles

- **Invigilator:** keeps the student in the examination environment, records the incident and prevents unauthorized device/account changes.
- **Examination administrator:** reviews server records, deadline state, operation history and receipts; authorizes only documented exceptions within school policy.
- **Teacher:** does not edit submitted answers or timestamps; reviews scripts through the existing authorized teacher workflow.
- **Technical operator:** supports the device/network and records evidence without accessing unrelated student data.

## General rules

1. Record the student label, attempt ID, device, time in Africa/Lagos, visible status and incident description.
2. Keep the examination page open unless the device is unsafe or unusable.
3. Do not clear browser storage, uninstall the service worker or switch accounts while unsynchronized work may remain.
4. Do not reuse another student's browser profile or attempt URL.
5. Preserve the device for administrator review when a conflict, cache-isolation concern or possible data loss occurs.
6. Continue only when the server and invigilator confirm the resulting state; a local success message is insufficient.

## Scenario procedures

### Internet loss

1. Keep the student on the active attempt page and record the disconnection time.
2. Confirm the UI reports offline/local-save state.
3. Allow answering only if offline preparation was already confirmed.
4. Do not refresh or clear storage unless the browser-refresh recovery test is explicitly being performed.
5. When connectivity returns, wait for synchronization and confirm server acknowledgments. Record any pending or conflict state.

### Browser crash or computer restart

1. Record the last visible state and approximate time.
2. Reopen the same approved browser profile and authenticate only as the same synthetic/student account.
3. Navigate through the authorized examination route; do not manually substitute another attempt ID.
4. Verify recovered answers and local sequences before allowing continued work.
5. If IndexedDB is unavailable or answers are missing, stop and refer to the examination administrator. Do not promise recovery or grant time automatically.

### IndexedDB unavailable or storage failure

1. Record the browser error and storage condition.
2. Keep the student online if possible; the existing server save path may continue to work.
3. Do not claim offline readiness.
4. If the server path also fails, stop the attempt and escalate for an administrator decision based on recorded server state.

### Synchronization conflict

1. Stop editing the affected question until the state is reviewed.
2. Record operation ID, question index, client sequence, server sequence and reason.
3. Preserve the device and local data; do not retry repeatedly without review.
4. The administrator compares server-saved answers, operation history and the approved version, then records the authorized resolution. No browser-side overwrite is authoritative.

### Deadline expires while offline

1. Record the device clock and the server deadline shown before disconnection.
2. Do not extend the deadline locally.
3. On reconnection, allow the server to finalize the attempt and reject late operations according to the existing service behavior.
4. Refer any exceptional circumstance to the administrator. A review may document the incident, but it must not silently convert late work into an accepted submission.

### No submission receipt

1. Treat the attempt as not submitted, even if the device displays a local pending state.
2. Keep the device and local storage intact; do not log in as another account or clear data.
3. Reconnect and retry synchronization once under supervision.
4. Confirm the server receipt and submitted status. If no receipt is returned, escalate with the attempt ID and operation history.

### Suspected shared-device exposure

1. Stop using the device and prevent account switching.
2. Record the URL, account label, cache/storage state and time.
3. Disconnect the device from pilot use until the administrator and technical operator complete review.
4. Do not delete pending answers before evidence is captured and an authorized recovery decision is recorded.

## Administrative review record

Every escalation must state: incident ID, attempt ID, student label, server status, deadline, receipt code if any, pending/conflict operation IDs, device/browser, observed local state, action taken, decision owner and final disposition. Retain only the minimum synthetic/pilot data required by the approved retention policy.
