<?php
declare(strict_types=1);
/** SoftDealz showcase page. */
$title = 'softdealz.lk — Softrings Group Online Marketplace';
$softdealzUrl = setting('softdealz_url', 'https://softdealz.lk');
$categories = [
    ['icon' => 'smartphone', 'name' => 'Electronics & Technology', 'desc' => 'Latest smartphones, tablets, audio and gadgets from authorised brands.'],
    ['icon' => 'home', 'name' => 'Home Appliances', 'desc' => 'Kitchen and home essentials — mixers, air fryers, cookers and more.'],
    ['icon' => 'shopping-bag', 'name' => 'Fashion & Clothing', 'desc' => 'Trending styles for men, women and kids, updated weekly.'],
    ['icon' => 'footprints', 'name' => 'Shoes & Footwear', 'desc' => 'Comfortable, durable footwear for every occasion.'],
    ['icon' => 'briefcase', 'name' => 'Bags, Luggage & Travel', 'desc' => 'Travel-ready bags and luggage built to last.'],
    ['icon' => 'sparkles', 'name' => 'Beauty & Personal Care', 'desc' => 'Genuine cosmetics and personal care essentials.'],
];
$featured = [
    ['name' => 'HONOR X8d 8GB + 256GB', 'price' => 'LKR 131,115'],
    ['name' => 'Samsung Galaxy A17 5G 8GB/128GB', 'price' => 'LKR 121,192'],
    ['name' => 'Geepas 3-in-1 Stand Mixer', 'price' => 'LKR 124,377'],
    ['name' => 'Samsung Galaxy A07 6GB/128GB', 'price' => 'LKR 78,869'],
    ['name' => 'Infinix HOT 70 4GB/128GB', 'price' => 'LKR 75,142'],
    ['name' => 'HONOR X5d Plus 4GB/128GB', 'price' => 'LKR 50,183', 'was' => 'LKR 55,175'],
    ['name' => 'Geepas 11L Dual Basket Air Fryer', 'price' => 'LKR 49,751'],
    ['name' => 'Infinix Smart 20 4GB/64GB', 'price' => 'LKR 48,253'],
];
?>
<section class="page-hero">
  <div class="orb-field" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span></div>
  <div class="container">
    <nav aria-label="Breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">softdealz.lk</li>
    </ol></nav>
    <h1>softdealz.lk</h1>
    <p class="lead">The Softrings Group online marketplace — operated by Softrings Ecommerce (Pvt) Ltd.</p>
    <a class="btn btn-accent btn-lg mt-2" href="<?= e($softdealzUrl) ?>" target="_blank" rel="noopener">Shop Now <?= icon('external-link', '', 18) ?></a>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-5 align-items-center mb-5 stagger">
      <div class="col-lg-6 reveal">
        <span class="eyebrow">A New Venture by Softrings Group</span>
        <h2 class="section-title">Connecting Businesses, Creating Opportunities</h2>
        <p class="lead">softdealz.lk brings the Softrings promise — genuine products, trusted service and island-wide delivery — to online shopping. From the latest smartphones to home appliances and fashion, shop with confidence from the group Sri Lanka has trusted since 2000.</p>
        <ul class="list-unstyled mt-3">
          <li class="d-flex gap-2 mb-2"><span style="color:var(--accent-dark)"><?= icon('check-circle-2', '', 20) ?></span> Genuine products with warranty</li>
          <li class="d-flex gap-2 mb-2"><span style="color:var(--accent-dark)"><?= icon('check-circle-2', '', 20) ?></span> Island-wide delivery</li>
          <li class="d-flex gap-2 mb-2"><span style="color:var(--accent-dark)"><?= icon('check-circle-2', '', 20) ?></span> Backed by the Softrings Group</li>
        </ul>
      </div>
      <div class="col-lg-6 reveal">
        <?= picture('assets/images/hero-corporate.jpg', 'softdealz.lk online marketplace by Softrings Group', 'rounded w-100', true) ?>
      </div>
    </div>

    <h2 class="section-title text-center mb-4">Shop by Category</h2>
    <div class="row g-4 mb-5 stagger">
      <?php foreach ($categories as $c): ?>
      <div class="col-md-6 col-lg-4 reveal">
        <a class="card division-card h-100 text-reset" href="<?= e($softdealzUrl) ?>" target="_blank" rel="noopener" style="text-decoration:none">
          <div class="card-body">
            <div class="card-icon"><?= icon($c['icon'], '', 24) ?></div>
            <h3 class="card-title"><?= e($c['name']) ?></h3>
            <p class="text-muted mb-0"><?= e($c['desc']) ?></p>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>

    <h2 class="section-title text-center mb-4">Featured Deals</h2>
    <div class="row g-3">
      <?php foreach ($featured as $f): ?>
      <div class="col-6 col-md-4 col-lg-3 reveal">
        <div class="card h-100"><div class="card-body text-center">
          <div class="d-grid place-items-center mb-3" style="height:5rem;border-radius:var(--radius);background:var(--bg-alt);color:var(--brand)"><?= icon('smartphone', '', 34) ?></div>
          <h3 class="h6"><?= e($f['name']) ?></h3>
          <div class="fw-bold" style="color:var(--brand)"><?= e($f['price']) ?></div>
          <?php if (!empty($f['was'])): ?><div class="text-muted small"><s><?= e($f['was']) ?></s></div><?php endif; ?>
        </div></div>
      </div>
      <?php endforeach; ?>
    </div>
    <p class="text-center text-muted small mt-3">Prices shown are indicative. Visit <a href="<?= e($softdealzUrl) ?>" target="_blank" rel="noopener">softdealz.lk</a> for live pricing and availability.</p>
    <div class="text-center mt-4">
      <a class="btn btn-accent btn-lg" href="<?= e($softdealzUrl) ?>" target="_blank" rel="noopener">Visit softdealz.lk <?= icon('external-link', '', 18) ?></a>
    </div>
  </div>
</section>
