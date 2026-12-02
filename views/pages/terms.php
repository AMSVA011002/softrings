<?php
declare(strict_types=1);
/** Terms of use. */
$title = 'Terms of Use | ' . setting('site_name', 'Softrings Group of Companies');
$email = setting('contact_email', 'international@softrings.lk');
?>
<section class="page-hero"><div class="container">
  <nav aria-label="Breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active" aria-current="page">Terms of Use</li></ol></nav>
  <h1>Terms of Use</h1>
</div></section>
<section class="section"><div class="container"><div class="row justify-content-center"><div class="col-lg-8 post-body">
  <p><em>Last updated: <?= date('d F Y') ?></em></p>
  <p>By using this website you agree to these terms. If you do not agree, please do not use the site.</p>
  <h2 class="h4">Website Content</h2>
  <p>Content on this site — including text, images, logos and the Softrings name — belongs to <?= e(setting('site_name', 'Softrings Group of Companies')) ?> and may not be reproduced without permission. Information is provided in good faith but may change without notice.</p>
  <h2 class="h4">Third-Party Links</h2>
  <p>This site links to third-party services such as softdealz.lk. We are not responsible for the content, pricing or availability of third-party sites.</p>
  <h2 class="h4">Inquiries &amp; Applications</h2>
  <p>Submitting an inquiry or application does not create a contract. Reference numbers are for tracking only. Product availability, pricing and warranty terms are confirmed by our team.</p>
  <h2 class="h4">Liability</h2>
  <p>To the extent permitted by law, the group is not liable for loss arising from use of this website or reliance on its content.</p>
  <h2 class="h4">Contact</h2>
  <p>Questions about these terms? Email <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>.</p>
</div></div></div></section>
