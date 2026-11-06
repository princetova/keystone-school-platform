# Keystone Examination Word Template v1

This template is an import contract for teacher-authored `.docx` drafts. It is not a school examination policy and does not approve or publish a paper.

## Safety and review rule

Word import is an extraction aid. The teacher must review every question, option, answer key, mark and warning, explicitly confirm the import, correct the structured draft, pass validation and separately submit it for future administrative approval.

## Required structure

Use ordinary Word paragraphs. Do not use text boxes, tracked changes, comments, fields, headers or footers for question content.

The first paragraph must be exactly:

```text
KEYSTONE EXAMINATION TEMPLATE v1
```

Objective questions must appear after `[OBJECTIVE]`. Theory questions must appear after `[THEORY]`.

```text
KEYSTONE EXAMINATION TEMPLATE v1

[OBJECTIVE]
1. Which word is a noun?
A. Quickly
B. School
C. Bright
D. Under
ANSWER: B
MARKS: 1

2. Select the correctly punctuated sentence.
A. Where are you going.
B. Where are you going?
C. where are you going?
D. Where, are you going?
ANSWER: B
MARKS: 1

[THEORY]
1. Read the passage and answer the questions that follow.
MARKS: 0
1(a). State the central idea of the passage.
MARKS: 5
1(b). Give two supporting details.
MARKS: 5

2. Write an essay on the stated topic.
MARKS: 20
```

## Supported syntax

- Top-level questions: `1. Question text` or `1) Question text`.
- Theory subquestions: `1(a). Text`, `1a. Text` or equivalent closing-parenthesis form.
- Objective options: `A. Option text` through `H. Option text`.
- Correct answer: `ANSWER: B`.
- Marks: `MARKS: 5` or `MARK: 0.5`.
- Wrapped question text may continue in following ordinary paragraphs.

Question numbers must be unique within each section. Objective and theory sections may each begin at 1.

## Content requiring manual review

- Embedded PNG, JPEG and GIF files are preserved in private import storage but their placement is not inferred.
- Other embedded media is preserved as private binary content and flagged as unsupported.
- Word equations, drawings and externally linked content are flagged. External relationships are never fetched.
- Mathematical notation, tables, columns, special numbering, SmartArt, charts, footnotes and layout-dependent meaning may not survive extraction reliably.

When content is flagged, correct it manually in the structured editor. Never assume visual similarity in Word proves CBT correctness.

## Limits

- File type: `.docx` only.
- Maximum upload: 5 MB.
- Maximum archive entries: 500.
- Maximum uncompressed archive size: 25 MB.
- Maximum single archive entry: 10 MB.
- Macro-enabled content is rejected.

Uploaded source documents and extracted media remain on the private Laravel filesystem. This phase provides no student download or public media route.
