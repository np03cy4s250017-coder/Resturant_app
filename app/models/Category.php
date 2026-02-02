<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Category
{
    public static function all(Database $db): array
    {
        return $db->fetchAll("SELECT * FROM categories ORDER BY name ASC");
    }

    public static function find(Database $db, int $id): ?array
    {
        return $db->fetch("SELECT * FROM categories WHERE id = ? LIMIT 1", [$id]);
    }

    public static function create(Database $db, string $name): bool
    {
        return $db->execute("INSERT INTO categories (name) VALUES (?)", [$name]);
    }

    public static function update(Database $db, int $id, string $name): bool
    {
        return $db->execute("UPDATE categories SET name = ? WHERE id = ?", [$name, $id]);
    }

    public static function delete(Database $db, int $id): bool
    {
        return $db->execute("DELETE FROM categories WHERE id = ?", [$id]);
    }
}
