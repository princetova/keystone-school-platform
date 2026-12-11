# Phase 03G.3 — School Announcements & In-App Notifications Result

Date: 2026-12-12
Branch: `main`
Repository: `C:\Users\HP\Herd\keystone-school-platform`

## Existing infrastructure reused

- Existing verified Fortify users and portal authentication.
- Existing academic sessions, grades, offerings, enrollments and teaching assignments.
- Existing guardian records and non-revoked guardian-student links.
- Existing capability/gate style, Inertia shared props and portal layouts.
- Existing public `WebsiteContent` publishing remains unchanged and is not used for private announcements.

## Implemented architecture

- Added migration `2026_12_12_000031_create_announcement_notification_tables.php` with default-false author/reviewer/publisher capabilities, announcements, immutable content snapshots, append-only workflow events and unique per-user read records.
- Added `Announcement`, `AnnouncementVersion`, `AnnouncementEvent` and `AnnouncementRead` models.
- Added `AnnouncementService` with plain-text sanitization, lifecycle transitions, Africa/Lagos scheduling, expiration gating and current authorization checks.
- Added `/admin/announcements` management/editor routes and `/staff/announcements` author listing. Teachers may author only offering-targeted drafts for active assigned offerings; they cannot self-publish or target school-wide audiences.
- Added `/notifications`, detail and read routes. Shared Inertia data provides an authorized unread count for portal navigation.
- Added responsive notification centre, detail and announcement editor pages using Lora/DM Sans, Keystone colours, restrained surfaces, keyboard-safe controls and reduced-motion CSS.
- Parent unread count is connected to the existing parent dashboard. Student and staff layouts expose a notification link and unread badge.

## Audience and privacy rules

Audience eligibility is re-evaluated on every read/count request:

- `all`, `students`, `parents` and `staff` use verified school identity records.
- `grade` and `offering` audiences use current enrollment, active assigned-teacher and active guardian-link records.
- `student` audiences use the student's authenticated record or a non-revoked verified guardian link.
- Revoked guardian links immediately remove visibility and unread state access.
- Unpublished, future-scheduled, expired and archived announcements are unavailable by direct URL.
- Related destinations are a server-validated route allow-list; arbitrary external redirects are not supported.

## Verification

- Migration applied locally as batch 26.
- Focused announcement tests: **3 passed, 50 assertions**.
- Complete Laravel/Pest suite: **250 passed, 2,667 assertions**.
- PHPStan: **passed, 0 errors**.
- TypeScript (`npm run types:check`): **passed**.
- Production build with Herd PHP 8.5: **passed**, 3,801 modules transformed. The existing unresolved Phase 01W media URL warning remains a runtime asset concern.
- Scoped Pint for all changed PHP files: **passed**.
- Browser QA was not claimed because no approved seeded administrator, teacher, student or guardian credentials were available. Responsive and reduced-motion behavior is covered by the built pages and scoped frontend checks.

## Explicit boundaries

- No SMS, WhatsApp, email campaign, push notification, chat, direct parent-teacher messaging or external notification service was introduced.
- No public News & Events content is automatically copied into private announcements.
- Scheduled visibility is server-enforced on requests; no background delivery job is claimed.
- Rich HTML authoring is intentionally excluded. Body content is sanitized to plain text.
