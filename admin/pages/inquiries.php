<?php
declare(strict_types=1);
/** Inquiries list. Data: $inquiries, $pager, $status */
$statuses = ['new' => 'New', 'in-progress' => 'In Progress', 'replied' => 'Replied', 'closed' => 'Closed'];
?>
<div class="d-flex flex-wrap gap-2 mb-3">
  <a class="btn btn-sm <?= $status === '' ? 'btn-primary' : 'btn-outline-secondary' ?>" href="<?= e(url('/admin/inquiries')) ?>">All</a>
  <?php foreach ($statuses as $key => $label): ?>
  <a class="btn btn-sm <?= $status === $key ? 'btn-primary' : 'btn-outline-secondary' ?>" href="<?= e(url('/admin/inquiries?status=' . $key)) ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
</div>
<div class="admin-card">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Ref</th><th>Name</th><th>Type</th><th>Status</th><th>When</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
      <?php if (!$inquiries): ?><tr><td colspan="6" class="text-muted">No inquiries.</td></tr><?php endif; ?>
      <?php foreach ($inquiries as $inq): ?>
      <tr>
        <td><a href="<?= e(url('/admin/inquiries/' . (int) $inq['id'])) ?>"><?= e($inq['reference']) ?></a></td>
        <td><?= e($inq['name']) ?><div class="small text-muted"><?= e($inq['email']) ?></div></td>
        <td class="text-muted"><?= e(excerpt((string) $inq['type'], 34)) ?></td>
        <td><span class="badge bg-<?= $inq['status'] === 'new' ? 'danger' : 'secondary' ?>"><?= e($inq['status']) ?></span></td>
        <td class="text-muted"><?= time_ago($inq['created_at']) ?></td>
        <td class="text-end"><a class="btn btn-sm btn-outline-secondary btn-icon" href="<?= e(url('/admin/inquiries/' . (int) $inq['id'])) ?>" title="View"><?= icon('eye', '', 15) ?></a></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="mt-3"><?= $pager ?></div>
