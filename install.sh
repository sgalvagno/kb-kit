#!/usr/bin/env sh
set -e
TARGET="${1:-.}"
SRC="$(cd "$(dirname "$0")" && pwd)"

mkdir -p "$TARGET/knowledge/features" "$TARGET/knowledge/db/tables" \
  "$TARGET/knowledge/backend/dirs" "$TARGET/knowledge/frontend/dirs" \
  "$TARGET/knowledge/files" "$TARGET/knowledge/decisions" "$TARGET/tools"

[ -f "$TARGET/AGENTS.md" ] || cp "$SRC/templates/AGENTS.md" "$TARGET/AGENTS.md"
[ -f "$TARGET/knowledge/INDEX.md" ] || cp "$SRC/templates/INDEX.md" "$TARGET/knowledge/INDEX.md"
[ -f "$TARGET/knowledge/README.md" ] || cp "$SRC/templates/knowledge-README.md" "$TARGET/knowledge/README.md"

mkdir -p "$TARGET/knowledge/_templates"
for t in feature table directory adr; do
  cp "$SRC/templates/$t.md" "$TARGET/knowledge/_templates/$t.md"
done

cp "$SRC"/tools/*.php "$TARGET/tools/"

mkdir -p "$TARGET/.claude/skills"
cp -R "$SRC"/skills/* "$TARGET/.claude/skills/"

echo "kb-kit installed in $TARGET"
echo "Next: php tools/kb-index.php"
