<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class User
{
    public static function findByEmail(string $email): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, name, cpf, email, password, provider, role, created_at FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => strtolower(trim($email))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findByCpf(string $cpfDigits): ?array
    {
        if ($cpfDigits === '') {
            return null;
        }
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, name, cpf, email, provider, role FROM users WHERE cpf = :cpf LIMIT 1');
        $stmt->execute(['cpf' => $cpfDigits]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $name, string $cpfDigits, string $email, string $password, string $provider = 'local', string $role = 'client'): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            INSERT INTO users (name, cpf, email, password, provider, role)
            VALUES (:name, :cpf, :email, :password, :provider, :role)
        ');
        $stmt->execute([
            'name' => trim($name),
            'cpf' => $cpfDigits !== '' ? $cpfDigits : null,
            'email' => strtolower(trim($email)),
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'provider' => $provider,
            'role' => $role,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function findOrCreateSocial(string $provider, string $email, string $name): array
    {
        $emailNorm = strtolower(trim($email));
        $existing = self::findByEmail($emailNorm);
        if ($existing) {
            unset($existing['password']);
            return $existing;
        }

        $randomPass = bin2hex(random_bytes(16));
        $id = self::create($name, '', $emailNorm, $randomPass, $provider, 'client');
        return [
            'id' => $id,
            'name' => $name,
            'cpf' => null,
            'email' => $emailNorm,
            'provider' => $provider,
            'role' => 'client',
        ];
    }

    public static function verifyCredentials(string $email, string $password): ?array
    {
        $user = self::findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            return null;
        }

        unset($user['password']);
        return $user;
    }
}