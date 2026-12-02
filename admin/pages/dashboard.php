<?php
declare(strict_types=1);
/** Dashboard. Data: $stats, $recentInquiries, $recentPosts */
?>
<div class="row g-3 mb-4">
  <?php foreach ($stats as $s): ?>
  <div class="col-6 col-md-4 col-xl-2">
    <div class="stat-card">
      <div class="ic"><?= icon($s['icon'], '', 22) ?></div>
      <div><div class="num"><?= (int) $s['value'] ?></div><div class="lbl"><?= e($s['label']) ?></div></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="admin-card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Recent Inquiries</span>
        <a class="btn btn-sm btn-outline-brand" href="<?= e(url('/admin/inquiries')) ?>">View all</a>
      </div>
      <div class="table-responsive">
        <table class="table mb-0">
          <thead><tr><th>Ref</th><th>Name</th><th>Type</th><th>Status</th><th>When</th></tr></thead>
          <tbody>
          <?php if (!$recentInquiries): ?><tr><td colspan="5" class="text-muted">No inquiries yet.</td></tr><?php endif; ?>
          <?php foreach ($recentInquiries as $inq): ?>
          <tr>
            <td><a href="<?= e(url('/admin/inquiries/' . (int) $inq['id'])) ?>"><?= e($inq['reference']) ?></a></td>
            <td><?= e($inq['name']) ?></td>
            <td class="text-muted"><?= e(excerpt((string) $inq['type'], 30)) ?></td>
            <td><span class="badge bg-<?= $inq['status'] === 'new' ? 'danger' : 'secondary' ?>"><?= e($inq['status']) ?></span></td>
            <td class="text-muted"><?= time_ago($inq['created_at']) ?></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="admin-card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Recent Posts</span>
        <a class="btn btn-sm btn-outline-brand" href="<?= e(url('/admin/posts/create')) ?>">+ New Post</a>
      </div>
      <div class="list-group list-group-flush">
        <?php if (!$recentPosts): ?><div class="list-group-item text-muted">No posts yet.</div><?php endif; ?>
        <?php foreach ($recentPosts as $p): ?>
        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?= e(url('/admin/posts/' . (int) $p['id'] . '/edit')) ?>">
          <span><?= e(excerpt($p['title'], 50)) ?></span>
          <span class="badge bg-<?= $p['status'] === 'published' ? 'success' : 'secondary' ?>"><?= e($p['status']) ?></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="admin-card">
      <div class="card-header">Quick Actions</div>
      <div class="card-body d-flex flex-wrap gap-2">
        <a class="btn btn-primary btn-sm" href="<?= e(url('/admin/posts/create')) ?>"><?= icon('plus', '', 14) ?> New Post</a>
        <a class="btn btn-outline-brand btn-sm" href="<?= e(url('/admin/settings?tab=theme')) ?>"><?= icon('palette', '', 14) ?> Change Theme</a>
        <a class="btn btn-outline-brand btn-sm" href="<?= e(url('/admin/settings?tab=branding')) ?>"><?= icon('image', '', 14) ?> Update Logos</a>
        <a class="btn btn-outline-brand btn-sm" href="<?= e(url('/admin/branches')) ?>"><?= icon('map-pin', '', 14) ?> Manage Branches</a>
        <a class="btn btn-outline-brand btn-sm" href="<?= e(url('/admin/media')) ?>"><?= icon('folder-open', '', 14) ?> Media Library</a>
      </div>
    </div>
  </div>
</div>
