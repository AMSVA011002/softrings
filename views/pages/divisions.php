<?php
declare(strict_types=1);
/** Divisions list. Data: $divisions */
$title = 'Our Divisions | ' . setting('site_name', 'Softrings Group of Companies');
?>
<section class="page-hero">
  <div class="orb-field" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span></div>
  <div class="container">
    <nav aria-label="Breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Divisions</li>
    </ol></nav>
    <h1>Our Business Divisions</h1>
    <p class="lead">Four specialised divisions power the Softrings Group across Sri Lanka.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-4 stagger">
      <?php foreach ($divisions as $d): ?>
      <div class="col-md-6 reveal">
        <div class="card division-card h-100">
          <?php if (!empty($d['image'])): ?><?= picture($d['image'], $d['title'], 'card-img-top', true) ?><?php endif; ?>
          <div class="card-body">
            <div class="card-icon"><?= icon($d['icon'], '', 26) ?></div>
            <div class="code"><?= e($d['code']) ?></div>
            <h2 class="card-title"><?= e($d['title']) ?></h2>
            <p class="text-muted"><?= e($d['subtitle']) ?></p>
            <?php if (!empty($d['metrics'])): ?><span class="metrics"><?= icon('check-circle-2', '', 15) ?> <?= e($d['metrics']) ?></span><?php endif; ?>
            <div class="mt-3"><a class="btn btn-primary" href="<?= e(url('/divisions/' . $d['slug'])) ?>">Explore division <?= icon('arrow-right', '', 16) ?></a></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
