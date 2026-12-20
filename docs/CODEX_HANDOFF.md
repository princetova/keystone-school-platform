# Keystone School Platform — Codex Handoff

## Completed private GitHub publication — 2026-12-20

The private repository is https://github.com/princetova/keystone-school-platform. Full source publication succeeded with a normal atomic push: nine intended branches and five annotated tags matched their local Git object IDs. The unrelated Dependabot branch was preserved. `development` is the default branch; `production` is pinned to `b538a2e428aa33ebe242bc534b6676adab2eacd3`, the LFS-compatible equivalent of the live original `bb1c9842a4a01fb01c4131f72961f8864837cd0a`. No deployment occurred. The final documentation commit is identified in the external `github-push-preparation/FINAL_CHECKPOINT.json` to avoid a self-referential commit hash.

All 114 original commits remain in the converted history, with authors, dates, messages and parent relationships verified. Original IDs and branches remain unchanged locally; the verified original-history recovery bundle and `docs/github/HISTORY_COMMIT_MAP.csv` preserve the exact original history and ID mapping. Git LFS conversion necessarily changes GitHub commit IDs; it does not represent a new application implementation. The two original videos exceeding 100 MiB are both stored remotely in Git LFS (676399999 bytes total). The successful owner-approved one-time backup job verified their complete byte counts and SHA-256 hashes; authenticated downloads returned valid byte ranges matching the originals. The job is now inactive (`deleted` in GitHub's workflow registry after restoring the default branch), and no repository-write workflow exists on the default branch. The isolated helper branch remains only as an audit record. Job: https://github.com/princetova/keystone-school-platform/actions/runs/50671083495.

A fresh bare metadata clone verified that every mapped original commit and every publishing-copy commit was present, and `git fsck --connectivity-only` passed. Remote privacy, default branch, all expected branches/tags, zero repository hooks and zero Actions secrets were verified. Credentials remained private. Whole-history Gitleaks verification passed after reviewing only the documented integrity-checksum false positive; no credential rule was disabled. Ignore rules exclude private configuration, records, databases and deployment/recovery archives. Neither GitHub billing nor account-wide quotas were changed.

The existing historical `main` CI run failed at `npm run check` with formatting issues in 74 existing files. Checkout, PHP/Node setup and application setup succeeded; this does not establish a passing application regression suite. No unrelated formatting was applied to disguise the failure. See https://github.com/princetova/keystone-school-platform/actions/runs/50673833941 and external `ci-failure-excerpt.txt`. No new Laravel/TypeScript/build pass is claimed for this Git-only assignment; earlier implementation checks remain historical evidence.

All three original worktrees retain their original HEADs, status and uncommitted-diff hashes. Paused 17-file public loading edits, unfinished authentication refurbishment, separate theory-selection edits and unrelated untracked packages remain local and excluded. Release 0.2 and loading-policy work remain paused. The live website, production database, email, DNS and certificates are unchanged. Deployment remains manual. Continue future GitHub-bound work from the compatible `development` history; do not merge incompatible original pre-LFS branches without consulting the mapping. No further application task was started.

The earlier partial-publication sections below are historical checkpoints, superseded by this completion record and its final external receipts.

## Historical partial publication checkpoint — superseded

Private repository exists and development contains the verified 102-commit checkpoint c85330f6f3ee6db8c8adc0c6b9555f58f2b4ec18. GitHub API verified all 102 IDs and private/default-branch settings. The full current release, production ref and release tags are not yet published. All three local large-video transfer methods failed without a successful LFS receipt; native curl ended with exit 56 after HTTP 100 and about 60.8 MB sent. Automatic approval review rejected a proposed manual-only GitHub media-transfer job because its repository-write permission had not been explicitly authorized. That workflow was not published and its proposal ref is excluded. Await the owner's explicit additional approval; do not bypass the rejection. The live website and all original worktrees remain unchanged. Detailed evidence and the reviewable proposed YAML are in the external github-push-preparation folder.


## Private GitHub setup

Owner authorized repository creation and publication at https://github.com/princetova/keystone-school-platform. Read GITHUB_REPOSITORY_SETUP_RESULT.md and docs/github/HISTORY_COMMIT_MAP.csv. All 114 committed revisions are retained in a separate LFS-compatible publishing history. Original deployed bb1c9842a4a01fb01c4131f72961f8864837cd0a maps to production b538a2e428aa33ebe242bc534b6676adab2eacd3. No application implementation or production change is introduced by that ID conversion. Original local refs, unreviewed authentication work, paused image/video loading edits and theory-selection work remain preserved. development is for reviewed integration; production reflects the deployed application. Deployment stays manual. Final remote verification is recorded in the setup result.


## SS3 JAMB announcement LIVE - 17 December 2026

Deployed implementation **bb1c9842a4a01fb01c4131f72961f8864837cd0a**, branch codex/public-polish-performance. Live: https://keystonebritish.org/news#ss3-jamb-preparation. Read SS3_JAMB_NEWS_RESULT.md. Real keyboard activation opened the separate HTTPS JAMB website in a new tab and rendered its Keystone programme/account interface. No student account or external examination workflow was tested or changed.

339 Pest tests / 3388 assertions; TypeScript, scoped lint/format and production build passed. Local 1440/768/390 and live 1440/390 checks found no horizontal overflow. 20/20 live route/access checks passed. All 226 deployed files matched; real main JS and News JS/CSS GET hashes matched. Recovery /home/keysdhsd/keystone-news-jamb-recovery-20261217T212319Z, rollback-check passed for 151 saved files. Production remains 46 migrations / 4 enquiries, private .env unchanged, zero deployment database writes. Existing media, enquiry/mail flow and private-service restrictions remain intact. Final documentation HEAD is separate from deployed code and recorded in release03-jamb-deployment/LIVE_CHECKPOINT.json. No push; await owner direction. Earlier local/pending entries below are historical.


## SS3 JAMB announcement - local integration

Owner requested the separate JAMB preparatory website in News & Events. Read SS3_JAMB_NEWS_RESULT.md. Only the NewsEventsIndex.vue announcement and its namespaced CSS change; existing public stories, media, authentication, private CBT and admissions flow remain intact. HTTPS destination rendered with Keystone branding and account access, without creating accounts or testing the external examination engine. TypeScript, scoped lint/format and 339 Pest tests / 3388 assertions passed. Responsive/build/live acceptance is recorded in the result report when completed; do not infer deployment from this local entry. No push.


## Public refinement LIVE - verified 17 December 2026

Deployed application **24287c6a05084e7806b449730c0f89f9d9075d5a**, branch **codex/public-polish-performance**. Read PUBLIC_REFINEMENT_PERFORMANCE_RESULT.md and KSP-048. The School's 07/08 sections are removed, dedicated Admissions/Alumni retained, blue surfaces refined, and 11 lossless images are 46.27 percent smaller. The School renders at 8017px height at 1440px, versus 10879px before. Original photos/videos, enquiry/email/WhatsApp, authentication and release restrictions are preserved. Immutable caching applies only to versioned static build files; enquiry responses remain private/no-store.

Live acceptance: 251 deployed file hashes; 20 routes; 255 asset/cache/video checks; critical JS/CSS GET bodies; live School desktop/mobile/keyboard and Academics/Admissions mobile rendering. Student Life rendered after a delayed browser navigation. All seven pages were verified locally at 1440/768/390. Whole-page speed percentage is not claimed: external connection timing varied and a DNS retry was needed. Hosting-side diagnostic returned the page first byte in about 31ms; image-byte savings and caching are independently verified.

Production remains 46 migrations / 4 enquiries; .env hash unchanged; no database writes, migrations, new accounts, DNS/email/certificate or backend/auth changes. Recovery **/home/keysdhsd/keystone-public-refinement-recovery-20261217T204347Z**, rollback-check passed for 153 saved files, no rollback executed. The 16.75MB package and checksum are in release02-deployment; the original 990MB archive was not rebuilt/uploaded. Local checks: 339 Pest tests / 3388 assertions, PHPStan 0, TypeScript/build/scoped lint+format passed; full frontend check has 82 unchanged-file formatting issues. Final documentation HEAD differs from deployed code and is recorded in the external deployment checkpoint. No push. Await the owner's next task; do not broaden scope.

Earlier local-pending entries below are historical.


## Owner public refinement - locally verified, live install next

Branch **codex/public-polish-performance**, inspected HEAD **c59784d0eb15a2c6920ae63f099a2e95396fe6e4**; live application baseline **68aeacac89705a52c53f055cbfe8cd843392aec2**. Read KSP-048 and PUBLIC_REFINEMENT_PERFORMANCE_RESULT.md. The School's duplicate 07/08 sections are removed, dedicated pages retained, selected blue surfaces refined, and 11 lossless image copies save 13.38 MB (46.27 percent). Original media and video remain unchanged. Public static caching is scoped to hashed build files; private enquiry responses remain no-store. No database/authentication/portal change or push.

Checks: 339 Pest tests / 3388 assertions; PHPStan zero errors; TypeScript, build and scoped lint/format passed. Full frontend check has 82 unchanged-file formatting issues, explicitly recorded. Local enquiry regression 11/11 passed; all seven pages inspected at desktop/tablet/mobile widths without horizontal overflow. Live deployment is not yet established by this checkpoint. Continue the authorized backed-up frontend/static delta installation and actual live verification; preserve production enquiry records and Release 0.1 mail/WhatsApp functionality. No migration or new credential/account is needed.


## Release 0.1 LIVE - verified 17 December 2026

Read `RELEASE_01_LIVE_DEPLOYMENT_RESULT.md` first. Deployed implementation **68aeacac89705a52c53f055cbfe8cd843392aec2**, branch **codex/release01-admissions**, private app `/home/keysdhsd/keystone-preview`, live enquiry https://keystonebritish.org/admissions/enquiry. The final documentation checkpoint is separate from the deployed application commit. No push. Source/build hash verification: 289 files, zero mismatches; additive migrations passed on production MySQL, 44 -> 46. The partial-DDL/index correction preserved the foreign key without resetting data.

Live flow: encrypted saved enquiry/reference, independent real sendmail email to Keystone Gmail, automatic full Line 1 draft and separate Line 2 draft; parents press Send separately. No Meta API prerequisite or delivery claim. Three labelled synthetic enquiries remain, three email outboxes accepted, six WhatsApp rows manual_required, zero production users. Google's recipient server accepted all enquiry emails; inbox placement and WhatsApp handset receipt were not inspected. Staff onboarding awaits an identified authorized recipient; never invent an account or bypass verification.

Final local checks: 339 Pest tests / 3388 assertions; PHPStan zero errors; Pint, TypeScript, frontend lint/format, production build and four Node tests passed. Live checks: 20 routes, 10 handoff assertions, seven rejection checks and 434 media/build URLs passed. Desktop/tablet/mobile enquiry and keyboard navigation/copy/back/refresh verified. Approved public appearance/media remain intact; unreleased portals/registration/CBT remain closed. Hosting no-referrer privacy adaptation and deployed release header are recorded in RELEASE_01_HOSTING_HEADERS.patch.

Private verified recovery `/home/keysdhsd/keystone-release01-recovery-20261217T155411Z`; guarded rollback --check passed (169 saved files), no rollback executed. Preserve captured enquiries/additive tables on code rollback. WordPress recovery `/home/keysdhsd/keystone-release0-recovery-20261216T214616Z` remains intact. DNS, email routing, certificates, canonical uncommitted Sprint 01 work and other branches were not changed. Do not regenerate or re-upload the 990 MB archive. Next task requires the owner's direction; no portal release follows automatically.

Earlier entries below are historical checkpoints, including now-superseded hosting-access and Meta prerequisites.


## Current contact decision — saved enquiry/email plus click-to-chat (2026-12-17)

Read `RELEASE_01_CLICK_TO_CHAT_CONTRACT.md` and `RELEASE_01_CLICK_TO_CHAT_RESULT.md` first. KSP-047 explicitly supersedes the previous automatic API/no-redirect requirement. The owner chose the WilliamsLarry-style journey after the Meta test account failed with webhook **131031 / Business Account locked** and the support screen said business verification was required. There is no successful Meta test delivery. Do not continue Meta onboarding as a release prerequisite or delete its account.

Inspected baseline **9283e3eba106a707987ae43e4cf10a267cfdaf37** on `codex/release01-admissions` in `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\release00-public`. The current scoped checkpoint contains this entry; its exact immutable hash is recorded after commit in the external deployment manifest/delivery reply. Canonical main/Sprint 01/theory work, normal database, approved public appearance, media, authentication and other portals are preserved. No push.

Current behavior: save/encrypt enquiry and reference; durable independent email to Keystone Gmail; session-bound receipt opens Line 1's full WhatsApp draft and offers Line 2 separately. The parent presses Send. WhatsApp metadata is `manual_required`, not provider accepted/delivered. A reference-only sessionStorage marker and server flag prevent refresh/back loops. Private receipt data is the parent's own draft; it has no public lookup, private/no-store/noindex headers and encrypted Inertia history. Fixed-recipient read redirects load only the current session's record and ignore supplied recipient/reference overrides. API mode is gated off even with legacy tokens. Email failure retains the saved draft and receipt.

No new migration/package is needed for this refinement; preserve the two earlier additive Release 0.1 migrations and records. The owner restored private cPanel access on 17 December. Read-only preflight confirms PHP 8.5.13, production database keysdhsd_ksp0_prod, 44 migrations, zero users, no enquiry table and the existing log mailer. Deployment and real email/phone delivery are not yet verified. Proceed with the already-authorized reversible installation after mail checks and backups. Do not claim email works from the array test transport, nor phone receipt from opening a draft. Actual WhatsApp phone Send/receipt remains an owner acceptance step. Never reuse WilliamsLarry mail credentials or send school enquiries to its email address.

## Automatic full-detail WhatsApp refinement — 2026-12-17

Inspected baseline: **ae9a6ccf43f96e57ede51567ec7380c058b87021**, branch `codex/release01-admissions`, same isolated release worktree. The owner now explicitly requires full enquiry details sent automatically to both school WhatsApp numbers on submission, without opening WhatsApp. This supersedes reference-only alerts. Per-recipient numbered parts, an additive part-metadata migration, deferred provider execution, explicit privacy notice and staff part states are implemented locally. Long enquiries are not truncated; retries skip accepted parts. The new configuration key is **WHATSAPP_ENQUIRY_DETAILS_TEMPLATE**; never silently reuse the old one-variable template.

The owner answered **“No — help me set it up”** for Meta Cloud API account/token availability. Read `RELEASE_01_WHATSAPP_SETUP.md` and `docs/whatsapp/admission-enquiry-details.template.json`. Next account step: owner private Meta sign-in/developer registration, then test sender/verified recipients, a distinct school-controlled production sender, approved template and private production credentials. No Meta account, token, paid service, migration or real WhatsApp transmission has been created on the owner's behalf. cPanel login remains pending. Preserve private configuration and all live records; actual receipt on both phones must be verified before declaring automatic sending working. Existing `ae9a6cc` and its old package do not include this refinement until a new scoped checkpoint/package is created; consult the latest external release manifest.

## Release 0.1 local implementation checkpoint — 2026-12-17

Read `RELEASE_01_ADMISSIONS_RESULT.md`, `RELEASE_01_ADMISSIONS_CONTRACT.md` and `RELEASE_01_DEPLOYMENT.md` first. The active release worktree is `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\release00-public` on **codex/release01-admissions** (the directory name is historical). Inspected/fork base HEAD: **bb8541bc29ee8e33903c21b10975a6d4df366bd7**. The verified Release 0.1 implementation is the scoped commit containing this entry, titled `feat(admissions): implement Release 0.1 enquiry management`; its exact immutable hash is recorded after commit in the external deployment package's `release-manifest.json` and the delivery reply. Do not confuse the original Release 0 branch with this new increment, or a prepared package with an actual deployment.

Canonical `C:\Users\HP\Herd\keystone-school-platform` remains on `main` at **5fd27f3** with unrelated uncommitted Sprint 01 and user assets preserved. Existing installed dependencies were reused without installation or version changes; its application source/database were not modified. Do not merge the theory-selection branch or disturb existing CBT test servers.

New functionality: public `/admissions/enquiry`, session-bound reference receipt, encrypted enquiry contacts, durable notification outbox, narrow verified-staff `/admin/admission-enquiries` register/status/audit, existing Fortify password/passkey/MFA boundaries, console-only staff invitation and bounded delivery retry. No default production staff account or known password is issued. Actual Gmail/WhatsApp receipt is not established by array-mail/HTTP stand-ins. Approved public layouts/media/motion remain intact; only admissions-related actions/copy and an editorial enquiry destination are corrected. The exact thirteen-file hosted MySQL identifier patch is reconciled in source; the new additive migration was applied only to synthetic SQLite.

**Deployment blocker:** cPanel currently shows Login; private owner sign-in is pending. No Release 0.1 hosting, production database, DNS/email/certificate or WordPress changes have been made. Last verified live implementation remains Release 0 (`bb8541b` plus documented identifier patch). Do not claim Release 0.1 is live or email works until actual server/recipient evidence is obtained.

Local isolated QA: `http://127.0.0.1:8181/admissions/enquiry`; runtime `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\release01-qa`, evidence in sibling `release01-evidence`, private synthetic credentials outside Git. The normal database is not used. Resume authorized reversible deployment when hosting access returns, preserving private APP_KEY, existing records, old build assets and WordPress recovery copies. Configure and test real mail; leave automatic WhatsApp disabled if unavailable. Record exact deployed commit, recovery path and actual verification. Do not push remotely.

## Live Release 0 handoff — 2026-12-17

**Live:** https://keystonebritish.org/. **Approved source:** `codex/release00-public` at **bb8541bc29ee8e33903c21b10975a6d4df366bd7**. No Git commit/push/merge was made by deployment; these continuity documents are uncommitted. Canonical development and the theory-selection worktree were preserved.

Read `docs/RELEASE_00_LIVE_DEPLOYMENT_RESULT.md` before operating the server. The existing extracted `/home/keysdhsd/keystone-preview` now holds the private production Laravel application; `/home/keysdhsd/public_html` contains only its public files. Do not rerun the staging extractor/initial installer or overwrite the private `.env`. Production uses PHP 8.5.13 and a new isolated database, `keysdhsd_ksp0_prod`, with no school/test accounts or records. Credentials are server-only. Public-only remains true, noindex false, debug false and SSR false.

**Hosted deviation:** 17 automatically generated MySQL identifiers exceeded 64 characters. Only their explicit names were shortened in 13 existing migrations. Exact patch SHA-256: `9d0feef15388c070a9273120a6e9a2bb02b04f1aba2ed0aa544d356a6f24b6fe`. Local/server copies match. The local source branch's application code remains unchanged; separately review/checkpoint this patch before a future release. An initial failed empty database was preserved and a new empty schema used without bypassing Laravel's production destructive-command safeguard.

**Verified:** 44 migrations / 0 pending; production preflight/caches; seven public 200 routes; private 503 boundary; 211 media, 214 build assets, 21 MP4 range/seek checks; 18 distinct actual browser video playbacks; desktop/mobile page checks and mobile Escape/menu/FAQ interactions; 13 external HTTP/Inertia checks. No new application errors appeared in the final post-cutover log inspection. Earlier package Pest/PHPStan/TypeScript/build results are identified separately in the report, not represented as production test execution.

**Recovery:** `/home/keysdhsd/keystone-release0-recovery-20261216T214616Z` contains `wordpress-live-root`, `wordpress-files`, fresh verified `wordpress-database.sql.gz`, host/config snapshots, the patch/verification evidence and `ROLLBACK_TO_WORDPRESS.py`. The original WordPress database remains untouched. The report gives the guarded rollback command; it was not executed as a live drill because critical cutover checks passed. DNS, email, certificates and domain document-root paths were not changed.

**Local evidence:** `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\release00-live-evidence`. Public appearance, photos, videos and original interactions are preserved. The owner may inspect the live website. No additional feature, private-portal opening, mail rollout, source push or deployment is authorized by this handoff. Historical entries below retain their original context.


Handoff prepared: 2026-12-17

Current deployment source branch: `codex/release00-public` (base HEAD `bb8541bc29ee8e33903c21b10975a6d4df366bd7`; documentation updates uncommitted).

## Current — Phase 03H.4 submission incident, 2026-12-16

Two confirmed defects were corrected without merging the theory-selection worktree or touching port 8144: (1) Vue reactive answer/stroke objects could not be cloned into IndexedDB, leaving autosave unacknowledged and preventing the submission request; (2) the desktop CBT viewport subtracted only its header height, ignoring recovery/hybrid banners, and clipped the Submit button at laptop/short-window sizes. `useOfflineExam.ts` now snapshots plain answer data before the transaction; CBT CSS uses a flex column and a remaining-height scroll panel. The existing submit endpoint, deadline, receipt, idempotency, paper-theory workflow, authentication and approved public source are unchanged.

Owner attempt 1 was observed in progress, with no answer rows or receipt, starting 2026-12-16 01:14:48 UTC and due 01:59:48 UTC (**02:59:48 Africa/Lagos**). The actual schedule is **45 minutes**, despite the reported 60. No timer, answer, enrollment, schedule or original attempt record was altered to force success. The owner closed Chrome; instructions are to reopen the same `/student/examinations/attempts/1`, re-enter unsynchronized choices, wait for server synchronization, then use Submit examination / Confirm final submission. The server timer continues while the browser is closed; normal deadline finalization remains authoritative.

Read `docs/PHASE_03H4_SUBMISSION_INCIDENT_RESULT.md`. Final isolated port-8154 browser verification saved three objective answers, no digital theory answer, and received **`7eeb4be1-6207-4c4c-b477-46fca55c5531`**; repeated submission returned the same receipt. This is a diagnostic-copy receipt, not the owner's original receipt. Four viewport/keyboard cases passed. Main baseline Pest **261 tests / 2,756 assertions** and focused **18 / 166 assertions** passed; TypeScript, production build (3,825 modules), scoped formatting/lint and diff checks passed. No push, deployment, merge or commit. Existing uncommitted documentation/assets remain preserved.

## Current — owner-approved checkpoint and Phase 03H.4 testing preparation

Repository HEAD and latest verified implementation checkpoint: **`9a003ba38872228aaec742fb8075f9a18acdb3c8`** (`feat(public): checkpoint owner-approved Phase 01W restoration`). Pre-checkpoint HEAD inspected: `45017f0a977ef083fe7eaaabbb8ad996c08ad654`. The local commit contains 59 scoped restoration/media/documentation files; no push/deployment. Tracked files and index were clean immediately after committing; 23 unrelated untracked items were preserved. Two approved original videos exceed 100 MB; remote media handling requires review before any future push.

Phase 03H.4 preparation is ready at **http://127.0.0.1:8134/login**, running the same application against an external synthetic database, storage/cache and distinct session cookie. Runtime folder: `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\phase03h4-hybrid-cbt`. Owner instructions: `OWNER_TESTING_GUIDE.md`; private credentials: `private\ACCOUNT_ACCESS.txt`; sample: `Sample_Hybrid_English_Examination.docx`. Start/stop scripts are in that folder. Server is left running; restart preserves attempts/deadlines. The ready-made paper closes 2026-12-22 at 18:06 Africa/Lagos.

Verification this assignment: full Pest **261 passed / 2,756 assertions**, TypeScript passed, build **3,825 modules**, staged diff check passed; **64** genuine Fortify/CSRF/role/asset/eligibility HTTP checks and **12** isolated environment/policy checks passed. Sample parser: 4 questions, no errors/warnings. All 45 existing migrations applied only to the new synthetic SQLite file. The normal database hash matched its baseline through isolated setup/checks, but the final hash changed after a normal port-8123 `/login` readiness request (the normal app uses database-backed sessions). See the preparation report: byte-for-byte normal-database preservation cannot be claimed. No normal migrations, seeding or school-record writes were performed. Both login pages returned 200; do not repeat normal-server checks that create sessions.

Read `docs/PHASE_03H4_HANDS_ON_HYBRID_CBT_PREPARATION_RESULT.md` for the capability audit and limits. Attendance infrastructure/coverage is unverified and enforcement remains off. Question reports reach submitted teacher scripts, but no resolution workflow or separate teacher notification was found; unresolved reports block result readiness. Keep reporting tests separate from the clean publication run. DOCX visual rendering is unavailable because LibreOffice is absent; actual parser verification passed. No owner examination attempt/results have been prefilled or browser workflow accepted.

The three preparation/continuity documents are intentionally uncommitted after the public checkpoint. No application, route, authentication, schema, dependency or approved public frontend changes were made during test preparation. Normal database session-write caveat is recorded above. Next approved action: owner hands-on testing, then report observations. Do not add features, resolve report-handling gaps, alter public appearance, push or deploy without a new authorized task.

## Owner-approved public website checkpoint — 2026-12-15

The owner has personally accepted the restored seven-page Phase 01W public website. Its current appearance is now protected by KSP-041. Historical pending-review statements below describe earlier milestones and are superseded by this acceptance. A scoped local checkpoint is authorized; no push/deployment. Preserve unrelated untracked assets/packages. Next authorized task: Phase 03H.4 preparation of an isolated synthetic hybrid CBT environment, with normal database and public website untouched. Do not claim the owner's complete browser examination workflow passed before their manual session.

## Historical — Phase 01W exact-source reintegration, before owner acceptance

Use `docs/PHASE_01W_EXACT_SOURCE_REINTEGRATION_RESULT.md` as the current public-page implementation report. The authority is the exact archive in `C:\Users\HP\Music`, SHA-256 `6D65CC02C3E42A92750DBBDF56EC94F9B3B41483946C8D980686BCD197261388`. Academics, Student Life, Admissions, Chronicle and Alumni now use its original main-page markup/styles/interactions in Vue. The prior invented Academics panel was removed. Shared public layout, existing applicant links and server-published listing/filter/detail functionality remain connected.

The earlier video-unavailable assessment was incomplete. Matching supplied supplemental videos existed locally and are now connected: 18 referenced players verified, including all 11 Student Life videos and both full presentation parts. Original embedded Chronicle image/video bytes were preserved as hash-named media. The wrapper overflow integration issue that prevented the admissions wheel from staying visible during scroll was corrected and visually verified.

Verification: Pest **261 / 2,756 assertions**, TypeScript passed, production build **3,825 modules**, scoped format/lint passed, `git diff --check` passed. Five-page 1440/768/390 captures and playback/interaction evidence are in `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\exact-restoration-review`. Original/current comparisons put the source on the left, Laravel on the right. These are review evidence; owner visual acceptance remains pending.

HEAD inspected/latest local checkpoint remains `45017f0` on `main`; all reintegration changes/media are uncommitted. Preserve unrelated user assets and previous changes. No backend/authentication/database/portal/CBT changes, remote push or deployment occurred. Next action: owner review of the integrated public pages. Historical entries below must not be read as current visual approval.

## Phase 01W-F3 — Academics restoration (local, awaiting owner review)

`/academics` now follows the approved Phase 01W reference composition: hero, approach statement, learning pathways, learning-in-action poster fallback, disciplines rail, learning-life panel and closing transition. Pathway selection, subject arrows, reduced motion, responsive layout and keyboard focus are wired in Vue/Inertia. The shared manifesto ticker now uses a duplicated 36-second linear track with a slight diagonal rotation, matching the verified WilliamsLarry pattern. No backend, authentication, portal, CBT or database code changed.

Evidence: `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\phase01w-f3-academics-review`.

Verification: TypeScript passed; production build **3,813 modules** with Herd PHP 8.5; Academics browser QA passed; no horizontal overflow at desktop/tablet/mobile; `git diff --check` passed. Owner acceptance is **pending**. No commit, push or deployment was made.

Next action: owner visual review of the Academics captures. Do not begin Student Life until this review is accepted.

## Phase 01W-F2 — The School visual restoration (local, awaiting owner review)

The School route now composes the approved Phase 01W long-form experience: original hero/manifesto, Our School philosophy canvas, vision/mission, leadership, Academics subject explorer, Digital Learning reader, Student Life, Admissions and Alumni previews. After owner review, the manifesto strip was tightened and given a subtle diagonal self-drift with a reduced-motion fallback. `resources/js/pages/public/TheSchool.vue`, `resources/css/keystone-the-school.css`, `resources/css/keystone-public.css` and the existing homepage reveal composable are the only application areas changed for F2. Shared navigation, Discovery, authentication, portals, CBT, routes and database structures were preserved.

Evidence: `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\phase01w-f2-the-school-review` (full-page and section side-by-side captures at 1440×900, 768×1024 and 390×844, plus browser interaction QA).

Verification: direct Pest **261 tests / 2,756 assertions**, PHPStan **0**, TypeScript passed, production build **3,812 modules**, scoped Pint passed, `git diff --check` passed, no responsive horizontal overflow. The build retains the existing optional `fontaine` and admissions media-resolution notices. Owner acceptance is **pending**; no F2 commit, push or deployment was made.

Approved F1 Discovery checkpoint: `45017f0` (`feat(public): checkpoint approved Discovery restoration`). Next action: owner visual review of The School evidence; do not begin Academics as a separate page milestone until acceptance.

## Phase 01W-F1 — Discovery visual restoration (local, awaiting owner review)

On 2026-12-15, the existing Discovery experience at `/` received a root-scoped CSS correction restoring the supplied Phase 01W inset frosted navigation capsule, reference spacing and navy portal action. `resources/js/components/public/DiscoveryExperience.vue`, its motion module, shared navigation component, Laravel routes, authentication, portals, CBT and all non-Discovery public pages were preserved. The later-approved closing campus panorama was deliberately not replaced.

Evidence: `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\phase01w-f1-discovery-review-20261215`.

Verification: direct Pest **261 tests / 2,756 assertions**, PHPStan **0**, TypeScript passed, production build **3,811 modules**, `git diff --check` passed, and `/`, `/login`, `/the-school`, `/academics`, `/school-life`, `/admissions`, `/news`, `/alumni` returned 200 locally. The repository composer wrapper still encounters preserved untracked Phase 01N Pint findings. No commit, push or deployment was made. Next approved task: owner review of the Discovery captures, including the closing-panel media difference.

## Phase 01W-R — public website restoration checkpoint

The approved Phase 01W public website has been restored locally in the actual Laravel application. Shared navigation, The School, Academics, Student Life, Admissions, News & Events and Alumni now follow the approved reference compositions while retaining existing CMS publishing, applicant authentication, portal routes and CBT functionality. No backend schema, authentication boundary or unrelated untracked package was changed.

Working-tree implementation files: `resources/js/components/public/PublicHeader.vue`, `resources/js/components/public/PublicFooter.vue`, `resources/js/pages/public/{TheSchool,Academics,SchoolLifeIndex,Admissions,NewsEventsIndex,Alumni}.vue`, `resources/css/keystone-phase01w.css` and `resources/css/keystone-newsroom.css`. Result report: `docs/PHASE_01WR_PUBLIC_SITE_RESTORATION_RESULT.md`.

Verification: feature tests **260 / 2,755 assertions**; unit **1 / 1**; PHPStan 0; TypeScript passed; production build passed with Herd PHP 8.5 (3,811 modules); scoped Pint and `git diff --check` passed. `composer test` remains unsuitable because its repository-wide Pint stage scans preserved untracked Phase 01N package files; `npm run check` hit a Vite temp-file `EPERM`. Headless Chrome captures exist for all seven public routes at 1440×900 and Discovery at 768×1024 / 390×844 under `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\verification`.

Repository HEAD inspected before restoration: `8834495` (`docs(cbt): record hybrid implementation checkpoint`). Local restoration commits: `264fa3e` (`feat(public): restore approved phase 01w website`), `af9451e` (`fix(public): keep missing chronicle media truthful`) and `9b4f879` (`fix(public): loop student life photo reel`). The current branch is `main`; do not push or deploy. Preserve all untracked user assets/packages. Next approved task: visual side-by-side acceptance of the seven restored public pages, then any separately approved media or fidelity corrections.

## Phase 03H.3 Hybrid CBT — current checkpoint

Phase 03H.3 is implemented locally on `main`. Examination drafts now carry an explicit `digital` or `hybrid` response mode; approval snapshots and attempts pin that mode. Hybrid students submit objective answers online while authorized teachers manage the approved paper-theory workflow (print master without keys, receive/status, draft marks, missing/exception state and finalization). Existing digital typed/handwritten theory and offline CBT remain supported. Hybrid result readiness is blocked until paper theory is finalized, after which the existing result moderation/publication path combines both components.

Latest verified implementation commit: `52f6e45` (`feat(cbt): add hybrid paper theory workflow`) on `main`. Only the Phase 03H.3 application, test and documentation files listed in `docs/PHASE_03H3_HYBRID_CBT_RESULT.md` were committed; preserved untracked assets, ZIPs, preview packages and unrelated files remain unstaged.

Verification: focused hybrid/regression **20 tests / 260 assertions**; complete Laravel suite **261 tests / 2,756 assertions**; PHPStan **0 errors**; TypeScript passed; production build passed with Herd PHP 8.5 (**3,811 modules**); scoped Pint passed; `git diff --check` passed. `composer test` remains unsuitable as a single acceptance command in this environment because its parallel Pint child process fails with `proc_open(): CreateProcess failed: Access is denied`; direct Pest and scoped Pint checks pass. No new authenticated multi-viewport browser capture was claimed without an approved seeded CBT fixture.

Result report: `docs/PHASE_03H3_HYBRID_CBT_RESULT.md`.

Next approved task: review the hybrid teacher paper workflow and student objective-only experience with approved seeded accounts at desktop/tablet/mobile widths, then approve paper-script custody/retention and any later grade/appeal policy. Do not redesign the homepage or remove digital theory.

## Phase 03H.2 Final Visual Acceptance & Applicant Journey — previous checkpoint

Phase 03H.2 is verified locally on `main` with real browser evidence. Seven public destinations were rendered at 1440/768/390 widths, and an isolated fictional applicant completed registration review, account creation, disposable email verification, login, protected admissions account/interest access and logout. Public and applicant screenshots are in `docs/screenshots/phase03h2/`. One confirmed narrow-mobile hero heading clipping issue was fixed in `resources/css/keystone-phase01w.css`.

Verification: complete Laravel suite **259 tests / 2,704 assertions**; PHPStan **0 errors**; TypeScript passed; production build **3,808 modules**; `git diff --check` passed. `npm run check` remains blocked by the preserved untracked Phase 01L4 malformed `</br>` preview; Pint reports the preserved untracked Phase 01N/package and existing `routes/web.php` import-order findings. No authentication, backend, homepage architecture or user asset package was changed. No push or deployment occurred.

Result report: `docs/PHASE_03H2_VISUAL_ACCEPTANCE_RESULT.md`.

Next approved task: review the captured evidence and, if accepted, separately approve any further visual polish or a maintained browser-harness/recovery-journey milestone.

## Phase 03H.1 Authenticated End-to-End Portal Verification — previous checkpoint

Phase 03H.1 was verified locally using an explicitly authorized disposable SQLite/browser protocol. Synthetic Student, linked/unlinked Parent, assigned/unassigned Teacher, Administrator and Finance identities were exercised against the real Laravel routes. Student, Parent, Staff/Teacher, Administrative and Finance authorization boundaries behaved as expected; applicant browser capture remains outstanding because the in-app browser session became unavailable before that journey.

Evidence was collected at the available in-app browser viewport of approximately 319 CSS px with no measured horizontal overflow on visited successful pages. Existing stored 1440/768/390 responsive evidence was reviewed, but fresh desktop/tablet captures, console-log capture and keyboard traversal were not claimed because no controllable viewport/CDP capability was exposed.

Verification: complete Laravel suite **259 tests / 2,704 assertions**; PHPStan **0 errors**; TypeScript passed; production build passed with Herd PHP 8.5 (**3,808 modules**); `git diff --check` passed. `npm run check` remains blocked by the preserved untracked Phase 01L4 preview malformed `</br>` tag. Pint reports pre-existing findings in the preserved untracked Phase 01N package and existing `routes/web.php` import ordering.

The temporary QA database, seed script, credential manifest, server and `.env.testing` were removed. No application code, homepage, migration, authentication boundary or pre-existing untracked package was changed. No commit, push or deployment was performed.

Result report: `docs/PHASE_03H1_AUTHENTICATED_BROWSER_QA_RESULT.md`.

Next approved task: run the same synthetic journeys through a maintained Playwright/CDP harness with explicit 1440/768/390 viewport control, screenshots, console logs, keyboard traversal and the applicant journey before closing authenticated browser QA.

## Phase 03G.6 Unified Portal QA — current checkpoint

The Phase 03G.6 readiness pass is complete locally at HEAD `7be12ac` on `main`. No application code, homepage design, authentication boundary or existing untracked asset/package was changed. Public route/media smoke checks passed and protected portal entry points redirect unauthenticated visitors to `/login`.

Verification: targeted public/portal regression **196 tests / 2,362 assertions**; complete Laravel suite **259 / 2,704**; PHPStan **0 errors**; TypeScript passed; production build passed with Herd PHP 8.5 (3,808 modules); migrations applied through batch 27. Existing responsive browser evidence was reviewed for 1440/768/390 widths, no overflow, crest loading, reduced motion and keyboard menu behavior. A new privileged browser run was not claimed because no approved browser harness or synthetic credential protocol exists.

Known non-blocking checks: `npm run check` is blocked by the preserved untracked Phase 01L4 preview malformed `</br>` tag; Pint reports pre-existing findings in the untracked Phase 01N package and an existing `routes/web.php` import-order finding. The production build repeats the known optional `fontaine` notice and runtime resolution notice for an existing, readable public media path.

Result report: `docs/PHASE_03G6_UNIFIED_QA_RESULT.md`.

Next approved task: approve a safe synthetic browser-fixture protocol and capture current Student, Parent, Staff and Administrative operational views at 1440/768/390. Separately approve CBT pilot hardware/network criteria and finance policy before changing application behavior. No push or deployment is authorized.

## Phase 03G.5 Staff & Administrative Operations — current checkpoint

Implementation is present in the actual Laravel application on `main`. The existing Staff workspace now exposes teacher-scoped work queues and published timetable-period counts. The existing Administrative workspace now exposes capability-scoped pending actions while preserving existing authorized module routes. Finance adds duplicate-reference protection, separation-of-duties checks and auditable idempotent reversal operations using the already-applied Phase 03G.4 schema.

Verification: focused portal/finance tests **15/137**; complete Laravel suite **259/2,704**; PHPStan **0 errors**; TypeScript passed; production build passed with Herd PHP 8.5 (3,808 modules); scoped Pint passed. Browser QA is not claimed without approved isolated staff/admin/finance accounts. The previously reported Phase 01W media path exists and is readable; Vite still emits its known runtime CSS resolution notice, plus the optional `fontaine` notice.

Latest verified implementation commit: `9f084eb` (`feat(operations): refine staff admin workspaces`). No remote push or deployment is authorized for this milestone.

Result report: `docs/PHASE_03G5_PORTAL_OPERATIONS_RESULT.md`.

Next approved task: review the operational queues and finance reversals with approved synthetic accounts at desktop and mobile widths; separately approve any gateway, refund, reconciliation or production-fee policy.

## Phase 03G.4 School Fees & Financial Management — previous checkpoint

Implementation is present in the actual Laravel application. Migration `2026_12_12_000032_create_finance_tables.php` is applied locally as batch 27. The finance domain uses integer NGN minor units, immutable issued invoices, append-only ledger entries and audit events, explicit default-false finance capabilities, manual payment verification/posting and protected guardian-scoped parent statements/receipts. No payment gateway, card collection, bank transfer initiation or automatic reconciliation was introduced.

Routes: `/admin/finance`, `/parent/fees` and `/parent/fees/receipts/{feeReceipt}`. Pending, rejected and investigation payments do not reduce the official ledger balance; posting is idempotent and issues one receipt. Parent access is evaluated against the active non-revoked guardian link on every request.

Verification: focused finance tests 5/15; complete Laravel suite 255/2,682; PHPStan 0; TypeScript passed; production build passed with Herd PHP 8.5 (3,808 modules); scoped Pint passed. Browser QA remains unclaimed without approved seeded finance and parent accounts. The existing Phase 01W runtime media warning and optional `fontaine` build notice remain non-blocking.

Result report: `docs/PHASE_03G4_SCHOOL_FEES_RESULT.md`.

Outstanding: actual school fee rates, payment methods, approval matrix, reconciliation source, refund policy, retention policy and any future gateway provider require operational approval. No production payment transaction is enabled.

Next approved task: review the finance and parent-fees workflows with approved synthetic browser accounts, then separately approve any payment-gateway or refund/reconciliation design.

## Phase 03G.3 School Announcements & In-App Notifications — current checkpoint

Implementation is present in the actual Laravel application. Migration `2026_12_12_000031_create_announcement_notification_tables.php` is applied locally as batch 26. Private announcements are separate from public WebsiteContent and support audience-scoped visibility, teacher offering restrictions, explicit review/publication, scheduled server-enforced visibility, expiration, immutable snapshots, audit events and per-user reads. `/notifications` and portal unread indicators are connected to the existing student, parent and staff boundaries.

Verification: focused announcement tests 3/50; complete Laravel suite 250/2,667; PHPStan 0; TypeScript passed; production build passed with Herd PHP 8.5 (3,801 modules); scoped Pint passed. Browser QA remains unclaimed without approved seeded portal credentials. No remote push or deployment occurred.

Result report: `docs/PHASE_03G3_ANNOUNCEMENTS_RESULT.md`.

Next approved milestone: authenticated multi-width browser review of announcement authoring and notification centre, followed by any separately approved delivery/notification enhancements.

## Phase 03G.2 School Timetable Management — current checkpoint

Implementation is present in the actual Laravel application. Migration `2026_12_11_000030_create_timetable_management_tables.php` is applied locally as batch 25. The new `/admin/timetables` workflow supports configurable term blocks, versioned drafts, conflict validation, review and explicit publication. `/staff/timetable`, `/student/timetable` and the verified linked-child parent view expose only published authorized schedules. Examination scheduling and CBT remain separate.

Verification: focused timetable tests 2/18; complete Laravel suite 247/2,617; PHPStan 0; TypeScript passed; production build passed with Herd PHP 8.5 (3,792 modules); scoped Pint passed. The Composer wrapper's repository-wide Pint hook still scans unrelated untracked Phase 01N package files and is not used as a Phase 03G.2 pass claim. No authenticated browser QA was claimed without approved seeded accounts. No remote push or deployment occurred.

Outstanding: room assignment/conflicts require a separately approved facilities model; richer bulk timetable editing and visual QA with school accounts remain future work.

Result report: `docs/PHASE_03G2_TIMETABLE_MANAGEMENT_RESULT.md`.

## Phase 03G.1 Teacher Lesson Management & Student Learning Materials — current checkpoint

Implementation is present in the actual Laravel application in commits `f792e31` (`feat(lessons): add reviewed lesson learning workflow`) and `8b0de51` (`fix(lessons): preserve completed progress on reopen`). It adds `/staff/lessons` for active teacher scopes and explicit lesson review/publishing capabilities, with versioned lifecycle states, private resources, append-only events and `/student/lessons` for published lessons matching current verified enrollment. Existing assignments, Learning Hub, practice, quiz, CBT, authentication and homepage work are preserved.

Migration `2026_12_11_000029_create_lesson_management_tables.php` is applied locally as batch 29. Repository HEAD before implementation was `d2a35d9`; current branch is `main` at `541a93d` (documentation checkpoint), with application behavior at `8b0de51`.

Verification: targeted lesson tests 2/31; complete Laravel suite 245/2,599; PHPStan 0; TypeScript passed; scoped Pint passed; production build passed with Herd PHP 8.5. Repository-wide `npm run check` remains blocked by the preserved unrelated untracked Phase 01L4 preview invalid `</br>` tag. No authenticated browser QA is claimed without approved seeded staff/student credentials. No remote push or deployment occurred.

Result report: `docs/PHASE_03G1_LESSON_MANAGEMENT_RESULT.md`.

Next approved task: review the lesson workflow and visual reader with authorized school accounts, then separately approve richer authoring, review-queue, resource-rights/scanning and notification requirements.

## Phase 03B.10 Live Examination Monitoring Centre — current checkpoint

Application commits: `922070d` (`feat(examinations): add live monitoring centre`) and `06e8a54` (`fix(examinations): scope monitoring to eligible students`). Repository HEAD inspected before this documentation update: `06e8a54` on `main`. The implementation is present in the actual Laravel application. `/admin/examinations/monitoring` is protected by a verified administrative account plus the explicit examination-approval capability; the student attempt page uses the throttled heartbeat route `/student/examinations/attempts/{attempt}/heartbeat`.

The dashboard reuses scheduled examinations, eligibility, attempts, server timestamps, deadline finalization and problem reports. It shows server-derived upcoming/active/completed/attention groups, paginated student states, controlled polling and stale-data warnings without exposing question content, answer keys, answers or teacher scripts. It provides no force-submit, reset, reopen, time extension or answer-edit controls.

Verification: focused monitoring tests 3/46; complete Laravel suite 238/2,545 with one existing warning; PHPStan 0; scoped Pint passed; TypeScript passed; production build 3,773 modules. Repository-wide `npm run check` remains blocked by the unrelated untracked Phase 01L.4 preview malformed `</br>` tag. Authenticated multi-width browser capture remains a review follow-up because no approved seeded administrator credentials were supplied. No remote is configured, so nothing is pushed or deployed.

Result report: `docs/PHASE_03B10_EXAM_MONITORING_RESULT.md`.

Next approved task: review the monitoring centre with school operations and separately approve any problem-report resolution or exceptional examination-action workflow. Monitoring remains observation-only until then.

## Phase 03B.9 Examination Result Management — current checkpoint

Application commits: `96fc2f5` (`feat(results): add moderated examination result release`) and `8834d5e` (`fix(results): confirm sensitive release actions`). Implementation is present in the actual Laravel application. The existing CBT marking records now feed an immutable, versioned result snapshot boundary. `/admin/results` is protected by the existing administrative gate plus default-false review/approval/publication capabilities; `/student/results` exposes only published snapshots for the authenticated student; `/parent` exposes only published snapshots for active verified guardian links. No answer keys, submitted answers or teacher annotations are released.

Migration `2026_12_11_000027_create_examination_result_management_tables.php` is applied locally as batch 22. Result snapshots and moderation events are immutable/audited, publication is explicit and duplicate publication is rejected. Existing homepage, Fortify authentication, CBT and other portal workflows were preserved.

Verification: focused result tests 5/81; complete Laravel suite 235/2,499; PHPStan 0; TypeScript; scoped Pint; production build 3,770 modules. Repository-wide `npm run check` remains blocked before analysis by the preserved unrelated untracked Phase 01L4 preview's invalid `</br>` tag. Authenticated multi-width browser capture for the new views remains a visual-review follow-up because no approved seeded result/admin/guardian credentials are stored. No remote is configured, so nothing is pushed or deployed.

Result report: `docs/PHASE_03B9_RESULT_MANAGEMENT_RESULT.md`.

Next approved task: review the result centre visually with approved local accounts and separately approve a mark-correction/revision workflow before implementing replacement result versions or cohort-wide regrading.

## Phase 03B.8 Digital Theory Marking — current checkpoint

Application commit: `8f6d39f` (`feat(cbt): add digital theory marking workspace`).

Implementation is present in the actual Laravel application. The existing teacher script workspace now supports read-only typed and handwritten responses, separately stored red-pen annotations, comments, fractional/whole marks, draft saving, question finalization and the `awaiting_admin_review` boundary. Server-side policy checks still require a verified active teacher assigned to the exact academic offering. Student answers remain immutable and no result is released to students or parents.

Migration `2026_12_11_000026_create_examination_theory_marks_table.php` is applied locally as batch 21. The local browser harness now uses isolated SQLite fixtures and the real Fortify endpoint; `/staff`, `/admin` and `/teacher/examinations/scripts` passed at 1440/768/390 with no overflow or console errors, official crest loading, reduced-motion and mobile focus checks.

Verification: focused theory tests 2/36; complete Laravel suite 230/2,418 under Herd PHP 8.5; PHPStan 0; TypeScript; scoped Pint; production build 3,761 modules. Repository-wide `npm run check` remains blocked by the preserved unrelated untracked Phase 01L4 preview's invalid `</br>` tag. No remote is configured, so nothing is pushed or deployed.

Result report: `docs/PHASE_03B8_THEORY_MARKING_RESULT.md`.

Next approved task: specify administrative moderation, correction/audit rules and result-release policy. Do not implement result publication or unrestricted correction workflows yet.

## Phase 03B.7 Automatic Objective Marking — historical checkpoint

Application commit: `6981701` (`feat(cbt): add automatic objective marking`). The existing CBT finalization path now creates an idempotent, approved-version-pinned objective marking run and preserves the original submitted script. Verified active teachers can review only submitted scripts for their exact current teaching assignments at `/teacher/examinations/scripts`; students receive no marking data or answer keys. Migration `000025` is applied locally as batch 20.

Verification at that checkpoint: focused marking tests 5/63; CBT/approval/marking regression 26/229; complete Laravel suite 228/2,382; PHPStan 0; TypeScript; scoped Vite Plus; Pint; production build 3,761 modules; route, migration and HTTP checks passed. The browser limitation was resolved and is documented in the Phase 03B.8 result.

Result report: `docs/PHASE_03B7_AUTOMATIC_MARKING_RESULT.md`.

That checkpoint is superseded by the Phase 03B.8 theory-marking implementation above; result release remains deferred.

## Phase 03F.1 Unified Administrative Portal — current checkpoint

Application commit: `770ef63` (`feat(admin): add unified administrative portal`). Documentation checkpoint: `2805de4` (`docs(admin): record phase 03f1 verification`). The protected `/admin` route uses the explicit default-false `can_access_administrative_portal` capability and links only to existing capability-scoped management workflows. No remote is configured, so nothing is pushed or deployed.

Verification: focused admin/staff tests 6/100; complete Laravel suite 223/2,319; PHPStan 0; TypeScript; scoped Vite Plus; Pint; production build 3,756 modules; migration `000024` applied as batch 19; `/login` 200 and unauthenticated `/admin` 302 to `/login`. Authenticated browser QA was attempted with isolated temporary fixtures but stalled during login before screenshots/assertions; temporary data and processes were cleaned and this limitation is not presented as a pass.

Result report: `docs/PHASE_03F1_UNIFIED_ADMIN_PORTAL_RESULT.md`.

Next approved task at that historical checkpoint: repeat authenticated responsive browser QA with an approved local administrator fixture, then review the `/admin` information hierarchy. That boundary is superseded by the Phase 03B.10 checkpoint above; finance, advanced reports and role provisioning remain deferred.

## Phase 03E.1 Unified Staff Portal — current checkpoint

Application commit: `5ea65a1` (`feat(staff): add unified staff workspace`). The protected `/staff` route and `staff/Portal` page are present in the Laravel application. Existing `/teacher` remains unchanged for compatibility with current bookmarks and tests. No remote is configured; nothing was pushed or deployed.

Documentation checkpoint: `1fa21b5` (`docs(staff): record phase 03e1 verification`).

Verification: focused staff tests 3/57; full Laravel suite 220/2,276; PHPStan 0; targeted Pint; TypeScript; scoped Vite Plus; production build 3,753 modules; all migrations applied; `/login` 200 and unauthenticated `/staff` 302 to `/login`. Authenticated browser QA remains a review follow-up because no safe seeded staff credential exists in the local environment.

Next approved task: review the unified staff workspace visually with an authorized staff account, then approve a separate lesson-management data/workflow milestone before implementing lesson features.

Phase 03D.5 Quiz Academy application checkpoints: `b5af3ea` (`feat(quiz): add quiz academy`) and `25c06bf` (`fix(quiz): finalize expired sessions on resume`). The implementation is verified locally with Herd PHP 8.5; no remote is configured and no push or deployment is authorized.

Phase 03D.5 documentation checkpoint: `c01dff3` (`docs(quiz): update verified checkpoint`).

Git remote/upstream: none configured. `git remote -v` is empty and `main` has no upstream, so the authorized push could not be performed without inventing an unapproved destination.

Repository: `C:\Users\HP\Herd\keystone-school-platform`

Local URL: `http://keystone-school-platform.test`

Current working local URL: `http://127.0.0.1:8010/`. `/login` returns HTTP 200 and unauthenticated portal requests redirect to `/login`. The preview is served from the Laravel application with Herd PHP 8.5.

Repository HEAD inspected before Phase 03D.4: `592f824` (`docs: record phase 03d3 verification`).

Phase 03D.4 application implementation commit: `377164d` (`feat(practice): add past questions practice centre`). The current documentation checkpoint is a subsequent commit and records the PHP 8.4.1+ verification gap; do not treat the milestone as fully verified until that runtime completes the full suite, PHPStan, Pint and production build.

Phase 03D.4 documentation checkpoint: `21802a8` (`docs(practice): record phase 03d4 checkpoint`).

Latest verified implementation commit: `5a0169a` (`feat(learning-hub): add digital library vertical slice`).

The current repository HEAD is a subsequent documentation checkpoint on `main`; it records this verified application commit and contains no additional application changes. No remote push or deployment was performed.

## Phase 03D.3 Learning Hub and Digital Library — verified

- Student routes: `/student/learning-hub`, `/student/library`, `/student/library/{book:slug}` and protected progress/bookmark/bookshelf/cover actions.
- Staff routes: `/staff/library` with draft metadata, private cover upload, chapter authoring, preview, review submission, publish and archive.
- Migration `000021` is applied locally as batch 16. The dedicated `can_manage_learning_library` capability defaults false; activated-student and publication policies enforce the boundary.
- Verification: targeted 6/73; assignment/academics/parent regression 24/446; full suite 211/2,090; PHPStan 0; TypeScript; scoped Vite Plus; Pint; production build 3,735 modules; migration/route checks; `/login` 200 and unauthenticated library redirects 302 on port 8010.
- Result report: `docs/PHASE_03D3_LEARNING_HUB_RESULT.md`.
- Next approved task: capture authenticated responsive browser evidence for the Learning Hub/reader at 1440, 768 and 390 CSS px, then obtain policy approval for independent editorial review, rights metadata and production media retention before expanding the library or starting Past Questions/Quiz Academy.

Phase 01W checkpoint state: locally committed on `main`; not pushed because no remote/upstream exists; not deployed.

Phase 03C checkpoint: `cbf9a22d5e69ba0340a1bdf116160958a2ad700e` (`feat(parent): add guardian activation and portal foundation`).

Phase 03D.1 state: implemented, verified and locally committed on `main` at `4859051e098791593697ca0dba119d869c074653`; not pushed, merged or deployed.

## Phase 03D.2 Assignments and Student Submissions — verified

- The requested assignment workflow is present in the actual Laravel application at `dd54c16`, not only in a staging directory. Teachers can author scoped drafts, attach private materials, publish to the current eligible roster, review submissions and release feedback. Students can view published eligible work, save typed/file drafts and submit server-confirmed immutable work.
- Existing Fortify authentication, student/teacher authorization, academic enrollment boundaries and portal layouts are preserved. No homepage, CBT, parent or unrelated backend architecture was changed by the assignment implementation.
- Migration `000020` is applied locally as batch 15. Twenty-three assignment routes are registered.
- Verification passed: targeted 23 tests / 472 assertions; full suite 205 / 2,017; PHPStan 0; TypeScript; scoped frontend check; Pint; production build 3,722 modules; route/migration checks; responsive browser evidence at 1440/768/390 for teacher and student pages.
- The global frontend check remains blocked only by the unrelated untracked Phase 01L4 preview's invalid `</br>` tag. No unrelated user package was modified.
- Full report: `docs/PHASE_03D2_ASSIGNMENTS_RESULT.md`; browser evidence: `docs/screenshots/phase03d2/`.

### Phase 03D.2 next boundary

Obtain approval for late work/resubmission and grading-release rules before extending this workflow. Timetable, lesson resources, released results/progress, notifications and production file-storage/retention remain separate milestones.

## Phase 03D.1 Student Academic Workspace — verified and locally committed

- `/student`, `/student/academics`, `/student/academics/subjects/{offering}` and `/student/assignments` use a shared responsive Student Portal shell and the existing Fortify student identity.
- `StudentAcademicWorkspaceService` resolves the activated authenticated student's own record, repeats policy authorization, selects only the current enrollment/current session and derives the matching active subject offerings.
- Dashboard and Academics expose the real student name, registration number, class, session, subject count, active assigned-teacher names and that student's enrollment history. Private email/guardian phone and other students' data are absent.
- Subject route tampering across grade/session boundaries returns HTTP 403. The client cannot select another grade to broaden access.
- Existing CBT eligibility, schedule, attempt, answer-save and submission services were not modified. Examination navigation continues to `/student/examinations`.
- At the Phase 03D.1 checkpoint, existing teaching assignments were used only for teacher attribution and assignments/timetable/learning materials were unavailable. Phase 03D.2 now provides the approved assignment workflow; timetable and learning materials remain explicit unavailable states pending their own models.
- No migration or dependency was added. Existing academic, teaching-assignment and examination tables were reused.
- Verification passed: targeted 41 tests / 652 assertions; complete Laravel 199 / 1,933; PHPStan 0; TypeScript; scoped Pint/Vite+; production build with 3,711 modules; authenticated 1440/768/390 browser QA with no overflow or console errors, working mobile focus/Escape behavior and reduced-motion final states.
- Result report and six captures plus machine-readable evidence are in `docs/PHASE_03D1_STUDENT_ACADEMICS_RESULT.md` and `docs/screenshots/phase03d1/`.
- Application checkpoint: `4859051e098791593697ca0dba119d869c074653`. No push, merge or deployment occurred; `git remote -v` remains empty.

### Phase 03D.1 next boundary

Do not add student homework publishing/submission, timetable, lesson-resource files, released results/progress, Learning Hub, messaging or class-arm records until their ownership, release, correction, storage, retention and authorization rules are approved. The smallest next complete milestone is a teacher-authored assignment workflow only after those decisions are recorded.

## Phase 03C Parent/Guardian Portal — verified local working tree

- Authorized verified staff can issue/reissue a hashed, one-time, expiring guardian invitation, link an active guardian to another verified child and revoke a relationship with an audited reason.
- Guardian activation matches school-authorized identity plus an active child link, rate-limits attempts, consumes the credential transactionally, verifies the Fortify email state and grants no management capability.
- Fortify password and passkey responses route activated guardians to `/parent`; existing applicant, student and teacher routing remains intact.
- The parent workspace enforces `GuardianRecordPolicy` and `StudentRecordPolicy::viewAsGuardian`, supports multiple-child switching and returns HTTP 403 for unlinked child IDs or accounts without active links.
- Real current enrollment, active subjects, public news and public events are connected. Attendance, released results and notifications remain explicit unavailable states rather than fabricated records.
- Migration `2026_12_09_000019` adds the default-false provisioning capability, guardian email/activation state, hashed activation credentials and immutable security events; it was reviewed and applied locally.
- Verification passed: focused parent 7 tests / 186 assertions; complete Laravel 193 / 1,826; PHPStan 0; TypeScript; scoped Pint/Vite+; production build (3,703 modules); authenticated 1440/768/390 browser QA with no overflow or console errors and working Escape/focus return.
- Review captures and `browser-qa.json` are in `docs/screenshots/phase03c/`. Full implementation, database, security and outstanding details are in `docs/PHASE_03C_PARENT_PORTAL_RESULT.md`.
- No homepage, CBT, unrelated portal, dependency, push, merge or deployment change occurred.

### Phase 03C next boundary

Do not add attendance, released results, portal notifications, messaging, payments, documents or private calendar records until their schemas, publication/correction rules and authorization are approved. Existing-account multi-role guardian linking, deployment mail transport and production-database behavior also require separate approval.

## Phase 01W Public Website Laravel Integration — verified and locally committed

- Seven public destinations now run inside the existing Laravel/Inertia application: Discovery (`/` and `/discover-keystone`), The School (`/the-school`), Academics (`/academics`), Student Life (`/school-life`), Admissions (`/admissions`), News & Events (`/news`, `/events`) and Alumni (`/alumni`).
- Discovery remains the existing approved entry experience. The School, Academics, Admissions and Alumni are dedicated pages. Student Life and News retain the existing database-backed publishing and publication-aware media boundaries.
- Public navigation/footer use the dedicated routes. Admissions uses the existing Fortify `/register`, `/login` and protected applicant workspace; no second authentication or privilege path exists.
- The approved package media is isolated under `public/media/phase01w` (133 files). All 130 images passed readability checks. Missing classroom, Micro Tissues and Student Life videos remain explicit unavailable states.
- Phase 01W adds no migration. Reviewed pre-existing migration `000018` was applied locally as SQLite batch 13 for nullable event start/end/location fields and an event-start index; all migrations report `Ran`.
- Verification passed: Phase 01W 9 tests / 78 assertions; relevant public/auth 79 / 491; complete Laravel 186 / 1,640; news recheck 17 / 213; PHPStan level 7 with 0 errors; TypeScript; scoped Vite+; targeted Pint; production build with 3,694 modules.
- HTTP 200 was confirmed for all seven destinations plus `/login` and `/register`. Hidden Chrome covered 1440, 768 and true 390 CSS px. All mobile pages had document/body/main width 390, no runtime errors, no broken above-fold images and no hidden reduced-motion reveals. Menu Escape/focus return and admissions wheel switching passed.
- The local port-8010 server was started from `C:\Users\HP\Herd\keystone-school-platform` using Herd PHP 8.5.13 and was left running for user review.
- Scoped application commit `bf6a9c419864cd60f3071b4001c9e906c47ce55b` contains 217 public-site implementation, publishing, test, report and approved-media files. ZIPs, extracted packages, screenshots, helper scripts and unrelated files remain untracked and excluded. No push, merge or deployment occurred.

Full file lists, corrected verification failures, missing media and review boundaries are in `docs/PHASE_01W_PUBLIC_SITE_LARAVEL_INTEGRATION_RESULT.md`.

### Checkpoint verification rerun on 2026-12-09

- Public website suite: 39 tests / 381 assertions passed after formatting.
- Complete Laravel suite: 186 tests / 1,640 assertions passed.
- PHPStan: zero errors. TypeScript: passed.
- Scoped Pint passed. Scoped Vite+ reported all 27 files correctly formatted and zero warnings/errors in 19 analyzable files.
- Production build passed with 3,694 modules under Herd PHP 8.5.13; optional `fontaine` notice only.
- All 29 migrations report `Ran`; 87 application routes are registered.
- 169 integrated images decoded successfully. Staged secret-pattern and `git diff --cached --check` scans passed.
- Repository-wide `composer test` remains blocked at Pint only by preserved untracked Phase 01N package copies; repository-wide `npm run check` remains blocked by the preserved invalid preview-only `</br>` inside the Phase 01L.4 package. The real application files pass their scoped quality gates.

## Portal implementation audit — 2026-12-09

| Area                  | Audit classification                | Verified implementation boundary                                                                                                                                                                                                                        |
| --------------------- | ----------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Student Portal        | Partial                             | Activation/identity, registration-number login, owner-scoped dashboard identity/current enrollment and online CBT workspace/attempt/receipt exist. The wider academic and learning modules do not.                                                      |
| Parent Portal         | Not started as a portal             | Guardian records, revocable student links and default-deny policies/tests exist, but there are no onboarding/activation routes, controllers, Vue pages or parent workspace.                                                                             |
| Teacher Portal        | Partial                             | Activation, assignments/rosters, smart attendance and examination authoring/import exist. Timetable, lesson notes, assignments, messaging and marking/results do not.                                                                                   |
| Administrative Portal | Partial/distributed                 | Capability-protected staff screens cover student activation, academics/enrollment, teachers/assignments, attendance, exam approval/scheduling and website publishing. There is no unified admin portal or supported permission-administration workflow. |
| Applicant Portal      | Complete for approved limited slice | Applicant registration, email verification, protected account, preliminary-interest draft/submission, immutability and isolation work. It is not a formal admissions application.                                                                       |
| CBT                   | Partial online vertical slice       | Authoring/import, approval snapshot, scheduling/eligibility, online answer persistence and server-confirmed submission/receipt work. Marking/results, approved offline sync, monitoring and question-bank integration do not.                           |

### Recommended next implementation milestone

Recommend **Parent/Guardian Account Activation and Minimal Workspace** as the smallest complete portal vertical slice. Reuse Fortify plus the existing guardian/link/policy foundation; require a staff-authorized, one-time, expiring invitation; keep public parent registration prohibited; and show only actively linked child identity. Do not add results, fees, messages or wider parent features without separate approval.

Repository HEAD inspected at Phase 01M assignment start: `6600f746d7c4c0a11c92dadf913fa984c2169cec`.

Previous verified public-publishing implementation commit: `e58a1001bc73d4c0d9586cb80d4f4bf113b68b77` (`Build Phase 01M public publishing foundation`).

Permanent-contract documentation milestone: `5245ef1` (`Adopt permanent development contract`). This is a documentation-only commit and has not been represented as application-level verification.

Phase 01B verified implementation commit: `4649602b17df8ec9f41fee5287c5c7ef4ea7dc58`. It integrates the user-approved Keystone UI Revision 02 public navigation and hero.

## Phase 01M Public Website Functionality and Content Management Foundation — verified and committed

Phase 01M is implemented, technically verified and committed at `e58a1001bc73d4c0d9586cb80d4f4bf113b68b77`. Repository HEAD at assignment start was `6600f746d7c4c0a11c92dadf913fa984c2169cec`.

- `/school-life` is a real database-backed, paginated public listing with category filters and an honest empty state. `/school-life/{slug}` exposes only currently published School Life records through a permanent slug.
- `/staff/website` requires existing `auth` + `verified` middleware and the separate default-false `can_manage_website_content` capability. `WebsiteContentPolicy` repeats the default-deny checks.
- Authorized staff can create/edit drafts, preview, publish, unpublish, archive, create categories and manage featured/gallery images. Content/media lifecycle events retain actor, time and status transitions.
- Editorial bodies render as escaped plain text. JPG/PNG/WebP uploads are size/dimension/alt-text validated, stored privately and streamed only through publication-aware or staff-authorized responses.
- Shared content types prepare the data foundation for News and Events, but no News/Events page, event schedule, homepage database feed or fabricated record is claimed.
- Root-relative homepage anchors now work from deep public pages. School Life is the only new public page. Contact remains absent until verified details exist; Portal Login remains `/login` and mobile login remains inside the keyboard-accessible menu.
- Migration `000017` passed pretend review, ran as local SQLite batch 12 and adds the default-false capability plus category/content/media/audit tables and indexes.
- Verification passed: targeted 10 tests / 69 assertions; complete 161 tests / 1,353 assertions; repository-wide Pint; PHPStan 0 errors; TypeScript; scoped Vite+; production build with 3,669 modules; HTTP 200 for `/`, `/school-life`, `/login`, `/register`; public QA at 1440/768/390 and authenticated editor QA at 1440/390 without overflow.
- The exact temporary browser-QA account was deleted and its remaining count verified as zero. No School Life production content was inserted.
- Repository-wide `npm run check` still stops on the preserved invalid `</br>` inside the untracked Phase 01L.4 preview package. Scoped Phase 01M files pass; the package remains untouched.

Full file lists, navigation audit, test evidence, screenshots and deferred boundaries are in `docs/PHASE_01M_PUBLIC_WEBSITE_RESULT.md`.

## Phase 03B.6 Student CBT Examination Interface and Attempt Engine — verified and committed

Phase 03B.6 is implemented, technically verified and committed at `0051717f574181727eab8916c15056e4d757f472`. Repository HEAD at assignment start was `45d53d063714b4e6be5bf29dc854d271097a6c25`.

- Students see only examinations derived from verified eligibility, grouped as Upcoming, Available, In Progress and Submitted / History.
- Start authorization rechecks the activated authenticated student, eligibility, schedule window and approved-version fingerprint in a transaction. Attempts are unique per schedule/student and permanently reference the exact approved version.
- The immutable deadline is the earlier of duration expiry and schedule closing. Request-time checks and the minutely scheduled finalizer freeze the last server-acknowledged answers and issue an idempotent receipt.
- Objective, typed theory and Pointer Events handwriting answers persist independently. Monotonic sequences reject stale saves; refresh restores acknowledged work; submitted attempts cannot be edited.
- Review bookmarks and categorized problem reports are separate records. Manual submission flushes pending saves and pauses on any failed acknowledgement.
- Student-facing data excludes correct keys, marks and the full approved snapshot. Owner policy prevents cross-attempt access.
- Verification passed: targeted 11 tests / 91 assertions; complete 151 tests / 1,284 assertions; Pint; PHPStan 0 errors; TypeScript; scoped Vite+; production build with 3,657 modules; authenticated browser QA at 320, 390, 768, 1024 and 1440 pixels including network-failure/retry and receipt.
- Migration `000016` reports `Ran` locally as SQLite batch 11. The temporary QA server/config cache were removed; isolated external QA evidence was not committed.
- Application commit `0051717f574181727eab8916c15056e4d757f472` contains 25 scoped Phase 03B.6 implementation, test and result/status/handoff files. Existing homepage edits and user-supplied package files remain uncommitted, untouched and excluded.

Full evidence, database details and deferred boundaries are in `docs/PHASE_03B6_STUDENT_CBT_RESULT.md`.

## Phase 03B.5 Admin Examination Approval and Scheduling — verified and committed

Phase 03B.5 is implemented, technically verified and committed at `aaf47fd261159eb7360a4e01a913f782f18dcd69`. Repository HEAD at assignment start was `ca8c49629e57968b5004c18314dc5d744433b686`.

- `/staff/examinations` requires existing `auth` + `verified` middleware and the separate default-false `can_approve_examinations` capability. Public applicant registration and student/teacher activation explicitly deny that capability.
- Authorized staff can review the complete submitted paper, approve the exact revision, return it for corrections or reject it with a required reason. Teachers see review feedback; only returned papers become editable again.
- Approval creates a fingerprinted immutable version; review events are append-only. Scheduling references only that approved version and applies transactional duplicate/overlap checks.
- Schedule input uses Africa/Lagos, persists through the UTC application boundary, requires the complete approved duration to fit inside the opening window, and derives scheduled/available/closed from server time.
- Eligibility comes from the student's verified current enrollment for the schedule's session and grade. Current eligibility is materialized uniquely and every evaluation is appended to an audit table.
- `/student` receives only eligible schedule metadata. No question, option, answer key, marks, review note, attempt, start control, submission or result was added.
- Verification passed: targeted 10 tests / 75 assertions; complete 140 tests / 1,193 assertions; PHPStan 0 errors; TypeScript; scoped Pint and Vite+; production build with 3,650 modules; hidden responsive browser QA at 320, 390, 768, 1024 and 1440 CSS pixels without overflow/server errors.
- Migrations `000014` and `000015` report `Ran` locally. Disposable browser-QA user/process/profile were removed and confirmed absent.
- The implementation commit contains 24 scoped files. Existing homepage modifications and user-supplied packages remain uncommitted and untouched.

Full evidence, database details, security boundaries and deferred decisions are in `docs/PHASE_03B5_EXAM_APPROVAL_SCHEDULING_RESULT.md`.

## Phase 03B.4 Teacher Examination Builder and Word-to-CBT Import — verified and committed

Phase 03B.4 is implemented, technically verified and committed at `5523ed2a3d93149dc9226429a5f13f0df3150ee6`. Repository HEAD at assignment start was `079bfac83cd71ea401899275b5ef445d3cf9cb44`.

- `/teacher/examinations` and its editor require existing `auth` + `verified` middleware, an active school-authorized teacher record and an active teaching assignment for the exact academic offering.
- Drafts support objective questions/options/answer keys, theory questions/subquestions, marks, ordering, preview, validation and immutable revision snapshots.
- The only states implemented are `draft`, `ready_for_review` and `submitted_for_approval`. Submission makes the teacher draft read-only; no approval, publishing, scheduling, student delivery, attempts or marking exists.
- Private DOCX import is template-driven and uses the native PHP ZIP/XML stack. It applies explicit upload/archive limits, blocks unsafe archive paths and macros, parses XML with `LIBXML_NONET`, never fetches external relationships, retains supported embedded assets privately and warns about images/equations/manual review.
- An import does not alter questions until the teacher explicitly confirms it. Failed imports and reused confirmations are rejected. The authoring contract is documented at `docs/KEYSTONE_EXAMINATION_WORD_TEMPLATE.md`.
- The application commit contains only the scoped examination implementation, migrations, teacher-portal integration, template and tests. Existing homepage modifications and user-supplied packages remain uncommitted and untouched.

### Phase 03B.4 verification

- Migration preview passed; migrations `000012` and `000013` ran locally as SQLite batch 8 and report `Ran`.
- Targeted result: 6 Pest tests / 68 assertions.
- Complete Composer result: Pint passed, PHPStan reported zero errors, and 130 Pest tests / 1,118 assertions passed.
- TypeScript passed. The production build passed with 3,647 modules in 17.98 seconds; the optional `fontaine` notice remains non-blocking.
- Scoped Vite+ formatting/lint passed with no warnings. Repository-wide `npm run check` remains blocked only by the preserved untracked Phase 01L.4 preview's invalid `</br>`.
- Authenticated hidden-Chrome QA passed the real editor at 1440, 768, 390 and 320 CSS pixels with the official crest, expected controls and no horizontal overflow.
- Disposable QA data, the temporary server, hidden Chrome processes/profile and ports 8040/9444 were removed; the QA user count returned zero.

Full evidence, exact file/database details and deferred boundaries are in `docs/PHASE_03B4_EXAMINATION_BUILDER_RESULT.md`.

## Phase 03B.3A Smart Staff Attendance — verified and committed

Phase 03B.3A is implemented, technically verified and committed at `4b8152e`. Repository HEAD at assignment start was `8b9cfbd67282ac1683342c35e30bf836048765b7`.

- `/teacher/attendance` is owner-scoped to an active school-authorized teacher and uses an explicitly scheduled workday. A successful check-in requires a short-lived, one-use Laravel challenge plus an Ed25519 response from an active verifier at the approved reporting point.
- Client-supplied SSID, IP, GPS and success claims are not evidence. The verifier private key remains outside Laravel; only the public key and fingerprint are stored. Dates, official timestamps and late status are server controlled with Africa/Lagos reporting.
- `/staff/attendance` requires the separate default-false `can_manage_staff_attendance` capability. Public applicant registration cannot grant it.
- Reporting points have draft, pilot and active states. Strict enforcement defaults off. An active state requires the explicit deployment flag, an approved point, recorded coverage test/notes, an HTTPS verifier URL and an active verifier.
- Workdays name the scheduled teachers. Before cutoff, missing check-ins are pending; after cutoff, only scheduled teachers without a record or approved exception are absent.
- The dashboard supports date/staff/late filters, history, late status, approved leave, authorized absence, off-campus duty, network-outage exceptions and audited corrections. Corrections preserve the original captured timestamp.
- Application commit `4b8152e` contains only the scoped attendance implementation and tests. Existing homepage edits and user-supplied packages remain uncommitted and untouched.

### Phase 03B.3A verification

- Migration preview passed; migrations `000009`–`000011` ran as local SQLite batch 7 and report `Ran`.
- Targeted result: 9 Pest tests / 90 assertions.
- Complete Composer result: Pint passed, PHPStan zero errors, 124 Pest tests / 1,050 assertions.
- TypeScript passed. Production build passed with 3,642 modules; optional `fontaine` notice only.
- Scoped Vite+ formatting and lint passed. Repository-wide `npm run check` remains blocked only by the preserved untracked Phase 01L.4 preview's invalid `</br>`.
- Hidden authenticated Chrome passed teacher/admin pages at 1440, 768, 390 and 320 CSS pixels without horizontal overflow. QA fixtures, processes, profile and port listener were removed.

### Infrastructure gate and next action

Do not set `ATTENDANCE_ENFORCEMENT_APPROVED=true` yet. The school must select the reporting point, provide either an isolated attendance-only network/verifier or a managed attendance station, protect and rotate its private key, and physically test coverage from the point, teachers' lodge, nearby buildings and compound edges. If the network reaches an unauthorized area, use or relocate the managed station. Approve the exception/outage procedure before live use.

Full evidence and exact file/database details are in `docs/PHASE_03B3A_STAFF_ATTENDANCE_RESULT.md`.

## Phase 03B.3 Teacher Portal foundation and authorized teaching assignments — verified and committed

Phase 03B.3 is implemented, technically verified and committed at `62c8ff29d8d3565b93d54c5bf88c710bca35c940`. Repository HEAD at assignment start was `52a02607fbe52899681213b1ee0b69a030ef6048`; the implementation commit is the latest application-verified state, while this handoff update is documentation-only.

- Teacher accounts are not publicly registrable. A verified user needs the separate default-false `can_provision_teacher_accounts` capability to create a school-authorized teacher record and send a hashed, one-time, expiring invitation.
- First-time activation matches first name, last name and approved email, atomically consumes the invitation, creates an already-verified Fortify user and links it to the teacher record. The resulting teacher account receives no student-activation, academic-management, teacher-provisioning or assignment-management capability.
- A second separate default-false `can_manage_teaching_assignments` capability controls assignment creation, correction and revocation. It does not grant teacher provisioning or Phase 03B.2 academic-enrollment authority.
- Assignments reference existing `academic_offerings`; no parallel session, grade or subject structure was introduced. Database uniqueness plus transactions/row locks prevent duplicate active teacher/offering assignments.
- Corrections supersede rather than overwrite the prior row. Revocations remove current access without deleting history. Immutable events retain the teacher, offering transition, actor, reason and context.
- `/teacher` requires an authenticated, verified, active school-authorized teacher record. It reads only active assignments in the explicitly current session and builds class rosters only from matching current student enrollments. Other grades, sessions and revoked/unassigned offerings are excluded.
- The workspace provides real identity, current session, assigned subjects, authorized classes/rosters, profile/logout navigation and a truthful examination placeholder. It does not implement class arms, timetable, question authoring, Word import, exam approval, attempts or marking.
- The three new interfaces use the official crest, Lora/DM Sans, sharp editorial composition, selective visible glass, responsive table-to-record behavior, visible focus, reduced-motion rules and an accessible mobile teacher drawer.

### Phase 03B.3 verification

- `migrate --pretend` passed before application; the three reviewed migrations ran as SQLite batch 6 and all migrations report `Ran`.
- Targeted Phase 03B.3 suite passed: 10 Pest tests / 259 assertions.
- Complete `composer test` passed under PHP 8.5.12: Pint passed, PHPStan reported zero errors, and 115 Pest tests / 960 assertions passed.
- `npm run types:check` passed. Scoped Vite+ formatting/lint passed for all six Phase 03B.3 frontend files with no warnings.
- Production build passed with 3,637 modules transformed in 7.62 seconds; the optional `fontaine` notice remains non-blocking.
- Route review confirmed guest-only activation, capability-protected administration and verified-auth teacher entry. Existing Fortify login and passkey responses route an active teacher record to `/teacher`.
- Hidden-browser QA passed for activation at 1440, 390 and 320 CSS pixels; administration at 1440, 768, 390 and 320; and dashboard at 1440, 768, 390, 375 and 320. Expected content rendered with no page-level horizontal overflow.
- Representative desktop/mobile captures were visually reviewed under `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\verification\phase03b3`.
- Disposable QA users/domain data, hidden Chrome and three verified temporary profiles were removed.
- Repository-wide `npm run check` remains blocked by the preserved malformed `</br>` in the untracked Phase 01L.4 preview. The scoped Phase 03B.3 check passes, and that package remains untouched.

Full evidence, changed files, database notes and deferred boundaries are in `docs/PHASE_03B3_TEACHER_PORTAL_RESULT.md`.

## Phase 03B.2 academic sessions, classes and student enrollment — verified and committed

Phase 03B.2 is implemented, technically verified and committed at `90e34ccb1315d6e3a99fa989f866e28338ecd449`. Repository HEAD at the start of the assignment was `51ffb6094cce770fe2c6e1614aaf21168b93158c`; the implementation commit is the application-verified state, while the following handoff update is documentation-only.

- Academic sessions use a nullable unique current marker, allowing many historical sessions and at most one explicitly current session without inventing dates.
- Grades and subjects are approved catalogue records. `academic_offerings` connects one session, grade and subject; no teacher assignment, class subdivision or invented subject list was added.
- `student_enrollments` records verified placement per student/session. A composite uniqueness constraint and transactional service prevent competing current rows. Grade corrections supersede the prior row and create an immutable audit event; later-session promotion is a new enrollment.
- Permanent registration identity remains on `StudentRecord` and cannot be changed by enrollment or grade movement. Admission-year/section data is never treated as a current-grade source.
- `/staff/academics` is protected by `auth`, `verified` and `can:manage-academic-enrollment`. The new capability defaults false, is absent from `User::$fillable`, and cannot be acquired through public applicant registration. It is a narrow interim capability, not the final staff role architecture.
- `/student` owner-scopes the student record and reads only its current enrollment in the explicitly current academic session. It exposes the verified grade/session and active subject offerings for that exact session/grade. Other students' enrollment data is not returned; missing records stay unavailable.
- The enrollment and offering relationships can support a future policy check for CBT eligibility, but Phase 03B.2 does not grant exam eligibility, add an exam engine or let students modify academic records.
- The staff UI uses the official crest, Lora/DM Sans, navy/blue/gold, sharp editorial panels, selective glass, accessible labels/errors/focus and responsive table-to-record behavior. The Student Portal retains its approved design and now includes a verified My Academics subject section.

### Phase 03B.2 verification

- `migrate --pretend` passed before application; the three reviewed migrations ran as SQLite batch 5 and all migrations report `Ran`.
- Targeted Phase 03B.2 suite passed: 8 Pest tests / 98 assertions.
- Complete `composer test` passed under PHP 8.5.12: Pint passed, PHPStan reported zero errors, and 105 Pest tests / 701 assertions passed.
- `npm run types:check` passed. Scoped Vite+ formatting and type-aware lint passed for the four changed Vue/CSS files.
- Production build passed with 3,628 modules transformed in 9.71 seconds; the optional `fontaine` notice remains non-blocking.
- Authenticated browser QA passed at 1440, 1024, 768, 390 and 320 CSS pixels for staff and at 1440, 768, 390 and 320 for students. The official crest and verified session/grade/subject content rendered; no audited viewport had page-level horizontal overflow.
- Disposable QA data, the hidden Chrome process and its temporary profile were removed. Captures are under `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\verification\phase03b2`.
- Repository-wide `npm run check` remains blocked by the preserved malformed `</br>` inside the untracked Phase 01L.4 preview. The scoped Phase 03B.2 check passes and that package remains untouched.

Full evidence, database notes, changed files and deferred boundaries are in `docs/PHASE_03B2_ACADEMIC_ENROLLMENT_RESULT.md`.

## Phase 03B.1 Student Dashboard foundation — verified and committed

Phase 03B.1 is implemented, technically verified and committed at `1ff34adc64016b73c1eb7bb6bf65ca58cbe572bc`. Its verified prerequisite milestone is `571fe813cb1879b8f276ad772a7a1479c6070fab`, which records the previously uncommitted Phase 02D through Phase 03A.1 implementation after the complete baseline gate passed.

- `/student` now renders `student/Dashboard` for only the authenticated, verified account linked to the selected owner-scoped `StudentRecord`. The existing policy check remains in force.
- The page receives only first name, last name, full name, registration number, admission section/year, typed academic-context availability, typed overview availability and an optional status message. Email and parent phone are not exposed.
- The dashboard shows real identity plus explicit `not_assigned`, `not_available` and `not_connected` states. It does not infer grade or session and does not fabricate subjects, assignments, activities, examinations, results, books, questions or progress.
- Navigation includes the approved Student Portal areas. Missing pages are not linked; planned items are labelled, while examinations, library and practice point only to truthful same-page status sections.
- Existing profile, logout, Fortify login, applicant registration, activation, registration-number login, passkeys, MFA and recovery remain intact.
- The responsive UI uses the official crest, Lora headings, DM Sans interface text, sharp edges, selective glass, visible focus, accessible mobile drawer behavior, restrained reveals and reduced-motion final states.
- No route, migration, schema, dependency, homepage or authentication architecture was changed. The former `PortalEntry.vue` is preserved in Git history and replaced by `Dashboard.vue`.

### Phase 03B.1 verification

- Focused dashboard authorization: 5 Pest tests / 75 assertions passed.
- Focused activation plus dashboard: 15 Pest tests / 277 assertions passed.
- Complete `composer test`: Pint passed, PHPStan reported zero errors, and 97 Pest tests / 603 assertions passed.
- Targeted Vite+ check passed; `npm run types:check` passed.
- Production build passed with 3,625 modules transformed in 16.94 seconds; optional `fontaine` notice only.
- `/student` retains `web`, `auth` and `verified` middleware; all existing migrations report `Ran`; no Phase 03B.1 migration exists.
- Authenticated browser QA passed at 320, 375, 390, 768 and 1440 CSS pixels with no horizontal overflow or duplicate IDs, complete reveal states, glass, correct dashboard fonts, drawer open/Escape/focus return and reduced-motion final state.
- The temporary QA account and linked record were removed and verified absent. Captures and machine-readable results are under `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\phase03b1-qa\captures`.
- Repository-wide `npm run check` remains blocked by the preserved untracked malformed Phase 01L.4 preview. The scoped Phase 03B.1 check passes; no package source was edited.

Full evidence and exact file boundaries are in `docs/PHASE_03B1_STUDENT_DASHBOARD_RESULT.md`.

## Phase 03A.1 student identity refinement — verified working tree

The user explicitly approved Phase 03A.1 as a frontend/backend refinement of the existing student activation slice. It is technically verified in the working tree but has not been committed, so the latest verified implementation commit remains `1134e02c3ca66cc919f061956418b7ad7c8a65f4`.

- Junior numbers use `KS/KJ/YY/NNNN`; senior numbers use `KS/KS/YY/NNNN`. `YY` is derived from the separately stored full admission year, and `NNNN` is allocated from 0001 to 9999 by an atomic database increment scoped to admission section and year.
- Unique indexes protect the formatted number and section/year/sequence tuple. Issued registration identity fields are application-immutable, and reissuing an invitation retains the same permanent registration number.
- Staff issuance captures first name, last name, admission section, full admission year, exactly 11 digits for the parent's Nigerian local-format registered phone, and account email. Existing authorized capability and policy checks remain in force.
- First-time activation matches first name, last name, registration number, parent phone and email to the school-authorized record. Those details are identity evidence only: the hashed, expiring, single-use invitation plus a new private password still control activation.
- Fortify email login remains available to every account. Activated students may additionally use a normalized registration number plus their password. Passkeys, MFA, password recovery, applicant registration, verification, and destination logic remain intact.
- The minimal Student Portal entry exposes only the student's actual first name and authorized admission identity; no academic records were invented.
- `guardian_records` and `guardian_student_links` provide a verified, revocable many-to-many relationship foundation. A linked guardian policy requires an authenticated verified guardian record and an active authorized link. No public guardian registration, onboarding route, or parent portal was added.

### Phase 03A.1 verification

- Migration preview passed, then both migrations were applied to local SQLite as batch 4; all migrations report `Ran`.
- Targeted student/authentication suite: 35 tests / 292 assertions passed, including true two-process allocation against one SQLite database.
- Complete `composer test` under PHP 8.5.12: Pint passed, PHPStan reported zero errors, and 96 Pest tests / 559 assertions passed.
- Targeted Vite+ check passed for the six changed Vue/CSS files; `npm run types:check` passed.
- Production build passed with 3,625 modules transformed in 19.59 seconds; the optional `fontaine` notice remains non-blocking.
- Live browser QA passed at 375, 768, 844 × 390 landscape and 1440 pixels for unified login, staff issuance, activation, registration-number login and the Student Portal entry. No audited page had page-level horizontal overflow; the official crest loaded throughout.
- Disposable QA users and domain records were removed. One unrelated pre-existing local user remains untouched.
- Repository-wide `npm run check` remains blocked before analysis by the preserved malformed `</br>` in the untracked Phase 01L.4 preview HTML. The files changed for Phase 03A.1 pass their targeted check.

Detailed evidence and the exact Phase 03A.1 file list are in `docs/PHASE_03A1_STUDENT_IDENTITY_RESULT.md`.

## Phase 03A student account activation — verified working tree

The user explicitly approved Phase 03A as an integrated frontend/backend implementation task. It is technically verified in the working tree but has not been committed, so the latest verified implementation commit remains `1134e02c3ca66cc919f061956418b7ad7c8a65f4`.

- The baseline gate passed: Phase 02D is in the intended `main` worktree and port 8010 serves that repository through the isolated PHP 8.5.12 runtime. The secondary download worktree remains at the pre-02D commit and was not used.
- A default-false `can_issue_student_activations` capability plus `StudentRecordPolicy` restricts issuance to explicitly authorized, email-verified accounts. Public applicant registration ignores attacker-supplied capability fields.
- Staff issuance creates or reuses only a matching verified student record, revokes an earlier unused invitation, stores only the SHA-256 token hash, applies a configurable 24-hour development default, and sends the raw one-time link only through the notification channel.
- Activation requires the opaque credential, exact record email and a new 12-character-or-longer password. The credential is consumed atomically; successful activation creates one verified Fortify user, links one record, signs the student in and routes to `/student`.
- Invalid, expired, revoked, reused, identity-mismatched, duplicate-account and concurrent-use paths are rejected. Important issue/reissue, delivery, blocked-attempt and activation events are auditable.
- `/student` is a deliberately minimal policy-protected entry page. No academic records, subjects, assignments, results, examinations, complete dashboard or guardian/staff role hierarchy was added.
- Password and passkey login responses now recognize activated students while retaining existing applicant and generic destinations.
- The official crest, Lora headings, DM Sans interface text, sharp layouts, visible selective glass, accessible error summaries, password-manager support, reduced-motion rules and responsive behavior are preserved.

### Phase 03A verification

- Four migrations were reviewed with `migrate --pretend`, then applied to local SQLite as batch 3; all report `Ran`.
- Five Phase 03A routes are registered for activation display/submit, staff issuance display/submit, and Student Portal entry.
- The first targeted run exposed an audit-event rollback bug; it was corrected by committing blocked-attempt events before returning validation. Final targeted result: 42 Pest tests / 327 assertions.
- Complete `composer test`: Pint passed, PHPStan passed with zero errors, and 87 Pest tests / 494 assertions passed.
- Targeted Vite+ check: all five Phase 03A Vue/CSS files are formatted; all three Vue files have no warnings or lint errors.
- `npm run types:check`: passed.
- `npm run build`: passed with 3,625 modules transformed in 7.21 seconds. The optional `fontaine` notice remains non-blocking.
- Hidden headless-browser QA passed at 375, 390, 768, 844 × 390 landscape and 1440 pixels for the staff desk, student activation and portal entry, with no horizontal overflow, correct crest/fonts, visible glass and focusable controls.
- Disposable QA users/records were removed and verified at zero; hidden Chrome processes and temporary profiles were removed.
- Repository-wide `npm run check` remains blocked by the preserved malformed `</br>` in the untracked Phase 01L.4 preview HTML. Targeted Phase 03A checks pass; the package was not modified.

Full evidence and the exact changed-file list are in `docs/PHASE_03A_STUDENT_ACTIVATION_RESULT.md`.

## Phase 02D authentication and admissions — verified working tree

The user explicitly approved Phase 02D as an implementation task. It is integrated and verified in the working tree but has not been committed, so the latest verified implementation commit remains `1134e02c3ca66cc919f061956418b7ad7c8a65f4` until a later authorized commit records both the homepage refurbishment and Phase 02D.

- Public Fortify registration now creates only a `User` and one `AdmissionsApplicantProfile` in a transaction. Role-like request fields cannot grant privileges.
- `User` continues to implement `MustVerifyEmail`; both applicant routes are protected by `auth` and `verified` middleware.
- Applicant-aware Fortify login, verification, registration, and passkey responses route applicant accounts to `/admissions/account` while preserving existing destinations for unrelated accounts.
- `/admissions/account` shows only the authenticated applicant's own preliminary interest summary.
- `/admissions/interest` supports one owner-scoped record, draft updates, idempotent valid submission, and server-enforced immutability after submission.
- The UI uses the official crest, Lora and DM Sans, sharp layouts, selective glass, visible focus treatment, reduced-motion fallbacks, responsive navigation, and explicit sign-out controls. Existing passkey, password recovery, MFA, sessions, and the approved homepage remain intact.
- The feature is not a formal admissions application and contains no child records, medical information, documents, school requirements, decision workflow, or administrative access.

### Phase 02D verification

- Candidate integrity: all 22 workbench files matched `manifest.json` SHA-256 values.
- `php artisan migrate --pretend`: passed before application; only the two reviewed applicant tables were emitted.
- `php artisan migrate`: passed; both migrations are batch 2 and report `Ran`.
- Targeted Phase 02D suite: 29 Pest tests / 135 assertions passed.
- Complete `composer test`: Pint passed, PHPStan passed with zero errors, and 74 Pest tests / 302 assertions passed.
- Targeted Vite+ check: all 10 integrated Phase 02D Vue/CSS files formatted correctly; six analyzable source files had no warnings or lint errors.
- `npm run types:check`: passed.
- `npm run build`: passed with 3,617 modules transformed. The optional `fontaine` notice remains non-blocking.
- HTTP: `/`, `/login`, and `/register` returned 200; guest requests to both admissions pages redirected to `/login`.
- Headless browser QA passed at 320, 390, 768, 1200, and 1440 targets for all four Phase 02D screens with no horizontal overflow, official crest use, Lora/DM Sans, visible glass, and reduced-motion active.
- Live integration: a temporary verified applicant signed in, reached `/admissions/account`, and saved a draft through the Vue/Inertia form. That user and cascade-owned draft were deleted after verification.
- Repository-wide `npm run check` is not claimed as passed because it stops on the pre-existing malformed `</br>` inside an untracked Phase 01L.4 preview package. Targeted Phase 02D checks pass and no supplied package was modified.

Full evidence, changed-file groups, database details, rollback notes, and deferred decisions are recorded in `docs/PHASE_02D_INTEGRATION_RESULT.md`.

## Approved homepage refurbishment — verified working tree

The user approved the isolated refurbishment for integration and specifically requested a quieter navigation indicator. This milestone is implemented and technically verified in the working tree but is not yet represented by a new commit. The latest verified implementation commit therefore remains `1134e02c3ca66cc919f061956418b7ad7c8a65f4` until the refurbishment is committed.

- Added `resources/css/keystone-refurbishment.css` as a final public-homepage treatment layer after the established Phase 01L.4 styles.
- Added `resources/js/composables/useHomepageReveal.ts` to provide progressive, one-time scroll reveals through `IntersectionObserver` with a final-state reduced-motion fallback.
- Updated `Welcome.vue` only to activate the reveal controller and load the approved refurbishment stylesheet.
- Updated `PublicHeader.vue` with requestAnimationFrame-throttled active-section tracking, `aria-current="location"`, and a quiet one-pixel single-colour underline. The reviewed orange-to-blue indicator was not integrated.
- Recorded the visual approval as KSP-015 and updated continuity documentation.
- Preserved all content, section order, official crest, responsive navigation modes, `/`, `/login`, authentication, routes, backend code, data, dependencies, and untracked user-supplied packages.

### Refurbishment verification

- Targeted Vite+ format/lint passed for all seven refurbishment Vue, TypeScript, CSS, and documentation files with no warnings or lint errors.
- `npm run types:check` passed.
- The first build attempt selected XAMPP PHP 8.2 for Wayfinder and failed the documented platform check. The rerun with Herd PHP 8.5 first on `PATH` passed: 3,611 modules transformed in 7.86 seconds. The optional `fontaine` notice remains non-blocking.
- The first Composer test attempt likewise allowed a Pint child process to select XAMPP PHP 8.2. The rerun with Herd PHP 8.5 first on `PATH` passed Pint, PHPStan with zero errors, and 44 Pest tests / 163 assertions.
- HTTP smoke checks passed: `/` and `/login` returned HTTP 200 at `http://127.0.0.1:8010`.
- Browser visual QA was deliberately not rerun after integration because the user asked Codex not to control the laptop/browser. The isolated side study had already passed responsive overflow checks at 1440, 1200, 768, 390, and 320 CSS pixels. The integrated working tree awaits user visual inspection.

## Phase 01L.4 final homepage integration

Verified implementation commit: `1134e02c3ca66cc919f061956418b7ad7c8a65f4`.

- Integrated the complete approved homepage after preserving the Phase 01B header, hero, navigation, mobile focus management, `/` route, `PublicLayout`, and `/login` behavior.
- Added Our School, Academics, Digital Learning, Student Life, Campus, News & Events, Admissions, and Alumni in the approved order.
- Installed the official user-supplied crest at `public/media/branding/keystone-crest.png`. It remains byte-identical to the package: 311 × 328 RGBA PNG, SHA-256 `E3FCE95E11A6E568EF5ACEAC3A8D49D1EC559DA7C97FB6771873B32ABA4FC53C`.
- Replaced standalone K brand placeholders with the crest while preserving normal text labels such as `K / 06`.
- Replaced the oversized historical footer with one compact, sharp-edged frosted-glass footer containing the official crest, motto, grouped section links, `/login`, copyright, and back-to-top control.
- Added exactly one News & Events marquee with a 34-second cycle, gradual fades at both ends, hover/focus pause, reduced-motion stop, screen-reader-safe duplicated content, and an opaque fallback.
- Preserved truthful empty states for public news/events and planned-feature language. No school photographs, stock photography, routes, dependencies, backend systems, authentication, database schema, or unrelated component changed.

### Phase 01L.4 verification

- Package `SHA256SUMS.txt` passed before integration.
- Targeted Vite+ format/lint passed for 22 integrated Vue/CSS files with no warnings or lint errors.
- `npm run types:check` passed.
- `npm run build` passed: 3,609 modules transformed in 7.80 seconds; the optional `fontaine` notice remains non-blocking.
- Full `composer test` under Herd PHP 8.5 passed Pint, PHPStan with zero errors, and 44 Pest tests / 163 assertions.
- Browser QA passed at 1440, 1200, 768, 390, and 320 CSS px with no horizontal overflow or duplicate IDs.
- Header desktop/two-row/mobile modes, mobile focus trapping and Escape return, all header section anchors, hero state controls, Academics selector/graph control, Digital Learning pagination, truthful empty states, and `/login` passed.
- Six crest placements resolved to the supplied 311 × 328 source without distortion; no former campus/student image was referenced.
- Desktop footer measured 384px high and mobile footer 604px, with one render, `border-radius: 0`, live `blur(21px) saturate(1.25)` glass, and the approved compact content.
- One marquee rendered with a 34-second track and a `0–10% / 90–100%` two-sided fade mask. Hover/focus pause, reduced-motion stop, and solid fallback rules are present.
- Browser console inspection recorded no application warnings or errors. `/` and `/login` returned operational pages.
- Before/after desktop and mobile captures were recorded during browser QA for visual comparison.
- Repository-wide `npm run check` is not claimed as passed: it scans untracked extracted package source and stopped on the package's malformed preview-only `</br>` tag. Integrated project files pass the targeted formatter/linter; the source package remains unmodified.

## Phase 01B approved UI integration

- Replaced only the approved public-facing Vue files and added the isolated public stylesheet: `Welcome.vue`, `PublicHeader.vue`, `PublicFooter.vue`, `PublicLayout.vue`, and `keystone-public.css`.
- Preserved the `/` Inertia route, `/login`, starter authentication, dependencies, shared UI primitives, backend code, and the historical assets.
- Preserved Lora Bold, DM Sans, targeted glassmorphism with opaque fallbacks, responsive navigation modes, keyboard focus management, reduced-motion CSS, and the approved navigation labels.
- No former school photograph or generic stock photograph is referenced by the integrated files.
- The public section anchors are temporary destinations only. No additional public pages or homepage sections were implemented.

### Phase 01B verification

- Targeted Vite+ formatting and lint passed for all five integrated project files.
- `npm run types:check` passed.
- `npm run build` passed: 3,586 modules transformed in 9.38 seconds; the optional `fontaine` notice remains non-blocking.
- `PublicHomepageTest` passed: 3 tests / 21 assertions.
- Browser QA passed at 1440 × 900, 1200 × 900, 768 × 900, and 390 × 844 with no horizontal overflow.
- Large desktop horizontal navigation, medium desktop two-row navigation, and tablet/mobile expandable navigation behaved as specified.
- Mobile keyboard focus trapping, Escape close/focus return, anchor navigation, and the interactive learning-state control passed.
- Live glassmorphism was confirmed in the review browser; reduced-motion and no-`backdrop-filter` fallback rules were verified in CSS. Runtime reduced-motion emulation was unavailable.
- `/login` loaded the existing authentication controls successfully.
- Repository-wide `npm run check` also scans the untracked extracted reference package, so it is not claimed as passing. The targeted check of the five integrated project files passed, and the untracked source copy was not modified.

## Verified implementation state

Phase 01A produced a technically verified public homepage and reusable public-site foundation. Its visual direction was subsequently rejected, and KSP-009's requirement to use the previously supplied school photographs is superseded by KSP-011.

The existing homepage remains implemented as historical work. It is not the approved visual baseline for the replacement homepage and must not be removed or redesigned without a separately approved task. The previous photographs must not direct or be reused in the replacement design without explicit authorization.

The generated authentication flow remains intact and now includes the approved, limited Phase 02D admissions-applicant slice. No student, parent, teacher, staff, alumni, administrator, formal-application, decision, or broader school-domain model has been added.

## Accepted governance changes

- KSP-009 is marked Superseded.
- KSP-010 adopts `docs/DEVELOPMENT_CONTRACT.md` as the permanent contract.
- KSP-011 records the replacement-homepage asset policy and preserves Phase 01A as history rather than an approved visual baseline.
- KSP-012 records frontend design authority and the advisory status of installed design skills.
- `AGENTS.md` now requires the contract and enforces pre-task review, change control, verification, continuity, and conflict handling.
- Planning-only roadmap, portal, database, security, and offline-architecture documents now exist and explicitly do not authorize implementation.

## Historical application verification

The following results apply to implementation commit `37d33e78f94313fdebaa593721aed27eeec6594b`. They were not rerun for the documentation milestone.

- Approved asset inspection: all six copied images decode successfully; each returns HTTP 200 from the review server.
- `composer validate --strict`: passed.
- `composer test`: passed Pint, PHPStan with zero errors, and 43 Pest tests with 159 assertions.
- `npm run check`: passed; all 81 files are correctly formatted and 68 source files have no warnings or errors.
- `npm run types:check`: passed.
- `npm run build`: passed with Lora and DM Sans bundled; the optional `fontaine` notice remains non-blocking.
- Focused `PublicHomepageTest`: passed 3 tests with 21 assertions.
- `php artisan migrate:status`: all five generated migrations report `Ran`.
- Browser QA: passed at 1440 × 900 and 390 × 844 with no horizontal overflow; the fee columns render as three columns on desktop and stack on mobile.
- Interaction QA: the Fees navigation item, mobile-menu section scrolling, scroll reveals, and the portal-login route passed. No browser warnings or errors were recorded during the mobile pass.
- Temporary review server `/` and `/login`: HTTP 200.

## Documentation milestone verification

- `npm run check`: passed; all 87 files were correctly formatted and 68 source files had no warnings or lint errors before the core documentation commit.
- `git diff --check`: passed.
- Staged-file inspection confirmed that the core milestone changed only `AGENTS.md` and `docs/`.
- KSP-009 is recorded as Superseded, and `AGENTS.md` references `docs/DEVELOPMENT_CONTRACT.md` as its first required document.
- The planning documents label proposals and unresolved architecture as non-authoritative.
- No Vue, Laravel, route, migration, authentication, styling, dependency, asset, or database file was modified.
- Application tests, type checks, production builds, and browser tests were not rerun because the milestone is documentation-only.

## Environment and database

- PHP 8.5 must be used; the machine-wide shell otherwise selects incompatible XAMPP PHP 8.2.12. On 2026-12-09 the verified Herd executable was `C:\Users\HP\.config\herd\bin\php85\php.exe`, reporting PHP 8.5.13. Put `C:\Users\HP\.config\herd\bin\php85` first on `PATH` for child tools.
- SQLite is the temporary development database at `database/database.sqlite`.
- `.env` exists locally and is ignored by Git.
- Canonical configured URL: `http://keystone-school-platform.test`.
- Working review URL for this handoff: `http://keystone-school-platform.test/`; it returned HTTP 200 on 2026-12-09. The temporary port-8010 server is stopped.

## Outstanding issues and cautions

- The approved refurbishment is integrated over Phase 01L.4 and awaits the user's visual inspection. Additional public pages are not approved or implemented.
- The former Phase 01A visual direction is rejected even though its implementation remains technically functional and preserved in Git.
- Previously supplied school photographs must not be reused for the replacement design without explicit authorization; do not substitute generic stock photography automatically.
- The official supplied crest is approved and integrated at 311 × 328 pixels. Replace it later only with a school-approved higher-resolution source.
- No approved school video, campus/student photography, admissions details, contact details, or social links have been supplied.
- The build's optional `fontaine` notice is non-blocking.
- Repository-wide `npm run check` continues to scan untracked extracted package folders and currently stops on the Phase 01L.4 preview-only malformed `</br>` tag. Do not edit the user-supplied package merely to satisfy the repository-wide scan.
- Phase 02D applicant identity and Phase 03A/03A.1 student activation remain limited slices and do not define the final school access model. Phase 03A.1 adds only the guardian relationship data/policy foundation; guardian onboarding, broader staff roles, alumni, privileged administration, delegation, recovery and wider account-linking remain deferred.
- Phase 03B.3 adds two provisional default-false capabilities, not a final role/permission administration system. No supported UI for granting those capabilities, teacher deactivation workflow or existing-account/multi-role teacher linking flow has been approved.
- Real outbound teacher-invitation mail was not sent during verification; notification content/routing was tested with Laravel's notification fake. Revalidate mail transport, delivery failure handling and expiry configuration in the deployment environment.
- Teacher rosters are grade/session scoped because approved class subdivisions/arms do not yet exist. Timetables and lesson notes remain unimplemented; full offline synchronization and invasive proctoring remain deferred. Phase 03B.3A attendance, Phase 03B.4 authoring/import, Phase 03B.5 approval/scheduling, Phase 03B.6 attempts, Phase 03B.7/03B.8 marking, Phase 03B.9 results and Phase 03B.10 monitoring are limited implemented slices described above.
- Phase 03A.1 currently accepts full admission years from 2000 through 2099 so the two-digit registration-year segment is unambiguous. Confirm a century/import policy before supporting historical pre-2000 student records.
- Phase 03A.1 leaves the original `student_reference` column populated alongside the permanent registration number for compatibility. The new identity columns are nullable only to preserve any previously created Phase 03A records; a deployed database with such records would need an approved remediation/backfill before those accounts use the refined workspace.
- The production database remains undecided. Re-verify transactions, locking, indexes, mail delivery, and migration behavior against the eventual production database before deployment.
- No staff admissions review, email notification on draft/submission, formal application, document upload, requirements catalogue, decision workflow, retention policy, or privacy notice has been approved or implemented.
- No fee amounts, payment terms, discounts, availability, or payment workflow are approved or implemented. The historical Phase 01A fee work is not rendered by the Phase 01L.4 homepage.
- Final production database, identity/authorization architecture, module boundaries, and offline-exam implementation remain undecided.
- The user-supplied asset repack, Phase 01B package, Phase 01L.1 review ZIP, Phase 01L.4 ZIP/extracted folder, and unrelated `BATCH-removebg-preview.png` files remain untracked and must not be deleted or committed without explicit instruction.

## Next task boundary

Phase 03B.10 is locally verified. The smallest recommended next milestone is an explicitly approved operational workflow for resolving examination problem reports, if school operations require it. This is a recommendation, not authorization. Monitoring remains observation-only; no force-submit, reset, reopening, time extension, answer inspection, proctoring or separate monitoring role is authorized by this handoff.

## Phase 03B.10 handoff

- Implementation report: `docs/PHASE_03B10_EXAM_MONITORING_RESULT.md`.
- Added protected route `/admin/examinations/monitoring` and student heartbeat route `/student/examinations/attempts/{attempt}/heartbeat`.
- Authorization is verified administrative access plus the explicit `can_approve_examinations` capability through the `monitor-examinations` gate. Unauthenticated, unverified and ordinary staff accounts remain denied.
- The dashboard derives eligible, started, in-progress, submitted, not-started and attention totals from unique server records. Student rows distinguish not started, recently connected, stale contact, submitted, finalized-by-deadline and requires-attention states.
- Heartbeats update only server `last_activity_at`; deadline handling remains server-controlled and submitted attempts cannot continue updating monitoring state.
- Verified on repository HEAD inspected before this milestone: focused 3/46, full 238/2,545 (one existing warning), PHPStan 0, scoped Pint passed, TypeScript passed, production build 3,773 modules. `npm run check` remains blocked by the unrelated untracked malformed preview package documented in the result report.
- Authenticated browser capture at 1440/768/390 remains a review follow-up because no approved seeded credentials were supplied; automated feature/Inertia tests use synthetic isolated records only.

## Phase 03B.11 handoff — offline CBT continuity

- Implementation is present in the actual Laravel application as a bounded extension of the existing CBT attempt workflow. No second authentication system, examination engine, monitoring system, or frontend framework was introduced.
- Added `database/migrations/2026_12_11_000028_create_examination_offline_sync_tables.php`, `app/Models/ExaminationAnswerSyncOperation.php`, `app/Models/ExaminationSubmissionIntent.php`, and `app/Services/OfflineExaminationSyncService.php` for idempotent answer operations and receipt-backed submission intents.
- Added the protected preparation/synchronization routes and controller actions, the IndexedDB composable at `resources/js/composables/useOfflineExam.ts`, restricted `public/examination-sw.js`, and the student attempt status/recovery UI.
- The server remains authoritative for identity, eligibility, approved version, deadlines, accepted answers, submission, marking and results. Answer keys, marking data, results and unrelated assets are not cached.
- The UI distinguishes Saved Locally, Synchronized, Conflict and server-confirmed Submitted. Submission intent remains pending until a server receipt is returned.

### Verification recorded for this checkpoint

- Focused offline tests: passed, 5 tests / 23 assertions.
- Full Laravel suite: passed, 243 tests / 2,568 assertions; one existing warning remains.
- PHPStan under `C:\Users\HP\.config\herd\bin\php85\php.exe`: passed with zero errors.
- `npm run types:check`: passed.
- `npm run build` with Herd PHP 8.5 on `PATH`: passed. Existing non-blocking `fontaine` notice and unresolved runtime media path remain documented.
- Repository-wide `npm run check` is not claimed: it scans an untracked user-supplied Phase 01L.4 preview package containing malformed preview-only `</br>` markup. The package was preserved unchanged.
- Authenticated browser/device offline QA was not completed because no approved seeded credentials, supported-browser/tablet matrix or graphics-tablet test device was supplied. This checkpoint is not pilot-ready or production-ready.

### Current repository state and next task

- Branch: `main`.
- Latest verified implementation commits: `4570769` (`feat(examinations): add offline CBT continuity`) and `071afc9` (`fix(examinations): preserve offline deadline finalization`).
- Repository HEAD inspected before this checkpoint: `62b2caf` (`docs(examinations): record eligibility fix`). The implementation checkpoint is local only; no remote is configured and nothing was pushed or deployed.
- Preserve all untracked user packages/assets. Do not stage them.
- Next approved task: complete the supervised offline CBT reliability pilot plan and supported browser/device validation, or obtain a separate approval for the next CBT capability. Do not broaden caching, add a school-local exam server, expose answer keys, or alter the homepage.

## Phase 03B.12 handoff — reliability and device verification

- Result report: `docs/PHASE_03B12_CBT_RELIABILITY_RESULT.md`.
- The previous Laravel suite warning was identified in `tests/Feature/Examinations/TheoryMarkingTest.php` as an unused `LogicException` import and removed.
- Local synchronization was stabilized so newer pending answers remain local when an older operation is acknowledged; acknowledged queue entries are deleted locally after confirmation, and requests remain capped at 50 operations.
- Superseded offline CBT service-worker caches are removed during activation.
- Final verification passed: 243 Pest tests / 2,568 assertions with no warning, PHPStan zero errors, scoped Pint, TypeScript, scoped Vite+ checks and production build.
- Real authenticated browser offline interruption, responsive portal screenshots, shared-device cache isolation and graphics-tablet checks were not completed because approved accounts and hardware were unavailable. No physical hardware result is claimed.
- Pilot recommendation: **not pilot-ready**. Do not deploy, push, or broaden offline caching until the outstanding evidence and recovery procedures are approved.

## Phase 03B.13 handoff — pilot preparation and QA infrastructure

- Result report: `docs/PHASE_03B13_PILOT_PREPARATION_RESULT.md`.
- Documentation checkpoint: `09f6767` (`docs(examinations): prepare offline CBT pilot QA`), based on the verified implementation checkpoint `aac6eff`.
- Prepared `docs/CBT_DEVICE_TEST_CHECKLIST.md`, `docs/CBT_EXAMINATION_RECOVERY_PROCEDURE.md`, and `docs/CBT_PILOT_ACCEPTANCE_CRITERIA.md`.
- The existing isolated Pest fixtures remain the repeatable synthetic backend harness. No persistent login credentials, real school records, browser automation dependency or production configuration was introduced.
- The documents distinguish prepared, executed/passed, blocked and not-executed checks. The 15 pilot acceptance criteria require client evidence plus authoritative server evidence where state changes.
- Real authenticated browser network interruption, responsive screenshots, shared-device isolation, physical graphics-tablet behavior and human-supervised recovery drills remain unexecuted because approved credentials, devices and supervision were unavailable.
- Pilot status remains **not pilot-ready** and **not production-ready**. No push or deployment occurred.

## Startup checklist for the next session

1. Read `AGENTS.md` and `docs/DEVELOPMENT_CONTRACT.md` first, followed by the remaining files in `docs/`.
2. Inspect the current Git HEAD and compare it with Phase 01W implementation commit `bf6a9c419864cd60f3071b4001c9e906c47ce55b` and the later documentation-only audit commit recorded at handoff completion.
3. Ignore and preserve all user-supplied ZIPs, extracted package folders, and unrelated untracked branding files unless the user explicitly changes their status.
4. Verify `C:\Users\HP\.config\herd\bin\php85\php.exe` before running project commands; do not fall back to the incompatible XAMPP PHP 8.2 executable.
5. Recheck the canonical Herd host before starting a preview; use `php artisan serve` only as a temporary fallback.
6. Treat the planning documents as non-authoritative until their decisions are separately accepted.
7. Wait for a separately approved task before implementing guardian onboarding, any additional portal module, offline examination synchronization, invasive proctoring, class arms/timetable, identity-architecture changes or deployment.
