---
type: feature
summary: <one line>
feature: <feature-slug>
files: <comma-separated source files>
tables: <comma-separated tables>
updated: <YYYY-MM-DD>
---

# <Feature name>

## Business goal

<2-3 lines>

## Technical chain

UI screen -> API route -> controller -> service -> repository -> tables

```mermaid
flowchart LR
  UI[Angular page] --> API[Controller]
  API --> SVC[Service]
  SVC --> REPO[Repository]
  REPO --> DB[(table)]
```

## Files

- `path/to/file`: role

## Tables

- [table_name](../db/tables/table_name.md)

## Rules and pitfalls

- Tenant filter:
- Permissions:
- Transactions:
- Edge cases:

## Tests

- Existing tests:
- How to run:
