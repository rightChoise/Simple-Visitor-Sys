<?php require __DIR__.'/config/bootstrap.php'; page_start('Scan to check in'); ?>
<?php if (is_file(__DIR__.'/assets/images/qr.png')): ?><img src="assets/images/qr.png" alt="Visitor check-in QR code" style="width:100%;height:auto"><?php else: ?><p>QR not configured. See README for setup.</p><?php endif; ?>
<p>Scan with your phone camera to open the visitor form.</p>
<?php page_end(); ?>
