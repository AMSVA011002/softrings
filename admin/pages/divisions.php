<?php
declare(strict_types=1);
/** Divisions. Data: $divisions (each with 'items') */
$icons = ['signal', 'smartphone', 'credit-card', 'wrench', 'layers', 'shield-check', 'truck', 'users', 'zap', 'star'];
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="admin-card"><div class="card-header">Add / Edit Division</div><div class="card-body">
      <form method="post" action="<?= e(url('/admin/divisions')) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="0">
        <div class="row g-2">
          <div class="col-4"><label class="form-label" for="d-code">Code</label><input id="d-code" class="form-control" name="code" placeholder="DIV-05"></div>
          <div class="col-8"><label class="form-label" for="d-title">Title *</label><input id="d-title" class="form-control" name="title" required></div>
        </div>
        <div class="mb-3 mt-2"><label class="form-label" for="d-subtitle">Subtitle</label><textarea id="d-subtitle" class="form-control" name="subtitle" rows="2"></textarea></div>
        <div class="row g-2">
          <div class="col-6"><label class="form-label" for="d-metrics">Metrics Badge</label><input id="d-metrics" class="form-control" name="metrics"></div>
          <div class="col-6"><label class="form-label" for="d-icon">Icon</label>
            <select id="d-icon" class="form-select" name="icon"><?php foreach ($icons as $ic): ?><option value="<?= e($ic) ?>"><?= e($ic) ?></option><?php endforeach; ?></select>
          </div>
        </div>
        <div class="mb-3 mt-2"><label class="form-label" for="d-image">Image</label><input id="d-image" type="file" class="form-control" name="image" accept="image/*"></div>
        <div class="mb-3">
          <label class="form-label">Service Items (one per line)</label>
          <div id="items-wrap">
            <input class="form-control mb-2" name="items[]" placeholder="Service item…">
            <input class="form-control mb-2" name="items[]" placeholder="Service item…">
            <input class="form-control mb-2" name="items[]" placeholder="Service item…">
          </div>
          <button class="btn btn-sm btn-outline-secondary" type="button" onclick="addItem()"><?= icon('plus', '', 14) ?> Add item</button>
        </div>
        <div class="row g-2">
          <div class="col-6"><label class="form-label" for="d-sort">Sort Order</label><input id="d-sort" type="number" class="form-control" name="sort_order" value="0"></div>
          <div class="col-6 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" id="d-active" name="is_active" value="1" checked><label class="form-check-label" for="d-active">Active</label></div></div>
        </div>
        <button class="btn btn-primary w-100 mt-3" type="submit"><?= icon('save', '', 16) ?> Save Division</button>
      </form>
    </div></div>
  </div>
  <div class="col-lg-7">
    <div class="admin-card"><div class="card-header">Existing Divisions</div>
      <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>Code</th><th>Title</th><th>Items</th><th>Active</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php if (!$divisions): ?><tr><td colspan="5" class="text-muted">No divisions yet.</td></tr><?php endif; ?>
        <?php foreach ($divisions as $d): ?>
        <tr>
          <td><?= e($d['code']) ?></td>
          <td><?= e($d['title']) ?></td>
          <td><?= count($d['items']) ?></td>
          <td><?= !empty($d['is_active']) ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' ?></td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-secondary btn-icon" type="button" title="Edit" onclick="editDivision(<?= (int) $d['id'] ?>)"><?= icon('pencil', '', 15) ?></button>
            <?php $table = 'divisions'; $id = (int) $d['id']; $isActive = !empty($d['is_active']); $redirect = '/divisions'; include __DIR__ . '/_actions.php'; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
<script>
var divisionData = <?= json_encode($divisions, JSON_UNESCAPED_SLASHES) ?>;
function addItem(val) {
  var wrap = document.getElementById('items-wrap');
  var input = document.createElement('input');
  input.className = 'form-control mb-2'; input.name = 'items[]'; input.placeholder = 'Service item…';
  if (val) input.value = val;
  wrap.appendChild(input);
}
function editDivision(id) {
  var d = divisionData.find(function (x) { return x.id == id; });
  if (!d) return;
  document.querySelector('[name="id"]').value = d.id;
  document.getElementById('d-code').value = d.code || '';
  document.getElementById('d-title').value = d.title || '';
  document.getElementById('d-subtitle').value = d.subtitle || '';
  document.getElementById('d-metrics').value = d.metrics || '';
  document.getElementById('d-icon').value = d.icon || 'layers';
  document.getElementById('d-sort').value = d.sort_order || 0;
  document.getElementById('d-active').checked = d.is_active == 1;
  var wrap = document.getElementById('items-wrap');
  wrap.innerHTML = '';
  (d.items || []).forEach(function (it) { addItem(it.item_text); });
  if (!(d.items || []).length) { addItem(); addItem(); }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
