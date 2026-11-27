<?php
require __DIR__.'/config/bootstrap.php';
if (empty($_SESSION['tv_auth'])) { http_response_code(403); exit; }
session_write_close();
$id=filter_var($_GET['id'] ?? '',FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
if (!$id) { http_response_code(404); exit; }
$q=db()->prepare('SELECT mime,image_data FROM visitor_photos WHERE id=?'); $q->execute([$id]); $photo=$q->fetch();
if (!$photo) { http_response_code(404); exit; }
header('Content-Type: '.$photo['mime']); header('X-Content-Type-Options: nosniff'); header('Cache-Control: private, no-store'); echo $photo['image_data'];
