# Phase 01M — Public Website Functionality and Content Management Foundation

Date verified: 2026-11-09

Repository: `C:\Users\HP\Herd\keystone-school-platform`

Implementation baseline inspected: `6600f746d7c4c0a11c92dadf913fa984c2169cec`
Latest previously verified application commit: `0051717f574181727eab8916c15056e4d757f472`

Verified Phase 01M application commit: `e58a1001bc73d4c0d9586cb80d4f4bf113b68b77`

## Outcome

Phase 01M adds the first real database-backed public content module without changing the approved homepage composition or any CBT, portal, authentication, database-identity or authorization architecture.

- `/school-life` is a real public listing with category filtering, pagination and an honest empty state.
- `/school-life/{slug}` is a permanent public detail URL. Draft, unpublished and archived records return 404.
- `/staff/website` is a verified-auth, default-deny publishing workspace for explicitly authorized staff.
- Authorized staff can create and edit drafts, preview them, publish, unpublish, archive, add categories and manage featured/gallery images.
- Publication actions, content updates and media changes append actor/time/status audit events.
- Editorial body text is stored and rendered as escaped plain text. No raw HTML or scripts are executed.
- Media is stored on the private `local` disk. A file is streamed publicly only when its owning School Life record is currently published; authorized preview media uses a separate private/no-store response.
- The schema has a shared `content_type` boundary for later News and Events work. Those public modules have not been falsely presented as complete.

No production School Life story or image was invented. The verified local database therefore renders the truthful empty state until authorized staff publish approved content.

## Navigation audit

| Intended destination | Current public behavior                                    | Status                                                                 |
| -------------------- | ---------------------------------------------------------- | ---------------------------------------------------------------------- |
| Home                 | `/`                                                        | Real route                                                             |
| Our School           | `/#the-school`                                             | Meaningful homepage section; not a separate page                       |
| Academics            | `/#academics`                                              | Meaningful homepage section; not a separate page                       |
| School Life          | `/school-life` and permanent detail URLs                   | Real database-backed module                                            |
| Digital Learning     | `/#digital-learning`                                       | Meaningful homepage section; not a separate page                       |
| News & Events        | `/#news-events`                                            | Meaningful truthful homepage section; no public module yet             |
| Admissions           | `/#admissions`; applicant registration remains `/register` | Meaningful homepage section plus existing public applicant access      |
| Alumni               | `/#alumni`                                                 | Meaningful homepage section; no alumni portal or public module claimed |
| Contact              | Not displayed                                              | Deferred because verified contact details have not been supplied       |
| Portal Access        | `/login`                                                   | Existing unified login remains operational                             |

The footer also retains the meaningful `/#campus` homepage anchor. Public links were changed from page-relative fragments to root fragments so they continue to work from deep public URLs. The active School Life route is identified in the header. At true 390px width, Portal Login remains inside the expandable menu while the crowded desktop button is hidden.

## Database changes

Migration: `2026_11_08_000017_create_website_publishing_tables.php`

- Adds `users.can_manage_website_content`, default `false`.
- Creates `website_content_categories` with content-type/slug uniqueness.
- Creates `website_contents` with content type, category, immutable unique slug, title, excerpt, body, lifecycle state, publication/archive timestamps and creator/updater references.
- Creates `website_content_media` with role, private disk/path, verified MIME metadata, size, alternative text, ordering and uploader.
- Creates append-only application events in `website_content_events`.
- Adds indexes for public visibility, type/status/publication queries and media/event lookup.

`migrate --pretend` was reviewed before application. The migration then ran successfully as local SQLite batch 12 and reports `Ran`.

## Authorization and security boundaries

- All management routes retain the existing `auth` and `verified` middleware and additionally require `can:manage-website-content`.
- `WebsiteContentPolicy` repeats the verified/default-deny resource checks for create, view, update, publish and archive operations.
- The new capability is not mass assignable. Public Fortify applicant registration explicitly forces it to `false` even if a malicious request supplies `true`.
- Category assignment is restricted to School Life categories.
- Archived content is read-only through the policy.
- Featured/gallery uploads accept only JPG, PNG or WebP, maximum 5 MB and 6000 × 6000 pixels, with required alternative text.
- Draft media is not placed under the public web root. Public and staff media responses use separate visibility/authorization checks and `nosniff` headers.
- Public queries require `published`, a non-future `published_at` and no archive timestamp.
- Permanent slugs are generated once, made unique by the database and never changed when the title is edited.

The capability is only a provisional explicit administrative boundary. No unrestricted staff registration or final roles/permissions administration system was added.

## Files created

- `app/Http/Controllers/PublicSchoolLifeController.php`
- `app/Http/Controllers/Staff/WebsiteContentController.php`
- `app/Models/WebsiteContent.php`
- `app/Models/WebsiteContentCategory.php`
- `app/Models/WebsiteContentEvent.php`
- `app/Models/WebsiteContentMedia.php`
- `app/Policies/WebsiteContentPolicy.php`
- `app/Services/WebsitePublishingService.php`
- `database/migrations/2026_11_08_000017_create_website_publishing_tables.php`
- `resources/css/keystone-school-life.css`
- `resources/css/keystone-refurbishment.css` (previously approved homepage baseline, now included for a reproducible public-site commit)
- `resources/js/composables/useHomepageReveal.ts` (previously approved homepage baseline)
- `resources/js/pages/public/SchoolLifeIndex.vue`
- `resources/js/pages/public/SchoolLifeShow.vue`
- `resources/js/pages/staff/website/Index.vue`
- `resources/js/pages/staff/website/Editor.vue`
- `tests/Feature/PublicWebsite/SchoolLifePublishingTest.php`
- `docs/PHASE_01M_PUBLIC_WEBSITE_RESULT.md`

## Files modified

- `app/Actions/Fortify/CreateNewUser.php`
- `app/Models/User.php`
- `app/Providers/AppServiceProvider.php`
- `resources/js/app.ts`
- `resources/js/components/public/PublicHeader.vue`
- `resources/js/components/public/PublicFooter.vue`
- `resources/js/layouts/public/PublicLayout.vue`
- `resources/js/pages/Welcome.vue` (previously approved homepage-baseline integration; no Phase 01M redesign)
- `routes/web.php`
- `docs/DEVELOPMENT_STATUS.md`
- `docs/CODEX_HANDOFF.md`

The approved but previously uncommitted homepage refurbishment files remain part of the preserved public-site baseline. This milestone did not redesign or reorder the homepage.

## Verification results

| Check                      | Exact result                                                                                                                |
| -------------------------- | --------------------------------------------------------------------------------------------------------------------------- |
| PHP syntax preflight       | Passed for all staged Phase 01M PHP files                                                                                   |
| Migration review           | `migrate --pretend` passed; only additive tables/indexes and a default-false capability                                     |
| Migration application      | Passed; `000017` reports `Ran` as SQLite batch 12                                                                           |
| Route review               | 3 public School Life routes and 13 protected staff publishing routes resolved                                               |
| Targeted Pest              | Passed: 10 tests / 69 assertions                                                                                            |
| Complete Laravel/Pest      | Passed: 161 tests / 1,353 assertions                                                                                        |
| Pint                       | Repository-wide check passed                                                                                                |
| PHPStan                    | Passed: 0 errors                                                                                                            |
| TypeScript                 | `npm run types:check` passed                                                                                                |
| Scoped Vite+ check         | Passed: all 9 scoped files formatted; no warnings or lint errors in 8 lintable files                                        |
| Production build           | Passed: 3,669 modules transformed in 13.18 seconds; optional `fontaine` notice only                                         |
| HTTP smoke                 | `/`, `/school-life`, `/login` and `/register` returned HTTP 200 at `http://127.0.0.1:8010`                                  |
| Public responsive QA       | Passed at 1440, 768 and true 390 CSS pixels; no horizontal overflow; expected active navigation and honest empty state      |
| Protected editor QA        | Passed at 1440 and true 390 CSS pixels after real Fortify login; no horizontal overflow; visible labels/help/primary action |
| Mobile keyboard navigation | Passed: Enter opens menu, first link receives focus, Escape closes and restores focus, Portal Login remains available       |
| Reduced motion             | Browser QA ran with reduced motion; no required content depended on animation                                               |
| Temporary QA data          | The exact temporary QA account was deleted; verified remaining count `0`                                                    |

Repository-wide `npm run check` is not claimed as passed. It still stops before analysis on the preserved malformed `</br>` inside the untracked Phase 01L.4 preview package. The scoped project files pass, and the user-supplied package was not edited.

## Screenshot evidence

External, non-repository verification evidence:

- `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\verification\phase01m\school-life-desktop-playwright.png`
- `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\verification\phase01m\school-life-tablet-playwright.png`
- `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\verification\phase01m\school-life-mobile-playwright.png`
- `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\verification\phase01m\website-editor-desktop-playwright.png`
- `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\verification\phase01m\website-editor-mobile-playwright.png`

## Outstanding issues and deferred work

- No approved School Life content or media has been supplied; the production-facing empty state is intentional.
- News and Events can reuse the type/category/media/audit foundation, but dedicated event dates, public routes, management UI and homepage database feed are not implemented.
- Contact remains absent until the school supplies verified address, phone, email and contact-handling requirements.
- The staff capability has no approved administration interface. Grant it only through a separately authorized school process.
- Bodies are deliberately plain text. A rich-text editor would require a separately approved sanitization/storage contract.
- Media approval is a staff workflow responsibility; the application validates safety and visibility but cannot determine editorial consent or accuracy.
- Final retention, takedown, media-rights and content-governance policies still require school approval.
- The preserved untracked Phase 01L.4 preview continues to block repository-wide `npm run check`.

## Recommended next public milestone

The smallest coherent next milestone is **News & Events publishing** on the shared foundation: approve event-specific fields, add protected authoring, add real public listing/detail routes, and connect the existing homepage section to genuinely published records. It must retain the current honest empty state until verified content exists.
