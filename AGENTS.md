# Keystone School Platform Agent Instructions

This repository is the source of truth for the Keystone British Schools platform. AI-session memory is supplementary and must never override the repository, Git history, or approved decisions.

## Before modifying code

1. Read `docs/PROJECT_VISION.md`, `docs/ARCHITECTURE.md`, `docs/DECISIONS.md`, `docs/DEVELOPMENT_STATUS.md`, and `docs/CODEX_HANDOFF.md`.
2. Inspect the current branch, recent commits, and working-tree status. Preserve unrelated user changes.
3. Confirm the approved task and remain inside its scope.
4. Check the applicable framework and package documentation when a version-sensitive decision is required.

## Architecture and product authority

- The user and ChatGPT retain authority over product requirements and major architecture decisions.
- Do not introduce a major framework, persistence, authentication, authorization, offline, deployment, or module-boundary change silently. Record a proposal in `docs/DECISIONS.md` and obtain approval first.
- The official authentication starter kit is scaffolding, not the final school identity and authorization model.
- Do not create school business-domain tables, placeholder portals, or speculative screens without an approved specification.
- Keep confirmed requirements clearly separated from proposals and future capabilities.

## Development standards

- Preserve Laravel's official generated structure unless an approved decision says otherwise.
- Use readable, narrowly scoped changes. Avoid premature abstractions and unrelated redesigns.
- Protect children's data and all secrets. Never commit `.env`, credentials, API keys, passwords, student data, or private records.
- Validate authorization at both role and resource levels when protected features are eventually implemented.
- Never display a success state for an offline action until the authoritative server has confirmed it.
- Public-facing design must be editorial, cinematic, accessible, responsive, and distinctive. Avoid repetitive rounded-card templates, excessive glassmorphism, generic illustrations, and unnecessary animation.
- Approved future typography is Lora Bold for headings and DM Sans for body/interface text. Do not redesign the generated starter screens merely to apply it.

## Local environment

- The site is served by Laravel Herd at `http://keystone-school-platform.test`.
- Herd provides PHP 8.5 for this site. The machine-wide shell may resolve XAMPP PHP 8.2 first, which is incompatible with Laravel 13.
- Prefer `herd php`, `herd composer`, or temporarily prepend `%USERPROFILE%\.config\herd\bin` to `PATH` for project commands. Do not change system software or global configuration without authorization.
- SQLite is the temporary Phase 00 development database. The production database remains undecided.

## Verification and handoff

- Run checks appropriate to the change. For the complete baseline, use `composer test`, `npm run check`, `npm run types:check`, and `npm run build`.
- Report exactly what ran and what passed. A focused check is not evidence that the full suite passed.
- Update `docs/DEVELOPMENT_STATUS.md` and `docs/CODEX_HANDOFF.md` whenever implementation state, verified tests, blockers, or the next approved task changes.
- Record the latest verified implementation commit and current branch in the handoff.
- Do not push, create a remote repository, or publish the application without explicit authorization.
