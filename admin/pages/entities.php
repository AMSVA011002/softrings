<?php
declare(strict_types=1);
/** Group entities. Data: $entities */
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="admin-card"><div class="card-header">Add / Edit Entity</div><div class="card-body">
      <form method="post" action="<?= e(url('/admin/entities')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="0">
        <div class="mb-3"><label class="form-label" for="e-name">Company Name *</label><input id="e-name" class="form-control" name="name" required></div>
        <div class="mb-3"><label class="form-label" for="e-commenced">Commenced</label><input id="e-commenced" class="form-control" name="commenced" placeholder="11 September 2009"></div>
        <div class="mb-3"><label class="form-label" for="e-role">Role / Focus</label><input id="e-role" class="form-control" name="role"></div>
        <div class="mb-3"><label class="form-label" for="e-hq">Head Office</label><input id="e-hq" class="form-control" name="hq"></div>
        <div class="mb-3"><label class="form-label" for="e-summary">Summary</label><textarea id="e-summary" class="form-control" name="summary" rows="3"></textarea></div>
        <div class="row g-2">
          <div class="col-6"><label class="form-label" for="e-sort">Sort Order</label><input id="e-sort" type="number" class="form-control" name="sort_order" value="0"></div>
          <div class="col-6 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" id="e-hl" name="is_highlight" value="1"><label class="form-check-label" for="e-hl">Highlight (flagship)</label></div></div>
        </div>
        <button class="btn btn-primary w-100 mt-3" type="submit"><?= icon('save', '', 16) ?> Save Entity</button>
      </form>
    </div></div>
  </div>
  <div class="col-lg-7">
    <div class="admin-card"><div class="card-header">Existing Entities</div>
      <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>Name</th><th>Commenced</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php if (!$entities): ?><tr><td colspan="3" class="text-muted">No entities yet.</td></tr><?php endif; ?>
        <?php foreach ($entities as $e): ?>
        <tr>
          <td><?= e($e['name']) ?><?php if (!empty($e['is_highlight'])): ?> <span class="badge bg-warning text-dark">Flagship</span><?php endif; ?></td>
          <td><?= e($e['commenced']) ?></td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-secondary btn-icon" type="button" title="Edit" onclick="editEntity(<?= (int) $e['id'] ?>)"><?= icon('pencil', '', 15) ?></button>
            <?php $table = 'entities'; $id = (int) $e['id']; $isActive = true; $redirect = '/entities'; include __DIR__ . '/_actions.php'; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
<script>
var entityData = <?= json_encode($entities, JSON_UNESCAPED_SLASHES) ?>;
function editEntity(id) {
  var e = entityData.find(function (x) { return x.id == id; });
  if (!e) return;
  document.querySelector('[name="id"]').value = e.id;
  document.getElementById('e-name').value = e.name || '';
  document.getElementById('e-commenced').value = e.commenced || '';
  document.getElementById('e-role').value = e.role || '';
  document.getElementById('e-hq').value = e.hq || '';
  document.getElementById('e-summary').value = e.summary || '';
  document.getElementById('e-sort').value = e.sort_order || 0;
  document.getElementById('e-hl').checked = e.is_highlight == 1;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
