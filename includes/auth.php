<?php
declare(strict_types=1);

/**
 * Admin authentication (session based).
 */

require_once __DIR__ . '/functions.php';

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $cfg = app_config()['session'];
    session_name($cfg['name']);
    session_set_cookie_params([
        'lifetime' => $cfg['lifetime'],
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_start();

    // Some SAPI proxies strip Set-Cookie from the final response. Re-assert the
    // session cookie so the browser (or a test harness) always receives it.
    if (!headers_sent() && session_id() !== '' && empty($_COOKIE[session_name()])) {
        $params = session_get_cookie_params();
        setcookie(session_name(), session_id(), [
            'expires' => $params['lifetime'] > 0 ? time() + $params['lifetime'] : 0,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'],
        ]);
    }
}

function admin_user(): ?array
{
    start_session();
    if (empty($_SESSION['admin_id'])) {
        return null;
    }
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $row = db_query(
        'SELECT id, name, email, role, avatar, last_login_at, created_at FROM admins WHERE id = :id LIMIT 1',
        [':id' => (int) $_SESSION['admin_id']]
    )->fetch();
    $cache = $row ?: null;
    return $cache;
}

function require_admin(): array
{
    $user = admin_user();
    if ($user === null) {
        redirect('/admin/login');
    }
    return $user;
}

function attempt_login(string $email, string $password): bool
{
    $admin = db_query('SELECT * FROM admins WHERE email = :email LIMIT 1', [':email' => $email])->fetch();
    if (!$admin || !password_verify($password, (string) $admin['password_hash'])) {
        return false;
    }
    start_session();
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int) $admin['id'];
    $_SESSION['softrings_csrf'] = bin2hex(random_bytes(24));
    db_exec('UPDATE admins SET last_login_at = NOW() WHERE id = :id', [':id' => (int) $admin['id']]);
    return true;
}

function logout_admin(): void
{
    start_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
