<?php
// Generates one note per table from information_schema (MySQL or PostgreSQL).
// Usage: DB_DSN="mysql:host=localhost;dbname=app" DB_USER=u DB_PASS=p php tools/kb-db-docs.php [knowledge-dir]
// Text after the "<!-- manual -->" marker is preserved on regeneration.

$root = rtrim($argv[1] ?? 'knowledge', '/');
$dsn = getenv('DB_DSN') ?: exit("DB_DSN is required\n");
$pdo = new PDO($dsn, getenv('DB_USER') ?: null, getenv('DB_PASS') ?: null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
$schemaExpr = $driver === 'pgsql' ? "'public'" : 'DATABASE()';

$cols = $pdo->query(
    "SELECT table_name, column_name, data_type, is_nullable, column_default
     FROM information_schema.columns
     WHERE table_schema = $schemaExpr
     ORDER BY table_name, ordinal_position"
)->fetchAll(PDO::FETCH_ASSOC);

$fks = [];
if ($driver === 'mysql') {
    $rows = $pdo->query(
        'SELECT table_name, column_name, referenced_table_name, referenced_column_name
         FROM information_schema.key_column_usage
         WHERE table_schema = DATABASE() AND referenced_table_name IS NOT NULL'
    )->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $fks[$r['table_name'] ?? $r['TABLE_NAME']][] = $r;
    }
}

$tables = [];
foreach ($cols as $c) {
    $c = array_change_key_case($c, CASE_LOWER);
    $tables[$c['table_name']][] = $c;
}

$dir = $root . '/db/tables';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

foreach ($tables as $name => $columns) {
    $file = "$dir/$name.md";
    $manual = "\n## Business meaning\n\n\n## Tenant and access rules\n\n- Tenant column:\n\n## PHP classes using this table\n\n\n## Pitfalls\n\n";
    if (file_exists($file)) {
        $old = file_get_contents($file);
        $pos = strpos($old, '<!-- manual -->');
        if ($pos !== false) {
            $manual = substr($old, $pos + strlen('<!-- manual -->'));
        }
    }

    $gen = "| column | type | null | default |\n|---|---|---|---|\n";
    foreach ($columns as $c) {
        $gen .= '| ' . $c['column_name'] . ' | ' . $c['data_type'] . ' | ' . $c['is_nullable'] . ' | ' . ($c['column_default'] ?? '') . " |\n";
    }
    if (!empty($fks[$name])) {
        $gen .= "\nForeign keys:\n\n";
        foreach ($fks[$name] as $r) {
            $r = array_change_key_case($r, CASE_LOWER);
            $gen .= '- ' . $r['column_name'] . ' -> ' . $r['referenced_table_name'] . '.' . $r['referenced_column_name'] . "\n";
        }
    }

    $out = "---\ntype: table\nsummary: Table $name\ntables: $name\nupdated: " . date('Y-m-d') . "\ngenerated: true\n---\n\n# $name\n\n<!-- generated:start -->\n$gen<!-- generated:end -->\n\n<!-- manual -->$manual";
    file_put_contents($file, $out);
}

echo count($tables) . " table notes written to $dir\n";
