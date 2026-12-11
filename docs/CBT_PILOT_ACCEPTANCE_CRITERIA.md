# CBT Pilot Acceptance Criteria

## Decision rule

The offline CBT pilot may begin only after every required criterion has recorded evidence, an authorized reviewer has signed the evidence, and the school has approved the supported browser/device matrix and recovery procedure. Automated tests alone do not satisfy browser, shared-device or hardware criteria.

Current status in this repository is **Prepared, not executed** for the real-device criteria.

## Acceptance checklist

| ID    | Criterion                                                            | Evidence required                                                  | Current status                                            |
| ----- | -------------------------------------------------------------------- | ------------------------------------------------------------------ | --------------------------------------------------------- |
| AC-01 | An authorized synthetic student starts the scheduled examination     | Server attempt record and authenticated browser trace              | Prepared; browser execution blocked                       |
| AC-02 | Offline preparation succeeds for the approved attempt                | Preparation response, service-worker/cache evidence                | Prepared; browser execution blocked                       |
| AC-03 | Objective answers persist while disconnected                         | IndexedDB evidence plus post-sync server answer                    | Prepared; browser execution blocked                       |
| AC-04 | Typed theory answers persist while disconnected                      | IndexedDB payload plus post-sync server answer                     | Prepared; browser execution blocked                       |
| AC-05 | Handwriting strokes persist while disconnected                       | Stroke capture, refresh recovery and server answer evidence        | Prepared; hardware/browser execution blocked              |
| AC-06 | Refresh recovery restores the correct local attempt                  | Before/after answer and sequence evidence                          | Prepared; browser execution blocked                       |
| AC-07 | Reconnection synchronizes accurately                                 | Operation rows, acknowledgment states and answer records           | Synthetic backend tests passed; browser execution blocked |
| AC-08 | Acknowledged answers are not lost or overwritten by older operations | Out-of-order and duplicate evidence                                | Synthetic backend tests passed; browser execution blocked |
| AC-09 | Conflicts are visible and require review                             | Stale/rejected operation evidence and incident record              | Synthetic backend tests passed; browser execution blocked |
| AC-10 | Submitted scripts remain immutable                                   | Attempt/answer records before and after submission                 | Synthetic backend tests passed                            |
| AC-11 | Server deadlines remain authoritative                                | Expired attempt, rejected late operation and finalization evidence | Synthetic backend tests passed                            |
| AC-12 | Submission receipts are authoritative and retry-safe                 | Receipt code, submitted status and duplicate retry evidence        | Synthetic backend tests passed                            |
| AC-13 | Shared-device isolation is verified                                  | Student A/B account, cache, IndexedDB and logout evidence          | Prepared; browser execution blocked                       |
| AC-14 | Graphics-tablet behavior is verified on approved hardware            | Device model, driver, pen/eraser/latency and rendering evidence    | Not executed; hardware unavailable                        |
| AC-15 | Staff recovery procedures are documented and rehearsed               | Signed incident drills using the recovery procedure                | Prepared; human-supervised drill required                 |

## Required sign-offs

- Examination administrator: confirms synthetic eligibility, schedule, monitoring access and server records.
- Technical operator: confirms browser/device, storage, service-worker and network evidence.
- Invigilator: confirms the recovery drill and student/device handling procedure.
- Teacher: confirms submitted handwriting rendering and immutable script access.
- School approver: accepts the pilot scope, supported devices, data retention and unresolved-risk controls.

## Automatic rejection conditions

Reject pilot approval if any answer is accepted only on the basis of a local UI message, if a deadline can be extended client-side, if an unauthorized account can view another attempt, if shared-device data remains exposed, if handwriting is not preserved, if no submission receipt exists, or if an evidence row is marked passed without execution.

## Evidence package

Store the signed checklist, browser/device versions, network traces, synthetic account labels, attempt and operation IDs, screenshots, tablet test notes, recovery incidents and reviewer decisions in the approved QA evidence location. Do not include real student records or production credentials.
