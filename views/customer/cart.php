<?php
\App\Core\View::partial('header', get_defined_vars());
\App\Core\View::partial('nav', get_defined_vars());
\App\Core\View::partial('flash', get_defined_vars());
?>

<div class="container">
  <div class="page-head">
    <h1>Your Cart</h1>
    <p class="muted">Update quantities, remove items, or checkout.</p>
  </div>

  <?php if (empty($cart)): ?>
    <div class="empty card">Your cart is empty.</div>
  <?php else: ?>
    <form method="post" action="<?php echo e(url('index.php?url=cart/update')); ?>" class="card">
      <?php echo csrf_field(); ?>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Item</th>
              <th class="right">Price</th>
              <th class="center">Qty</th>
              <th class="right">Subtotal</th>
              <th class="center">Remove</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($cart as $row): ?>
              <tr>
                <td><?php echo e($row['name']); ?></td>
                <td class="right">Rs <?php echo e(format_money($row['price'])); ?></td>
                <td class="center">
                  <input class="qty-input" type="number" min="0" max="20" name="qty[<?php echo (int)$row['id']; ?>]" value="<?php echo (int)$row['qty']; ?>">
                </td>
                <td class="right">Rs <?php echo e(format_money(((float)$row['price']) * ((int)$row['qty']))); ?></td>
                <td class="center">
                  <button class="btn btn-small btn-danger" type="submit" name="remove_id" value="<?php echo (int)$row['id']; ?>">X</button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="cart-footer">
        <div class="total">Total: <strong>Rs <?php echo e(format_money($total)); ?></strong></div>
        <div class="cart-actions">
          <button class="btn btn-outline" type="submit">Update Cart</button>
        </div>
      </div>
    </form>

    <form method="post" action="<?php echo e(url('index.php?url=cart/checkout')); ?>" class="checkout-bar">
      <?php echo csrf_field(); ?>
      <button class="btn btn-primary btn-block" type="submit">Checkout & Place Order</button>
    </form>
  <?php endif; ?>
</div>

<?php \App\Core\View::partial('footer', get_defined_vars()); ?>
