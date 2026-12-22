<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class CashEntry
{
    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            INSERT INTO cash_entries (
                entry_type, category, description, barber_id, product_id,
                quantity, unit_cost, gross_amount, fee_amount, payment_method, entry_date
            ) VALUES (
                :entry_type, :category, :description, :barber_id, :product_id,
                :quantity, :unit_cost, :gross_amount, :fee_amount, :payment_method, :entry_date
            )
        ');
        $stmt->execute([
            'entry_type' => $data['entry_type'],
            'category' => $data['category'],
            'description' => $data['description'],
            'barber_id' => $data['barber_id'] ?? null,
            'product_id' => $data['product_id'] ?? null,
            'quantity' => $data['quantity'] ?? 1,
            'unit_cost' => $data['unit_cost'] ?? 0.0,
            'gross_amount' => $data['gross_amount'],
            'fee_amount' => $data['fee_amount'] ?? 0.0,
            'payment_method' => $data['payment_method'] ?? 'pix',
            'entry_date' => $data['entry_date'] ?? date('Y-m-d'),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function byPeriod(string $startDate, string $endDate): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT c.*, b.name AS barber_name, b.commission_rate
            FROM cash_entries c
            LEFT JOIN barbers b ON b.id = c.barber_id
            WHERE c.entry_date BETWEEN :start_date AND :end_date
            ORDER BY c.entry_date DESC, c.id DESC
        ');
        $stmt->execute(['start_date' => $startDate, 'end_date' => $endDate]);
        return $stmt->fetchAll();
    }

    public static function buildDre(string $startDate, string $endDate): array
    {
        $entries = self::byPeriod($startDate, $endDate);

        $receitaServicos = 0.0;
        $receitaProdutos = 0.0;
        $taxasCartao = 0.0;
        $cmvProdutos = 0.0;
        $comissoesBarbeiros = 0.0;
        $despesasOperacionais = 0.0;
        $saldoCaixa = 0.0;

        foreach ($entries as $e) {
            $gross = (float) $e['gross_amount'];
            $fee = (float) $e['fee_amount'];
            $qty = max(1, (int) $e['quantity']);
            $unitCost = (float) $e['unit_cost'];

            if ($e['entry_type'] === 'income') {
                $taxasCartao += $fee;
                if ($e['category'] === 'produto') {
                    $receitaProdutos += $gross;
                    $cmvProdutos += ($unitCost * $qty);
                } else {
                    $receitaServicos += $gross;
                    $rate = isset($e['commission_rate']) ? (float) $e['commission_rate'] : 0.0;
                    if (!empty($e['barber_id']) && $rate > 0) {
                        $comissoesBarbeiros += ($gross * ($rate / 100.0));
                    }
                }
                $saldoCaixa += ($gross - $fee);
            } else {
                $despesasOperacionais += $gross;
                $saldoCaixa -= $gross;
            }
        }

        $receitaBruta = $receitaServicos + $receitaProdutos;
        $receitaLiquida = $receitaBruta - $taxasCartao;
        $lucroBruto = $receitaLiquida - $cmvProdutos;
        $resultadoLiquido = $lucroBruto - $comissoesBarbeiros - $despesasOperacionais;

        return [
            'receita_servicos' => $receitaServicos,
            'receita_produtos' => $receitaProdutos,
            'receita_bruta' => $receitaBruta,
            'taxas_cartao' => $taxasCartao,
            'receita_liquida' => $receitaLiquida,
            'cmv_produtos' => $cmvProdutos,
            'lucro_bruto' => $lucroBruto,
            'comissoes_barbeiros' => $comissoesBarbeiros,
            'despesas_operacionais' => $despesasOperacionais,
            'resultado_liquido' => $resultadoLiquido,
            'saldo_caixa' => $saldoCaixa,
            'entries' => $entries,
        ];
    }
}