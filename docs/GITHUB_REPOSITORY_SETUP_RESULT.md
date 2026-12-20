# GitHub repository setup and audit

## Completed private GitHub publication — 2026-12-20

The private repository is https://github.com/princetova/keystone-school-platform. Full source publication succeeded with a normal atomic push: nine intended branches and five annotated tags matched their local Git object IDs. The unrelated Dependabot branch was preserved. `development` is the default branch; `production` is pinned to `b538a2e428aa33ebe242bc534b6676adab2eacd3`, the LFS-compatible equivalent of the live original `bb1c9842a4a01fb01c4131f72961f8864837cd0a`. No deployment occurred. The final documentation commit is identified in the external `github-push-preparation/FINAL_CHECKPOINT.json` to avoid a self-referential commit hash.

All 114 original commits remain in the converted history, with authors, dates, messages and parent relationships verified. Original IDs and branches remain unchanged locally; the verified original-history recovery bundle and `docs/github/HISTORY_COMMIT_MAP.csv` preserve the exact original history and ID mapping. Git LFS conversion necessarily changes GitHub commit IDs; it does not represent a new application implementation. The two original videos exceeding 100 MiB are both stored remotely in Git LFS (676399999 bytes total). The successful owner-approved one-time backup job verified their complete byte counts and SHA-256 hashes; authenticated downloads returned valid byte ranges matching the originals. The job is now inactive (`deleted` in GitHub's workflow registry after restoring the default branch), and no repository-write workflow exists on the default branch. The isolated helper branch remains only as an audit record. Job: https://github.com/princetova/keystone-school-platform/actions/runs/50671083495.

A fresh bare metadata clone verified that every mapped original commit and every publishing-copy commit was present, and `git fsck --connectivity-only` passed. Remote privacy, default branch, all expected branches/tags, zero repository hooks and zero Actions secrets were verified. Credentials remained private. Whole-history Gitleaks verification passed after reviewing only the documented integrity-checksum false positive; no credential rule was disabled. Ignore rules exclude private configuration, records, databases and deployment/recovery archives. Neither GitHub billing nor account-wide quotas were changed.

The existing historical `main` CI run failed at `npm run check` with formatting issues in 74 existing files. Checkout, PHP/Node setup and application setup succeeded; this does not establish a passing application regression suite. No unrelated formatting was applied to disguise the failure. See https://github.com/princetova/keystone-school-platform/actions/runs/50673833941 and external `ci-failure-excerpt.txt`. No new Laravel/TypeScript/build pass is claimed for this Git-only assignment; earlier implementation checks remain historical evidence.

All three original worktrees retain their original HEADs, status and uncommitted-diff hashes. Paused 17-file public loading edits, unfinished authentication refurbishment, separate theory-selection edits and unrelated untracked packages remain local and excluded. Release 0.2 and loading-policy work remain paused. The live website, production database, email, DNS and certificates are unchanged. Deployment remains manual. Continue future GitHub-bound work from the compatible `development` history; do not merge incompatible original pre-LFS branches without consulting the mapping. No further application task was started.

The earlier partial-publication sections below are historical checkpoints, superseded by this completion record and its final external receipts.

## Historical partial publication checkpoint — superseded

Private repository exists and development contains the verified 102-commit checkpoint c85330f6f3ee6db8c8adc0c6b9555f58f2b4ec18. GitHub API verified all 102 IDs and private/default-branch settings. The full current release, production ref and release tags are not yet published. All three local large-video transfer methods failed without a successful LFS receipt; native curl ended with exit 56 after HTTP 100 and about 60.8 MB sent. Automatic approval review rejected a proposed manual-only GitHub media-transfer job because its repository-write permission had not been explicitly authorized. That workflow was not published and its proposal ref is excluded. Await the owner's explicit additional approval; do not bypass the rejection. The live website and all original worktrees remain unchanged. Detailed evidence and the reviewable proposed YAML are in the external github-push-preparation folder.


Private repository: https://github.com/princetova/keystone-school-platform

## Scope and source

Owner authorized private repository creation, full-history auditing, branch separation, release tagging and publication. Existing production remains manual and untouched. Existing live application is bb1c9842a4a01fb01c4131f72961f8864837cd0a; latest source/documentation checkpoint inspected is 75095d8e824dc7fc873cc06e2f193ac95cae73f4. The independent github-source publishing copy starts from that committed baseline, excluding all paused/uncommitted edits.

## Audit

- All 114 committed revisions across six original branch lines inspected; 1719 unique blobs inventoried. No committed .env, database dump/SQLite file, private key, deployment archive or private-storage dataset path was found. Example configuration, application models and synthetic tests are source, not production database records.
- Official checksum-verified Gitleaks 8.30.1 scanned all 114 commits / approximately 7.31 MB of textual changes. One generic-key finding was a documented database-integrity SHA-256 checksum. Its exact fingerprint was reviewed; no rule was disabled. Repeat scan passed with no remaining findings. These checks reduce risk and do not prove that arbitrary text can never contain sensitive information.
- The two 350413085-byte and 325986914-byte original public videos were the only blobs exceeding GitHub's normal-file limit. Git LFS stores 676399999 bytes (about 0.63 GiB) of media. No paid plan, billing budget or overage setting was enabled. GitHub account-wide quota remains separate from this repository's measured payload.
- Full history conversion is confined to the separate publishing copy. Automated comparison verified all 114 authors/dates/messages, parent graph and tree differences limited to .gitattributes plus the two media pointers. No commit was squashed or dropped. Source video Git object IDs, byte sizes and SHA-256 LFS identities match the originals. See docs/github/HISTORY_VERIFICATION.json.
- LFS necessarily changes some GitHub commit IDs. The original complete history, exact IDs and existing refs remain in the original local repository and verified 1016355762-byte recovery bundle outside Git. The full history remains navigable on GitHub with a documented ID mapping; do not confuse the converted ID with a new application implementation.
- Added ignore rules protect environment variants, credentials, private keys, database contents, recovery/deployment archives and local QA/packages. .env.example remains trackable. No application dependency or framework change.

## Branches and tags

production points to b538a2e428aa33ebe242bc534b6676adab2eacd3, equivalent to the last deployed application bb1c9842a4a01fb01c4131f72961f8864837cd0a. development adds only repository hygiene and documentation to the latest verified public baseline. Existing committed branch histories are retained. Release tags include the original and converted IDs, with no deployment hook.

## Preservation and verification boundaries

Canonical Herd/main uncommitted Sprint 01 authentication work, the separate theory-selection worktree, the 17 paused public loading-policy edits and unrelated untracked packages are retained and excluded from publication. No application test is rerun merely for Git metadata/ignore/documentation changes; previous 339-test, TypeScript/build and live checks remain attributed to their actual implementation reports. Git history, scanner, LFS integrity, source equivalence, remote branches/tags and local worktree preservation are the checks for this task. Final upload verification is appended after publication.
