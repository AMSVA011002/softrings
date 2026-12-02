<?php
declare(strict_types=1);
/** Division detail. Data: $division, $items, $others */
$title = $division['title'] . ' | Softrings Group';
$isMpos = $division['slug'] === 'mpos-solutions';
?>
<section class="page-hero">
  <div class="container">
    <nav aria-label="Breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?= e(url('/divisions')) ?>">Divisions</a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= e($division['code']) ?></li>
    </ol></nav>
    <h1><?= e($division['title']) ?></h1>
    <p class="lead"><?= e($division['subtitle']) ?></p>
    <?php if (!empty($division['metrics'])): ?><span class="softdealz-cat mt-2"><?= icon('check-circle-2', '', 15) ?> <?= e($division['metrics']) ?></span><?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-5 stagger">
      <div class="col-lg-7 reveal">
        <?php if (!empty($division['image'])): ?><?= picture($division['image'], $division['title'], 'rounded w-100 mb-4', true) ?><?php endif; ?>
        <h2 class="section-title">What We Offer</h2>
        <ul class="list-unstyled">
          <?php foreach ($items as $item): ?>
          <li class="d-flex gap-2 mb-3"><span style="color:var(--accent-dark)"><?= icon('check-circle-2', '', 20) ?></span><span><?= e($item['item_text']) ?></span></li>
          <?php endforeach; ?>
        </ul>
        <div class="d-flex flex-wrap gap-2 mt-4">
          <a class="btn btn-primary" href="<?= e(url('/contact?type=' . urlencode($division['title']))) ?>">Enquire About This Division</a>
          <a class="btn btn-outline-brand" href="<?= e(url('/branches')) ?>">Find a Branch</a>
        </div>
      </div>
      <div class="col-lg-5 reveal">
        <?php if ($isMpos): ?>
        <!-- mPOS earnings calculator -->
        <div class="calc-box" id="mpos-calc">
          <h3 class="card-title"><?= icon('chart-line', '', 20) ?> Merchant Earnings Estimator</h3>
          <p class="text-muted small">Estimate monthly retail partner earnings from mPOS throughput, SIM activations and handset sales.</p>
          <div class="mb-3">
            <div class="d-flex justify-content-between"><label class="form-label" for="calc-reloads">Daily mPOS Reload &amp; Bill Volume</label><span class="calc-output" id="out-reloads"></span></div>
            <input type="range" id="calc-reloads" min="5000" max="150000" step="5000" value="35000">
          </div>
          <div class="mb-3">
            <div class="d-flex justify-content-between"><label class="form-label" for="calc-sims">Monthly SIM &amp; Broadband Activations</label><span class="calc-output" id="out-sims"></span></div>
            <input type="range" id="calc-sims" min="5" max="250" step="5" value="45">
          </div>
          <div class="mb-3">
            <div class="d-flex justify-content-between"><label class="form-label" for="calc-phones">Monthly Handset &amp; Modem Units</label><span class="calc-output" id="out-phones"></span></div>
            <input type="range" id="calc-phones" min="0" max="100" step="2" value="18">
          </div>
          <div class="calc-row"><span>mPOS commission</span><strong id="res-mpos"></strong></div>
          <div class="calc-row"><span>SIM incentives</span><strong id="res-sims"></strong></div>
          <div class="calc-row"><span>Device margins</span><strong id="res-devices"></strong></div>
          <div class="calc-total"><span>Estimated monthly</span><strong id="res-total"></strong></div>
          <p class="text-muted small mt-3 mb-0">*Illustrative trade estimate based on typical retail reload percentages, connection incentives, and sub-dealer handset margins. Actual commercial terms are confirmed upon territory onboarding.</p>
        </div>
        <?php else: ?>
        <div class="card"><div class="card-body">
          <h3 class="card-title"><?= icon('phone-call', '', 20) ?> Talk to the Division</h3>
          <p class="text-muted">Our team can walk you through coverage, pricing and onboarding.</p>
          <p class="mb-2"><?= icon('phone', '', 16) ?> <a href="tel:<?= e(preg_replace('/\s+/', '', setting('hotline', ''))) ?>"><?= e(setting('hotline', '')) ?></a></p>
          <p class="mb-3"><?= icon('mail', '', 16) ?> <a href="mailto:<?= e(setting('contact_email', '')) ?>"><?= e(setting('contact_email', '')) ?></a></p>
          <a class="btn btn-accent w-100" href="<?= e(url('/contact?type=' . urlencode($division['title']))) ?>">Send an Inquiry</a>
        </div></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <h2 class="section-title text-center mb-4">Other Divisions</h2>
    <div class="row g-4 justify-content-center stagger">
      <?php foreach ($others as $o): ?>
      <div class="col-md-4 reveal">
        <div class="card division-card h-100"><div class="card-body">
          <div class="card-icon"><?= icon($o['icon'], '', 24) ?></div>
          <div class="code"><?= e($o['code']) ?></div>
          <h3 class="card-title"><?= e($o['title']) ?></h3>
          <a class="btn btn-outline-brand btn-sm" href="<?= e(url('/divisions/' . $o['slug'])) ?>">Learn more <?= icon('arrow-right', '', 14) ?></a>
        </div></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
