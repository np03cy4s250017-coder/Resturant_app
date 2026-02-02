<?php
\App\Core\View::partial('header', get_defined_vars());
\App\Core\View::partial('nav', get_defined_vars());
\App\Core\View::partial('flash', get_defined_vars());
?>

<div class="container">
  <div class="page-head">
    <h1>Menu Management</h1>
    <p class="muted">Add, edit, delete items and toggle availability.</p>
  </div>

  <div class="actions-row">
    <a class="btn btn-primary" href="<?php echo e(url('index.php?url=admin/menu/create')); ?>">+ Add Item</a>
  </div>

  <div class="card">
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Category</th>
            <th>Name</th>
            <th class="right">Price</th>
            <th>Available</th>
            <th class="right">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td><?php echo (int)$it['id']; ?></td>
              <td><?php echo e($it['category_name']); ?></td>
              <td><?php echo e($it['name']); ?></td>
              <td class="right">Rs <?php echo e(format_money($it['price'])); ?></td>
              <td><?php echo ((int)$it['is_available'] === 1) ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-muted">No</span>'; ?></td>
              <td class="right">
                <a class="btn btn-small" href="<?php echo e(url('index.php?url=admin/menu/edit&id=' . (int)$it['id'])); ?>">Edit</a>

                <form class="inline" method="post" action="<?php echo e(url('index.php?url=admin/menu/toggle')); ?>">
                  <?php echo csrf_field(); ?>
                  <input type="hidden" name="id" value="<?php echo (int)$it['id']; ?>">
                  <button class="btn btn-small btn-outline" type="submit">Toggle</button>
                </form>

                <form class="inline" method="post" action="<?php echo e(url('index.php?url=admin/menu/delete')); ?>" onsubmit="return confirm('Delete this item?');">
                  <?php echo csrf_field(); ?>
                  <input type="hidden" name="id" value="<?php echo (int)$it['id']; ?>">
                  <button class="btn btn-small btn-danger" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php \App\Core\View::partial('footer', get_defined_vars()); ?>
