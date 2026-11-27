# Simple Visitor

A lightweight visitor registration and TV display application designed to run on a local XAMPP network and later on a hosted server. Visitors open the registration form using a QR code displayed on the TV page, submit their details and attach photos using either their camera or gallery. The TV displays incoming visitors and plays a short notification sound.

## Features specified in planning
- Light-mode interface only.
- QR code integrated into `tv.php`, with a download option; no separate `qr.php` page.
- Automatic registration URL generation using the host's usable LAN IPv4 address locally, and the public application URL when deployed.
- New-visitor notification sound lasting 2–4 seconds.
- Camera or gallery input; neither source requires the other.
- Client-side image compression to 2 MB or less, with aggregate upload limits compatible with unchanged XAMPP settings.
- Database image retention capped at 10 images; the oldest image is removed when another arrives.

## Technology stack
PHP, Apache (XAMPP), MySQL/MariaDB, HTML, CSS and JavaScript. Browser image compression, QR generation and TV refresh are intended to use lightweight browser/PHP components. Exact library names and versions must be checked against the repository.

## Local setup (XAMPP on Windows)
1. Install XAMPP and start Apache and MySQL in its control panel.
2. Copy the application directory to `C:\xampp\htdocs\simple-visitor`.
3. Open `http://localhost/phpmyadmin/`, create the database expected by the application, and import the project's actual SQL schema if provided.
4. Configure the application's database connection using its existing configuration mechanism. `.env.example` documents proposed settings; it is not automatically loaded unless the application implements an environment loader.
5. Open `http://localhost/simple-visitor/` (assuming the registration form is the default entry point) and `http://localhost/simple-visitor/tv.php`.
6. Run `ipconfig` and verify the generated QR URL uses the active LAN adapter's IPv4 address. Connect the phone to the same reachable network. Permit Apache through the firewall on trusted private networks if necessary.
7. Enable sound on the TV page with a user interaction if the browser blocks autoplay. Camera access may require HTTPS or a browser-supported file capture fallback.

No changes to `php.ini` are intended. Check effective `upload_max_filesize`, `post_max_size` and `max_file_uploads` before validating the upload flow.

## Deployment
Deployed URL: Not supplied / not verified.

For production, use HTTPS, a public application URL, restricted database credentials, access controls for the TV and stored images, and trusted reverse-proxy configuration if applicable. Do not expose a local XAMPP installation directly to the internet.

## Documentation and testing
See [ASSUMPTIONS.md](ASSUMPTIONS.md), [AI_LOG.md](AI_LOG.md), [ARCHITECTURE.md](ARCHITECTURE.md), [TESTS.md](TESTS.md) and [COMMIT_PLAN.md](COMMIT_PLAN.md).
