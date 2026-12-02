<?php
declare(strict_types=1);
/** Hero slides. Data: $slides */
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="admin-card"><div class="card-header">Add / Edit Slide</div><div class="card-body">
      <form method="post" action="<?= e(url('/admin/slides')) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="0">
        <div class="mb-3"><label class="form-label" for="s-eyebrow">Eyebrow</label><input id="s-eyebrow" class="form-control" name="eyebrow"></div>
        <div class="mb-3"><label class="form-label" for="s-title">Title *</label><input id="s-title" class="form-control" name="title" required></div>
        <div class="mb-3"><label class="form-label" for="s-subtitle">Subtitle</label><textarea id="s-subtitle" class="form-control" name="subtitle" rows="3"></textarea></div>
        <div class="mb-3"><label class="form-label" for="s-image">Background Image</label><input id="s-image" type="file" class="form-control" name="image" accept="image/*"></div>
        <div class="row g-2">
          <div class="col-6"><label class="form-label" for="s-pl">Primary Button</label><input id="s-pl" class="form-control" name="primary_label"></div>
          <div class="col-6"><label class="form-label" for="s-pu">Primary URL</label><input id="s-pu" class="form-control" name="primary_url" placeholder="/about"></div>
          <div class="col-6"><label class="form-label" for="s-sl">Secondary Button</label><input id="s-sl" class="form-control" name="secondary_label"></div>
          <div class="col-6"><label class="form-label" for="s-su">Secondary URL</label><input id="s-su" class="form-control" name="secondary_url" placeholder="/branches"></div>
        </div>
        <div class="row g-2 mt-1">
          <div class="col-6"><label class="form-label" for="s-sort">Sort Order</label><input id="s-sort" type="number" class="form-control" name="sort_order" value="0"></div>
          <div class="col-6 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" id="s-active" name="is_active" value="1" checked><label class="form-check-label" for="s-active">Active</label></div></div>
        </div>
        <button class="btn btn-primary w-100 mt-3" type="submit"><?= icon('plus', '', 16) ?> Save Slide</button>
      </form>
    </div></div>
  </div>
  <div class="col-lg-7">
    <div class="admin-card"><div class="card-header">Existing Slides</div>
      <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th></th><th>Title</th><th>Order</th><th>Active</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php if (!$slides): ?><tr><td colspan="5" class="text-muted">No slides yet.</td></tr><?php endif; ?>
        <?php foreach ($slides as $s): ?>
        <tr>
          <td><?php if (!empty($s['image'])): ?><img class="table-thumb" src="<?= e(img_src($s['image'])) ?>" alt=""><?php endif; ?></td>
          <td><?= e($s['title']) ?></td>
          <td><?= (int) $s['sort_order'] ?></td>
          <td><?= !empty($s['is_active']) ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' ?></td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-secondary btn-icon" type="button" title="Edit" onclick="editSlide(<?= (int) $s['id'] ?>)"><?= icon('pencil', '', 15) ?></button>
            <?php $table = 'hero_slides'; $id = (int) $s['id']; $isActive = !empty($s['is_active']); $redirect = '/slides'; include __DIR__ . '/_actions.php'; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
<script>
var slideData = <?= json_encode($slides, JSON_UNESCAPED_SLASHES) ?>;
function editSlide(id) {
  var s = slideData.find(function (x) { return x.id == id; });
  if (!s) return;
  document.querySelector('[name="id"]').value = s.id;
  document.getElementById('s-eyebrow').value = s.eyebrow || '';
  document.getElementById('s-title').value = s.title || '';
  document.getElementById('s-subtitle').value = s.subtitle || '';
  document.getElementById('s-pl').value = s.primary_label || '';
  document.getElementById('s-pu').value = s.primary_url || '';
  document.getElementById('s-sl').value = s.secondary_label || '';
  document.getElementById('s-su').value = s.secondary_url || '';
  document.getElementById('s-sort').value = s.sort_order || 0;
  document.getElementById('s-active').checked = s.is_active == 1;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
