# Keystone British Schools — Phase 03A.1 Integration Result

Date: 2026-11-05
Status: Integrated and technically verified in the working tree; not committed

## Scope delivered

Phase 03A.1 refines the verified Phase 03A student activation slice without changing Laravel, Fortify, Inertia, authentication routes, the homepage, or the approved technology stack.

### Student registration identity

- Junior registration numbers are generated as `KS/KJ/YY/NNNN`.
- Senior registration numbers are generated as `KS/KS/YY/NNNN`.
- The full four-digit admission year is stored separately from the two-digit number segment.
- Sequences run from 0001 to 9999 and are scoped to admission section plus full admission year.
- Allocation uses an atomic database increment inside a retried transaction. Unique database indexes protect both the formatted registration number and the section/year/sequence tuple.
- The registration number, admission section at issuance, full admission year, and issued sequence are immutable through the application model. Reissuing an activation invitation does not issue another number.
- The original Phase 03A `student_reference` is retained and populated with the new number for compatibility; no historical column was removed.

### First-time activation and returning login

- Authorized staff issue a number and invitation from separate first name, last name, admission section, full admission year, parent registered phone, and student account email.
- The parent phone accepts only exactly 11 numerical digits beginning with `0`, matching Nigerian local format.
- First-time activation requires the entered first name, last name, registration number, parent phone, and email to match the authorized student record.
- Identity fields never activate an account by themselves. The private hashed, expiring, revocable, single-use invitation and a new 12-character-or-longer password remain mandatory.
- Activated students can sign in to the existing Fortify endpoint using either email plus password or registration number plus password.
- A registration number without the private password does not authenticate. Malformed registration numbers receive the same generic Fortify failure boundary as unknown users.
- Applicant email authentication, email verification, password recovery, passkeys, MFA, session handling, logout, and existing login destinations remain in the unified flow.

### Student workspace and guardian foundation

- The minimal Student Portal entry displays the student's actual first name, full name, permanent registration number, admission section, and full admission year.
- It still contains no invented subjects, results, assignments, examinations, or other academic records.
- A verified guardian record may be linked to one or more students, and each student may have more than one guardian link.
- Guardian links record authorization time, optional authorizer, and revocation time.
- Policy checks require the guardian's authenticated linked account and an active authorized relationship. Matching a student's registration number or phone never grants guardian access.
- No public guardian registration, guardian onboarding endpoint, or parent portal was implemented.

## Files created

- `app/Exceptions/RegistrationSequenceExhausted.php`
- `app/Models/GuardianRecord.php`
- `app/Models/GuardianStudentLink.php`
- `app/Policies/GuardianRecordPolicy.php`
- `app/Support/StudentRegistrationNumber.php`
- `database/migrations/2026_11_05_000001_add_registration_identity_to_student_records.php`
- `database/migrations/2026_11_05_000002_create_guardian_student_links.php`
- `tests/Feature/Student/GuardianArchitectureTest.php`
- `tests/Feature/Student/StudentRegistrationNumberTest.php`
- `docs/PHASE_03A1_STUDENT_IDENTITY_RESULT.md`

## Files modified

- `app/Http/Controllers/Student/StudentActivationAdministrationController.php`
- `app/Http/Controllers/Student/StudentActivationController.php`
- `app/Http/Controllers/Student/StudentWorkspaceController.php`
- `app/Models/StudentRecord.php`
- `app/Models/User.php`
- `app/Policies/StudentRecordPolicy.php`
- `app/Providers/AppServiceProvider.php`
- `app/Providers/FortifyServiceProvider.php`
- `resources/css/keystone-student-activation.css`
- `resources/js/components/auth/PortalAccessConcept.vue`
- `resources/js/pages/auth/Login.vue`
- `resources/js/pages/student/Activation.vue`
- `resources/js/pages/student/ActivationDesk.vue`
- `resources/js/pages/student/PortalEntry.vue`
- `tests/Feature/Student/StudentActivationTest.php`
- `tests/Feature/Student/StudentAuthorizationTest.php`
- `docs/DECISIONS.md`
- `docs/DEVELOPMENT_STATUS.md`
- `docs/CODEX_HANDOFF.md`

No Laravel route, homepage, public-homepage component, authentication schema, package, or dependency file was modified.

## Database changes

Migration `2026_11_05_000001_add_registration_identity_to_student_records.php`:

- creates `student_registration_sequences` with a unique admission-section/admission-year scope;
- adds nullable compatibility-safe first name, last name, registration number, admission section, full admission year, registration sequence, and parent registered phone columns to `student_records`;
- adds unique registration-number and section/year/sequence indexes.

Migration `2026_11_05_000002_create_guardian_student_links.php`:

- creates verified `guardian_records`, with at most one guardian record per user account;
- creates unique guardian/student relationships with authorization and revocation timestamps;
- supports many students per guardian and multiple guardians per student.

The nullable student identity columns preserve any pre-existing Phase 03A records instead of fabricating identity data. The local development database contained zero student records before migration. Both migrations were reviewed with `migrate --pretend`, then applied as SQLite batch 4; `migrate:status` reports both as `Ran`.

## Verification evidence

| Verification | Exact result |
| --- | --- |
| PHP syntax | Passed for all newly created and modified Phase 03A.1 PHP files. |
| Migration preview | Passed; emitted only the expected sequence, student identity, unique-index, guardian, relationship, and foreign-key SQL. |
| Targeted Pest | Passed: 35 tests / 292 assertions. |
| Simultaneous issuance | Passed inside the targeted and full suites: two real child PHP processes allocated against the same SQLite file and produced `KS/KJ/26/0001` and `KS/KJ/26/0002`. |
| Full Laravel pipeline | Passed with PHP 8.5.12: Pint passed, PHPStan passed with zero errors, Pest passed 96 tests / 559 assertions. |
| Targeted Vite+ check | Passed after repository formatting: six changed Vue/CSS files formatted; five analyzed frontend source files had no warnings or lint errors. |
| TypeScript | `npm run types:check` passed with no errors. |
| Production build | Passed: 3,625 modules transformed in 19.59 seconds. The existing optional `fontaine` notice is non-blocking. |
| Routes | Existing `/login`, `/student/activate/{token}`, `/staff/student-activations`, and `/student` routes remain in use; no route was added or changed. |
| Responsive browser QA | Passed at 375, 768, 844 × 390 landscape, and 1440 CSS pixels against `http://127.0.0.1:8010`. Login, staff issuance, one-time activation, Student Portal entry, and registration-number login were exercised end to end. No audited page had page-level horizontal overflow; official crest loading and expected identity content were verified. |
| Authentication regression | Covered by targeted and full suites: applicant email login, ordinary email login, passkey/MFA/recovery tests, unauthorized issuance, expired/reused/invalid credentials, record isolation, and registration-number-plus-password login passed. |
| QA cleanup | Passed: Phase 03A.1 disposable users count is zero; student records, activation credentials, student security events, registration sequences, guardian records, and guardian links are zero. One unrelated pre-existing user was preserved. |

Repository-wide `npm run check` remains blocked before analysis by the malformed `</br>` in the preserved untracked file `Keystone_Phase01L4_Final_Frontend_For_Codex/preview/Keystone_Homepage_FINAL_01L4.html`. The supplied archive was not changed. This does not affect the targeted check, TypeScript check, production build, or Laravel suite.

## Security boundaries verified

- Only an authenticated, email-verified user with `can_issue_student_activations` may issue a number and invitation.
- Public applicant registration still cannot grant the issuer capability or student access.
- Identity details are matched server-side and are never treated as credentials.
- Raw activation tokens are not stored; successful activation atomically consumes the matching credential.
- Reissue revokes an older unused invitation while retaining the permanent number.
- Student login by registration number still requires the correct password and follows Fortify's rate limiter and MFA flow.
- Student workspace authorization remains resource-specific.
- Guardian access requires a verified guardian record connected to the authenticated user and a non-revoked link to the requested student.
- Parent phone and registration number matching alone never create or authorize a guardian account.

## Outstanding issues and decisions requiring approval

1. The implementation accepts admission years from 2000 through 2099 so the `YY` segment maps unambiguously to one century. Historical pre-2000 activation/import requires an approved century policy.
2. The production database engine remains undecided. Atomic allocation and uniqueness are verified on SQLite, including a real two-process test, but transaction/locking behavior must be reverified on the selected production engine before deployment.
3. If an external environment already contains pre-03A.1 student records, their new nullable identity fields require a separately approved verified-data remediation process. The local database had none.
4. Guardian onboarding, evidence verification, staff authorization to create/revoke links, notification, retention, and parent-portal UX remain deliberately unimplemented.
5. Repository-wide frontend check remains blocked by the untouched untracked Phase 01L.4 preview syntax error described above.

## Review URL

`http://127.0.0.1:8010`

The server is using the verified isolated PHP 8.5.12 runtime and serves the intended main worktree. No commit, push, merge, dependency change, homepage redesign, or additional portal work was performed.
