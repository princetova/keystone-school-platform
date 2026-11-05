# Keystone Phase 02D — Integration Result

Date: 2026-11-04

Status: Integrated and technically verified in the working tree; not committed, pushed, or merged.

## Scope delivered

- Unified Keystone sign-in remains on Laravel Fortify and retains email/password, password recovery, passkeys, MFA, sessions, and logout.
- Public registration creates only a limited admissions applicant account.
- Registration dispatches Laravel's email-verification notification, and protected applicant pages require a verified address.
- Verified applicants have a private admissions dashboard and preliminary interest workspace.
- Each applicant owns one database-backed preliminary interest record with draft and submitted states.
- Drafts can be updated before submission. Submitted enquiries are read-only, and repeated valid submission is idempotent.
- Every protected lookup begins from the authenticated user's applicant profile; request-supplied profile or role fields are never authorization inputs.
- The feature does not represent a formal school application and does not collect child birthdates, medical data, documents, requirements, or admissions decisions.

## Files changed

### Backend and routing

- `app/Actions/Fortify/CreateNewUser.php`
- `app/Http/Controllers/Admissions/AdmissionsInterestController.php`
- `app/Http/Controllers/Admissions/ApplicantAccountController.php`
- `app/Http/Responses/AdmissionsApplicantRegisterResponse.php`
- `app/Http/Responses/KeystoneLoginResponse.php`
- `app/Http/Responses/KeystonePasskeyLoginResponse.php`
- `app/Http/Responses/KeystoneVerifyEmailResponse.php`
- `app/Models/AdmissionsApplicantProfile.php`
- `app/Models/AdmissionsInterest.php`
- `app/Providers/FortifyServiceProvider.php`
- `routes/web.php`
- `pint.json` — excludes only the untracked Phase 02D review package from application PHP linting.

### Database

- `database/migrations/2026_11_03_000001_create_admissions_applicant_profiles_table.php`
- `database/migrations/2026_11_03_000002_create_admissions_interests_table.php`

### Frontend

- `resources/js/components/auth/PortalAccessConcept.vue`
- `resources/js/layouts/auth/AuthSimpleLayout.vue`
- `resources/js/pages/auth/Login.vue`
- `resources/js/pages/auth/Register.vue`
- `resources/js/pages/admissions/ApplicantAccount.vue`
- `resources/js/pages/admissions/InterestWorkspace.vue`
- `resources/css/keystone-portal-access.css`
- `resources/css/keystone-admissions-register.css`
- `resources/css/keystone-applicant-account.css`
- `resources/css/keystone-admissions-interest.css`

The official crest already existed at `public/media/branding/keystone-crest.png` with the same SHA-256 as the candidate package, so it was not replaced.

### Tests

- `tests/Feature/Identity/PortalLoginTest.php`
- `tests/Feature/Admissions/ApplicantRegistrationTest.php`
- `tests/Feature/Admissions/AdmissionsInterestTest.php`
- `tests/Feature/Admissions/AdmissionsWorkspaceBridgeTest.php`
- `tests/Feature/Auth/RegistrationTest.php`
- `tests/Feature/Auth/EmailVerificationTest.php`

### Continuity documentation

- `docs/DECISIONS.md`
- `docs/DEVELOPMENT_STATUS.md`
- `docs/CODEX_HANDOFF.md`
- `docs/PHASE_02D_INTEGRATION_RESULT.md`

Pre-existing uncommitted homepage-refurbishment files and user-supplied ZIP/extracted folders were preserved.

## Database changes

Migration review was completed with `php artisan migrate:status` and `php artisan migrate --pretend` before applying anything.

1. `admissions_applicant_profiles`
    - one unique `user_id` foreign key to `users`;
    - cascade delete when the owning user is deleted;
    - no role or privilege columns.
2. `admissions_interests`
    - one unique `admissions_applicant_profile_id` foreign key;
    - free-text `programme_interest` and optional `message` only;
    - `draft` or `submitted` application state plus `submitted_at`;
    - cascade delete with the owning applicant profile.

Both migrations were applied to the local SQLite database as batch 2 and report `Ran`.

## Verification executed

| Command/check                                      | Exact result                                                                                                                                                                                                                        |
| -------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Workbench manifest verification                    | All 22 candidate SHA-256 hashes matched.                                                                                                                                                                                            |
| PHP syntax lint                                    | Passed for every staged Phase 02D PHP file.                                                                                                                                                                                         |
| `php artisan migrate:status` before migration      | Five existing migrations `Ran`; two Phase 02D migrations `Pending`.                                                                                                                                                                 |
| `php artisan migrate --pretend`                    | Passed; emitted only the two reviewed tables, unique indexes, and cascade owner foreign keys.                                                                                                                                       |
| `php artisan migrate --no-interaction`             | Passed; both Phase 02D migrations applied.                                                                                                                                                                                          |
| `php artisan route:list --path=admissions`         | Passed; four routes present.                                                                                                                                                                                                        |
| First targeted Pest run                            | 24 passed and five rendered-page tests failed because the pre-build Vite manifest did not yet include the new pages.                                                                                                                |
| `npm run build` after that failure                 | Passed and regenerated the manifest.                                                                                                                                                                                                |
| Targeted Phase 02D Pest rerun                      | Passed: 29 tests / 135 assertions.                                                                                                                                                                                                  |
| First full Composer attempt                        | Stopped before lint because a child tool resolved XAMPP PHP 8.2.                                                                                                                                                                    |
| Full Composer attempt with PHP 8.5 first on `PATH` | Initially surfaced formatting and then eight PHPStan type-contract issues; those issues were corrected without suppressions.                                                                                                        |
| Final `composer test`                              | Passed: Pint, PHPStan with zero errors, and 74 Pest tests / 302 assertions.                                                                                                                                                         |
| Targeted Vite+ check                               | Passed: all 10 Phase 02D Vue/CSS files correctly formatted; no warnings or lint errors.                                                                                                                                             |
| `npm run types:check`                              | Passed with no TypeScript errors.                                                                                                                                                                                                   |
| Final `npm run build`                              | Passed: 3,617 modules transformed; optional `fontaine` notice only.                                                                                                                                                                 |
| Repository-wide `npm run check`                    | Not passed: it stops on a pre-existing malformed `</br>` in the untracked Phase 01L.4 preview package. Integrated Phase 02D files pass the targeted check.                                                                          |
| HTTP smoke                                         | `/`, `/login`, `/register` returned 200; guest admissions routes returned 302 to `/login`.                                                                                                                                          |
| Authenticated browser integration                  | Passed: verified applicant login redirected to `/admissions/account`; Vue/Inertia draft save returned `Draft saved` with no validation error. Temporary QA data was deleted afterward.                                              |
| Responsive/headless browser QA                     | Passed at 320, 390, 768, 1200, and 1440 targets for login, registration, account, and interest pages; no horizontal overflow.                                                                                                       |
| Visual/accessibility checks                        | Official crest, Lora headings, DM Sans page text, visible selective glass, focusable controls, sign-out actions, password-manager autocomplete, inline errors, registration error summary, and reduced-motion media state verified. |

Screenshots are stored outside the repository under `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\verification\phase02d-*.png`.

## Genuinely working behavior

- Applicant-only registration with transactionally created profile.
- Registration event and verification notification dispatch.
- Unverified applicant rejection at protected routes.
- Applicant-aware login, passkey, registration, and verification destinations.
- Private dashboard data scoped to the authenticated profile.
- Draft create and update.
- Submission, immutable submitted data, and safe repeated submission.
- Rejection of unauthenticated users and authenticated users without an applicant profile.
- Record isolation between two applicants.
- Existing homepage, generic authenticated dashboard, recovery, passkey, MFA, and logout regression coverage.

## Outstanding issues and approval boundaries

- The final student, guardian, staff, alumni, and administrator identity/authorization model remains unapproved.
- The production database remains undecided; transactions, locking, indexing, and migration behavior must be re-verified on the selected engine.
- No staff admissions review, formal application, approved programme catalogue, requirements, document upload, decision, payment, retention policy, or submission email notification exists.
- Development mail was verified with Laravel notification fakes and signed verification-link tests; no real email provider or production credential was used.
- The previously documented Herd PHP 8.5 executable was missing during this task. Checks used the official PHP 8.5.12 NTS Windows archive, SHA-256 `2a36a2edcb7a5b9252f638fd5e4cf84d7f6e066092654220dc0b63e5cf4e9723`, isolated outside the repository.
- Repository-wide frontend formatting remains blocked by the untouched untracked Phase 01L.4 preview HTML noted above.

No additional product or architecture decision is required for the implemented limited slice. Expanding it into formal admissions or the final school identity model requires separate approval.

## Rollback notes

The Phase 02D migrations are the two migrations in local batch 2. Before any rollback, back up data and confirm that no later migration has joined the same batch. A local rollback can then use `php artisan migrate:rollback --step=2`. Code rollback must remove only the Phase 02D files and restore the modified Fortify, auth-page, route, test, lint-config, and documentation files from the eventual commit boundary; do not discard the unrelated uncommitted homepage work.
