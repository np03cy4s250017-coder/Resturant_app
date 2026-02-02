<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\MenuItem;
use App\Models\Order;

class AdminDashboardController
{
    public function index(): void
    {
        require_admin();
        global $db;

        $stats = Order::statsToday($db);
        $menuCount = MenuItem::countAll($db);

        View::render('admin/dashboard', [
            'stats' => $stats,
            'menuCount' => $menuCount
        ]);
    }
}
