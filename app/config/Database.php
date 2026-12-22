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
                cpf TEXT,
                email TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                provider TEXT DEFAULT 'local',
                role TEXT DEFAULT 'client',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS barbers (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                role_title TEXT DEFAULT 'Barbeiro',
                specialty TEXT,
                commission_rate REAL DEFAULT 40.0,
                active INTEGER DEFAULT 1
            );

            CREATE TABLE IF NOT EXISTS services (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                price REAL NOT NULL,
                duration_minutes INTEGER NOT NULL DEFAULT 30,
                active INTEGER DEFAULT 1
            );

            CREATE TABLE IF NOT EXISTS products (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                category TEXT DEFAULT 'Bebidas',
                cost_price REAL NOT NULL DEFAULT 0,
                price REAL NOT NULL,
                stock INTEGER NOT NULL DEFAULT 0,
                active INTEGER DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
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

            CREATE TABLE IF NOT EXISTS cash_entries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                entry_type TEXT NOT NULL,
                category TEXT NOT NULL,
                description TEXT NOT NULL,
                barber_id INTEGER,
                product_id INTEGER,
                quantity INTEGER DEFAULT 1,
                unit_cost REAL DEFAULT 0,
                gross_amount REAL NOT NULL,
                fee_amount REAL DEFAULT 0,
                payment_method TEXT DEFAULT 'pix',
                entry_date DATE NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS notifications (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                message TEXT NOT NULL,
                is_read INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ");

        $colsUsers = array_column($pdo->query("PRAGMA table_info(users)")->fetchAll(), 'name');
        if (!in_array('cpf', $colsUsers, true)) {
            $pdo->exec("ALTER TABLE users ADD COLUMN cpf TEXT");
        }
        if (!in_array('provider', $colsUsers, true)) {
            $pdo->exec("ALTER TABLE users ADD COLUMN provider TEXT DEFAULT 'local'");
        }

        $colsBarbers = array_column($pdo->query("PRAGMA table_info(barbers)")->fetchAll(), 'name');
        if (!in_array('role_title', $colsBarbers, true)) {
            $pdo->exec("ALTER TABLE barbers ADD COLUMN role_title TEXT DEFAULT 'Barbeiro'");
        }
        if (!in_array('commission_rate', $colsBarbers, true)) {
            $pdo->exec("ALTER TABLE barbers ADD COLUMN commission_rate REAL DEFAULT 40.0");
        }

        $colsProducts = array_column($pdo->query("PRAGMA table_info(products)")->fetchAll(), 'name');
        if (!in_array('cost_price', $colsProducts, true)) {
            $pdo->exec("ALTER TABLE products ADD COLUMN cost_price REAL NOT NULL DEFAULT 0");
        }

        if ((int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() === 0) {
            $stmt = $pdo->prepare("INSERT INTO users (name, cpf, email, password, provider, role) VALUES (?, ?, ?, ?, 'local', 'admin')");
            $stmt->execute(['Administrador', null, 'admin@ainreis.com', password_hash('123456', PASSWORD_DEFAULT)]);
        }

        if ((int) $pdo->query("SELECT COUNT(*) FROM barbers")->fetchColumn() === 0) {
            $pdo->exec("
                INSERT INTO barbers (name, role_title, specialty, commission_rate) VALUES
                ('Carlos Silva', 'Barbeiro Senior', 'Corte Degradê & Barba', 45.0),
                ('Rafael Souza', 'Barbeiro', 'Clássico & Tesoura', 40.0)
            ");
        }

        if ((int) $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn() === 0) {
            $pdo->exec("
                INSERT INTO services (name, price, duration_minutes) VALUES
                ('Corte Masculino', 40.00, 30),
                ('Barba Completa', 30.00, 30),
                ('Combo Corte + Barba', 65.00, 60),
                ('Sobrancelha', 15.00, 15)
            ");
        }

        if ((int) $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn() === 0) {
            $pdo->exec("
                INSERT INTO products (name, category, cost_price, price, stock) VALUES
                ('Heineken Long Neck', 'Cervejas', 6.50, 12.00, 24),
                ('Stella Artois Long Neck', 'Cervejas', 6.00, 11.00, 18),
                ('Água Mineral', 'Bebidas', 1.80, 5.00, 30),
                ('Pomada Modeladora Matte', 'Cuidados', 16.00, 35.00, 15),
                ('Óleo para Barba', 'Cuidados', 19.00, 42.00, 10)
            ");
        }
    }
}