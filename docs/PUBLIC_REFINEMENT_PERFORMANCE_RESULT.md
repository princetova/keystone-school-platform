# Owner-requested public refinement and performance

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
