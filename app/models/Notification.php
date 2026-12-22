<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class Notification
{
    public static function create(string $title, string $message): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO notifications (title, message, is_read) VALUES (:title, :message, 0)');
        $stmt->execute([
            'title' => trim($title),
            'message' => trim($message),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function latest(int $limit = 10): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, title, message, is_read, created_at FROM notifications ORDER BY id DESC LIMIT :lim');
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function unreadCount(): int
    {
        $pdo = Database::getConnection();
        return (int) $pdo->query('SELECT COUNT(*) FROM notifications WHERE is_read = 0')->fetchColumn();
    }

    public static function markAllRead(): void
    {
        $pdo = Database::getConnection();
        $pdo->exec('UPDATE notifications SET is_read = 1 WHERE is_read = 0');
    }
}