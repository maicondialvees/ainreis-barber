<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class Service
{
    public static function allActive(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT id, name, price, duration_minutes, active FROM services WHERE active = 1 ORDER BY price ASC');
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, name, price, duration_minutes, active FROM services WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $name, float $price, int $durationMinutes = 30): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO services (name, price, duration_minutes, active) VALUES (:name, :price, :duration, 1)');
        $stmt->execute([
            'name' => trim($name),
            'price' => $price,
            'duration' => max(10, $durationMinutes),
        ]);
        return (int) $pdo->lastInsertId();
    }
}
