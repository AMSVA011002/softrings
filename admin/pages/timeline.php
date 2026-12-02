<?php
declare(strict_types=1);
/** Timeline. Data: $events */
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="admin-card"><div class="card-header">Add / Edit Milestone</div><div class="card-body">
      <form method="post" action="<?= e(url('/admin/timeline')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="0">
        <div class="mb-3"><label class="form-label" for="tl-year">Year</label><input id="tl-year" class="form-control" name="year" placeholder="2000"></div>
        <div class="mb-3"><label class="form-label" for="tl-title">Title *</label><input id="tl-title" class="form-control" name="title" required></div>
        <div class="mb-3"><label class="form-label" for="tl-detail">Detail</label><textarea id="tl-detail" class="form-control" name="detail" rows="3"></textarea></div>
        <div class="mb-3"><label class="form-label" for="tl-sort">Sort Order</label><input id="tl-sort" type="number" class="form-control" name="sort_order" value="0"></div>
        <button class="btn btn-primary w-100" type="submit"><?= icon('save', '', 16) ?> Save Milestone</button>
      </form>
    </div></div>
  </div>
  <div class="col-lg-7">
    <div class="admin-card"><div class="card-header">Existing Milestones</div>
      <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>Year</th><th>Title</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php if (!$events): ?><tr><td colspan="3" class="text-muted">No milestones yet.</td></tr><?php endif; ?>
        <?php foreach ($events as $ev): ?>
        <tr>
          <td><?= e($ev['year']) ?></td>
          <td><?= e($ev['title']) ?></td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-secondary btn-icon" type="button" title="Edit" onclick="editEvent(<?= (int) $ev['id'] ?>)"><?= icon('pencil', '', 15) ?></button>
            <?php $table = 'timeline_events'; $id = (int) $ev['id']; $isActive = true; $redirect = '/timeline'; include __DIR__ . '/_actions.php'; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
<script>
var eventData = <?= json_encode($events, JSON_UNESCAPED_SLASHES) ?>;
function editEvent(id) {
  var e = eventData.find(function (x) { return x.id == id; });
  if (!e) return;
  document.querySelector('[name="id"]').value = e.id;
  document.getElementById('tl-year').value = e.year || '';
  document.getElementById('tl-title').value = e.title || '';
  document.getElementById('tl-detail').value = e.detail || '';
  document.getElementById('tl-sort').value = e.sort_order || 0;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
