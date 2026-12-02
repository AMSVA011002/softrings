<?php
declare(strict_types=1);
/** FAQs. Data: $faqs */
?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="admin-card"><div class="card-header">Add / Edit FAQ</div><div class="card-body">
      <form method="post" action="<?= e(url('/admin/faqs')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="0">
        <div class="mb-3"><label class="form-label" for="f-q">Question *</label><input id="f-q" class="form-control" name="question" required></div>
        <div class="mb-3"><label class="form-label" for="f-a">Answer</label><textarea id="f-a" class="form-control" name="answer" rows="4"></textarea></div>
        <div class="row g-2">
          <div class="col-6"><label class="form-label" for="f-sort">Sort Order</label><input id="f-sort" type="number" class="form-control" name="sort_order" value="0"></div>
          <div class="col-6 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" id="f-active" name="is_active" value="1" checked><label class="form-check-label" for="f-active">Active</label></div></div>
        </div>
        <button class="btn btn-primary w-100 mt-3" type="submit"><?= icon('save', '', 16) ?> Save FAQ</button>
      </form>
    </div></div>
  </div>
  <div class="col-lg-7">
    <div class="admin-card"><div class="card-header">Existing FAQs</div>
      <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>Question</th><th>Active</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        <?php if (!$faqs): ?><tr><td colspan="3" class="text-muted">No FAQs yet.</td></tr><?php endif; ?>
        <?php foreach ($faqs as $f): ?>
        <tr>
          <td><?= e(excerpt($f['question'], 60)) ?></td>
          <td><?= !empty($f['is_active']) ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' ?></td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-secondary btn-icon" type="button" title="Edit" onclick="editFaq(<?= (int) $f['id'] ?>)"><?= icon('pencil', '', 15) ?></button>
            <?php $table = 'faqs'; $id = (int) $f['id']; $isActive = !empty($f['is_active']); $redirect = '/faqs'; include __DIR__ . '/_actions.php'; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
<script>
var faqData = <?= json_encode($faqs, JSON_UNESCAPED_SLASHES) ?>;
function editFaq(id) {
  var f = faqData.find(function (x) { return x.id == id; });
  if (!f) return;
  document.querySelector('[name="id"]').value = f.id;
  document.getElementById('f-q').value = f.question || '';
  document.getElementById('f-a').value = f.answer || '';
  document.getElementById('f-sort').value = f.sort_order || 0;
  document.getElementById('f-active').checked = f.is_active == 1;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
