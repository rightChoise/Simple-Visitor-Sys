# House Visitor Management System v1.4

Simple PHP/MySQL visitor check-in with light-only responsive Apple-inspired UI, a lightweight TV display, automatic QR and a local 3-second arrival chime. No external libraries.

## XAMPP setup
1. Extract the project into `C:\xampp\htdocs\house-visitor-management-system`.
2. Start Apache and MySQL. Import `database.sql` in phpMyAdmin for a fresh install.
3. Copy `config/db.example.php` to `config/db.php`; set credentials and a strong TV password.
4. No PHP or MySQL settings changes are normally needed with standard XAMPP limits (2 MiB per upload, 8 MiB POST). If your installation has lower custom limits, choose smaller files.
5. Open `http://localhost/house-visitor-management-system/` and `tv.php`. Sign in and enable sound once.

## QR
The TV automatically uses the request hostname/domain and HTTPS scheme; when opened via localhost it tries the server's route-selected IPv4 address (the network address also visible in ipconfig) or hostname resolution. No URL form. On a machine with VPNs or multiple adapters, open TV using the correct LAN IPv4 from ipconfig if the detected address is wrong. Phone and computer must share an accessible network. On public hosting use the public domain; behind a reverse proxy configure PHP HTTPS correctly or set optional `visitor_url` in private db.php. QR encoder supports URLs up to 106 bytes. Download is SVG.

## Photos and retention
New visitor uploads 1–3 JPEG/PNG photos, maximum 2 MiB each and 6 MiB combined, using gallery OR camera, or both. Photos are prepared in the browser before upload: large decodable images are resized and JPEG-compressed to at most 2 MiB each. A shared selection accepts up to three photos and supports removal. Unsupported/corrupt images or images too large for browser memory must be replaced. JavaScript and a modern visitor browser are required. Actual bytes are stored in `visitor_photos` as MEDIUMBLOB, not in uploads. A database advisory lock serializes registrations and a transaction inserts photos, deletes oldest IDs above 10 total across all visitors, and saves the visit. Existing visitors still enter only reason. If all their photos have expired, TV shows a placeholder. Visitor names, numbers and visit history remain. Database backups may still contain deleted photos. TV polls every 3 seconds; latest visit stays up to 5 minutes from submission. A new visit triggers a 3-second sound after enabling audio; multiple fast visits may be skipped.

## Upgrade from v1.2 or v1.3
Replace source files, keep private config and existing database. No SQL migration required. Camera capture is a native browser hint; desktop or unsupported devices may show a normal file picker.

## Upgrade from v1.1
Back up database, config and photos. Import `migration_v1.2.sql` once into the existing database instead of fresh schema. It preserves visitor/visit rows and makes the legacy photo column nullable. Old disk photos are not imported or displayed by this version; keep a private backup or securely remove them if not needed. New images obey the global cap. Replace files, remove obsolete theme.js, restore private config. Do not upload backups or visitor data to GitHub.

## Files
- index.php / visitor.php / submit.php / success.php: check-in, lookup, registration, persistence and confirmation.
- tv.php / assets/js/tv.js: TV view, gallery, polling and sound.
- api/latest_visitor.php / photo.php: authenticated visit metadata and image delivery.
- api/checkin_qr.php / config/qr_url.php / config/qr_encoder.php: automatic URL, QR SVG and download.
- config/bootstrap.php / db.example.php: shared helpers, PDO and configuration.
- assets/css/: light-only visitor and TV styles.
- database.sql / migration_v1.2.sql: fresh schema and legacy upgrade.

No OTP: phone numbers are not verified identities. Use HTTPS and additional security controls before public real-world deployment. Live MySQL and real-device testing remain required.
