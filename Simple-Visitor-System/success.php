<?php
require __DIR__.'/config/bootstrap.php';
if (empty($_SESSION['submitted'])) go('index.php');
page_start('Visit submitted!'); ?>
<div class="success-mark" aria-hidden="true">✓</div><p>Your visit has been recorded. Please wait at the entrance.</p><a class="button" href="index.php">Back to start</a>
<?php page_end(); ?>
