# Release 0.1 deployment and rollback

**Live deployment verified:** read `RELEASE_01_LIVE_DEPLOYMENT_RESULT.md` for deployed commit 68aeacac89705a52c53f055cbfe8cd843392aec2, actual MySQL/email/browser checks and recovery instructions. Earlier pending states below describe the pre-deploy checkpoint.

Current contact behavior is **KSP-047 click-to-chat**, documented in `RELEASE_01_CLICK_TO_CHAT_CONTRACT.md` and its result report. Meta API setup/approval is not a deployment prerequisite. The parent presses Send in WhatsApp; both recipient actions carry the complete saved enquiry. API flags must remain inactive under the fixed click-to-chat mode. Preserve enquiry/email outboxes, records and the approved website.

The owner has authorized deployment to https://keystonebritish.org after verification. This runbook does not itself establish that deployment occurred. Check `RELEASE_01_ADMISSIONS_RESULT.md` for the actual state and evidence.

## Source and package

Release branch: `codex/release01-admissions`, forked from approved Release 0 commit `bb8541bc29ee8e33903c21b10975a6d4df366bd7`. The canonical `main` worktree, Sprint 01 changes and theory-selection preview are excluded. The exact hosted MySQL identifier patch is reconciled in source: seventeen identifier changes across thirteen existing migrations, without schema field or relationship changes.

The local delta is generated after the scoped commit using:

```powershell
python C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\release01-deployment\create_package.py
```

It contains changed source and the final production Vite build with a per-file SHA-256 manifest. It contains no real `.env`, records, uploads, vendor, node_modules, test credentials or original media. The already-uploaded 990 MB Release 0 archive is not rebuilt or re-uploaded. No dependencies have changed; reuse the existing production vendor.

## Hosting preflight — required before writes

1. Restore the private cPanel session. Use the existing hosting Terminal and File Manager; credentials stay private.
2. Confirm `/home/keysdhsd/keystone-preview` is the active private Laravel application, `/home/keysdhsd/public_html` is the live document root, and the application still uses **keysdhsd_ksp0_prod**, never the WordPress database. Inspect current migration status and any records created since Release 0. Never overwrite `.env`, APP_KEY or database contents from the package.
3. Confirm CLI and web PHP 8.5.13 and required extensions, the existing Laravel/public index adaptation, HTTPS handler, certificates and Release 0 restrictions. Inspect the current Composer loader and source drift. Record the pre-deploy manifest and source hashes. Verify the thirteen existing migration files against the hosted compatibility patch, rather than re-running their migrations.
4. Inspect mail configuration without printing credentials. The Release 0 `log` mailer is unsuitable. Select the hosting account's existing real mail transport and an authorized school-domain From address; deliver enquiry notifications to `keystonebritish@gmail.com`. Do not spoof Gmail as the sender. Verify SMTP/sendmail support, current SPF/DKIM and actual delivery evidence without changing DNS or school email settings. If real delivery cannot be established, keep this increment disabled and report the concrete blocker.
5. Leave legacy `ADMISSIONS_WHATSAPP_ENABLED=false`; no Meta token/template or Zapier is needed. Confirm `admissions.whatsapp.mode=click_to_chat`. Verify session-bound, full-detail drafts for both official numbers, the default Line 1 opening, manual Send wording and no reopening loop. Opening a draft is not handset delivery.

## Reversible installation

Create a new private recovery directory under `/home/keysdhsd` with mode 0700. Save the current private `.env` (0600), every file being replaced, a list of new files, production database dump using the existing database credentials privately, the current public build manifest, index/.htaccess and any cron entries. Verify the dump and checksums before proceeding. Preserve the separate WordPress recovery directory `/home/keysdhsd/keystone-release0-recovery-20261216T214616Z` and WordPress database untouched.

Upload only the small delta and checksum into a private directory. Inspect names and reject absolute paths, traversal, symlinks, unlisted entries and mismatched hashes before extraction. Stage privately. Copy application files to the existing private application and versioned build assets to the existing document root. Never replace public_html wholesale. Retain old hashed assets for existing sessions and rollback. Switch the build manifest only once the new assets are present. Do not copy `.env.example` onto `.env`.

Use the existing PHP binary for Laravel commands:

```bash
cd /home/keysdhsd/keystone-preview
/opt/alt/php85/usr/bin/php artisan migrate:status
# Review: only the two additive Release 0.1 migrations should be pending.
/opt/alt/php85/usr/bin/php artisan migrate --path=database/migrations/2026_12_17_000034_create_admission_enquiry_management.php --force
/opt/alt/php85/usr/bin/php artisan migrate --path=database/migrations/2026_12_17_000035_add_parts_to_admission_enquiry_notifications.php --force
/opt/alt/php85/usr/bin/php artisan migrate:status
```

The migrations add three enquiry/outbox/audit tables, a default-false staff capability, and two notification-part metadata columns with a per-part unique index. They perform no school-record backfill or role grant. Never run `migrate:fresh`, `db:wipe`, seeding or migration rollback in production. The current click-to-chat refinement requires no additional schema or Meta template. Read `RELEASE_01_CLICK_TO_CHAT_CONTRACT.md`.

Privately merge the verified environment values: `ADMISSIONS_ENQUIRIES_ENABLED=true`, `ADMISSIONS_NOTIFICATION_EMAIL=keystonebritish@gmail.com`, the real mail transport/authorized From address, and WhatsApp disabled if unconfigured. Preserve APP_KEY, database credentials, APP_URL, production settings, HTTPS, secure cookies, `RELEASE_PUBLIC_ONLY=true`, `RELEASE_NOINDEX=false` and SSR disabled. No unrelated portal is released.

```bash
/opt/alt/php85/usr/bin/php artisan config:cache
/opt/alt/php85/usr/bin/php artisan route:cache
/opt/alt/php85/usr/bin/php artisan view:cache
```

After validating the command and private logging, add this bounded outbox retry to the existing crontab without overwriting other jobs:

```cron
* * * * * cd /home/keysdhsd/keystone-preview && /opt/alt/php85/usr/bin/php artisan admissions:deliver-notifications --limit=10 >> storage/logs/admissions-delivery-cron.log 2>&1
```

Run this once to verify the real command before installing its cron entry:

```bash
/opt/alt/php85/usr/bin/php artisan admissions:deliver-notifications --limit=10
```

No persistent worker or CBT scheduler is required. Retain the outbox/audit even when a provider fails. Production private files and application directories remain outside public_html.

## Staff access

Do not invent admissions identities or bypass verification. Once the owner identifies an authorized staff email, use the existing Fortify password-setup flow through this narrow console command:

```bash
/opt/alt/php85/usr/bin/php artisan admissions:invite-staff 'OWNER_APPROVED_STAFF_EMAIL' --name='Keystone Admissions' --issue-access
```

That is a placeholder, not an issued account. The recipient privately sets their password, signs in at `/login` and verifies their email. No broader administrator/portal privileges are granted. Existing non-capable accounts are not silently upgraded. Management URL: `/admin/admission-enquiries`.

## Live acceptance

Verify all seven public pages, approved photos/video availability, navbar/footer, admissions interactions and responsive widths. Submit one clearly labelled synthetic enquiry through the real HTTPS form, inspect its committed encrypted row/reference, duplicate replay behavior and separate outbox states. Verify the real message at the school mailbox or obtain final recipient-server delivery evidence, recording which observation was made. SMTP acceptance alone is not an inbox receipt. Test invalid input, missing CSRF, rate limiting, no-store/noindex private responses and anonymous management denial without flooding the mail transport.

Confirm `/register`, student, parent, teacher, staff, general administrator, applicant-account, finance and CBT routes still return the restricted-release response. `/login` is intentionally available only for the new admissions staff capability; other accounts cannot use it to enter closed services. Verify complete drafts for both numbers and explain that the parent presses Send. Opening a draft is not handset delivery. Keep all synthetic records labelled and preserve them as verification evidence until the owner approves retention/disposal.

## Rollback

If a critical check fails, disable `ADMISSIONS_ENQUIRIES_ENABLED`, restore the saved application files, private `.env` and public build manifest, and rebuild configuration/routes/views with the same PHP binary. Remove only the exact newly added cron entry. Leave old and new hashed assets in place. **Do not drop or roll back the new tables or restore a database dump over newer enquiries.** The old release safely ignores the additive schema and preserves captured submissions for recovery. Verify all seven pages and Release 0 private restrictions again. WordPress recovery remains available separately if the entire Laravel deployment requires reversal; do not invoke it for an isolated admissions issue without first trying the scoped release rollback.

Record the deployed commit, package hash, private recovery directory, migration count, provider evidence and any outstanding owner onboarding/API settings in the result report. Do not push remotely.
