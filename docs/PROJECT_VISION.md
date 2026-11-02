# Keystone School Platform — Project Vision

## Purpose

Keystone British Schools is building a long-term digital school ecosystem, not a brochure website with an isolated CBT feature. The platform will connect the school's public presence, learning experiences, administration, communication, and assessment workflows while protecting children's data and preserving operational trust.

## Confirmed product direction

The planned ecosystem includes:

- a public school website and admissions experience;
- student, parent, teacher, and authorized administration portals;
- an alumni experience;
- the Keystone Learning Hub, including a digital library, past-question bank, Quiz Academy, and learning resources;
- communication, content publishing, finance, and school-operation capabilities; and
- an offline-capable CBT engine for objective questions and electronic handwritten theory answers.

The public website may present a curated Keystone Library preview. The complete library, questions, quizzes, bookmarks, assignments, and progress information belong in authenticated experiences.

## Examination trust requirements

The future CBT engine must preserve student work through interruptions and support handwriting, calculations, diagrams, multiple answer pages, teacher marking, and electronic result release. Its interface and records must distinguish:

- saved locally;
- synchronized with a server; and
- server-confirmed submission.

An offline click must never be represented as a completed submission until an authoritative server acknowledges it. Power loss, browser or device failure, long outages, duplicate requests, reconnection conflicts, device switching, and offline expiry are requirements to design for—not afterthoughts.

## Product principles

- Plan architecture-first and portal-by-portal.
- Define purpose, users, journeys, data, permissions, failure behavior, offline behavior, security, and acceptance criteria before implementation.
- Use Git and repository documentation as the authoritative continuity mechanism.
- Classify proposed work as Essential, Enhancement, or Future capability.
- Design foundations that can absorb large libraries, large question banks, and new school modules without a rebuild.
- Use genuine school content and never advertise an unbuilt capability as operational.

## Current phase

Phase 00 initialized and verified the official development repository. Phase 01A subsequently produced a technically verified public homepage and public-site foundation.

The Phase 01A visual direction was later rejected. Its implementation remains in Git as historical, technically verified work but is not the approved visual baseline for the replacement homepage.

The current approved work is architecture-governance and documentation alignment. The next proposed product activity is a content and user-experience specification for the replacement public homepage. No homepage redesign, portal, school business schema, or CBT implementation is authorized by the documentation milestone.
