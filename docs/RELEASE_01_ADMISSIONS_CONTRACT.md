# Release 0.1 admissions contract

**Superseded WhatsApp/receipt portions:** KSP-047 now accepts saved enquiry/email plus parent-sent click-to-chat. `RELEASE_01_CLICK_TO_CHAT_CONTRACT.md` is the current authority for the full same-session draft, manual WhatsApp delivery, loop prevention and private redirect routes. Reference-only receipt and automatic API template statements below describe historical revisions. Validation, permissions, durable storage and independent email requirements continue to apply.

Accepted scope: owner request of 17 December 2026. Public admission enquiries and a narrowly authorized staff register; online applicant registration and all other private school services remain unreleased. No admissions requirements or school-place decisions are inferred.

## Public submission

`GET /admissions/enquiry` renders the public Inertia form. With `Accept: application/json`, it returns a signed, session-bound `submission_token`. The normal Laravel session and CSRF protection apply to POST. No external API authentication or second user system is introduced.

`POST /admissions/enquiry` accepts `parent_name`, `phone`, `email`, `intended_grade`, `boarding_preference` (`day`, `boarding`, `not_sure`), `message`, `privacy_acknowledged=true`, `submission_token`, and an empty `website` honeypot. Phones accept eleven-digit local Nigerian numbers or international numbers beginning with +. Intended grade is free text, because the owner has not supplied a definitive admissions grade catalogue.

Normal HTML submission redirects with 303 to `/admissions/enquiry/received`. JSON returns `{ "received": true, "reference": "KSE-YYMMDD-XXXXXXXXXX" }`: 201 for a newly committed enquiry, 200 for an unchanged replay of that form. The database uniquely constrains both reference and submission UUID. Changing an already accepted form payload returns 409; it never overwrites the original. Invalid fields, expired/tampered/cross-session tokens, submissions within two seconds and populated honeypots return 422 JSON or normal Inertia validation errors. Five POST requests per minute or twenty per hour per hashed IP are allowed; further requests return 429. Missing/invalid CSRF fails with 419 outside Laravel's test environment. Tokens expire after two hours.

The receipt is session-bound and contains only its reference. It exposes neither stored contact details nor a public lookup by reference. Form, receipt, staff and authentication responses are private/no-store and noindex even when the public site is indexable. Parent name, phone, email, message and private staff notes are encrypted with Laravel's application key. Preserve that key and protected backups. No public account, role or school record is created by this form.

## Durable notifications

The enquiry, receipt identity, audit event and three notification outbox rows commit together before contacting any provider. Email goes only to configured school recipient `keystonebritish@gmail.com`; the parent's validated email is Reply-To. WhatsApp destinations are the two owner-approved school numbers. Failed notification delivery does not roll back a successful submission. Provider errors and secrets are not returned publicly.

Each notification has a claim lease, bounded attempts, next-attempt time and independent status. `admissions:deliver-notifications --limit=10` retries ready email/configured WhatsApp work; run every minute on shared hosting. Authorized staff may explicitly retry failed/unconfigured work. Accepted notifications are not re-sent by normal duplicate form submission. A provider acknowledgement is recorded as **accepted**, not inbox/handset delivered. A crash after provider acceptance but before the database acknowledgement may cause a later retry; exactly-once external delivery is not claimed. Email uses a stable Message-ID to aid tracing/deduplication.

The owner's 17 December refinement explicitly authorizes automatic **full-detail** WhatsApp alerts to both school numbers immediately after enquiry submission, without opening WhatsApp. The payload contains reference, received date/time in Lagos, parent/guardian name, phone, email, intended grade, preference and the complete message. This supersedes the earlier reference-only template contract. Parent submission still ends with the normal receipt; WhatsApp links remain optional direct-contact actions.

Use a distinct, approved `WHATSAPP_ENQUIRY_DETAILS_TEMPLATE` with three positional body parameters: reference, numbered part (`1/1`, etc.) and enquiry detail text. A conservative 800 UTF-16-unit detail budget leaves room under the provider's 1,024-character body limit. Long enquiries are split losslessly into numbered parts; line breaks/tabs are displayed as visible `↵`/`⇥` separators because provider text variables must be single-line. Each recipient/part has its own durable outbox row, unique constraint and acceptance/retry state. Successful parts are not resent when a later part fails. Stored contact content stays encrypted in the original enquiry; outbox rows store only part numbers/provider status. Provider calls execute after the receipt response, with bounded scheduled retry as a recovery path.

Automatic WhatsApp remains disabled unless official Cloud API settings are supplied privately: enabled flag, valid Meta phone-number ID, access token, supported Graph version, approved full-details template/language and the school recipients' required opt-in. An old reference-only template is not silently reused. Production delivery and webhook receipt verification must be completed before calling that channel delivered. Direct `wa.me` links work independently and let parents review the prefilled message before sending. See `RELEASE_01_WHATSAPP_SETUP.md` for the exact template and remaining configuration. Provider contract: [Meta template components](https://developers.facebook.com/documentation/business-messaging/whatsapp/templates/components) and [Messages API](https://developers.facebook.com/documentation/business-messaging/whatsapp/reference/whatsapp-business-phone-number/message-api).

## Protected management

`GET /admin/admission-enquiries` lists/paginates enquiries, optionally filtered by `status`. `GET /admin/admission-enquiries/{id}` shows details, notification states and audit history. `PATCH /admin/admission-enquiries/{id}` accepts only one of `new`, `contacted`, `follow_up_required`, `resolved`, and an optional private note. `POST /admin/admission-enquiries/{id}/notifications/retry` is rate limited and audited.

All management routes require existing Fortify authentication, verified email and the explicit `can_manage_admission_enquiries` capability. This capability defaults to false and is not publicly mass assignable. It grants no administrator, teacher, parent, student or CBT permissions. Public Release 0.1 sign-in, password recovery, passkeys and MFA are limited to this staff capability; ordinary application authentication behavior is preserved when the public-release restriction is off.

Authorized staff issuance uses the console-only `admissions:invite-staff <approved-email> --issue-access` command. It refuses to silently upgrade an existing non-capable identity, creates no known/shared password, and emails the existing Fortify password-setup link. The recipient must set their own password and verify email. No production identity should be invented or email verification bypassed.

## Verification and remaining operational decisions

Reproducible HTTP behavior, provider-acknowledgement/failure cases and authorization assertions are in `tests/Feature/Admissions/PublicAdmissionEnquiryTest.php`; they use synthetic databases and mail/HTTP stand-ins. They are not evidence of real Gmail or WhatsApp delivery. No Postman CLI, workspace publishing or Postman run is claimed.

There is no public export or delete endpoint. A retention period and school-authorized staff recipients require an owner decision before automated retention or additional access is enabled. Private backup access follows the existing hosting account boundaries.
