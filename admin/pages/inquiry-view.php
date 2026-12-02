<?php
declare(strict_types=1);
/** Inquiry detail. Data: $inquiry */
?>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="admin-card"><div class="card-header d-flex justify-content-between align-items-center">
      <span><?= e($inquiry['reference']) ?></span>
      <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('/admin/inquiries')) ?>">← Back</a>
    </div><div class="card-body">
      <dl class="row mb-0">
        <dt class="col-sm-4">Name</dt><dd class="col-sm-8"><?= e($inquiry['name']) ?></dd>
        <dt class="col-sm-4">Email</dt><dd class="col-sm-8"><a href="mailto:<?= e($inquiry['email']) ?>"><?= e($inquiry['email']) ?></a></dd>
        <dt class="col-sm-4">Phone</dt><dd class="col-sm-8"><?= e($inquiry['phone'] ?: '—') ?></dd>
        <dt class="col-sm-4">Type</dt><dd class="col-sm-8"><?= e($inquiry['type']) ?></dd>
        <dt class="col-sm-4">Branch</dt><dd class="col-sm-8"><?= e($inquiry['branch'] ?: '—') ?></dd>
        <dt class="col-sm-4">Subject</dt><dd class="col-sm-8"><?= e($inquiry['subject'] ?: '—') ?></dd>
        <dt class="col-sm-4">Submitted</dt><dd class="col-sm-8"><?= fmt_date($inquiry['created_at'], 'd F Y, g:i A') ?></dd>
        <dt class="col-sm-4">Message</dt><dd class="col-sm-8"><?= nl2br(e($inquiry['message'])) ?></dd>
      </dl>
    </div></div>
  </div>
  <div class="col-lg-5">
    <div class="admin-card"><div class="card-header">Update Status</div><div class="card-body">
      <form method="post" action="<?= e(url('/admin/inquiries/' . (int) $inquiry['id'])) ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label" for="status">Status</label>
          <select id="status" class="form-select" name="status">
            <?php foreach (['new' => 'New', 'in-progress' => 'In Progress', 'replied' => 'Replied', 'closed' => 'Closed'] as $k => $l): ?>
            <option value="<?= e($k) ?>"<?= $inquiry['status'] === $k ? ' selected' : '' ?>><?= e($l) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label" for="notes">Internal Notes</label>
          <textarea id="notes" class="form-control" name="admin_notes" rows="4"><?= e($inquiry['admin_notes'] ?? '') ?></textarea>
        </div>
        <button class="btn btn-primary w-100" type="submit"><?= icon('save', '', 16) ?> Save</button>
        <a class="btn btn-outline-danger w-100 mt-2" href="mailto:<?= e($inquiry['email']) ?>?subject=Re: <?= e($inquiry['reference']) ?>"><?= icon('mail', '', 16) ?> Reply by Email</a>
      </form>
    </div></div>
  </div>
</div>
