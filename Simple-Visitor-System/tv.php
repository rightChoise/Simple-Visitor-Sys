<?php
require __DIR__.'/config/bootstrap.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    check_token();
    if (hash_equals($config['tv_password'], (string)($_POST['password'] ?? ''))) { session_regenerate_id(true); $_SESSION['tv_auth']=true; go('tv.php'); }
    fail('Incorrect password.','tv.php');
}
if (empty($_SESSION['tv_auth'])) { page_start('TV sign in'); ?>
<form method="post"><input type="hidden" name="csrf" value="<?=h(token())?>"><label for="password">TV password</label><input type="password" id="password" name="password" required><button>Open display</button></form>
<?php page_end(); exit; }
require __DIR__.'/config/qr_url.php';
$qrUrl=checkin_url();
$qrError=$_SESSION['error'] ?? ''; unset($_SESSION['error']);
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>House · Live display</title><link rel="stylesheet" href="assets/css/tv.css"></head><body>
<header><strong>House <small> / Live display</small></strong><div class="controls"><span id="status" role="status">Connecting...</span><button id="sound" type="button">Enable sound</button></div></header>
<main class="layout"><div class="stage"><section id="waiting"><div class="waiting-icon" aria-hidden="true">⌂</div><p class="tag">READY FOR CHECK-IN</p><h1>Waiting for visitor</h1><p>New arrivals will appear here automatically.</p></section><section id="visitor" hidden><div id="photos"></div><div class="details"><p class="tag">NEW VISITOR</p><h1 id="name"></h1><p id="mobile"></p><p class="label">Visit reason</p><p id="reason"></p><p class="label">Arrival time · IST</p><p id="time"></p></div></section></div>
<aside class="qr"><p class="tag">VISITOR CHECK-IN</p><h2>Scan to visit</h2><?php if ($qrUrl && filter_var($qrUrl,FILTER_VALIDATE_URL) && preg_match('~^https?://~i',$qrUrl) && strlen($qrUrl)<=106): ?><img src="api/checkin_qr.php" alt="Scan this QR code to open visitor check-in"><a class="download" href="api/checkin_qr.php?download=1" download="house-check-in.svg">Download QR ↓</a><?php elseif (is_file(__DIR__.'/assets/images/qr.png')): ?><img src="assets/images/qr.png" alt="Visitor check-in QR"><a class="download" href="assets/images/qr.png" download="house-check-in.png">Download QR ↓</a><?php else: ?><div class="qr-placeholder">Network URL unavailable. Open TV using the server LAN IP or domain.</div><?php endif; ?>
<code><?=h($qrUrl)?></code><?php if($qrError): ?><p role="alert"><?=h($qrError)?></p><?php endif; ?><p>Open your phone camera and scan the code.</p></aside></main><footer>House · Visitor management <span>Updates every 3 seconds</span></footer><audio id="chime" preload="auto" src="assets/audio/arrival.wav"></audio><script src="assets/js/tv.js"></script></body></html>