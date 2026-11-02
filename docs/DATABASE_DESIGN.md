# Keystone School Platform — Database Design

Status: Planning only

No production database engine, business-domain schema, ownership model, or migration plan has been approved. This document defines the decision boundary and the information required before database implementation.

## Accepted current state

- SQLite is used only for local framework development and verification.
- The generated authentication tables are starter-kit scaffolding, not the final school identity model.
- No school business-domain tables are authorized by this document.

## Decisions still required

- production database engine and supported versions;
- hosting, availability, backup, and recovery topology;
- domain and aggregate boundaries;
- identity, household, guardian, student, and staff relationships;
- tenant or campus boundaries, if any;
- data ownership and cross-module access;
- identifiers and record-lifecycle rules;
- retention, archival, deletion, and legal-hold requirements;
- confidential-field and file-storage treatment;
- audit-event storage and access;
- reporting and analytics boundaries;
- search, indexing, queue, and background-processing requirements; and
- migration, rollback, recovery, and test-data strategy.

## Required design evidence

Before business-domain migrations are approved, the relevant module specification must provide:

1. entity definitions and ownership;
2. relationship and cardinality rules;
3. invariants and validation rules;
4. authorization and confidentiality boundaries;
5. transaction and concurrency requirements;
6. audit and retention requirements;
7. expected volume and query patterns;
8. failure and recovery behavior; and
9. migration and acceptance-test plans.

## Growth requirement

The eventual design must support large libraries, tens of thousands of questions, and additional school modules without requiring a foundational rebuild. This requirement does not authorize premature microservices, speculative tables, or unapproved infrastructure.
