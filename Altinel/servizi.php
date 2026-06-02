<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/lib/functions.php';
session_start();
$lang = public_lang();
$pageTexts = json_decode('{"it": {"eyebrow": "Servizi e Prezzi", "title": "Servizi e Prezzi", "intro": "Dettagli di affitto, servizi inclusi, extra e condizioni di utilizzo di Al Tinèl.", "full_title": "Giornata intera — intera location", "full_desc": "Compreso: tavoli, cassa della musica, griglia, cucina, TV per riunioni, Wi‑Fi, riscaldamento e luce.", "outer_title": "Giornata intera — area esterna", "outer_desc": "Compreso: tavoli, cassa della musica, griglia, cucina, Wi‑Fi e luce.", "custom": "Vengono allestite offerte personalizzate su richiesta.", "extra_title": "Servizi aggiuntivi", "extra1": "Pulizia finale completa", "extra2": "Pulizia finale solo esterno", "rules_title": "Condizioni di utilizzo", "rules": ["Utilizzo dello spazio: il luogo è concesso esclusivamente per l’evento concordato; qualsiasi utilizzo diverso deve essere autorizzato dal proprietario.", "Responsabilità: l’affittuario è responsabile di eventuali danni a struttura, attrezzature e arredi durante il periodo di utilizzo.", "Pulizia e riconsegna: lo spazio deve essere riconsegnato in buono stato; eventuali costi per pulizia straordinaria e smaltimento rifiuti saranno addebitati.", "Sicurezza e capienza: è obbligatorio rispettare la capienza e le normative vigenti in materia di sicurezza e ordine pubblico.", "Rumore e rispetto del vicinato: è vietato arrecare disturbo con musica o rumori oltre gli orari consentiti.", "Modifiche e installazioni: non è consentito modificare la struttura o installare attrezzature senza autorizzazione del proprietario.", "Pagamenti e cauzione: il canone e l’eventuale cauzione vengono definiti al momento della prenotazione."], "contact_title": "Prenotazioni / Informazioni"}, "en": {"eyebrow": "Services & Prices", "title": "Services & Prices", "intro": "Rental details, included services, extras and usage conditions for Al Tinèl.", "full_title": "Full day — entire venue", "full_desc": "Included: tables, music speaker, grill, kitchen, TV for meetings, Wi‑Fi, heating and lighting.", "outer_title": "Full day — outdoor area", "outer_desc": "Included: tables, music speaker, grill, kitchen, Wi‑Fi and lighting.", "custom": "Custom offers can be arranged on request.", "extra_title": "Additional services", "extra1": "Final cleaning complete", "extra2": "Final cleaning outdoor only", "rules_title": "Terms of use", "rules": ["Use of the space: the venue is granted exclusively for the agreed event; any different use must be authorized by the owner.", "Liability: the renter is responsible for any damage to the structure, equipment and furnishings during the period of use.", "Cleaning and return: the space must be returned in good condition; any extra cleaning or waste disposal costs will be charged.", "Safety and capacity: the maximum capacity and all applicable safety and public order regulations must be respected.", "Noise and neighborhood: disturbing the surroundings with music or noise beyond permitted hours is forbidden.", "Changes and installations: modifying the structure or installing equipment without the owner\'s authorization is not allowed.", "Payments and deposit: the fee and any deposit are defined at the time of booking."], "contact_title": "Bookings / Information"}, "fr": {"eyebrow": "Services et Prix", "title": "Services et Prix", "intro": "Détails de location, services inclus, extras et conditions d’utilisation de Al Tinèl.", "full_title": "Journée entière — lieu complet", "full_desc": "Compris : tables, sono, grill, cuisine, TV pour réunions, Wi‑Fi, chauffage et lumière.", "outer_title": "Journée entière — espace extérieur", "outer_desc": "Compris : tables, sono, grill, cuisine, Wi‑Fi et lumière.", "custom": "Des offres personnalisées sont proposées sur demande.", "extra_title": "Services supplémentaires", "extra1": "Nettoyage final complet", "extra2": "Nettoyage final extérieur seulement", "rules_title": "Conditions d’utilisation", "rules": ["Utilisation de l’espace : le lieu est concédé exclusivement pour l’événement convenu ; tout autre usage doit être autorisé par le propriétaire.", "Responsabilité : le locataire est responsable de tout dommage à la structure, aux équipements et au mobilier pendant la période d’utilisation.", "Nettoyage et restitution : l’espace doit être restitué en bon état ; d’éventuels frais de nettoyage extraordinaire et d’élimination des déchets seront facturés.", "Sécurité et capacité : il est obligatoire de respecter la capacité d’accueil ainsi que les normes en vigueur en matière de sécurité et d’ordre public.", "Bruit et voisinage : il est interdit de déranger avec de la musique ou du bruit au-delà des horaires autorisés.", "Modifications et installations : il n’est pas permis de modifier la structure ou d’installer des équipements sans autorisation du propriétaire.", "Paiements et caution : le tarif et l’éventuelle caution sont définis au moment de la réservation."], "contact_title": "Réservations / Informations"}, "de": {"eyebrow": "Leistungen & Preise", "title": "Leistungen & Preise", "intro": "Mietdetails, enthaltene Leistungen, Zusatzservices und Nutzungsbedingungen von Al Tinèl.", "full_title": "Ganzer Tag — gesamte Location", "full_desc": "Inbegriffen: Tische, Musikanlage, Grill, Küche, TV für Besprechungen, WLAN, Heizung und Licht.", "outer_title": "Ganzer Tag — Außenbereich", "outer_desc": "Inbegriffen: Tische, Musikanlage, Grill, Küche, WLAN und Licht.", "custom": "Personalisierte Angebote sind auf Anfrage möglich.", "extra_title": "Zusatzleistungen", "extra1": "Endreinigung komplett", "extra2": "Endreinigung nur außen", "rules_title": "Nutzungsbedingungen", "rules": ["Nutzung des Raums: Die Location wird ausschließlich für die vereinbarte Veranstaltung überlassen; jede andere Nutzung muss vom Eigentümer genehmigt werden.", "Haftung: Der Mieter haftet für eventuelle Schäden an Struktur, Ausstattung und Einrichtung während der Nutzungsdauer.", "Reinigung und Rückgabe: Der Raum ist in gutem Zustand zurückzugeben; eventuelle Kosten für außerordentliche Reinigung und Abfallentsorgung werden verrechnet.", "Sicherheit und Kapazität: Die maximale Belegung sowie die geltenden Sicherheits- und Ordnungsvorschriften müssen eingehalten werden.", "Lärm und Nachbarschaft: Störungen durch Musik oder Lärm außerhalb der erlaubten Zeiten sind untersagt.", "Änderungen und Installationen: Änderungen an der Struktur oder Installationen ohne Genehmigung des Eigentümers sind nicht erlaubt.", "Zahlungen und Kaution: Mietpreis und eventuelle Kaution werden bei der Buchung festgelegt."], "contact_title": "Buchungen / Informationen"}}', true);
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
        <div class="inner price-grid">
          <div class="price-card">
            <h3><?php echo h($p['full_title']); ?></h3>
            <p><?php echo h($p['full_desc']); ?></p>
            <div class="price">CHF 500.-</div>
          </div>
          <div class="price-card">
            <h3><?php echo h($p['outer_title']); ?></h3>
            <p><?php echo h($p['outer_desc']); ?></p>
            <div class="price">CHF 350.-</div>
          </div>
        </div>
      </section>

      <section class="info-grid">
        <div class="info-card">
          <h3><?php echo h($p['extra_title']); ?></h3>
          <ul class="bullet-list">
            <li><?php echo h($p['extra1']); ?> — CHF 100.-</li>
            <li><?php echo h($p['extra2']); ?> — CHF 50.-</li>
          </ul>
          <p class="sub" style="margin-top:14px"><?php echo h($p['custom']); ?></p>
        </div>
        <div class="info-card">
          <h3><?php echo h($p['contact_title']); ?></h3>
          <div class="contact-line">Nicola Decristophoris, Via Cantonale 44, 6556 Leggia</div>
          <div class="contact-line">www.altinel.ch - info@altinel.ch - <?php echo h(BOOKING_PHONE); ?></div>
        </div>
      </section>

      <section class="card">
        <div class="inner">
          <h2><?php echo h($p['rules_title']); ?></h2>
          <ol class="rules-list">
            <?php foreach ($p['rules'] as $rule): ?>
              <li><?php echo h($rule); ?></li>
            <?php endforeach; ?>
          </ol>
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
