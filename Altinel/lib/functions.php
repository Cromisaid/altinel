<?php
declare(strict_types=1);

function h(string $v): string {
  return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

function json_read(string $path, $default) {
  if (!file_exists($path)) return $default;
  $raw = @file_get_contents($path);
  if ($raw === false || trim($raw) === '') return $default;
  $data = json_decode($raw, true);
  return (json_last_error() === JSON_ERROR_NONE) ? $data : $default;
}

function json_write(string $path, $data): bool {
  $dir = dirname($path);
  if (!is_dir($dir)) @mkdir($dir, 0755, true);

  $tmp = $path . '.tmp';
  $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
  if ($json === false) return false;

  $fp = @fopen($tmp, 'wb');
  if (!$fp) return false;

  if (flock($fp, LOCK_EX)) {
    fwrite($fp, $json);
    fflush($fp);
    flock($fp, LOCK_UN);
  }
  fclose($fp);

  return @rename($tmp, $path);
}

function get_blocked_dates(): array {
  $list = json_read(BLOCKED_DATES_FILE, []);
  if (!is_array($list)) return [];
  return array_values(array_filter($list, fn($d) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$d)));
}

function is_date_blocked(string $date, array $blocked): bool {
  return in_array($date, $blocked, true);
}

function is_past_date(string $date): bool {
  $today = new DateTime('today');
  $d = DateTime::createFromFormat('Y-m-d', $date);
  if (!$d) return true;
  $d->setTime(0, 0, 0);
  return $d < $today;
}

function validate_email(string $email): bool {
  return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validate_date(string $date): bool {
  $d = DateTime::createFromFormat('Y-m-d', $date);
  return $d && $d->format('Y-m-d') === $date;
}

function validate_time(string $time): bool {
  return (bool) preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time);
}

function normalize_phone(string $phone): string {
  $phone = trim($phone);
  $phone = preg_replace('/[^\d\+\s]/', '', $phone);
  return $phone ?? '';
}

function csrf_token(): string {
  if (session_status() !== PHP_SESSION_ACTIVE) session_start();
  if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
  }
  return $_SESSION['csrf'];
}

function csrf_check(?string $token): bool {
  if (session_status() !== PHP_SESSION_ACTIVE) session_start();
  return isset($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

function add_request(array $payload): bool {
  $list = json_read(REQUESTS_FILE, []);
  if (!is_array($list)) $list = [];
  $list[] = $payload;
  return json_write(REQUESTS_FILE, $list);
}

function booking_primary_email(): string {
  if (defined('BOOKING_PUBLIC_EMAIL') && trim((string) BOOKING_PUBLIC_EMAIL) !== '') {
    return trim((string) BOOKING_PUBLIC_EMAIL);
  }

  $emails = array_map('trim', explode(',', (string) BOOKING_EMAIL_TO));
  return $emails[0] ?? '';
}

function public_lang(?string $fallback = null): string {
  $lang = $fallback
    ?? (string) ($_GET['lang'] ?? ($_POST['lang'] ?? 'it'));
  return in_array($lang, ['it', 'en', 'fr', 'de'], true) ? $lang : 'it';
}

function public_texts(string $lang): array {
  $texts = [
    'it' => [
      'meta_title' => 'Al Tinèl',
      'meta_desc' => 'Prenota online in modo semplice e veloce. Controlla il calendario, scegli la data disponibile e invia la tua richiesta in pochi secondi.',
      'brand_label' => 'Prenotazioni online',
      'menu_home' => 'Home',
      'menu_calendar' => 'Calendario',
      'menu_history' => 'Storia',
      'menu_services' => 'Servizi e Prezzi',
      'menu_gallery' => 'Galleria',
      'menu_privacy' => 'Privacy',
      'menu_policy' => 'Policy',
      'menu_book' => 'Prenota ora',
      'menu_call' => 'Chiama ora',
      'lang_switch' => 'EN',
      'lang_switch_aria' => 'Passa alla versione inglese',
      'phone_label' => 'Oppure prenota chiamando:',
      'eyebrow' => 'Calendario prenotazioni',
      'hero_title' => "La bellezza del Moesano e l'esclusività del tuo evento",
      'hero_text' => '',
      'hero_cta' => 'Vai al calendario',
      'hero_secondary' => 'Contattaci subito',
      'feature_1_title' => 'Disponibilità chiare',
      'feature_1_text' => 'Le date libere e quelle già occupate sono visibili subito.',
      'feature_2_title' => 'Richiesta rapida',
      'feature_2_text' => 'Compili il form in pochi passaggi, anche da mobile.',
      'feature_3_title' => 'Conferma semplice',
      'feature_3_text' => 'Riceviamo la richiesta via sito e via email per gestirla rapidamente.',
      'legend_label' => 'Legenda calendario',
      'legend_available' => 'Date disponibili',
      'legend_booked' => 'Date occupate',
      'legend_selected' => 'Data selezionata',
      'calendar_section_title' => 'Scegli la data direttamente dal calendario',
      'calendar_section_text' => 'Premi sulle date disponibili per iniziare la richiesta di prenotazione.',
      'calendar_title' => 'Calendario disponibilità',
      'calendar_subtitle' => 'Seleziona una data',
      'prev_month' => 'Mese precedente',
      'today' => 'Oggi',
      'next_month' => 'Mese successivo',
      'day_available' => 'disponibile',
      'day_booked' => 'occupata',
      'day_past' => 'passata',
      'today_tag' => 'oggi',
      'form_title' => 'Invia la tua richiesta',
      'form_text' => 'Compila il modulo per prenotare online. Ti ricontatteremo il prima possibile.',
      'step_1' => 'Data',
      'step_2' => 'Orario',
      'step_3' => 'Contatti',
      'step_4' => 'Invia',
      'step1_title' => 'Step 1',
      'step1_text' => 'Seleziona una data disponibile nel calendario.',
      'step1_help' => 'Le date occupate non sono prenotabili.',
      'step2_title' => 'Step 2',
      'step2_text' => 'Inserisci orario di arrivo e numero di partecipanti.',
      'arrival_time' => 'Orario di arrivo',
      'participants' => 'Numero partecipanti',
      'select_option' => 'Seleziona',
      'notes' => 'Note',
      'notes_placeholder' => 'Es. esigenze particolari, richieste o informazioni utili.',
      'step3_title' => 'Step 3',
      'step3_text' => 'Inserisci i tuoi contatti. Il numero di telefono è obbligatorio.',
      'first_name' => 'Nome',
      'last_name' => 'Cognome',
      'email' => 'Email',
      'phone' => 'Telefono',
      'phone_placeholder' => '+41 ...',
      'direct_call' => 'Oppure chiama direttamente:',
      'step4_title' => 'Step 4',
      'step4_text' => 'Controlla il riepilogo e invia la richiesta.',
      'summary_title' => 'Riepilogo richiesta',
      'btn_back' => 'Indietro',
      'btn_next' => 'Continua',
      'btn_submit' => 'Invia richiesta',
      'footer_rights' => 'Tutti i diritti riservati.',
      'footer_privacy' => 'Privacy',
      'footer_policy' => 'Policy',
      'back_to_site' => 'Torna al sito',
      'privacy_title' => 'Privacy',
      'privacy_text' => 'Questa pagina descrive come vengono trattati i dati inseriti nel form di prenotazione.',
      'privacy_data_title' => 'Dati raccolti',
      'privacy_data_text' => 'Nome, cognome, email, telefono, data e orario richiesti, numero di partecipanti ed eventuali note.',
      'privacy_purpose_title' => 'Finalità',
      'privacy_purpose_text' => 'I dati vengono utilizzati esclusivamente per gestire la richiesta di prenotazione e ricontattarti.',
      'privacy_storage_title' => 'Conservazione',
      'privacy_storage_text' => 'Le richieste vengono salvate in un archivio interno per finalità organizzative e di storico.',
      'privacy_contact_title' => 'Contatto',
      'privacy_contact_text' => 'Per richieste relative alla privacy puoi scrivere a:',
      'policy_title' => 'Policy',
      'policy_text' => 'Regole e condizioni base per l’invio di una richiesta di prenotazione.',
      'policy_booking_title' => 'Prenotazione',
      'policy_booking_text' => 'Il modulo invia una richiesta. La prenotazione è confermata solo dopo risposta del gestore.',
      'policy_availability_title' => 'Disponibilità',
      'policy_availability_text' => 'Le date occupate risultano bloccate nel calendario. Se una data viene occupata nel frattempo, verrà proposta un’alternativa.',
      'policy_contact_title' => 'Contatti',
      'policy_contact_text' => 'Per urgenze puoi chiamare:',
      'js_select_date' => 'Seleziona una data nel calendario per continuare.',
      'js_select_time' => 'Seleziona un orario di arrivo valido.',
      'js_select_participants' => 'Seleziona il numero di partecipanti.',
      'js_first_name' => 'Il nome è obbligatorio.',
      'js_last_name' => 'Il cognome è obbligatorio.',
      'js_email' => 'Inserisci un indirizzo email valido.',
      'js_phone' => 'Il numero di telefono è obbligatorio.',
      'js_review' => 'Riepilogo richiesta',
      'js_date' => 'Data',
      'js_time' => 'Orario di arrivo',
      'js_participants' => 'Partecipanti',
      'js_name' => 'Nome',
      'js_email_label' => 'Email',
      'js_phone_label' => 'Telefono',
      'js_notes' => 'Note',
      'js_sending' => 'Invio in corso...',
      'js_send' => 'Invia richiesta',
      'js_success' => 'Richiesta inviata. Ti ricontatteremo via email o telefono il prima possibile.',
      'js_submit_error' => 'Invio non riuscito. Riprova oppure chiamaci direttamente.',
      'submit_invalid_method' => 'Metodo non consentito.',
      'submit_invalid_session' => 'Sessione non valida. Aggiorna la pagina e riprova.',
      'submit_invalid_date' => 'Seleziona una data valida.',
      'submit_past_date' => 'Questa data è nel passato.',
      'submit_booked_date' => 'Questa data è già occupata. Scegline un’altra.',
      'submit_invalid_time' => 'Seleziona un orario valido.',
      'submit_invalid_participants' => 'Inserisci il numero di partecipanti.',
      'submit_invalid_name' => 'Nome e cognome sono obbligatori.',
      'submit_invalid_email' => 'Inserisci un indirizzo email valido.',
      'submit_invalid_phone' => 'Il numero di telefono è obbligatorio.',
      'submit_save_error' => 'Errore del server: impossibile salvare la richiesta.'
    ],
    'en' => [
      'meta_title' => SITE_NAME . ' | Online bookings',
      'meta_desc' => 'Book online quickly and clearly. Check the calendar, choose an available date and send your request in just a few seconds.',
      'brand_label' => 'Online bookings',
      'menu_home' => 'Home',
      'menu_calendar' => 'Calendar',
      'menu_history' => 'History',
      'menu_services' => 'Services & Prices',
      'menu_gallery' => 'Gallery',
      'menu_privacy' => 'Privacy',
      'menu_policy' => 'Policy',
      'menu_book' => 'Book now',
      'menu_call' => 'Call now',
      'lang_switch' => 'IT',
      'lang_switch_aria' => 'Switch to Italian version',
      'phone_label' => 'Or book by phone:',
      'eyebrow' => 'Booking calendar',
      'hero_title' => "La bellezza del Moesano e l'esclusività del tuo evento",
      'hero_text' => '',
      'hero_cta' => 'Go to calendar',
      'hero_secondary' => 'Contact us now',
      'feature_1_title' => 'Clear availability',
      'feature_1_text' => 'Available and already booked dates are visible at a glance.',
      'feature_2_title' => 'Fast request flow',
      'feature_2_text' => 'The form is quick to complete, including on mobile.',
      'feature_3_title' => 'Simple confirmation',
      'feature_3_text' => 'We receive your request through the site and by email for faster handling.',
      'legend_label' => 'Calendar legend',
      'legend_available' => 'Available dates',
      'legend_booked' => 'Booked dates',
      'legend_selected' => 'Selected date',
      'calendar_section_title' => 'Choose your date directly from the calendar',
      'calendar_section_text' => 'Click any available date to start your booking request.',
      'calendar_title' => 'Availability calendar',
      'calendar_subtitle' => 'Select a date',
      'prev_month' => 'Previous month',
      'today' => 'Today',
      'next_month' => 'Next month',
      'day_available' => 'available',
      'day_booked' => 'booked',
      'day_past' => 'past',
      'today_tag' => 'today',
      'form_title' => 'Send your request',
      'form_text' => 'Complete the form to book online. We will get back to you as soon as possible.',
      'step_1' => 'Date',
      'step_2' => 'Time',
      'step_3' => 'Contact',
      'step_4' => 'Send',
      'step1_title' => 'Step 1',
      'step1_text' => 'Select an available date in the calendar.',
      'step1_help' => 'Booked dates cannot be selected.',
      'step2_title' => 'Step 2',
      'step2_text' => 'Enter your arrival time and the number of participants.',
      'arrival_time' => 'Arrival time',
      'participants' => 'Number of participants',
      'select_option' => 'Select',
      'notes' => 'Notes',
      'notes_placeholder' => 'For example: special needs, requests or useful details.',
      'step3_title' => 'Step 3',
      'step3_text' => 'Enter your contact details. A phone number is required.',
      'first_name' => 'First name',
      'last_name' => 'Last name',
      'email' => 'Email',
      'phone' => 'Phone',
      'phone_placeholder' => '+41 ...',
      'direct_call' => 'Or call us directly:',
      'step4_title' => 'Step 4',
      'step4_text' => 'Check your summary and send the request.',
      'summary_title' => 'Request summary',
      'btn_back' => 'Back',
      'btn_next' => 'Continue',
      'btn_submit' => 'Send request',
      'footer_rights' => 'All rights reserved.',
      'footer_privacy' => 'Privacy',
      'footer_policy' => 'Policy',
      'back_to_site' => 'Back to website',
      'privacy_title' => 'Privacy',
      'privacy_text' => 'This page explains how the data entered in the booking form is handled.',
      'privacy_data_title' => 'Collected data',
      'privacy_data_text' => 'First name, last name, email, phone, requested date and time, number of participants and any notes.',
      'privacy_purpose_title' => 'Purpose',
      'privacy_purpose_text' => 'We only use this data to manage the booking request and contact you back.',
      'privacy_storage_title' => 'Storage',
      'privacy_storage_text' => 'Requests are stored in an internal archive for organisational and historical purposes.',
      'privacy_contact_title' => 'Contact',
      'privacy_contact_text' => 'For privacy-related requests, please write to:',
      'policy_title' => 'Policy',
      'policy_text' => 'Basic rules and conditions for submitting a booking request.',
      'policy_booking_title' => 'Booking',
      'policy_booking_text' => 'The form sends a request. The booking is confirmed only after a reply from the manager.',
      'policy_availability_title' => 'Availability',
      'policy_availability_text' => 'Booked dates are blocked in the calendar. If a date becomes unavailable in the meantime, an alternative will be proposed.',
      'policy_contact_title' => 'Contact',
      'policy_contact_text' => 'For urgent matters, please call:',
      'js_select_date' => 'Select a date in the calendar to continue.',
      'js_select_time' => 'Select a valid arrival time.',
      'js_select_participants' => 'Select the number of participants.',
      'js_first_name' => 'First name is required.',
      'js_last_name' => 'Last name is required.',
      'js_email' => 'Enter a valid email address.',
      'js_phone' => 'Phone number is required.',
      'js_review' => 'Request summary',
      'js_date' => 'Date',
      'js_time' => 'Arrival time',
      'js_participants' => 'Participants',
      'js_name' => 'Name',
      'js_email_label' => 'Email',
      'js_phone_label' => 'Phone',
      'js_notes' => 'Notes',
      'js_sending' => 'Sending...',
      'js_send' => 'Send request',
      'js_success' => 'Request sent. We will contact you by email or phone as soon as possible.',
      'js_submit_error' => 'Submission failed. Please try again or call us directly.',
      'submit_invalid_method' => 'Method not allowed.',
      'submit_invalid_session' => 'Invalid session. Refresh the page and try again.',
      'submit_invalid_date' => 'Please select a valid date.',
      'submit_past_date' => 'This date is in the past.',
      'submit_booked_date' => 'This date is already booked. Please choose another one.',
      'submit_invalid_time' => 'Please select a valid time.',
      'submit_invalid_participants' => 'Please enter the number of participants.',
      'submit_invalid_name' => 'First name and last name are required.',
      'submit_invalid_email' => 'Please enter a valid email address.',
      'submit_invalid_phone' => 'Phone number is required.',
      'submit_save_error' => 'Server error: unable to save the request.'
    ],
  ];


  $texts['fr'] = array_merge($texts['en'], [
    'meta_title' => SITE_NAME . ' | Réservations en ligne',
    'meta_desc' => 'Réservez en ligne facilement et rapidement. Consultez le calendrier, choisissez une date disponible et envoyez votre demande en quelques secondes.',
    'brand_label' => 'Location pour événements et réservations',
    'menu_home' => 'Accueil',
    'menu_calendar' => 'Calendrier',
    'menu_history' => 'Histoire',
    'menu_services' => 'Services et Prix',
    'menu_gallery' => 'Galerie',
    'menu_privacy' => 'Confidentialité',
    'menu_policy' => 'Conditions',
    'menu_book' => 'Réserver',
    'menu_call' => 'Appeler',
    'phone_label' => 'Ou réservez par téléphone :',
    'eyebrow' => 'Calendrier de réservation',
    'hero_title' => "La beauté du Moesano et l'exclusivité de votre événement",
    'hero_cta' => 'Voir le calendrier',
    'hero_secondary' => 'Contactez-nous',
    'calendar_section_title' => 'Disponibilités et demande de réservation',
    'calendar_section_text' => 'Choisissez une date libre et envoyez votre demande.',
    'calendar_title' => 'Calendrier',
    'calendar_subtitle' => 'Dates disponibles et réservées',
    'prev_month' => 'Mois précédent',
    'today' => 'Aujourd’hui',
    'next_month' => 'Mois suivant',
    'day_available' => 'Disponible',
    'day_booked' => 'Occupé',
    'day_past' => 'Passé',
    'today_tag' => "Aujourd'hui",
    'form_title' => 'Envoyer une demande',
    'form_text' => 'Complétez les étapes ci-dessous pour envoyer votre demande de réservation.',
    'step_1' => 'Date',
    'step_2' => 'Détails',
    'step_3' => 'Contact',
    'step_4' => 'Vérifier',
    'step1_title' => 'Choisissez la date',
    'step1_text' => 'Sélectionnez une date disponible dans le calendrier.',
    'step1_help' => 'Les jours passés ou déjà occupés ne peuvent pas être sélectionnés.',
    'step2_title' => 'Ajoutez les détails',
    'step2_text' => "Indiquez l'heure d'arrivée, le nombre de participants et d'éventuelles notes.",
    'arrival_time' => "Heure d'arrivée",
    'participants' => 'Participants',
    'select_option' => 'Sélectionner',
    'notes' => 'Notes',
    'notes_placeholder' => 'Demandes particulières, horaires, informations utiles...',
    'step3_title' => 'Vos coordonnées',
    'step3_text' => 'Nous vous contacterons par e-mail ou téléphone.',
    'first_name' => 'Prénom',
    'last_name' => 'Nom',
    'email' => 'E-mail',
    'phone' => 'Téléphone',
    'phone_placeholder' => '+41 ...',
    'direct_call' => 'Ou appelez directement au',
    'step4_title' => 'Vérifiez avant envoi',
    'step4_text' => 'Contrôlez les données et envoyez votre demande.',
    'summary_title' => 'Résumé',
    'btn_back' => 'Retour',
    'btn_next' => 'Suivant',
    'btn_submit' => 'Envoyer la demande',
    'footer_rights' => 'Tous droits réservés',
    'footer_privacy' => 'Confidentialité',
    'footer_policy' => 'Conditions',
    'back_to_site' => 'Retour au site',
    'privacy_title' => 'Politique de confidentialité',
    'privacy_text' => 'Cette page explique comment les données envoyées via le formulaire sont traitées.',
    'policy_title' => "Conditions d'utilisation",
    'policy_text' => 'Règles générales pour les réservations et l’utilisation des espaces.',
    'js_select_date' => 'Sélectionnez une date pour continuer.',
    'js_select_time' => 'Sélectionnez une heure valide.',
    'js_select_participants' => 'Sélectionnez le nombre de participants.',
    'js_first_name' => 'Le prénom est requis.',
    'js_last_name' => 'Le nom est requis.',
    'js_email' => 'Entrez une adresse e-mail valide.',
    'js_phone' => 'Le numéro de téléphone est requis.',
    'js_review' => 'Résumé',
    'js_date' => 'Date',
    'js_time' => 'Heure',
    'js_participants' => 'Participants',
    'js_name' => 'Nom',
    'js_email_label' => 'E-mail',
    'js_phone_label' => 'Téléphone',
    'js_notes' => 'Notes',
    'js_sending' => 'Envoi...',
    'js_send' => 'Envoyer la demande',
    'js_success' => 'Demande envoyée. Nous vous contacterons au plus vite.',
    'js_submit_error' => "Échec de l'envoi. Réessayez ou appelez-nous directement.",
    'submit_invalid_method' => 'Méthode non autorisée.',
    'submit_invalid_session' => 'Session invalide. Actualisez la page et réessayez.',
    'submit_invalid_date' => 'Veuillez sélectionner une date valide.',
    'submit_past_date' => 'Cette date est passée.',
    'submit_booked_date' => 'Cette date est déjà réservée.',
    'submit_invalid_time' => 'Veuillez sélectionner une heure valide.',
    'submit_invalid_participants' => 'Veuillez indiquer le nombre de participants.',
    'submit_invalid_name' => 'Prénom et nom obligatoires.',
    'submit_invalid_email' => 'Veuillez saisir une adresse e-mail valide.',
    'submit_invalid_phone' => 'Le numéro de téléphone est requis.'
  ]);

  $texts['de'] = array_merge($texts['en'], [
    'meta_title' => SITE_NAME . ' | Online-Reservierungen',
    'meta_desc' => 'Einfach und schnell online reservieren. Kalender prüfen, verfügbares Datum wählen und Anfrage in wenigen Sekunden senden.',
    'brand_label' => 'Eventlocation und Reservierungen',
    'menu_home' => 'Start',
    'menu_calendar' => 'Kalender',
    'menu_history' => 'Geschichte',
    'menu_services' => 'Leistungen & Preise',
    'menu_gallery' => 'Galerie',
    'menu_privacy' => 'Datenschutz',
    'menu_policy' => 'Bedingungen',
    'menu_book' => 'Jetzt buchen',
    'menu_call' => 'Jetzt anrufen',
    'phone_label' => 'Oder telefonisch reservieren:',
    'eyebrow' => 'Reservierungskalender',
    'hero_title' => 'Die Schönheit des Moesano und die Exklusivität Ihres Events',
    'hero_cta' => 'Zum Kalender',
    'hero_secondary' => 'Kontaktieren Sie uns',
    'calendar_section_title' => 'Verfügbarkeit und Buchungsanfrage',
    'calendar_section_text' => 'Wählen Sie ein freies Datum und senden Sie Ihre Anfrage.',
    'calendar_title' => 'Kalender',
    'calendar_subtitle' => 'Verfügbare und belegte Tage',
    'prev_month' => 'Vorheriger Monat',
    'today' => 'Heute',
    'next_month' => 'Nächster Monat',
    'day_available' => 'Verfügbar',
    'day_booked' => 'Belegt',
    'day_past' => 'Vergangen',
    'today_tag' => 'Heute',
    'form_title' => 'Anfrage senden',
    'form_text' => 'Füllen Sie die folgenden Schritte aus, um Ihre Buchungsanfrage zu senden.',
    'step_1' => 'Datum',
    'step_2' => 'Details',
    'step_3' => 'Kontakt',
    'step_4' => 'Prüfen',
    'step1_title' => 'Datum wählen',
    'step1_text' => 'Wählen Sie ein verfügbares Datum im Kalender.',
    'step1_help' => 'Vergangene oder bereits belegte Tage können nicht ausgewählt werden.',
    'step2_title' => 'Details hinzufügen',
    'step2_text' => 'Ankunftszeit, Teilnehmerzahl und eventuelle Hinweise angeben.',
    'arrival_time' => 'Ankunftszeit',
    'participants' => 'Teilnehmer',
    'select_option' => 'Auswählen',
    'notes' => 'Notizen',
    'notes_placeholder' => 'Besondere Wünsche, Zeiten, nützliche Informationen...',
    'step3_title' => 'Ihre Kontaktdaten',
    'step3_text' => 'Wir kontaktieren Sie per E-Mail oder Telefon.',
    'first_name' => 'Vorname',
    'last_name' => 'Nachname',
    'email' => 'E-Mail',
    'phone' => 'Telefon',
    'phone_placeholder' => '+41 ...',
    'direct_call' => 'Oder rufen Sie direkt an unter',
    'step4_title' => 'Vor dem Senden prüfen',
    'step4_text' => 'Daten kontrollieren und Anfrage senden.',
    'summary_title' => 'Zusammenfassung',
    'btn_back' => 'Zurück',
    'btn_next' => 'Weiter',
    'btn_submit' => 'Anfrage senden',
    'footer_rights' => 'Alle Rechte vorbehalten',
    'footer_privacy' => 'Datenschutz',
    'footer_policy' => 'Bedingungen',
    'back_to_site' => 'Zurück zur Website',
    'privacy_title' => 'Datenschutzerklärung',
    'privacy_text' => 'Diese Seite erklärt, wie die über das Formular gesendeten Daten verarbeitet werden.',
    'policy_title' => 'Nutzungsbedingungen',
    'policy_text' => 'Allgemeine Regeln für Reservierungen und die Nutzung der Räume.',
    'js_select_date' => 'Bitte wählen Sie ein Datum aus.',
    'js_select_time' => 'Bitte wählen Sie eine gültige Uhrzeit.',
    'js_select_participants' => 'Bitte wählen Sie die Anzahl der Teilnehmer.',
    'js_first_name' => 'Vorname ist erforderlich.',
    'js_last_name' => 'Nachname ist erforderlich.',
    'js_email' => 'Bitte geben Sie eine gültige E-Mail-Adresse ein.',
    'js_phone' => 'Telefonnummer ist erforderlich.',
    'js_review' => 'Zusammenfassung',
    'js_date' => 'Datum',
    'js_time' => 'Uhrzeit',
    'js_participants' => 'Teilnehmer',
    'js_name' => 'Name',
    'js_email_label' => 'E-Mail',
    'js_phone_label' => 'Telefon',
    'js_notes' => 'Notizen',
    'js_sending' => 'Wird gesendet...',
    'js_send' => 'Anfrage senden',
    'js_success' => 'Anfrage gesendet. Wir melden uns so schnell wie möglich.',
    'js_submit_error' => 'Senden fehlgeschlagen. Bitte erneut versuchen oder direkt anrufen.',
    'submit_invalid_method' => 'Methode nicht erlaubt.',
    'submit_invalid_session' => 'Ungültige Sitzung. Seite neu laden und erneut versuchen.',
    'submit_invalid_date' => 'Bitte wählen Sie ein gültiges Datum.',
    'submit_past_date' => 'Dieses Datum liegt in der Vergangenheit.',
    'submit_booked_date' => 'Dieses Datum ist bereits reserviert.',
    'submit_invalid_time' => 'Bitte wählen Sie eine gültige Uhrzeit.',
    'submit_invalid_participants' => 'Bitte geben Sie die Teilnehmerzahl an.',
    'submit_invalid_name' => 'Vorname und Nachname sind erforderlich.',
    'submit_invalid_email' => 'Bitte geben Sie eine gültige E-Mail-Adresse ein.',
    'submit_invalid_phone' => 'Telefonnummer ist erforderlich.'
  ]);

  return $texts[$lang] ?? $texts['it'];
}

function t(string $key, string $lang): string {
  $texts = public_texts($lang);
  return $texts[$key] ?? $key;
}

function weekday_labels_localized(string $lang): array {
  $labels = [
    'it' => ['Lun', 'Mar', 'Mer', 'Gio', 'Ven', 'Sab', 'Dom'],
    'en' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
    'fr' => ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
    'de' => ['Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa', 'So'],
  ];
  return $labels[$lang] ?? $labels['it'];
}

function month_label_localized(DateTime $month, string $lang): string {
  $months = [
    'it' => [1 => 'Gennaio', 'Febbraio', 'Marzo', 'Aprile', 'Maggio', 'Giugno', 'Luglio', 'Agosto', 'Settembre', 'Ottobre', 'Novembre', 'Dicembre'],
    'en' => [1 => 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
    'fr' => [1 => 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'],
    'de' => [1 => 'Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember'],
  ];

  $monthNumber = (int) $month->format('n');
  $year = $month->format('Y');
  return ($months[$lang][$monthNumber] ?? $months['it'][$monthNumber]) . ' ' . $year;
}

function url_with_lang(string $path, string $lang, array $params = []): string {
  $params = array_filter(
    array_merge($params, ['lang' => $lang]),
    static fn($v) => $v !== null && $v !== ''
  );

  return $path . (!empty($params) ? '?' . http_build_query($params) : '');
}

function current_base_url(): string {
  $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
  $scheme = $https ? 'https' : 'http';
  $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
  return $scheme . '://' . $host;
}

function send_booking_email(array $payload): bool {
  $to = BOOKING_EMAIL_TO;
  $subject =
'[' . SITE_NAME . '] Nuova richiesta - ' .
($payload['first_name'] ?? '') . ' ' .
($payload['last_name'] ?? '') .
' - ' .
($payload['date'] ?? '');
  $lines = [];
  $lines[] = 'New booking request from ' . SITE_NAME;
  $lines[] = '';
  $lines[] = 'Data: ' . ($payload['date'] ?? '');
$lines[] = 'Tipologia: ' . ($payload['booking_type'] ?? '');
$lines[] = 'Orario arrivo: ' . ($payload['time'] ?? '');
$lines[] = 'Orario fine: ' . ($payload['end_time'] ?? '');
$lines[] = 'Partecipanti: ' . ($payload['participants'] ?? '');
  $lines[] = 'Language: ' . ($payload['lang'] ?? 'it');
  $lines[] = '';
  $lines[] = 'Name: ' . ($payload['first_name'] ?? '') . ' ' . ($payload['last_name'] ?? '');
  $lines[] = 'Email: ' . ($payload['email'] ?? '');
  $lines[] = 'Phone: ' . ($payload['phone'] ?? '');
  $lines[] = '';
  $lines[] = 'Notes: ' . ($payload['notes'] ?? '');
  $lines[] = '';
  $lines[] = 'Submitted at: ' . ($payload['submitted_at'] ?? '');
  $message = implode("\n", $lines);

  $fallbackReplyTo = booking_primary_email();
  if ($fallbackReplyTo === '') {
    $fallbackReplyTo = 'no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
  }

  $headers = [];
  $headers[] = 'From: ' . SITE_NAME . ' <no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '>';
  $headers[] = 'Reply-To: ' . (($payload['email'] ?? '') ?: $fallbackReplyTo);
  $headers[] = 'Content-Type: text/plain; charset=UTF-8';

  return @mail($to, $subject, $message, implode("\r\n", $headers));
}
