<?php
declare(strict_types=1);
/** Posts list. Data: $posts, $pager */
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <span class="text-muted"><?= count($posts) ?> shown</span>
  <a class="btn btn-primary btn-sm" href="<?= e(url('/admin/posts/create')) ?>"><?= icon('plus', '', 14) ?> New Post</a>
</div>
<div class="admin-card">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th></th><th>Title</th><th>Category</th><th>Status</th><th>Views</th><th>Updated</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
      <?php if (!$posts): ?><tr><td colspan="7" class="text-muted">No posts yet.</td></tr><?php endif; ?>
      <?php foreach ($posts as $p): ?>
      <tr>
        <td><?php if (!empty($p['image'])): ?><img class="table-thumb" src="<?= e(img_src($p['image'])) ?>" alt=""><?php endif; ?></td>
        <td><a href="<?= e(url('/admin/posts/' . (int) $p['id'] . '/edit')) ?>"><?= e($p['title']) ?></a><?php if (!empty($p['is_featured'])): ?> <span class="badge bg-warning text-dark">Featured</span><?php endif; ?></td>
        <td><?= e($p['category']) ?></td>
        <td><span class="badge bg-<?= $p['status'] === 'published' ? 'success' : 'secondary' ?>"><?= e($p['status']) ?></span></td>
        <td><?= number_format((int) $p['views']) ?></td>
        <td class="text-muted"><?= time_ago($p['updated_at']) ?></td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-secondary btn-icon" href="<?= e(url('/admin/posts/' . (int) $p['id'] . '/edit')) ?>" title="Edit"><?= icon('pencil', '', 15) ?></a>
          <?php $table = 'posts'; $id = (int) $p['id']; $isActive = $p['status'] === 'published'; $redirect = '/posts'; include __DIR__ . '/_actions.php'; ?>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="mt-3"><?= $pager ?></div>
