<?php
declare(strict_types=1);
/** Branches page with interactive Sri Lanka map. Data: $branches, $provinces, $pins */
$title = 'Our Branches | ' . setting('site_name', 'Softrings Group of Companies');
$openCount = 0;
foreach ($branches as $b) { if (branch_live_status($b)['is_open']) $openCount++; }
$mapSvg = (string) file_get_contents(app_config()['paths']['base'] . '/assets/images/sri-lanka-outline.svg');
$detailPins = detail_map_pins($pins);
?>
<section class="page-hero">
  <div class="orb-field" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span></div>
  <div class="container">
    <nav aria-label="Breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Branches</li>
    </ol></nav>
    <h1>Our Branches &amp; Centres</h1>
    <p class="lead"><?= count($branches) ?> locations across Sri Lanka · <strong><?= $openCount ?> open now</strong> (Sri Lanka time)</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <!-- Filters -->
    <form id="branch-filters" class="card mb-4" onsubmit="return false">
      <div class="card-body">
        <div class="row g-3 align-items-end">
          <div class="col-md-5">
            <label class="form-label" for="filter-search">Search</label>
            <input id="filter-search" type="search" class="form-control" placeholder="City, branch name or service…">
          </div>
          <div class="col-md-4">
            <label class="form-label" for="filter-province">Province</label>
            <select id="filter-province" class="form-select">
              <option value="">All Provinces</option>
              <?php foreach ($provinces as $p): ?><option value="<?= e($p) ?>"><?= e($p) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch pt-2">
              <input class="form-check-input" type="checkbox" id="filter-open">
              <label class="form-check-label" for="filter-open">Open now only</label>
            </div>
          </div>
        </div>
      </div>
    </form>

    <div class="row g-4 stagger">
      <!-- Map -->
      <div class="col-lg-5">
        <div class="branch-map-wrap sticky-top" style="top:96px">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="h6 mb-0">Operational Map</h2>
            <span class="small text-muted" id="branch-count"><?= count($branches) ?> locations</span>
          </div>
          <svg class="branch-map" viewBox="0 0 450 793" role="img" aria-label="Map of Sri Lanka showing Softrings locations" style="color:var(--brand)">
            <?= $mapSvg ?>
            <?php foreach ($pins as $pin): $status = branch_live_status(array_merge($pin, $pin)); ?>
            <g class="map-pin <?= e($pin['category']) ?> <?= !empty($pin['is_open']) ? 'is-open' : 'is-closed' ?>" data-branch="<?= e($pin['id']) ?>" tabindex="0" role="button" aria-label="<?= e($pin['name']) ?>">
              <?php if (!empty($pin['spread'])): ?><line class="leader" x1="<?= $pin['tx'] ?>" y1="<?= $pin['ty'] ?>" x2="<?= $pin['x'] ?>" y2="<?= $pin['y'] ?>"/><?php endif; ?>
              <circle class="core" cx="<?= $pin['x'] ?>" cy="<?= $pin['y'] ?>" r="<?= $pin['category'] === 'office' ? 8 : 6 ?>"/>
              <?php if (!empty($pin['show_label'])): ?>
              <text x="<?= $pin['label_x'] ?>" y="<?= $pin['label_y'] ?>" text-anchor="<?= e($pin['label_anchor']) ?>"><?= e($pin['label']) ?></text>
              <?php else: ?>
              <text class="pin-num" x="<?= $pin['x'] ?>" y="<?= $pin['y'] + 3.5 ?>" text-anchor="middle"><?= (int) $pin['number'] ?></text>
              <?php endif; ?>
              <title><?= e($pin['name']) ?> — <?= e($pin['status_label'] ?? '') ?></title>
            </g>
            <?php endforeach; ?>
          </svg>
          <div class="d-flex flex-wrap gap-3 small mt-2">
            <span><span style="color:var(--accent-dark)">●</span> Corporate office</span>
            <span><span style="color:var(--brand)">●</span> Showroom / store</span>
            <span><span style="color:var(--accent)">●</span> Open now</span>
          </div>

          <?php if ($detailPins): ?>
          <div class="corridor-map mt-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <h3 class="h6 mb-0">Greater Colombo Corridor</h3>
              <span class="small text-muted"><?= count($detailPins) ?> locations</span>
            </div>
            <svg class="branch-map corridor-svg" viewBox="0 0 420 380" role="img" aria-label="Zoomed map of the Greater Colombo corridor">
              <defs>
                <linearGradient id="corridorBg" x1="0" y1="0" x2="1" y2="1">
                  <stop offset="0%" stop-color="var(--bg)"/>
                  <stop offset="100%" stop-color="var(--bg-alt)"/>
                </linearGradient>
              </defs>
              <rect width="420" height="380" rx="14" fill="url(#corridorBg)"/>
              <g class="corridor-grid" aria-hidden="true">
                <?php for ($gx = 60; $gx < 420; $gx += 60): ?><line x1="<?= $gx ?>" y1="0" x2="<?= $gx ?>" y2="380"/><?php endfor; ?>
                <?php for ($gy = 60; $gy < 380; $gy += 60): ?><line x1="0" y1="<?= $gy ?>" x2="420" y2="<?= $gy ?>"/><?php endfor; ?>
              </g>
              <text x="14" y="24" class="corridor-title">Western Province · Colombo &amp; Sabaragamuwa corridor</text>
              <line x1="24" y1="360" x2="120" y2="360" class="corridor-scale"/>
              <text x="126" y="364" class="corridor-title">schematic · not to scale</text>
              <?php foreach ($detailPins as $dp): ?>
              <g class="map-pin <?= e($dp['category']) ?> <?= !empty($dp['is_open']) ? 'is-open' : 'is-closed' ?>" data-branch="<?= e($dp['id']) ?>" tabindex="0" role="button" aria-label="<?= e($dp['name']) ?>">
                <circle class="pulse" cx="<?= $dp['dx'] ?>" cy="<?= $dp['dy'] ?>" r="9"/>
                <circle class="core" cx="<?= $dp['dx'] ?>" cy="<?= $dp['dy'] ?>" r="<?= $dp['category'] === 'office' ? 9 : 7 ?>"/>
                <text class="pin-num" x="<?= $dp['dx'] ?>" y="<?= $dp['dy'] + 3.4 ?>" text-anchor="middle"><?= (int) $dp['number'] ?></text>
                <text x="<?= $dp['label_dx'] ?>" y="<?= $dp['dy'] + 4 ?>" text-anchor="<?= e($dp['label_anchor']) ?>"><?= e($dp['city']) ?></text>
                <title><?= e($dp['name']) ?> — <?= e($dp['status_label']) ?></title>
              </g>
              <?php endforeach; ?>
            </svg>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Branch cards -->
      <div class="col-lg-7">
        <div class="row g-3">
          <?php foreach ($branches as $b): $status = branch_live_status($b); $phones = json_decode((string) $b['phones'], true) ?: []; $services = json_decode((string) $b['services'], true) ?: []; ?>
          <div class="col-md-6" data-branch-card data-province="<?= e($b['province']) ?>" data-open="<?= $status['is_open'] ? '1' : '0' ?>" data-search="<?= e(strtolower($b['name'] . ' ' . $b['city'] . ' ' . $b['address'] . ' ' . implode(' ', $services))) ?>">
            <div class="card branch-card h-100" id="branch-<?= e($b['slug']) ?>">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-start gap-2">
                  <h3 class="card-title"><?= e($b['city']) ?></h3>
                  <span class="status <?= $status['is_open'] ? 'open' : 'closed' ?>"><?= $status['is_open'] ? '●' : '○' ?> <?= e($status['short'] ?? $status['label']) ?></span>
                </div>
                <p class="text-muted small mb-2"><?= e($b['name']) ?> · <?= e($b['type']) ?></p>
                <p class="small mb-1"><?= icon('map-pin', '', 14) ?> <?= e($b['address']) ?></p>
                <p class="small phones mb-1"><?= icon('phone', '', 14) ?> <?php foreach ($phones as $i => $ph): ?><?= $i > 0 ? ' · ' : '' ?><a href="tel:<?= e(preg_replace('/\s+/', '', $ph)) ?>"><?= e($ph) ?></a><?php endforeach; ?></p>
                <?php if (!empty($b['email'])): ?><p class="small mb-1"><?= icon('mail', '', 14) ?> <a href="mailto:<?= e($b['email']) ?>"><?= e($b['email']) ?></a></p><?php endif; ?>
                <?php if (!empty($b['hours_label'])): ?><p class="small mb-2"><?= icon('clock', '', 14) ?> <?= e($b['hours_label']) ?></p><?php endif; ?>
                <?php if ($services): ?><div><?php foreach ($services as $s): ?><span class="service-tag"><?= e($s) ?></span><?php endforeach; ?></div><?php endif; ?>
                <div class="mt-3 d-flex gap-2">
                  <a class="btn btn-outline-brand btn-sm" href="<?= e(url('/contact?branch=' . urlencode($b['name']))) ?>">Contact</a>
                  <a class="btn btn-outline-brand btn-sm" href="https://www.google.com/maps/search/?api=1&amp;query=<?= e($b['lat'] . ',' . $b['lng']) ?>" target="_blank" rel="noopener">Directions <?= icon('external-link', '', 13) ?></a>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
