<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Appointment;
use App\Models\Barber;
use App\Models\Notification;
use App\Models\Service;

class HomeController
{
    public function index(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
        $barbers = Barber::allActive();
        $services = Service::allActive();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $viewPath = dirname(__DIR__) . '/views/home/index.php';
        require $viewPath;
    }

    public function storeAppointment(): void
    {
        $clientName = trim((string) ($_POST['client_name'] ?? ''));
        $clientPhone = trim((string) ($_POST['client_phone'] ?? ''));
        $barberId = (int) ($_POST['barber_id'] ?? 0);
        $serviceId = (int) ($_POST['service_id'] ?? 0);
        $date = trim((string) ($_POST['appointment_date'] ?? ''));
        $time = trim((string) ($_POST['appointment_time'] ?? ''));

        if ($clientName === '' || $clientPhone === '' || $barberId <= 0 || $serviceId <= 0 || $date === '' || $time === '') {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Preencha todos os campos para agendar.'];
            header('Location: /');
            exit;
        }

        $barber = Barber::find($barberId);
        $service = Service::find($serviceId);

        if (!$barber || !$service) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Barbeiro ou serviço inválido.'];
            header('Location: /');
            exit;
        }

        if (Appointment::hasConflict($barberId, $date, $time)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Este horário já está ocupado para o barbeiro selecionado.'];
            header('Location: /');
            exit;
        }

        Appointment::create([
            'client_name' => $clientName,
            'client_phone' => $clientPhone,
            'barber_id' => $barberId,
            'service_id' => $serviceId,
            'appointment_date' => $date,
            'appointment_time' => $time,
            'status' => 'pendente',
        ]);

        Notification::create(
            'Novo Agendamento',
            "{$clientName} agendou {$service['name']} com {$barber['name']} para " . date('d/m/Y', strtotime($date)) . " às {$time}."
        );

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Agendamento realizado com sucesso! Aguarde a confirmação.'];
        header('Location: /');
        exit;
    }
}