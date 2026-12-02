<?php
declare(strict_types=1);
/** Media library. Data: $files */
?>
<p class="text-muted">All files uploaded through the dashboard (logos, post images, slides, CVs). Deleting a file removes it from the server.</p>
<?php if (!$files): ?>
<p class="text-muted">No uploaded files yet. Upload images from the Posts, Slides, Team or Settings pages.</p>
<?php else: ?>
<div class="row g-3 media-grid">
  <?php foreach ($files as $f): $isImage = (bool) preg_match('/\.(jpe?g|png|webp|gif|svg)$/i', $f['path']); ?>
  <div class="col-6 col-md-4 col-lg-3">
    <div class="card h-100">
      <?php if ($isImage): ?><img src="<?= e(img_src($f['path'])) ?>" alt="<?= e(basename($f['path'])) ?>"><?php else: ?><div class="d-grid place-items-center" style="height:8rem;background:var(--bg-alt);color:var(--brand)"><?= icon('file-text', '', 36) ?></div><?php endif; ?>
      <div class="card-body p-2">
        <div class="small text-truncate" title="<?= e($f['path']) ?>"><?= e(basename($f['path'])) ?></div>
        <div class="small text-muted"><?= round($f['size'] / 1024, 1) ?> KB · <?= date('d M Y', $f['mtime']) ?></div>
        <form method="post" action="<?= e(url('/admin/media')) ?>" class="mt-1" data-confirm="Delete this file?">
          <?= csrf_field() ?>
          <input type="hidden" name="path" value="<?= e($f['path']) ?>">
          <button class="btn btn-sm btn-outline-danger w-100" type="submit"><?= icon('trash-2', '', 13) ?> Delete</button>
        </form>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
