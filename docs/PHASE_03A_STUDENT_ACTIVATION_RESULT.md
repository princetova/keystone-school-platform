# Keystone Phase 03A — Student Account Activation Result

Date: 2026-11-04

Status: Integrated and technically verified in the working tree; not committed, pushed or merged.

## Baseline verified

- Intended development worktree: `C:\Users\HP\Herd\keystone-school-platform`, branch `main`, HEAD inspected at task start `6b20189c4aab44114e178d4bba9a7648ecac8eb2`.
- The uncommitted Phase 02D implementation and its result document were present in this worktree and were preserved.
- A second worktree exists at `C:\Users\HP\Downloads\Keystone_02D_Worktree_20261104-210938` on `feature/keystone-phase02d-20261104-210938`; it remains at the pre-02D HEAD and was not used.
- Port 8010 was verified as an isolated PHP 8.5.12 Laravel server rooted in the intended main worktree. Its Inertia pages and protected admissions redirect matched Phase 02D.
- The approved homepage and its pre-existing uncommitted refurbishment files were not modified by Phase 03A.

## Files created and modified

### Authentication, authorization and application code

- `.env.example`
- `config/keystone.php`
- `app/Models/User.php`
- `app/Models/StudentRecord.php`
- `app/Models/StudentActivationCredential.php`
- `app/Models/StudentSecurityEvent.php`
- `app/Policies/StudentRecordPolicy.php`
- `app/Notifications/StudentActivationInvitation.php`
- `app/Http/Controllers/Student/StudentActivationAdministrationController.php`
- `app/Http/Controllers/Student/StudentActivationController.php`
- `app/Http/Controllers/Student/StudentWorkspaceController.php`
- `app/Http/Responses/KeystoneLoginResponse.php`
- `app/Http/Responses/KeystonePasskeyLoginResponse.php`
- `app/Providers/AppServiceProvider.php`
- `routes/web.php`

### Database migrations

- `database/migrations/2026_11_04_000001_add_student_activation_issuer_capability_to_users_table.php`
- `database/migrations/2026_11_04_000002_create_student_records_table.php`
- `database/migrations/2026_11_04_000003_create_student_activation_credentials_table.php`
- `database/migrations/2026_11_04_000004_create_student_security_events_table.php`

### Frontend

- `resources/js/pages/student/Activation.vue`
- `resources/js/pages/student/ActivationDesk.vue`
- `resources/js/pages/student/PortalEntry.vue`
- `resources/css/keystone-student-activation.css`
- `resources/css/keystone-student-portal.css`

### Tests

- `tests/Feature/Student/StudentActivationTest.php`
- `tests/Feature/Student/StudentAuthorizationTest.php`
- `tests/Feature/Identity/PortalLoginTest.php`
- `tests/Feature/Admissions/ApplicantRegistrationTest.php`

### Continuity documentation

- `docs/DECISIONS.md`
- `docs/DEVELOPMENT_STATUS.md`
- `docs/CODEX_HANDOFF.md`
- `docs/PHASE_03A_STUDENT_ACTIVATION_RESULT.md`

## Database changes

Migration SQL was inspected with `php artisan migrate --pretend` before local application.

1. `users.can_issue_student_activations`
    - default `false` capability;
    - never mass assigned by public registration;
    - policy additionally requires a verified email.
2. `student_records`
    - unique school-controlled `student_reference` and approved account email;
    - verification timestamp and issuing user reference;
    - nullable unique account relationship until activation;
    - activation timestamp.
3. `student_activation_credentials`
    - belongs to one student record;
    - stores only a unique SHA-256 token hash;
    - expiry, one-time use, revocation and issuer fields;
    - an active invitation is revoked before reissue.
4. `student_security_events`
    - append-style event records for issuance, delivery failure, blocked attempts and activation;
    - actor when one exists, IP address, bounded user agent and non-secret context;
    - no password or raw activation token storage.

All four migrations were applied to local SQLite as batch 3 and report `Ran`.

## Implemented functionality

- Authorized, verified issuance accounts can open `/staff/student-activations` and send a one-time invitation for a school-verified student record.
- Guests, unverified users, applicants, ordinary authenticated users and students without the explicit issuance capability cannot issue student accounts.
- Public registration remains admissions-applicant-only and cannot set the issuance capability or create a student relationship.
- The raw 64-character invitation is sent to the verified student-record email and never stored. Its hash expires after the configurable `STUDENT_ACTIVATION_TTL_MINUTES` period; the development default is 1,440 minutes.
- Reissuing an invitation revokes the previous unused credential. Activated records cannot be issued again.
- The student activation page has valid, invalid, expired and already-used states.
- Activation requires the exact record email plus a new confirmed password. A student reference alone cannot activate an account.
- Credential consumption, user creation, record association and the successful audit event are transactional. Race and replay paths cannot create a second account.
- The invitation email is treated as verified after successful use because the private link was delivered only to the staff-approved record address.
- Activation signs the student in and redirects to the minimal policy-protected `/student` entry page.
- Password and passkey login responses route activated students to `/student`; applicants still route to admissions and unrelated accounts keep their existing destination.
- No academic subjects, assignments, results, examinations, complete dashboard, guardian relationship or final staff/student role model was introduced.

## Verification executed

| Command or check                              | Exact result                                                                                                                                                                                                                                       |
| --------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Baseline Git/worktree inspection              | Passed; Phase 02D was present in `main`, the secondary pre-02D worktree was identified and left untouched.                                                                                                                                         |
| Port 8010 process and HTTP identity           | Passed; isolated PHP 8.5.12 served this repository and the Phase 02D routes/pages.                                                                                                                                                                 |
| Staged PHP syntax lint                        | Passed for every Phase 03A PHP file before integration.                                                                                                                                                                                            |
| `php artisan migrate:status` before migration | Seven earlier migrations `Ran`; four Phase 03A migrations `Pending`.                                                                                                                                                                               |
| `php artisan migrate --pretend`               | Passed; emitted only the four reviewed Phase 03A changes, indexes and foreign keys.                                                                                                                                                                |
| `php artisan migrate --no-interaction`        | Passed; all four migrations applied as batch 3.                                                                                                                                                                                                    |
| `php artisan route:list --path=student`       | Passed; five Phase 03A routes registered.                                                                                                                                                                                                          |
| Initial targeted Pest                         | 42 tests executed: 39 passed, two failed and one errored. This exposed audit rows being rolled back with validation and a sandbox log-write limitation.                                                                                            |
| Corrective targeted Pest                      | Passed: 42 tests / 327 assertions after the transaction boundary and test logger were corrected.                                                                                                                                                   |
| Final `composer test`                         | Passed: Pint, PHPStan with zero errors, and 87 Pest tests / 494 assertions.                                                                                                                                                                        |
| Targeted Vite+ check                          | Passed: all five new Vue/CSS files correctly formatted; all three Vue files had no warnings or lint errors.                                                                                                                                        |
| `npm run types:check`                         | Passed with no TypeScript errors.                                                                                                                                                                                                                  |
| Final `npm run build`                         | Passed: 3,625 modules transformed in 7.21 seconds; optional `fontaine` notice only.                                                                                                                                                                |
| Repository-wide `npm run check`               | Not passed: formatting cannot start because the untouched untracked Phase 01L.4 preview contains the pre-existing malformed `</br>` at line 1286. The Phase 03A files pass the targeted check.                                                     |
| Responsive hidden-browser QA                  | Passed at 375, 390, 768, 844 × 390 landscape and 1440 CSS pixels for activation, issuance and portal entry; document width equaled viewport width at every target.                                                                                 |
| Visual/accessibility QA                       | Official crest, Lora headings, DM Sans interface font, visible selective glass, sharp edges, semantic headings/forms, focusable controls, password-manager autocomplete, inline errors, focusable error summaries and reduced-motion CSS verified. |
| Authenticated browser routing                 | Authorized issuer login reached the issuance desk; activated student login reached `/student`.                                                                                                                                                     |
| QA cleanup                                    | Passed; disposable QA users and student records both verified at count zero. Headless Chrome processes and profiles were removed.                                                                                                                  |

Screenshots are stored outside the repository under `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\verification\phase03a-*.png`.

## Security boundaries

- The issuance capability defaults to false and has no public grant path. Setting it requires a trusted operational process until the final staff-administration model is approved.
- A verified email plus the capability is required by policy; a role-like request field, student reference or invitation email alone grants no privilege.
- Tokens have high entropy, are stored only as hashes, expire, work once, and are revoked on reissue.
- Account-email collisions, mismatched identity, expired credentials, replaced credentials, reuse and duplicate activation are rejected server-side.
- Workspace data is obtained from the authenticated user's linked record. `StudentRecordPolicy` denies access to every other student record.
- Rate limiting applies to activation attempts. Logs use only a short token fingerprint; database events never store the raw credential.
- The minimal portal entry reveals no academic or unrelated student data.

## Outstanding issues and decisions requiring approval

- The default activation lifetime is 24 hours and configurable. The production duration and reissue/support procedure require operational approval.
- No production mail provider was configured. Notification delivery is covered with Laravel fakes and the local log mailer; real delivery remains unverified.
- The final staff identity, role, delegation, revocation and account-provisioning architecture remains deferred. The current capability is intentionally narrow and replaceable.
- The authoritative student-information source, import/synchronization process, record retention, legal/privacy workflow and account recovery after an email change remain unapproved.
- Student guardians, academic data, the complete dashboard and every subsequent Student Portal module require separate specifications and authorization.
- The production database remains undecided; concurrency, indexes, migration behavior and email uniqueness must be re-verified against the selected engine.

## Rollback notes

The four Phase 03A migrations are local batch 3. Before rollback, back up data and confirm that no later migration joined that batch. A local rollback may then use `php artisan migrate:rollback --step=4`. Remove only the Phase 03A code and restore the modified User/provider/auth-response/routes/tests/docs from the eventual commit boundary. Do not discard Phase 02D or unrelated homepage work.
