<?php
require __DIR__.'/config/bootstrap.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    check_token();
    if (hash_equals($config['tv_password'], (string)($_POST['password'] ?? ''))) { session_regenerate_id(true); $_SESSION['tv_auth']=true; go('tv.php'); }
    fail('Incorrect password.','tv.php');
}
if (empty($_SESSION['tv_auth'])) { page_start('TV sign in'); ?>
<form method="post"><input type="hidden" name="csrf" value="<?=h(token())?>"><label for="password">TV password</label><input type="password" id="password" name="password" required><button>Open display</button></form>
<?php page_end(); exit; } ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Visitor display</title><link rel="stylesheet" href="assets/css/tv.css"></head><body><header>HOUSE VISITOR SYSTEM <span id="status">Connecting...</span></header><main><section id="waiting"><h1>Waiting for visitor...</h1></section><section id="visitor" hidden><img id="photo" alt="Visitor photo"><div class="details"><p class="tag">NEW VISITOR</p><h1 id="name"></h1><p id="mobile"></p><p class="label">Visit reason</p><p id="reason"></p><p class="label">Arrival time (IST)</p><p id="time"></p></div></section></main><script src="assets/js/tv.js"></script></body></html>
