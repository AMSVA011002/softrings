<?php
declare(strict_types=1);
/**
 * Admin layout — sidebar navigation + content slot.
 * $content, $title, $active, $user are provided by admin_render().
 */
$siteName = setting('site_name', 'Softrings Group');
$logoLight = setting('logo_light', 'assets/images/logo-light.svg');
$flashes = flashes();
$newInquiries = (int) db_one("SELECT COUNT(*) FROM inquiries WHERE status = 'new'");
$newApps = (int) db_one("SELECT COUNT(*) FROM applications WHERE status = 'new'");
$menu = [
    ['label' => 'Dashboard', 'href' => '/admin', 'icon' => 'layout-dashboard', 'key' => 'dashboard'],
    ['label' => 'Posts & News', 'href' => '/admin/posts', 'icon' => 'newspaper', 'key' => 'posts'],
    ['label' => 'Hero Slides', 'href' => '/admin/slides', 'icon' => 'image', 'key' => 'slides'],
    ['label' => 'Divisions', 'href' => '/admin/divisions', 'icon' => 'layers', 'key' => 'divisions'],
    ['label' => 'Group Entities', 'href' => '/admin/entities', 'icon' => 'building-2', 'key' => 'entities'],
    ['label' => 'Branches', 'href' => '/admin/branches', 'icon' => 'map-pin', 'key' => 'branches'],
    ['label' => 'Team', 'href' => '/admin/team', 'icon' => 'users', 'key' => 'team'],
    ['label' => 'Timeline', 'href' => '/admin/timeline', 'icon' => 'history', 'key' => 'timeline'],
    ['label' => 'FAQs', 'href' => '/admin/faqs', 'icon' => 'circle-help', 'key' => 'faqs'],
    ['label' => 'Careers', 'href' => '/admin/careers', 'icon' => 'briefcase', 'key' => 'careers'],
    ['label' => 'Gallery', 'href' => '/admin/gallery', 'icon' => 'images', 'key' => 'gallery'],
    ['label' => 'Partners', 'href' => '/admin/partners', 'icon' => 'badge-check', 'key' => 'partners'],
    ['label' => 'Testimonials', 'href' => '/admin/testimonials', 'icon' => 'quote', 'key' => 'testimonials'],
    ['label' => 'Inquiries', 'href' => '/admin/inquiries', 'icon' => 'inbox', 'key' => 'inquiries', 'badge' => $newInquiries],
    ['label' => 'Applications', 'href' => '/admin/applications', 'icon' => 'file-text', 'key' => 'applications', 'badge' => $newApps],
    ['label' => 'Newsletter', 'href' => '/admin/newsletter', 'icon' => 'mail', 'key' => 'newsletter'],
    ['label' => 'Media Library', 'href' => '/admin/media', 'icon' => 'folder-open', 'key' => 'media'],
    ['label' => 'Settings', 'href' => '/admin/settings', 'icon' => 'settings', 'key' => 'settings'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> · Admin · <?= e($siteName) ?></title>
<link rel="icon" type="image/svg+xml" href="<?= e(img_src(setting('favicon', 'assets/images/favicon.svg'))) ?>">
<link rel="stylesheet" href="<?= e(asset_versioned('assets/css/bootstrap.min.css')) ?>">
<link rel="stylesheet" href="<?= e(asset_versioned('assets/js/vendor/quill/quill.snow.css')) ?>">
<?= theme_style_tag() ?>
<link rel="stylesheet" href="<?= e(asset_versioned('assets/css/admin.css')) ?>">
</head>
<body>
<div class="admin-shell">
  <!-- Sidebar -->
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
      <img src="<?= e(img_src($logoLight)) ?>" alt="<?= e($siteName) ?>" class="sidebar-logo">
      <span class="sidebar-tag">Admin</span>
    </div>
    <nav class="sidebar-nav">
      <?php foreach ($menu as $item): ?>
      <a class="sidebar-link<?= $active === $item['key'] ? ' active' : '' ?>" href="<?= e(url($item['href'])) ?>">
        <?= icon($item['icon'], '', 18) ?> <span><?= e($item['label']) ?></span>
        <?php if (!empty($item['badge'])): ?><span class="badge bg-danger ms-auto"><?= (int) $item['badge'] ?></span><?php endif; ?>
      </a>
      <?php endforeach; ?>
    </nav>
    <div class="sidebar-foot">
      <a class="sidebar-link" href="<?= e(url('/')) ?>" target="_blank" rel="noopener"><?= icon('external-link', '', 18) ?> <span>View Website</span></a>
      <form method="post" action="<?= e(url('/admin/logout')) ?>">
        <?= csrf_field() ?>
        <button class="sidebar-link w-100 text-start border-0 bg-transparent" type="submit"><?= icon('log-out', '', 18) ?> <span>Log Out</span></button>
      </form>
    </div>
  </aside>
  <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

  <!-- Main -->
  <div class="admin-main">
    <header class="admin-topbar">
      <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle" aria-label="Toggle menu"><?= icon('menu', '', 18) ?></button>
      <h1 class="topbar-title"><?= e($title) ?></h1>
      <div class="ms-auto d-flex align-items-center gap-2">
        <span class="text-muted small d-none d-md-inline"><?= e($user['name'] ?? '') ?> · <?= e($user['role'] ?? '') ?></span>
        <a class="btn btn-sm btn-outline-brand" href="<?= e(url('/admin/profile')) ?>"><?= icon('user-cog', '', 16) ?> Profile</a>
      </div>
    </header>

    <div class="admin-content">
      <?php if ($flashes): ?>
        <?php foreach ($flashes as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show" role="alert">
          <?= e($f['message']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss"></button>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
      <?= $content ?>
    </div>
  </div>
</div>

<script src="<?= e(asset_versioned('assets/js/bootstrap.bundle.min.js')) ?>" defer></script>
<script src="<?= e(asset_versioned('assets/js/vendor/quill/quill.js')) ?>" defer></script>
<script src="<?= e(asset_versioned('assets/js/admin.js')) ?>" defer></script>
</body>
</html>
