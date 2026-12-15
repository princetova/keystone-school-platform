# Phase 01W-F2 — The School visual restoration result

Date: 2026-12-15

Owner acceptance: **PENDING**

## Scope and reference

The approved source was rendered from:

`C:\Users\HP\Downloads\Keystone_Phase01W_Laravel_Backend_Integration_Handoff\reference-site\the-school.html`

The Laravel route remains `/the-school` → `resources/js/pages/public/TheSchool.vue` inside the existing `PublicLayout`. Discovery at `/`, authentication, portals, CBT, database structures and Laravel routes were not redesigned or changed.

## Implemented restoration

- Replaced the shortened The School page composition with the approved long-form sequence: original editorial hero and manifesto, Our School learning-philosophy canvas, vision/mission, school leadership, interactive Academics preview, Digital Learning reader preview, Student Life preview, Admissions preview and Alumni preview.
- Reused the existing Vue components for the interactive Academics, Digital Learning, Student Life, Admissions and Alumni experiences rather than replacing them with static cards.
- Added the missing original vision/mission and leadership presentation styling in `resources/css/keystone-the-school.css`.
- Extended the existing scroll-reveal composable to cover the restored foundation and leadership sections, preserving reduced-motion behavior and listener cleanup.
- Refined the manifesto strip after owner review: reduced its desktop/mobile scale and added a restrained diagonal self-drift; the reduced-motion state disables the drift.
- Kept the verified Director/Proprietress image at `/media/phase01w/branding/Director_and_Proprietress_4K.webp`; no faces or supplied photography were altered.
- Scoped The School’s portal action to the reference navy treatment without changing the shared header implementation or Discovery’s accepted presentation.

## Evidence

All evidence is outside the repository:

`C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\phase01w-f2-the-school-review`

Required side-by-side files exist for desktop, tablet and mobile, including:

- `comparison-desktop-full.png`, `comparison-tablet-full.png`, `comparison-mobile-full.png`
- `comparison-desktop-hero.png`
- `comparison-desktop-vision-mission.png`
- `comparison-desktop-leadership.png`
- `comparison-desktop-academics.png`
- `comparison-desktop-digital-learning.png`
- `comparison-desktop-student-life.png`
- `comparison-desktop-admissions.png`
- `comparison-desktop-alumni.png`
- `comparison-desktop-footer.png`

Matching `comparison-tablet-*` and `comparison-mobile-*` files are also present. The `reference-*` and `current-*` source captures were rendered at identical dimensions with reduced-motion emulation for stable geometry comparison; the separate QA script exercised normal interaction behavior.

## Visual comparison

- Desktop: 1425 CSS px content width, no horizontal overflow. Reference/current body heights were 10,511 / 10,892 px. The hero, manifesto, leadership, navigation, typography and interactive previews align closely; the current long page remains taller primarily because the existing component CSS gives Our School, Academics, Digital Learning and Admissions more vertical space than the reference.
- Tablet: 753 CSS px content width, no horizontal overflow. Reference/current body heights were 13,486 / 13,746 px.
- Mobile: 375 CSS px content width, no horizontal overflow. Reference/current body heights were 13,823 / 13,938 px. The mobile composition remains stacked and readable.
- The original package’s header and current shared header use the same crest, typography and navigation structure. The School page now restores the original navy portal action locally.

Remaining visual differences are limited to vertical rhythm/section heights noted above and the existing implementation’s verified media choices. No fabricated media or unapproved school policy claims were introduced.

## Interaction and accessibility checks

Browser QA confirmed:

- Academic subject selection updates `aria-pressed`, visual state and explanatory copy.
- Mathematics graph adjustment changes the displayed formula.
- Digital Learning previous/next reader controls advance the chapter.
- Mobile navigation remains available and no horizontal overflow occurs.
- Reduced motion produces no animation and near-zero transition duration.
- Existing focus-visible styling remains active for links and buttons.

## Automated verification

- Pest/Laravel: **261 tests passed, 2,756 assertions**.
- PHPStan: **0 errors**.
- TypeScript (`npm run types:check`): **passed**.
- Production build (`npm run build`, Herd PHP 8.5): **passed; 3,812 modules**.
- The post-review manifesto refinement was rebuilt with Herd PHP 8.5 and the route remained HTTP 200.
- Scoped Pint check: **passed**.
- `git diff --check`: **passed**.
- Existing build notices remain: optional `fontaine` package notice and the pre-existing unresolved admissions media path.

## Git and review status

The owner-approved Discovery checkpoint was committed safely before this milestone as:

`45017f0 feat(public): checkpoint approved Discovery restoration`

The F2 The School changes are intentionally **uncommitted**, with unrelated user packages/assets preserved unstaged. No push or deployment was made. Stop here for owner visual acceptance; do not begin Academics restoration as a separate public-page milestone until this review is accepted.
