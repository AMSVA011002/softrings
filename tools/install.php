<?php
declare(strict_types=1);

/**
 * Softrings Group — installer / re-seeder.
 *
 * Usage (CLI):  php tools/install.php [--fresh]
 *   --fresh   drop and recreate every table before loading the schema.
 *
 * Creates the database (when the connecting user may), loads schema.sql and
 * seed.sql, then verifies the install.
 */

require_once dirname(__DIR__) . '/includes/db.php';

$cfg = app_config();
$dbCfg = $cfg['db'];
$fresh = in_array('--fresh', $argv ?? [], true);

function run_sql_file(string $file): int
{
    $sql = (string) file_get_contents($file);
    // Split on semicolons at end of line (our files use one statement per line block).
    $statements = preg_split('/;\s*\n/', $sql) ?: [];
    $count = 0;
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if ($statement === '' || str_starts_with($statement, '--')) {
            continue;
        }
        db_query($statement);
        $count++;
    }
    return $count;
}

echo "Softrings Group — installer\n";
echo "===========================\n";

// 1) Ensure the database exists (best effort — needs CREATE privilege).
$dbReady = false;
try {
    $probe = new PDO(
        sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $dbCfg['host'], $dbCfg['port'], $dbCfg['name'], $dbCfg['charset']),
        $dbCfg['user'],
        $dbCfg['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $probe->query('SELECT 1');
    $dbReady = true;
} catch (Throwable $e) {
    $dbReady = false;
}
if (!$dbReady) {
    try {
        $server = new PDO(
            sprintf('mysql:host=%s;port=%d;charset=%s', $dbCfg['host'], $dbCfg['port'], $dbCfg['charset']),
            $dbCfg['user'],
            $dbCfg['pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $server->query('CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '', $dbCfg['name']) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        echo "[ok] database `{$dbCfg['name']}` created\n";
    } catch (Throwable $e) {
        echo "[warn] could not create database automatically: {$e->getMessage()}\n";
        echo "       Create it manually, then re-run.\n";
    }
} else {
    echo "[ok] database `{$dbCfg['name']}` ready\n";
}

db(); // establish the shared connection

if ($fresh) {
    // Drop child tables before parents so foreign keys are respected.
    $dropOrder = [
        'division_items', 'applications', 'inquiries', 'newsletter_subscribers',
        'posts', 'hero_slides', 'divisions', 'entities', 'branches', 'team_members',
        'timeline_events', 'faqs', 'careers', 'gallery_items', 'partners',
        'testimonials', 'admins', 'settings',
    ];
    foreach ($dropOrder as $table) {
        db_query('DROP TABLE IF EXISTS `' . $table . '`');
    }
    echo "[ok] dropped existing tables\n";
}

$base = dirname(__DIR__);
$n = run_sql_file($base . '/database/schema.sql');
echo "[ok] schema loaded ($n statements)\n";
$n = run_sql_file($base . '/database/seed.sql');
echo "[ok] seed loaded ($n statements)\n";

// Verify
$checks = ['settings', 'admins', 'posts', 'hero_slides', 'divisions', 'division_items', 'entities', 'branches', 'team_members', 'timeline_events', 'faqs', 'careers', 'gallery_items', 'partners', 'testimonials'];
echo "\nRow counts:\n";
foreach ($checks as $table) {
    $count = (int) db_one("SELECT COUNT(*) FROM `{$table}`");
    printf("  %-22s %d\n", $table, $count);
}
echo "\nDone. Admin login: admin@softrings.lk / admin123 (change it after first login!)\n";
