<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Order;

class AdminOrdersController
{
    public function list(): void
    {
        require_admin();
        global $db;

        $orders = Order::all($db);
        View::render('admin/orders_list', ['orders' => $orders]);
    }

    public function details(): void
    {
        require_admin();
        global $db;

        $id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
        $order = Order::find($db, $id);

        if (!$order) {
            flash_set('global', 'Order not found.', 'danger');
            redirect('index.php?url=admin/orders');
        }

        $items = Order::items($db, $id);

        View::render('admin/order_details', [
            'order' => $order,
            'items' => $items
        ]);
    }

    public function updateStatus(): void
    {
        require_admin();
        if (!is_post()) {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        if (!csrf_verify()) {
            http_response_code(403);
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['success' => false, 'message' => 'CSRF token invalid']);
            return;
        }

        global $db;

        $orderId = request_int('order_id');
        $status = (string)($_POST['status'] ?? '');

        $allowed = ['pending', 'preparing', 'ready', 'completed'];
        if ($orderId <= 0 || !in_array($status, $allowed, true)) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['success' => false, 'message' => 'Invalid data']);
            return;
        }

        $ok = Order::updateStatus($db, $orderId, $status);

        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success' => $ok, 'status' => $status]);
    }
}
