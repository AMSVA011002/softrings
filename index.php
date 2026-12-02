<?php
declare(strict_types=1);

/**
 * Softrings Group of Companies — public front controller.
 *
 * Every public page is rendered through here. The router maps the request
 * path to a page handler; unknown paths show the 404 page.
 */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/theme.php';
require_once __DIR__ . '/includes/map.php';

start_session();

$path = current_path();
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

// ---------------------------------------------------------------------------
// Helpers available to every page
// ---------------------------------------------------------------------------

function render(string $page, array $data = [], int $status = 200): void
{
    http_response_code($status);
    $layout = app_config()['paths']['views'] . '/layouts/main.php';
    $view = app_config()['paths']['views'] . '/pages/' . $page . '.php';
    extract($data, EXTR_SKIP);
    ob_start();
    require $view;
    $content = (string) ob_get_clean();
    require $layout;
    exit;
}

function not_found(): void
{
    render('404', ['title' => 'Page Not Found'], 404);
}

// ---------------------------------------------------------------------------
// POST handlers (forms)
// ---------------------------------------------------------------------------

if ($method === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'inquiry') {
        handle_inquiry();
    }
    if ($action === 'application') {
        handle_application();
    }
    if ($action === 'newsletter') {
        handle_newsletter();
    }
}

function handle_inquiry(): void
{
    if (!verify_csrf((string) ($_POST['_token'] ?? ''))) {
        flash('danger', 'Security token expired. Please reload the page and try again.');
        redirect('/contact');
    }
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $type = trim((string) ($_POST['type'] ?? 'General Corporate Inquiry'));
    $branch = trim((string) ($_POST['branch'] ?? ''));
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    if ($name === '' || $email === '' || $message === '') {
        flash('danger', 'Please fill in your name, email and message.');
        redirect('/contact');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('danger', 'Please enter a valid email address.');
        redirect('/contact');
    }

    $reference = '';
    $saved = false;
    // A reference clash is astronomically unlikely, but retry a few times so a
    // visitor never sees a database error over it.
    for ($attempt = 0; $attempt < 4 && !$saved; $attempt++) {
        $reference = next_reference('SFT', 'inquiries');
        $saved = db_insert_unique(
            'inquiries',
            'reference',
            $reference,
            'INSERT INTO inquiries (reference, name, email, phone, type, branch, subject, message, status, ip_address)
             VALUES (:ref, :name, :email, :phone, :type, :branch, :subject, :message, \'new\', :ip)',
            [
                ':ref' => $reference, ':name' => $name, ':email' => $email, ':phone' => $phone,
                ':type' => $type, ':branch' => $branch, ':subject' => $subject, ':message' => $message,
                ':ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]
        );
    }
    flash('success', 'Thank you, ' . $name . '. Your inquiry has been received. Your reference number is ' . $reference . ' — keep it safe to track your request.');
    redirect('/track?ref=' . urlencode($reference));
}

function handle_application(): void
{
    if (!verify_csrf((string) ($_POST['_token'] ?? ''))) {
        flash('danger', 'Security token expired. Please reload the page and try again.');
        redirect('/careers');
    }
    $careerId = (int) ($_POST['career_id'] ?? 0);
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    if ($careerId <= 0 || $name === '' || $email === '') {
        flash('danger', 'Please complete the required fields.');
        redirect('/careers');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('danger', 'Please enter a valid email address.');
        redirect('/careers');
    }

    $cvPath = null;
    if (!empty($_FILES['cv']) && ($_FILES['cv']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        try {
            $cvPath = upload_file($_FILES['cv'], 'cv');
        } catch (Throwable $e) {
            flash('danger', $e->getMessage());
            redirect('/careers');
        }
    }

    $reference = '';
    $saved = false;
    for ($attempt = 0; $attempt < 4 && !$saved; $attempt++) {
        $reference = next_reference('HR-SFT', 'applications');
        $saved = db_insert_unique(
            'applications',
            'reference',
            $reference,
            'INSERT INTO applications (reference, career_id, name, email, phone, message, cv_path, status, ip_address)
             VALUES (:ref, :cid, :name, :email, :phone, :message, :cv, \'new\', :ip)',
            [
                ':ref' => $reference, ':cid' => $careerId, ':name' => $name, ':email' => $email,
                ':phone' => $phone, ':message' => $message, ':cv' => $cvPath,
                ':ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]
        );
    }
    flash('success', 'Thank you, ' . $name . '. Your application has been submitted. Reference: ' . $reference . '. Our HR team will review it shortly.');
    redirect('/careers');
}

function handle_newsletter(): void
{
    $email = trim((string) ($_POST['email'] ?? ''));
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        db_exec('INSERT IGNORE INTO newsletter_subscribers (email) VALUES (:e)', [':e' => $email]);
        flash('success', 'Subscribed. You will receive Softrings Group news and offers.');
    } else {
        flash('danger', 'Please enter a valid email address.');
    }
    $back = (string) ($_POST['redirect'] ?? '/');
    redirect($back);
}

// ---------------------------------------------------------------------------
// Routing
// ---------------------------------------------------------------------------

// Home
if ($path === '/') {
    $slides = db_query('SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY sort_order, id')->fetchAll();
    $divisions = db_query('SELECT * FROM divisions WHERE is_active = 1 ORDER BY sort_order, id')->fetchAll();
    $entities = db_query('SELECT * FROM entities ORDER BY sort_order, id')->fetchAll();
    $posts = db_query("SELECT * FROM posts WHERE status = 'published' ORDER BY is_featured DESC, published_at DESC LIMIT 3")->fetchAll();
    $faqs = db_query('SELECT * FROM faqs WHERE is_active = 1 ORDER BY sort_order, id LIMIT 5')->fetchAll();
    $testimonials = db_query('SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order, id LIMIT 3')->fetchAll();
    $partners = db_query('SELECT * FROM partners ORDER BY sort_order, id')->fetchAll();
    $gallery = db_query('SELECT * FROM gallery_items ORDER BY sort_order, id LIMIT 6')->fetchAll();
    $branches = db_query('SELECT * FROM branches WHERE is_active = 1 ORDER BY sort_order, id LIMIT 8')->fetchAll();
    render('home', compact('slides', 'divisions', 'entities', 'posts', 'faqs', 'testimonials', 'partners', 'gallery', 'branches'));
}

// About
if ($path === '/about') {
    $entities = db_query('SELECT * FROM entities ORDER BY sort_order, id')->fetchAll();
    $timeline = db_query('SELECT * FROM timeline_events ORDER BY sort_order, id')->fetchAll();
    $board = db_query("SELECT * FROM team_members WHERE grp = 'board' ORDER BY sort_order, id")->fetchAll();
    $management = db_query("SELECT * FROM team_members WHERE grp = 'management' ORDER BY sort_order, id")->fetchAll();
    $partners = db_query('SELECT * FROM partners ORDER BY sort_order, id')->fetchAll();
    render('about', compact('entities', 'timeline', 'board', 'management', 'partners'));
}

// Divisions list
if ($path === '/divisions') {
    $divisions = db_query('SELECT * FROM divisions WHERE is_active = 1 ORDER BY sort_order, id')->fetchAll();
    render('divisions', compact('divisions'));
}

// Division detail
if (preg_match('#^/divisions/([a-z0-9\-]+)$#', $path, $m)) {
    $division = db_query('SELECT * FROM divisions WHERE slug = :s AND is_active = 1 LIMIT 1', [':s' => $m[1]])->fetch();
    if (!$division) {
        not_found();
    }
    $items = db_query('SELECT * FROM division_items WHERE division_id = :id ORDER BY sort_order, id', [':id' => (int) $division['id']])->fetchAll();
    $others = db_query('SELECT * FROM divisions WHERE is_active = 1 AND id <> :id ORDER BY sort_order, id', [':id' => (int) $division['id']])->fetchAll();
    render('division', compact('division', 'items', 'others'));
}

// Branches
if ($path === '/branches') {
    $branches = db_query('SELECT * FROM branches WHERE is_active = 1 ORDER BY sort_order, id')->fetchAll();
    $provinces = array_values(array_unique(array_column($branches, 'province')));
    $locations = map_locations();
    $pins = layout_map_pins($locations);
    render('branches', compact('branches', 'provinces', 'pins'));
}

// SoftDealz showcase
if ($path === '/softdealz') {
    render('softdealz');
}

// News list
if ($path === '/news') {
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $perPage = 9;
    $total = (int) db_one("SELECT COUNT(*) FROM posts WHERE status = 'published'");
    $offset = ($page - 1) * $perPage;
    $posts = db_query("SELECT * FROM posts WHERE status = 'published' ORDER BY published_at DESC LIMIT {$perPage} OFFSET {$offset}")->fetchAll();
    $pager = pagination($total, $perPage, $page, '/news');
    render('news', compact('posts', 'pager'));
}

// Post detail
if (preg_match('#^/news/([a-z0-9\-]+)$#', $path, $m)) {
    $post = db_query("SELECT * FROM posts WHERE slug = :s AND status = 'published' LIMIT 1", [':s' => $m[1]])->fetch();
    if (!$post) {
        not_found();
    }
    db_exec('UPDATE posts SET views = views + 1 WHERE id = :id', [':id' => (int) $post['id']]);
    $related = db_query('SELECT * FROM posts WHERE status = \'published\' AND id <> :id ORDER BY published_at DESC LIMIT 3', [':id' => (int) $post['id']])->fetchAll();
    render('post', compact('post', 'related'));
}

// Careers
if ($path === '/careers') {
    $careers = db_query('SELECT * FROM careers WHERE is_active = 1 ORDER BY sort_order, id')->fetchAll();
    render('careers', compact('careers'));
}

// Contact
if ($path === '/contact') {
    $branches = db_query('SELECT * FROM branches WHERE is_active = 1 ORDER BY sort_order, id')->fetchAll();
    $faqs = db_query('SELECT * FROM faqs WHERE is_active = 1 ORDER BY sort_order, id')->fetchAll();
    $preselectedType = trim((string) ($_GET['type'] ?? 'General Corporate Inquiry'));
    $preselectedBranch = trim((string) ($_GET['branch'] ?? 'Colombo Corporate Office — Maharagama'));
    render('contact', compact('branches', 'faqs', 'preselectedType', 'preselectedBranch'));
}

// Track inquiry
if ($path === '/track') {
    $ref = strtoupper(trim((string) ($_GET['ref'] ?? '')));
    $inquiry = null;
    if ($ref !== '') {
        $inquiry = db_query('SELECT * FROM inquiries WHERE reference = :r LIMIT 1', [':r' => $ref])->fetch() ?: null;
    }
    render('track', compact('inquiry', 'ref'));
}

// Privacy / Terms (simple content pages driven by settings)
if ($path === '/privacy' || $path === '/terms') {
    render($path === '/privacy' ? 'privacy' : 'terms');
}

// Fallback
not_found();
