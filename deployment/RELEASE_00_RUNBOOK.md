# Release 0 — controlled public website release

Prepared 2026-12-16. This procedure is **not permission to change the live site**. No hosted deployment, backup restore or DNS change has been performed. Retain WordPress until backup restoration and the tested replacement target have been approved.

## Scope and candidate

Use branch `codex/release00-public`, based on approved commit `5fd27f3cc85b6af63f99f2cffede42284c7798a9`. The seven public Vue pages, photos/videos, navigation, typography, reveal interactions and footer are unchanged. Sprint 01 authentication changes and the theory-selection worktree are excluded. The actual Laravel application and existing publishing reads remain; no static-site conversion or second authentication system is introduced.

`RELEASE_PUBLIC_ONLY=true` permits public GET/HEAD destinations, existing published public detail/media routes and `/up`. All other application requests, including login, registration, portals, finance, CBT and publishing management, return a clear 503. An existing privileged account cannot bypass that deployment boundary. The approved Portal Login link remains visually unchanged and leads to the honest unavailable state. **CMS read/query/publication filtering remains operational; remote CMS authoring is deliberately closed in this initial public release.** A separately approved management-access increment is needed before enabling that interface. Do not turn the flag off just to publish a news entry.

No CBT scheduler or queue daemon is required by this public read-only surface. Existing operational code and normal development behavior remain intact when the boundary is disabled in an authorized later release.

## Actual hosting position

Owner reports **Namecheap Stellar Hosting and PositiveSSL**. Official provider documentation supports shared cPanel, selectable PHP through 8.5, MariaDB, SSH/Composer and cron. These are product capabilities, not proof of the owner's exact server configuration. This lockfile's production Symfony dependencies need **PHP >=8.4.1**. Use supported PHP 8.5 for both web and CLI, and run Composer's platform check on the target. Do not downgrade dependencies to fit an old default PHP binary.

Stellar prohibits persistent daemons and cron below five-minute intervals. Consequently this candidate explicitly sets `INERTIA_SSR_ENABLED=false`: Laravel supplies initial HTML and Inertia JSON, and the existing Vue client renders the page. **Full Vue SSR is not active or claimed.** There is no Node SSR service or active examination scheduler. Stellar compatibility for the later full portal/CBT platform is not established by this public launch.

Provider references, checked 2026-12-16:

- [Software/PHP/database versions](https://www.namecheap.com/support/knowledgebase/article/129/22/what-version-of-the-software-is-used-on-your-servers/)
- [SSH in cPanel](https://www.namecheap.com/support/knowledgebase/article.aspx/10040/2210/how-to-enable-ssh-shell-in-cpanel/)
- [Composer](https://www.namecheap.com/support/knowledgebase/article.aspx/9977/29/how-to-install-composer-on-shared-servers/)
- [Resource/daemon restrictions](https://www.namecheap.com/support/knowledgebase/article.aspx/157/22/do-you-have-any-server-resource-restrictions/)
- [Cron restrictions](https://www.namecheap.com/support/knowledgebase/article.aspx/9453/29/how-to-run-scripts-via-cron-jobs/)
- [Laravel deployment requirements and public web root](https://laravel.com/php/docs/13.x/deployment)

Additional hosting is not yet justified. First verify account capacity, extension availability and safe document-root mapping. If Stellar cannot expose only Laravel's public directory without touching WordPress, ask support for an isolated vhost/root arrangement before considering a different application host. Keep domain registration at Namecheap in either case. Do not purchase anything automatically.

## Owner/support information needed

Open **Namecheap → Hosting List → Stellar → Go to cPanel**. No passwords, keys or recovery codes are needed in chat. Obtain:

1. Server hostname, account plan, free disk/inodes and current usage. Tracked approved media alone is **980,328,072 bytes across 211 files**; allow additional space for application/vendor, old WordPress, candidate tar, backups, temporary extraction and rollback.
2. Web PHP and CLI PHP versions/path; required Laravel extensions plus PDO MySQL, ZIP and actual Composer platform results. Native cURL, DOM, Fileinfo, Mbstring, OpenSSL, PDO/MySQL, Session, Tokenizer and XML must be available.
3. SSH/Manage Shell status and a secure account-access method approved by the owner. Do not paste credentials into chat or commit them.
4. Actual WordPress document root and DB name; full backup/export and restoration procedure.
5. Whether `preview.keystonebritish.org` can have a **separate document root ending in this application's `/public`**, outside the existing WordPress tree. Confirm how the main domain's document root can later switch safely. Never expose the Laravel project root or work around this by putting the whole app under public_html.
6. Separate staging and production MySQL/MariaDB databases/users, PHP storage/cache permissions and any ModSecurity/resource limits.
7. HTTPS for preview. Current public TLS inspection shows the existing certificate covers apex and www, expires 2027-03-01, and **does not list preview**. Confirm suitable staging certificate issuance/installation; do not assume PositiveSSL is a wildcard.
8. Directory Privacy/HTTP authentication for staging and restricted backup locations. `noindex` is not access control.

Suggested support request:

> We have Stellar Hosting for keystonebritish.org and must preserve its current WordPress files/database/email. We are preparing a Laravel 13/Vue/Inertia public-only site requiring PHP 8.4.1+ (preferably 8.5), its extensions and Composer. Please confirm web/CLI PHP paths, SSH, free capacity, MariaDB, a separate preview.keystonebritish.org vhost whose root is the new application's public directory outside WordPress, HTTPS and Directory Privacy for preview, and a later reversible main-domain document-root switch. No Node daemon or minute cron is requested. Do not change DNS, WordPress or the live document root yet.

## WordPress preservation — required before replacement

1. Record current cPanel Domains/document roots and DNS Zone Editor records, including www, MX, SPF, all DKIM selectors, DMARC, CAA, verification and mail/autodiscover records. Save a full zone export where possible. Public observations are a partial inventory only.
2. Use cPanel Backup/Backup Wizard to download a complete home/files backup and the correct WordPress database export. Verify the database name privately from wp-config.php. Include hidden files, wp-config.php, wp-content/uploads, plugins, themes and custom files; do not place downloadable archives in a public directory. Keep private copies off-host with timestamps and SHA-256 hashes. Do not cancel hosting.
3. Export all published WordPress URLs/content, sitemap pagination, school contact/address/admissions information and media inventory. The local public HTTP snapshot is supplementary; it does not include all private files, database rows or uploads.
4. Restore copies into a separate protected test location/database, without overwriting WordPress. Verify home/inner pages, permalinks, media, plugins and authorized admin access; record the restore test and responsible person. An archive that merely opens is not a verified restore.
5. Just before cutover, freeze editorial changes by agreement and take a fresh coherent file/database backup. Keep the original files/database, certificate, vhost and subscription available for rollback.

Do not run `migrate:fresh`, `db:seed`, `migrate --seed` or arbitrary database imports on WordPress or the normal Keystone database.

## Reproducible local artifact

Build from the reviewed, clean candidate commit. Fresh-checkout order matters: Wayfinder types are generated by the frontend build.

```powershell
npm ci
$env:VITE_APP_NAME='Keystone British Schools'
npm run build
npm run types:check
& '.\deployment\build-release.ps1' -OutputDirectory 'C:\PATH\OUTSIDE\SOURCE\release-artifacts'
```

The helper archives committed runtime source/media plus the exact compiled `public/build`. Its sidecar records full commit, SHA-256 and size. It excludes `.env`, databases, vendor, node_modules, Git, QA credentials, source tests and investigation artifacts. Composer dependencies are installed from the unchanged lockfile on the actual target, rather than uploading Windows native tooling or dev packages. Record PHP/Composer/Node versions, package-lock/composer-lock and the produced artifact hash for each release. This does not promise byte-identical timestamps across machines.

Local tests need a generated **temporary test-only APP_KEY** and their configured in-memory SQLite database. Do not copy the main application's .env or any QA database to reproduce tests. Production keys must be generated separately on the production server.

## Staging setup — pending secure target access

After target approval, create only the separate preview location/database. Never extract into WordPress. Ask support to map the web root to `.../releases/RELEASE_ID/public` and confirm that `.env`, vendor, storage and project source cannot be downloaded. Install server-side Directory Privacy/basic access protection **before** publishing the staging hostname, and use `RELEASE_NOINDEX=true` for dynamic responses plus equivalent server headers for static files. Verify unauthenticated requests are denied.

Extract the verified artifact into the private application location. Create `.env` on the server from `deployment/release00.env.example` using actual private DB values; set `APP_ENV=staging`, `APP_URL=https://preview.keystonebritish.org`, unique key and `RELEASE_NOINDEX=true`. APP_DEBUG remains false. Use a separate production-compatible MariaDB/MySQL database, never the local QA SQLite file. No seeders run. Review the 45 existing migrations and `migrate --pretend` against this empty target, then apply only after approval. No theory-selection migration is included. Import only separately reviewed approved public CMS records and matching private media, preserving their ownership/provenance; never import the local school/QA database wholesale.

With the provider-confirmed PHP binary and Composer path (placeholders below are **not commands already run on hosting**):

```sh
"$PHP_BIN" /PRIVATE/PATH/composer.phar install --no-dev --prefer-dist --optimize-autoloader --no-interaction
"$PHP_BIN" /PRIVATE/PATH/composer.phar check-platform-reqs --no-dev
"$PHP_BIN" artisan key:generate --force
"$PHP_BIN" artisan migrate --pretend --force
# Review the target, backup, SQL and owner authorization before the next command.
"$PHP_BIN" artisan migrate --force
"$PHP_BIN" artisan config:cache
"$PHP_BIN" artisan route:cache
"$PHP_BIN" artisan view:cache
"$PHP_BIN" deployment/preflight.php
"$PHP_BIN" artisan schedule:list
```

Never regenerate a key on an existing environment; the key command above is for the new empty target only. Give the appropriate web/CLI account write access to storage/bootstrap-cache; never use blanket 777. Keep `.env` readable only by the necessary account. There should be no Vite hot file, broad public storage symlink, operational scheduler or worker. MAIL_MAILER stays log until delivery is approved; private forms are closed. Logs need restricted access, rotation and an agreed error/uptime-monitoring recipient. No live external notification integration is configured by this package.

Run a readonly DB connection check and preflight; verify tables/migration status and zero synthetic/student/attempt records. Test seven public routes, published/unpublished CMS filtering, media authorization, Inertia asset-version responses, images and **all 18 videos** with correct MIME/byte-range/seek behavior, laptop/mobile layouts, navigation, security headers, missing-resource/error handling, HTTPS and server permissions. Verify no mixed content, source/debug leakage or anonymous private access. Test an actual phone through an external network, record load measurements and request owner visual acceptance. Full Vue SSR is explicitly disabled; do not claim it passed.

## Controlled cutover — requires explicit confirmation of tested target

Canonical URL: **https://keystonebritish.org**. Keep www supported with a canonical HTTPS redirect after verifying certificate coverage. If the replacement uses the same Stellar server, a reversible vhost/document-root change may avoid any apex DNS change; confirm actual mapping with Namecheap. Do not overwrite WordPress files to emulate that switch.

If a different target is eventually approved, prepare only the necessary apex A/AAAA and www record changes with their original values/TTLs recorded. Leave nameservers and all MX/TXT/DKIM/DMARC records intact. Existing SPF includes `a`, so an apex address change also changes that mechanism's meaning; have the email administrator verify delivery/authorization. Do not improvise an SPF replacement. Review the full zone before removing or altering anything.

Prepare redirects for old `/about[/]` to `/the-school`, `/admission[/]` and `/admission-2/` to `/admissions`, and `/schoollife/` to `/school-life`. The observed `/school%20life` already returns 404 on WordPress. `/contact[/]` and `/contact-2/` need owner confirmation of the correct new contact/visit destination. Inventory all sitemap/REST pages and approve remaining mappings before cutover. Do not install these proposed redirects blindly on the current site.

Suggested production-only rules (review against actual LiteSpeed/vhost setup; do not apply to preview): redirect www to apex HTTPS, then apex HTTP to HTTPS. Set static-response `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin` and appropriate frame protection. Add HSTS only after both HTTPS names and rollback behavior are verified; do not preload or include unrelated subdomains by assumption.

Owner must explicitly confirm the **tested deployment target, candidate hash, backup/restore evidence and cutover window** before any switch. Then change only the approved mapping, verify external apex/www/mobile/media/private boundaries and email immediately, monitor logs, and retain WordPress for the agreed rollback period. Do not describe local verification as hosted deployment.

## Rollback

Record old document-root/vhost mapping and DNS values before any change. On failure, restore that mapping or the specifically changed A/AAAA/www values, leaving mail/nameservers untouched; restore WordPress files/database only if they were actually altered and only from the verified matching backup. Retain the failed Laravel release/database/logs for diagnosis; do not automatically down-migrate or destroy data. Verify the old site, TLS, media, URL behavior and email externally, and record timestamps. DNS caches may delay recovery; a same-server vhost rollback is preferable where supported.

For later releases: **Develop → Test → Stage → Owner Review → Release → Monitor**. Record commit/artifact hash, target, migrations, results, approval, actual deployment time and rollback target. No future portal or theory branch is implicitly approved by Release 0.
