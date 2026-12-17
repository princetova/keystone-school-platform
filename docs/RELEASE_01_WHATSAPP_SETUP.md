# Automatic full-enquiry WhatsApp alerts

**Historical / superseded by KSP-047:** the owner has chosen email plus parent-sent click-to-chat. Meta account approval, sender registration, templates and API credentials are not prerequisites for the current release. The test account was created by the owner but failed with 131031 and a business-verification restriction; no successful phone delivery is claimed. Do not follow this older setup to activate API sending. Read `RELEASE_01_CLICK_TO_CHAT_CONTRACT.md` and its result report instead.

Owner refinement, 17 December 2026: pressing **Send admission enquiry** must automatically notify **07072055517** and **08032200728** with the complete enquiry. It must not require the parent to open WhatsApp. This supersedes the initial reference-only notification payload. The owner confirmed that Keystone has **no Meta Cloud API account/token yet** and requested setup assistance.

## Implemented flow

The original enquiry and all recipient/part outboxes are saved in one transaction. The normal receipt response is sent before external provider calls. Email and both WhatsApp recipients then process independently. Details contain the school reference, Lagos received time, name, phone, email, intended grade, day/boarding preference and the full parent message. Neither private management URLs nor manual WhatsApp links substitute for these details.

The provider requires approved templates for business-initiated messages outside an active customer-service window. The proposed template is `whatsapp/admission-enquiry-details.template.json`; its three positional body variables are reference, part number and detail text. It must be approved by Meta; a file in this repository is not provider approval. The 1,024-character template-body limit is protected using an 800 UTF-16-unit detail budget. Full ASCII/Unicode messages, including the entire allowed 4,000-character enquiry, split into numbered parts. Newlines/tabs are rendered as visible ↵/⇥ separators inside provider variables; no text is truncated.

Each recipient/part is independently unique, retried and acknowledged. Accepted parts are skipped on duplicate submissions and partial-failure retries. Contact/message text remains encrypted in the enquiry table; the new migration adds only `part_index` and `part_count` to notification metadata and extends its unique index. Existing rows default to part 1/1; accepted historical reference-only notifications are not silently re-sent. Enquiries received before API setup retain unconfigured notifications, which require explicit authorized retry once ready.

The parent-facing notice explicitly discloses sharing with authorized admissions staff through email and the two school WhatsApp lines. An API error never deletes a received enquiry or opens WhatsApp on the parent's device. “Accepted” still means provider acknowledgement, not handset delivery. Actual delivery must be confirmed using the phones/provider delivery receipts before enabling claims of live delivery.

## Owner-assisted Meta onboarding

Use [Meta's official setup guide](https://developers.facebook.com/documentation/business-messaging/whatsapp/get-started). Sign in privately at the [Meta App Dashboard](https://developers.facebook.com/apps), complete developer registration if requested, and create an app with the WhatsApp use case under the school's business portfolio. Complete account/legal/identity/phone verification personally; do not share passwords, OTPs, recovery codes or access tokens in chat.

First use Meta's test sender and add/verify both school receiving numbers in API Setup. Verify a test reaches each phone. Then configure a school-controlled production sending number, approved template and a suitable production system-user token. Do not move either receiving number off its current WhatsApp account during setup. Use a sender distinct from both alert recipients so both lines can receive the alerts. Obtain owner approval for any paid service or billing step; no spending/account purchase is authorized by this implementation.

Provider documents: [template components and limits](https://developers.facebook.com/documentation/business-messaging/whatsapp/templates/components), [messages endpoint](https://developers.facebook.com/documentation/business-messaging/whatsapp/reference/whatsapp-business-phone-number/message-api). No unofficial WhatsApp automation service, browser-session bot, personal-account scraping or client-exposed API token is introduced.

## Private configuration and verification

Enter these **privately on the server**, never in chat, Git, Vite variables or public JavaScript:

```dotenv
ADMISSIONS_WHATSAPP_ENABLED=true
WHATSAPP_ACCESS_TOKEN=PRIVATE_PRODUCTION_TOKEN
WHATSAPP_PHONE_NUMBER_ID=VERIFIED_SENDING_PHONE_NUMBER_ID
WHATSAPP_GRAPH_VERSION=v27.0
WHATSAPP_ENQUIRY_DETAILS_TEMPLATE=keystone_admission_enquiry_details
WHATSAPP_TEMPLATE_LANGUAGE=en_US
```

These are placeholders, not working credentials. Existing `WHATSAPP_ENQUIRY_TEMPLATE` is retained only as a legacy configuration name and is not used by the full-detail sender. Recipient numbers are fixed server-side as 2348032200728 and 2347072055517. Confirm current provider API version, template/language approval and recipients' opt-in before activation. Use an approved production token, not the short-lived dashboard test token.

Review/apply both additive Release 0.1 migrations after the existing Release 0 baseline. Rebuild config/routes/views and deploy the matching production frontend. Retry recovery is bounded, once per minute:

```cron
* * * * * cd /home/keysdhsd/keystone-preview && /opt/alt/php85/usr/bin/php artisan admissions:deliver-notifications --limit=10 >> storage/logs/admissions-delivery-cron.log 2>&1
```

Preserve existing cron entries, private APP_KEY and records. Do not use migration rollback to discard message parts: the new migration refuses a destructive down operation once multipart records exist. Code rollback may leave the additive metadata safely in place.

Release acceptance requires one clearly labelled synthetic HTTPS enquiry, its database receipt, complete details on **both actual phones**, recipient/part notification states, and a failure/retry check without resending accepted parts. The parent must receive the normal website confirmation with no WhatsApp navigation. Verify real email too. Do not send real family data as a setup test.

Current status: full-detail sender implemented locally; Meta onboarding, approved template/token, production deployment and actual two-phone delivery are pending. cPanel private sign-in is also still required for the previously authorized deployment.
