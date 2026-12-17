# Release 0.1 live deployment result

Verified 17 December 2026 at https://keystonebritish.org. Public enquiry: https://keystonebritish.org/admissions/enquiry.

## Deployed source and scope

Branch **codex/release01-admissions**. Deployed implementation: **68aeacac89705a52c53f055cbfe8cd843392aec2**. This includes click-to-chat checkpoint f2afdf0d0deff52ee824acb92276330c28d62c3e and the verified MySQL migration correction. Release 0 remains preserved at bb8541bc29ee8e33903c21b10975a6d4df366bd7. The separate final documentation checkpoint is not an application redeployment; distinguish repository HEAD from the deployed implementation.

The 1,288,883-byte delta SHA-256 is **75f2db7f6d034fa81d3deb819aff4f81c97ad4140395a0f0de345c5f085e56cc**. Its 289 source/build files were ZIP-tested and hash-verified before extraction and after installation; zero final mismatches. No media archive was rebuilt or uploaded. Existing production vendor was reused; no dependency change. See RELEASE_01_CHANGED_FILES.md for the exact cumulative source list. Original media, shared header/footer/layout, public design, canonical Sprint 01 work and other branches were preserved. No push.

Private app: /home/keysdhsd/keystone-preview. Public root: /home/keysdhsd/public_html. Production database: **keysdhsd_ksp0_prod**. PHP CLI: /opt/alt/php85/usr/bin/php, 8.5.13. The existing verified PHP 8.5 web handler was preserved. APP_KEY/database credentials stayed private; .env remains mode 0600 outside public_html. Production URL/HTTPS, debug false, RELEASE_PUBLIC_ONLY=true, RELEASE_NOINDEX=false, SSR disabled and secure sessions were preserved. No DNS, school-email routing or certificate change.

## Working public journey

The approved Admissions page links to the responsive enquiry form. Apply Online honestly remains unavailable. Submission validates consent/contact fields, rejects spam/rate abuse, encrypts and commits a unique reference and durable independent email outbox. Retries reuse the same enquiry. The receipt opens a full draft for **08032200728**; a separate complete-draft action targets **07072055517**. The parent must press Send inside WhatsApp; both conversations require separate sends. Back/refresh do not reopen the draft automatically. Review/copy remains available if WhatsApp is closed. No Meta API request, token, approval or Zapier is needed; manual notification metadata never claims delivery.

A real mobile-width browser submission produced **KSE-261217-ZHTJD5RHEN**. Both official WhatsApp share pages displayed every submitted field and full message. Copying preserved the complete text. Browser Back and refresh retained the saved receipt without reopening. Mobile navigation worked using Enter and Escape, returning focus to its toggle. No browser console errors were observed. No WhatsApp Send was pressed and no handset receipt is claimed.

The new narrow admissions staff register/status/audit and retry flow is implemented and authorization-tested. The production database still has **zero users**: no real staff identity, credential or capability was invented. An owner-identified authorized staff recipient is required for console-only invitation, private password setup and verified-email access. The existing protected management route redirects anonymous users to staff sign-in. General student, parent, teacher, staff, administrator, applicant registration and CBT services remain closed.

## Database and installation

Verified baseline: 44 migrations, zero users, no enquiry table. Backups completed before writes. Migration 000034 added enquiry/outbox/audit tables and a default-false staff capability. Initial 000035 hit MySQL error 1553: dropping an index still used by a foreign key. Its metadata columns had been added; the form remained disabled. The corrected migration creates the replacement index first and safely resumes partial DDL, preserving the foreign key and all data. No foreign-key disabling, table reset, seed, down migration or database restore was used. Hosted retry passed: **46 migrations**.

Final database verification: **3 labelled synthetic enquiries**, encrypted contacts, **3 accepted email outboxes**, **6 manual_required WhatsApp rows**, zero users. Duplicate HTTP submissions did not add records or resend accepted mail. Invalid/spam/CSRF/rate-limit probes created no additional valid submissions. Keep the synthetic records as verification evidence; no cleanup deletion is authorized here.

Configuration, route and view caches were rebuilt successfully. A bounded once-per-minute admissions:deliver-notifications --limit=10 cron was installed, preserving existing entries. No general portal/CBT scheduler or persistent worker was enabled.

## Email verification

MAIL_MAILER=sendmail, /usr/sbin/sendmail -bs -i. School-domain sender **admissions@keystonebritish.org**, recipient **keystonebritish@gmail.com**; no Gmail spoofing, Resend secret reuse or mailbox creation. Existing SPF, DKIM, DMARC and PTR were all reported VALID in cPanel without modifying DNS.

cPanel Track Delivery recorded **four successful remote deliveries** (one transport probe plus three synthetic enquiry notifications), all Result Accepted via dkim_remote_smtp to gmail-smtp-in.l.google.com. Latest actual enquiry Exim ID: **1xeE0v-0000000GETZ-3W8x**, 17 December 2026 17:07:17 Africa/Lagos. Browser enquiry: **1xeDxm-0000000GBOG-1I1Q**. This is recipient-server delivery evidence; mailbox inbox/spam placement and human reading were not inspected. Durable outbox status correctly records provider acceptance rather than inbox receipt.

## Checks executed

- Final complete Pest: **339 tests passed / 3388 assertions**, 34.065 seconds, isolated SQLite.
- Final PHPStan: **0 errors**. Pint passed, including the final migration/test correction.
- TypeScript passed; production Vite build passed (**3838 modules**). The final compatibility correction changed PHP/tests/docs only; frontend output was unchanged.
- Scoped frontend formatting/lint passed; Node handoff tests **4/4 passed**.
- Live HTTPS route checks **20/20 passed**: all seven public pages 200; admissions form and staff login 200; unrelated portals 503; anonymous management redirects to login; .env 403 and unavailable private storage 503, with no private data returned. Hosting denial codes intentionally differ from the local server's 404s.
- Live session/submission/handoff checks **10/10 passed**: receipt, once-only flag, encrypted history, no-store/no-referrer, fixed recipients/full Unicode drafts, duplicate reuse and unrelated-session isolation.
- Live negative checks **7/7 passed**: CSRF 419; invalid fields, honeypot, invalid nonce, invalid email and unaccepted consent 422; excessive requests 429.
- Live asset checks **434/434 passed**: 211 original media + 223 built files. All 21 packaged MP4 files (covering the 18 page videos) returned valid 206 byte ranges without downloading the full videos. One interrupted image HEAD request passed its targeted retry.
- Live enquiry layouts inspected at **1440, 768 and 390 px**: no horizontal overflow, readable labels/privacy copy, working controls and loaded crest. Approved public-page appearance/media were preserved; no new visual redesign was performed.

The first automated header check exposed the hosting .htaccess overriding Laravel's no-referrer policy. The backed-up rule now sets no-referrer globally, strengthening privacy without changing layout, redirects or authentication. X-Keystone-Release now identifies the deployed implementation. See RELEASE_01_HOSTING_HEADERS.patch for the exact two-line adaptation. All affected live checks were rerun successfully. An earlier test used case-sensitive dictionary keys and local-only denial expectations; these test expectations were corrected to inspect the real secure hosting responses.

## Recovery

Private recovery: **/home/keysdhsd/keystone-release01-recovery-20261217T155411Z**. Contains original .env (0600), saved source/build manifest, public index/.htaccess, original cron, verified gzip production database dump, package staging and sanitized verification state. Permissions 0700. The guarded rollback helper's --check passed for **169 saved files**; actual rollback was not executed.

```bash
python3 /home/keysdhsd/keystone-release01-recovery-20261217T155411Z/ROLLBACK_RELEASE01.py --check
# Only if a scoped rollback is needed:
python3 /home/keysdhsd/keystone-release01-recovery-20261217T155411Z/ROLLBACK_RELEASE01.py --restore
```

Rollback restores previous code/config/build manifest and removes only this release's exact cron line; it deliberately retains additive tables, captured enquiries and old/new hashed assets. Never restore a stale database dump over newly received enquiries.

WordPress recovery remains untouched at /home/keysdhsd/keystone-release0-recovery-20261216T214616Z, including its database dump and reversible full-site recovery. No WordPress database or unrelated branch was modified.

## Remaining acceptance / operations

No Meta setup remains necessary for this approved click-to-chat flow. Actual WhatsApp Send/receipt is a parent/device action and has not been claimed. Gmail inbox placement is uninspected, although Google's receiving server accepted the messages. Admissions staff invitation awaits an owner-identified authorized recipient; local synthetic authorization tests are not a claim of an issued live staff account. No additional portal or CBT release is authorized by this increment.

Evidence is retained outside Git at C:/Users/HP/Documents/ChatGPT/KeystoneBritishSchools/release01-evidence, including live-route, handoff, validation, asset and browser JSON, mail-server details and desktop/mobile screenshots. No credentials, private .env or real school records are included in the delta or Git checkpoint.
