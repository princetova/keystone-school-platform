# SS3 JAMB preparation announcement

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
