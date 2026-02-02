<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Category;
use App\Models\MenuItem;

class AdminMenuController
{
    public function list(): void
    {
        require_admin();
        global $db;

        $items = MenuItem::allWithCategory($db, false);
        View::render('admin/menu_list', ['items' => $items]);
    }

    public function createForm(): void
    {
        require_admin();
        global $db;

        $categories = Category::all($db);
        View::render('admin/menu_create', ['categories' => $categories]);
    }

    public function create(): void
    {
        require_admin();
        if (!is_post()) redirect('index.php?url=admin/menu/create');
        csrf_require();
        global $db;

        $categoryId = request_int('category_id');
        $name = request_string('name', 120);
        $desc = request_string('description', 500);
        $price = (float)($_POST['price'] ?? 0);
        $isAvail = isset($_POST['is_available']) ? 1 : 0;

        if ($categoryId <= 0 || $name === '' || $price <= 0) {
            flash_set('global', 'Please fill all required fields.', 'warning');
            redirect('index.php?url=admin/menu/create');
        }

        MenuItem::create($db, $categoryId, $name, $desc, $price, $isAvail);
        flash_set('global', 'Menu item added.', 'success');
        redirect('index.php?url=admin/menu');
    }

    public function editForm(): void
    {
        require_admin();
        global $db;

        $id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
        $item = MenuItem::find($db, $id);
        if (!$item) {
            flash_set('global', 'Menu item not found.', 'danger');
            redirect('index.php?url=admin/menu');
        }

        $categories = Category::all($db);

        View::render('admin/menu_edit', [
            'item' => $item,
            'categories' => $categories
        ]);
    }

    public function edit(): void
    {
        require_admin();
        if (!is_post()) redirect('index.php?url=admin/menu');
        csrf_require();
        global $db;

        $id = request_int('id');
        $categoryId = request_int('category_id');
        $name = request_string('name', 120);
        $desc = request_string('description', 500);
        $price = (float)($_POST['price'] ?? 0);
        $isAvail = isset($_POST['is_available']) ? 1 : 0;

        if ($id <= 0 || $categoryId <= 0 || $name === '' || $price <= 0) {
            flash_set('global', 'Please fill all required fields.', 'warning');
            redirect('index.php?url=admin/menu/edit&id=' . $id);
        }

        MenuItem::update($db, $id, $categoryId, $name, $desc, $price, $isAvail);
        flash_set('global', 'Menu item updated.', 'success');
        redirect('index.php?url=admin/menu');
    }

    public function delete(): void
    {
        require_admin();
        if (!is_post()) redirect('index.php?url=admin/menu');
        csrf_require();
        global $db;

        $id = request_int('id');
        MenuItem::delete($db, $id);

        flash_set('global', 'Menu item deleted.', 'success');
        redirect('index.php?url=admin/menu');
    }

    public function toggle(): void
    {
        require_admin();
        if (!is_post()) redirect('index.php?url=admin/menu');
        csrf_require();
        global $db;

        $id = request_int('id');
        MenuItem::toggleAvailability($db, $id);

        flash_set('global', 'Availability updated.', 'success');
        redirect('index.php?url=admin/menu');
    }
}
