<?php
\App\Core\View::partial('header', get_defined_vars());
\App\Core\View::partial('nav', get_defined_vars());
\App\Core\View::partial('flash', get_defined_vars());
?>

<div class="container">
  <div class="page-head">
    <h1>Admin Dashboard</h1>
    <p class="muted">Quick overview of today's activity.</p>
  </div>

  <div class="grid-3">
    <div class="stat card">
      <div class="stat-label">Orders Today</div>
      <div class="stat-value"><?php echo (int)($stats['orders_today'] ?? 0); ?></div>
    </div>
    <div class="stat card">
      <div class="stat-label">Revenue Today</div>
      <div class="stat-value">Rs <?php echo e(format_money($stats['revenue_today'] ?? 0)); ?></div>
    </div>
    <div class="stat card">
      <div class="stat-label">Menu Items</div>
      <div class="stat-value"><?php echo (int)$menuCount; ?></div>
    </div>
  </div>

  <div class="card">
    <h3>Shortcuts</h3>
    <div class="actions-row">
      <a class="btn btn-primary" href="<?php echo e(url('index.php?url=admin/menu')); ?>">Manage Menu</a>
      <a class="btn btn-outline" href="<?php echo e(url('index.php?url=admin/orders')); ?>">Manage Orders</a>
    </div>
  </div>
</div>

<?php \App\Core\View::partial('footer', get_defined_vars()); ?>
