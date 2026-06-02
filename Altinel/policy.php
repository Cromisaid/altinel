<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/lib/functions.php';

$lang = public_lang();
?>
<!doctype html>
<html lang="<?php echo h($lang); ?>">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title><?php echo h(t('policy_title', $lang)); ?> — <?php echo h(SITE_NAME); ?></title>
  <meta name="description" content="<?php echo h(t('policy_text', $lang)); ?>"/>
  <link rel="stylesheet" href="assets/style.css?v=5"/>
</head>
<body>
  <div class="site-bg" aria-hidden="true">
    <div class="bg-slide bg-1"></div>
    <div class="bg-slide bg-2"></div>
    <div class="bg-slide bg-3"></div>
    <div class="bg-slide bg-4"></div>
    <div class="bg-overlay"></div>
    <div class="bg-vignette"></div>
  </div>

  <div class="container">
    <header class="topbar site-header">
      <a class="brand" href="<?php echo h(url_with_lang('./', $lang)); ?>">
        <span class="logo" aria-hidden="true"></span>
        <span>
          <strong><?php echo h(SITE_NAME); ?></strong>
          <small><?php echo h(t('brand_label', $lang)); ?></small>
        </span>
      </a>
      <div class="header-actions">
        <div class="lang-menu" aria-label="<?php echo h(t('lang_switch_aria', $lang)); ?>">
          <?php foreach (available_languages() as $langCode): ?>
            <a class="lang-switch<?php echo $langCode === $lang ? ' active' : ''; ?>" href="<?php echo h(url_with_lang('policy.php', $langCode)); ?>"><?php echo h(strtoupper($langCode)); ?></a>
          <?php endforeach; ?>
        </div>
        <a class="btn" href="<?php echo h(url_with_lang('./', $lang)); ?>"><?php echo h(t('back_to_site', $lang)); ?></a>
      </div>
    </header>

    <div class="card legal-card">
      <div class="inner">
        <h1 class="h1"><?php echo h(t('policy_title', $lang)); ?></h1>
        <p class="sub"><?php echo h(t('policy_text', $lang)); ?></p>

        <div class="notice">
          <strong><?php echo h(t('policy_booking_title', $lang)); ?></strong><br>
          <?php echo h(t('policy_booking_text', $lang)); ?>
        </div>

        <div class="notice">
          <strong><?php echo h(t('policy_availability_title', $lang)); ?></strong><br>
          <?php echo h(t('policy_availability_text', $lang)); ?>
        </div>

        <div class="notice">
          <strong><?php echo h(t('policy_contact_title', $lang)); ?></strong><br>
          <?php echo h(t('policy_contact_text', $lang)); ?> <a href="tel:<?php echo h(str_replace(' ', '', BOOKING_PHONE)); ?>"><?php echo h(BOOKING_PHONE); ?></a>
        </div>
      </div>
    </div>

    <footer class="footer">
      <div>© <?php echo date('Y'); ?> <?php echo h(SITE_NAME); ?> — <?php echo h(t('footer_rights', $lang)); ?></div>
      <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="<?php echo h(url_with_lang('storia.php', $lang)); ?>"><?php echo h(t('menu_story', $lang)); ?></a>
        <a href="<?php echo h(url_with_lang('servizi.php', $lang)); ?>"><?php echo h(t('menu_services', $lang)); ?></a>
        <a href="<?php echo h(url_with_lang('galleria.php', $lang)); ?>"><?php echo h(t('menu_gallery', $lang)); ?></a>
        <a href="<?php echo h(url_with_lang('privacy.php', $lang)); ?>"><?php echo h(t('footer_privacy', $lang)); ?></a>
        <a href="<?php echo h(url_with_lang('policy.php', $lang)); ?>"><?php echo h(t('footer_policy', $lang)); ?></a>
      </div>
    </footer>
  </div>
</body>
</html>
