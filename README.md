# Keystone British Schools

Private source repository for the existing Laravel 13, Vue 3, TypeScript and Inertia application.

Live public website: https://keystonebritish.org

## Branches and manual releases

- `development`: verified public release baseline plus repository setup/documentation. Default working branch for future reviewed integration.
- `production`: GitHub-compatible equivalent of the last deployed application. A GitHub push does not deploy the website.
- Historical `main`, `codex/*` and `feature/*` branches retain their committed development lines. Uncommitted authentication, media-loading and theory-selection work remains preserved locally and is not represented as published or approved.

Promote only reviewed, tested work to production. Namecheap deployment remains manual, with production backups and verification. No deployment workflow or hosting credential is configured in this repository.

## Large original media and history

Two original videos exceed GitHub's regular-file limit and are stored with Git LFS. Install Git LFS before cloning, then run `git lfs install` and `git lfs pull`. Preserve the original recordings; pointer text is not a playable video. No media was compressed or replaced in this setup.

LFS conversion was performed in a separate copy. All 114 existing commits retain their authors, dates, messages and parent relationships; differences are limited to the two media pointers and `.gitattributes`. This necessarily changes some commit IDs on GitHub. `docs/github/HISTORY_COMMIT_MAP.csv` maps original IDs to GitHub equivalents. A verified, complete original-history bundle remains locally in `github-push-preparation/keystone-original-history.bundle`; it is deliberately not uploaded as a deployment archive.

Original live application ID: `bb1c9842a4a01fb01c4131f72961f8864837cd0a`.
GitHub equivalent: `b538a2e428aa33ebe242bc534b6676adab2eacd3`.

The original local branches and uncommitted work were not rewritten. Do not force-push their pre-LFS history onto GitHub. Use the GitHub-compatible development branch for future publication and consult the handoff before moving between worktrees.

## Local development

Read `AGENTS.md`, `docs/DEVELOPMENT_CONTRACT.md`, architecture, decisions and handoff first. Use PHP 8.5, Composer and the existing Node toolchain. Install locked dependencies with `composer install` and `npm ci`. Create your own private `.env` from `.env.example`, configure an isolated local database, and generate a local application key. Never commit keys, production records, database dumps, QA access details or deployment archives.

Public-only release boundaries remain in place until separately approved. Do not run migrations against production as part of repository setup.

## Release references

Annotated tags record Release 0, Release 0.1, the public refinement and the SS3 JAMB announcement. Tag annotations include original deployed IDs and their GitHub-compatible equivalents. Consult `docs/GITHUB_REPOSITORY_SETUP_RESULT.md` for the audit and preservation evidence.
