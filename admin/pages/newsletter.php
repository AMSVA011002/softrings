<?php
declare(strict_types=1);
/** Newsletter subscribers. Data: $subscribers, $pager */
?>
<div class="admin-card">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Email</th><th>Subscribed</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
      <?php if (!$subscribers): ?><tr><td colspan="3" class="text-muted">No subscribers yet.</td></tr><?php endif; ?>
      <?php foreach ($subscribers as $s): ?>
      <tr>
        <td><a href="mailto:<?= e($s['email']) ?>"><?= e($s['email']) ?></a></td>
        <td class="text-muted"><?= fmt_date($s['created_at']) ?></td>
        <td class="text-end">
          <form method="post" action="<?= e(url('/admin/newsletter')) ?>" class="d-inline" data-confirm="Remove this subscriber?">
            <?= csrf_field() ?>
            <input type="hidden" name="delete_id" value="<?= (int) $s['id'] ?>">
            <button class="btn btn-sm btn-outline-danger btn-icon" type="submit" title="Remove"><?= icon('trash-2', '', 15) ?></button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="mt-3"><?= $pager ?></div>
