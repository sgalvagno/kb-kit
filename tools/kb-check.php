<?php
// Checks the knowledge base: broken links, missing source files, stale notes.
// Usage: php tools/kb-check.php [knowledge-dir]
// Exit code 1 only for broken links or missing files; stale notes are warnings.

$root = rtrim($argv[1] ?? 'knowledge', '/');
$project = dirname(realpath($root));
$errors = 0;
$warnings = 0;

function frontMatter(string $file): array
{
    $lines = file($file, FILE_IGNORE_NEW_LINES);
    if (!$lines || trim($lines[0]) !== '---') {
        return [];
    }
    $fm = [];
    for ($i = 1; $i < count($lines) && trim($lines[$i]) !== '---'; $i++) {
        $p = strpos($lines[$i], ':');
        if ($p !== false) {
            $fm[trim(substr($lines[$i], 0, $p))] = trim(substr($lines[$i], $p + 1));
        }
    }
    return $fm;
}

$it = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
);
foreach ($it as $f) {
    if ($f->getExtension() !== 'md' || strpos($f->getPathname(), '_templates') !== false) {
        continue;
    }
    $path = $f->getPathname();
    $fm = frontMatter($path);
    $body = file_get_contents($path);

    if (preg_match_all('/\]\(([^)#:]+\.md)/', $body, $m)) {
        foreach ($m[1] as $link) {
            if (!file_exists(dirname($path) . '/' . $link)) {
                echo "ERROR  $path: broken link $link\n";
                $errors++;
            }
        }
    }

    if (!$fm) {
        continue;
    }
    if (empty($fm['summary']) || strpos($fm['summary'], '<') === 0) {
        echo "WARN   $path: missing summary\n";
        $warnings++;
    }
    foreach (array_filter(array_map('trim', explode(',', $fm['files'] ?? ''))) as $src) {
        if (!file_exists($project . '/' . $src)) {
            echo "ERROR  $path: source file not found $src\n";
            $errors++;
            continue;
        }
        $updated = $fm['updated'] ?? '';
        $last = trim((string) shell_exec('git -C ' . escapeshellarg($project) . ' log -1 --format=%cs -- ' . escapeshellarg($src) . ' 2>/dev/null'));
        if ($updated && $last && $last > $updated) {
            echo "WARN   $path: $src changed on $last, note updated $updated\n";
            $warnings++;
        }
    }
}

echo "Done: $errors error(s), $warnings warning(s)\n";
exit($errors > 0 ? 1 : 0);
