<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/lib/functions.php';

header('Content-Type: application/json; charset=utf-8');

session_start();
$lang = public_lang();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok' => false, 'message' => t('submit_invalid_method', $lang)]);
  exit;
}

if (!csrf_check($_POST['csrf'] ?? null)) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'message' => t('submit_invalid_session', $lang)]);
  exit;
}

$date = trim((string) ($_POST['date'] ?? ''));
$time = trim((string) ($_POST['time'] ?? ''));
$bookingType = trim((string) ($_POST['booking_type'] ?? ''));
$endTime = trim((string) ($_POST['end_time'] ?? ''));
$participants = trim((string) ($_POST['participants'] ?? ''));
$first = trim((string) ($_POST['first_name'] ?? ''));
$last = trim((string) ($_POST['last_name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$phone = normalize_phone((string) ($_POST['phone'] ?? ''));
$notes = trim((string) ($_POST['notes'] ?? ''));

if (!$date || !validate_date($date)) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'message' => t('submit_invalid_date', $lang)]);
  exit;
}

$blocked = get_blocked_dates();
if (is_past_date($date)) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'message' => t('submit_past_date', $lang)]);
  exit;
}
if (is_date_blocked($date, $blocked)) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'message' => t('submit_booked_date', $lang)]);
  exit;
}

if (!$time || !validate_time($time)) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'message' => t('submit_invalid_time', $lang)]);
  exit;
}
if (!$bookingType) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'message' => 'Seleziona la tipologia di prenotazione']);
  exit;
}

if (!$endTime || !validate_time($endTime)) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'message' => 'Inserisci un orario di fine valido']);
  exit;
}
if (!$participants) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'message' => t('submit_invalid_participants', $lang)]);
  exit;
}

if (!$first || !$last) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'message' => t('submit_invalid_name', $lang)]);
  exit;
}

if (!$email || !validate_email($email)) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'message' => t('submit_invalid_email', $lang)]);
  exit;
}

if (!$phone) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'message' => t('submit_invalid_phone', $lang)]);
  exit;
}

$payload = [
  'id' => bin2hex(random_bytes(8)),
  'date' => $date,
  'time' => $time,
  'end_time' => $endTime,
  'booking_type' => $bookingType,
  'participants' => $participants,
  'first_name' => $first,
  'last_name' => $last,
  'email' => $email,
  'phone' => $phone,
  'notes' => $notes,
  'lang' => $lang,
  'status' => 'pending',
  'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
  'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 180),
  'submitted_at' => (new DateTime())->format('Y-m-d H:i:s'),
];

$okSave = add_request($payload);
if (!$okSave) {
  http_response_code(500);
  echo json_encode(['ok' => false, 'message' => t('submit_save_error', $lang)]);
  exit;
}

send_booking_email($payload);

echo json_encode(['ok' => true]);
