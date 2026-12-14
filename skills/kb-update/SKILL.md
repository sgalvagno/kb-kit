---
name: kb-update
description: Update the knowledge base after changing code, database schema or structure. Use at the end of any code change.
---

# kb-update

1. List changed files: `git diff --name-only`.
2. For each changed file, find the notes citing it: `rg "<path>" knowledge/`.
3. Update those notes (rules, pitfalls, chain) and set `updated` to today.
4. If the DB schema changed, run `php tools/kb-db-docs.php`.
5. If a new feature or directory appeared, use `kb-new-feature` or the directory template.
6. Run `php tools/kb-index.php` then `php tools/kb-check.php`.
7. Commit code and notes together.
