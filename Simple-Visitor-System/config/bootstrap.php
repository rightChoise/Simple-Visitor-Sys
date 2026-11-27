<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
$config = require __DIR__ . (is_file(__DIR__.'/db.php') ? '/db.php' : '/db.example.php');
function db() {
    global $config;
    static $pdo;
    if (!$pdo) {
        $pdo = new PDO('mysql:host='.$config['host'].';dbname='.$config['database'].';charset=utf8mb4', $config['user'], $config['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]);
        $pdo->exec("SET time_zone = '+05:30'");
    }
    return $pdo;
}
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function go($path) { header('Location: '.$path); exit; }
function token() { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_token() { if (!hash_equals(token(), (string)($_POST['csrf'] ?? ''))) { http_response_code(403); exit('Invalid request. Please go back and try again.'); } }
function visitor($mobile) { $q=db()->prepare('SELECT * FROM visitors WHERE mobile = ?'); $q->execute([$mobile]); return $q->fetch(); }
function fail($message, $page) { $_SESSION['error']=$message; go($page); }
function page_start($title) { ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"><meta name="color-scheme" content="light dark"><title><?=h($title)?> · House</title><link rel="stylesheet" href="assets/css/style.css"><script src="assets/js/theme.js" defer></script></head><body><header class="topbar"><a class="brand" href="index.php"><span class="brand-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3 11 12 3l9 8v9H6v-9M10 20v-6h4v6" stroke-linecap="round" stroke-linejoin="round"/></svg></span> House<span class="brand-secondary"> / Visitor check-in</span></a><button class="theme-toggle" id="theme-toggle" type="button" aria-label="Change appearance">Appearance: Auto</button></header><div class="shell"><aside class="intro"><span class="kicker">A LITTLE MORE WELCOME</span><h2>Good to<br>see you.</h2><p>A simple, private check-in for your visit. Your host will know you have arrived.</p><span class="intro-rule"></span><small>HOUSE · VISITOR EXPERIENCE</small></aside><main class="card"><p class="eyebrow"><?= $title==='Welcome!' ? '01 / CHECK IN' : ($title==='Visit submitted!' ? 'COMPLETE' : ($title==='TV sign in' ? 'HOST ACCESS' : '02 / YOUR VISIT')) ?></p><h1><?=h($title)?></h1><?php if(isset($_SESSION['error'])) { ?><p class="error" role="alert"><?=h($_SESSION['error'])?></p><?php unset($_SESSION['error']); } }
function page_end() { echo '</main></div><footer class="footer">House &nbsp; · &nbsp; Visitor management</footer></body></html>'; }
function field_length($s) { return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : preg_match_all('/./us', $s); }
