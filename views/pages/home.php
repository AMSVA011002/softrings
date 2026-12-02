<?php
declare(strict_types=1);
/** Home page. Data: $slides, $divisions, $entities, $posts, $faqs, $testimonials, $partners, $gallery, $branches */
$title = setting('meta_title', 'Softrings Group of Companies');
$softdealzUrl = setting('softdealz_url', 'https://softdealz.lk');
$softdealzOn = setting_bool('softdealz_enabled', true);
$charter = setting('charter_quote', '');
$aboutText = setting('about_text', '');
$aboutHeading = setting('about_heading', '');
$stats = [
    ['value' => setting('stat_years', '26+'), 'label' => 'Years of Trust'],
    ['value' => setting('stat_centers', '08'), 'label' => 'Centres Island-Wide'],
    ['value' => setting('stat_entities', '05'), 'label' => 'Group Entities'],
    ['value' => setting('stat_brands', '06+'), 'label' => 'Global Brands'],
];
?>

<!-- ===================== HERO ===================== -->
<section class="hero" aria-label="Softrings Group highlights">
  <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6500">
    <div class="carousel-indicators">
      <?php foreach ($slides as $i => $slide): ?>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Slide <?= $i + 1 ?>"></button>
      <?php endforeach; ?>
    </div>
    <div class="carousel-inner">
      <?php foreach ($slides as $i => $slide): ?>
      <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
        <div class="hero-slide">
          <?php if (!empty($slide['image'])): ?>
          <?= picture($slide['image'], $slide['title'], 'hero-slide__media', $i !== 0, $i === 0 ? 'high' : '') ?>
          <?php endif; ?>
          <div class="hero-slide__shade" aria-hidden="true"></div>
          <div class="orb-field" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span><span class="orb orb--3"></span></div>
          <div class="container hero-slide__content">
            <?php if (!empty($slide['eyebrow'])): ?><p class="hero-eyebrow"><?= e($slide['eyebrow']) ?></p><?php endif; ?>
            <h1 class="hero-title"><?= e_html($slide['title']) ?></h1>
            <?php if (!empty($slide['subtitle'])): ?><p class="hero-text"><?= e($slide['subtitle']) ?></p><?php endif; ?>
            <div class="hero-actions">
              <?php if (!empty($slide['primary_label'])): ?>
              <a class="btn btn-accent btn-lg magnetic" href="<?= e($slide['primary_url'] ?: '#') ?>"><?= e($slide['primary_label']) ?> <?= icon('arrow-right', '', 18) ?></a>
              <?php endif; ?>
              <?php if (!empty($slide['secondary_label'])): ?>
              <a class="btn btn-outline-light btn-lg" href="<?= e($slide['secondary_url'] ?: '#') ?>"><?= e($slide['secondary_label']) ?></a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php if (count($slides) > 1): ?>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Previous</span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Next</span></button>
    <?php endif; ?>
  </div>
  <a class="hero-scroll-hint" href="#group-stats" aria-label="Scroll to content">Scroll <i></i></a>
</section>

<!-- ===================== STATS ===================== -->
<section class="section" id="group-stats" style="padding-top:2.5rem;padding-bottom:2.5rem">
  <div class="container">
    <div class="row g-3 justify-content-center stagger">
      <?php foreach ($stats as $stat): ?>
      <div class="col-6 col-md-3">
        <div class="stat-block reveal" data-anim="zoom">
          <div class="stat-num" data-count="<?= e($stat['value']) ?>"><?= e($stat['value']) ?></div>
          <div class="stat-label"><?= e($stat['label']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ===================== HERITAGE STORY ===================== -->
<section class="section heritage-section section-dark grid-veil">
  <div class="container position-relative">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5 reveal" data-anim="fade-right">
        <span class="eyebrow">Since 2000</span>
        <h2 class="section-title split-ready">A Group Built on Trust, One Connection at a Time</h2>
        <p class="lead">From a single authorised SLT-Mobitel dealership in Nugegoda to a five-entity group serving the Western, Sabaragamuwa and Central provinces — every milestone has been earned through integrity.</p>
        <div class="d-flex flex-wrap gap-2 mt-4">
          <a class="btn btn-accent magnetic" href="<?= e(url('/about')) ?>">Explore Our Heritage <?= icon('arrow-right', '', 16) ?></a>
          <a class="btn btn-outline-light" href="<?= e(url('/branches')) ?>">Our Centres</a>
        </div>
      </div>
      <div class="col-lg-7">
        <ol class="milestone-list">
          <li class="milestone reveal" data-anim="fade-left"><span class="milestone-year">2000</span><div><strong>The Foundation</strong><p>Softrings (Pvt) Ltd is established as an authorised SLT-Mobitel dealer, introducing trusted telecom retail to Nugegoda.</p></div></li>
          <li class="milestone reveal" data-anim="fade-left" style="--delay:120ms"><span class="milestone-year">2003</span><div><strong>Regional Expansion</strong><p>Softrings Technologies (Pvt) Ltd launches regional distribution across Maharagama, Homagama, Avissawella, Moratuwa, Kandy and Gampola.</p></div></li>
          <li class="milestone reveal" data-anim="fade-left" style="--delay:220ms"><span class="milestone-year">2009</span><div><strong>Multi-Brand Retail</strong><p>Softrings International (Pvt) Ltd begins flagship multi-brand handset retail, wholesale and corporate distribution.</p></div></li>
          <li class="milestone reveal" data-anim="fade-left" style="--delay:320ms"><span class="milestone-year">2010</span><div><strong>National Distribution</strong><p>Softrings Phone Company (Pvt) Ltd is appointed national distributor for Alcatel OneTouch and USB broadband modems.</p></div></li>
          <li class="milestone reveal" data-anim="fade-left" style="--delay:420ms"><span class="milestone-year">Today</span><div><strong>Digital Commerce</strong><p>softdealz.lk launches as the group's online marketplace — electronics, home appliances, fashion and more, island-wide.</p></div></li>
        </ol>
      </div>
    </div>
  </div>
</section>

<!-- ===================== ABOUT PREVIEW ===================== -->
<section class="section section-alt">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal">
        <span class="eyebrow">Who We Are</span>
        <h2 class="section-title split-ready reveal"><?= e_html($aboutHeading) ?></h2>
        <p class="lead"><?= e($aboutText) ?></p>
        <?php if ($charter !== ''): ?>
        <blockquote class="charter-quote mt-4"><?= icon('quote', '', 26) ?>“<?= e($charter) ?>”</blockquote>
        <?php endif; ?>
        <div class="d-flex flex-wrap gap-2 mt-4">
          <a class="btn btn-primary" href="<?= e(url('/about')) ?>">Our Story <?= icon('arrow-right', '', 16) ?></a>
          <a class="btn btn-outline-brand" href="<?= e(url('/branches')) ?>">Find a Branch</a>
        </div>
      </div>
      <div class="col-lg-6 reveal">
        <div class="row g-3">
          <div class="col-6"><div class="gallery-item reveal" data-anim="fade-right"><?= picture('assets/images/hero-corporate.jpg', 'Softrings flagship showroom', '', true) ?><figcaption>Flagship Showroom</figcaption></div></div>
          <div class="col-6 mt-4"><div class="gallery-item reveal" data-anim="zoom" style="--delay:120ms"><?= picture('assets/images/mpos-terminal.jpg', 'Softrings mPOS terminal', '', true) ?><figcaption>mPOS Merchant Terminal</figcaption></div></div>
          <div class="col-6"><div class="gallery-item reveal" data-anim="zoom" style="--delay:220ms"><?= picture('assets/images/accessories-wall.jpg', 'Original accessories wall', '', true) ?><figcaption>Original Accessories</figcaption></div></div>
          <div class="col-6 mt-4"><div class="gallery-item reveal" data-anim="fade-left" style="--delay:320ms"><?= picture('assets/images/central-hill-country-hub.jpg', 'Central Hill Country hub', '', true) ?><figcaption>Hill Country Hub</figcaption></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== DIVISIONS ===================== -->
<section class="section">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">What We Do</span>
      <h2 class="section-title">Our Business Divisions</h2>
      <p class="lead mx-auto" style="max-width:44rem">Four specialised divisions power the Softrings Group — from authorised telecom connectivity to smart merchant payments and technical care.</p>
    </div>
    <div class="row g-4 stagger">
      <?php foreach ($divisions as $d): ?>
      <div class="col-md-6 col-xl-3 reveal" data-anim="flip">
        <div class="card division-card spotlight h-100">
          <div class="card-body d-flex flex-column">
            <div class="card-icon"><?= icon($d['icon'], '', 26) ?></div>
            <div class="code"><?= e($d['code']) ?></div>
            <h3 class="card-title"><?= e($d['title']) ?></h3>
            <p class="text-muted"><?= e($d['subtitle']) ?></p>
            <?php if (!empty($d['metrics'])): ?><span class="metrics mb-2"><?= icon('check-circle-2', '', 15) ?> <?= e($d['metrics']) ?></span><?php endif; ?>
            <a class="btn btn-outline-brand btn-sm mt-auto align-self-start" href="<?= e(url('/divisions/' . $d['slug'])) ?>">Learn more <?= icon('arrow-right', '', 14) ?></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== SOFTDEALZ ===================== -->
<?php if ($softdealzOn): ?>
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="softdealz-banner reveal grid-veil" data-anim="zoom">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <span class="eyebrow" style="color:var(--sky)">New · Online Marketplace</span>
          <h2 class="section-title"><?= e(setting('softdealz_title', 'Shop Online at softdealz.lk')) ?></h2>
          <p class="lead"><?= e(setting('softdealz_text', '')) ?></p>
          <div class="d-flex flex-wrap gap-2 mt-3">
            <span class="softdealz-cat"><?= icon('smartphone', '', 15) ?> Electronics &amp; Technology</span>
            <span class="softdealz-cat"><?= icon('home', '', 15) ?> Home Appliances</span>
            <span class="softdealz-cat"><?= icon('shopping-bag', '', 15) ?> Fashion &amp; Footwear</span>
            <span class="softdealz-cat"><?= icon('sparkles', '', 15) ?> Beauty &amp; Care</span>
          </div>
        </div>
        <div class="col-lg-5 text-lg-end">
          <a class="btn btn-accent btn-lg" href="<?= e($softdealzUrl) ?>" target="_blank" rel="noopener">Visit softdealz.lk <?= icon('external-link', '', 18) ?></a>
          <div class="mt-3"><a href="<?= e(url('/softdealz')) ?>" style="color:var(--sky)">Discover the marketplace →</a></div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===================== ENTITIES ===================== -->
<section class="section section-alt">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">Group Structure</span>
      <h2 class="section-title">The Softrings Group of Companies</h2>
      <p class="lead mx-auto" style="max-width:44rem">Five specialised entities, one trusted name — built since 2000.</p>
    </div>
    <div class="row g-4 stagger">
      <?php foreach ($entities as $ent): ?>
      <div class="col-md-6 col-xl-4 reveal" data-anim="fade-up">
        <div class="card entity-card<?= !empty($ent['is_highlight']) ? ' highlight' : '' ?> h-100">
          <div class="card-body">
            <div class="commenced"><?= e($ent['commenced']) ?></div>
            <h3 class="card-title mt-1"><?= e($ent['name']) ?></h3>
            <p class="fw-semibold" style="color:var(--brand)"><?= e($ent['role']) ?></p>
            <p class="text-muted"><?= e($ent['summary']) ?></p>
            <p class="small text-muted mb-0"><?= icon('map-pin', '', 14) ?> <?= e($ent['hq']) ?></p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== BRANCHES PREVIEW ===================== -->
<section class="section">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 reveal">
      <div>
        <span class="eyebrow">Island-Wide Presence</span>
        <h2 class="section-title mb-0">Our Centres</h2>
      </div>
      <a class="btn btn-outline-brand" href="<?= e(url('/branches')) ?>">View all branches <?= icon('arrow-right', '', 16) ?></a>
    </div>
    <div class="row g-4 stagger">
      <?php foreach ($branches as $b): $status = branch_live_status($b); ?>
      <div class="col-md-6 col-xl-3 reveal" data-anim="fade-up">
        <div class="card branch-card h-100" id="branch-<?= e($b['slug']) ?>">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start gap-2">
              <h3 class="card-title"><?= e($b['city']) ?></h3>
              <span class="status <?= $status['is_open'] ? 'open' : 'closed' ?>"><?= $status['is_open'] ? '●' : '○' ?> <?= e($status['short'] ?? $status['label']) ?></span>
            </div>
            <p class="text-muted small mb-2"><?= e($b['name']) ?></p>
            <p class="small mb-2"><?= icon('map-pin', '', 14) ?> <?= e($b['address']) ?></p>
            <p class="small phones mb-0"><?= icon('phone', '', 14) ?> <?php $phones = json_decode((string) $b['phones'], true) ?: []; foreach ($phones as $i => $ph): ?><?= $i > 0 ? ' · ' : '' ?><a href="tel:<?= e(preg_replace('/\s+/', '', $ph)) ?>"><?= e($ph) ?></a><?php endforeach; ?></p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== PARTNERS ===================== -->
<section class="section section-alt" style="padding-top:3rem;padding-bottom:3rem">
  <div class="container text-center">
    <span class="eyebrow">Trusted Brands &amp; Partners</span>
    <div class="d-flex flex-wrap justify-content-center gap-2 mt-3 reveal stagger">
      <?php foreach ($partners as $p): ?>
      <span class="partner-chip"><?= icon($p['icon'], '', 16) ?> <?= e($p['name']) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== TESTIMONIALS ===================== -->
<section class="section">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">What Clients Say</span>
      <h2 class="section-title">Trusted Across Sri Lanka</h2>
    </div>
    <div class="row g-4 stagger">
      <?php foreach ($testimonials as $t): ?>
      <div class="col-md-4 reveal" data-anim="fade-up">
        <div class="card testimonial-card h-100">
          <div class="card-body">
            <div class="stars"><?= str_repeat('★', (int) $t['rating']) ?></div>
            <blockquote class="mt-2">“<?= e($t['quote']) ?>”</blockquote>
            <div class="fw-bold mt-3"><?= e($t['name']) ?></div>
            <div class="text-muted small"><?= e($t['role']) ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== NEWS ===================== -->
<section class="section section-alt">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 reveal">
      <div>
        <span class="eyebrow">Latest Updates</span>
        <h2 class="section-title mb-0">Group News</h2>
      </div>
      <a class="btn btn-outline-brand" href="<?= e(url('/news')) ?>">All news <?= icon('arrow-right', '', 16) ?></a>
    </div>
    <div class="row g-4 stagger">
      <?php foreach ($posts as $post): ?>
      <div class="col-md-4 reveal" data-anim="fade-up">
        <article class="card h-100">
          <?php if (!empty($post['image'])): ?><?= picture($post['image'], $post['title'], 'card-img-top', true) ?><?php endif; ?>
          <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center small mb-2">
              <span class="badge" style="background:var(--brand)"><?= e($post['category']) ?></span>
              <span class="text-muted"><?= fmt_date($post['published_at']) ?></span>
            </div>
            <h3 class="card-title"><a href="<?= e(url('/news/' . $post['slug'])) ?>" class="text-reset stretched-link"><?= e($post['title']) ?></a></h3>
            <p class="text-muted"><?= e(excerpt((string) $post['excerpt'], 140)) ?></p>
            <span class="news-readmore mt-auto">Read story <?= icon('arrow-right', '', 14) ?></span>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== FAQ ===================== -->
<section class="section">
  <div class="container">
    <div class="row g-5 stagger">
      <div class="col-lg-4 reveal">
        <span class="eyebrow">Common Questions</span>
        <h2 class="section-title">Frequently Asked</h2>
        <p class="text-muted">Quick answers for customers, sub-dealers and corporate clients. Still have a question?</p>
        <a class="btn btn-primary" href="<?= e(url('/contact')) ?>">Contact Us <?= icon('arrow-right', '', 16) ?></a>
      </div>
      <div class="col-lg-8 reveal">
        <?php foreach ($faqs as $i => $faq): ?>
        <div class="faq-item">
          <button type="button" class="faq-q" id="faq-q-<?= $i ?>" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="faq-a-<?= $i ?>" data-faq-toggle>
            <?= e($faq['question']) ?> <?= icon('chevron-down', '', 18) ?>
          </button>
          <div class="faq-a" id="faq-a-<?= $i ?>" role="region" aria-labelledby="faq-q-<?= $i ?>"<?= $i === 0 ? '' : ' hidden' ?>><?= e($faq['answer']) ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ===================== CTA ===================== -->
<section class="section section-dark grid-veil">
  <div class="container text-center reveal">
    <h2 class="section-title">Partner With the Softrings Group</h2>
    <p class="lead mx-auto" style="max-width:40rem">Become a sub-dealer, onboard an mPOS terminal, or procure devices for your organisation — our team is ready to help.</p>
    <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
      <a class="btn btn-accent btn-lg" href="<?= e(url('/contact?type=Sub-Dealer%20%2F%20mPOS%20Onboarding')) ?>">Start an Inquiry</a>
      <a class="btn btn-outline-light btn-lg" href="tel:<?= e(preg_replace('/\s+/', '', setting('hotline', ''))) ?>"><?= icon('phone', '', 18) ?> <?= e(setting('hotline', '')) ?></a>
    </div>
  </div>
</section>
