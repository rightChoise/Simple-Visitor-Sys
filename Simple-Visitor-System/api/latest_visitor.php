<?php
require __DIR__.'/../config/bootstrap.php';
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
if (empty($_SESSION['tv_auth'])) { http_response_code(401); echo json_encode(['error'=>'Unauthorized']); exit; }
session_write_close();
try {
    $row=db()->query('SELECT visits.id, visits.visitor_id, visitors.name, visitors.mobile, visits.reason, visits.visit_time, TIMESTAMPDIFF(SECOND, visits.visit_time, NOW()) AS age FROM visits JOIN visitors ON visitors.id=visits.visitor_id ORDER BY visits.id DESC LIMIT 1')->fetch();
    if (!$row || (int)$row['age']>=300) { echo json_encode(['visitor'=>null]); exit; }
    $row['remaining']=max(0,300-(int)$row['age']); unset($row['age']);
    $q=db()->prepare('SELECT id FROM visitor_photos WHERE visitor_id=? ORDER BY id ASC'); $q->execute([$row['visitor_id']]);
    $row['photos']=array_map(function($id){ return 'photo.php?id='.rawurlencode($id); },$q->fetchAll(PDO::FETCH_COLUMN)); unset($row['visitor_id']);
    $row['visit_time']=date('d M Y, h:i:s A',strtotime($row['visit_time']));
    echo json_encode(['visitor'=>$row],JSON_UNESCAPED_UNICODE);
} catch(Throwable $e) { error_log($e->getMessage()); http_response_code(500); echo json_encode(['error'=>'Database unavailable']); }
