<?php
declare(strict_types=1);
/** Careers. Data: $careers */
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="admin-card"><div class="card-header">Add / Edit Opening</div><div class="card-body">
      <form method="post" action="<?= e(url('/admin/careers')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="0">
        <div class="row g-2">
          <div class="col-4"><label class="form-label" for="c-code">Code</label><input id="c-code" class="form-control" name="code" placeholder="SFT-HR-07"></div>
          <div class="col-8"><label class="form-label" for="c-title">Job Title *</label><input id="c-title" class="form-control" name="title" required></div>
        </div>
        <div class="row g-2 mt-1">
          <div class="col-6"><label class="form-label" for="c-loc">Locations</label><input id="c-loc" class="form-control" name="locations"></div>
          <div class="col-6"><label class="form-label" for="c-type">Type</label><input id="c-type" class="form-control" name="type" placeholder="Full-Time · On-Site"></div>
        </div>
        <div class="mb-3 mt-2"><label class="form-label" for="c-dept">Department</label><input id="c-dept" class="form-control" name="department"></div>
        <div class="mb-3"><label class="form-label" for="c-summary">Summary</label><textarea id="c-summary" class="form-control" name="summary" rows="3"></textarea></div>
        <div class="row g-2">
          <div class="col-6"><label class="form-label" for="c-sort">Sort Order</label><input id="c-sort" type="number" class="form-control" name="sort_order" value="0"></div>
          <div class="col-6 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" id="c-active" name="is_active" value="1" checked><label class="form-check-label" for="c-active">Active</label></div></div>
        </div>
        <button class="btn btn-primary w-100 mt-3" type="submit"><?= icon('save', '', 16) ?> Save Opening</button>
      </form>
    </div></div>
  </div>
  <div class="col-lg-7">
    <div class="admin-card"><div class="card-header">Existing Openings</div>
      <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>Code</th><th>Title</th><th>Active</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php if (!$careers): ?><tr><td colspan="4" class="text-muted">No openings yet.</td></tr><?php endif; ?>
        <?php foreach ($careers as $c): ?>
        <tr>
          <td><?= e($c['code']) ?></td>
          <td><?= e($c['title']) ?></td>
          <td><?= !empty($c['is_active']) ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' ?></td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-secondary btn-icon" type="button" title="Edit" onclick="editCareer(<?= (int) $c['id'] ?>)"><?= icon('pencil', '', 15) ?></button>
            <?php $table = 'careers'; $id = (int) $c['id']; $isActive = !empty($c['is_active']); $redirect = '/careers'; include __DIR__ . '/_actions.php'; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
<script>
var careerData = <?= json_encode($careers, JSON_UNESCAPED_SLASHES) ?>;
function editCareer(id) {
  var c = careerData.find(function (x) { return x.id == id; });
  if (!c) return;
  document.querySelector('[name="id"]').value = c.id;
  document.getElementById('c-code').value = c.code || '';
  document.getElementById('c-title').value = c.title || '';
  document.getElementById('c-loc').value = c.locations || '';
  document.getElementById('c-type').value = c.type || '';
  document.getElementById('c-dept').value = c.department || '';
  document.getElementById('c-summary').value = c.summary || '';
  document.getElementById('c-sort').value = c.sort_order || 0;
  document.getElementById('c-active').checked = c.is_active == 1;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
