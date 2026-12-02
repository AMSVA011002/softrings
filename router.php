<?php
declare(strict_types=1);

/**
 * Router for PHP's built-in web server (development / simple hosting):
 *   php -S localhost:8000 -t . router.php
 *
 * Static files are served directly; everything else goes to the front
 * controllers.
 */

$root = __DIR__;
$uri = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
$file = $root . $uri;

if ($uri !== '/' && is_file($file) && !str_ends_with($file, '.php')) {
    return false; // let the built-in server serve the static file
}

if (str_starts_with($uri, '/admin')) {
    require $root . '/admin/index.php';
    return true;
}

require $root . '/index.php';
return true;
