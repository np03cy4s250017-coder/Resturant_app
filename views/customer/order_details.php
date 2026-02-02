<?php
\App\Core\View::partial('header', get_defined_vars());
\App\Core\View::partial('nav', get_defined_vars());
\App\Core\View::partial('flash', get_defined_vars());
?>

<div class="container">
  <div class="page-head">
    <h1>Order #<?php echo (int)$order['id']; ?></h1>
    <p class="muted">Placed on <?php echo e($order['created_at']); ?> • Status: <?php echo status_badge((string)$order['status']); ?></p>
  </div>

  <div class="card">
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Item</th>
            <th class="right">Unit Price</th>
            <th class="center">Qty</th>
            <th class="right">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td><?php echo e($it['item_name']); ?></td>
              <td class="right">Rs <?php echo e(format_money($it['unit_price'])); ?></td>
              <td class="center"><?php echo (int)$it['quantity']; ?></td>
              <td class="right">Rs <?php echo e(format_money(((float)$it['unit_price']) * ((int)$it['quantity']))); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="order-total">
      Total: <strong>Rs <?php echo e(format_money($order['total_amount'])); ?></strong>
    </div>
  </div>

  <a class="btn btn-outline" href="<?php echo e(url('index.php?url=my-orders')); ?>">Back to Orders</a>
</div>

<?php \App\Core\View::partial('footer', get_defined_vars()); ?>
