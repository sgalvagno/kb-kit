# kb-kit

A starter kit for building a **versioned, low-token knowledge base** about an application (code structure, folders, features, database), so AI agents and humans can load minimal but complete context for any task.

## Principle

Every task should be solvable by loading **1 to 3 notes**, never the whole repository.

- Plain Markdown with front matter, stored in Git.
- Generated `INDEX.md` (one line per note).
- Feature notes are the entry point for tasks.
- Machine-checkable facts (DB schema, signatures) are generated, never hand-copied.
- Humans/AI only write the *why*: intent, rules, pitfalls.

## Layout of this repo

```
templates/   AGENTS.md, INDEX.md, knowledge-README.md, feature.md, table.md, directory.md, adr.md
skills/      kb-lookup, kb-update, kb-new-feature, kb-new-table-doc
tools/       kb-index.php, kb-check.php, kb-db-docs.php
install.sh   copies everything into a target project
```

## Install into a project

```
./install.sh /path/to/project
```

This creates `knowledge/`, copies `AGENTS.md` (if missing), the tools and the skills.

## Daily usage

```
php tools/kb-index.php     # regenerate knowledge/INDEX.md
php tools/kb-check.php     # broken links, missing files, stale notes
php tools/kb-db-docs.php   # generate DB table notes (env: DB_DSN, DB_USER, DB_PASS)
```

Recommended: run `kb-index.php` in a pre-commit hook and `kb-check.php` in CI.

## Retrieval order (cheapest first)

1. `AGENTS.md` (always loaded, short)
2. `knowledge/INDEX.md`
3. Keyword search (`rg`) in `knowledge/`
4. Open only the relevant notes / line ranges
5. Embeddings: only if the above stops being enough
