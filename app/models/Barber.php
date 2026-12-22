<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class Barber
{
    public static function allActive(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT id, name, role_title, specialty, commission_rate, active FROM barbers WHERE active = 1 ORDER BY name ASC');
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, name, role_title, specialty, commission_rate, active FROM barbers WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $name, string $specialty, string $roleTitle = 'Barbeiro', float $commissionRate = 40.0): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO barbers (name, role_title, specialty, commission_rate, active) VALUES (:name, :role_title, :specialty, :commission_rate, 1)');
        $stmt->execute([
            'name' => trim($name),
            'role_title' => trim($roleTitle) !== '' ? trim($roleTitle) : 'Barbeiro',
            'specialty' => trim($specialty),
            'commission_rate' => max(0.0, min(100.0, $commissionRate)),
        ]);
        return (int) $pdo->lastInsertId();
    }
}