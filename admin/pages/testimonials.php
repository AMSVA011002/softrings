<?php
declare(strict_types=1);
/** Testimonials. Data: $testimonials */
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="admin-card"><div class="card-header">Add / Edit Testimonial</div><div class="card-body">
      <form method="post" action="<?= e(url('/admin/testimonials')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="0">
        <div class="mb-3"><label class="form-label" for="tm-name">Name *</label><input id="tm-name" class="form-control" name="name" required></div>
        <div class="mb-3"><label class="form-label" for="tm-role">Role</label><input id="tm-role" class="form-control" name="role"></div>
        <div class="mb-3"><label class="form-label" for="tm-quote">Quote *</label><textarea id="tm-quote" class="form-control" name="quote" rows="4" required></textarea></div>
        <div class="row g-2">
          <div class="col-4"><label class="form-label" for="tm-rating">Rating</label><input id="tm-rating" type="number" min="1" max="5" class="form-control" name="rating" value="5"></div>
          <div class="col-4"><label class="form-label" for="tm-sort">Sort Order</label><input id="tm-sort" type="number" class="form-control" name="sort_order" value="0"></div>
          <div class="col-4 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" id="tm-active" name="is_active" value="1" checked><label class="form-check-label" for="tm-active">Active</label></div></div>
        </div>
        <button class="btn btn-primary w-100 mt-3" type="submit"><?= icon('save', '', 16) ?> Save Testimonial</button>
      </form>
    </div></div>
  </div>
  <div class="col-lg-7">
    <div class="admin-card"><div class="card-header">Existing Testimonials</div>
      <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>Name</th><th>Quote</th><th>Active</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php if (!$testimonials): ?><tr><td colspan="4" class="text-muted">No testimonials yet.</td></tr><?php endif; ?>
        <?php foreach ($testimonials as $t): ?>
        <tr>
          <td><?= e($t['name']) ?></td>
          <td class="text-muted"><?= e(excerpt($t['quote'], 60)) ?></td>
          <td><?= !empty($t['is_active']) ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' ?></td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-secondary btn-icon" type="button" title="Edit" onclick="editTestimonial(<?= (int) $t['id'] ?>)"><?= icon('pencil', '', 15) ?></button>
            <?php $table = 'testimonials'; $id = (int) $t['id']; $isActive = !empty($t['is_active']); $redirect = '/testimonials'; include __DIR__ . '/_actions.php'; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
<script>
var testimonialData = <?= json_encode($testimonials, JSON_UNESCAPED_SLASHES) ?>;
function editTestimonial(id) {
  var t = testimonialData.find(function (x) { return x.id == id; });
  if (!t) return;
  document.querySelector('[name="id"]').value = t.id;
  document.getElementById('tm-name').value = t.name || '';
  document.getElementById('tm-role').value = t.role || '';
  document.getElementById('tm-quote').value = t.quote || '';
  document.getElementById('tm-rating').value = t.rating || 5;
  document.getElementById('tm-sort').value = t.sort_order || 0;
  document.getElementById('tm-active').checked = t.is_active == 1;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
