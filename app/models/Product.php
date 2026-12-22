<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class Product
{
    public static function allActive(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT id, name, category, cost_price, price, stock, active FROM products WHERE active = 1 ORDER BY category ASC, name ASC');
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, name, category, cost_price, price, stock, active FROM products WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $name, string $category, float $price, int $stock, float $costPrice = 0.0): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO products (name, category, cost_price, price, stock, active) VALUES (:name, :category, :cost_price, :price, :stock, 1)');
        $stmt->execute([
            'name' => trim($name),
            'category' => trim($category) !== '' ? trim($category) : 'Bebidas',
            'cost_price' => max(0.0, $costPrice),
            'price' => $price,
            'stock' => max(0, $stock),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function decrementStock(int $id, int $qty): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE products SET stock = CASE WHEN stock - :qty < 0 THEN 0 ELSE stock - :qty END WHERE id = :id');
        return $stmt->execute(['qty' => max(1, $qty), 'id' => $id]);
    }
}