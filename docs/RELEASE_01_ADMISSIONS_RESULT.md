# Release 0.1 — Admissions and Enquiry Management

**Live deployment verified:** read `RELEASE_01_LIVE_DEPLOYMENT_RESULT.md` for deployed commit 68aeacac89705a52c53f055cbfe8cd843392aec2, actual MySQL/email/browser checks and recovery instructions. Earlier pending states below describe the pre-deploy checkpoint.

**Current delivery:** KSP-047 / `RELEASE_01_CLICK_TO_CHAT_RESULT.md` supersede the API-only and reference-only receipt statements in this historical report. The current release saves the enquiry, independently processes email and opens a complete parent-sent WhatsApp draft. No Meta approval is required. Current commit/package identifiers are in the external release manifest.

Historical checkpoint scope: `ae9a6ccf43f96e57ede51567ec7380c058b87021`. The owner's subsequent full-detail automatic WhatsApp refinement supersedes this report's reference-only template and initial migration/test counts. Read `RELEASE_01_WHATSAPP_RESULT.md` and `RELEASE_01_WHATSAPP_SETUP.md` for the current refinement, exact checks and confirmed absence of a Meta sending account/token. Neither checkpoint is claimed deployed or handset-delivery verified.

Date: 17 December 2026. **Implemented and verified locally; not deployed.** The existing cPanel session has expired and private owner sign-in is pending. Production, DNS, school email, certificates, records and WordPress have not been modified during this increment. Release 0 remains the last verified live release.

## Source and preserved work

Implementation branch: **codex/release01-admissions**, release worktree `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\release00-public`. Inspected/fork base: **bb8541bc29ee8e33903c21b10975a6d4df366bd7**. The exact scoped checkpoint hash is recorded in the external `release01-deployment/release-manifest.json`, generated after commit, and in the delivery reply; this avoids inventing a self-referential commit hash inside its own content. No remote push or deployment.

The canonical Herd worktree stays on `main` at **5fd27f3**. Its uncommitted Sprint 01 authentication work and unrelated untracked assets/packages are preserved. The separate theory-selection work and existing CBT test environments are not merged or altered. No dependency, public media, approved animation, shared public navigation/footer or original page-layout replacement was made.

The existing applicant portal and authenticated interest-form workflow were inspected and retained behind the release boundary. Public enquiries do not require or create those unreleased accounts. There is no separate public `/contact` page in the release routes; official contact options are integrated into the approved admissions page and the new enquiry/receipt pages. The existing editorial invitation's unavailable `/register` enquiry destination is corrected to the real public enquiry form without changing its layout.

## Functionality genuinely working locally

- Approved admissions page actions lead to a public enquiry or either official school WhatsApp line. Apply Online explicitly says it is not yet available; the page does not send parents to unavailable applicant registration.
- Responsive enquiry fields: parent/guardian name, phone, email, intended grade, day/boarding/not-sure preference and message. Existing Lora/DM Sans, crest, sharp surfaces, selective glass treatment and public layout are reused. No admissions requirements or grade catalogue are invented.
- Server validation, Laravel CSRF, a session-bound authenticated two-hour form token, minimum submission age, honeypot, five-per-minute/twenty-per-hour hashed-IP throttling, privacy acknowledgement, accessible validation summary and clear receipt.
- Unique school reference, database uniqueness on form nonce/reference, unchanged replay returning the same reference and changed replay rejected without overwriting a received enquiry. Contact details/message and staff notes are encrypted with the existing application key. Receipt contains only its session-bound reference.
- Enquiry, audit and notification outboxes commit before mail/API calls. Notification failure cannot remove an accepted record. Bounded leased retries keep receipt separate from provider acknowledgement. Log/array/log-fallback transports cannot claim production mail acceptance.
- Real-email integration is implemented for `keystonebritish@gmail.com`, with validated parent Reply-To and a stable reference Message-ID. Local checks use an array transport and deliberate failure doubles, **not real email delivery**.
- Both direct WhatsApp buttons open the official WhatsApp chat-preparation screen for **+2348032200728** and **+2347072055517**, with the approved prefilled enquiry message. No WhatsApp message was sent by these link checks.
- Official WhatsApp Business Platform template delivery is prepared, independently tracked and disabled by default. Synthetic provider acceptance/503/retry tests pass for both numbers. No actual Meta credentials, template approval, recipient opt-in or handset delivery has been verified.
- Existing Fortify password sign-in, passkeys, MFA/recovery and email verification are reused. The register requires verified email and an explicit, default-false `can_manage_admission_enquiries` capability. This capability grants no other portal or administrator role.
- Authorized staff can paginate/filter entries, read a private enquiry, record New / Contacted / Follow-up required / Resolved, add encrypted follow-up notes and inspect append-only audit/notification history. Staff cannot change the submitted parent message through status updates. Notification retry is separately authorized, throttled and audited.
- Console-only staff invitations use existing password setup and email verification. No production staff identity, known/shared password, verification bypass or public staff-registration flow has been created.
- Public registration, applicant workspace, student/parent/teacher/staff/general administrator/finance/CBT routes stay closed in the restricted release. Only the new admissions staff authentication path is opened. Enquiry/auth/staff responses are private/no-store/noindex independently of public indexing.

## Database and compatibility

The exact Release 0 hosted compatibility patch was applied to local release source: **17 explicit identifier changes across 13 existing migrations**, SHA-256 `9d0feef15388c070a9273120a6e9a2bb02b04f1aba2ed0aa544d356a6f24b6fe`. Those changes shorten index/foreign-key names only; no existing field, relationship or applied migration is changed in production by this assignment.

New additive migration: `database/migrations/2026_12_17_000034_create_admission_enquiry_management.php`:

- `users.can_manage_admission_enquiries`, boolean, default false, not publicly mass assignable;
- `admission_enquiries`, encrypted contact/message payload, unique reference/form nonce, status and dates;
- `admission_enquiry_notifications`, per-channel recipient/state/attempt/lease/acknowledgement data;
- `admission_enquiry_activities`, actor and lifecycle/follow-up audit data, encrypted notes.

All **45 release-worktree migrations** applied successfully only to a new isolated SQLite QA file. Automated tests use fresh in-memory SQLite. The normal Keystone database and production MySQL database were not migrated or seeded. New MySQL execution is pending hosting access; do not present SQLite verification as a live MySQL migration run. Existing Laravel records and APP_KEY must be preserved. Rollback must retain the additive tables and all received enquiries.

## Exact verification

| Check | Actual result |
| --- | --- |
| Focused admissions Pest suite | **38 passed, 222 assertions** |
| Complete Laravel/Pest suite | **325 passed, 3,076 assertions**, 32.663 seconds |
| PHPStan | **Passed, 0 errors** |
| Complete PHP formatting (`pint --test`) | **Passed** |
| TypeScript (`npm run types:check`) | **Passed**, exit 0 |
| Production build | **Passed**, 3,837 modules, 15.38 seconds |
| Scoped frontend format/lint | **Passed**: 9 files formatted; 8 linted files, 0 errors/warnings |
| Full `npm run check` | **Not clean**: 77 pre-existing file-format issues; no blanket reformat performed |
| Separate full frontend lint (`vp check --no-fmt`) | **0 errors, 2 existing warnings** in unmodified `parent/Fees.vue` and `admin/AnnouncementEditor.vue` |
| Isolated HTTP route/security checks | **20/20 passed**, including seven public pages, honest staff sign-in, closed private routes and private-file denial |
| Real HTTP submission/CSRF checks | **7/7 passed**: missing CSRF 419; invalid input 422; valid form 201; unchanged duplicate 200/same reference; changed replay 409; exactly one new row; encrypted database values |
| Browser submission | Actual form reached `/admissions/enquiry/received`, reference **KSE-261217-R6WM0SUADM**; isolated synthetic record only |
| Browser staff workflow | Actual Fortify login, private record read, saved Follow-up required with note/audit, empty Resolved filter, sign-out and sign-in verified |
| Responsive browser QA | Form at **1440, 1200, 768, 390px**, no horizontal overflow; Lora heading/DM Sans body confirmed. Mobile register and detail fit; corrected wrapped-reference hit area successfully opened detail by click and keyboard |
| Mobile navigation/accessibility | Existing menu expands, keyboard Escape closes and restores trigger focus; invalid form summary receives focus; inputs retain values; no new form animation; reduced-motion CSS preserved |
| WhatsApp direct links | Both actual official chat-preparation pages displayed the correct number/message; no send or handset delivery claimed |
| Browser console | No errors/warnings observed during the checked new form/staff flows |
| Production migration, real email and live release QA | **Not run: cPanel session expired** |

Evidence is outside Git at `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\release01-evidence`: final Pest/PHPStan/Pint/TypeScript/build/scoped-check logs, full-check debt log, HTTP JSON results, responsive measurements, WhatsApp link destinations and browser screenshots. The temporary invalid-key/test-fixture assertion failures were corrected and final checks rerun; no failure is hidden by deleting a check or changing school data. Test doubles do not establish real mail or WhatsApp delivery.

Browser QA used only `http://127.0.0.1:8181`, a new file at `release01-qa/private/qa.sqlite`, a unique session cookie and a synthetic staff identity. There are two clearly labelled synthetic enquiries after browser/HTTP checks. Private runtime keys/passwords are outside Git and outside the deployment package. No normal portal server/timer/attempt was reset.

## Changed files and deployment

`RELEASE_01_CHANGED_FILES.md` records the exact scoped file list. The package builder collects only the committed diff from approved Release 0 plus the built frontend, verifies each SHA-256 and ZIP integrity, and excludes `.env`, credentials, private records, runtime storage, media, vendor and node_modules. Build dependencies are unchanged. No 990 MB archive rebuild/re-upload is needed.

Deployment and rollback instructions: `RELEASE_01_DEPLOYMENT.md`. Target remains the existing private application `/home/keysdhsd/keystone-preview` and public `/home/keysdhsd/public_html`, database **keysdhsd_ksp0_prod**. Preserve WordPress recovery `/home/keysdhsd/keystone-release0-recovery-20261216T214616Z`, existing private APP_KEY and all live records. Do not restore a stale database dump over new enquiries or drop additive tables during rollback.

## Outstanding work and owner decisions

1. **Hosting access blocker:** sign into the existing cPanel tab privately. The agent can then inspect real server drift/mail configuration, take recovery copies, install the delta/additive migration, verify actual email receipt, and complete live HTTPS synthetic checks. No additional deployment authorization is required; it was explicitly granted.
2. **Actual email delivery:** not yet verified. Release 0 used the log mailer; a real authorized transport/From address and recipient-delivery evidence are required before enabling this release. Do not equate the local array transport or SMTP acknowledgement with an inbox receipt.
3. **Automatic WhatsApp:** leave disabled unless official access token, phone-number ID, current supported Graph version, approved one-reference template/language and recipient opt-in are available privately. Verify actual delivery and establish provider receipt/webhook handling before describing it as delivered. Working direct contacts do not depend on this configuration.
4. **Staff onboarding:** owner must identify authorized staff recipient(s). The narrow console invitation is ready; no production account is automatically created or granted. Each recipient sets their own password and verifies email.
5. **Retention:** no duration has been invented and no automatic deletion/export is implemented. An owner-approved retention policy remains a later operational decision.
6. **Existing frontend debt:** the unrelated 77 formatting issues and two warnings remain documented rather than reformatting protected portal/public work in this increment.

Release 0.1 is **not declared complete or live**. Resume the already-authorized deployment after private sign-in, then append actual hosted migration/recipient-delivery/live results and the exact deployment commit/recovery path. Do not push remotely.
