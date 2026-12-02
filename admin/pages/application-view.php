<?php
declare(strict_types=1);
/** Application detail. Data: $application, $career */
?>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="admin-card"><div class="card-header d-flex justify-content-between align-items-center">
      <span><?= e($application['reference']) ?></span>
      <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('/admin/applications')) ?>">← Back</a>
    </div><div class="card-body">
      <dl class="row mb-0">
        <dt class="col-sm-4">Applicant</dt><dd class="col-sm-8"><?= e($application['name']) ?></dd>
        <dt class="col-sm-4">Email</dt><dd class="col-sm-8"><a href="mailto:<?= e($application['email']) ?>"><?= e($application['email']) ?></a></dd>
        <dt class="col-sm-4">Phone</dt><dd class="col-sm-8"><?= e($application['phone'] ?: '—') ?></dd>
        <dt class="col-sm-4">Position</dt><dd class="col-sm-8"><?= e($career['title'] ?? '—') ?></dd>
        <dt class="col-sm-4">Submitted</dt><dd class="col-sm-8"><?= fmt_date($application['created_at'], 'd F Y, g:i A') ?></dd>
        <dt class="col-sm-4">Cover Note</dt><dd class="col-sm-8"><?= nl2br(e($application['message'] ?: '—')) ?></dd>
        <?php if (!empty($application['cv_path'])): ?>
        <dt class="col-sm-4">CV</dt><dd class="col-sm-8"><a class="btn btn-sm btn-outline-brand" href="<?= e(img_src($application['cv_path'])) ?>" target="_blank" rel="noopener"><?= icon('download', '', 14) ?> Download CV</a></dd>
        <?php endif; ?>
      </dl>
    </div></div>
  </div>
  <div class="col-lg-5">
    <div class="admin-card"><div class="card-header">Update Status</div><div class="card-body">
      <form method="post" action="<?= e(url('/admin/applications/' . (int) $application['id'])) ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label" for="status">Status</label>
          <select id="status" class="form-select" name="status">
            <?php foreach (['new' => 'New', 'reviewed' => 'Reviewed', 'shortlisted' => 'Shortlisted', 'rejected' => 'Rejected'] as $k => $l): ?>
            <option value="<?= e($k) ?>"<?= $application['status'] === $k ? ' selected' : '' ?>><?= e($l) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <button class="btn btn-primary w-100" type="submit"><?= icon('save', '', 16) ?> Save</button>
        <a class="btn btn-outline-danger w-100 mt-2" href="mailto:<?= e($application['email']) ?>?subject=Your Application <?= e($application['reference']) ?>"><?= icon('mail', '', 16) ?> Email Applicant</a>
      </form>
    </div></div>
  </div>
</div>
