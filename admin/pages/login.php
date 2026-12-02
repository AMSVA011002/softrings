<?php
declare(strict_types=1);
/** Admin login page (standalone, no layout). */
$flashes = flashes();
$logoLight = setting('logo_light', 'assets/images/logo-light.svg');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login · <?= e(setting('site_name', 'Softrings Group')) ?></title>
<link rel="icon" type="image/svg+xml" href="<?= e(img_src(setting('favicon', 'assets/images/favicon.svg'))) ?>">
<link rel="stylesheet" href="<?= e(asset_versioned('assets/css/bootstrap.min.css')) ?>">
<?= theme_style_tag() ?>
<link rel="stylesheet" href="<?= e(asset_versioned('assets/css/admin.css')) ?>">
</head>
<body>
<div class="login-wrap">
  <div class="login-card">
    <div class="text-center mb-4">
      <img src="<?= e(img_src($logoLight)) ?>" alt="<?= e(setting('site_name', 'Softrings Group')) ?>">
      <p class="text-muted mt-2 mb-0">Admin Dashboard</p>
    </div>
    <?php foreach ($flashes as $f): ?>
    <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
    <?php endforeach; ?>
    <form method="post" action="<?= e(url('/admin/login')) ?>">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input id="email" type="email" class="form-control" name="email" required autocomplete="username" autofocus>
      </div>
      <div class="mb-4">
        <label class="form-label" for="password">Password</label>
        <input id="password" type="password" class="form-control" name="password" required autocomplete="current-password">
      </div>
      <button class="btn btn-primary w-100" type="submit"><?= icon('log-in', '', 16) ?> Sign In</button>
    </form>
    <p class="text-center mt-3 mb-0"><a href="<?= e(url('/')) ?>">← Back to website</a></p>
  </div>
</div>
</body>
</html>
