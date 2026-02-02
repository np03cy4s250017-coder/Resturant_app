<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class User
{
    public static function findByEmail(Database $db, string $email): ?array
    {
        return $db->fetch("SELECT * FROM users WHERE email = ? LIMIT 1", [$email]);
    }

    public static function findById(Database $db, int $id): ?array
    {
        return $db->fetch("SELECT * FROM users WHERE id = ? LIMIT 1", [$id]);
    }

    public static function createCustomer(Database $db, string $name, string $email, string $passwordHash): bool
    {
        return $db->execute(
            "INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'customer')",
            [$name, $email, $passwordHash]
        );
    }
}
