<?php
declare(strict_types=1);
/** About page. Data: $entities, $timeline, $board, $management, $partners */
$title = 'About Us | ' . setting('site_name', 'Softrings Group of Companies');
$charter = setting('charter_quote', '');
$vision = setting('vision', '');
$mission = setting('mission', '');
$values = [
    ['code' => '01', 'title' => 'Market Integrity & Trust', 'desc' => 'Preserving customer confidence for over two decades with transparent pricing, official TRCSL-compliant devices, and authorized manufacturer warranties.'],
    ['code' => '02', 'title' => 'Regional Territory Depth', 'desc' => 'Deep operational roots linking Greater Colombo (Maharagama, Homagama, Nugegoda, Moratuwa, Avissawella) with Central Hill Country hubs (Kandy, Peradeniya, Gampola).'],
    ['code' => '03', 'title' => 'Authorized Telecom Excellence', 'desc' => 'Long-standing Authorized Dealer partnership with Sri Lanka Telecom Mobitel, recognized across dealer conventions and national distribution benchmarks.'],
    ['code' => '04', 'title' => 'The Human Factor', 'desc' => 'Investing in trained customer care executives, certified mobile hardware/software technicians, and dedicated island-wide logistics teams.'],
];
?>

<section class="page-hero">
  <div class="orb-field" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span></div>
  <div class="container">
    <nav aria-label="Breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">About Us</li>
    </ol></nav>
    <h1>About the Softrings Group</h1>
    <p class="lead">Sri Lanka's trusted partner in telecommunications, mobile retail &amp; island-wide distribution since 2000.</p>
  </div>
</section>

<!-- Charter -->
<section class="section">
  <div class="container">
    <div class="row g-5 align-items-center stagger">
      <div class="col-lg-6 reveal">
        <span class="eyebrow">Our Charter</span>
        <blockquote class="charter-quote"><?= icon('quote', '', 26) ?>“<?= e($charter) ?>”</blockquote>
      </div>
      <div class="col-lg-6 reveal">
        <div class="card mb-3"><div class="card-body">
          <h3 class="card-title"><?= icon('eye', '', 20) ?> Our Vision</h3>
          <p class="text-muted mb-0"><?= e($vision) ?></p>
        </div></div>
        <div class="card"><div class="card-body">
          <h3 class="card-title"><?= icon('target', '', 20) ?> Our Mission</h3>
          <p class="text-muted mb-0"><?= e($mission) ?></p>
        </div></div>
      </div>
    </div>
  </div>
</section>

<!-- Values -->
<section class="section section-alt">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">What We Stand For</span>
      <h2 class="section-title">Our Core Values</h2>
    </div>
    <div class="row g-4 stagger">
      <?php foreach ($values as $v): ?>
      <div class="col-md-6 col-xl-3 reveal">
        <div class="card value-card h-100"><div class="card-body">
          <div class="num"><?= e($v['code']) ?></div>
          <h3 class="card-title mt-2"><?= e($v['title']) ?></h3>
          <p class="text-muted mb-0"><?= e($v['desc']) ?></p>
        </div></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Timeline -->
<section class="section">
  <div class="container">
    <div class="row g-5 stagger">
      <div class="col-lg-4 reveal">
        <span class="eyebrow">Our Journey</span>
        <h2 class="section-title">Milestones Since 2000</h2>
        <p class="text-muted">From a pioneer SLT-Mobitel dealership to a five-entity group with an online marketplace.</p>
        <?= picture('assets/images/logistics-dispatch.jpg', 'Softrings logistics fleet', 'rounded w-100 mt-3', true) ?>
      </div>
      <div class="col-lg-8 reveal">
        <div class="timeline">
          <?php foreach ($timeline as $t): ?>
          <div class="timeline-item">
            <div class="timeline-year"><?= e($t['year']) ?></div>
            <h3 class="h5"><?= e($t['title']) ?></h3>
            <p class="text-muted mb-0"><?= e($t['detail']) ?></p>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Entities -->
<section class="section section-alt">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">Group Structure</span>
      <h2 class="section-title">Our Companies</h2>
    </div>
    <div class="row g-4 stagger">
      <?php foreach ($entities as $ent): ?>
      <div class="col-md-6 col-xl-4 reveal">
        <div class="card entity-card<?= !empty($ent['is_highlight']) ? ' highlight' : '' ?> h-100"><div class="card-body">
          <div class="commenced"><?= e($ent['commenced']) ?></div>
          <h3 class="card-title mt-1"><?= e($ent['name']) ?></h3>
          <p class="fw-semibold" style="color:var(--brand)"><?= e($ent['role']) ?></p>
          <p class="text-muted"><?= e($ent['summary']) ?></p>
          <p class="small text-muted mb-0"><?= icon('map-pin', '', 14) ?> <?= e($ent['hq']) ?></p>
        </div></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Leadership -->
<section class="section">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">Leadership</span>
      <h2 class="section-title">Board &amp; Management</h2>
    </div>
    <div class="row g-4 justify-content-center stagger">
      <?php foreach ($board as $m): ?>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="card team-card h-100">
          <?php if (!empty($m['photo'])): ?><?= picture($m['photo'], $m['name'], '', true) ?><?php else: ?><div class="d-grid place-items-center" style="height:8.5rem;margin:1.5rem auto .8rem;width:8.5rem;border-radius:50%;background:var(--grad-brand);color:#fff;font-size:2.4rem;font-weight:800"><?= e(strtoupper(substr($m['name'], 0, 1))) ?></div><?php endif; ?>
          <div class="card-body pt-0">
            <h3 class="card-title"><?= e($m['name']) ?></h3>
            <div class="role"><?= e($m['role']) ?></div>
            <?php if (!empty($m['bio'])): ?><p class="text-muted small mt-2"><?= e($m['bio']) ?></p><?php endif; ?>
            <?php if (!empty($m['email'])): ?><a class="small" href="mailto:<?= e($m['email']) ?>"><?= icon('mail', '', 13) ?> <?= e($m['email']) ?></a><?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="row g-4 mt-2 stagger">
      <?php foreach ($management as $m): ?>
      <div class="col-md-6 col-lg-4 col-xl-3 reveal">
        <div class="card team-card h-100">
          <?php if (!empty($m['photo'])): ?><?= picture($m['photo'], $m['name'], '', true) ?><?php else: ?><div class="d-grid place-items-center" style="height:8.5rem;margin:1.5rem auto .8rem;width:8.5rem;border-radius:50%;background:var(--grad-brand);color:#fff;font-size:2.4rem;font-weight:800"><?= e(strtoupper(substr($m['name'], 0, 1))) ?></div><?php endif; ?>
          <div class="card-body pt-0">
            <h3 class="card-title"><?= e($m['name']) ?></h3>
            <div class="role"><?= e($m['role']) ?></div>
            <div class="dept"><?= e($m['department']) ?></div>
            <?php if (!empty($m['email'])): ?><a class="small" href="mailto:<?= e($m['email']) ?>"><?= icon('mail', '', 13) ?> <?= e($m['email']) ?></a><?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Partners -->
<section class="section section-alt" style="padding-top:3rem;padding-bottom:3rem">
  <div class="container text-center">
    <span class="eyebrow">Authorised &amp; Certified</span>
    <div class="d-flex flex-wrap justify-content-center gap-2 mt-3 reveal">
      <?php foreach ($partners as $p): ?>
      <span class="partner-chip"><?= icon($p['icon'], '', 16) ?> <?= e($p['name']) ?></span>
      <?php endforeach; ?>
    </div>
    <a class="btn btn-primary mt-4" href="<?= e(url('/contact')) ?>">Talk to Our Team <?= icon('arrow-right', '', 16) ?></a>
  </div>
</section>
