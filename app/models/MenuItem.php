<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class MenuItem
{
    public static function countAll(Database $db): int
    {
        $row = $db->fetch("SELECT COUNT(*) AS c FROM menu_items");
        return (int)($row['c'] ?? 0);
    }

    public static function allWithCategory(Database $db, bool $onlyAvailable = false): array
    {
        $sql = "SELECT mi.*, c.name AS category_name
                FROM menu_items mi
                JOIN categories c ON c.id = mi.category_id";
        $params = [];
        if ($onlyAvailable) {
            $sql .= " WHERE mi.is_available = 1";
        }
        $sql .= " ORDER BY c.name ASC, mi.name ASC";
        return $db->fetchAll($sql, $params);
    }

    public static function search(Database $db, string $q, ?int $categoryId = null): array
    {
        $q = trim($q);
        $sql = "SELECT mi.*, c.name AS category_name
                FROM menu_items mi
                JOIN categories c ON c.id = mi.category_id
                WHERE mi.is_available = 1 AND mi.name LIKE ?";
        $params = ['%' . $q . '%'];

        if ($categoryId) {
            $sql .= " AND mi.category_id = ?";
            $params[] = $categoryId;
        }

        $sql .= " ORDER BY c.name ASC, mi.name ASC";
        return $db->fetchAll($sql, $params);
    }

    public static function find(Database $db, int $id): ?array
    {
        return $db->fetch("SELECT * FROM menu_items WHERE id = ? LIMIT 1", [$id]);
    }

    public static function create(Database $db, int $categoryId, string $name, string $desc, float $price, int $isAvail): bool
    {
        return $db->execute(
            "INSERT INTO menu_items (category_id, name, description, price, is_available) VALUES (?, ?, ?, ?, ?)",
            [$categoryId, $name, $desc, $price, $isAvail]
        );
    }

    public static function update(Database $db, int $id, int $categoryId, string $name, string $desc, float $price, int $isAvail): bool
    {
        return $db->execute(
            "UPDATE menu_items SET category_id=?, name=?, description=?, price=?, is_available=? WHERE id=?",
            [$categoryId, $name, $desc, $price, $isAvail, $id]
        );
    }

    public static function delete(Database $db, int $id): bool
    {
        return $db->execute("DELETE FROM menu_items WHERE id = ?", [$id]);
    }

    public static function toggleAvailability(Database $db, int $id): bool
    {
        return $db->execute("UPDATE menu_items SET is_available = IF(is_available=1,0,1) WHERE id = ?", [$id]);
    }
}
