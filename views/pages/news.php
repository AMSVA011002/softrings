<?php
declare(strict_types=1);
/** News list. Data: $posts, $pager */
$title = 'News & Updates | ' . setting('site_name', 'Softrings Group of Companies');
?>
<section class="page-hero">
  <div class="orb-field" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span></div>
  <div class="container">
    <nav aria-label="Breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">News</li>
    </ol></nav>
    <h1>News &amp; Updates</h1>
    <p class="lead">Announcements, awards and stories from the Softrings Group.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (!$posts): ?>
    <p class="text-muted text-center">No news published yet.</p>
    <?php else: ?>
    <div class="row g-4 stagger">
      <?php foreach ($posts as $post): ?>
      <div class="col-md-6 col-lg-4 reveal">
        <article class="card h-100">
          <?php if (!empty($post['image'])): ?><?= picture($post['image'], $post['title'], 'card-img-top', true) ?><?php endif; ?>
          <div class="card-body">
            <div class="d-flex justify-content-between small text-muted mb-2">
              <span class="badge" style="background:var(--brand)"><?= e($post['category']) ?></span>
              <span><?= fmt_date($post['published_at']) ?></span>
            </div>
            <h2 class="card-title"><a href="<?= e(url('/news/' . $post['slug'])) ?>" class="text-reset"><?= e($post['title']) ?></a></h2>
            <p class="text-muted"><?= e(excerpt((string) $post['excerpt'], 150)) ?></p>
            <a class="btn btn-outline-brand btn-sm" href="<?= e(url('/news/' . $post['slug'])) ?>">Read more <?= icon('arrow-right', '', 14) ?></a>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="mt-5"><?= $pager ?></div>
    <?php endif; ?>
  </div>
</section>
