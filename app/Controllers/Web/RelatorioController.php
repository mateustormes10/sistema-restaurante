<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;

class RelatorioController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $de = $this->input('de', date('Y-m-01'));
        $ate = $this->input('ate', date('Y-m-d'));

        $resumo = $this->buildResumo($rid, $de, $ate);
        $topPratos = Database::fetchAll(
            'SELECT ip.nome_produto, SUM(ip.quantidade) AS qtd, SUM(ip.total) AS receita
             FROM itens_pedido ip
             INNER JOIN pedidos p ON p.id = ip.pedido_id
             WHERE p.restaurante_id = :rid AND DATE(p.created_at) BETWEEN :de AND :ate
               AND p.status != \'cancelado\'
             GROUP BY ip.nome_produto ORDER BY qtd DESC LIMIT 10',
            ['rid' => $rid, 'de' => $de, 'ate' => $ate]
        );

        $this->view('tenant.relatorios.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'de' => $de,
            'ate' => $ate,
            'resumo' => $resumo,
            'topPratos' => $topPratos,
            'pageTitle' => 'Relatórios',
        ], 'app');
    }

    public function export(string $slug, string $tipo): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $de = $this->input('de', date('Y-m-01'));
        $ate = $this->input('ate', date('Y-m-d'));
        $formato = $this->input('formato', 'csv');

        $rows = match ($tipo) {
            'pedidos' => Database::fetchAll(
                'SELECT codigo, tipo, status, total, created_at FROM pedidos
                 WHERE restaurante_id = :rid AND DATE(created_at) BETWEEN :de AND :ate ORDER BY id',
                ['rid' => $rid, 'de' => $de, 'ate' => $ate]
            ),
            'reservas' => Database::fetchAll(
                'SELECT nome_cliente, telefone, quantidade_pessoas, data_reserva, hora_reserva, status
                 FROM reservas WHERE restaurante_id = :rid AND data_reserva BETWEEN :de AND :ate ORDER BY data_reserva',
                ['rid' => $rid, 'de' => $de, 'ate' => $ate]
            ),
            'financeiro' => Database::fetchAll(
                'SELECT tipo, descricao, valor, forma_pagamento, data_movimento FROM fluxo_caixa
                 WHERE restaurante_id = :rid AND DATE(data_movimento) BETWEEN :de AND :ate ORDER BY id',
                ['rid' => $rid, 'de' => $de, 'ate' => $ate]
            ),
            'produtos' => Database::fetchAll(
                'SELECT ip.nome_produto, SUM(ip.quantidade) AS qtd, SUM(ip.total) AS receita
                 FROM itens_pedido ip INNER JOIN pedidos p ON p.id = ip.pedido_id
                 WHERE p.restaurante_id = :rid AND DATE(p.created_at) BETWEEN :de AND :ate
                   AND p.status != \'cancelado\'
                 GROUP BY ip.nome_produto ORDER BY receita DESC',
                ['rid' => $rid, 'de' => $de, 'ate' => $ate]
            ),
            default => [],
        };

        if ($formato === 'pdf') {
            $this->exportPdf($tipo, $rows, $de, $ate);
            return;
        }
        if ($formato === 'xlsx' || $formato === 'excel') {
            $this->exportExcelXml($tipo, $rows);
            return;
        }
        $this->exportCsv($tipo, $rows);
    }

    private function buildResumo(int $rid, string $de, string $ate): array
    {
        $pedidos = Database::fetch(
            "SELECT COUNT(*) AS total, COALESCE(SUM(total),0) AS receita,
                    AVG(total) AS ticket
             FROM pedidos WHERE restaurante_id = :rid AND DATE(created_at) BETWEEN :de AND :ate
               AND status != 'cancelado'",
            ['rid' => $rid, 'de' => $de, 'ate' => $ate]
        );
        $reservas = Database::fetch(
            'SELECT COUNT(*) AS total FROM reservas WHERE restaurante_id = :rid AND data_reserva BETWEEN :de AND :ate',
            ['rid' => $rid, 'de' => $de, 'ate' => $ate]
        );
        $ocupacao = Database::fetch(
            "SELECT
                SUM(CASE WHEN status = 'ocupada' THEN 1 ELSE 0 END) AS ocupadas,
                COUNT(*) AS total
             FROM mesas WHERE restaurante_id = :rid AND ativo = 1",
            ['rid' => $rid]
        );
        $fluxo = Database::fetch(
            "SELECT
                COALESCE(SUM(CASE WHEN tipo IN ('receita','suprimento') THEN valor ELSE 0 END),0) AS receitas,
                COALESCE(SUM(CASE WHEN tipo IN ('despesa','sangria') THEN valor ELSE 0 END),0) AS despesas
             FROM fluxo_caixa WHERE restaurante_id = :rid AND DATE(data_movimento) BETWEEN :de AND :ate",
            ['rid' => $rid, 'de' => $de, 'ate' => $ate]
        );
        $avaliacao = Database::fetch(
            'SELECT AVG(nota_geral) AS media, COUNT(*) AS total FROM avaliacoes
             WHERE restaurante_id = :rid AND DATE(created_at) BETWEEN :de AND :ate',
            ['rid' => $rid, 'de' => $de, 'ate' => $ate]
        );

        return [
            'pedidos' => (int) ($pedidos['total'] ?? 0),
            'receita' => (float) ($pedidos['receita'] ?? 0),
            'ticket' => (float) ($pedidos['ticket'] ?? 0),
            'reservas' => (int) ($reservas['total'] ?? 0),
            'ocupacao_pct' => ((int) ($ocupacao['total'] ?? 0)) > 0
                ? round(((int) $ocupacao['ocupadas'] / (int) $ocupacao['total']) * 100, 1)
                : 0,
            'receitas_fluxo' => (float) ($fluxo['receitas'] ?? 0),
            'despesas_fluxo' => (float) ($fluxo['despesas'] ?? 0),
            'lucro' => (float) ($fluxo['receitas'] ?? 0) - (float) ($fluxo['despesas'] ?? 0),
            'nota_media' => (float) ($avaliacao['media'] ?? 0),
            'avaliacoes' => (int) ($avaliacao['total'] ?? 0),
        ];
    }

    private function exportCsv(string $tipo, array $rows): never
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="relatorio-' . $tipo . '-' . date('Ymd') . '.csv"');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
        if ($rows) {
            fputcsv($out, array_keys($rows[0]), ';');
            foreach ($rows as $row) {
                fputcsv($out, $row, ';');
            }
        }
        fclose($out);
        exit;
    }

    private function exportExcelXml(string $tipo, array $rows): never
    {
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="relatorio-' . $tipo . '-' . date('Ymd') . '.xls"');
        echo '<?xml version="1.0"?><?mso-application progid="Excel.Sheet"?>';
        echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';
        echo '<Worksheet ss:Name="' . htmlspecialchars($tipo) . '"><Table>';
        if ($rows) {
            echo '<Row>';
            foreach (array_keys($rows[0]) as $h) {
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string) $h) . '</Data></Cell>';
            }
            echo '</Row>';
            foreach ($rows as $row) {
                echo '<Row>';
                foreach ($row as $cell) {
                    $type = is_numeric($cell) ? 'Number' : 'String';
                    echo '<Cell><Data ss:Type="' . $type . '">' . htmlspecialchars((string) $cell) . '</Data></Cell>';
                }
                echo '</Row>';
            }
        }
        echo '</Table></Worksheet></Workbook>';
        exit;
    }

    private function exportPdf(string $tipo, array $rows, string $de, string $ate): never
    {
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Relatório ' . e($tipo) . '</title>';
        echo '<style>body{font-family:Arial,sans-serif;padding:24px}table{width:100%;border-collapse:collapse;font-size:12px}';
        echo 'th,td{border:1px solid #ccc;padding:6px;text-align:left}h1{font-size:18px}@media print{.no-print{display:none}}</style></head><body>';
        echo '<button class="no-print" onclick="window.print()">Imprimir / Salvar PDF</button>';
        echo '<h1>Relatório: ' . e($tipo) . '</h1><p>Período: ' . e($de) . ' a ' . e($ate) . '</p><table>';
        if ($rows) {
            echo '<tr>';
            foreach (array_keys($rows[0]) as $h) {
                echo '<th>' . e((string) $h) . '</th>';
            }
            echo '</tr>';
            foreach ($rows as $row) {
                echo '<tr>';
                foreach ($row as $cell) {
                    echo '<td>' . e((string) $cell) . '</td>';
                }
                echo '</tr>';
            }
        } else {
            echo '<tr><td>Sem dados</td></tr>';
        }
        echo '</table><script>window.onload=function(){/* pronto para imprimir */}</script></body></html>';
        exit;
    }
}
