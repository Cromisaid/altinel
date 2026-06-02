Al Tinèl Booking Website (PHP)
================================

Upload all files to your hosting (same folder).
Make sure the 'data' folder is writable by PHP.

IMPORTANT SETTINGS
- Edit config.php:
  - BOOKING_EMAIL_TO (already set)
  - BOOKING_PHONE (already set)
  - ADMIN_PASSWORD (CHANGE IT)

ADMIN
- Open /admin/
- Login with ADMIN_PASSWORD
- Block/unblock dates and view booking requests

NOTES ABOUT EMAIL
This project uses PHP mail(). On some hosting it may be disabled.
Even if email fails, the request is saved in /data/requests.json.
