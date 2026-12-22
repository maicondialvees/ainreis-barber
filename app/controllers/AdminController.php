<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Appointment;
use App\Models\Barber;
use App\Models\Notification;
use App\Models\Product;
use App\Models\Service;

class AdminController
{
    private function requireAuth(): void
    {
        if (empty($_SESSION['user'])) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Faça login para acessar o painel.'];
            header('Location: /login');
            exit;
        }
    }

    public function dashboard(): void
    {
        $this->requireAuth();

        $appointments = Appointment::allWithDetails();
        $barbers = Barber::allActive();
        $services = Service::allActive();
        $products = Product::allActive();
        $notifications = Notification::latest(8);
        $unreadCount = Notification::unreadCount();

        $totalRevenue = 0.0;
        $pendingCount = 0;
        foreach ($appointments as $item) {
            if ($item['status'] === 'concluido') {
                $totalRevenue += (float) $item['service_price'];
            }
            if ($item['status'] === 'pendente') {
                $pendingCount++;
            }
        }

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $user = $_SESSION['user'];
        $viewPath = dirname(__DIR__) . '/views/admin/dashboard.php';
        require $viewPath;
    }

    public function updateStatus(): void
    {
        $this->requireAuth();

        $id = (int) ($_POST['id'] ?? 0);
        $status = trim((string) ($_POST['status'] ?? ''));

        if ($id > 0 && Appointment::updateStatus($id, $status)) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Status do agendamento atualizado.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Não foi possível atualizar o status.'];
        }

        header('Location: /admin');
        exit;
    }

    public function storeService(): void
    {
        $this->requireAuth();

        $name = trim((string) ($_POST['name'] ?? ''));
        $price = (float) str_replace(',', '.', (string) ($_POST['price'] ?? '0'));
        $duration = (int) ($_POST['duration_minutes'] ?? 30);

        if ($name === '' || $price <= 0) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Informe um nome e valor válido para o serviço.'];
            header('Location: /admin');
            exit;
        }

        Service::create($name, $price, $duration);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Serviço cadastrado com sucesso.'];
        header('Location: /admin');
        exit;
    }

    public function storeBarber(): void
    {
        $this->requireAuth();

        $name = trim((string) ($_POST['name'] ?? ''));
        $specialty = trim((string) ($_POST['specialty'] ?? ''));

        if ($name === '') {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Informe o nome do barbeiro.'];
            header('Location: /admin');
            exit;
        }

        Barber::create($name, $specialty);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Barbeiro cadastrado com sucesso.'];
        header('Location: /admin');
        exit;
    }

    public function storeProduct(): void
    {
        $this->requireAuth();

        $name = trim((string) ($_POST['name'] ?? ''));
        $category = trim((string) ($_POST['category'] ?? 'Bebidas'));
        $price = (float) str_replace(',', '.', (string) ($_POST['price'] ?? '0'));
        $stock = (int) ($_POST['stock'] ?? 0);

        if ($name === '' || $price <= 0) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Informe nome e preço válido para o produto.'];
            header('Location: /admin');
            exit;
        }

        Product::create($name, $category, $price, $stock);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Produto cadastrado com sucesso.'];
        header('Location: /admin');
        exit;
    }

    public function markNotificationsRead(): void
    {
        $this->requireAuth();
        Notification::markAllRead();
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Notificações marcadas como lidas.'];
        header('Location: /admin');
        exit;
    }
}