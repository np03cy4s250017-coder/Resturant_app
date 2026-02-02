<?php
\App\Core\View::partial('header', get_defined_vars());
\App\Core\View::partial('nav', get_defined_vars());
\App\Core\View::partial('flash', get_defined_vars());
?>

<div class="container">
  <div class="page-head">
    <h1>Edit Menu Item</h1>
    <p class="muted">Update details or availability.</p>
  </div>

  <div class="card form-card">
    <form method="post" action="<?php echo e(url('index.php?url=admin/menu/edit')); ?>">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>">

      <div class="grid-2">
        <div class="field">
          <label>Category</label>
          <select name="category_id" required>
            <?php foreach ($categories as $c): ?>
              <option value="<?php echo (int)$c['id']; ?>" <?php echo ((int)$item['category_id'] === (int)$c['id']) ? 'selected' : ''; ?>>
                <?php echo e($c['name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label>Price (Rs)</label>
          <input type="number" step="0.01" name="price" value="<?php echo e($item['price']); ?>" required>
        </div>
      </div>

      <div class="field">
        <label>Item Name</label>
        <input type="text" name="name" value="<?php echo e($item['name']); ?>" maxlength="120" required>
      </div>

      <div class="field">
        <label>Description</label>
        <textarea name="description" rows="4" maxlength="500"><?php echo e($item['description']); ?></textarea>
      </div>

      <div class="field">
        <label class="checkbox">
          <input type="checkbox" name="is_available" <?php echo ((int)$item['is_available'] === 1) ? 'checked' : ''; ?>>
          Available
        </label>
      </div>

      <div class="actions-row">
        <button class="btn btn-primary" type="submit">Update</button>
        <a class="btn btn-outline" href="<?php echo e(url('index.php?url=admin/menu')); ?>">Back</a>
      </div>
    </form>
  </div>
</div>

<?php \App\Core\View::partial('footer', get_defined_vars()); ?>
