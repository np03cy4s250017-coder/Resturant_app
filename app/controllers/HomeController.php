<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Category;
use App\Models\MenuItem;

class HomeController
{
    public function index(): void
    {
        global $db;

        $categoryId = isset($_GET['category']) && is_numeric($_GET['category']) ? (int)$_GET['category'] : null;
        $q = trim((string)($_GET['q'] ?? ''));

        $categories = Category::all($db);

        if ($q !== '') {
            $items = MenuItem::search($db, $q, $categoryId);
        } else {
            $all = MenuItem::allWithCategory($db, true);
            // group by category in the view
            $items = $all;
        }

        View::render('home', [
            'categories' => $categories,
            'items' => $items,
            'selectedCategory' => $categoryId,
            'q' => $q,
        ]);
    }

    public function search(): void
    {
        global $db;

        $q = trim((string)($_GET['q'] ?? ''));
        $categoryId = isset($_GET['category']) && is_numeric($_GET['category']) ? (int)$_GET['category'] : null;

        $items = MenuItem::search($db, $q, $categoryId);

        // Return HTML fragment
        header('Content-Type: text/html; charset=UTF-8');
        $base_url = BASE_URL;
        require __DIR__ . '/../../views/partials/menu_items_fragment.php';
    }
}
