<?php
\App\Core\View::partial('header', get_defined_vars());
\App\Core\View::partial('nav', get_defined_vars());
\App\Core\View::partial('flash', get_defined_vars());

$csrf = csrf_token();
?>

<div class="container">
  <div class="page-head">
    <h1>Order #<?php echo (int)$order['id']; ?></h1>
    <p class="muted">Placed on <?php echo e($order['created_at']); ?></p>
  </div>

  <div class="card">
    <div class="order-meta">
      <div>
        <div class="muted small">Current Status</div>
        <div id="orderStatusBadge"><?php echo status_badge((string)$order['status']); ?></div>
      </div>

      <div class="status-update">
        <div class="muted small">Update Status</div>
        <select id="statusSelect">
          <?php
            $statuses = ['pending','preparing','ready','completed'];
            foreach ($statuses as $s):
          ?>
            <option value="<?php echo e($s); ?>" <?php echo ((string)$order['status'] === $s) ? 'selected' : ''; ?>>
              <?php echo ucfirst($s); ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button
          class="btn btn-primary"
          type="button"
          id="updateStatusBtn"
          data-endpoint="<?php echo e(url('index.php?url=admin/orders/status')); ?>"
          data-order-id="<?php echo (int)$order['id']; ?>"
          data-csrf="<?php echo e($csrf); ?>"
        >
          Update (AJAX)
        </button>
        <div id="statusMsg" class="muted small"></div>
      </div>
    </div>

    <hr>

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

  <a class="btn btn-outline" href="<?php echo e(url('index.php?url=admin/orders')); ?>">Back to Orders</a>
</div>

<?php \App\Core\View::partial('footer', get_defined_vars()); ?>
