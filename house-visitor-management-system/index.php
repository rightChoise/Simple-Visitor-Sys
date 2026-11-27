<?php
require __DIR__.'/config/bootstrap.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    check_token();
    $mobile=trim((string)($_POST['mobile'] ?? ''));
    if (!preg_match('/^[6-9][0-9]{9}$/D', $mobile)) fail('Enter a valid 10-digit Indian mobile number.', 'index.php');
    try { visitor($mobile); } catch (PDOException $e) { error_log($e->getMessage()); fail('Database unavailable. Check the setup and try again.', 'index.php'); }
    $_SESSION['mobile']=$mobile;
    $_SESSION['visit_token']=bin2hex(random_bytes(32));
    go('visitor.php');
}
page_start('Welcome!'); ?>
<p>Enter your mobile number to check in.</p>
<form method="post"><input type="hidden" name="csrf" value="<?=h(token())?>"><label for="mobile">Mobile number</label><div class="phone"><span>+91</span><input id="mobile" name="mobile" type="tel" inputmode="numeric" autocomplete="tel-national" pattern="[6-9][0-9]{9}" maxlength="10" required placeholder="9876543210"></div><button>Continue</button></form>
<p class="note">Your details and photo are stored for visitor management and shown to the homeowner.</p>
<?php page_end(); ?>
