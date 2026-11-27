<?php
require __DIR__.'/config/bootstrap.php';
if (empty($_SESSION['tv_auth'])) { http_response_code(403); exit; }
session_write_close();
$file=(string)($_GET['file'] ?? '');
if (!preg_match('/^[a-f0-9]{32}\.(jpg|png)$/D',$file)) { http_response_code(404); exit; }
$path=__DIR__.'/uploads/visitors/'.$file;
if (!is_file($path)) { http_response_code(404); exit; }
header('Content-Type: '.(substr($file,-3)==='jpg'?'image/jpeg':'image/png'));
header('X-Content-Type-Options: nosniff'); header('Cache-Control: private, no-store'); readfile($path);
