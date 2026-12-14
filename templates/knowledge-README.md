# Knowledge base specification

This document defines how the knowledge base works. It is read on demand, not on every task.

## Note types

| type | location | purpose |
|---|---|---|
| feature | `features/` | Entry point for a task: business goal, technical chain, tables, pitfalls |
| table | `db/tables/` | One database table (generated part + manual part) |
| directory | `backend/dirs/`, `frontend/dirs/` | Role of a folder and its rules |
| file | `files/` | Per-file notes, preferably generated |
| adr | `decisions/` | Why a decision was made |

## Front matter

Every note starts with:

```
---
type: feature
summary: One line describing the note
files: src/A.php, src/B.php
tables: lots, charges
feature: charges-call
updated: 2026-01-01
generated: false
---
```

- `summary` is mandatory: it is what appears in the index.
- `files` are paths relative to the project root.
- `generated: true` notes are listed by folder in the index, not one by one.
- Values are single-line, comma-separated lists (no nested YAML).

## Tools

- `tools/kb-index.php`: regenerates `INDEX.md` from front matter.
- `tools/kb-check.php`: broken links, missing source files, stale notes.
- `tools/kb-db-docs.php`: generates table notes. Text after `<!-- manual -->` is preserved.

## Conventions

- One note = one subject, under 150 lines.
- File names are lowercase-kebab-case.
- Diagrams use Mermaid in Markdown, no images.
- Single source of truth: generated facts are never retyped.
