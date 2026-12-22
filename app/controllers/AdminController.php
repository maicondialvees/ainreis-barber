<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Appointment;
use App\Models\Barber;
use App\Models\CashEntry;
use App\Models\Notification;
use App\Models\Product;
use App\Models\Service;

class AdminController
{
    private function requireAdmin(): void
    {
        if (empty($_SESSION['user'])) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Faça login para acessar o painel.'];
            header('Location: /login');
            exit;
        }
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Acesso restrito ao dono ou atendente.'];
            header('Location: /');
            exit;
        }
    }

    public function dashboard(): void
    {
        $this->requireAdmin();

        $startDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_GET['start'] ?? ''))
            ? (string) $_GET['start']
            : date('Y-m-01');
        $endDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_GET['end'] ?? ''))
            ? (string) $_GET['end']
            : date('Y-m-t');

        $appointments = Appointment::allWithDetails();
        $barbers = Barber::allActive();
        $services = Service::allActive();
        $products = Product::allActive();
        $notifications = Notification::latest(8);
        $unreadCount = Notification::unreadCount();
        $dre = CashEntry::buildDre($startDate, $endDate);

        $pendingCount = 0;
        foreach ($appointments as $item) {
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

    public function exportDreCsv(): void
    {
        $this->requireAdmin();

        $startDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_GET['start'] ?? ''))
            ? (string) $_GET['start']
            : date('Y-m-01');
        $endDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_GET['end'] ?? ''))
            ? (string) $_GET['end']
            : date('Y-m-t');

        $dre = CashEntry::buildDre($startDate, $endDate);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="dre-ainreis-barber-' . $startDate . '-a-' . $endDate . '.csv"');
        echo "\xEF\xBB\xBF";

        $out = fopen('php://output', 'w');
        fputcsv($out, ['Linha DRE', 'Valor (R$)'], ';');
        fputcsv($out, ['Receita Servicos/Cortes', number_format($dre['receita_servicos'], 2, ',', '.')], ';');
        fputcsv($out, ['Receita Produtos/Bar', number_format($dre['receita_produtos'], 2, ',', '.')], ';');
        fputcsv($out, ['Receita Bruta Total', number_format($dre['receita_bruta'], 2, ',', '.')], ';');
        fputcsv($out, ['Taxas Cartao/Gateway', number_format($dre['taxas_cartao'], 2, ',', '.')], ';');
        fputcsv($out, ['Receita Liquida', number_format($dre['receita_liquida'], 2, ',', '.')], ';');
        fputcsv($out, ['CMV/CPV Produtos', number_format($dre['cmv_produtos'], 2, ',', '.')], ';');
        fputcsv($out, ['Lucro Bruto', number_format($dre['lucro_bruto'], 2, ',', '.')], ';');
        fputcsv($out, ['Comissoes Funcionarios', number_format($dre['comissoes_barbeiros'], 2, ',', '.')], ';');
        fputcsv($out, ['Despesas Operacionais', number_format($dre['despesas_operacionais'], 2, ',', '.')], ';');
        fputcsv($out, ['Resultado Liquido', number_format($dre['resultado_liquido'], 2, ',', '.')], ';');
        fputcsv($out, ['Saldo de Caixa', number_format($dre['saldo_caixa'], 2, ',', '.')], ';');
        fclose($out);
        exit;
    }

    public function updateStatus(): void
    {
        $this->requireAdmin();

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
        $this->requireAdmin();

        $name = trim((string) ($_POST['name'] ?? ''));
        $price = (float) str_replace(',', '.', (string) ($_POST['price'] ?? '0'));
        $duration = (int) ($_POST['duration_minutes'] ?? 30);

        if ($name === '' || $price <= 0) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Informe um nome e valor válido para o serviço.'];
            header('Location: /admin');
            exit;
        }

        Service::create($name, $price, $duration);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Corte/serviço cadastrado com sucesso.'];
        header('Location: /admin');
        exit;
    }

    public function storeBarber(): void
    {
        $this->requireAdmin();

        $name = trim((string) ($_POST['name'] ?? ''));
        $roleTitle = trim((string) ($_POST['role_title'] ?? 'Barbeiro'));
        $specialty = trim((string) ($_POST['specialty'] ?? ''));
        $commission = (float) str_replace(',', '.', (string) ($_POST['commission_rate'] ?? '40'));

        if ($name === '') {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Informe o nome do funcionário.'];
            header('Location: /admin');
            exit;
        }

        Barber::create($name, $specialty, $roleTitle, $commission);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Funcionário cadastrado com sucesso.'];
        header('Location: /admin');
        exit;
    }

    public function storeProduct(): void
    {
        $this->requireAdmin();

        $name = trim((string) ($_POST['name'] ?? ''));
        $category = trim((string) ($_POST['category'] ?? 'Bebidas'));
        $costPrice = (float) str_replace(',', '.', (string) ($_POST['cost_price'] ?? '0'));
        $price = (float) str_replace(',', '.', (string) ($_POST['price'] ?? '0'));
        $stock = (int) ($_POST['stock'] ?? 0);

        if ($name === '' || $price <= 0) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Informe nome e preço de venda válidos.'];
            header('Location: /admin');
            exit;
        }

        Product::create($name, $category, $price, $stock, $costPrice);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Produto cadastrado com sucesso.'];
        header('Location: /admin');
        exit;
    }

    public function storeCashSale(): void
    {
        $this->requireAdmin();

        $saleKind = ($_POST['sale_kind'] ?? 'servico') === 'produto' ? 'produto' : 'servico';
        $paymentMethod = trim((string) ($_POST['payment_method'] ?? 'pix'));
        $fee = (float) str_replace(',', '.', (string) ($_POST['fee_amount'] ?? '0'));
        $entryDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_POST['entry_date'] ?? ''))
            ? (string) $_POST['entry_date']
            : date('Y-m-d');

        if ($saleKind === 'produto') {
            $productId = (int) ($_POST['product_id'] ?? 0);
            $qty = max(1, (int) ($_POST['quantity'] ?? 1));
            $product = Product::find($productId);
            if (!$product) {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Selecione um produto válido.'];
                header('Location: /admin');
                exit;
            }
            $gross = (float) $product['price'] * $qty;
            Product::decrementStock($productId, $qty);
            CashEntry::create([
                'entry_type' => 'income',
                'category' => 'produto',
                'description' => "Venda {$qty}x {$product['name']}",
                'product_id' => $productId,
                'quantity' => $qty,
                'unit_cost' => (float) $product['cost_price'],
                'gross_amount' => $gross,
                'fee_amount' => max(0.0, $fee),
                'payment_method' => $paymentMethod,
                'entry_date' => $entryDate,
            ]);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Venda de produto lançada no caixa e estoque atualizado.'];
        } else {
            $serviceId = (int) ($_POST['service_id'] ?? 0);
            $barberId = (int) ($_POST['barber_id'] ?? 0);
            $service = Service::find($serviceId);
            $barber = Barber::find($barberId);
            if (!$service || !$barber) {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Selecione corte/serviço e funcionário.'];
                header('Location: /admin');
                exit;
            }
            CashEntry::create([
                'entry_type' => 'income',
                'category' => 'servico',
                'description' => "{$service['name']} ({$barber['name']})",
                'barber_id' => $barberId,
                'quantity' => 1,
                'unit_cost' => 0.0,
                'gross_amount' => (float) $service['price'],
                'fee_amount' => max(0.0, $fee),
                'payment_method' => $paymentMethod,
                'entry_date' => $entryDate,
            ]);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Corte/serviço lançado no caixa e comissão calculada no DRE.'];
        }

        header('Location: /admin');
        exit;
    }

    public function storeCashExpense(): void
    {
        $this->requireAdmin();

        $description = trim((string) ($_POST['description'] ?? ''));
        $amount = (float) str_replace(',', '.', (string) ($_POST['amount'] ?? '0'));
        $entryDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_POST['entry_date'] ?? ''))
            ? (string) $_POST['entry_date']
            : date('Y-m-d');

        if ($description === '' || $amount <= 0) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Informe descrição e valor da despesa.'];
            header('Location: /admin');
            exit;
        }

        CashEntry::create([
            'entry_type' => 'expense',
            'category' => 'despesa',
            'description' => $description,
            'quantity' => 1,
            'unit_cost' => 0.0,
            'gross_amount' => $amount,
            'fee_amount' => 0.0,
            'payment_method' => 'caixa',
            'entry_date' => $entryDate,
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Despesa lançada no caixa e no DRE.'];
        header('Location: /admin');
        exit;
    }

    public function markNotificationsRead(): void
    {
        $this->requireAdmin();
        Notification::markAllRead();
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Notificações marcadas como lidas.'];
        header('Location: /admin');
        exit;
    }
}