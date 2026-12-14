---
name: kb-new-table-doc
description: Document a new or changed database table. Use after a migration.
---

# kb-new-table-doc

1. Run `php tools/kb-db-docs.php` to generate the structural part.
2. Open `knowledge/db/tables/<table>.md`.
3. Fill only the part after `<!-- manual -->`: business meaning, tenant rules, PHP classes, pitfalls.
4. Run `php tools/kb-index.php` and `php tools/kb-check.php`.
