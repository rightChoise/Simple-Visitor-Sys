# House Visitor Management System

A single-house college demonstration using PHP, MySQL, HTML, CSS and vanilla JavaScript. No external runtime dependencies or frameworks.

## XAMPP setup
1. Copy this folder into `C:\xampp\htdocs\` (keep the folder name `house-visitor-management-system`). Start Apache and MySQL in XAMPP.
2. Open `http://localhost/phpmyadmin/`, choose Import, select `database.sql` and click Import/Go. It creates the database and two tables.
3. Copy `config/db.example.php` to `config/db.php`. Set your database credentials and a private TV password. The example uses XAMPP's typical local root account and blank password; its TV password is `change-this-password` and must be changed before shared use.
4. Open `http://localhost/house-visitor-management-system/` for check-in, and `http://localhost/house-visitor-management-system/tv.php` for the TV. Sign in with the configured TV password.
5. Ensure PHP PDO MySQL and Fileinfo extensions are enabled, the uploads/visitors folder is writable, and PHP upload_max_filesize is at least 2M and post_max_size is greater than 2M.

## Phone, TV and QR
For local testing, connect devices to the same accessible Wi-Fi. Find your computer's IPv4 address with `ipconfig`, for example `192.168.1.10`. Use `http://192.168.1.10/house-visitor-management-system/` on your phone and the same URL plus `tv.php` on the TV. Allow Apache through your local firewall if necessary. Do not use localhost on other devices. Keep the computer and XAMPP running.
On the TV page, enter your actual visitor URL in Check-in URL and select Update QR. The QR is generated locally and can be downloaded as SVG for printing or display. The URL is stored in the TV session; for persistent setup add `visitor_url` to config/db.php. Maximum URL length is 106 bytes. Do not use localhost for mobile check-in. Press Enable sound once on the TV to hear a three-second test chime and unlock future arrival alerts. Refreshing the page may require enabling sound again. The initial poll silently restores any active visitor; later new visit IDs ring once. Audio support depends on the TV browser.

## Version 1.1 upgrade
Back up your local `config/db.php` and `uploads/visitors/` before replacing source files. Keep your existing database; the schema is unchanged. Delete the obsolete `qr.php`. Visitor screens have responsive light/dark themes and system fonts; the TV uses simple solid surfaces for older browsers.

## Demo checklist
- Enter a fresh Indian mobile number, name, JPG/PNG photo (up to 2 MB) and reason; submit.
- Check the TV: full mobile, name, photo, reason and IST timestamp appear after the next poll.
- Enter the same number again: only the reason is requested. The visitors table should still have one record and visits should have two.
- Check that the display returns to waiting 300 seconds (5 minutes) after the latest visit was saved, including after refresh. New visits replace old ones; fast consecutive visits can be missed on screen but remain stored.
- Try invalid phone numbers, empty reasons and non-image uploads; verify rejection. Try the API without a TV login; expect 401. Direct uploads access must return 403 under Apache.

## Important limitations
Local demonstration only. No OTP: a person can impersonate a saved mobile number; the visitor form does not reveal saved personal details. No admin/history UI, no remote-access deployment or rate limiting. Use fictional data in demos. Apache must honor the supplied .htaccess restrictions; never expose private uploads directly. Use HTTPS, stronger authentication, rate limiting, data retention/deletion controls and a non-root DB account before real deployment. Photos are retained until manually removed with their records. The TV displays the latest visit for the remaining portion of 300 seconds (5 minutes) since submission, not 300 seconds (5 minutes) after each browser refresh. The next poll is scheduled 3 seconds after the previous request completes. Older TV compatibility depends on the actual browser.

## GitHub
Do not commit `config/db.php`, QR images with private URLs, real uploads, database dumps or screenshots containing real personal data. `.gitignore` excludes the local configuration and uploaded photos. GitHub Pages cannot run PHP/MySQL.

## Files
- `index.php`: mobile entry and lookup; `visitor.php`: new/returning form; `submit.php`: validation and transactional save; `success.php`: confirmation.
- `tv.php`: password-protected display; `api/latest_visitor.php`: authenticated JSON; `photo.php`: authenticated photo delivery.
- `config/bootstrap.php`: shared session, PDO connection and helpers; `config/db.example.php`: sample settings.
- `assets/css/`: mobile and TV styles; `assets/js/tv.js`: polling; `theme.js`: appearance control; `api/checkin_qr.php` and `config/qr_encoder.php`: local SVG QR generation; `assets/audio/arrival.wav`: original three-second chime.
- `database.sql`: importable schema; `uploads/visitors/`: local image storage.
