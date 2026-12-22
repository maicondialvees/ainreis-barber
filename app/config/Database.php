<?php

namespace App\Config;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $dbPath = dirname(__DIR__, 2) . '/database/barber.sqlite';

            try {
                self::$instance = new PDO('sqlite:' . $dbPath);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

                self::initializeSchema(self::$instance);
            } catch (PDOException $e) {
                die('Erro de conexão com o banco de dados: ' . $e->getMessage());
            }
        }

        return self::$instance;
    }

    private static function initializeSchema(PDO $pdo): void
    {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                role TEXT DEFAULT 'admin',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS barbers (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                specialty TEXT,
                active INTEGER DEFAULT 1
            );

            CREATE TABLE IF NOT EXISTS services (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                price REAL NOT NULL,
                duration_minutes INTEGER NOT NULL DEFAULT 30,
                active INTEGER DEFAULT 1
            );

            CREATE TABLE IF NOT EXISTS appointments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                client_name TEXT NOT NULL,
                client_phone TEXT NOT NULL,
                barber_id INTEGER NOT NULL,
                service_id INTEGER NOT NULL,
                appointment_date DATE NOT NULL,
                appointment_time TEXT NOT NULL,
                status TEXT DEFAULT 'pendente',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (barber_id) REFERENCES barbers(id),
                FOREIGN KEY (service_id) REFERENCES services(id)
            );
        ");

        $checkAdmin = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        if ($checkAdmin == 0) {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
            $stmt->execute(['Administrador', 'admin@ainreis.com', password_hash('123456', PASSWORD_DEFAULT)]);
        }

        $checkBarbers = $pdo->query("SELECT COUNT(*) FROM barbers")->fetchColumn();
        if ($checkBarbers == 0) {
            $pdo->exec("
                INSERT INTO barbers (name, specialty) VALUES
                ('Carlos Silva', 'Corte Degradê & Barba'),
                ('Rafael Souza', 'Clássico & Tesoura')
            ");
        }

        $checkServices = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
        if ($checkServices == 0) {
            $pdo->exec("
                INSERT INTO services (name, price, duration_minutes) VALUES
                ('Corte Masculino', 40.00, 30),
                ('Barba Completa', 30.00, 30),
                ('Combo Corte + Barba', 65.00, 60),
                ('Sobrancelha', 15.00, 15)
            ");
        }
    }
}
