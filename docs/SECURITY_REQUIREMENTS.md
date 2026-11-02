# Keystone School Platform — Security Requirements

Status: Planning requirements; implementation controls require module approval

Security and privacy are foundational requirements. This document records cross-cutting obligations without defining the final identity, authorization, infrastructure, or compliance architecture.

## Confirmed requirements

- Protect student, parent, guardian, staff, assessment, financial, and school-operational information according to its sensitivity.
- Never commit secrets, credentials, private records, production data, or unapproved personal information.
- Apply authorization at both role and resource levels. A role name alone must not expose unrelated students, families, classes, or records.
- Validate all untrusted input and authorize every protected server-side action.
- Keep public, authenticated, staff, and administrative content boundaries explicit.
- Protect private files and generated reports from unauthorised direct access.
- Preserve auditability for important administrative, identity, assessment, finance, and data-access actions when their specifications require it.
- Define secure session, credential, recovery, and account-lifecycle behavior before final identity implementation.
- Define backup, restoration, monitoring, incident-response, and recovery-testing requirements before production deployment.
- Treat accessibility, privacy, security, recovery, and failure behavior as acceptance criteria rather than post-release additions.

## Module security specification

Every module handling protected information must define:

1. data classification and intended users;
2. role- and resource-level authorization rules;
3. validation and output-encoding requirements;
4. file access and download controls;
5. transaction, concurrency, and replay protection where relevant;
6. audit events and access to audit records;
7. retention, deletion, export, and recovery behavior;
8. abuse, rate-limit, and notification requirements;
9. security-focused acceptance tests; and
10. operational monitoring and incident ownership.

## Deferred security decisions

- final identity, guardian, staff, and privileged-administration model;
- production secret management and key rotation;
- production network and deployment security;
- formal security-control baseline and assurance level;
- legal and regulatory mapping;
- encryption and key-management architecture;
- audit-storage topology; and
- disaster-recovery objectives.

Deferred items are not permission to omit security from current planning. They require explicit decisions before affected production features are approved.
