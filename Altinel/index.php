<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/lib/functions.php';

session_start();
$csrf = csrf_token();
$lang = public_lang();
$texts = public_texts($lang);
$blocked = get_blocked_dates();

$monthParam = $_GET['m'] ?? '';
if ($monthParam && preg_match('/^\d{4}-\d{2}$/', $monthParam)) {
  $month = DateTime::createFromFormat('Y-m', $monthParam) ?: new DateTime('first day of this month');
} else {
  $month = new DateTime('first day of this month');
}

$month->setTime(0, 0, 0);
$firstDay = (clone $month)->modify('first day of this month');
$lastDay = (clone $month)->modify('last day of this month');
$prev = (clone $month)->modify('-1 month')->format('Y-m');
$next = (clone $month)->modify('+1 month')->format('Y-m');
$monthLabel = month_label_localized($month, $lang);
$today = (new DateTime('today'))->format('Y-m-d');
$weekDays = weekday_labels_localized($lang);
$startWeekday = (int) $firstDay->format('N');
$daysInMonth = (int) $lastDay->format('j');
$currentMonth = (new DateTime('first day of this month'))->format('Y-m');
$primaryEmail = booking_primary_email();
$currentUrl = current_base_url() . ($_SERVER['REQUEST_URI'] ?? '/');
$switchLang = $lang === 'it' ? 'en' : 'it';

function dayCell(?string $date, ?int $n, array $blocked, string $today, string $lang): array {
  if (!$date || !$n) return ['class' => 'day empty', 'date' => '', 'n' => '', 'tag' => '', 'todayLabel' => ''];

  $classes = ['day'];
  $tag = '';
  $todayLabel = '';

  if ($date === $today) {
    $classes[] = 'today';
    $todayLabel = t('today_tag', $lang);
  }

  if (is_past_date($date)) {
    $classes[] = 'past';
    $tag = t('day_past', $lang);
  } elseif (is_date_blocked($date, $blocked)) {
    $classes[] = 'blocked';
    $tag = t('day_booked', $lang);
  } else {
    $classes[] = 'available';
    $tag = t('day_available', $lang);
  }

  return [
    'class' => implode(' ', $classes),
    'date' => $date,
    'n' => (string) $n,
    'tag' => $tag,
    'todayLabel' => $todayLabel,
  ];
}

$jsTexts = [
  'review' => t('js_review', $lang),
  'date' => t('js_date', $lang),
  'time' => t('js_time', $lang),
  'participants' => t('js_participants', $lang),
  'name' => t('js_name', $lang),
  'email' => t('js_email_label', $lang),
  'phone' => t('js_phone_label', $lang),
  'notes' => t('js_notes', $lang),
  'selectDate' => t('js_select_date', $lang),
  'selectTime' => t('js_select_time', $lang),
  'selectParticipants' => t('js_select_participants', $lang),
  'firstName' => t('js_first_name', $lang),
  'lastName' => t('js_last_name', $lang),
  'emailError' => t('js_email', $lang),
  'phoneError' => t('js_phone', $lang),
  'sending' => t('js_sending', $lang),
  'send' => t('js_send', $lang),
  'success' => t('js_success', $lang),
  'submitError' => t('js_submit_error', $lang),
];
?>
<!doctype html>
<html lang="<?php echo h($lang); ?>">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title><?php echo h(t('meta_title', $lang)); ?></title>
  <meta name="description" content="<?php echo h(t('meta_desc', $lang)); ?>"/>
  <meta name="robots" content="index,follow"/>
  <meta name="theme-color" content="#080b10"/>
  <meta property="og:title" content="<?php echo h(t('meta_title', $lang)); ?>"/>
  <meta property="og:description" content="<?php echo h(t('meta_desc', $lang)); ?>"/>
  <meta property="og:type" content="website"/>
  <meta property="og:url" content="<?php echo h($currentUrl); ?>"/>
  <meta name="twitter:card" content="summary_large_image"/>
  <link rel="alternate" hreflang="it" href="<?php echo h(current_base_url() . '/?lang=it'); ?>"/>
  <link rel="alternate" hreflang="en" href="<?php echo h(current_base_url() . '/?lang=en'); ?>"/>
  <link rel="alternate" hreflang="fr" href="<?php echo h(current_base_url() . '/?lang=fr'); ?>"/>
  <link rel="alternate" hreflang="de" href="<?php echo h(current_base_url() . '/?lang=de'); ?>"/>
  <link rel="stylesheet" href="assets/style.css?v=7"/>
  <script>
    window.APP_TEXT = <?php echo json_encode($jsTexts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
  </script>
  <script type="application/ld+json">
    <?php echo json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'WebSite',
      'name' => SITE_NAME,
      'url' => current_base_url() . '/',
      'inLanguage' => $lang,
      'description' => t('meta_desc', $lang),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
  </script>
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
        <a href="#booking"><?php echo h(t('menu_calendar', $lang)); ?></a>
        <a href="<?php echo h(url_with_lang('servizi.php', $lang)); ?>"><?php echo h(t('menu_services', $lang)); ?></a>
        <a href="<?php echo h(url_with_lang('galleria.php', $lang)); ?>"><?php echo h(t('menu_gallery', $lang)); ?></a>
        <a href="<?php echo h(url_with_lang('storia.php', $lang)); ?>"><?php echo h(t('menu_history', $lang)); ?></a>
      </nav>

      <div class="header-actions">
        <div class="lang-links" aria-label="Language switcher">
          <?php foreach (['it' => 'IT', 'en' => 'EN', 'fr' => 'FR', 'de' => 'DE'] as $langCode => $langLabel): ?>
            <a class="lang-switch<?php echo $lang === $langCode ? ' active' : ''; ?>" href="<?php echo h(url_with_lang('./', $langCode, ['m' => $month->format('Y-m')])); ?>"><?php echo h($langLabel); ?></a>
          <?php endforeach; ?>
        </div>
        <a class="btn" href="tel:<?php echo h(str_replace(' ', '', BOOKING_PHONE)); ?>"><?php echo h(t('menu_call', $lang)); ?></a>
        <a class="btn primary" href="#booking"><?php echo h(t('menu_book', $lang)); ?></a>
      </div>
    </header>

    <main>
      <section class="hero-panel intro-card">
        <div class="intro-copy">
          <span class="eyebrow"><?php echo h(t('eyebrow', $lang)); ?></span>
          <h1 class="h1"><?php echo h(t('hero_title', $lang)); ?></h1>
          <?php if (trim((string) t('hero_text', $lang)) !== ''): ?>
            <p class="sub hero-sub"><?php echo h(t('hero_text', $lang)); ?></p>
          <?php endif; ?>

          <div class="hero-actions">
            <a class="btn primary" href="#booking"><?php echo h(t('hero_cta', $lang)); ?></a>
            <a class="btn" href="tel:<?php echo h(str_replace(' ', '', BOOKING_PHONE)); ?>"><?php echo h(t('hero_secondary', $lang)); ?></a>
          </div>
        </div>
      </section>

      <section class="section-heading" id="booking">
        <div>
          <span class="eyebrow"><?php echo h(t('menu_calendar', $lang)); ?></span>
          <h2><?php echo h(t('calendar_section_title', $lang)); ?></h2>
          <p><?php echo h(t('calendar_section_text', $lang)); ?></p>
        </div>
      </section>

      <section class="hero booking-grid">
        <div class="card">
          <div class="calendar-wrap">
            <div class="card-head">
              <div>
                <h3><?php echo h(t('calendar_title', $lang)); ?></h3>
                <p><?php echo h(t('calendar_subtitle', $lang)); ?></p>
              </div>
            </div>

            <div class="cal-head">
              <div class="cal-title">
                <strong><?php echo h($monthLabel); ?></strong>
                <span><?php echo h(t('calendar_subtitle', $lang)); ?></span>
              </div>
              <div class="nav">
                <a class="btn" href="<?php echo h(url_with_lang('./', $lang, ['m' => $prev])); ?>#booking" aria-label="<?php echo h(t('prev_month', $lang)); ?>">←</a>
                <a class="btn" href="<?php echo h(url_with_lang('./', $lang, ['m' => $currentMonth])); ?>#booking" aria-label="<?php echo h(t('today', $lang)); ?>"><?php echo h(t('today', $lang)); ?></a>
                <a class="btn" href="<?php echo h(url_with_lang('./', $lang, ['m' => $next])); ?>#booking" aria-label="<?php echo h(t('next_month', $lang)); ?>">→</a>
              </div>
            </div>

            <div class="cal-scroll" role="region" aria-label="<?php echo h(t('calendar_title', $lang)); ?>">
              <table class="calendar" role="grid">
                <thead>
                  <tr>
                    <?php foreach ($weekDays as $wd): ?>
                      <th scope="col"><?php echo h($wd); ?></th>
                    <?php endforeach; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $day = 1;
                  $cells = [];

                  for ($i = 1; $i < $startWeekday; $i++) {
                    $cells[] = dayCell(null, null, $blocked, $today, $lang);
                  }

                  while ($day <= $daysInMonth) {
                    $date = $month->format('Y-m-') . str_pad((string) $day, 2, '0', STR_PAD_LEFT);
                    $cells[] = dayCell($date, $day, $blocked, $today, $lang);
                    $day++;
                  }

                  while (count($cells) % 7 !== 0) {
                    $cells[] = dayCell(null, null, $blocked, $today, $lang);
                  }

                  for ($r = 0; $r < count($cells); $r += 7) {
                    echo '<tr>';
                    for ($c = 0; $c < 7; $c++) {
                      $cell = $cells[$r + $c];
                      $dateAttr = $cell['date'] ? ' data-date="' . h($cell['date']) . '"' : '';
                      $todayLabelAttr = $cell['todayLabel'] ? ' data-today-label="' . h($cell['todayLabel']) . '"' : '';
                      echo '<td>';
                      echo '<div class="' . h($cell['class']) . '"' . $dateAttr . $todayLabelAttr . '>';
                      echo '<div class="n">' . h($cell['n']) . '</div>';
                      if ($cell['tag']) echo '<div class="tag">' . h($cell['tag']) . '</div>';
                      echo '</div>';
                      echo '</td>';
                    }
                    echo '</tr>';
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="form-wrap">
            <div class="card-head form-head">
              <div>
                <h3><?php echo h(t('form_title', $lang)); ?></h3>
                <p><?php echo h(t('form_text', $lang)); ?></p>
              </div>
            </div>

            <div id="notice" class="notice" style="display:none"></div>

            <form id="bookingForm" method="post" action="submit.php" novalidate>
              <input type="hidden" name="csrf" value="<?php echo h($csrf); ?>"/>
              <input type="hidden" name="lang" value="<?php echo h($lang); ?>"/>
              <input type="hidden" name="date" value=""/>

              <div class="steps" aria-label="Booking steps">
                <span class="step-pill active" data-step="1"><span class="i">1</span> <?php echo h(t('step_1', $lang)); ?></span>
                <span class="step-pill" data-step="2"><span class="i">2</span> <?php echo h(t('step_2', $lang)); ?></span>
                <span class="step-pill" data-step="3"><span class="i">3</span> <?php echo h(t('step_3', $lang)); ?></span>
                <span class="step-pill" data-step="4"><span class="i">4</span> <?php echo h(t('step_4', $lang)); ?></span>
              </div>

              <fieldset class="active" data-step="1">
                <div class="notice">
                  <strong><?php echo h(t('step1_title', $lang)); ?></strong><br>
                  <?php echo h(t('step1_text', $lang)); ?>
                  <small class="help"><?php echo h(t('step1_help', $lang)); ?></small>
                </div>
              </fieldset>

              <fieldset data-step="2">
                <div class="notice">
                  <strong><?php echo h(t('step2_title', $lang)); ?></strong><br>
                  <?php echo h(t('step2_text', $lang)); ?>
                </div>

                <div class="grid2">
                  <div class="input">
                    <label for="booking_type">Tipologia prenotazione</label>
                    <select id="booking_type" name="booking_type" required>
                      <option value="">Seleziona</option>
                      <option value="Giornata intera">Giornata intera</option>
                      <option value="Mezza giornata mattina">Mezza giornata mattina</option>
                      <option value="Mezza giornata pomeriggio">Mezza giornata pomeriggio</option>
                    </select>
                  </div>

                  <div class="input">
                    <label for="participants"><?php echo h(t('participants', $lang)); ?></label>
                    <select id="participants" name="participants" required>
                      <option value=""><?php echo h(t('select_option', $lang)); ?></option>
                      <?php for ($i = 1; $i <= 30; $i++): ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                      <?php endfor; ?>
                      <option value="31+">31+</option>
                    </select>
                  </div>
                </div>
                
                <div class="grid2">
                  <div class="input">
                    <label for="time">Orario arrivo</label>
                    <input id="time" name="time" type="time" required>
                  </div>

                  <div class="input">
                    <label for="end_time">Orario fine evento</label>
                    <input id="end_time" name="end_time" type="time" required>
                  </div>
                </div>

              <fieldset data-step="3">
                <div class="notice">
                  <strong><?php echo h(t('step3_title', $lang)); ?></strong><br>
                  <?php echo h(t('step3_text', $lang)); ?>
                </div>

                <div class="grid2">
                  <div class="input">
                    <label for="first_name"><?php echo h(t('first_name', $lang)); ?></label>
                    <input id="first_name" name="first_name" type="text" autocomplete="given-name" required>
                  </div>
                  <div class="input">
                    <label for="last_name"><?php echo h(t('last_name', $lang)); ?></label>
                    <input id="last_name" name="last_name" type="text" autocomplete="family-name" required>
                  </div>
                </div>

                <div class="grid2">
                  <div class="input">
                    <label for="email"><?php echo h(t('email', $lang)); ?></label>
                    <input id="email" name="email" type="email" autocomplete="email" required>
                  </div>
                  <div class="input">
                    <label for="phone"><?php echo h(t('phone', $lang)); ?></label>
                    <input id="phone" name="phone" type="tel" autocomplete="tel" required placeholder="<?php echo h(t('phone_placeholder', $lang)); ?>">
                  </div>
                </div>

                <small class="help"><?php echo h(t('direct_call', $lang)); ?> <a href="tel:<?php echo h(str_replace(' ', '', BOOKING_PHONE)); ?>"><?php echo h(BOOKING_PHONE); ?></a></small>
              </fieldset>

              <fieldset data-step="4">
                <div class="notice">
                  <strong><?php echo h(t('step4_title', $lang)); ?></strong><br>
                  <?php echo h(t('step4_text', $lang)); ?>
                </div>
                <div id="summaryBox"></div>
              </fieldset>

              <div class="form-actions">
                <button type="button" id="btnBack" class="btn"><?php echo h(t('btn_back', $lang)); ?></button>
                <div class="action-group">
                  <button type="button" id="btnNext" class="btn primary"><?php echo h(t('btn_next', $lang)); ?></button>
                  <button type="submit" id="btnSubmit" class="btn primary" style="display:none"><?php echo h(t('btn_submit', $lang)); ?></button>
                </div>
              </div>
            </form>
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
	  <footer style="text-align:center; margin-top:05px; padding:5px; opacity:0.3; font-size:10px;">
    Sviluppato da Lorenzo Clerici
</footer>
  </div>

  <script src="assets/app.js?v=4" defer></script>
</body>
</html>
