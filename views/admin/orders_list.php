<?php
\App\Core\View::partial('header', get_defined_vars());
\App\Core\View::partial('nav', get_defined_vars());
\App\Core\View::partial('flash', get_defined_vars());
?>

<div class="container">
  <div class="page-head">
    <h1>Order Management</h1>
    <p class="muted">View and update order statuses.</p>
  </div>

  <div class="card">
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Date</th>
            <th class="right">Total</th>
            <th>Status</th>
            <th class="right">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $o): ?>
            <tr>
              <td><?php echo (int)$o['id']; ?></td>
              <td><?php echo e($o['customer_name']); ?><div class="muted small"><?php echo e($o['customer_email']); ?></div></td>
              <td><?php echo e($o['created_at']); ?></td>
              <td class="right">Rs <?php echo e(format_money($o['total_amount'])); ?></td>
              <td><?php echo status_badge((string)$o['status']); ?></td>
              <td class="right">
                <a class="btn btn-small" href="<?php echo e(url('index.php?url=admin/orders/view&id=' . (int)$o['id'])); ?>">View</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php \App\Core\View::partial('footer', get_defined_vars()); ?>
