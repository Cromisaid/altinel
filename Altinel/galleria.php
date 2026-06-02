<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/lib/functions.php';
session_start();
$lang = public_lang();
$pageTexts = json_decode('{"it": {"eyebrow": "Galleria", "title": "Galleria", "intro": "Alcune immagini degli spazi di Al Tinèl, interni ed esterni."}, "en": {"eyebrow": "Gallery", "title": "Gallery", "intro": "A few images of the indoor and outdoor spaces of Al Tinèl."}, "fr": {"eyebrow": "Galerie", "title": "Galerie", "intro": "Quelques images des espaces intérieurs et extérieurs de Al Tinèl."}, "de": {"eyebrow": "Galerie", "title": "Galerie", "intro": "Einige Bilder der Innen- und Außenbereiche von Al Tinèl."}}', true);
$p = $pageTexts[$lang] ?? $pageTexts['it'];
?>
<!doctype html>
<html lang="<?php echo h($lang); ?>">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title><?php echo h($p['title']); ?> — <?php echo h(SITE_NAME); ?></title>
  <meta name="description" content="<?php echo h($p['intro']); ?>"/>
  <link rel="stylesheet" href="assets/style.css?v=7"/>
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

  <div class="container" id="top">
    <header class="topbar site-header">
<div class="brand-wrap">
  <a class="brand" href="<?php echo h(url_with_lang('./', $lang)); ?>" aria-label="<?php echo h(SITE_NAME); ?>">
    <img src="assets/images/logo.png" alt="Al Tinèl" class="logo-img">
  </a>
</div>

      <nav class="main-nav" aria-label="Main navigation">
        <a href="<?php echo h(url_with_lang('./', $lang)); ?>"><?php echo h(t('menu_home', $lang)); ?></a>
        <a href="<?php echo h(url_with_lang('./', $lang)); ?>#booking"><?php echo h(t('menu_calendar', $lang)); ?></a>
        <a href="<?php echo h(url_with_lang('servizi.php', $lang)); ?>"><?php echo h(t('menu_services', $lang)); ?></a>
        <a href="<?php echo h(url_with_lang('galleria.php', $lang)); ?>"><?php echo h(t('menu_gallery', $lang)); ?></a>
        <a href="<?php echo h(url_with_lang('storia.php', $lang)); ?>"><?php echo h(t('menu_history', $lang)); ?></a>
      </nav>

      <div class="header-actions">
        <div class="lang-links">
          <?php foreach (['it' => 'IT', 'en' => 'EN', 'fr' => 'FR', 'de' => 'DE'] as $langCode => $langLabel): ?>
            <a class="lang-switch<?php echo $lang === $langCode ? ' active' : ''; ?>" href="<?php echo h(url_with_lang(basename($_SERVER['PHP_SELF']), $langCode)); ?>"><?php echo h($langLabel); ?></a>
          <?php endforeach; ?>
        </div>
        <a class="btn" href="tel:<?php echo h(str_replace(' ', '', BOOKING_PHONE)); ?>"><?php echo h(t('menu_call', $lang)); ?></a>
        <a class="btn primary" href="<?php echo h(url_with_lang('./', $lang)); ?>#booking"><?php echo h(t('menu_book', $lang)); ?></a>
      </div>
    </header>

    <main class="page-stack">
      <section class="hero-panel intro-card page-intro">
        <div class="intro-copy">
          <span class="eyebrow"><?php echo h($p['eyebrow']); ?></span>
          <h1 class="h1"><?php echo h($p['title']); ?></h1>
          <p class="sub hero-sub"><?php echo h($p['intro']); ?></p>
        </div>
      </section>

      <section class="card">
        <div class="inner">
          <div class="photo-grid">
            <?php foreach ([
              'assets/images/home1.jpeg',
              'assets/images/home2.jpeg',
              'assets/images/home3.jpeg',
              'assets/images/home4.jpeg',
            ] as $photo): ?>
              <figure class="photo-card">
                <img src="<?php echo h($photo); ?>" alt="<?php echo h(SITE_NAME); ?>">
              </figure>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

    </main>

    <footer class="footer">
      <div>© <?php echo date('Y'); ?> <?php echo h(SITE_NAME); ?> — <?php echo h(t('footer_rights', $lang)); ?></div>
      <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="<?php echo h(url_with_lang('privacy.php', $lang)); ?>"><?php echo h(t('footer_privacy', $lang)); ?></a>
        <a href="<?php echo h(url_with_lang('policy.php', $lang)); ?>"><?php echo h(t('footer_policy', $lang)); ?></a>
      </div>
    </footer>
  </div>
</body>
</html>
