<?php
declare(strict_types=1);

/**
 * Softrings Group — admin dashboard front controller.
 *
 * Routes (after the /admin prefix):
 *   /                     dashboard
 *   /posts, /posts/create, /posts/{id}/edit
 *   /slides, /divisions, /entities, /branches, /team, /timeline,
 *   /faqs, /careers, /gallery, /partners, /testimonials
 *   /inquiries, /inquiries/{id}, /applications, /applications/{id}
 *   /newsletter, /media, /settings, /profile
 *   /login, /logout
 */

require_once __DIR__ . '/lib/crud.php';
require_once dirname(__DIR__) . '/includes/theme.php';
require_once dirname(__DIR__) . '/includes/map.php';

start_session();

$path = current_path();
$sub = preg_replace('#^/admin#', '', $path) ?: '/';
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

// ---------------------------------------------------------------------------
// Auth pages (no login required)
// ---------------------------------------------------------------------------

if ($sub === '/login') {
    if (admin_user()) {
        redirect('/admin');
    }
    // A stale ?redirect= value from an old session must not bounce us back.
    unset($_GET['redirect']);
    if ($method === 'POST') {
        admin_verify_csrf();
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if (attempt_login($email, $password)) {
            flash('success', 'Welcome back.');
            redirect('/admin');
        }
        flash('danger', 'Invalid email or password.');
    }
    require __DIR__ . '/pages/login.php';
    exit;
}

if ($sub === '/logout') {
    if ($method === 'POST') {
        admin_verify_csrf();
        logout_admin();
    }
    redirect('/admin/login');
}

// Everything below requires authentication.
$user = admin_require();

// ---------------------------------------------------------------------------
// Dashboard
// ---------------------------------------------------------------------------

if ($sub === '/') {
    $stats = [
        ['label' => 'Published Posts', 'value' => (int) db_one("SELECT COUNT(*) FROM posts WHERE status = 'published'"), 'icon' => 'newspaper'],
        ['label' => 'New Inquiries', 'value' => (int) db_one("SELECT COUNT(*) FROM inquiries WHERE status = 'new'"), 'icon' => 'inbox'],
        ['label' => 'New Applications', 'value' => (int) db_one("SELECT COUNT(*) FROM applications WHERE status = 'new'"), 'icon' => 'file-text'],
        ['label' => 'Branches', 'value' => (int) db_one('SELECT COUNT(*) FROM branches WHERE is_active = 1'), 'icon' => 'map-pin'],
        ['label' => 'Team Members', 'value' => (int) db_one('SELECT COUNT(*) FROM team_members'), 'icon' => 'users'],
        ['label' => 'Newsletter Subscribers', 'value' => (int) db_one('SELECT COUNT(*) FROM newsletter_subscribers'), 'icon' => 'mail'],
    ];
    $recentInquiries = db_query('SELECT * FROM inquiries ORDER BY created_at DESC LIMIT 6')->fetchAll();
    $recentPosts = db_query('SELECT * FROM posts ORDER BY updated_at DESC LIMIT 5')->fetchAll();
    admin_render('dashboard', compact('stats', 'recentInquiries', 'recentPosts'), 'Dashboard', 'dashboard');
}

// ---------------------------------------------------------------------------
// Generic POST actions (toggle / delete) for simple content types
// ---------------------------------------------------------------------------

if ($method === 'POST' && isset($_POST['do'])) {
    $do = (string) $_POST['do'];
    $id = (int) ($_POST['id'] ?? 0);
    $table = (string) ($_POST['table'] ?? '');
    $allowed = ['hero_slides', 'divisions', 'entities', 'branches', 'team_members', 'timeline_events', 'faqs', 'careers', 'gallery_items', 'partners', 'testimonials', 'posts'];
    if (in_array($table, $allowed, true) && $id > 0) {
        if ($do === 'toggle') {
            handle_toggle($table, $id);
        }
        if ($do === 'delete') {
            $imgCol = in_array($table, ['hero_slides', 'divisions', 'gallery_items', 'posts'], true) ? 'image' : null;
            handle_delete($table, $id, $imgCol);
        }
    }
    admin_redirect('/');
}

// ---------------------------------------------------------------------------
// Posts
// ---------------------------------------------------------------------------

if ($sub === '/posts') {
    [$posts, $pager] = admin_list('posts', 'updated_at DESC');
    admin_render('posts', compact('posts', 'pager'), 'Posts & News', 'posts');
}

if ($sub === '/posts/create' || preg_match('#^/posts/(\d+)/edit$#', $sub, $m)) {
    $post = null;
    if (!empty($m[1])) {
        $post = find_or_404('posts', (int) $m[1]);
    }
    if ($method === 'POST') {
        admin_verify_csrf();
        $title = post_str('title');
        if ($title === '') {
            flash('danger', 'Title is required.');
        } else {
            $slug = unique_slug('posts', $title, $post['id'] ?? null);
            $image = handle_image_upload('image', 'posts', $post['image'] ?? null);
            $status = post_str('status', 'draft') === 'published' ? 'published' : 'draft';
            $publishedAt = $status === 'published' ? date('Y-m-d H:i:s') : null;
            if ($post) {
                db_exec(
                    'UPDATE posts SET title = :t, slug = :s, excerpt = :e, body = :b, image = :i, category = :c, status = :st, is_featured = :f, published_at = COALESCE(:p, published_at) WHERE id = :id',
                    [':t' => $title, ':s' => $slug, ':e' => post_str('excerpt'), ':b' => post_str('body'), ':i' => $image, ':c' => post_str('category', 'News'), ':st' => $status, ':f' => post_bool('is_featured'), ':p' => $publishedAt, ':id' => (int) $post['id']]
                );
                flash('success', 'Post updated.');
            } else {
                db_exec(
                    'INSERT INTO posts (title, slug, excerpt, body, image, category, status, is_featured, published_at) VALUES (:t, :s, :e, :b, :i, :c, :st, :f, :p)',
                    [':t' => $title, ':s' => $slug, ':e' => post_str('excerpt'), ':b' => post_str('body'), ':i' => $image, ':c' => post_str('category', 'News'), ':st' => $status, ':f' => post_bool('is_featured'), ':p' => $publishedAt]
                );
                flash('success', 'Post created.');
            }
            admin_redirect('/posts');
        }
    }
    admin_render('post-form', compact('post'), $post ? 'Edit Post' : 'New Post', 'posts');
}

// ---------------------------------------------------------------------------
// Hero slides
// ---------------------------------------------------------------------------

if ($sub === '/slides') {
    if ($method === 'POST') {
        admin_verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $old = $id > 0 ? find_or_404('hero_slides', $id) : null;
        $image = handle_image_upload('image', 'slides', $old['image'] ?? null);
        $data = [
            ':eyebrow' => post_str('eyebrow'), ':title' => post_str('title'), ':subtitle' => post_str('subtitle'),
            ':image' => $image, ':pl' => post_str('primary_label'), ':pu' => post_str('primary_url'),
            ':sl' => post_str('secondary_label'), ':su' => post_str('secondary_url'),
            ':sort' => (int) ($_POST['sort_order'] ?? 0), ':active' => post_bool('is_active'),
        ];
        if (post_str('title') === '') {
            flash('danger', 'Slide title is required.');
        } elseif ($old) {
            db_exec('UPDATE hero_slides SET eyebrow = :eyebrow, title = :title, subtitle = :subtitle, image = :image, primary_label = :pl, primary_url = :pu, secondary_label = :sl, secondary_url = :su, sort_order = :sort, is_active = :active WHERE id = :id', $data + [':id' => $id]);
            flash('success', 'Slide updated.');
        } else {
            db_exec('INSERT INTO hero_slides (eyebrow, title, subtitle, image, primary_label, primary_url, secondary_label, secondary_url, sort_order, is_active) VALUES (:eyebrow, :title, :subtitle, :image, :pl, :pu, :sl, :su, :sort, :active)', $data);
            flash('success', 'Slide created.');
        }
        admin_redirect('/slides');
    }
    $slides = db_query('SELECT * FROM hero_slides ORDER BY sort_order, id')->fetchAll();
    admin_render('slides', compact('slides'), 'Hero Slides', 'slides');
}

// ---------------------------------------------------------------------------
// Divisions (+ items)
// ---------------------------------------------------------------------------

if ($sub === '/divisions') {
    if ($method === 'POST') {
        admin_verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $old = $id > 0 ? find_or_404('divisions', $id) : null;
        $image = handle_image_upload('image', 'divisions', $old['image'] ?? null);
        $slug = unique_slug('divisions', post_str('title'), $id ?: null);
        $data = [
            ':code' => post_str('code'), ':slug' => $slug, ':title' => post_str('title'), ':subtitle' => post_str('subtitle'),
            ':metrics' => post_str('metrics'), ':icon' => post_str('icon', 'layers'), ':image' => $image,
            ':sort' => (int) ($_POST['sort_order'] ?? 0), ':active' => post_bool('is_active'),
        ];
        if (post_str('title') === '') {
            flash('danger', 'Division title is required.');
        } elseif ($old) {
            db_exec('UPDATE divisions SET code = :code, slug = :slug, title = :title, subtitle = :subtitle, metrics = :metrics, icon = :icon, image = :image, sort_order = :sort, is_active = :active WHERE id = :id', $data + [':id' => $id]);
            flash('success', 'Division updated.');
        } else {
            db_exec('INSERT INTO divisions (code, slug, title, subtitle, metrics, icon, image, sort_order, is_active) VALUES (:code, :slug, :title, :subtitle, :metrics, :icon, :image, :sort, :active)', $data);
            $id = (int) db()->lastInsertId();
            flash('success', 'Division created.');
        }
        // Replace items
        db_exec('DELETE FROM division_items WHERE division_id = :id', [':id' => $id]);
        $items = $_POST['items'] ?? [];
        if (is_array($items)) {
            $i = 1;
            foreach ($items as $text) {
                $text = trim((string) $text);
                if ($text !== '') {
                    db_exec('INSERT INTO division_items (division_id, item_text, sort_order) VALUES (:d, :t, :s)', [':d' => $id, ':t' => $text, ':s' => $i++]);
                }
            }
        }
        admin_redirect('/divisions');
    }
    $divisions = db_query('SELECT * FROM divisions ORDER BY sort_order, id')->fetchAll();
    foreach ($divisions as &$d) {
        $d['items'] = db_query('SELECT * FROM division_items WHERE division_id = :id ORDER BY sort_order, id', [':id' => (int) $d['id']])->fetchAll();
    }
    unset($d);
    admin_render('divisions', compact('divisions'), 'Divisions', 'divisions');
}

// ---------------------------------------------------------------------------
// Entities
// ---------------------------------------------------------------------------

if ($sub === '/entities') {
    if ($method === 'POST') {
        admin_verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $data = [
            ':name' => post_str('name'), ':commenced' => post_str('commenced'), ':role' => post_str('role'),
            ':hq' => post_str('hq'), ':summary' => post_str('summary'), ':hl' => post_bool('is_highlight'),
            ':sort' => (int) ($_POST['sort_order'] ?? 0),
        ];
        if (post_str('name') === '') {
            flash('danger', 'Entity name is required.');
        } elseif ($id > 0) {
            db_exec('UPDATE entities SET name = :name, commenced = :commenced, role = :role, hq = :hq, summary = :summary, is_highlight = :hl, sort_order = :sort WHERE id = :id', $data + [':id' => $id]);
            flash('success', 'Entity updated.');
        } else {
            db_exec('INSERT INTO entities (name, commenced, role, hq, summary, is_highlight, sort_order) VALUES (:name, :commenced, :role, :hq, :summary, :hl, :sort)', $data);
            flash('success', 'Entity created.');
        }
        admin_redirect('/entities');
    }
    $entities = db_query('SELECT * FROM entities ORDER BY sort_order, id')->fetchAll();
    admin_render('entities', compact('entities'), 'Group Entities', 'entities');
}

// ---------------------------------------------------------------------------
// Branches
// ---------------------------------------------------------------------------

if ($sub === '/branches') {
    if ($method === 'POST') {
        admin_verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $slug = unique_slug('branches', post_str('name'), $id ?: null);
        $phones = array_values(array_filter(array_map('trim', (array) ($_POST['phones'] ?? []))));
        $services = array_values(array_filter(array_map('trim', (array) ($_POST['services'] ?? []))));
        $data = [
            ':slug' => $slug, ':name' => post_str('name'), ':type' => post_str('type'), ':category' => post_str('category', 'showroom'),
            ':province' => post_str('province'), ':district' => post_str('district'), ':city' => post_str('city'),
            ':postal' => post_str('postal'), ':address' => post_str('address'),
            ':phones' => json_encode($phones), ':email' => post_str('email'),
            ':mf_o' => post_str('hours_mf_open') ?: null, ':mf_c' => post_str('hours_mf_close') ?: null,
            ':sa_o' => post_str('hours_sat_open') ?: null, ':sa_c' => post_str('hours_sat_close') ?: null,
            ':su_o' => post_str('hours_sun_open') ?: null, ':su_c' => post_str('hours_sun_close') ?: null,
            ':hours_label' => post_str('hours_label'),
            ':lat' => $_POST['lat'] !== '' ? (float) $_POST['lat'] : null, ':lng' => $_POST['lng'] !== '' ? (float) $_POST['lng'] : null,
            ':services' => json_encode($services), ':sort' => (int) ($_POST['sort_order'] ?? 0), ':active' => post_bool('is_active'),
        ];
        if (post_str('name') === '') {
            flash('danger', 'Branch name is required.');
        } elseif ($id > 0) {
            db_exec('UPDATE branches SET slug = :slug, name = :name, type = :type, category = :category, province = :province, district = :district, city = :city, postal = :postal, address = :address, phones = :phones, email = :email, hours_mf_open = :mf_o, hours_mf_close = :mf_c, hours_sat_open = :sa_o, hours_sat_close = :sa_c, hours_sun_open = :su_o, hours_sun_close = :su_c, hours_label = :hours_label, lat = :lat, lng = :lng, services = :services, sort_order = :sort, is_active = :active WHERE id = :id', $data + [':id' => $id]);
            flash('success', 'Branch updated.');
        } else {
            db_exec('INSERT INTO branches (slug, name, type, category, province, district, city, postal, address, phones, email, hours_mf_open, hours_mf_close, hours_sat_open, hours_sat_close, hours_sun_open, hours_sun_close, hours_label, lat, lng, services, sort_order, is_active) VALUES (:slug, :name, :type, :category, :province, :district, :city, :postal, :address, :phones, :email, :mf_o, :mf_c, :sa_o, :sa_c, :su_o, :su_c, :hours_label, :lat, :lng, :services, :sort, :active)', $data);
            flash('success', 'Branch created.');
        }
        admin_redirect('/branches');
    }
    $branches = db_query('SELECT * FROM branches ORDER BY sort_order, id')->fetchAll();
    admin_render('branches', compact('branches'), 'Branches', 'branches');
}

// ---------------------------------------------------------------------------
// Team
// ---------------------------------------------------------------------------

if ($sub === '/team') {
    if ($method === 'POST') {
        admin_verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $old = $id > 0 ? find_or_404('team_members', $id) : null;
        $photo = handle_image_upload('photo', 'team', $old['photo'] ?? null);
        $data = [
            ':name' => post_str('name'), ':role' => post_str('role'), ':dept' => post_str('department'),
            ':email' => post_str('email'), ':photo' => $photo, ':bio' => post_str('bio'),
            ':grp' => post_str('grp', 'management'), ':sort' => (int) ($_POST['sort_order'] ?? 0),
        ];
        if (post_str('name') === '' || post_str('role') === '') {
            flash('danger', 'Name and role are required.');
        } elseif ($old) {
            db_exec('UPDATE team_members SET name = :name, role = :role, department = :dept, email = :email, photo = :photo, bio = :bio, grp = :grp, sort_order = :sort WHERE id = :id', $data + [':id' => $id]);
            flash('success', 'Team member updated.');
        } else {
            db_exec('INSERT INTO team_members (name, role, department, email, photo, bio, grp, sort_order) VALUES (:name, :role, :dept, :email, :photo, :bio, :grp, :sort)', $data);
            flash('success', 'Team member added.');
        }
        admin_redirect('/team');
    }
    $members = db_query('SELECT * FROM team_members ORDER BY grp DESC, sort_order, id')->fetchAll();
    admin_render('team', compact('members'), 'Team', 'team');
}

// ---------------------------------------------------------------------------
// Timeline
// ---------------------------------------------------------------------------

if ($sub === '/timeline') {
    if ($method === 'POST') {
        admin_verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $data = [':year' => post_str('year'), ':title' => post_str('title'), ':detail' => post_str('detail'), ':sort' => (int) ($_POST['sort_order'] ?? 0)];
        if (post_str('title') === '') {
            flash('danger', 'Title is required.');
        } elseif ($id > 0) {
            db_exec('UPDATE timeline_events SET year = :year, title = :title, detail = :detail, sort_order = :sort WHERE id = :id', $data + [':id' => $id]);
            flash('success', 'Milestone updated.');
        } else {
            db_exec('INSERT INTO timeline_events (year, title, detail, sort_order) VALUES (:year, :title, :detail, :sort)', $data);
            flash('success', 'Milestone added.');
        }
        admin_redirect('/timeline');
    }
    $events = db_query('SELECT * FROM timeline_events ORDER BY sort_order, id')->fetchAll();
    admin_render('timeline', compact('events'), 'Timeline', 'timeline');
}

// ---------------------------------------------------------------------------
// FAQs
// ---------------------------------------------------------------------------

if ($sub === '/faqs') {
    if ($method === 'POST') {
        admin_verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $data = [':q' => post_str('question'), ':a' => post_str('answer'), ':sort' => (int) ($_POST['sort_order'] ?? 0), ':active' => post_bool('is_active')];
        if (post_str('question') === '') {
            flash('danger', 'Question is required.');
        } elseif ($id > 0) {
            db_exec('UPDATE faqs SET question = :q, answer = :a, sort_order = :sort, is_active = :active WHERE id = :id', $data + [':id' => $id]);
            flash('success', 'FAQ updated.');
        } else {
            db_exec('INSERT INTO faqs (question, answer, sort_order, is_active) VALUES (:q, :a, :sort, :active)', $data);
            flash('success', 'FAQ added.');
        }
        admin_redirect('/faqs');
    }
    $faqs = db_query('SELECT * FROM faqs ORDER BY sort_order, id')->fetchAll();
    admin_render('faqs', compact('faqs'), 'FAQs', 'faqs');
}

// ---------------------------------------------------------------------------
// Careers
// ---------------------------------------------------------------------------

if ($sub === '/careers') {
    if ($method === 'POST') {
        admin_verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $data = [
            ':code' => post_str('code'), ':title' => post_str('title'), ':locations' => post_str('locations'),
            ':type' => post_str('type'), ':dept' => post_str('department'), ':summary' => post_str('summary'),
            ':active' => post_bool('is_active'), ':sort' => (int) ($_POST['sort_order'] ?? 0),
        ];
        if (post_str('title') === '') {
            flash('danger', 'Job title is required.');
        } elseif ($id > 0) {
            db_exec('UPDATE careers SET code = :code, title = :title, locations = :locations, type = :type, department = :dept, summary = :summary, is_active = :active, sort_order = :sort WHERE id = :id', $data + [':id' => $id]);
            flash('success', 'Opening updated.');
        } else {
            db_exec('INSERT INTO careers (code, title, locations, type, department, summary, is_active, sort_order) VALUES (:code, :title, :locations, :type, :dept, :summary, :active, :sort)', $data);
            flash('success', 'Opening added.');
        }
        admin_redirect('/careers');
    }
    $careers = db_query('SELECT * FROM careers ORDER BY sort_order, id')->fetchAll();
    admin_render('careers', compact('careers'), 'Careers', 'careers');
}

// ---------------------------------------------------------------------------
// Gallery
// ---------------------------------------------------------------------------

if ($sub === '/gallery') {
    if ($method === 'POST') {
        admin_verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $old = $id > 0 ? find_or_404('gallery_items', $id) : null;
        $image = handle_image_upload('image', 'gallery', $old['image'] ?? null);
        if (!$image) {
            flash('danger', 'Please choose an image.');
        } elseif ($old) {
            db_exec('UPDATE gallery_items SET image = :i, caption = :c, category = :cat, sort_order = :s WHERE id = :id', [':i' => $image, ':c' => post_str('caption'), ':cat' => post_str('category', 'Showrooms'), ':s' => (int) ($_POST['sort_order'] ?? 0), ':id' => $id]);
            flash('success', 'Gallery item updated.');
        } else {
            db_exec('INSERT INTO gallery_items (image, caption, category, sort_order) VALUES (:i, :c, :cat, :s)', [':i' => $image, ':c' => post_str('caption'), ':cat' => post_str('category', 'Showrooms'), ':s' => (int) ($_POST['sort_order'] ?? 0)]);
            flash('success', 'Gallery item added.');
        }
        admin_redirect('/gallery');
    }
    $items = db_query('SELECT * FROM gallery_items ORDER BY sort_order, id')->fetchAll();
    admin_render('gallery', compact('items'), 'Gallery', 'gallery');
}

// ---------------------------------------------------------------------------
// Partners
// ---------------------------------------------------------------------------

if ($sub === '/partners') {
    if ($method === 'POST') {
        admin_verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $data = [':name' => post_str('name'), ':note' => post_str('note'), ':icon' => post_str('icon', 'badge-check'), ':sort' => (int) ($_POST['sort_order'] ?? 0)];
        if (post_str('name') === '') {
            flash('danger', 'Partner name is required.');
        } elseif ($id > 0) {
            db_exec('UPDATE partners SET name = :name, note = :note, icon = :icon, sort_order = :sort WHERE id = :id', $data + [':id' => $id]);
            flash('success', 'Partner updated.');
        } else {
            db_exec('INSERT INTO partners (name, note, icon, sort_order) VALUES (:name, :note, :icon, :sort)', $data);
            flash('success', 'Partner added.');
        }
        admin_redirect('/partners');
    }
    $partners = db_query('SELECT * FROM partners ORDER BY sort_order, id')->fetchAll();
    admin_render('partners', compact('partners'), 'Partners', 'partners');
}

// ---------------------------------------------------------------------------
// Testimonials
// ---------------------------------------------------------------------------

if ($sub === '/testimonials') {
    if ($method === 'POST') {
        admin_verify_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        $data = [':name' => post_str('name'), ':role' => post_str('role'), ':quote' => post_str('quote'), ':rating' => max(1, min(5, (int) ($_POST['rating'] ?? 5))), ':sort' => (int) ($_POST['sort_order'] ?? 0), ':active' => post_bool('is_active')];
        if (post_str('name') === '' || post_str('quote') === '') {
            flash('danger', 'Name and quote are required.');
        } elseif ($id > 0) {
            db_exec('UPDATE testimonials SET name = :name, role = :role, quote = :quote, rating = :rating, sort_order = :sort, is_active = :active WHERE id = :id', $data + [':id' => $id]);
            flash('success', 'Testimonial updated.');
        } else {
            db_exec('INSERT INTO testimonials (name, role, quote, rating, sort_order, is_active) VALUES (:name, :role, :quote, :rating, :sort, :active)', $data);
            flash('success', 'Testimonial added.');
        }
        admin_redirect('/testimonials');
    }
    $testimonials = db_query('SELECT * FROM testimonials ORDER BY sort_order, id')->fetchAll();
    admin_render('testimonials', compact('testimonials'), 'Testimonials', 'testimonials');
}

// ---------------------------------------------------------------------------
// Inquiries
// ---------------------------------------------------------------------------

if ($sub === '/inquiries' || preg_match('#^/inquiries/(\d+)$#', $sub, $m)) {
    if (!empty($m[1])) {
        $inquiry = find_or_404('inquiries', (int) $m[1]);
        if ($method === 'POST') {
            admin_verify_csrf();
            db_exec('UPDATE inquiries SET status = :s, admin_notes = :n WHERE id = :id', [':s' => post_str('status', 'new'), ':n' => post_str('admin_notes'), ':id' => (int) $inquiry['id']]);
            flash('success', 'Inquiry updated.');
            admin_redirect('/inquiries');
        }
        admin_render('inquiry-view', compact('inquiry'), 'Inquiry ' . $inquiry['reference'], 'inquiries');
    }
    $status = (string) ($_GET['status'] ?? '');
    $where = $status !== '' ? 'status = :s' : '';
    $params = $status !== '' ? [':s' => $status] : [];
    [$inquiries, $pager] = admin_list('inquiries', 'created_at DESC', 15, $where, $params);
    admin_render('inquiries', compact('inquiries', 'pager', 'status'), 'Inquiries', 'inquiries');
}

// ---------------------------------------------------------------------------
// Applications
// ---------------------------------------------------------------------------

if ($sub === '/applications' || preg_match('#^/applications/(\d+)$#', $sub, $m)) {
    if (!empty($m[1])) {
        $application = find_or_404('applications', (int) $m[1]);
        $career = $application['career_id'] ? db_query('SELECT * FROM careers WHERE id = :id LIMIT 1', [':id' => (int) $application['career_id']])->fetch() : null;
        if ($method === 'POST') {
            admin_verify_csrf();
            db_exec('UPDATE applications SET status = :s WHERE id = :id', [':s' => post_str('status', 'new'), ':id' => (int) $application['id']]);
            flash('success', 'Application updated.');
            admin_redirect('/applications');
        }
        admin_render('application-view', compact('application', 'career'), 'Application ' . $application['reference'], 'applications');
    }
    $status = (string) ($_GET['status'] ?? '');
    $where = $status !== '' ? 'status = :s' : '';
    $params = $status !== '' ? [':s' => $status] : [];
    [$applications, $pager] = admin_list('applications', 'created_at DESC', 15, $where, $params);
    admin_render('applications', compact('applications', 'pager', 'status'), 'Applications', 'applications');
}

// ---------------------------------------------------------------------------
// Newsletter
// ---------------------------------------------------------------------------

if ($sub === '/newsletter') {
    if ($method === 'POST') {
        admin_verify_csrf();
        if (isset($_POST['delete_id'])) {
            db_exec('DELETE FROM newsletter_subscribers WHERE id = :id', [':id' => (int) $_POST['delete_id']]);
            flash('success', 'Subscriber removed.');
        }
        admin_redirect('/newsletter');
    }
    [$subscribers, $pager] = admin_list('newsletter_subscribers', 'created_at DESC');
    admin_render('newsletter', compact('subscribers', 'pager'), 'Newsletter', 'newsletter');
}

// ---------------------------------------------------------------------------
// Media library
// ---------------------------------------------------------------------------

if ($sub === '/media') {
    if ($method === 'POST') {
        admin_verify_csrf();
        $rel = (string) ($_POST['path'] ?? '');
        if ($rel !== '') {
            delete_upload($rel);
            flash('success', 'File deleted.');
        }
        admin_redirect('/media');
    }
    $base = app_config()['paths']['uploads'];
    $files = [];
    if (is_dir($base)) {
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if (!$file->isFile()) continue;
            $rel = 'uploads/' . str_replace($base . DIRECTORY_SEPARATOR, '', $file->getPathname());
            $rel = str_replace(DIRECTORY_SEPARATOR, '/', $rel);
            $files[] = ['path' => $rel, 'size' => $file->getSize(), 'mtime' => $file->getMTime()];
        }
        usort($files, static fn($a, $b) => $b['mtime'] <=> $a['mtime']);
    }
    admin_render('media', compact('files'), 'Media Library', 'media');
}

// ---------------------------------------------------------------------------
// Settings
// ---------------------------------------------------------------------------

if ($sub === '/settings') {
    $tab = (string) ($_GET['tab'] ?? 'general');
    $tabs = ['general', 'branding', 'theme', 'contact', 'social', 'softdealz', 'seo', 'home'];
    if (!in_array($tab, $tabs, true)) $tab = 'general';

    if ($method === 'POST') {
        admin_verify_csrf();
        if ($tab === 'theme' && !empty($_POST['preset'])) {
            $presets = theme_presets();
            $preset = $presets[(string) $_POST['preset']] ?? null;
            if ($preset) {
                foreach ($preset['values'] as $k => $v) {
                    set_setting($k, $v);
                }
                flash('success', 'Theme preset "' . $preset['label'] . '" applied.');
            }
            admin_redirect('/settings?tab=theme');
        }
        $fields = [
            'general' => ['site_name', 'site_tagline', 'site_description', 'site_url', 'admin_email', 'founded_year'],
            'branding' => ['logo_text'],
            'theme' => ['theme_primary', 'theme_primary_dark', 'theme_primary_light', 'theme_accent', 'theme_accent_dark', 'theme_sky', 'theme_bg', 'theme_bg_alt', 'theme_text', 'theme_text_muted', 'theme_border', 'theme_heading_font', 'theme_body_font', 'theme_radius', 'anim_level', 'loader_label', 'hero_overlay'],
            'contact' => ['contact_email', 'contact_phone', 'hotline', 'kandy_hotline', 'address', 'whatsapp'],
            'social' => ['social_facebook', 'social_instagram', 'social_linkedin', 'social_youtube', 'social_twitter'],
            'softdealz' => ['softdealz_url', 'softdealz_title', 'softdealz_text'],
            'seo' => ['meta_title', 'meta_description', 'google_analytics'],
            'home' => ['stat_years', 'stat_centers', 'stat_entities', 'stat_brands', 'about_heading', 'about_text', 'charter_quote', 'vision', 'mission'],
        ];
        $saveErrors = 0;
        foreach ($fields[$tab] ?? [] as $key) {
            if (array_key_exists($key, $_POST)) {
                try {
                    set_setting($key, post_str($key));
                } catch (Throwable $e) {
                    $saveErrors++;
                }
            }
        }
        if ($tab === 'softdealz') {
            set_setting('softdealz_enabled', post_bool('softdealz_enabled') ? '1' : '0');
        }
        if ($tab === 'theme') {
            // Checkboxes are absent from $_POST when unchecked, so this list is
            // the source of truth for the on/off switches — write every one of
            // them on each save.
            foreach (['theme_animations', 'theme_loader', 'theme_cursor', 'theme_scrollbar', 'theme_marquee', 'back_to_top', 'nav_sticky', 'sticky_cta'] as $toggle) {
                try {
                    set_setting($toggle, post_bool($toggle) ? '1' : '0');
                } catch (Throwable $e) {
                    $saveErrors++;
                }
            }
        }
        // Logo uploads
        foreach (['logo_light', 'logo_dark', 'favicon'] as $key) {
            if (!empty($_FILES[$key]) && ($_FILES[$key]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                try {
                    $old = setting($key);
                    $new = upload_file($_FILES[$key], 'branding');
                    if ($new) {
                        set_setting($key, $new);
                        if ($old && $old !== $new) delete_upload($old);
                    }
                } catch (Throwable $e) {
                    flash('danger', $e->getMessage());
                }
            }
        }
        if ($saveErrors > 0) {
            flash('warning', 'Some settings could not be saved (' . $saveErrors . ' field' . ($saveErrors === 1 ? '' : 's') . '). Please try saving again.');
        } else {
            flash('success', 'Settings saved.');
        }
        admin_redirect('/settings?tab=' . $tab);
    }
    admin_render('settings', compact('tab', 'tabs'), 'Settings', 'settings');
}

// ---------------------------------------------------------------------------
// Profile
// ---------------------------------------------------------------------------

if ($sub === '/profile') {
    if ($method === 'POST') {
        admin_verify_csrf();
        $name = post_str('name');
        $password = (string) ($_POST['password'] ?? '');
        if ($name !== '') {
            db_exec('UPDATE admins SET name = :n WHERE id = :id', [':n' => $name, ':id' => (int) $user['id']]);
        }
        if ($password !== '') {
            if (strlen($password) < 8) {
                flash('danger', 'Password must be at least 8 characters.');
            } else {
                db_exec('UPDATE admins SET password_hash = :p WHERE id = :id', [':p' => password_hash($password, PASSWORD_DEFAULT), ':id' => (int) $user['id']]);
                flash('success', 'Password changed.');
            }
        } else {
            flash('success', 'Profile updated.');
        }
        admin_redirect('/profile');
    }
    $me = find_or_404('admins', (int) $user['id']);
    admin_render('profile', compact('me'), 'Profile', 'profile');
}

// ---------------------------------------------------------------------------
// Fallback
// ---------------------------------------------------------------------------

http_response_code(404);
die('Admin page not found.');
