<?php
$flash = flash_get('global');
if ($flash):
  $type = $flash['type'] ?? 'info';
  $msg = $flash['message'] ?? '';
?>
  <div class="container">
    <div class="alert alert-<?php echo e($type); ?>">
      <?php echo e($msg); ?>
    </div>
  </div>
<?php endif; ?>
