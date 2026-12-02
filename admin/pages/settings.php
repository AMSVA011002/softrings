<?php
declare(strict_types=1);
/** Settings. Data: $tab, $tabs */
$tabLabels = [
    'general' => 'General', 'branding' => 'Logos & Branding', 'theme' => 'Colour Theme',
    'contact' => 'Contact', 'social' => 'Social Links', 'softdealz' => 'softdealz.lk',
    'seo' => 'SEO', 'home' => 'Home Content',
];
$presets = theme_presets();
$fonts = [
    "'Plus Jakarta Sans', system-ui, sans-serif" => 'Plus Jakarta Sans',
    "'Inter', system-ui, sans-serif" => 'Inter',
    "'Sora', system-ui, sans-serif" => 'Sora',
    "'Manrope', system-ui, sans-serif" => 'Manrope',
    "'Outfit', system-ui, sans-serif" => 'Outfit',
    "system-ui, sans-serif" => 'System UI',
];
function color_field(string $key, string $label): void
{
    $value = setting($key, '#000000');
    echo '<div class="mb-3"><label class="form-label" for="' . e($key) . '">' . e($label) . '</label>'
        . '<div class="color-field"><input type="color" id="' . e($key) . '-picker" value="' . e($value) . '" data-theme-var="' . e($key) . '">'
        . '<input type="text" class="form-control" id="' . e($key) . '" name="' . e($key) . '" value="' . e($value) . '" data-theme-var="' . e($key) . '"></div></div>';
}
function text_field(string $key, string $label, string $placeholder = '', string $type = 'text'): void
{
    echo '<div class="mb-3"><label class="form-label" for="' . e($key) . '">' . e($label) . '</label>'
        . '<input type="' . e($type) . '" class="form-control" id="' . e($key) . '" name="' . e($key) . '" value="' . e(setting($key, '')) . '" placeholder="' . e($placeholder) . '"></div>';
}
function textarea_field(string $key, string $label, int $rows = 3): void
{
    echo '<div class="mb-3"><label class="form-label" for="' . e($key) . '">' . e($label) . '</label>'
        . '<textarea class="form-control" id="' . e($key) . '" name="' . e($key) . '" rows="' . $rows . '">' . e(setting($key, '')) . '</textarea></div>';
}
?>
<ul class="nav nav-pills mb-4 flex-wrap gap-1">
  <?php foreach ($tabs as $t): ?>
  <li class="nav-item"><a class="nav-link<?= $tab === $t ? ' active' : '' ?>" href="<?= e(url('/admin/settings?tab=' . $t)) ?>"><?= e($tabLabels[$t]) ?></a></li>
  <?php endforeach; ?>
</ul>

<?php if ($tab === 'theme'): ?>
<div class="admin-card mb-4"><div class="card-header">Preset Themes</div><div class="card-body">
  <p class="text-muted">Pick a preset to apply it instantly, then fine-tune individual colours below. Changes preview live on this page.</p>
  <div class="row g-3">
    <?php foreach ($presets as $key => $preset): $v = $preset['values']; ?>
    <div class="col-6 col-md-4 col-lg-2">
      <form method="post" action="<?= e(url('/admin/settings?tab=theme')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="preset" value="<?= e($key) ?>">
        <button type="submit" class="preset-swatch" title="Apply <?= e($preset['label']) ?>">
          <span class="sw" style="background:linear-gradient(120deg,<?= e($v['theme_primary_dark']) ?>,<?= e($v['theme_primary']) ?> 60%,<?= e($v['theme_accent']) ?>)"></span>
        </button>
      </form>
      <div class="text-center small mt-1"><?= e($preset['label']) ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<div class="admin-card"><div class="card-header"><?= e($tabLabels[$tab]) ?></div><div class="card-body">
<form method="post" action="<?= e(url('/admin/settings?tab=' . $tab)) ?>" enctype="multipart/form-data"<?= $tab === 'theme' ? ' id="theme-form"' : '' ?>>
  <?= csrf_field() ?>

  <?php if ($tab === 'general'): ?>
    <?php text_field('site_name', 'Site Name'); ?>
    <?php text_field('site_tagline', 'Tagline'); ?>
    <?php textarea_field('site_description', 'Site Description (SEO)'); ?>
    <?php text_field('site_url', 'Site URL', 'https://www.softrings.lk'); ?>
    <?php text_field('admin_email', 'Admin / Contact Email'); ?>
    <?php text_field('founded_year', 'Founded Year'); ?>

  <?php elseif ($tab === 'branding'): ?>
    <?php text_field('logo_text', 'Logo Text'); ?>
    <?php foreach (['logo_light' => 'Logo for Light Backgrounds', 'logo_dark' => 'Logo for Dark Backgrounds', 'favicon' => 'Favicon'] as $key => $label): ?>
    <div class="mb-4">
      <label class="form-label" for="<?= e($key) ?>"><?= e($label) ?></label>
      <div class="d-flex align-items-center gap-3">
        <img src="<?= e(img_src(setting($key, ''))) ?>" alt="" style="height:44px;width:auto;border:1px solid var(--border);border-radius:8px;padding:4px;background:#fff">
        <input type="file" class="form-control" id="<?= e($key) ?>" name="<?= e($key) ?>" accept="image/*">
      </div>
      <div class="form-text">Current: <?= e(setting($key, '')) ?></div>
    </div>
    <?php endforeach; ?>

  <?php elseif ($tab === 'theme'): ?>
    <div class="row g-3">
      <div class="col-md-6">
        <?php color_field('theme_primary', 'Primary Colour'); ?>
        <?php color_field('theme_primary_dark', 'Primary Dark'); ?>
        <?php color_field('theme_primary_light', 'Primary Light'); ?>
        <?php color_field('theme_accent', 'Accent Colour'); ?>
        <?php color_field('theme_accent_dark', 'Accent Dark'); ?>
        <?php color_field('theme_sky', 'Sky / Highlight'); ?>
      </div>
      <div class="col-md-6">
        <?php color_field('theme_bg', 'Background'); ?>
        <?php color_field('theme_bg_alt', 'Alt Background'); ?>
        <?php color_field('theme_text', 'Text Colour'); ?>
        <?php color_field('theme_text_muted', 'Muted Text'); ?>
        <?php color_field('theme_border', 'Border Colour'); ?>
      </div>
    </div>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label" for="theme_heading_font">Heading Font</label>
        <select class="form-select" id="theme_heading_font" name="theme_heading_font">
          <?php foreach ($fonts as $val => $label): ?><option value="<?= e($val) ?>"<?= setting('theme_heading_font') === $val ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="theme_body_font">Body Font</label>
        <select class="form-select" id="theme_body_font" name="theme_body_font">
          <?php foreach ($fonts as $val => $label): ?><option value="<?= e($val) ?>"<?= setting('theme_body_font') === $val ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="theme_radius">Corner Radius (px)</label>
        <input type="number" min="0" max="32" class="form-control" id="theme_radius" name="theme_radius" value="<?= e(setting('theme_radius', '14')) ?>" data-theme-var="theme_radius">
      </div>
    </div>

    <hr class="my-4">
    <h3 class="h6 mb-3">Animations &amp; Experience</h3>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label" for="anim_level">Animation Intensity</label>
        <select class="form-select" id="anim_level" name="anim_level">
          <?php foreach (['off' => 'Off (fastest)', 'subtle' => 'Subtle', 'standard' => 'Standard', 'cinematic' => 'Cinematic'] as $val => $label): ?>
          <option value="<?= e($val) ?>"<?= setting('anim_level', 'standard') === $val ? ' selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
        <div class="form-text">Controls reveals, parallax, counters and hero effects.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="hero_overlay">Hero Image Overlay</label>
        <select class="form-select" id="hero_overlay" name="hero_overlay">
          <?php foreach (['light' => 'Light', 'medium' => 'Medium', 'strong' => 'Strong'] as $val => $label): ?>
          <option value="<?= e($val) ?>"<?= setting('hero_overlay', 'medium') === $val ? ' selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="loader_label">Loading Screen Text</label>
        <input class="form-control" id="loader_label" name="loader_label" value="<?= e(setting('loader_label', 'Loading the Softrings experience')) ?>">
      </div>
    </div>
    <div class="row g-3 mt-1">
      <?php
      $toggles = [
          'theme_animations' => 'Scroll animations & reveals',
          'theme_loader' => 'Branded loading screen',
          'theme_cursor' => 'Custom cursor glow (desktop)',
          'theme_scrollbar' => 'Custom scroll progress bar',
          'theme_marquee' => 'Partner logo marquee',
          'nav_sticky' => 'Sticky header with hide-on-scroll',
          'back_to_top' => 'Back-to-top button',
          'sticky_cta' => 'Mobile sticky call / chat bar',
      ];
      foreach ($toggles as $key => $label): ?>
      <div class="col-md-6 col-xl-3">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="<?= e($key) ?>" name="<?= e($key) ?>" value="1"<?= setting_bool($key, true) ? ' checked' : '' ?>>
          <label class="form-check-label" for="<?= e($key) ?>"><?= e($label) ?></label>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  <?php elseif ($tab === 'contact'): ?>
    <?php text_field('contact_email', 'Contact Email'); ?>
    <?php text_field('contact_phone', 'Contact Phone'); ?>
    <?php text_field('hotline', 'Hotline'); ?>
    <?php text_field('kandy_hotline', 'Central / Kandy Hotline'); ?>
    <?php text_field('address', 'Head Office Address'); ?>
    <?php text_field('whatsapp', 'WhatsApp Number (international format)'); ?>

  <?php elseif ($tab === 'social'): ?>
    <?php text_field('social_facebook', 'Facebook URL'); ?>
    <?php text_field('social_instagram', 'Instagram URL'); ?>
    <?php text_field('social_linkedin', 'LinkedIn URL'); ?>
    <?php text_field('social_youtube', 'YouTube URL'); ?>
    <?php text_field('social_twitter', 'X (Twitter) URL'); ?>

  <?php elseif ($tab === 'softdealz'): ?>
    <div class="form-check form-switch mb-3">
      <input class="form-check-input" type="checkbox" id="softdealz_enabled" name="softdealz_enabled" value="1"<?= setting_bool('softdealz_enabled', true) ? ' checked' : '' ?>>
      <label class="form-check-label" for="softdealz_enabled">Show softdealz.lk on the website</label>
    </div>
    <?php text_field('softdealz_url', 'Marketplace URL'); ?>
    <?php text_field('softdealz_title', 'Banner Title'); ?>
    <?php textarea_field('softdealz_text', 'Banner Text'); ?>

  <?php elseif ($tab === 'seo'): ?>
    <?php text_field('meta_title', 'Meta Title'); ?>
    <?php textarea_field('meta_description', 'Meta Description'); ?>
    <?php text_field('google_analytics', 'Google Analytics ID (e.g. G-XXXXXXX)'); ?>

  <?php elseif ($tab === 'home'): ?>
    <div class="row g-3">
      <div class="col-md-3"><?php text_field('stat_years', 'Stat: Years'); ?></div>
      <div class="col-md-3"><?php text_field('stat_centers', 'Stat: Centres'); ?></div>
      <div class="col-md-3"><?php text_field('stat_entities', 'Stat: Entities'); ?></div>
      <div class="col-md-3"><?php text_field('stat_brands', 'Stat: Brands'); ?></div>
    </div>
    <?php text_field('about_heading', 'About Heading'); ?>
    <?php textarea_field('about_text', 'About Text', 4); ?>
    <?php textarea_field('charter_quote', 'Charter Quote', 3); ?>
    <?php textarea_field('vision', 'Vision', 3); ?>
    <?php textarea_field('mission', 'Mission', 3); ?>
  <?php endif; ?>

  <button class="btn btn-primary" type="submit"><?= icon('save', '', 16) ?> Save Settings</button>
</form>
</div></div>
