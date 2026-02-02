<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Order
{
    public static function create(Database $db, int $userId, float $total, string $status = 'pending'): int
    {
        $db->execute(
            "INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, ?)",
            [$userId, $total, $status]
        );
        return (int)$db->lastInsertId();
    }

    public static function addItem(Database $db, int $orderId, int $menuItemId, string $name, float $unitPrice, int $qty): bool
    {
        return $db->execute(
            "INSERT INTO order_items (order_id, menu_item_id, item_name, unit_price, quantity) VALUES (?, ?, ?, ?, ?)",
            [$orderId, $menuItemId, $name, $unitPrice, $qty]
        );
    }

    public static function byUser(Database $db, int $userId): array
    {
        return $db->fetchAll(
            "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC",
            [$userId]
        );
    }

    public static function find(Database $db, int $orderId): ?array
    {
        return $db->fetch("SELECT * FROM orders WHERE id = ? LIMIT 1", [$orderId]);
    }

    public static function items(Database $db, int $orderId): array
    {
        return $db->fetchAll("SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC", [$orderId]);
    }

    public static function all(Database $db): array
    {
        return $db->fetchAll(
            "SELECT o.*, u.name AS customer_name, u.email AS customer_email
             FROM orders o
             JOIN users u ON u.id = o.user_id
             ORDER BY o.created_at DESC"
        );
    }

    public static function updateStatus(Database $db, int $orderId, string $status): bool
    {
        return $db->execute("UPDATE orders SET status = ? WHERE id = ?", [$status, $orderId]);
    }

    public static function statsToday(Database $db): array
    {
        $row = $db->fetch(
            "SELECT 
                COUNT(*) AS orders_today,
                COALESCE(SUM(total_amount),0) AS revenue_today
             FROM orders
             WHERE DATE(created_at) = CURDATE()"
        );
        return $row ?: ['orders_today' => 0, 'revenue_today' => 0];
    }
}
