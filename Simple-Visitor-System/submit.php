<?php
require __DIR__.'/config/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('index.php');
if (empty($_POST) && !empty($_SERVER['CONTENT_LENGTH'])) fail('Upload too large. Choose fewer or smaller photos.','visitor.php');
check_token();
if (empty($_SESSION['mobile']) || empty($_SESSION['visit_token']) || !hash_equals($_SESSION['visit_token'], (string)($_POST['visit_token'] ?? ''))) go('index.php');
$mobile=$_SESSION['mobile'];
$reason=trim((string)($_POST['reason'] ?? ''));
if ($reason==='' || field_length($reason)>500 || !preg_match('//u',$reason)) fail('Enter a valid visit reason (up to 500 characters).','visitor.php');
$pdo=null; $locked=false; $error=null;
try {
    $pdo=db();
    $locked=(int)$pdo->query("SELECT GET_LOCK('house_visitor_photo_fifo',10)")->fetchColumn()===1;
    if (!$locked) throw new RuntimeException('Busy');
    $existing=visitor($mobile); $images=[];
    if (!$existing) {
        $name=trim((string)($_POST['name'] ?? ''));
        if ($name==='' || field_length($name)>100 || !preg_match('//u',$name)) throw new InvalidArgumentException('Enter a valid name (up to 100 characters).');
        $files=$_FILES['photos'] ?? [];
        $indices=[];
        foreach (($files['error'] ?? []) as $i=>$code) {
            if ($code!==UPLOAD_ERR_NO_FILE) $indices[]=$i;
        }
        if (count($indices)<1 || count($indices)>3) throw new InvalidArgumentException('Choose between 1 and 3 photos.');
        $total=0;
        $finfo=new finfo(FILEINFO_MIME_TYPE);
        foreach ($indices as $i) {
            $tmp=$files['tmp_name'][$i];
            if ($files['error'][$i]!==UPLOAD_ERR_OK || $files['size'][$i]>2097152 || !is_uploaded_file($tmp)) throw new InvalidArgumentException('Each photo must be up to 2 MB.');
            $total += $files['size'][$i];
            if ($total>6291456) throw new InvalidArgumentException('Combined photos must be up to 6 MB.');
            $mime=$finfo->file($tmp);
            if (!in_array($mime,['image/jpeg','image/png'],true) || !@getimagesize($tmp)) throw new InvalidArgumentException('Only valid JPG and PNG images are accepted.');
            $images[]=[$mime,$tmp];
        }
    }
    $pdo->beginTransaction();
    if ($existing) $id=$existing['id'];
    else {
        $q=$pdo->prepare('INSERT INTO visitors (name,mobile,created_at) VALUES (?,?,NOW())');
        $q->execute([$name,$mobile]); $id=$pdo->lastInsertId();
        $q=$pdo->prepare('INSERT INTO visitor_photos (visitor_id,mime,image_data) VALUES (?,?,?)');
        foreach ($images as $image) {
            $q->bindValue(1,$id,PDO::PARAM_INT); $q->bindValue(2,$image[0]); $q->bindValue(3,file_get_contents($image[1]),PDO::PARAM_LOB); $q->execute();
        }
        $excess=max(0,(int)$pdo->query('SELECT COUNT(*) FROM visitor_photos')->fetchColumn()-10);
        if ($excess) $pdo->exec('DELETE FROM visitor_photos ORDER BY id ASC LIMIT '.$excess);
    }
    $q=$pdo->prepare('INSERT INTO visits (visitor_id,reason,visit_time) VALUES (?,?,NOW())');
    $q->execute([$id,$reason]); $pdo->commit();
} catch(Throwable $e) {
    if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
    error_log($e->getMessage()); $error=$e instanceof InvalidArgumentException ? $e->getMessage() : 'Could not save the visit. Please try again.';
} finally {
    if ($locked) $pdo->query("SELECT RELEASE_LOCK('house_visitor_photo_fifo')");
}
if ($error) fail($error,'visitor.php');
unset($_SESSION['mobile'],$_SESSION['visit_token']); $_SESSION['submitted']=true; go('success.php');
