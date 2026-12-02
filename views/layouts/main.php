<?php
declare(strict_types=1);
/**
 * Public site layout — header, footer, and the page content slot.
 * $content holds the rendered page body.
 */
$siteName = setting('site_name', 'Softrings Group of Companies');
$tagline = setting('site_tagline', '');
$metaTitle = $title ?? setting('meta_title', $siteName);
$metaDesc = $meta_description ?? setting('meta_description', '');
$ogImage = setting('og_image', 'assets/images/hero-corporate.jpg');
$favicon = setting('favicon', 'assets/images/favicon.svg');
$logoLight = setting('logo_light', 'assets/images/logo-light.svg');
$logoDark = setting('logo_dark', 'assets/images/logo-dark.svg');
$hotline = setting('hotline', '+94 71 700 0090');
$email = setting('contact_email', 'international@softrings.lk');
$address = setting('address', '');
$softdealzUrl = setting('softdealz_url', 'https://softdealz.lk');
$softdealzOn = setting_bool('softdealz_enabled', true);
$ga = trim((string) setting('google_analytics', ''));
$motion = [
    'animations' => setting_bool('theme_animations', true),
    'loader' => setting_bool('theme_loader', true),
    'cursor' => setting_bool('theme_cursor', true),
    'scrollbar' => setting_bool('theme_scrollbar', true),
    'marquee' => setting_bool('theme_marquee', true),
    'stickyNav' => setting_bool('nav_sticky', true),
    'backToTop' => setting_bool('back_to_top', true),
    'stickyCta' => setting_bool('sticky_cta', true),
    'level' => setting('anim_level', 'standard'),
    'overlay' => setting('hero_overlay', 'medium'),
    'loaderLabel' => setting('loader_label', 'Loading the Softrings experience'),
];
$motionAttr = ' data-anim="' . e((string) $motion['level']) . '"'
    . ' data-anim-on="' . ($motion['animations'] ? '1' : '0') . '"'
    . ' data-loader="' . ($motion['loader'] ? '1' : '0') . '"'
    . ' data-cursor="' . ($motion['cursor'] ? '1' : '0') . '"'
    . ' data-scrollbar="' . ($motion['scrollbar'] ? '1' : '0') . '"'
    . ' data-sticky-nav="' . ($motion['stickyNav'] ? '1' : '0') . '"'
    . ' data-overlay="' . e((string) $motion['overlay']) . '"';
$flashes = flashes();
$nav = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'About Us', 'href' => '/about'],
    ['label' => 'Divisions', 'href' => '/divisions'],
    ['label' => 'Branches', 'href' => '/branches'],
    ['label' => 'News', 'href' => '/news'],
    ['label' => 'Careers', 'href' => '/careers'],
    ['label' => 'Contact', 'href' => '/contact'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($metaTitle) ?></title>
<meta name="description" content="<?= e($metaDesc) ?>">
<link rel="canonical" href="<?= e(absolute_url(current_path())) ?>">
<meta property="og:title" content="<?= e($metaTitle) ?>">
<meta property="og:description" content="<?= e($metaDesc) ?>">
<meta property="og:type" content="website">
<meta property="og:image" content="<?= e(absolute_url(img_src($ogImage))) ?>">
<meta property="og:url" content="<?= e(absolute_url(current_path())) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/svg+xml" href="<?= e(img_src($favicon)) ?>">
<link rel="preload" as="font" type="font/woff2" crossorigin href="<?= e(asset_versioned('assets/fonts/plus-jakarta-sans-latin-wght-normal.woff2')) ?>">
<link rel="stylesheet" href="<?= e(asset_versioned('assets/css/bootstrap.min.css')) ?>">
<?= theme_style_tag() ?>
<link rel="stylesheet" href="<?= e(asset_versioned('assets/css/site.css')) ?>">
<link rel="stylesheet" href="<?= e(asset_versioned('assets/css/motion.css')) ?>">
<?php if ($ga !== ''): ?>
<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e($ga) ?>');</script>
<?php endif; ?>
</head>
<body<?= $motionAttr ?>>
<a class="visually-hidden-focusable" href="#main">Skip to content</a>

<?php if ($motion['loader']): ?>
<!-- Branded loading screen -->
<div class="site-loader" id="siteLoader" role="status" aria-live="polite" aria-label="<?= e($motion['loaderLabel']) ?>">
  <div class="site-loader__inner">
    <div class="loader-mark" aria-hidden="true">
      <span class="loader-ring"></span>
      <span class="loader-ring loader-ring--2"></span>
      <span class="loader-s">S</span>
    </div>
    <div class="loader-brand"><?= e(setting('logo_text', 'Softrings')) ?><span>GROUP OF COMPANIES</span></div>
    <div class="loader-bar"><i></i></div>
    <div class="loader-label"><?= e($motion['loaderLabel']) ?></div>
  </div>
</div>
<?php endif; ?>

<?php if ($motion['scrollbar']): ?>
<div class="scroll-progress" aria-hidden="true"><span></span></div>
<?php endif; ?>

<?php if ($motion['cursor']): ?>
<div class="cursor-glow" aria-hidden="true"></div>
<?php endif; ?>

<!-- Utility bar -->
<div class="utility-bar">
  <div class="container d-flex flex-wrap align-items-center gap-2 gap-md-3">
    <span class="utility-item d-none d-md-inline-flex"><?= icon('map-pin', '', 14) ?> <?= e($address) ?></span>
    <span class="utility-item"><?= icon('phone', '', 14) ?> <a href="tel:<?= e(preg_replace('/\s+/', '', $hotline)) ?>"><?= e($hotline) ?></a></span>
    <span class="utility-item d-none d-sm-inline-flex"><?= icon('mail', '', 14) ?> <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></span>
    <span class="ms-auto utility-item" id="live-clock" aria-live="off"></span>
    <?php if ($softdealzOn): ?>
    <a class="utility-item utility-softdealz" href="<?= e($softdealzUrl) ?>" target="_blank" rel="noopener"><?= icon('shopping-bag', '', 14) ?> softdealz.lk</a>
    <?php endif; ?>
  </div>
</div>

<!-- Header -->
<header class="site-header sticky-top" id="siteHeader">
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="<?= e(url('/')) ?>" aria-label="<?= e($siteName) ?> — home">
        <img src="<?= e(img_src($logoLight)) ?>" alt="<?= e($siteName) ?>" class="brand-logo logo-on-light" width="180" height="36">
        <img src="<?= e(img_src($logoDark)) ?>" alt="<?= e($siteName) ?>" class="brand-logo logo-on-dark" width="180" height="36">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#siteNav" aria-controls="siteNav" aria-label="Open menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <?php
      /*
       * This drawer must stay inside .navbar-expand-lg. Bootstrap makes it a
       * static, inline nav at >= 992px (that is what gives desktop its menu),
       * and a fixed panel below that. It previously rendered as a 76px strip
       * on phones because the header carried backdrop-filter, and a filtered
       * ancestor becomes the containing block for position:fixed children.
       * The header therefore uses a solid background, and the drawer must not
       * be moved out of the navbar.
       */
      ?>
      <div class="offcanvas offcanvas-end mobile-nav" tabindex="-1" id="siteNav" aria-labelledby="siteNavLabel">
        <div class="offcanvas-header">
          <span id="siteNavLabel" class="offcanvas-title fw-bold">Menu</span>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close menu"></button>
        </div>
        <div class="offcanvas-body">
          <ul class="navbar-nav ms-auto align-items-lg-center">
            <?php foreach ($nav as $item): ?>
            <li class="nav-item"><a class="nav-link<?= is_active($item['href']) ? ' active' : '' ?>" href="<?= e(url($item['href'])) ?>"><?= e($item['label']) ?></a></li>
            <?php endforeach; ?>
            <?php if ($softdealzOn): ?>
            <li class="nav-item mt-3 mt-lg-0 ms-lg-2"><a class="btn btn-accent btn-sm" href="<?= e($softdealzUrl) ?>" target="_blank" rel="noopener"><?= icon('shopping-bag', '', 16) ?> Shop softdealz.lk</a></li>
            <?php endif; ?>
          </ul>
          <div class="mobile-nav__contact">
            <a class="mobile-nav__row" href="tel:<?= e(preg_replace('/\s+/', '', $hotline)) ?>"><?= icon('phone', '', 18) ?><span><?= e($hotline) ?></span></a>
            <a class="mobile-nav__row" href="mailto:<?= e($email) ?>"><?= icon('mail', '', 18) ?><span><?= e($email) ?></span></a>
            <p class="mobile-nav__row mobile-nav__row--static"><?= icon('map-pin', '', 18) ?><span><?= e($address) ?></span></p>
          </div>
        </div>
      </div>
    </div>
  </nav>
  <span class="header-progress" aria-hidden="true"></span>
</header>

<main id="main">
  <?php if ($flashes): ?>
  <div class="container mt-3">
    <?php foreach ($flashes as $f): ?>
    <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show" role="alert">
      <?= e($f['message']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss"></button>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <?= $content ?>
</main>

<?php if ($motion['stickyCta']): ?>
<!-- Mobile quick-contact bar -->
<div class="mobile-cta d-lg-none" aria-label="Quick contact">
  <a href="tel:<?= e(preg_replace('/\\s+/', '', $hotline)) ?>" class="mobile-cta__item"><?= icon('phone', '', 20) ?><span>Call</span></a>
  <a href="<?= e(url('/branches')) ?>" class="mobile-cta__item"><?= icon('map-pin', '', 20) ?><span>Branches</span></a>
  <a href="<?= e(url('/contact')) ?>" class="mobile-cta__item mobile-cta__item--accent"><?= icon('message-square', '', 20) ?><span>Inquiry</span></a>
  <?php if ($softdealzOn): ?><a href="<?= e($softdealzUrl) ?>" target="_blank" rel="noopener" class="mobile-cta__item"><?= icon('shopping-bag', '', 20) ?><span>Shop</span></a><?php endif; ?>
</div>
<?php endif; ?>

<?php if ($motion['marquee']):
$marqueeItems = db_all("SELECT name, icon, note FROM partners ORDER BY sort_order, id");
if ($marqueeItems): ?>
<!-- Marquee band -->
<div class="marquee-band" aria-hidden="true">
  <div class="marquee-track">
    <?php for ($m = 0; $m < 2; $m++): foreach ($marqueeItems as $mi): ?>
    <span class="marquee-item"><?= icon($mi['icon'], '', 18) ?> <?= e($mi['name']) ?></span>
    <?php endforeach; endfor; ?>
  </div>
</div>
<?php endif; endif; ?>

<!-- Footer -->
<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <img src="<?= e(img_src($logoDark)) ?>" alt="<?= e($siteName) ?>" class="footer-logo mb-3" width="200" height="40">
        <p class="footer-text"><?= e($tagline) ?></p>
        <div class="footer-social d-flex gap-2 mt-3">
          <?php foreach (['facebook' => 'social_facebook', 'instagram' => 'social_instagram', 'linkedin' => 'social_linkedin', 'youtube' => 'social_youtube', 'twitter' => 'social_twitter'] as $net => $key): ?>
            <?php $link = trim((string) setting($key, '')); if ($link !== ''): ?>
            <a href="<?= e($link) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($net)) ?>"><?= icon($net, '', 18) ?></a>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-lg-2 col-md-6">
        <h6 class="footer-heading">Explore</h6>
        <ul class="footer-links">
          <?php foreach ($nav as $item): ?>
          <li><a href="<?= e(url($item['href'])) ?>"><?= e($item['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="col-lg-3 col-md-6">
        <h6 class="footer-heading">Our Divisions</h6>
        <ul class="footer-links">
          <li><a href="<?= e(url('/divisions/mobitel-dealer')) ?>">SLT-Mobitel Dealer Network</a></li>
          <li><a href="<?= e(url('/divisions/mobile-distribution')) ?>">Smartphones &amp; Accessories</a></li>
          <li><a href="<?= e(url('/divisions/mpos-solutions')) ?>">mPOS &amp; Merchant Terminals</a></li>
          <li><a href="<?= e(url('/divisions/technical-care')) ?>">Technical Service Lab</a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-md-6">
        <h6 class="footer-heading">Head Office</h6>
        <ul class="footer-contact">
          <li><?= icon('map-pin', '', 16) ?> <?= e($address) ?></li>
          <li><?= icon('phone', '', 16) ?> <a href="tel:<?= e(preg_replace('/\s+/', '', $hotline)) ?>"><?= e($hotline) ?></a></li>
          <li><?= icon('mail', '', 16) ?> <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></li>
          <li><?= icon('clock', '', 16) ?> Mon–Fri 8:00 AM – 6:00 PM</li>
        </ul>
        <form class="newsletter-form mt-3" method="post" action="<?= e(url('/')) ?>">
          <input type="hidden" name="action" value="newsletter">
          <input type="hidden" name="redirect" value="<?= e(current_path()) ?>">
          <?= csrf_field() ?>
          <label class="visually-hidden" for="nl-email">Email for newsletter</label>
          <input id="nl-email" type="email" name="email" class="form-control" placeholder="Email for news &amp; offers" required>
          <button class="btn btn-accent" type="submit" aria-label="Subscribe"><?= icon('send', '', 16) ?></button>
        </form>
      </div>
    </div>
    <hr class="footer-divider">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 footer-bottom">
      <span>© <?= date('Y') ?> <?= e($siteName) ?>. All rights reserved.</span>
      <span class="d-flex gap-3">
        <a href="<?= e(url('/privacy')) ?>">Privacy Policy</a>
        <a href="<?= e(url('/terms')) ?>">Terms of Use</a>
        <a href="<?= e(url('/track')) ?>">Track Inquiry</a>
      </span>
    </div>
  </div>
</footer>

<button class="back-to-top" id="backToTop" aria-label="Back to top"><?= icon('arrow-up', '', 20) ?></button>

<script src="<?= e(asset_versioned('assets/js/bootstrap.bundle.min.js')) ?>" defer></script>
<script src="<?= e(asset_versioned('assets/js/site.js')) ?>" defer></script>
<script src="<?= e(asset_versioned('assets/js/motion.js')) ?>" defer></script>
</body>
</html>
