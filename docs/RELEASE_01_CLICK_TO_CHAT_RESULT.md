# Release 0.1 click-to-chat result

**Live deployment verified:** read `RELEASE_01_LIVE_DEPLOYMENT_RESULT.md` for deployed commit 68aeacac89705a52c53f055cbfe8cd843392aec2, actual MySQL/email/browser checks and recovery instructions. Earlier pending states below describe the pre-deploy checkpoint.

Owner-approved KSP-047, 17 December 2026. Inspected baseline: 9283e3eba106a707987ae43e4cf10a267cfdaf37, branch codex/release01-admissions. Exact checkpoint hash follows in the external deployment manifest.

## Implemented

Save/encrypt the enquiry before receipt; independent durable email outbox to Keystone Gmail; automatically open a full Line 1 WhatsApp draft and offer Line 2 separately. Parents press Send, separately for both conversations. Reference-only browser storage and a one-time server flag prevent reopening loops. Full draft review/copy, private no-store/noindex/no-referrer responses, encrypted Inertia history, session isolation and fixed recipients are enforced. Legacy API flags cannot send in click-to-chat mode. Manual rows never claim delivery. Email failure preserves the enquiry and handoff.

Unicode and message newlines remain intact. A real wa.me redirect probe replaced supplementary emoji with replacement characters, so that text uses the equivalent public api.whatsapp.com/send share page, verified to preserve it. This is a public share link, not the authenticated Cloud API. No token, Meta approval or Zapier is required. URL/encoding tests do not establish handset receipt.

## Verification

- Final complete Pest: **339 passed, 3388 assertions**, 34.065 seconds.
- Final PHPStan: **0 errors**.
- Laravel Pint passed; final changed PHP files also passed formatting.
- TypeScript passed; production Vite build passed, **3838 modules**. The later Unicode fallback changed PHP/tests only.
- Scoped Vue/TypeScript formatting and lint passed.
- Node handoff tests: **4/4 passed**.
- Local real HTTP handoff checks: **11/11 passed**, including both complete drafts, private headers, duplicate reuse, independent email and unrelated-session denial. Synthetic reference KSE-261217-WCVKPOD9RS; array mail; zero external messages.
- Public/restricted HTTP routes: **20/20 passed**. Validation, CSRF, spam, rate limits, authorization and failure regressions are covered in Pest.

An earlier suite overlapped a build and observed temporarily missing Vite files. It was rerun after the build and passed. No unrelated portal correction was required.

## Database and boundaries

No new migration/dependency for this refinement. The cumulative package retains additive migrations 000034 and 000035, with no reset/backfill/privilege grant. Thirteen existing compatibility migrations match the hosted MySQL identifier patch. See RELEASE_01_CHANGED_FILES.md for every cumulative scoped file. Homepage/layout/navigation/media, canonical uncommitted work, the normal database and other branches remain preserved.

## Hosting state at checkpoint

Private cPanel access is restored. Read-only preflight confirms PHP 8.5.13, keysdhsd_ksp0_prod, 44 migrations, zero users, no enquiry table, log mailer, sendmail availability and existing WordPress recovery. **Deployment and real email/WhatsApp receipt are not yet verified.** Continue authorized backups, real mail configuration, small-delta installation and live QA. Never reuse WilliamsLarry credentials or recipient. Staff onboarding awaits an owner-identified authorized email. No push.


## Hosting migration correction

The backed-up installation reached 45 migrations, then MySQL error 1553 prevented dropping enquiry_notification_recipient_unique while it supported the existing enquiry foreign key. No enquiry records existed and the form remained disabled. Migration 000035 now creates the replacement index before dropping the old one and resumes safely when MySQL has already created one or both metadata columns. Its reverse order also preserves foreign-key support. A regression preserves saved enquiry/notification rows while resuming partial metadata DDL and rerunning up(). The final complete suite is 339 tests / 3388 assertions; PHPStan is clean. Actual hosted MySQL retry is recorded separately after execution. No table reset, foreign-key disablement or database rollback is used.

The synthetic mail preflight succeeded through Namecheap sendmail. cPanel recorded success for admissions@keystonebritish.org to keystonebritish@gmail.com via dkim_remote_smtp, recipient host gmail-smtp-in.l.google.com, Result Accepted, Exim ID 1xeDoJ-0000000G18i-1onF. This is remote recipient-server evidence, not a claim of inbox placement. SPF, DKIM, DMARC and PTR were reported valid without changing DNS. Private recovery: /home/keysdhsd/keystone-release01-recovery-20261217T155411Z.
