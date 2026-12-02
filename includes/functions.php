<?php
declare(strict_types=1);

/**
 * Shared helpers for the public site and the admin dashboard.
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/icons.php';

/* -------------------------------------------------------------------------
 * Output helpers
 * ---------------------------------------------------------------------- */

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function e_html(?string $value): string
{
    /** Trusted HTML (rich text from the editor) — still stripped of scripts. */
    $html = (string) $value;
    $html = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $html) ?? $html;
    $html = preg_replace('/<iframe\b[^>]*>.*?<\/iframe>/is', '', $html) ?? $html;
    $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? $html;
    $html = preg_replace('/(href|src)\s*=\s*("|\')\s*javascript:[^"\']*\2/i', '$1="#"', $html) ?? $html;
    return $html;
}

function nl2p(?string $value): string
{
    $value = trim((string) $value);
    if ($value === '') {
        return '';
    }
    $parts = preg_split('/\n{2,}/', $value) ?: [];
    $out = '';
    foreach ($parts as $part) {
        $out .= '<p>' . e_html(str_replace("\n", '<br>', $part)) . '</p>';
    }
    return $out;
}

/* -------------------------------------------------------------------------
 * Settings (cached per request)
 * ---------------------------------------------------------------------- */

function settings(): array
{
    if (isset($GLOBALS['__softrings_settings']) && is_array($GLOBALS['__softrings_settings'])) {
        return $GLOBALS['__softrings_settings'];
    }
    $cache = [];
    try {
        $rows = db_all('SELECT setting_key, setting_value FROM settings');
        foreach ($rows as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    } catch (Throwable $e) {
        $cache = [];
    }
    $GLOBALS['__softrings_settings'] = $cache;
    return $cache;
}

function setting(string $key, ?string $default = null): ?string
{
    $all = settings();
    return $all[$key] ?? $default;
}

function setting_bool(string $key, bool $default = false): bool
{
    $value = setting($key);
    if ($value === null) {
        return $default;
    }
    return in_array(strtolower((string) $value), ['1', 'true', 'yes', 'on'], true);
}

function set_setting(string $key, ?string $value): void
{
    // Route writes through the resilient layer (db_exec) rather than a raw
    // prepared statement so a dropped connection reconnects and retries
    // instead of bubbling a PDO exception up to the admin screen.
    $lastError = null;
    for ($attempt = 1; $attempt <= 6; $attempt++) {
        try {
            db_exec(
                'INSERT INTO settings (setting_key, setting_value) VALUES (:k, :v)
                 ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
                [':k' => $key, ':v' => $value]
            );
            if (isset($GLOBALS['__softrings_settings']) && is_array($GLOBALS['__softrings_settings'])) {
                $GLOBALS['__softrings_settings'][$key] = $value;
            }
            return;
        } catch (Throwable $e) {
            $lastError = $e;
            db_reset();
            usleep(70000);
        }
    }
    // Persisting one value must never take the whole dashboard down. Record the
    // failure so the caller can report it, but keep the request alive.
    if (function_exists('error_log')) {
        error_log('set_setting failed for ' . $key . ': ' . ($lastError ? $lastError->getMessage() : 'unknown'));
    }
    throw new RuntimeException('Could not save "' . $key . '". Please try again.');
}

/* -------------------------------------------------------------------------
 * URLs & routing
 * ---------------------------------------------------------------------- */

/**
 * Absolute base URL for canonical/OG tags and outbound links.
 *
 * Returns '' when no APP_URL is configured, in which case callers should fall
 * back to a request-relative URL.
 */
function base_url(): string
{
    $configured = rtrim((string) (app_config()['app']['url'] ?? ''), '/');
    if ($configured !== '') {
        return $configured;
    }
    // Respect reverse proxies (preview sandboxes, load balancers, CDNs) that
    // terminate TLS before the request reaches PHP.
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost');
    return ($https ? 'https' : 'http') . '://' . $host;
}

/**
 * Site-relative URL for links, assets and redirects.
 *
 * Always starts with a single "/" so the browser resolves it against whatever
 * host served the page. That keeps the app working behind preview proxies,
 * custom domains and sub-directory deployments without reconfiguration.
 */
function url(string $path = ''): string
{
    $configured = rtrim((string) (app_config()['app']['url'] ?? ''), '/');
    $path = '/' . ltrim($path, '/');
    if ($configured !== '') {
        return $configured . $path;
    }
    return $path;
}

/** Fully-qualified URL — only for canonical, Open Graph and email links. */
function absolute_url(string $path = ''): string
{
    return base_url() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url(ltrim($path, '/'));
}

/**
 * Fingerprinted URL for a static asset.
 *
 * Appends ?v=<mtime> so a browser (or CDN) that cached an old stylesheet is
 * forced to fetch the new one as soon as the file changes. Without this, assets
 * served with a long max-age keep showing stale CSS long after a deploy.
 */
function asset_versioned(string $path): string
{
    $path = ltrim($path, '/');
    $url = asset($path);

    if (preg_match('#^https?://#i', $url) && !str_starts_with($url, base_url())) {
        return $url; // third-party asset, nothing to fingerprint
    }

    $file = dirname(__DIR__) . '/' . $path;
    if (!is_file($file)) {
        return $url;
    }

    $stamp = (string) filemtime($file);
    return $url . (str_contains($url, '?') ? '&' : '?') . 'v=' . $stamp;
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function current_path(): string
{
    $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
    $path = parse_url($uri, PHP_URL_PATH) ?: '/';
    return '/' . trim($path, '/');
}

function is_active(string $path): bool
{
    $current = current_path();
    if ($path === '/') {
        return $current === '/';
    }
    return $current === $path || str_starts_with($current, rtrim($path, '/') . '/');
}

/* -------------------------------------------------------------------------
 * Icons (inline SVG, Lucide set)
 * ---------------------------------------------------------------------- */

function icon(string $name, string $class = '', int $size = 24): string
{
    static $paths = null;
    if ($paths === null) {
        $paths = icon_paths();
    }
    $inner = $paths[$name] ?? $paths['circle-dot'] ?? '';
    $classes = trim('icon ' . $class);
    return '<svg class="' . e($classes) . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $inner . '</svg>';
}

/* -------------------------------------------------------------------------
 * CSRF
 * ---------------------------------------------------------------------- */

function csrf_token(): string
{
    if (empty($_SESSION['softrings_csrf'])) {
        $_SESSION['softrings_csrf'] = bin2hex(random_bytes(24));
    }
    return (string) $_SESSION['softrings_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['softrings_csrf']) || empty($token)) {
        return false;
    }
    return hash_equals((string) $_SESSION['softrings_csrf'], (string) $token);
}

/* -------------------------------------------------------------------------
 * Flash messages
 * ---------------------------------------------------------------------- */

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

/* -------------------------------------------------------------------------
 * Slugs, dates, numbers
 * ---------------------------------------------------------------------- */

function slugify(string $value): string
{
    $value = mb_strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/u', '-', $value) ?? '';
    return trim($value, '-');
}

function unique_slug(string $table, string $title, ?int $ignoreId = null): string
{
    $base = slugify($title) ?: 'item';
    $slug = $base;
    $i = 2;
    while (true) {
        $sql = "SELECT id FROM {$table} WHERE slug = :slug";
        $params = [':slug' => $slug];
        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params[':id'] = $ignoreId;
        }
        if (!db_query($sql, $params)->fetch()) {
            return $slug;
        }
        $slug = $base . '-' . $i;
        $i++;
    }
}

function fmt_date(?string $datetime, string $format = 'd M Y'): string
{
    if (!$datetime) {
        return '';
    }
    $ts = strtotime($datetime);
    return $ts ? date($format, $ts) : '';
}

function fmt_money(float $amount): string
{
    return 'Rs. ' . number_format($amount, 0, '.', ',');
}

function time_ago(?string $datetime): string
{
    if (!$datetime) {
        return '';
    }
    $ts = strtotime($datetime);
    if (!$ts) {
        return '';
    }
    $diff = time() - $ts;
    if ($diff < 60) {
        return 'just now';
    }
    if ($diff < 3600) {
        return floor($diff / 60) . ' min ago';
    }
    if ($diff < 86400) {
        return floor($diff / 3600) . ' hr ago';
    }
    if ($diff < 2592000) {
        return floor($diff / 86400) . ' days ago';
    }
    return date('d M Y', $ts);
}

function excerpt(string $text, int $length = 160): string
{
    $text = strip_tags($text);
    $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
    $text = trim(preg_replace('/\s+/', ' ', $text) ?? '');
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length) . '…';
}

/* -------------------------------------------------------------------------
 * Images
 * ---------------------------------------------------------------------- */

function img_src(string $path): string
{
    if ($path === '') {
        return '';
    }
    // Already absolute, protocol-relative or site-relative — leave untouched.
    if (preg_match('#^(https?:)?//#', $path) || str_starts_with($path, '/')) {
        return $path;
    }
    return asset($path);
}

/**
 * Responsive <picture> with a WebP variant when one exists on disk.
 */
function picture(string $path, string $alt, string $class = '', bool $lazy = true, string $fetchPriority = ''): string
{
    if ($path === '') {
        return '';
    }
    $base = app_config()['paths']['base'];
    $local = $base . '/' . ltrim($path, '/');
    $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $path);
    $hasWebp = $webp && $webp !== $path && is_file($base . '/' . ltrim((string) $webp, '/'));
    $loading = $lazy ? 'loading="lazy"' : '';
    $fp = $fetchPriority !== '' ? ' fetchpriority="' . e($fetchPriority) . '"' : '';
    $cls = $class !== '' ? ' class="' . e($class) . '"' : '';
    $img = '<img src="' . e(img_src($path)) . '" alt="' . e($alt) . '"' . $cls . $loading . $fp . ' decoding="async">';
    if ($hasWebp) {
        return '<picture>' . '<source srcset="' . e(img_src((string) $webp)) . '" type="image/webp">' . $img . '</picture>';
    }
    return $img;
}

/* -------------------------------------------------------------------------
 * File uploads
 * ---------------------------------------------------------------------- */

function upload_file(array $file, string $subdir = ''): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed with error code ' . (int) $file['error']);
    }
    $cfg = app_config();
    $max = $cfg['upload']['max_size'];
    if (($file['size'] ?? 0) > $max) {
        throw new RuntimeException('File is larger than ' . round($max / 1048576, 1) . ' MB.');
    }
    $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $cfg['upload']['allowed'], true)) {
        throw new RuntimeException('File type ".' . $ext . '" is not allowed.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $allowedMime = [
        'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp',
        'image/gif' => 'gif', 'image/svg+xml' => 'svg', 'application/pdf' => 'pdf',
    ];
    if (!isset($allowedMime[$mime])) {
        throw new RuntimeException('The uploaded file is not a valid image or document.');
    }

    $dir = rtrim($cfg['paths']['uploads'] . '/' . trim($subdir, '/'), '/');
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $name = date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.' . $allowedMime[$mime];
    $target = $dir . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Could not save the uploaded file.');
    }
    @chmod($target, 0644);

    // Optimise raster images (resize + WebP twin) when GD is available.
    if (in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true) && function_exists('imagecreatefromstring')) {
        optimise_image($target, (int) $cfg['upload']['image_max_width']);
    }

    return 'uploads/' . trim($subdir, '/') . '/' . $name;
}

function optimise_image(string $path, int $maxWidth = 1920): void
{
    $data = @file_get_contents($path);
    if ($data === false) {
        return;
    }
    $src = @imagecreatefromstring($data);
    if (!$src) {
        return;
    }
    $w = imagesx($src);
    $h = imagesy($src);
    if ($w > $maxWidth) {
        $newH = (int) round($h * $maxWidth / $w);
        $dst = imagecreatetruecolor($maxWidth, $newH);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $maxWidth, $newH, $w, $h);
        $src = $dst;
        $w = $maxWidth;
        $h = $newH;
    }
    imagejpeg($src, $path, 82);
    if (function_exists('imagewebp')) {
        $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $path);
        if ($webp && $webp !== $path) {
            imagewebp($src, $webp, 80);
        }
    }
    imagedestroy($src);
}

function delete_upload(?string $path): void
{
    if (!$path) {
        return;
    }
    $base = app_config()['paths']['base'];
    $local = $base . '/' . ltrim($path, '/');
    if (is_file($local)) {
        @unlink($local);
    }
    $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $local);
    if ($webp && is_file($webp)) {
        @unlink($webp);
    }
}

/* -------------------------------------------------------------------------
 * Reference codes (SFT-2026-XXXXX / HR-SFT-XXXXX)
 * ---------------------------------------------------------------------- */

function next_reference(string $prefix, string $table, string $column = 'reference'): string
{
    $year = date('Y');
    do {
        // 4 random bytes → 6 hex characters: a much larger reference space
        // than the 5-character codes on the original site.
        $code = $prefix . '-' . $year . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
        $taken = db_one("SELECT id FROM {$table} WHERE {$column} = :ref LIMIT 1", [':ref' => $code]);
    } while ($taken);
    return $code;
}

/* -------------------------------------------------------------------------
 * Pagination
 * ---------------------------------------------------------------------- */

function pagination(int $total, int $perPage, int $page, string $basePath): string
{
    $pages = max(1, (int) ceil($total / max(1, $perPage)));
    if ($pages <= 1) {
        return '';
    }
    $page = max(1, min($page, $pages));
    $html = '<nav aria-label="Pagination"><ul class="pagination justify-content-center">';
    $link = static function (int $p, string $label, bool $active = false, bool $disabled = false) use ($basePath): string {
        if ($disabled) {
            return '<li class="page-item disabled"><span class="page-link">' . $label . '</span></li>';
        }
        $sep = str_contains($basePath, '?') ? '&' : '?';
        return '<li class="page-item' . ($active ? ' active' : '') . '"><a class="page-link" href="' . e($basePath . $sep . 'page=' . $p) . '">' . $label . '</a></li>';
    };
    $html .= $link($page - 1, '‹', false, $page === 1);
    for ($i = 1; $i <= $pages; $i++) {
        if ($pages > 9 && $i > 2 && $i < $pages - 1 && abs($i - $page) > 2) {
            if ($i === 3 || $i === $pages - 2) {
                $html .= '<li class="page-item disabled"><span class="page-link">…</span></li>';
            }
            continue;
        }
        $html .= $link($i, (string) $i, $i === $page);
    }
    $html .= $link($page + 1, '›', false, $page === $pages);
    return $html . '</ul></nav>';
}
