<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class Product
{
    public static function allActive(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT id, name, category, price, stock, active FROM products WHERE active = 1 ORDER BY category ASC, name ASC');
        return $stmt->fetchAll();
    }

    public static function create(string $name, string $category, float $price, int $stock): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO products (name, category, price, stock, active) VALUES (:name, :category, :price, :stock, 1)');
        $stmt->execute([
            'name' => trim($name),
            'category' => trim($category) !== '' ? trim($category) : 'Bebidas',
            'price' => $price,
            'stock' => max(0, $stock),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function updateStock(int $id, int $stock): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE products SET stock = :stock WHERE id = :id');
        return $stmt->execute([
            'stock' => max(0, $stock),
            'id' => $id,
        ]);
    }
}