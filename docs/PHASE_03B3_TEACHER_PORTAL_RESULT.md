# Phase 03B.3 — Teacher Portal Foundation and Authorized Teaching Assignments Result

Date: 2026-11-05

Branch: `main`

Repository HEAD inspected at start: `52a02607fbe52899681213b1ee0b69a030ef6048`

Verified application commit: `62c8ff29d8d3565b93d54c5bf88c710bca35c940`

## Outcome

Phase 03B.3 is implemented and technically verified across the Laravel backend, Fortify authentication flow, authorization boundaries, database schema, Vue/Inertia frontend and responsive browser behavior.

The implementation introduces school-authorized teacher activation and assignment to existing Phase 03B.2 academic offerings. It does not introduce public teacher registration, a final role model, class arms, timetables, attendance, lesson content or an examination-authoring workflow.

## Functionality genuinely working

- A verified account with the explicit default-false `can_provision_teacher_accounts` capability can open `/staff/teachers`, create a minimal school-authorized teacher record and send a private one-time activation invitation.
- The raw activation token is delivered in the notification but only its SHA-256 hash is stored. Credentials expire, work once and are revoked when an unused invitation is reissued.
- First-time activation requires the invitation plus matching first name, last name and approved email. It atomically consumes the credential, creates a Fortify user with an already-verified invitation email, links the teacher record, records a security event, signs the teacher in and redirects to `/teacher`.
- Public applicant registration cannot create a teacher record or set teacher-provisioning, teaching-assignment or academic-management capabilities.
- Activated teacher accounts receive no staff-management capability. Existing password login and passkey destination logic route only an active linked teacher record to `/teacher`.
- A separately authorized account with `can_manage_teaching_assignments` can assign an activated/non-deactivated teacher record to an existing academic offering. This capability does not grant teacher provisioning or academic-enrollment management.
- Duplicate active teacher/offering assignments are rejected by validation and protected by a database unique constraint.
- Assignment corrections supersede the previous row and create a replacement row. Revocations clear the current marker. Neither action deletes history.
- Immutable assignment events record the teacher, assignment, source/target offering, actor, reason, context and event time.
- `/teacher` requires `auth` and `verified`, then verifies an active owner-linked teacher record through policy. It returns only active assignments in the explicitly current academic session.
- Class rosters include only current `enrolled` student rows matching an assigned offering's exact session and grade. Parent phone, email and unrelated students are not returned.
- The teacher dashboard displays the real teacher name/email, current session, assigned subjects, authorized grade-level class lists, profile/logout entry and a truthful examination placeholder.

## Security and authorization boundaries

- Teacher activation routes are guest-only. Administration and workspace routes use the existing web/Fortify session stack.
- Provisioning, assignment management and academic-enrollment management are three independent capabilities. All default to false and are not included in the `User` fillable attributes.
- Route middleware and authorized FormRequests enforce staff capabilities server-side; hiding controls in Vue is not treated as authorization.
- The teacher workspace does not accept a teacher ID from the client. It resolves the record from the authenticated user's ID and rejects missing/deactivated links.
- Assignment reads are teacher-owner scoped, active/current-marker scoped and current-session scoped. Roster reads are derived from those assignments.
- One-time credential consumption and assignment mutation use database transactions and row locks. Unique indexes remain the final duplicate boundary.
- Teacher security and assignment event models reject Eloquent update/delete operations. Raw invitation tokens and passwords are not written to audit context.
- Teachers cannot manage sessions, grades, subjects, enrollments, teacher accounts or teaching assignments unless a separate staff capability is explicitly granted.

These capabilities are a narrow implementation boundary, not the final school role, delegation or privileged-access architecture.

## Database changes

Three migrations were reviewed with `migrate --pretend` before application and ran locally as SQLite batch 6:

1. `2026_11_05_000006_add_teacher_administration_capabilities_to_users_table.php`
    - Adds default-false `users.can_provision_teacher_accounts` and `users.can_manage_teaching_assignments`.
2. `2026_11_05_000007_create_teacher_identity_tables.php`
    - Adds unique owner-linked `teacher_records`.
    - Adds hashed/expiring/used/revoked `teacher_activation_credentials`.
    - Adds append-only `teacher_security_events` with actor, request metadata and context.
3. `2026_11_05_000008_create_teaching_assignment_tables.php`
    - Adds `teaching_assignments` referencing existing academic offerings, with current marker, correction/revocation state and history link.
    - Adds a unique teacher/offering/current-marker constraint and offering/current index.
    - Adds append-only `teaching_assignment_events` with offering transition, actor, reason and context.

All existing migrations and all three Phase 03B.3 migrations report `Ran`.

Production database selection remains deferred. Revalidate nullable-unique behavior, locks, transaction retries, indexes and foreign-key actions against the approved production engine before deployment.

## Frontend implementation

- Added a dedicated school-authorized teacher activation interface with explicit valid, invalid, expired and used states.
- Added a staff teacher-administration interface with separated invitation and assignment permissions, assignment creation/correction/revocation controls, teacher register and historical assignment register.
- Added a Teacher Portal dashboard with desktop sidebar, keyboard-contained mobile drawer, real current-session assignments and scoped rosters.
- Used the official Keystone crest, Lora headings, DM Sans body text, the established navy/blue/gold direction, sharp edges and selective visible glass.
- Added labelled controls, server validation feedback, processing-disabled actions, error-summary focus, skip navigation, visible focus, responsive table-to-record behavior, truthful empty states and reduced-motion fallbacks.

No dependency, homepage component, public layout, authentication page, database engine or technology stack was changed.

## Verification results

| Check                          | Exact result                                                                                                                                                                                                                                |
| ------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Baseline before implementation | Passed: Pint, PHPStan zero errors, 105 Pest tests / 701 assertions.                                                                                                                                                                         |
| PHP syntax                     | Passed for all 30 changed/new PHP source, migration, route and test files.                                                                                                                                                                  |
| Migration dry run              | Passed; generated SQL matched the reviewed capabilities, teacher identity, one-time credential, security-event, assignment-history and assignment-event scope.                                                                              |
| Local migrations               | Passed; three migrations applied as SQLite batch 6 and all migrations report `Ran`.                                                                                                                                                         |
| Initial targeted Pest          | 6 of 10 passed; four Inertia response tests failed only because the production Vite manifest did not yet contain the new pages.                                                                                                             |
| Final targeted Pest            | Passed: 10 tests / 259 assertions.                                                                                                                                                                                                          |
| PHPStan correction gate        | Initial run found one roster return-type mismatch because nested Collections crossed the Inertia boundary. The payload was normalized to plain arrays. Final PHPStan: zero errors.                                                          |
| Complete Laravel pipeline      | Passed under PHP 8.5.12: Pint passed, PHPStan zero errors, 115 Pest tests / 960 assertions.                                                                                                                                                 |
| TypeScript                     | `npm run types:check` passed.                                                                                                                                                                                                               |
| Scoped frontend check          | Passed: all six Phase 03B.3 Vue/CSS files are correctly formatted; the three Vue files have no warnings or lint errors.                                                                                                                     |
| Production build               | Passed: 3,637 modules transformed in 7.62 seconds. The optional `fontaine` notice is non-blocking.                                                                                                                                          |
| Route review                   | Passed: five teacher activation/administration/workspace routes and three assignment routes have the intended guest/auth/verified/capability middleware.                                                                                    |
| Authenticated browser QA       | Passed for activation at 1440, 390 and 320 CSS pixels; administration at 1440, 768, 390 and 320; dashboard at 1440, 768, 390, 375 and 320. Expected roots/headings rendered and page-level horizontal overflow was false at every viewport. |
| Visual review                  | Representative activation mobile, administration desktop/mobile and dashboard desktop/mobile captures were inspected and remained readable, sharp-edged and consistent.                                                                     |
| Cleanup                        | Passed: disposable QA users, records, credential, assignment, enrollment and QA catalogue rows were removed; hidden Chrome was stopped and three verified temporary profiles were deleted.                                                  |

Repository-wide `npm run check` was attempted but cannot be claimed as passing: formatting stops on the pre-existing malformed `</br>` in `Keystone_Phase01L4_Final_Frontend_For_Codex/preview/Keystone_Homepage_FINAL_01L4.html`. The task prohibited modifying that historical preview. All Phase 03B.3 frontend files pass their scoped check.

Responsive evidence is stored outside the repository at `C:\Users\HP\Documents\ChatGPT\KeystoneBritishSchools\verification\phase03b3`.

## Files changed in the verified application commit

### Backend, authentication and authorization

- `app/Http/Controllers/Teacher/TeacherActivationController.php`
- `app/Http/Controllers/Teacher/TeacherAdministrationController.php`
- `app/Http/Controllers/Teacher/TeacherWorkspaceController.php`
- `app/Http/Controllers/Teacher/TeachingAssignmentController.php`
- `app/Http/Requests/Teacher/CorrectTeachingAssignmentRequest.php`
- `app/Http/Requests/Teacher/RevokeTeachingAssignmentRequest.php`
- `app/Http/Requests/Teacher/StoreTeacherInvitationRequest.php`
- `app/Http/Requests/Teacher/StoreTeachingAssignmentRequest.php`
- `app/Http/Responses/KeystoneLoginResponse.php`
- `app/Http/Responses/KeystonePasskeyLoginResponse.php`
- `app/Http/Responses/KeystoneVerifyEmailResponse.php`
- `app/Models/AcademicOffering.php`
- `app/Models/TeacherActivationCredential.php`
- `app/Models/TeacherRecord.php`
- `app/Models/TeacherSecurityEvent.php`
- `app/Models/TeachingAssignment.php`
- `app/Models/TeachingAssignmentEvent.php`
- `app/Models/User.php`
- `app/Notifications/TeacherActivationInvitation.php`
- `app/Policies/TeacherRecordPolicy.php`
- `app/Policies/TeachingAssignmentPolicy.php`
- `app/Providers/AppServiceProvider.php`
- `app/Services/TeachingAssignmentService.php`
- `config/keystone.php`
- `routes/web.php`

### Migrations

- `database/migrations/2026_11_05_000006_add_teacher_administration_capabilities_to_users_table.php`
- `database/migrations/2026_11_05_000007_create_teacher_identity_tables.php`
- `database/migrations/2026_11_05_000008_create_teaching_assignment_tables.php`

### Frontend

- `resources/css/keystone-teacher-activation.css`
- `resources/css/keystone-teacher-administration.css`
- `resources/css/keystone-teacher-portal.css`
- `resources/js/pages/staff/TeacherAdministration.vue`
- `resources/js/pages/teacher/Activation.vue`
- `resources/js/pages/teacher/Dashboard.vue`

### Tests

- `tests/Feature/Teacher/TeacherActivationTest.php`
- `tests/Feature/Teacher/TeachingAssignmentTest.php`

## Documentation changed after application verification

- `docs/DECISIONS.md`
- `docs/DEVELOPMENT_STATUS.md`
- `docs/CODEX_HANDOFF.md`
- `docs/PHASE_03B3_TEACHER_PORTAL_RESULT.md`

## Review URLs

Base local review URL: `http://127.0.0.1:8010`

- Teacher activation: `/teacher/activate/{private-one-time-token}`
- Teacher administration: `/staff/teachers`
- Teacher workspace: `/teacher`
- Existing secure login: `/login`

The staff and teacher pages require appropriately authorized local accounts; no public role selector or demonstration bypass was added.

## Outstanding issues and decisions requiring approval

- Final staff role/permission architecture, delegation, privileged-access review and a supported capability-administration workflow.
- Whether an already-existing applicant/student/guardian account may later receive a teacher relationship, and the final multi-role identity precedence rules.
- Teacher deactivation/reactivation, staff transfer and account-recovery administration workflows.
- Approved teacher identifiers and any additional verified staff identity fields.
- Approved class subdivisions/arms and whether roster scope must be narrower than grade/session.
- Approved timetable, attendance, lesson-note, assignment and messaging data models.
- Examination question authoring, Word import, review/approval, eligibility, attempts and marking workflows.
- Real deployment mail transport and invitation-delivery verification.
- Production database selection and production-engine concurrency verification.

No homepage redesign, public page, parent portal, complete teacher module, examination engine, class-arm model, deployment, push or merge was performed.
