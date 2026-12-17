# Release 0.1 — full-detail automatic WhatsApp refinement

**Historical checkpoint 9283e3e; superseded by KSP-047.** The owner subsequently selected email plus click-to-chat, with the parent pressing Send. The Meta test account failed with 131031 and the support screen required business verification; setup is no longer required for release. Current implementation/checks are in `RELEASE_01_CLICK_TO_CHAT_RESULT.md`. This older API test evidence does not prove the current handoff or real delivery.

17 December 2026. **Implemented and verified locally; not enabled or deployed.** The owner confirmed that a Meta Cloud API account/token does not exist and requested setup help. No actual WhatsApp transmission or phone delivery has occurred. The previously expired cPanel session also remains a deployment prerequisite.

## Accepted behavior and implementation

Pressing **Send admission enquiry** saves the original enquiry and returns the normal website receipt. It does not open WhatsApp, require a manual message, or disclose API credentials to the browser. After the response, the server automatically attempts independently tracked email and WhatsApp notifications when configured. Both receiving numbers are fixed server-side: **07072055517 / 2347072055517** and **08032200728 / 2348032200728**.

Every WhatsApp alert contains the reference, Lagos received time, parent/guardian name, phone, email, intended grade, day/boarding preference and **complete message**. Long ASCII/Unicode enquiries are split into numbered template messages, bounded under the provider template-body limit. No text is cut off; original line breaks/tabs have visible separator representations. Each recipient/part has its own outbox row and provider-acceptance/retry state. Accepted parts are not resent when another part fails or the parent repeats the same form submission. Original contact/message data stays encrypted in the enquiry table.

The new `WHATSAPP_ENQUIRY_DETAILS_TEMPLATE` setting deliberately requires the full-detail three-variable template. The old reference-only template is not automatically reused. Template creation/approval is an external Meta operation still pending; the exact proposed payload is in `docs/whatsapp/admission-enquiry-details.template.json`. A valid API token, phone-number ID, approved template/language, recipient opt-in and actual delivery verification are still necessary.

The privacy notice now explicitly covers authorized admissions staff receiving the enquiry by email and the two school WhatsApp lines. Staff notification rows show numbered parts when an enquiry spans messages. Direct WhatsApp contact buttons remain optional and separate from automatic submission notifications. No approved public layout, original media, authentication or unrelated portal feature is replaced.

## Migration and scope

Additive migration `2026_12_17_000035_add_parts_to_admission_enquiry_notifications.php` adds `part_index`/`part_count`, defaults existing rows to 1/1, and extends recipient uniqueness to include the part index. No contact text is copied into plaintext outboxes. No school-record backfill or production write occurs. Accepted historical reference-only messages are not silently resent. Rollback refuses to remove metadata if multipart rows would collide; production rollback restores code while retaining records.

The isolated QA database reached **46 applied migrations**, preserving its three existing enquiry rows before a new synthetic HTTP verification enquiry. The normal Keystone database and live MySQL database were not migrated. Actual MySQL execution remains pending cPanel access. Recovery retries are bounded and scheduled every minute; the approved Release 0 portal boundary is preserved.

Inspected baseline: **ae9a6ccf43f96e57ede51567ec7380c058b87021**, branch **codex/release01-admissions** in the existing release worktree. The next scoped local commit contains this report; its exact hash is recorded after checkpoint in the external release manifest/delivery reply. No remote push. The canonical main worktree and separate CBT/theory previews remain untouched.

## Verification actually executed

| Check | Result |
| --- | --- |
| Focused admissions suite | **44 passed / 410 assertions** |
| Complete Pest regression | **331 passed / 3,264 assertions**, 51.615 seconds |
| PHPStan | **Passed, zero errors** |
| Scoped PHP formatting | **Passed** |
| TypeScript | **Passed**, after correcting a part-label scope error |
| Frontend scoped formatting/lint | **Passed**, zero errors/warnings in two changed Vue files; template JSON formatted |
| Production build | **Passed**, 3,837 modules, 21.27 seconds |
| Real local HTTP submission/CSRF/idempotence checks | **7/7 passed**; 419 missing CSRF, 422 invalid data, 201 committed form, 200 duplicate/same reference, 409 altered replay, one additional row, encrypted values |
| Provider template artifact | Exact body matches sender constant; exactly three ordered sample parameters; no provider approval claimed |
| Migration isolation | Additive part metadata applied only to the explicitly guarded QA SQLite file; existing records preserved |
| Source diff check | Passed; approved public composition/media and unrelated portal code excluded |
| Actual Meta API / two receiving phones | **Not tested: no account/token yet** |
| Production email / Release 0.1 deployment | **Not performed: hosting sign-in still required** |
| New browser acceptance | Not rerun for this text/part-label refinement; earlier Release 0.1 responsive screenshots remain evidence of the earlier checkpoint only |

Focused tests assert exact target numbers and full fields, complete 4,000-character ASCII and Unicode messages, bounded template sizes, correct numbered reconstruction, no resend on duplicate submission, unique part constraints, one-part failure with retry of only that part, and receipt success without WhatsApp navigation when configuration is missing. Existing email-failure, authorization, privacy, MFA/recovery and closed-portal regressions pass in the full suite. Provider results here use synthetic HTTP stand-ins; they are not real delivery receipts.

Final evidence: `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\release01-evidence\whatsapp-*.txt`; real local submission checks in `submission-http-checks.json`. Existing full-project formatting debt (77 files) and two warnings in untouched portal files are unchanged; no blanket reformat was performed.

## Setup and next authorized steps

Read `RELEASE_01_WHATSAPP_SETUP.md`. The owner has been asked to open the official Meta Apps dashboard and sign in/register privately. No passwords, OTPs, access tokens or recovery codes should be pasted in chat. Begin with Meta's test sender and verify both recipient phones; then use a school-controlled production sender distinct from both recipients, obtain template approval, and enter credentials privately on the hosting server. No Meta app, system-user permission grant, paid account or production sender has been created automatically.

After account setup and private cPanel sign-in, continue the already-authorized reversible deployment, apply both reviewed additive migrations, install the matching build, configure real mail, and send a synthetic enquiry over HTTPS. Confirm complete details on **both actual phones**, check notification states and verify email. Until then, report **ready for configuration**, not automatic WhatsApp working. No push or deployment has occurred.
