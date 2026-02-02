<?php
// expects: $items, $base_url
if (empty($items)) {
    echo '<div class="empty">No matching items found.</div>';
    return;
}

$currentCat = '';
foreach ($items as $it) {
    if ($currentCat !== $it['category_name']) {
        $currentCat = $it['category_name'];
        echo '<h3 class="section-title">' . e($currentCat) . '</h3>';
    }
    ?>
    <div class="card menu-card">
        <div class="menu-card-body">
            <div class="menu-title"><?php echo e($it['name']); ?></div>
            <div class="menu-desc"><?php echo e($it['description']); ?></div>
            <div class="menu-bottom">
                <div class="menu-price">Rs <?php echo e(format_money($it['price'])); ?></div>
                <form method="post" action="<?php echo e(url('index.php?url=cart/add')); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="item_id" value="<?php echo (int)$it['id']; ?>">
                    <button class="btn btn-primary" type="submit">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>
    <?php
}
