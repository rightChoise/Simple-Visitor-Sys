<?php
require __DIR__.'/../config/bootstrap.php';
require __DIR__.'/../config/qr_encoder.php';
if (empty($_SESSION['tv_auth'])) { http_response_code(401); exit; }
$url=trim((string)($_SESSION['qr_url'] ?? $config['visitor_url'] ?? ''));
if (!$url || !filter_var($url,FILTER_VALIDATE_URL) || !preg_match('~^https?://~i',$url) || strlen($url)>106) { http_response_code(400); exit; }
header('Content-Type: image/svg+xml');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
if (isset($_GET['download'])) header('Content-Disposition: attachment; filename="house-check-in.svg"');
echo qr_svg($url);
