<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class Appointment
{
    public static function hasConflict(int $barberId, string $date, string $time): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT COUNT(*)
            FROM appointments
            WHERE barber_id = :barber_id
              AND appointment_date = :appointment_date
              AND appointment_time = :appointment_time
              AND status != :cancelled
        ');
        $stmt->execute([
            'barber_id' => $barberId,
            'appointment_date' => $date,
            'appointment_time' => $time,
            'cancelled' => 'cancelado',
        ]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            INSERT INTO appointments (
                client_name, client_phone, barber_id, service_id, appointment_date, appointment_time, status
            ) VALUES (
                :client_name, :client_phone, :barber_id, :service_id, :appointment_date, :appointment_time, :status
            )
        ');
        $stmt->execute([
            'client_name' => trim($data['client_name']),
            'client_phone' => trim($data['client_phone']),
            'barber_id' => (int) $data['barber_id'],
            'service_id' => (int) $data['service_id'],
            'appointment_date' => $data['appointment_date'],
            'appointment_time' => $data['appointment_time'],
            'status' => $data['status'] ?? 'pendente',
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function allWithDetails(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('
            SELECT
                a.id,
                a.client_name,
                a.client_phone,
                a.appointment_date,
                a.appointment_time,
                a.status,
                a.created_at,
                b.name AS barber_name,
                s.name AS service_name,
                s.price AS service_price
            FROM appointments a
            INNER JOIN barbers b ON b.id = a.barber_id
            INNER JOIN services s ON s.id = a.service_id
            ORDER BY a.appointment_date DESC, a.appointment_time DESC
        ');
        return $stmt->fetchAll();
    }

    public static function updateStatus(int $id, string $status): bool
    {
        $allowed = ['pendente', 'confirmado', 'concluido', 'cancelado'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE appointments SET status = :status WHERE id = :id');
        return $stmt->execute([
            'status' => $status,
            'id' => $id,
        ]);
    }
}
