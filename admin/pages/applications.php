<?php
declare(strict_types=1);
/** Applications list. Data: $applications, $pager, $status */
$statuses = ['new' => 'New', 'reviewed' => 'Reviewed', 'shortlisted' => 'Shortlisted', 'rejected' => 'Rejected'];
?>
<div class="d-flex flex-wrap gap-2 mb-3">
  <a class="btn btn-sm <?= $status === '' ? 'btn-primary' : 'btn-outline-secondary' ?>" href="<?= e(url('/admin/applications')) ?>">All</a>
  <?php foreach ($statuses as $key => $label): ?>
  <a class="btn btn-sm <?= $status === $key ? 'btn-primary' : 'btn-outline-secondary' ?>" href="<?= e(url('/admin/applications?status=' . $key)) ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
</div>
<div class="admin-card">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Ref</th><th>Applicant</th><th>Position</th><th>Status</th><th>When</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
      <?php if (!$applications): ?><tr><td colspan="6" class="text-muted">No applications.</td></tr><?php endif; ?>
      <?php foreach ($applications as $app): $career = $app['career_id'] ? db_query('SELECT title FROM careers WHERE id = :id LIMIT 1', [':id' => (int) $app['career_id']])->fetch() : null; ?>
      <tr>
        <td><a href="<?= e(url('/admin/applications/' . (int) $app['id'])) ?>"><?= e($app['reference']) ?></a></td>
        <td><?= e($app['name']) ?><div class="small text-muted"><?= e($app['email']) ?></div></td>
        <td class="text-muted"><?= e($career['title'] ?? '—') ?></td>
        <td><span class="badge bg-<?= $app['status'] === 'new' ? 'danger' : 'secondary' ?>"><?= e($app['status']) ?></span></td>
        <td class="text-muted"><?= time_ago($app['created_at']) ?></td>
        <td class="text-end"><a class="btn btn-sm btn-outline-secondary btn-icon" href="<?= e(url('/admin/applications/' . (int) $app['id'])) ?>" title="View"><?= icon('eye', '', 15) ?></a></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="mt-3"><?= $pager ?></div>
