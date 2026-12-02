<?php
declare(strict_types=1);
/** Track inquiry. Data: $inquiry, $ref */
$title = 'Track Inquiry | ' . setting('site_name', 'Softrings Group of Companies');
$steps = ['new' => 'Received', 'in-progress' => 'In Progress', 'replied' => 'Replied', 'closed' => 'Closed'];
$order = ['new', 'in-progress', 'replied', 'closed'];
$currentIdx = $inquiry ? array_search($inquiry['status'], $order, true) : -1;
?>
<section class="page-hero">
  <div class="orb-field" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span></div>
  <div class="container">
    <nav aria-label="Breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Track Inquiry</li>
    </ol></nav>
    <h1>Track Your Inquiry</h1>
    <p class="lead">Enter the reference number from your submission (e.g. SFT-2026-XXXXX).</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="track-box">
      <form method="get" action="<?= e(url('/track')) ?>" class="card mb-4"><div class="card-body">
        <label class="form-label" for="ref">Reference Number</label>
        <div class="d-flex gap-2">
          <input id="ref" class="form-control" name="ref" value="<?= e($ref) ?>" placeholder="SFT-2026-XXXXX" required>
          <button class="btn btn-primary" type="submit"><?= icon('search', '', 16) ?> Track</button>
        </div>
      </div></form>

      <?php if ($ref !== '' && !$inquiry): ?>
      <div class="alert alert-warning">No inquiry found for reference <strong><?= e($ref) ?></strong>. Please check the number and try again.</div>
      <?php endif; ?>

      <?php if ($inquiry): ?>
      <div class="card"><div class="card-body">
        <div class="d-flex justify-content-between flex-wrap gap-2">
          <h2 class="card-title mb-0"><?= e($inquiry['reference']) ?></h2>
          <span class="badge" style="background:var(--brand)"><?= e($steps[$inquiry['status']] ?? $inquiry['status']) ?></span>
        </div>
        <div class="status-steps">
          <?php foreach ($order as $i => $key): ?>
          <div class="status-step<?= $i < $currentIdx ? ' done' : ($i === $currentIdx ? ' current' : '') ?>"><?= e($steps[$key]) ?></div>
          <?php endforeach; ?>
        </div>
        <dl class="row mb-0">
          <dt class="col-sm-4">Submitted</dt><dd class="col-sm-8"><?= fmt_date($inquiry['created_at'], 'd F Y, g:i A') ?></dd>
          <dt class="col-sm-4">Name</dt><dd class="col-sm-8"><?= e($inquiry['name']) ?></dd>
          <dt class="col-sm-4">Type</dt><dd class="col-sm-8"><?= e($inquiry['type']) ?></dd>
          <?php if (!empty($inquiry['branch'])): ?><dt class="col-sm-4">Branch</dt><dd class="col-sm-8"><?= e($inquiry['branch']) ?></dd><?php endif; ?>
          <?php if (!empty($inquiry['subject'])): ?><dt class="col-sm-4">Subject</dt><dd class="col-sm-8"><?= e($inquiry['subject']) ?></dd><?php endif; ?>
          <dt class="col-sm-4">Message</dt><dd class="col-sm-8"><?= e($inquiry['message']) ?></dd>
        </dl>
        <p class="text-muted small mt-3 mb-0">Our team will contact you at <strong><?= e($inquiry['email']) ?></strong>. For urgent matters call <a href="tel:<?= e(preg_replace('/\s+/', '', setting('hotline', ''))) ?>"><?= e(setting('hotline', '')) ?></a>.</p>
      </div></div>
      <?php endif; ?>
    </div>
  </div>
</section>
