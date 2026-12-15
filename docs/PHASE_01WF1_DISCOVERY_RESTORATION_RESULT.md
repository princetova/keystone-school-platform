# Phase 01W-F1 — Discovery visual restoration result

Date: 2026-12-15

## Scope

This milestone restores the supplied Phase 01W Discovery navigation presentation at `/` only. The original package was rendered from:

`C:\Users\HP\Downloads\Keystone_Phase01W_Laravel_Backend_Integration_Handoff\reference-site\index.html`

The Laravel page remains the existing `Welcome` → `DiscoveryExperience` Inertia path. No portal, CBT, authentication, database, route or non-Discovery page was changed.

## Implementation

Changed file:

- `resources/css/keystone-discovery-v5.css`

The shared `PublicHeader` is now scoped on the Discovery layout to the approved inset frosted capsule: the reference spacing, rounded border, desktop/tablet placement, mobile inset and navy portal action are restored without changing the shared header component or navigation destinations elsewhere.

The existing Discovery panels, approved photography, Lora/DM Sans typography, horizontal desktop journey, mobile stacked layout, scroll reveals, moving gallery, passion expanders, splash dismissal and reduced-motion behavior were preserved. The later-approved Discovery closing campus panorama remains unchanged; the original Phase 01W package uses a different closing image, so that media distinction is explicitly left for owner confirmation rather than silently replaced.

## Evidence

Rendered comparison and QA evidence is outside the repository at:

`C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\phase01w-f1-discovery-review-20261215`

Key files:

- `original-00-opening.png` and `current-00-opening.png`
- `original-01-identity.png` and `current-01-identity.png`
- `original-03-learning.png` and `current-03-learning.png`
- `comparison-opening.png`, `comparison-identity.png`, `comparison-learning.png`
- `comparison-desktop.png`, `comparison-tablet.png`, `comparison-mobile.png`
- `discovery-reference-desktop.png`, `discovery-current-desktop.png`
- `discovery-reference-tablet.png`, `discovery-current-tablet.png`
- `discovery-reference-mobile.png`, `discovery-current-mobile.png`
- `states.json`

At 1440×900, the panel geometry and section sequence matched the reference. At 768×1024 and 390×844, the page had no horizontal overflow. The root URL rendered the intended `BELONG.` Discovery opening.

The final responsive captures measured `scrollWidth` 1425 at 1440px, 753 at 768px and 375 at 390px (the browser viewport scrollbar accounts for the 15px difference); all reported `hasOverflow: false`. Reference/current body heights were 10,800/10,800 at desktop, 12,126/12,196 at tablet and 9,981/10,026 at mobile. The remaining narrow-layout height difference is confined to later vertical rhythm and does not create overflow.

Interaction checks passed: splash skip, moving-gallery pause/resume, Academics expansion and Escape collapse, mobile navigation open/close with Escape and focusable links, and reduced-motion final states.

## Verification

- Direct Pest/Laravel suite: **261 tests passed, 2,756 assertions**.
- PHPStan: **0 errors**.
- TypeScript (`npm run types:check`): **passed**.
- Production frontend build (`npm run build`, Herd PHP 8.5): **passed; 3,811 modules**.
- `git diff --check`: **passed**.
- Public route smoke check (`/`, `/login`, `/the-school`, `/academics`, `/school-life`, `/admissions`, `/news`, `/alumni`): **HTTP 200** locally.

The repository `composer test` wrapper remains blocked by its repository-wide Pint stage scanning preserved untracked Phase 01N package files. The direct Pest, PHPStan and scoped verification above passed. The build retains the existing optional `fontaine` notice and an existing runtime media-resolution notice.

## Review gate

No commit, push or deployment was made. The next step is owner visual review of the evidence folder, specifically the Discovery closing-panel media choice. Further public-page changes require explicit approval.
