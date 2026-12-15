# Phase 01W-F3 — Academics restoration result

Date: 2026-12-15

Owner acceptance: **PENDING**

## Scope

The approved reference was rendered from:

`C:\Users\HP\Downloads\Keystone_Phase01W_Laravel_Backend_Integration_Handoff\reference-site\academics.html`

The Laravel route remains `/academics` inside the existing public Inertia layout. No authentication, portal, CBT, database, or backend changes were made.

## Implemented

- Replaced the shortened Academics composition with the approved reference structure: hero, approach statement, learning pathways, learning-in-action film treatment, disciplines rail, learning-life panel, and closing transition.
- Restored the original `ka-*` typography, navy/ivory/royal-blue palette, image framing, responsive breakpoints, keyboard focus treatment, scroll reveal and hero parallax.
- Reconnected pathway selection to Vue state with `aria-pressed`, dynamic image/copy/progress and the original transition behavior.
- Preserved the original subject artwork rail and arrow controls.
- Kept the film area truthful: the approved school video is not available, so the supplied reference poster remains visible and the play control reports that the video is pending rather than fabricating playback.
- Updated `useCinematicReveal` to support both existing `kw-*` pages and the restored `ka-*` page.
- Refined the shared manifesto strip using the verified WilliamsLarry ticker pattern: duplicated seamless track, 36-second linear marquee, slight diagonal rotation, and reduced-motion fallback.

## Files changed

- `resources/js/pages/public/Academics.vue`
- `resources/css/keystone-academics-reference.css`
- `resources/js/composables/useCinematicReveal.ts`
- `resources/css/keystone-public.css`
- `resources/js/pages/Welcome.vue`
- `resources/js/pages/public/TheSchool.vue`
- `docs/DEVELOPMENT_STATUS.md`
- `docs/CODEX_HANDOFF.md`

## Evidence

`C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\phase01w-f3-academics-review`

Contains original/current full-page captures at 1440×900, 768×1024 and 390×844 plus `qa-academics.mjs` output.

## Verification

- TypeScript (`npm run types:check`): **passed**.
- Production build with Herd PHP 8.5: **passed; 3,813 modules**.
- Academics browser QA: pathway selection, dynamic image/copy, video availability notice, subject arrows, mobile menu, reduced motion and overflow all passed.
- Route `/academics`: HTTP 200.
- Existing `/`, `/the-school`, and `/login` routes remain operational.
- `git diff --check`: **passed**.

Known build notices remain the existing optional `fontaine` notice and runtime `/media/phase01w/*` resolution notices for public assets.

No commit, push or deployment was made. Stop for owner visual review before beginning the next public page.
