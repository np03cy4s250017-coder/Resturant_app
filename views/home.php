<?php
\App\Core\View::partial('header', get_defined_vars());
\App\Core\View::partial('nav', get_defined_vars());
\App\Core\View::partial('flash', get_defined_vars());
?>

<div class="container">
  <div class="page-head">
    <h1>Menu</h1>
    <p class="muted">Browse items, add to cart, and place your order.</p>
  </div>

  <div class="filters card">
    <div class="filters-row">
      <div class="field">
        <label for="menuSearch">Search</label>
        <input id="menuSearch" type="text" placeholder="Search by item name..." value="<?php echo e($q ?? ''); ?>" data-search-url="<?php echo e(url('index.php?url=search')); ?>">
      </div>

      <div class="field">
        <label for="categorySelect">Category</label>
        <select id="categorySelect">
          <option value="">All Categories</option>
          <?php foreach (($categories ?? []) as $c): ?>
            <option value="<?php echo (int)$c['id']; ?>" <?php echo (!empty($selectedCategory) && (int)$selectedCategory === (int)$c['id']) ? 'selected' : ''; ?>>
              <?php echo e($c['name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="field field-btn">
        <label>&nbsp;</label>
        <button class="btn btn-outline" id="clearFilters" type="button">Clear</button>
      </div>
    </div>
    <div class="hint muted">Live search uses Fetch API (no page reload).</div>
  </div>

  <div id="menuResults" class="menu-grid">
    <?php
      $base_url = BASE_URL;
      require __DIR__ . '/partials/menu_items_fragment.php';
    ?>
  </div>

  <?php if (!is_logged_in()): ?>
    <div class="note card">
      <strong>Note:</strong> Please login/register to add items to cart and checkout.
    </div>
  <?php endif; ?>
</div>

<?php \App\Core\View::partial('footer', get_defined_vars()); ?>
