<?php
declare(strict_types=1);
/** Privacy policy. */
$title = 'Privacy Policy | ' . setting('site_name', 'Softrings Group of Companies');
$email = setting('contact_email', 'international@softrings.lk');
?>
<section class="page-hero"><div class="container">
  <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active" aria-current="page">Privacy Policy</li></ol></nav>
  <h1>Privacy Policy</h1>
</div></section>
<section class="section"><div class="container"><div class="row justify-content-center"><div class="col-lg-8 post-body">
  <p><em>Last updated: <?= date('d F Y') ?></em></p>
  <p><?= e(setting('site_name', 'Softrings Group of Companies')) ?> ("we", "our", "the group") respects your privacy. This policy explains what information we collect when you use this website and how we use it.</p>
  <h2 class="h4">Information We Collect</h2>
  <p>When you submit an inquiry, career application or newsletter subscription, we collect the details you provide (name, email, phone, message and any uploaded CV). We also collect basic technical information such as your IP address and browser type for security and analytics.</p>
  <h2 class="h4">How We Use It</h2>
  <p>We use your information to respond to inquiries, process applications, send requested updates, and improve our services. We do not sell your personal information to third parties.</p>
  <h2 class="h4">Cookies</h2>
  <p>This site uses a session cookie to keep you signed in to the admin area and to remember form security tokens. No advertising trackers are used unless configured by the site administrator.</p>
  <h2 class="h4">Your Rights</h2>
  <p>You may request access to, correction of, or deletion of your personal information at any time by contacting us at <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>.</p>
  <h2 class="h4">Contact</h2>
  <p>Questions about this policy? Email <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a> or call <?= e(setting('hotline', '')) ?>.</p>
</div></div></div></section>
