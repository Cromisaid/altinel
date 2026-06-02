<?php
/**
 * Al Tinèl Booking Website - Config
 * IMPORTANT:
 * 1) Change ADMIN_PASSWORD before going live.
 * 2) Ensure the /data folder is writable by PHP (chmod 755 or 775/777 depending on hosting).
 */

declare(strict_types=1);

date_default_timezone_set('Europe/Zurich'); // adjust if needed

define('SITE_NAME', 'Al Tinèl');
// Email that receives booking requests from the website.
define('BOOKING_EMAIL_TO', 'info@altinel.ch');
// Email shown publicly on the website.
define('BOOKING_PUBLIC_EMAIL', 'info@altinel.ch');
define('BOOKING_PHONE', '+41 79 484 29 76');

// Admin area (simple password)
define('ADMIN_PASSWORD', 'Admin.altinel'); // <-- change this

// Data files
define('BLOCKED_DATES_FILE', __DIR__ . '/data/blocked_dates.json');
define('REQUESTS_FILE', __DIR__ . '/data/requests.json');
