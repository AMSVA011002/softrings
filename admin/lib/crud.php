<?php
declare(strict_types=1);

/**
 * Admin CRUD helpers — generic list / form / save / delete plumbing shared
 * by every manageable content type.
 */

require_once dirname(__DIR__, 2) . '/includes/auth.php';

function admin_require(): array
{
    return require_admin();
}

/** Render an admin page inside the admin layout. */
function admin_render(string $page, array $data = [], string $title = 'Dashboard', string $active = 'dashboard'): void
{
    $user = admin_user();
    $layout = dirname(__DIR__) . '/layouts/admin.php';
    $view = dirname(__DIR__) . '/pages/' . $page . '.php';
    extract($data, EXTR_SKIP);
    ob_start();
    require $view;
    $content = (string) ob_get_clean();
    require $layout;
    exit;
}

function admin_redirect(string $path): void
{
    redirect('/admin' . $path);
}

function admin_verify_csrf(): void
{
    if (!verify_csrf((string) ($_POST['_token'] ?? ''))) {
        flash('danger', 'Security token expired. Please try again.');
        redirect($_SERVER['HTTP_REFERER'] ?? '/admin');
    }
}

/** Fetch a row by id or 404. */
function find_or_404(string $table, int $id): array
{
    $row = db_query("SELECT * FROM {$table} WHERE id = :id LIMIT 1", [':id' => $id])->fetch();
    if (!$row) {
        http_response_code(404);
        die('Record not found.');
    }
    return $row;
}

/** Paginated list helper. Returns [rows, pagerHtml]. */
function admin_list(string $table, string $orderBy, int $perPage = 15, string $where = '', array $params = []): array
{
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $total = (int) db_one("SELECT COUNT(*) FROM {$table}" . ($where ? " WHERE {$where}" : ''), $params);
    $offset = ($page - 1) * $perPage;
    $rows = db_query("SELECT * FROM {$table}" . ($where ? " WHERE {$where}" : '') . " ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}", $params)->fetchAll();
    $base = strtok((string) ($_SERVER['REQUEST_URI'] ?? '/admin'), '?');
    return [$rows, pagination($total, $perPage, $page, $base)];
}

/** Read a boolean-ish POST field. */
function post_bool(string $key): int
{
    return !empty($_POST[$key]) ? 1 : 0;
}

/** Read a trimmed POST field. */
function post_str(string $key, string $default = ''): string
{
    $value = $_POST[$key] ?? $default;
    return is_string($value) ? trim($value) : $default;
}

/** Handle an image upload, replacing the old file when present. */
function handle_image_upload(string $field, string $subdir, ?string $oldPath): ?string
{
    if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $oldPath;
    }
    try {
        $newPath = upload_file($_FILES[$field], $subdir);
    } catch (Throwable $e) {
        flash('danger', $e->getMessage());
        return $oldPath;
    }
    if ($newPath && $oldPath && $newPath !== $oldPath) {
        delete_upload($oldPath);
    }
    return $newPath;
}

/** Toggle an is_active flag via POST. */
function handle_toggle(string $table, int $id): void
{
    admin_verify_csrf();
    $row = find_or_404($table, $id);
    $new = !empty($row['is_active']) ? 0 : 1;
    db_exec("UPDATE {$table} SET is_active = :v WHERE id = :id", [':v' => $new, ':id' => $id]);
    flash('success', 'Status updated.');
    admin_redirect($_POST['redirect'] ?? '/');
}

/** Delete a row via POST. */
function handle_delete(string $table, int $id, ?string $imageColumn = null): void
{
    admin_verify_csrf();
    $row = find_or_404($table, $id);
    if ($imageColumn && !empty($row[$imageColumn])) {
        delete_upload((string) $row[$imageColumn]);
    }
    db_exec("DELETE FROM {$table} WHERE id = :id", [':id' => $id]);
    flash('success', 'Deleted.');
    admin_redirect($_POST['redirect'] ?? '/');
}
