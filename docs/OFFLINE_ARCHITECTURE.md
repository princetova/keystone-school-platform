# Keystone School Platform — Offline Examination Architecture

Status: Planning only; no implementation architecture approved

Offline examination continuity is a confirmed product requirement. PWA caching, IndexedDB, vector-stroke storage, synchronization protocols, school-local servers, handwriting libraries, and device choices remain proposals until tested and accepted.

## Confirmed product requirements

- Support objective examinations and electronic handwritten theory answers.
- Preserve answer work through connectivity loss and relevant device or application interruptions.
- Support handwriting, calculations, diagrams, and multiple answer pages where approved examination specifications require them.
- Distinguish `saved locally`, `synchronized`, and `server-confirmed submitted` in both records and user-facing states.
- Do not present a submission as complete until an authoritative server confirms it.
- Plan for power loss, browser or device failure, long outages, duplicate requests, reconnection conflicts, device switching, and offline expiry.
- Preserve attempt ownership, examination timing, question ordering, integrity, and auditability across recovery and synchronization.

## Architecture decisions still required

- authoritative server and trust boundaries;
- local persistence model and encryption;
- synchronization protocol and idempotency rules;
- attempt leases, timing, expiry, and recovery rules;
- conflict detection and resolution;
- device-switch and supervised-recovery policy;
- handwritten stroke, image, and page data formats;
- bandwidth, storage, performance, and accessibility targets;
- school-local infrastructure requirements, if any;
- monitoring, operator intervention, and audit events;
- backup and recovery behavior during an examination; and
- supported hardware established through representative prototypes.

## Required state model

Future specifications must define at least these distinct states:

1. answer captured in the interface;
2. answer persisted locally;
3. answer queued for synchronization;
4. answer received by a synchronization endpoint;
5. answer accepted by the authoritative examination service;
6. submission requested;
7. submission server-confirmed; and
8. recovery or conflict requiring supervised action.

The precise names and transitions remain design decisions, but no implementation may collapse local persistence into confirmed submission.

## Prototype gate

Offline examination implementation and hardware procurement require approved architecture plus representative testing of devices, handwriting quality, recovery behavior, long-outage behavior, synchronization, and supervised failure handling.
