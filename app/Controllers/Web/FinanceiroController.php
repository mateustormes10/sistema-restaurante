<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;

class FinanceiroController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $mes = $this->input('mes', date('Y-m'));

        $resumo = Database::fetch(
            "SELECT
                COALESCE(SUM(CASE WHEN tipo IN ('receita','suprimento') THEN valor ELSE 0 END),0) AS receitas,
                COALESCE(SUM(CASE WHEN tipo IN ('despesa','sangria') THEN valor ELSE 0 END),0) AS despesas
             FROM fluxo_caixa
             WHERE restaurante_id = :rid AND DATE_FORMAT(data_movimento,'%Y-%m') = :mes",
            ['rid' => $rid, 'mes' => $mes]
        );

        $fluxo = Database::fetchAll(
            'SELECT f.*, u.nome AS usuario_nome FROM fluxo_caixa f
             LEFT JOIN usuarios u ON u.id = f.usuario_id
             WHERE f.restaurante_id = :rid AND DATE_FORMAT(f.data_movimento,\'%Y-%m\') = :mes
             ORDER BY f.data_movimento DESC LIMIT 100',
            ['rid' => $rid, 'mes' => $mes]
        );

        $pagar = Database::fetchAll(
            'SELECT * FROM contas_pagar WHERE restaurante_id = :rid ORDER BY vencimento ASC LIMIT 20',
            ['rid' => $rid]
        );
        $receber = Database::fetchAll(
            'SELECT * FROM contas_receber WHERE restaurante_id = :rid ORDER BY vencimento ASC LIMIT 20',
            ['rid' => $rid]
        );

        $this->view('tenant.financeiro.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'resumo' => $resumo,
            'fluxo' => $fluxo,
            'pagar' => $pagar,
            'receber' => $receber,
            'mes' => $mes,
            'lucro' => (float) ($resumo['receitas'] ?? 0) - (float) ($resumo['despesas'] ?? 0),
            'pageTitle' => 'Financeiro',
        ], 'app');
    }

    public function storeFluxo(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        Database::insert('fluxo_caixa', [
            'restaurante_id' => $rid,
            'tipo' => $this->input('tipo', 'despesa'),
            'categoria' => $this->input('categoria'),
            'descricao' => trim((string) $this->input('descricao')),
            'valor' => (float) $this->input('valor', 0),
            'forma_pagamento' => $this->input('forma_pagamento') ?: null,
            'usuario_id' => Auth::id(),
            'data_movimento' => $this->input('data_movimento') ?: now(),
        ]);
        flash('success', 'Lançamento registrado.');
        redirect("restaurante/{$slug}/financeiro");
    }

    public function storeConta(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $tipo = $this->input('conta_tipo', 'pagar');
        if ($tipo === 'receber') {
            Database::insert('contas_receber', [
                'restaurante_id' => $rid,
                'descricao' => trim((string) $this->input('descricao')),
                'valor' => (float) $this->input('valor', 0),
                'vencimento' => $this->input('vencimento', date('Y-m-d')),
                'status' => 'pendente',
            ]);
        } else {
            Database::insert('contas_pagar', [
                'restaurante_id' => $rid,
                'descricao' => trim((string) $this->input('descricao')),
                'valor' => (float) $this->input('valor', 0),
                'vencimento' => $this->input('vencimento', date('Y-m-d')),
                'status' => 'pendente',
            ]);
        }
        flash('success', 'Conta registrada.');
        redirect("restaurante/{$slug}/financeiro");
    }
}
