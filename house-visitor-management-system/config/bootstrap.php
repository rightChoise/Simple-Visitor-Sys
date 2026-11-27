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
function page_start($title) { ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=h($title)?></title><link rel="stylesheet" href="assets/css/style.css"></head><body><main class="card"><p class="eyebrow">HOUSE VISITOR SYSTEM</p><h1><?=h($title)?></h1><?php if(isset($_SESSION['error'])) { ?><p class="error" role="alert"><?=h($_SESSION['error'])?></p><?php unset($_SESSION['error']); } }
function page_end() { echo '</main></body></html>'; }
function field_length($s) { return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : preg_match_all('/./us', $s); }
