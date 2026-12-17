# Release 0.1 admissions contract

Accepted scope: owner request of 17 December 2026. Public admission enquiries and a narrowly authorized staff register; online applicant registration and all other private school services remain unreleased. No admissions requirements or school-place decisions are inferred.

## Public submission

`GET /admissions/enquiry` renders the public Inertia form. With `Accept: application/json`, it returns a signed, session-bound `submission_token`. The normal Laravel session and CSRF protection apply to POST. No external API authentication or second user system is introduced.

`POST /admissions/enquiry` accepts `parent_name`, `phone`, `email`, `intended_grade`, `boarding_preference` (`day`, `boarding`, `not_sure`), `message`, `privacy_acknowledged=true`, `submission_token`, and an empty `website` honeypot. Phones accept eleven-digit local Nigerian numbers or international numbers beginning with +. Intended grade is free text, because the owner has not supplied a definitive admissions grade catalogue.

Normal HTML submission redirects with 303 to `/admissions/enquiry/received`. JSON returns `{ "received": true, "reference": "KSE-YYMMDD-XXXXXXXXXX" }`: 201 for a newly committed enquiry, 200 for an unchanged replay of that form. The database uniquely constrains both reference and submission UUID. Changing an already accepted form payload returns 409; it never overwrites the original. Invalid fields, expired/tampered/cross-session tokens, submissions within two seconds and populated honeypots return 422 JSON or normal Inertia validation errors. Five POST requests per minute or twenty per hour per hashed IP are allowed; further requests return 429. Missing/invalid CSRF fails with 419 outside Laravel's test environment. Tokens expire after two hours.

The receipt is session-bound and contains only its reference. It exposes neither stored contact details nor a public lookup by reference. Form, receipt, staff and authentication responses are private/no-store and noindex even when the public site is indexable. Parent name, phone, email, message and private staff notes are encrypted with Laravel's application key. Preserve that key and protected backups. No public account, role or school record is created by this form.

## Durable notifications

The enquiry, receipt identity, audit event and three notification outbox rows commit together before contacting any provider. Email goes only to configured school recipient `keystonebritish@gmail.com`; the parent's validated email is Reply-To. WhatsApp destinations are the two owner-approved school numbers. Failed notification delivery does not roll back a successful submission. Provider errors and secrets are not returned publicly.

Each notification has a claim lease, bounded attempts, next-attempt time and independent status. `admissions:deliver-notifications --limit=10` retries ready email/configured WhatsApp work; run every five minutes on shared hosting. Authorized staff may explicitly retry failed/unconfigured work. Accepted notifications are not re-sent by normal duplicate form submission. A provider acknowledgement is recorded as **accepted**, not inbox/handset delivered. A crash after provider acceptance but before the database acknowledgement may cause a later retry; exactly-once external delivery is not claimed. Email uses a stable Message-ID to aid tracing/deduplication.

Automatic WhatsApp is disabled unless all official Cloud API settings are supplied privately. It sends an approved template with exactly one body parameter: the enquiry reference, not family contact details. Enable only with a valid Meta phone-number ID, access token, supported Graph version, approved template/language and the school recipients' required opt-in. Production delivery and webhook receipt verification must be completed before calling that channel delivered. Direct `wa.me` links work independently and let parents review the prefilled message before sending.

## Protected management

`GET /admin/admission-enquiries` lists/paginates enquiries, optionally filtered by `status`. `GET /admin/admission-enquiries/{id}` shows details, notification states and audit history. `PATCH /admin/admission-enquiries/{id}` accepts only one of `new`, `contacted`, `follow_up_required`, `resolved`, and an optional private note. `POST /admin/admission-enquiries/{id}/notifications/retry` is rate limited and audited.

All management routes require existing Fortify authentication, verified email and the explicit `can_manage_admission_enquiries` capability. This capability defaults to false and is not publicly mass assignable. It grants no administrator, teacher, parent, student or CBT permissions. Public Release 0.1 sign-in, password recovery, passkeys and MFA are limited to this staff capability; ordinary application authentication behavior is preserved when the public-release restriction is off.

Authorized staff issuance uses the console-only `admissions:invite-staff <approved-email> --issue-access` command. It refuses to silently upgrade an existing non-capable identity, creates no known/shared password, and emails the existing Fortify password-setup link. The recipient must set their own password and verify email. No production identity should be invented or email verification bypassed.

## Verification and remaining operational decisions

Reproducible HTTP behavior, provider-acknowledgement/failure cases and authorization assertions are in `tests/Feature/Admissions/PublicAdmissionEnquiryTest.php`; they use synthetic databases and mail/HTTP stand-ins. They are not evidence of real Gmail or WhatsApp delivery. No Postman CLI, workspace publishing or Postman run is claimed.

There is no public export or delete endpoint. A retention period and school-authorized staff recipients require an owner decision before automated retention or additional access is enabled. Private backup access follows the existing hosting account boundaries.
