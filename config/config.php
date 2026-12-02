<?php
declare(strict_types=1);

/**
 * Softrings Group of Companies — application configuration.
 *
 * Values can be overridden with environment variables (useful on shared
 * hosting or when the site is deployed behind a different host name).
 */

date_default_timezone_set('Asia/Colombo');

$basePath = dirname(__DIR__);

// Load a .env file (if present) without overriding real environment variables.
$envFile = $basePath . '/.env';
if (is_file($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        $pos = strpos($line, '=');
        if ($pos === false) {
            continue;
        }
        $key = trim(substr($line, 0, $pos));
        $value = trim(substr($line, $pos + 1));
        $value = trim($value, "\"'");
        if ($key !== '' && getenv($key) === false) {
            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
        }
    }
}

return [
    'app' => [
        'name' => getenv('APP_NAME') ?: 'Softrings Group of Companies',
        'env' => getenv('APP_ENV') ?: 'production',
        'debug' => (bool) (getenv('APP_DEBUG') ?: false),
        'url' => rtrim((string) (getenv('APP_URL') ?: ''), '/'),
        'timezone' => 'Asia/Colombo',
    ],
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => (int) (getenv('DB_PORT') ?: 3306),
        'name' => getenv('DB_NAME') ?: 'softrings',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') ?: '',
        'charset' => 'utf8mb4',
    ],
    'paths' => [
        'base' => $basePath,
        'uploads' => $basePath . '/uploads',
        'storage' => $basePath . '/storage',
        'views' => $basePath . '/views',
        'includes' => $basePath . '/includes',
    ],
    'upload' => [
        'max_size' => 8 * 1024 * 1024, // 8 MB
        'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'pdf'],
        'image_max_width' => 1920,
    ],
    'session' => [
        'name' => 'softrings_session',
        'lifetime' => 60 * 60 * 12, // 12 hours
    ],
];
