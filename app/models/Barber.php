<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class Barber
{
    public static function allActive(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT id, name, specialty, active FROM barbers WHERE active = 1 ORDER BY name ASC');
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, name, specialty, active FROM barbers WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $name, string $specialty = ''): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO barbers (name, specialty, active) VALUES (:name, :specialty, 1)');
        $stmt->execute([
            'name' => trim($name),
            'specialty' => trim($specialty),
        ]);
        return (int) $pdo->lastInsertId();
    }
}
