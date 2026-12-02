<?php
declare(strict_types=1);
/** Post detail. Data: $post, $related */
$title = $post['title'] . ' | Softrings Group';
$meta_description = excerpt((string) $post['excerpt'], 160);
?>
<section class="page-hero">
  <div class="orb-field" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span></div>
  <div class="container">
    <nav aria-label="Breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?= e(url('/news')) ?>">News</a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= e(excerpt($post['title'], 40)) ?></li>
    </ol></nav>
    <span class="badge mb-2" style="background:var(--accent)"><?= e($post['category']) ?></span>
    <h1><?= e($post['title']) ?></h1>
    <p class="lead mb-0"><?= icon('calendar', '', 16) ?> <?= fmt_date($post['published_at'], 'd F Y') ?> · <?= icon('eye', '', 16) ?> <?= number_format((int) $post['views']) ?> views</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <?php if (!empty($post['image'])): ?><?= picture($post['image'], $post['title'], 'post-hero-img mb-4', false, 'high') ?><?php endif; ?>
        <div class="post-body"><?= e_html($post['body']) ?></div>
        <hr class="my-4">
        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-outline-brand" href="<?= e(url('/news')) ?>"><?= icon('arrow-left', '', 16) ?> All news</a>
          <button class="btn btn-outline-brand" type="button" onclick="navigator.clipboard&&navigator.clipboard.writeText(location.href);this.textContent='Link copied ✓'"><?= icon('link', '', 16) ?> Copy link</button>
        </div>
      </div>
    </div>

    <?php if ($related): ?>
    <h2 class="section-title mt-5">Related Stories</h2>
    <div class="row g-4 stagger">
      <?php foreach ($related as $r): ?>
      <div class="col-md-4">
        <article class="card h-100">
          <?php if (!empty($r['image'])): ?><?= picture($r['image'], $r['title'], 'card-img-top', true) ?><?php endif; ?>
          <div class="card-body">
            <div class="small text-muted mb-2"><?= fmt_date($r['published_at']) ?></div>
            <h3 class="card-title"><a href="<?= e(url('/news/' . $r['slug'])) ?>" class="text-reset"><?= e($r['title']) ?></a></h3>
            <a class="btn btn-outline-brand btn-sm" href="<?= e(url('/news/' . $r['slug'])) ?>">Read more <?= icon('arrow-right', '', 14) ?></a>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
