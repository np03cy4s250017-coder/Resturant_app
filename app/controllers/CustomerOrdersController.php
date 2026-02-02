<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Order;

class CustomerOrdersController
{
    public function index(): void
    {
        require_login();
        global $db;

        $userId = (int)($_SESSION['user']['id'] ?? 0);
        $orders = Order::byUser($db, $userId);

        View::render('customer/orders', [
            'orders' => $orders
        ]);
    }

    public function details(): void
    {
        require_login();
        global $db;

        $id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
        $order = Order::find($db, $id);

        if (!$order || (int)$order['user_id'] !== (int)($_SESSION['user']['id'] ?? 0)) {
            flash_set('global', 'Order not found.', 'danger');
            redirect('index.php?url=my-orders');
        }

        $items = Order::items($db, $id);

        View::render('customer/order_details', [
            'order' => $order,
            'items' => $items
        ]);
    }
}
