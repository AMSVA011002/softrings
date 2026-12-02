<?php
declare(strict_types=1);
/**
 * Syntax check for every PHP file in the project (no execution).
 * Usage: php tools/lint.php [path]
 */
$root = $argv[1] ?? dirname(__DIR__);
$skip = ['/node_modules/', '/.git/', '/.cache/', '/storage/', '/vendor/'];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
$fail = 0; $count = 0;
foreach ($it as $file) {
    $path = $file->getPathname();
    if (strtolower($file->getExtension()) !== 'php') continue;
    $norm = str_replace('\\', '/', $path);
    foreach ($skip as $s) { if (strpos($norm, $s) !== false) continue 2; }
    $count++;
    try {
        token_get_all((string) file_get_contents($path), TOKEN_PARSE);
    } catch (ParseError $e) {
        $fail++;
        echo "FAIL  $norm\n      line {$e->getLine()}: {$e->getMessage()}\n";
    }
}
echo ($fail === 0 ? "OK    " : "DONE  ") . "$count files checked, $fail with syntax errors\n";
exit($fail === 0 ? 0 : 1);
