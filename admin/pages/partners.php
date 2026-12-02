<?php
declare(strict_types=1);
/** Partners. Data: $partners */
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="admin-card"><div class="card-header">Add / Edit Partner</div><div class="card-body">
      <form method="post" action="<?= e(url('/admin/partners')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="0">
        <div class="mb-3"><label class="form-label" for="p-name">Name *</label><input id="p-name" class="form-control" name="name" required></div>
        <div class="mb-3"><label class="form-label" for="p-note">Note</label><input id="p-note" class="form-control" name="note"></div>
        <div class="row g-2">
          <div class="col-6"><label class="form-label" for="p-icon">Icon</label><input id="p-icon" class="form-control" name="icon" value="badge-check"></div>
          <div class="col-6"><label class="form-label" for="p-sort">Sort Order</label><input id="p-sort" type="number" class="form-control" name="sort_order" value="0"></div>
        </div>
        <button class="btn btn-primary w-100 mt-3" type="submit"><?= icon('save', '', 16) ?> Save Partner</button>
      </form>
    </div></div>
  </div>
  <div class="col-lg-7">
    <div class="admin-card"><div class="card-header">Existing Partners</div>
      <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>Name</th><th>Note</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php if (!$partners): ?><tr><td colspan="3" class="text-muted">No partners yet.</td></tr><?php endif; ?>
        <?php foreach ($partners as $p): ?>
        <tr>
          <td><?= icon($p['icon'], '', 16) ?> <?= e($p['name']) ?></td>
          <td class="text-muted"><?= e($p['note']) ?></td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-secondary btn-icon" type="button" title="Edit" onclick="editPartner(<?= (int) $p['id'] ?>)"><?= icon('pencil', '', 15) ?></button>
            <?php $table = 'partners'; $id = (int) $p['id']; $isActive = true; $redirect = '/partners'; include __DIR__ . '/_actions.php'; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
<script>
var partnerData = <?= json_encode($partners, JSON_UNESCAPED_SLASHES) ?>;
function editPartner(id) {
  var p = partnerData.find(function (x) { return x.id == id; });
  if (!p) return;
  document.querySelector('[name="id"]').value = p.id;
  document.getElementById('p-name').value = p.name || '';
  document.getElementById('p-note').value = p.note || '';
  document.getElementById('p-icon').value = p.icon || 'badge-check';
  document.getElementById('p-sort').value = p.sort_order || 0;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
