<?php
require __DIR__.'/config/bootstrap.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') go('index.php');
check_token();
if (empty($_SESSION['mobile']) || empty($_SESSION['visit_token']) || !hash_equals($_SESSION['visit_token'], (string)($_POST['visit_token'] ?? ''))) go('index.php');
$mobile=$_SESSION['mobile'];
$reason=trim((string)($_POST['reason'] ?? ''));
if ($reason==='' || field_length($reason)>500 || !preg_match('//u',$reason)) fail('Enter a valid visit reason (up to 500 characters).','visitor.php');
$filePath=null; $pdo=null;
try {
    $pdo=db(); $existing=visitor($mobile);
    if (!$existing) {
        $name=trim((string)($_POST['name'] ?? ''));
        if ($name==='' || field_length($name)>100 || !preg_match('//u',$name)) fail('Enter a valid name (up to 100 characters).','visitor.php');
        $photo=$_FILES['photo'] ?? null;
        if (!$photo || $photo['error']!==UPLOAD_ERR_OK || $photo['size']>2097152 || !is_uploaded_file($photo['tmp_name'])) fail('Upload a JPG or PNG photo up to 2 MB.','visitor.php');
        $mime=(new finfo(FILEINFO_MIME_TYPE))->file($photo['tmp_name']);
        $ext=['image/jpeg'=>'jpg','image/png'=>'png'][$mime] ?? null;
        if (!$ext || !@getimagesize($photo['tmp_name'])) fail('Invalid image file.','visitor.php');
        $filename=bin2hex(random_bytes(16)).'.'.$ext;
        $filePath=__DIR__.'/uploads/visitors/'.$filename;
        if (!move_uploaded_file($photo['tmp_name'],$filePath)) throw new RuntimeException('Upload failed');
    }
    $pdo->beginTransaction();
    if ($existing) { $id=$existing['id']; }
    else {
        $q=$pdo->prepare('INSERT INTO visitors (name,mobile,photo,created_at) VALUES (?,?,?,NOW())');
        $q->execute([$name,$mobile,$filename]); $id=$pdo->lastInsertId();
    }
    $q=$pdo->prepare('INSERT INTO visits (visitor_id,reason,visit_time) VALUES (?,?,NOW())');
    $q->execute([$id,$reason]); $pdo->commit();
    unset($_SESSION['mobile'],$_SESSION['visit_token']); $_SESSION['submitted']=true;
    go('success.php');
} catch(Throwable $e) {
    if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
    if ($filePath && is_file($filePath)) unlink($filePath);
    error_log($e->getMessage()); fail('Could not save the visit. Please try again.','visitor.php');
}
