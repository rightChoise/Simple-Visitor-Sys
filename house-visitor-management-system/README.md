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
Generate a static QR for your actual visitor URL using a trusted QR generator, save it as `assets/images/qr.png`, and open `qr.php` on the outdoor screen. A printed QR also works. The image is deliberately not bundled because your network address is unknown.

## Demo checklist
- Enter a fresh Indian mobile number, name, JPG/PNG photo (up to 2 MB) and reason; submit.
- Check the TV: full mobile, name, photo, reason and IST timestamp appear after the next poll.
- Enter the same number again: only the reason is requested. The visitors table should still have one record and visits should have two.
- Check that the display returns to waiting 60 seconds after the latest visit was saved, including after refresh. New visits replace old ones; fast consecutive visits can be missed on screen but remain stored.
- Try invalid phone numbers, empty reasons and non-image uploads; verify rejection. Try the API without a TV login; expect 401. Direct uploads access must return 403 under Apache.

## Important limitations
Local demonstration only. No OTP: a person can impersonate a saved mobile number; the visitor form does not reveal saved personal details. No admin/history UI, no remote-access deployment or rate limiting. Use fictional data in demos. Apache must honor the supplied .htaccess restrictions; never expose private uploads directly. Use HTTPS, stronger authentication, rate limiting, data retention/deletion controls and a non-root DB account before real deployment. Photos are retained until manually removed with their records. The TV displays the latest visit for the remaining portion of 60 seconds since submission, not 60 seconds after each browser refresh. The next poll is scheduled 3 seconds after the previous request completes. Older TV compatibility depends on the actual browser.

## GitHub
Do not commit `config/db.php`, QR images with private URLs, real uploads, database dumps or screenshots containing real personal data. `.gitignore` excludes the local configuration and uploaded photos. GitHub Pages cannot run PHP/MySQL.

## Files
- `index.php`: mobile entry and lookup; `visitor.php`: new/returning form; `submit.php`: validation and transactional save; `success.php`: confirmation.
- `tv.php`: password-protected display; `api/latest_visitor.php`: authenticated JSON; `photo.php`: authenticated photo delivery.
- `config/bootstrap.php`: shared session, PDO connection and helpers; `config/db.example.php`: sample settings.
- `assets/css/`: mobile and TV styles; `assets/js/tv.js`: polling; `qr.php`: static QR display.
- `database.sql`: importable schema; `uploads/visitors/`: local image storage.
