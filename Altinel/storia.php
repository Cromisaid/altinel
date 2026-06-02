<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/lib/functions.php';
session_start();
$lang = public_lang();
$pageTexts = json_decode('{"it": {"eyebrow": "Storia", "title": "Storia", "intro": "Al Tinèl nasce come spazio accogliente e autentico nel cuore del Moesano, pensato per ospitare eventi, incontri e momenti condivisi in una location curata e versatile.", "p1": "Il progetto valorizza un luogo dal carattere locale, con ambienti interni ed esterni adatti sia a momenti conviviali sia a riunioni e attività organizzate.", "p2": "Oggi Al Tinèl unisce atmosfera, funzionalità e semplicità di prenotazione: una location raccolta, con cucina, tavoli, area esterna e servizi pensati per eventi privati e piccoli gruppi."}, "en": {"eyebrow": "History", "title": "History", "intro": "Al Tinèl was created as a welcoming and authentic space in the heart of the Moesano, designed for events, meetings and shared moments in a carefully curated venue.", "p1": "The project enhances a place with local character, offering indoor and outdoor areas suitable for convivial gatherings as well as meetings and organized activities.", "p2": "Today Al Tinèl combines atmosphere, functionality and easy booking: a refined venue with kitchen, tables, outdoor area and services designed for private events and small groups."}, "fr": {"eyebrow": "Histoire", "title": "Histoire", "intro": "Al Tinèl est né comme un espace accueillant et authentique au cœur du Moesano, pensé pour accueillir des événements, des réunions et des moments partagés dans un lieu soigné.", "p1": "Le projet valorise un lieu au caractère local, avec des espaces intérieurs et extérieurs adaptés aussi bien aux moments conviviaux qu’aux réunions et activités organisées.", "p2": "Aujourd’hui, Al Tinèl réunit atmosphère, fonctionnalité et simplicité de réservation : un lieu élégant avec cuisine, tables, espace extérieur et services pensés pour des événements privés et de petits groupes."}, "de": {"eyebrow": "Geschichte", "title": "Geschichte", "intro": "Al Tinèl entstand als einladender und authentischer Ort im Herzen des Moesano – gedacht für Veranstaltungen, Treffen und gemeinsame Momente in einer sorgfältig gestalteten Location.", "p1": "Das Projekt wertet einen Ort mit lokalem Charakter auf und bietet Innen- und Außenbereiche, die sich sowohl für gesellige Anlässe als auch für Besprechungen und organisierte Aktivitäten eignen.", "p2": "Heute verbindet Al Tinèl Atmosphäre, Funktionalität und einfache Buchung: eine gepflegte Location mit Küche, Tischen, Außenbereich und Leistungen für private Events und kleine Gruppen."}}', true);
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
          <p class="sub"><?php echo h($p['p1']); ?></p>
          <p class="sub"><?php echo h($p['p2']); ?></p>
        </div>
      </section>

      <section class="card">
        <div class="inner">
          <div class="photo-grid">
            <?php foreach ([
              'assets/images/home1.jpeg',
              'assets/images/home3.jpeg'
            ] as $photo): ?>
              <div class="photo-card">
                <img src="<?php echo h($photo); ?>" alt="<?php echo h(SITE_NAME); ?>">
              </div>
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
