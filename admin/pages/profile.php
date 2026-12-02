<?php
declare(strict_types=1);
/** Admin profile. Data: $me */
?>
<div class="row g-4">
  <div class="col-lg-6">
    <div class="admin-card"><div class="card-header">Profile</div><div class="card-body">
      <form method="post" action="<?= e(url('/admin/profile')) ?>">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="p-name">Name</label><input id="p-name" class="form-control" name="name" value="<?= e($me['name']) ?>"></div>
        <div class="mb-3"><label class="form-label" for="p-email">Email</label><input id="p-email" class="form-control" value="<?= e($me['email']) ?>" disabled></div>
        <div class="mb-3"><label class="form-label" for="p-role">Role</label><input id="p-role" class="form-control" value="<?= e($me['role']) ?>" disabled></div>
        <button class="btn btn-primary" type="submit"><?= icon('save', '', 16) ?> Save</button>
      </form>
    </div></div>
  </div>
  <div class="col-lg-6">
    <div class="admin-card"><div class="card-header">Change Password</div><div class="card-body">
      <form method="post" action="<?= e(url('/admin/profile')) ?>">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="p-pass">New Password (min 8 characters)</label><input id="p-pass" type="password" class="form-control" name="password" autocomplete="new-password"></div>
        <button class="btn btn-accent" type="submit"><?= icon('key-round', '', 16) ?> Change Password</button>
      </form>
      <p class="text-muted small mt-3 mb-0">Last login: <?= $me['last_login_at'] ? fmt_date($me['last_login_at'], 'd F Y, g:i A') : '—' ?></p>
    </div></div>
  </div>
</div>
