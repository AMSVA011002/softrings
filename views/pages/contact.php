<?php
declare(strict_types=1);
/** Contact page. Data: $branches, $faqs, $preselectedType, $preselectedBranch */
$title = 'Contact Us | ' . setting('site_name', 'Softrings Group of Companies');
$inquiryTypes = [
    'General Corporate Inquiry',
    'Sub-Dealer / mPOS Onboarding',
    'Enterprise / Bulk Handset Procurement',
    'Authorized SLT-Mobitel Dealer Network',
    'Multi-Brand Smartphones & Accessories Distribution',
    'Softrings mPOS & Digital Merchant Terminals',
    'Technical Service Lab & Customer Care',
];
$hotline = setting('hotline', '+94 71 700 0090');
$kandy = setting('kandy_hotline', '+94 81 222 7417');
$email = setting('contact_email', 'international@softrings.lk');
?>
<section class="page-hero">
  <div class="orb-field" aria-hidden="true"><span class="orb orb--1"></span><span class="orb orb--2"></span></div>
  <div class="container">
    <nav aria-label="Breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Contact</li>
    </ol></nav>
    <h1>Contact Us</h1>
    <p class="lead">Send an inquiry and receive a reference number to track your request.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-5 stagger">
      <!-- Form -->
      <div class="col-lg-7 reveal">
        <div class="card"><div class="card-body">
          <h2 class="card-title">Send an Inquiry</h2>
          <form method="post" action="<?= e(url('/contact')) ?>">
            <input type="hidden" name="action" value="inquiry">
            <?= csrf_field() ?>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label" for="f-name">Full Name *</label><input id="f-name" class="form-control" name="name" required autocomplete="name"></div>
              <div class="col-md-6"><label class="form-label" for="f-email">Email *</label><input id="f-email" type="email" class="form-control" name="email" required autocomplete="email"></div>
              <div class="col-md-6"><label class="form-label" for="f-phone">Phone</label><input id="f-phone" class="form-control" name="phone" autocomplete="tel"></div>
              <div class="col-md-6"><label class="form-label" for="f-type">Nature of Inquiry</label>
                <select id="f-type" class="form-select" name="type">
                  <?php foreach ($inquiryTypes as $t): ?><option<?= strcasecmp($preselectedType, $t) === 0 ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6"><label class="form-label" for="f-branch">Preferred Branch</label>
                <select id="f-branch" class="form-select" name="branch">
                  <?php foreach ($branches as $b): ?><option<?= strcasecmp($preselectedBranch, $b['name']) === 0 ? ' selected' : '' ?>><?= e($b['name']) ?></option><?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6"><label class="form-label" for="f-subject">Subject</label><input id="f-subject" class="form-control" name="subject"></div>
              <div class="col-12"><label class="form-label" for="f-message">Message *</label><textarea id="f-message" class="form-control" name="message" rows="5" required></textarea></div>
              <div class="col-12">
                <button class="btn btn-primary btn-lg" type="submit"><?= icon('send', '', 18) ?> Submit Inquiry</button>
                <p class="text-muted small mt-2 mb-0">You will receive a reference number (e.g. SFT-2026-XXXXX) to track this request.</p>
              </div>
            </div>
          </form>
        </div></div>
      </div>

      <!-- Contact info -->
      <div class="col-lg-5 reveal">
        <div class="card mb-3"><div class="card-body">
          <h2 class="card-title">Head Office</h2>
          <p class="mb-2"><?= icon('map-pin', '', 16) ?> <?= e(setting('address', '')) ?></p>
          <p class="mb-2"><?= icon('phone', '', 16) ?> Hotline <a href="tel:<?= e(preg_replace('/\s+/', '', $hotline)) ?>"><?= e($hotline) ?></a></p>
          <p class="mb-2"><?= icon('phone', '', 16) ?> Central <a href="tel:<?= e(preg_replace('/\s+/', '', $kandy)) ?>"><?= e($kandy) ?></a></p>
          <p class="mb-2"><?= icon('mail', '', 16) ?> <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
          <p class="mb-0"><?= icon('clock', '', 16) ?> Mon–Fri 8:00 AM – 6:00 PM · Sat 8:30 AM – 2:00 PM</p>
        </div></div>
        <div class="card mb-3"><div class="card-body">
          <h2 class="card-title">Already Submitted?</h2>
          <p class="text-muted">Track the status of your inquiry with your reference number.</p>
          <a class="btn btn-outline-brand" href="<?= e(url('/track')) ?>"><?= icon('search', '', 16) ?> Track Inquiry</a>
        </div></div>
        <div class="card"><div class="card-body">
          <h2 class="card-title">Quick Answers</h2>
          <?php foreach (array_slice($faqs, 0, 3) as $i => $faq): ?>
          <div class="faq-item">
            <button type="button" class="faq-q" id="cfq-<?= $i ?>" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="cfa-<?= $i ?>" data-faq-toggle><?= e($faq['question']) ?> <?= icon('chevron-down', '', 16) ?></button>
            <div class="faq-a" id="cfa-<?= $i ?>"<?= $i === 0 ? '' : ' hidden' ?>><?= e($faq['answer']) ?></div>
          </div>
          <?php endforeach; ?>
        </div></div>
      </div>
    </div>
  </div>
</section>
