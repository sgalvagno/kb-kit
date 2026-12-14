# Agent instructions

## Knowledge base

This project has a knowledge base in `knowledge/`. Use it before reading code.

1. Read `knowledge/INDEX.md`.
2. Open the feature note for your task, then at most 2 linked notes (tables, directories).
3. Use `rg` in `knowledge/` for exact names instead of opening whole files.
4. Only then read source code, and only the files listed in the notes.

## Rules

- When you change code, update the related note(s) in the same commit.
- Never edit `knowledge/INDEX.md` by hand: run `php tools/kb-index.php`.
- Never edit generated sections of table/file notes: they are overwritten.
- Run `php tools/kb-check.php` before finishing a task.
- Keep notes short (under 150 lines). Link instead of copying.
- Document intent, constraints and pitfalls, not what the code already says.

## Project rules (fill in)

- Stack: <e.g. PHP backend, Angular/Ionic frontend, MySQL>
- Multi-tenant: <how the tenant filter is enforced>
- Auth: <how authentication/authorization works>
- Naming and namespace conventions: see `knowledge/architecture/conventions.md`
