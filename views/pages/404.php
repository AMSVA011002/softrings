<?php
declare(strict_types=1);
/** 404 page. */
$title = 'Page Not Found | ' . setting('site_name', 'Softrings Group of Companies');
?>
<section class="not-found">
  <div class="container">
    <div class="big">404</div>
    <h1 class="section-title">Page Not Found</h1>
    <p class="lead">The page you are looking for may have moved or no longer exists.</p>
    <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
      <a class="btn btn-primary" href="<?= e(url('/')) ?>">Back to Home</a>
      <a class="btn btn-outline-brand" href="<?= e(url('/contact')) ?>">Contact Us</a>
    </div>
  </div>
</section>
