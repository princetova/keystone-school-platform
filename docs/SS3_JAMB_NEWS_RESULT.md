# SS3 JAMB preparation announcement

## LIVE acceptance

Deployed implementation **bb1c9842a4a01fb01c4131f72961f8864837cd0a**, branch **codex/public-polish-performance**. The announcement is live at https://keystonebritish.org/news#ss3-jamb-preparation. Earlier local/pending statements below are historical.

- Final production build: **3839 modules / 24.96 seconds**. Scoped checks and **339 Pest tests / 3388 assertions** passed. No PHP source changed, so PHPStan was not rerun for this content/CSS-only increment. UI skill searches found no exact external-link match; general accessibility defaults and existing approved styles were used.
- Actual rendered live checks at **1440 and 390px**, local checks at **1440/768/390px**: no horizontal overflow, correct link/heading, mobile stacking, glass CTA computed blur(12px) saturate(1.2). Keyboard Tab reached the CTA with a visible focus outline and 56.6px target height. **Enter on the real live link opened a new tab** rendering Keystone JAMB CBT Community over HTTPS. Its account/practice workflows were not tested or changed.
- **20/20 HTTP route/access checks passed**, including seven public pages, enquiry and private-service restrictions. All **226 deployed file hashes** matched. External real GET bodies for main JS plus News JS/CSS matched their tested hashes and retained immutable static caching. Existing stories, photographs and videos were preserved.
- Package **Keystone_News_JAMB_bb1c984.zip**, **1139774 bytes**, SHA-256 **77a7c1b6af72c105799a2be375b8043a7c3512ea1fd0d0453cb8aa9cad1f2032**. Only two application source files plus generated build assets were uploaded; no media, dependencies, .env, credentials or private data. Baseline source/manifest drift checks passed. Old hashed assets remain; manifest switched last. Root .htaccess changed only its release marker.
- Recovery **/home/keysdhsd/keystone-news-jamb-recovery-20261217T212319Z**; rollback-check passed for **151 saved files**, no rollback performed. Production remained **46 migrations / 4 enquiries**, public-only restrictions, enquiries enabled and sendmail; private .env hash unchanged; **zero deployment database writes or migrations**. DNS, email, certificates, admissions, authentication and private portals remain untouched.
- An initial browser navigation timed out; fresh observation confirmed the hydrated announcement, followed by successful actual link activation. No captured browser-console error. This is not a site-speed benchmark.

Rollback only if needed:

```bash
python3 /home/keysdhsd/deploy_news_jamb.py rollback-check
python3 /home/keysdhsd/deploy_news_jamb.py rollback
```

Evidence: C:/Users/HP/Documents/ChatGPT/KeystoneBritishSchools/release03-jamb-evidence. Package/helper: sibling release03-jamb-deployment folder. Final documentation-only HEAD is recorded separately in LIVE_CHECKPOINT.json. No Git push or additional feature work.


17 December 2026. Owner requested a link to the school's separate JAMB preparation website in News & Events. Inspected repository HEAD c25c0df51710bc189bc160b3b349d2490bb6bccd, branch codex/public-polish-performance; existing live implementation 24287c6a05084e7806b449730c0f89f9d9075d5a. Existing unrelated work and approved pages remain preserved.

## Implementation

- NewsEventsIndex.vue: compact SS3 announcement immediately after the Chronicle rail and before the existing excursion story. Accessible heading, descriptive link and visible separate-site/new-tab notice.
- keystone-reference-news-events.css: namespaced, sharp-edged navy/gold announcement with readable glass CTA and stacked small-screen layout. Anchor offset accounts for the sticky header. No image, video, existing story, route, controller, database, authentication or dependency changes.
- Destination: https://keystonebritishjambcbt.infinityfree.io/ opens with target=_blank and rel=noopener noreferrer; no iframe, embedded account flow, single sign-on or private-data transfer is introduced.

The destination actually rendered over HTTPS with the Keystone crest, SS3 study programme, account creation and sign-in controls. Its internal practice, progress and account workflows were not tested or changed, and no student account was created. Its own claims are not new verification of the unreleased Laravel CBT system. An initial browser navigation timed out; a fresh observation confirmed the loaded site. The web text lookup could not fetch this InfinityFree site, so browser verification was used.

## Verification

- TypeScript passed.
- Scoped Vue lint and Vue/CSS formatting passed. The first lint attempt hit a sandbox restriction on Vite's temporary config under the existing node_modules junction; the authorized rerun passed. No dependencies were installed.
- Complete Pest suite passed: **339 tests / 3388 assertions**, duration 152981ms, in-memory SQLite and array mail.
- Production build passed; final announcement CSS/build and responsive evidence are recorded below after acceptance.
- The earlier full frontend formatting check has 82 unrelated unchanged-file issues; this task does not reformat those files or claim to have fixed them.

## Deployment state

Local implementation prepared. The separate, guarded frontend-only delta will verify the existing live manifest/source before installation, preserve recovery copies and old build assets, and perform no database writes or migrations. No remote Git push.

## Final local acceptance

The final production build passed (3839 modules). Actual rendered checks at 1440, 768 and 390px found no horizontal overflow. The desktop announcement uses two columns; mobile stacks. Final computed backdrop-filter is blur(12px) saturate(1.2). Keyboard Tab from the preceding story link reaches Open JAMB Practice, with a visible orange focus outline and a 56.6px target height. The announcement has an accessible heading and the external-site/new-tab description. Anchor scroll margin accounts for the fixed navigation. Screenshots and measured evidence are retained in release03-jamb-evidence. No backend source or migration changed; the 339-test regression result applies to the final backend state.
