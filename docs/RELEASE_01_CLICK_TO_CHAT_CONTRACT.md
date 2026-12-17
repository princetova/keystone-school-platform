# Release 0.1 — accepted click-to-chat contract

Owner decision, 17 December 2026: adopt the saved-enquiry/email plus WhatsApp click-to-chat journey. This supersedes automatic API delivery without a parent redirect. Meta returned webhook error 131031 for its test account; Business Support Home required verification. Meta approval, API tokens, templates and Zapier are no longer prerequisites for this release.

Validate and durably save the enquiry and its email outbox before reporting receipt. Process email independently through existing Laravel mail configuration to `keystonebritish@gmail.com`. This does not copy the WilliamsLarry recipient/credentials, select Resend without configuration, or establish actual inbox delivery.

Show the saved reference and open a full-detail draft for official Line 1, **08032200728 / 2348032200728**. The parent must press **Send** inside WhatsApp. Keep the equivalent action for Line 2, **07072055517 / 2347072055517**. A link targets one conversation; reaching both requires the parent to send separately. A one-time, reference-only browser marker prevents refresh/back loops. Explicit retry buttons remain available. The enquiry remains saved if WhatsApp is closed or unavailable.

The draft contains the reference, Lagos received time, parent name, phone, email, intended grade, preference and complete message. Unicode, punctuation and newlines are encoded without truncation. A review/copy option remains on the saved receipt. Actual device/app URL limits and phone delivery require device acceptance; a URL test is not a received message.

`GET /admissions/enquiry/whatsapp/{line}` accepts only 1 or 2, loads the record from the submitting session, ignores supplied reference/phone/URL overrides, and redirects only to a fixed WhatsApp destination with encoded full details. Normal text uses `https://wa.me/<number>?text=...`. Supplementary Unicode uses the equivalent public `https://api.whatsapp.com/send?phone=<number>&text=...` share page because the wa.me redirect replaced emoji with U+FFFD during verification. This is public click-to-chat, not the authenticated Business/Cloud API. The customer journey is identical. There is no public record lookup. Other/expired sessions return to the form. Responses are private/no-store/noindex with no-referrer on the handoff.

The receipt includes the current session's full draft for review/copy, intentionally superseding its earlier reference-only payload. It remains session-bound, private/no-store/noindex with encrypted Inertia history. The form explains email notification and the explicit WhatsApp Send step. No private API credential is sent to the browser.

WhatsApp outboxes are `manual_required`, never accepted/sent/delivered. There is one manual row per official recipient. Scheduled retries never press Send for a parent. The fixed approved `click_to_chat` mode disables API delivery even if legacy credentials exist. Earlier API preparation is historical/gated; migrations and records are preserved. No new table, framework, authentication system or dependency is required.

Duplicate submissions reuse their record and accepted email. Mail failure does not erase an enquiry or block the handoff. Invalid/spam/rate-limited requests cannot obtain another person's draft. Staff permissions, audit history, unreleased portals and approved public appearance remain protected.

Provider contract: [WhatsApp click-to-chat documentation](https://faq.whatsapp.com/5913398998672934/). Actual email delivery and owner phone testing remain separate release acceptance checks.
