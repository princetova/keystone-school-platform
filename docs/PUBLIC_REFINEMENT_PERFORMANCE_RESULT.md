# Owner-requested public refinement and performance

## LIVE deployment and acceptance - 17 December 2026

The verified implementation **24287c6a05084e7806b449730c0f89f9d9075d5a** is now deployed at https://keystonebritish.org. The School page is https://keystonebritish.org/the-school. Source branch **codex/public-polish-performance**. The final documentation checkpoint is separate from that deployed application commit; no push was performed.

Delta: **16750082 bytes**, SHA-256 **ce1e1def51e9f4386495dbc89561a360dcc4df55ae5a854a0431b72552a4cf11**. Guarded extraction checked archive integrity, the exact file list, each file hash, paths/symlinks, the current live manifest and changed source hashes. All **251 deployed files** matched after installation. The original PNG hashes also matched the verified originals. No original archive or video was uploaded again.

Recovery: **/home/keysdhsd/keystone-public-refinement-recovery-20261217T204347Z**. Contains saved source/build files, original public .htaccess, staging, hashes and baseline state. Rollback-check passed: **153 saved files**, no database restore. Use the retained helper only if rollback is needed:

```bash
python3 /home/keysdhsd/deploy_public_refinement.py rollback-check
# Restore prior frontend/manifest/cache config only if required:
python3 /home/keysdhsd/deploy_public_refinement.py rollback
```

New assets remain unreferenced on rollback; a newly introduced build-cache file is moved into private recovery rather than deleted. Original media, database records and the existing Release 0/0.1 recovery directories are preserved. A real rollback was not executed.

The baseline and post-install checks both showed **46 migrations / 4 enquiries**, production database keysdhsd_ksp0_prod, public-only restrictions, enquiries enabled and sendmail. **Zero database writes or migrations** were performed by this deployment, and the private .env hash was unchanged. Root hosting .htaccess changed only its X-Keystone-Release marker to the deployed commit. Static cache rules were installed separately inside public/build. DNS, email routing, certificates, authentication and other portals were not changed.

Live acceptance actually executed:

- **20/20 HTTP route checks passed**: seven public pages, enquiry, narrow staff login/anonymous management denial and private-service restrictions. An initial attempt hit a client DNS lookup failure; its retry passed.
- **255/255 asset checks passed**, with no asset retries required: current build assets, all **11 optimized images**, and valid 206 byte ranges for **all 21 original MP4 files**, including the 18 page videos. No full video downloads were needed.
- Static JS/CSS/font responses now return **public, max-age=31536000, immutable**. Manifest revalidation remains enabled. Enquiry responses still return **no-store, private**, **noindex, nofollow, noarchive**, and no-referrer. Ordinary page HTML remains no-cache/private.
- Real GET bodies for the served main JS, The School JS and CSS matched their deployment hashes and correct MIME types, beyond merely checking HEAD status.
- The clean /the-school URL rendered its actual Vue page. At 1440px its height is **8017px**, removed section count is zero, and its admissions link targets /admissions. The glass CTA computed style is **blur(12px) saturate(1.25)**. At 390px there is no horizontal overflow; keyboard activation changed the hero state correctly, and Enter/Escape opened/closed navigation.
- Live 390px Academics and Admissions rendered their headings, all six/four optimized image references and glass CTA styles without horizontal overflow. Student Life rendered its actual live heading/hero after a delayed navigation; do not confuse intermittent browser-control/navigation timeouts with a completed check. The other public routes/assets passed HTTP checks, and all seven pages had already been rendered locally at all three breakpoints as recorded below.
- The same production bundle rendered correctly locally and live. Browser inspection intermittently stalled during navigation, with no captured console error; follow-up observations confirmed the rendered pages. No unsupported claim of a Lighthouse or real-user paint score is made.

Performance evidence: the first post-release external timing sample was variable (about 6-10 seconds for HTML and included a separate DNS failure), so it does **not** prove a whole-page speed percentage. A subsequent hosting-side request measured **21ms** total; curl measured about **31ms to first byte / 31.4ms total**, DNS 0.3ms and TLS 6.3ms. The hosting-side full 201161-byte main JavaScript GET completed in about **6.9ms**. These are single diagnostic samples, not user-network promises. The reproducible improvements are the 13.38MB lossless image saving, deferred offscreen requests, direct mobile art selection, repeat-intro skip and long-lived versioned asset caching.

Live screenshots and JSON evidence are retained outside Git in C:/Users/HP/Documents/ChatGPT/KeystoneBritishSchools/release02-evidence. The production enquiry flow was not needlessly re-submitted or emailed during this frontend release: its full isolated 11-check regression passed, unchanged backend source was preserved, and live privacy/availability checks passed. The owner's preceding confirmation established real email receipt for Release 0.1.

The broad formatting check remains the documented limitation: 82 existing issues in unchanged files, zero modified files in its failure list. Scoped checks, TypeScript, production build, 339-test suite and PHPStan passed as recorded below. No additional feature work, portal release or remote push follows automatically.

Earlier local-checkpoint deployment statements below are historical and superseded by this acceptance section.


17 December 2026. Branch codex/public-polish-performance, forked from documentation HEAD c59784d0eb15a2c6920ae63f099a2e95396fe6e4. Last verified live application baseline: 68aeacac89705a52c53f055cbfe8cd843392aec2. KSP-048 records the exact owner authority; the selected public design remains the baseline outside these scoped refinements.

## Implementation

The School page no longer mounts the duplicate AdmissionsJourneySection or AlumniLegacySection (07 / Admissions and 08 / Alumni). Both standalone public pages and their navigation remain. Its hero admissions link now goes to /admissions; Discovery's legacy admissions/alumni hash handoffs target those dedicated pages. At 1440px, the measured School page height dropped from 10879 to 8017 pixels (2862 pixels / 26.3 percent shorter). No other content section or original photograph is removed.

A public-layout-scoped CSS refinement adds consistent frosted blue CTA surfaces, fine highlights/borders, visible keyboard focus, a softened hero illustration, vision panel glazing and a restrained leadership-copy glass layer. Original spacing, sharp edges and typography remain. Small static layers use 12px blur; the full moving section is not blurred. Existing no-backdrop-filter fallbacks and motion preferences remain supported.

Eleven heavy PNGs (six subject illustrations, four staff portraits, Student Life hero) have lossless WebP delivery copies. Original dimensions, transparency and every visible pixel were checked against the originals. Source PNGs are unchanged, with original and derivative hashes recorded in PUBLIC_REFINEMENT_IMAGE_MANIFEST.json. Combined size: **28921947 -> 15539122 bytes**, saving **13382825 bytes (46.27 percent)** without changing visible pixels. No new stock, generated photography or video is introduced. The originals and all original videos remain available.

The lower-page leadership photo, Admissions portraits and Discovery images/reel photos are deferred. Existing video-on-demand/preload controls are retained. Native picture selection requests the already-approved Discovery mobile artwork directly; repeated JavaScript source rewriting is removed. Repeat visits in a session skip the original 1.55-second introduction; first-visit behavior and Skip control remain. Hidden-tab Discovery animation work is cancelled and resumes on visibility. Existing cinematic reveals/interactions are preserved.

The hosting template docs/deployment/public-build.htaccess applies one-year immutable caching only to fingerprinted static JS/CSS/fonts in public/build, with manifest revalidation. Public/enquiry HTML, sessions, authentication and database responses are outside its scope. Existing media delivery/caching and production security headers are preserved.

## Verification before checkpoint

- Production build passed: **3839 modules**, 38.46 seconds, with VITE_APP_NAME=Keystone British Schools. Built output is generated, not checked into Git.
- TypeScript passed; scoped Vue/MJS lint and formatting passed.
- Complete existing Pest suite: **339 passed / 3388 assertions**, 46.872 seconds. PHPStan: **0 errors**.
- Full npm run check was executed: it reports **82 formatting issues, all in unchanged files**. No modified file is in that failure list. The unchanged portal/test/document formatting is not rewritten in this public task. Capture retained in release02-evidence/full-frontend-check.txt and baseline-formatting.json.
- Real local enquiry regression: **11/11 passed**, including independent email, fixed complete WhatsApp drafts, duplicate reuse and session isolation. Synthetic local reference KSE-261217-MCPEB7OGOI; array mail; no production record or external message created by this regression.
- All seven pages rendered at desktop, tablet and mobile widths (1440, 768, 390): no horizontal overflow or broken completed images in the initial viewport. Header/navigation remains present. Discovery's native smaller-screen artwork was observed at 768px; final mobile artwork/load and interactive checks are recorded in subsequent acceptance evidence.
- School page sections absent and remaining dedicated destinations preserved in the actual rendered Vue page. Glass CTA computed backdrop is blur(12px) saturate(1.25). Desktop screenshots retained outside Git.

## Measurements and limits

Read-only live HTTP baseline measured approximately 1.3-second request round trips from this connection. Images already had seven-day caching and JS/CSS compression was active; the main JavaScript had no explicit cache policy. This is a connection/server round-trip observation, not a Lighthouse or real-user Core Web Vitals claim. Browser inspection does not expose performance timeline entries in its read-only scope, so no fabricated LCP/paint score is reported. Image byte reduction and once-per-session intro behavior are measurable independent improvements; final perceived speed still depends on the visitor's device, connection and hosting latency.

## Deployment state at checkpoint

Local verification is complete as above; this document does not itself claim a live deployment. Next: verify current hosting hashes, preserve a scoped recovery copy, upload only this delta and optimized media, retain old assets, atomically switch the build manifest, apply only the build-directory cache template, and verify the seven live pages, static cache headers, media/video ranges and private enquiry boundaries. No migration, .env change, authentication change, push, DNS change or production record modification is needed.

References: [MDN lazy loading](https://developer.mozilla.org/en-US/docs/Web/Performance/Guides/Lazy_loading), [MDN HTTP caching](https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/Caching). These support deferred media and fingerprinted static caching; the repository's accepted decisions control product behavior.
