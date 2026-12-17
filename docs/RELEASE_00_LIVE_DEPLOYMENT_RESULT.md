# Keystone Release 0 — live deployment result

Live URL: **https://keystonebritish.org/**

Cutover: **2026-12-16 23:12:22 Africa/Lagos** (22:12:22 UTC). Verification continued on 17 December. The owner's explicit live-deployment authorization superseded the earlier staging-only instructions. No preview acceptance gate or production DNS change was introduced.

## Release identity and deployment changes

Approved source branch: `codex/release00-public`.

Approved base commit: **bb8541bc29ee8e33903c21b10975a6d4df366bd7**. This remains the local branch HEAD. No commit, push, merge or unapproved feature integration was performed.

The hosted tree is this approved source **plus an identifier-only MySQL compatibility patch and deployment configuration**. It must not be described as a completely unmodified checkout of that commit. MySQL rejected automatically generated index names longer than 64 characters. Seventeen index/foreign-key names in thirteen existing migrations were given explicit shorter names. Columns, relationships, constraints and application behavior were preserved. The exact patch is retained on the server and reproduced locally:

`C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\release00-live-evidence\mysql-identifier-compatibility.patch`

Patch SHA-256: `9d0feef15388c070a9273120a6e9a2bb02b04f1aba2ed0aa544d356a6f24b6fe` (matched the server copy).

The approved public Vue components, CSS, photographs and videos were not redesigned or edited. Production-only Composer dependencies were reused; no server Composer update or frontend rebuild was required.

The existing 990,014,332-byte archive was reused without rebuilding or re-uploading:

`/home/keysdhsd/keystone-release00-staging-bb8541bc29ee.tar.gz`

Archive SHA-256: `e35cf191993a6e1546af866cb78c2a379360860c6c865f98ad63b9ee89c39688`.

## Production layout and configuration

- Private Laravel application: `/home/keysdhsd/keystone-preview` (the existing extracted directory; its historical name is retained).
- Main-domain document root: `/home/keysdhsd/public_html`.
- Only public assets and Laravel's public entry point are in that document root. `.env`, vendor, application source, private storage and logs remain outside it.
- The deployment entry point uses absolute private application paths and sets Laravel's public path to the actual document root.
- The production `.htaccess` selects PHP 8.5, retains Laravel rewrites, enforces HTTPS/apex canonical URLs, disables directory listing, protects sensitive filenames and adds security/release headers. Staging Basic Auth and staging noindex headers were excluded from this main-domain copy.
- `.env` is private, mode `0600`, with a new server-generated application key and database password. No secrets were sent through chat or committed.
- `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://keystonebritish.org`, `RELEASE_PUBLIC_ONLY=true`, `RELEASE_NOINDEX=false`, `INERTIA_SSR_ENABLED=false`.
- Encrypted secure file sessions, private file cache/storage, synchronous queue, log-only mail and disabled attendance enforcement are retained for this public-only release.
- Production `robots.txt` permits public indexing; `sitemap.xml` lists the seven public pages. JavaScript rendering remains the accepted shared-hosting configuration; a Node SSR daemon was not introduced.
- DNS, school email, certificates, vhost document-root paths and aliases were not changed. The cPanel domain-status field now reflects the deliberate canonical HTTPS redirect; this is not a document-root or DNS change.

The account's selected PHP was changed from 8.3 to 8.5 to make CloudLinux's selected extension configuration available. WordPress was explicitly pinned to PHP 8.3 before that change and was verified to return HTTP 200 before cutover. Its retained live root includes that handler for recovery. The rollback helper also restores the account PHP selection to 8.3.

## Database and migrations

New dedicated production database: **`keysdhsd_ksp0_prod`**. New dedicated user: `keysdhsd_ksp0`, scoped to the new Laravel databases, without WordPress database privileges. Credentials remain only in private server configuration.

Migration SQL was previewed before applying it. The initial new schema, `keysdhsd_ksp0_live`, encountered the oversized-name defect. It contained no application records. Laravel's production destructive-command safeguard refused `migrate:fresh`; that safeguard was preserved. A second new empty database was provisioned and all **44 corrected migrations passed**, with **0 pending**. The initial failed empty schema remains preserved for diagnosis; it is not the live database. No seeder ran.

Final checks confirmed **0 users, 0 student records and 0 examination attempts** in the production schema. WordPress's `keysdhsd_wp153` database was neither migrated nor modified.

## Verification actually performed

| Hosted check | Result |
| --- | --- |
| PHP CLI and web runtime | Both PHP **8.5.13**; all 16 required extensions loaded |
| Required extensions | Ctype, cURL, DOM, Fileinfo, Filter, Hash, Iconv, Mbstring, OpenSSL, PCRE, PDO, PDO MySQL, Session, Tokenizer, XML, ZIP |
| Extraction/source integrity | **1,104 source/public files** matched the approved archive before the documented migration patch |
| Original media integrity | All **211** media files matched the archive |
| Production migrations | **44 applied, 0 pending** |
| PHP syntax | All 13 patched migration files passed lint |
| Laravel production preflight | Passed; config, route and view caches generated |
| Scheduler | No scheduled operational tasks enabled |
| Public pages | Discovery, The School, Academics, Student Life, Admissions, News & Events, Alumni: **HTTP 200**, Inertia documents |
| Private workflows | **20 GET/POST checks** returned the expected **503** public-release restriction |
| Private file paths | `.env`, Composer metadata, `.htaccess`, vendor, logs and Git paths were inaccessible |
| Built assets | **214** manifest-referenced assets fetched and matched byte for byte |
| Media HTTP delivery | **211/211** returned 200 with matching content lengths |
| Video transport | All **21 archived MP4 files** passed initial/tail **206** byte-range and seeking checks, including byte comparison |
| HTTPS/canonical | Certificate-valid apex/www HTTPS; HTTP/www redirects reach the HTTPS apex; HTTP www uses two redirects |
| External client check | Seven versioned Inertia JSON responses returned 200 with the correct Vue component and no authenticated user; six private routes returned 503; release header matched |
| Responsive browser QA | Seven pages inspected at **1440px desktop and 390px mobile**; no horizontal overflow or broken loaded images; 14 page screenshots saved |
| Interactions | Public navigation, mobile menu, Escape-to-close, Discovery intro control and Admissions FAQ verified |
| Post-cutover Laravel logs | **0 new application errors** at the final server inspection |

Browser playback is confirmed for **18 distinct approved page sources**, with nonzero playback times recorded in `browser-video-playback.json`. All eleven Student Life films, including both full presentation parts, were checked in the page; one Chronicle clip was also checked in its page. Six remaining sources were checked individually in Chromium's native media document using their actual hosted URLs, avoiding concurrent playback on the long pages. Native checks include recorded played ranges; several short films played to completion. These checks establish playback and decoding, not that every long recording was watched in full. The archive contains 21 MP4 files; transport checks cover all 21, including three additional archived files outside the 18-source page playback set.

Browser inspection encountered transient stalls while many videos were tested concurrently. The owner closed the stalled verification tabs, and page/mobile checks resumed successfully. Later playback checks use one recording at a time. These interruptions were not treated as proof of a website defect.

The package's earlier local verification remains distinct: **287 Pest tests / 2,854 assertions**, PHPStan 0 errors, TypeScript and production build passed, 101 production Composer packages/0 development packages, 26 browser/navigation checks and 18 local video playback checks. Those were package-preparation checks, not a newly executed production test suite. No destructive test suite or synthetic accounts were run against production. An additional local SQLite compatibility helper was prepared but not run because the documented Herd PHP executable is no longer present; successful hosted MySQL migration is the target-database verification.

## WordPress recovery — retained on the server

Private recovery directory:

`/home/keysdhsd/keystone-release0-recovery-20261216T214616Z`

Its permissions are `0700`. It contains:

- `wordpress-live-root/`: the actual pre-cutover WordPress document root, retained by directory rename.
- `wordpress-files/`: an additional fresh pre-cutover file copy.
- `wordpress-database.sql.gz`: a fresh consistent SQL export; gzip integrity verified, 132,725,905 uncompressed bytes.
- `wordpress-htaccess-before-php`, hosting/domain/DNS/MySQL snapshots and the previous extracted Laravel environment, stored privately.
- `ROLLBACK_TO_WORDPRESS.py`: guarded rollback helper, prepared before cutover. It preserves the Laravel public directory by renaming it, restores the retained WordPress root, restores PHP selection to 8.3, and checks WordPress for HTTP 200. No database drop or Laravel down-migration is involved.
- Source/media verification, migration SQL, compatibility patch, applied-migration status, production preflight, live route/media/security results and `final-server-verification.json`.

Existing full-account backup also retained:

`/home/keysdhsd/backup-12.16.2026_13-36-33_keysdhsd.tar.gz`

Its gzip/tar integrity passed, with 33,534 entries including WordPress files/uploads and SQL. No private backup download to the laptop was required.

Emergency rollback command, to be used only when restoration is intended:

```bash
python3 /home/keysdhsd/keystone-release0-recovery-20261216T214616Z/ROLLBACK_TO_WORDPRESS.py
```

The script was reviewed/prepared and the recovery inputs verified. It was **not executed as a live rollback drill**, because the cutover's critical checks passed. Existing WordPress database contents remain available independently of the SQL recovery copy.

## Evidence and remaining boundaries

Local evidence directory:

`C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\release00-live-evidence`

It contains the desktop/mobile screenshots, mobile navigation and presentation playback captures, responsive observations, video playback observations, exact compatibility patch/map and reproduction helper. No production credentials or school records are in these evidence files.

This is a public-website deployment. Sign-in, registration, applicant submission, portals, administration, finance, publishing management and CBT deliberately remain unavailable. No student pilot, production portal rollout, mail delivery, physical-phone acceptance, load test or independent WordPress restoration drill is claimed. Private portal/CBT source is preserved; uncommitted Sprint 01 and theory-selection work was not merged or deployed.

Follow-up: separately review/checkpoint the MySQL identifier patch into an approved development/release change before a future deployment. Do not re-extract the original archive over the configured live application or overwrite the private production environment. Hosted page, responsive, access-boundary, media-transport and 18-source browser playback checks are complete; the broader operational portal rollout remains outside Release 0.
