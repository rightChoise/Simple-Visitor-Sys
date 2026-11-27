<?php
require __DIR__.'/config/bootstrap.php';
if (empty($_SESSION['mobile']) || empty($_SESSION['visit_token'])) go('index.php');
try { $existing=visitor($_SESSION['mobile']); } catch(PDOException $e) { error_log($e->getMessage()); fail('Database unavailable.', 'index.php'); }
page_start($existing ? 'Welcome back!' : 'Visitor details'); ?>
<p>Mobile: +91 <?=h($_SESSION['mobile'])?> · <a href="index.php">Change</a></p>
<form id="visit-form" action="submit.php" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=h(token())?>"><input type="hidden" name="visit_token" value="<?=h($_SESSION['visit_token'])?>">
<?php if (!$existing): ?>
<label for="name">Full name</label><input id="name" name="name" maxlength="100" autocomplete="name" required>
<label for="photo">Your photos</label>
<div class="photo-picker"><label for="photo">Choose from gallery</label><input id="photo" type="file" multiple accept="image/*"><label for="camera">Take a photo</label><input id="camera" type="file" accept="image/*" capture="environment"></div>
<p class="note">Choose gallery OR camera, or combine both. Add 1–3 photos. Large photos are automatically compressed to 2 MB or less.</p>
<div id="photo-list" class="photo-list"></div>
<p id="photo-status" class="note" role="status" aria-live="polite"></p>
<noscript><p class="error">Enable JavaScript to select and compress photos.</p></noscript>
<script src="assets/js/photos.js" defer></script>
<?php else: ?><p>We will use your saved details for this visit.</p><?php endif; ?>
<label for="reason">Visit reason</label><textarea id="reason" name="reason" maxlength="500" rows="4" required placeholder="Purpose of your visit"></textarea><button id="visit-submit" <?= !$existing ? 'disabled' : '' ?>>Submit visit</button></form>
<?php page_end(); ?>
