<nav class="navbar">
  <div class="container nav-inner">
    <a class="brand" href="<?php echo e(url('index.php')); ?>">
      🍽️ <?php echo e($app_name ?? 'Restaurant App'); ?>
    </a>

    <div class="nav-links">
      <a href="<?php echo e(url('index.php')); ?>">Menu</a>

      <?php if (is_logged_in() && !is_admin()): ?>
        <a href="<?php echo e(url('index.php?url=cart')); ?>">Cart</a>
        <a href="<?php echo e(url('index.php?url=my-orders')); ?>">My Orders</a>
      <?php endif; ?>

      <?php if (is_admin()): ?>
        <a href="<?php echo e(url('index.php?url=admin')); ?>">Admin</a>
        <a href="<?php echo e(url('index.php?url=admin/menu')); ?>">Menu</a>
        <a href="<?php echo e(url('index.php?url=admin/orders')); ?>">Orders</a>
      <?php endif; ?>

      <?php if (!is_logged_in()): ?>
        <a href="<?php echo e(url('index.php?url=login')); ?>">Login</a>
        <a class="btn btn-small" href="<?php echo e(url('index.php?url=register')); ?>">Register</a>
      <?php else: ?>
        <form class="inline" method="post" action="<?php echo e(url('index.php?url=logout')); ?>">
          <?php echo csrf_field(); ?>
          <button class="btn btn-small btn-outline" type="submit">Logout</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</nav>
