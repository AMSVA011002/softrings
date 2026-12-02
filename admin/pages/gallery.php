<?php
declare(strict_types=1);
/** Gallery. Data: $items */
?>
<div class="row g-4">
  <div class="col-lg-4">
    <div class="admin-card"><div class="card-header">Add / Edit Item</div><div class="card-body">
      <form method="post" action="<?= e(url('/admin/gallery')) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="0">
        <div class="mb-3"><label class="form-label" for="g-image">Image *</label><input id="g-image" type="file" class="form-control" name="image" accept="image/*"></div>
        <div class="mb-3"><label class="form-label" for="g-caption">Caption</label><input id="g-caption" class="form-control" name="caption"></div>
        <div class="row g-2">
          <div class="col-6"><label class="form-label" for="g-cat">Category</label><input id="g-cat" class="form-control" name="category" value="Showrooms"></div>
          <div class="col-6"><label class="form-label" for="g-sort">Sort Order</label><input id="g-sort" type="number" class="form-control" name="sort_order" value="0"></div>
        </div>
        <button class="btn btn-primary w-100 mt-3" type="submit"><?= icon('save', '', 16) ?> Save Item</button>
      </form>
    </div></div>
  </div>
  <div class="col-lg-8">
    <div class="row g-3">
      <?php if (!$items): ?><div class="col-12 text-muted">No gallery items yet.</div><?php endif; ?>
      <?php foreach ($items as $g): ?>
      <div class="col-6 col-md-4">
        <div class="card h-100">
          <img src="<?= e(img_src($g['image'])) ?>" alt="<?= e($g['caption']) ?>" class="card-img-top" style="aspect-ratio:4/3">
          <div class="card-body p-2">
            <div class="small text-truncate"><?= e($g['caption']) ?></div>
            <div class="d-flex justify-content-between align-items-center mt-1">
              <span class="badge bg-secondary"><?= e($g['category']) ?></span>
              <?php $table = 'gallery_items'; $id = (int) $g['id']; $isActive = true; $redirect = '/gallery'; include __DIR__ . '/_actions.php'; ?>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
