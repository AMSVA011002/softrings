<?php
declare(strict_types=1);
/** Careers page. Data: $careers */
$title = 'Careers | ' . setting('site_name', 'Softrings Group of Companies');
?>
<section class="page-hero">
  <div class="orb-field" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span></div>
  <div class="container">
    <nav aria-label="Breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Careers</li>
    </ol></nav>
    <h1>Join the Softrings Team</h1>
    <p class="lead">The Human Factor is one of our core values. Explore current openings across the group.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (!$careers): ?>
    <p class="text-muted text-center">No openings at the moment. Please check back soon or email <a href="mailto:hr@softrings.lk">hr@softrings.lk</a>.</p>
    <?php else: ?>
    <div class="row g-4 stagger">
      <?php foreach ($careers as $c): ?>
      <div class="col-lg-6 reveal">
        <div class="card h-100"><div class="card-body">
          <div class="d-flex justify-content-between align-items-start gap-2">
            <span class="badge" style="background:var(--brand)"><?= e($c['code']) ?></span>
            <span class="small text-muted"><?= e($c['type']) ?></span>
          </div>
          <h2 class="card-title mt-2"><?= e($c['title']) ?></h2>
          <p class="small text-muted mb-2"><?= icon('map-pin', '', 14) ?> <?= e($c['locations']) ?> · <?= e($c['department']) ?></p>
          <p class="text-muted"><?= e($c['summary']) ?></p>
          <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#apply-<?= (int) $c['id'] ?>" aria-expanded="false">Apply Now <?= icon('arrow-right', '', 14) ?></button>
          <div class="collapse mt-3" id="apply-<?= (int) $c['id'] ?>">
            <form method="post" action="<?= e(url('/careers')) ?>" enctype="multipart/form-data" class="border rounded p-3" style="border-color:var(--border)">
              <input type="hidden" name="action" value="application">
              <input type="hidden" name="career_id" value="<?= (int) $c['id'] ?>">
              <?= csrf_field() ?>
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="an-<?= (int) $c['id'] ?>">Full Name *</label><input id="an-<?= (int) $c['id'] ?>" class="form-control" name="name" required></div>
                <div class="col-md-6"><label class="form-label" for="ae-<?= (int) $c['id'] ?>">Email *</label><input id="ae-<?= (int) $c['id'] ?>" type="email" class="form-control" name="email" required></div>
                <div class="col-md-6"><label class="form-label" for="ap-<?= (int) $c['id'] ?>">Phone</label><input id="ap-<?= (int) $c['id'] ?>" class="form-control" name="phone"></div>
                <div class="col-md-6"><label class="form-label" for="acv-<?= (int) $c['id'] ?>">CV (PDF, optional)</label><input id="acv-<?= (int) $c['id'] ?>" type="file" class="form-control" name="cv" accept=".pdf"></div>
                <div class="col-12"><label class="form-label" for="am-<?= (int) $c['id'] ?>">Cover Note</label><textarea id="am-<?= (int) $c['id'] ?>" class="form-control" name="message" rows="3"></textarea></div>
                <div class="col-12"><button class="btn btn-accent" type="submit">Submit Application</button></div>
              </div>
            </form>
          </div>
        </div></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
