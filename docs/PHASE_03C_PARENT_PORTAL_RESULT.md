# Phase 03C — Parent/Guardian Portal Result

Verified: 2026-12-10

Branch: `main`

Repository HEAD inspected and preserved: `f01b81891283ba68a707df02264b2ae3f7b15a09`

Latest committed application checkpoint: `bf6a9c419864cd60f3071b4001c9e906c47ce55b`

Phase 03C state: implemented and verified in the local working tree; not committed, pushed, merged or deployed.

Local review URL: `http://127.0.0.1:8010/`. The homepage and `/login` return HTTP 200; unauthenticated `/parent` redirects to `/login`.

## Outcome

Phase 03C is a functioning frontend-and-backend parent portal foundation. Authorized verified staff can issue or reissue a one-time guardian activation invitation, link an already-active guardian to another verified child, and revoke a guardian/child relationship. A guardian can activate once, authenticate through the existing Fortify system, and view only actively linked children in the parent workspace.

The workspace uses real current-enrollment, subject-offering, published-news and published-event records. It does not invent attendance, results or notification data; those areas render explicit unavailable states because the corresponding approved data models and release rules do not yet exist.

## Implemented functionality

- Added a default-false `can_provision_guardian_accounts` capability and a verified-user gate for the narrow guardian-administration workflow.
- Added staff-only `/staff/guardians` administration for verified identity matching, invitation issue/reissue, multi-child linking and audited relationship revocation.
- Added guest `/parent/activate/{token}` activation with a hashed, one-use, expiring credential; rate limiting; first/last-name, email, local phone and authorized-child matching; password confirmation; and automatic verified-email state after successful school-issued activation.
- Reused the existing Fortify user, password, passkey, MFA and recovery architecture. Password and passkey login responses now send activated guardians to `/parent`.
- Added authenticated and verified `/parent` access with policy enforcement and active-link checks on every selected child.
- Added child switching for one guardian linked to multiple children; an unlinked child ID returns HTTP 403.
- Added current grade, session and active subject offerings from the existing academic catalogue/enrollment models.
- Reused only publicly visible Website Management news and event records for announcements and calendar entries.
- Added explicit unavailable states for attendance, released results and private portal notifications.
- Added immutable guardian security events for invitation, delivery failure, activation, identity mismatch, link authorization/reauthorization and revocation.
- Added sharp-edged, responsive Keystone activation, staff-administration and parent-dashboard interfaces using the official crest, Lora, DM Sans, deep navy/royal blue, warm ivory, restrained gold and selective glass treatment.
- Added keyboard focus containment, Escape close/focus return, reduced-motion final states, 44px-or-larger primary controls and mobile-first overflow protection.

The requested dashboard references were reviewed for hierarchy, spacing, navigation and restrained data density: [Muzli dashboard examples](https://muz.li/blog/best-dashboard-design-examples-inspirations-for-2026/) and the [Webflow dashboard collection](https://webflow.com/list/dashboard). No template, component or design was copied; the approved Keystone design authority and visual contract remained controlling.

## Database changes

Migration: `2026_12_09_000019_create_guardian_account_activation_tables.php`

- `users.can_provision_guardian_accounts`: boolean, non-null, default `false`.
- `guardian_records.email`: nullable unique email retained as nullable for legacy compatibility.
- `guardian_records.activated_at`: nullable activation timestamp.
- `guardian_activation_credentials`: guardian foreign key, unique SHA-256 token hash, expiry, use/revocation timestamps and issuing user.
- `guardian_security_events`: immutable guardian/actor/event/IP/user-agent/context history with a guardian/time index.

The migration was reviewed with `migrate --pretend`, then applied successfully to the local SQLite development database. It ran as the next local batch. A fresh isolated SQLite database also migrated successfully during browser QA.

## Authorization and privacy boundaries

- Public applicant registration cannot set the guardian-provisioning capability or create a guardian record.
- Guardian identity fields and a child's registration number/registered phone are matching data only; none authenticate or authorize without a valid staff-issued credential and active relationship.
- Activation credentials are stored only as SHA-256 hashes, expire, work once, are rate-limited and are revoked when replaced or when delivery fails.
- Newly activated parent accounts receive no staff, academic-management, attendance, examination, publishing, teacher or student-activation capability.
- `GuardianRecordPolicy::view` protects the guardian identity; `StudentRecordPolicy::viewAsGuardian` requires a verified guardian record plus a non-revoked relationship.
- The workspace resolves the selected child only from the authenticated guardian's active links. Cross-family child selection is rejected with HTTP 403.
- Revoking the final child link ends parent workspace access immediately. Parents cannot edit relationship authorization or security-event history.
- Private phone numbers and relationship metadata are not exposed in dashboard props.

## Verification

| Check                    | Exact result                                                                                                                                                                                                                    |
| ------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Migration review         | `migrate:status` showed `000019` pending; `migrate --pretend` produced only the reviewed capability, guardian identity, credential, event, index and foreign-key SQL.                                                           |
| Local migration          | Passed; `000019` applied successfully to SQLite.                                                                                                                                                                                |
| Route inspection         | Passed; three parent routes and three staff guardian routes registered with the expected guest/auth/verified/gate boundaries.                                                                                                   |
| Focused parent suite     | Passed: 7 tests / 186 assertions.                                                                                                                                                                                               |
| Complete Laravel suite   | Passed: 193 tests / 1,826 assertions.                                                                                                                                                                                           |
| PHPStan                  | Passed with 0 errors at the configured project level.                                                                                                                                                                           |
| Pint                     | Passed for the explicitly scoped Phase 03C PHP files.                                                                                                                                                                           |
| TypeScript               | `npm run types:check` passed.                                                                                                                                                                                                   |
| Frontend format/lint     | Scoped Vite+ check passed after mechanical formatting; no warnings or lint errors in analyzable Vue files.                                                                                                                      |
| Production build         | Final post-format build passed under Herd PHP 8.5.13: 3,703 modules transformed in 18.00 seconds. The existing optional `fontaine` notice and pre-existing unresolved Phase 01W image-at-build-time notice remain non-blocking. |
| Authenticated browser QA | Passed at 1440×900, 768×900 and 390×844. All three reported viewport-equal document width, no horizontal overflow, loaded crest, correct guardian/student identity and zero console errors.                                     |
| Responsive navigation    | Tablet/mobile menu opened with `aria-expanded=true`; Escape closed it and returned focus to the menu button.                                                                                                                    |
| Visual inspection        | Desktop, tablet and mobile captures were inspected; hierarchy, sharp edges, data density, empty states and breakpoint behavior are coherent and readable.                                                                       |

Browser evidence:

- `docs/screenshots/phase03c/browser-qa.json`
- `docs/screenshots/phase03c/parent-dashboard-desktop.png`
- `docs/screenshots/phase03c/parent-dashboard-tablet.png`
- `docs/screenshots/phase03c/parent-dashboard-mobile.png`

The browser run used a temporary isolated SQLite database and temporary Chrome profile. The temporary QA server and database were removed; no QA identity was added to the project database.

## Tests covered

- unauthenticated, unverified and unauthorized staff access;
- public registration privilege injection;
- hashed school-issued invitation creation;
- valid activation and verified parent login;
- invalid, expired, reused and identity-mismatched credentials;
- no management privileges after activation;
- multiple-child linking and switching;
- cross-family child isolation;
- immediate access loss after relationship revocation;
- verified current enrollment and subject reads;
- published-only announcements/events;
- existing Fortify password redirect into the parent portal.

Existing student, applicant, teacher, passkey, MFA, recovery, administrative, public website and CBT regression tests passed as part of the full suite.

## Files created

- `app/Http/Controllers/Guardian/GuardianActivationController.php`
- `app/Http/Controllers/Guardian/GuardianAdministrationController.php`
- `app/Http/Controllers/Guardian/ParentWorkspaceController.php`
- `app/Http/Requests/Guardian/StoreGuardianInvitationRequest.php`
- `app/Models/GuardianActivationCredential.php`
- `app/Models/GuardianSecurityEvent.php`
- `app/Notifications/GuardianActivationInvitation.php`
- `database/migrations/2026_12_09_000019_create_guardian_account_activation_tables.php`
- `resources/css/keystone-guardian-administration.css`
- `resources/css/keystone-parent-activation.css`
- `resources/css/keystone-parent-portal.css`
- `resources/js/pages/parent/Activation.vue`
- `resources/js/pages/parent/Dashboard.vue`
- `resources/js/pages/staff/GuardianAdministration.vue`
- `tests/Feature/Parent/GuardianPortalTest.php`
- `docs/PHASE_03C_PARENT_PORTAL_RESULT.md`
- `docs/screenshots/phase03c/browser-qa.json`
- three responsive dashboard PNG captures under `docs/screenshots/phase03c/`.

## Files modified

- `app/Http/Responses/KeystoneLoginResponse.php`
- `app/Http/Responses/KeystonePasskeyLoginResponse.php`
- `app/Models/GuardianRecord.php`
- `app/Models/User.php`
- `app/Providers/AppServiceProvider.php`
- `config/keystone.php`
- `routes/web.php`
- `docs/DECISIONS.md`
- `docs/DEVELOPMENT_STATUS.md`
- `docs/CODEX_HANDOFF.md`

No homepage, public navigation, CBT, teacher, student, applicant, database dependency, package manifest or unrelated asset was modified.

## Outstanding issues and approval boundaries

- Student attendance records, released academic results and private parent notifications are not implemented. Their schema, release policy, correction/audit rules and authorization require separate approval.
- The calendar is currently the already-published Website Management event feed, not a private academic calendar.
- No fees, payments, messaging, document access, transport, boarding, medical or behavior records are exposed.
- Existing-account/multi-role guardian linking is intentionally rejected when the invitation email already belongs to another account. A secure account-linking/recovery policy requires architectural approval.
- Legacy guardian rows may have a null email and no activation timestamp. They remain non-activatable until authorized staff establish the approved identity through this workflow; no automatic backfill was invented.
- Real outbound mail transport was not exercised. Notification routing/content and delivery-failure revocation were automated; the deployment mailer, sender identity and deliverability must be verified before release.
- SQLite remains the local verification database. Re-test locking, indexes, uniqueness and transactional behavior against the approved production database before deployment.
- No commit, push, merge or deployment was performed, as required.
