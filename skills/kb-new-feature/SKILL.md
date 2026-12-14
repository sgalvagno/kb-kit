---
name: kb-new-feature
description: Create a feature note from the template. Use when documenting a new or undocumented feature.
---

# kb-new-feature

1. Copy `knowledge/_templates/feature.md` to `knowledge/features/<slug>.md`.
2. Trace the chain: UI screen, API route, controller, service, repository, tables.
3. Fill `summary`, `files`, `tables`, `updated` in the front matter.
4. Write business goal, Mermaid chain (10-20 nodes max), rules and pitfalls.
5. Link the related table and directory notes.
6. Run `php tools/kb-index.php` and `php tools/kb-check.php`.
