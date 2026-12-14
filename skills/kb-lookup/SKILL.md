---
name: kb-lookup
description: Find the minimal context needed for a development task using the project knowledge base. Use before working on any feature, table or directory.
---

# kb-lookup

1. Read `knowledge/INDEX.md`.
2. Identify the feature note matching the task and open it.
3. Open at most 2 linked notes (tables, directories) if needed.
4. For an exact name, run `rg "<name>" knowledge/` and read only the matching note.
5. Read source code only for files listed in the notes.
6. If nothing matches, say so, then explore the code and run the `kb-update` skill afterwards.

See `knowledge/README.md` for the note format.
