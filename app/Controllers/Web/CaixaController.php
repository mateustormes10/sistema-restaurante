<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;

class CaixaController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $aberto = Database::fetch(
            "SELECT c.*, u.nome AS usuario_nome FROM caixa c
             INNER JOIN usuarios u ON u.id = c.usuario_id
             WHERE c.restaurante_id = :rid AND c.status = 'aberto' ORDER BY c.id DESC LIMIT 1",
            ['rid' => $rid]
        );

        $historico = Database::fetchAll(
            'SELECT c.*, u.nome AS usuario_nome FROM caixa c
             INNER JOIN usuarios u ON u.id = c.usuario_id
             WHERE c.restaurante_id = :rid ORDER BY c.id DESC LIMIT 20',
            ['rid' => $rid]
        );

        $movs = [];
        if ($aberto) {
            $movs = Database::fetchAll(
                'SELECT * FROM fluxo_caixa WHERE caixa_id = :cid ORDER BY id DESC',
                ['cid' => $aberto['id']]
            );
        }

        $this->view('tenant.caixa.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'aberto' => $aberto,
            'historico' => $historico,
            'movs' => $movs,
            'pageTitle' => 'Caixa',
        ], 'app');
    }

    public function abrir(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $existe = Database::fetch(
            "SELECT id FROM caixa WHERE restaurante_id = :rid AND status = 'aberto' LIMIT 1",
            ['rid' => $rid]
        );
        if ($existe) {
            flash('error', 'Já existe um caixa aberto.');
            redirect("restaurante/{$slug}/caixa");
        }

        $valor = (float) $this->input('valor_abertura', 0);
        $caixaId = Database::insert('caixa', [
            'restaurante_id' => $rid,
            'usuario_id' => Auth::id(),
            'status' => 'aberto',
            'valor_abertura' => $valor,
            'aberto_em' => now(),
        ]);

        if ($valor > 0) {
            Database::insert('fluxo_caixa', [
                'restaurante_id' => $rid,
                'caixa_id' => $caixaId,
                'tipo' => 'suprimento',
                'categoria' => 'abertura',
                'descricao' => 'Abertura de caixa',
                'valor' => $valor,
                'forma_pagamento' => 'dinheiro',
                'usuario_id' => Auth::id(),
            ]);
        }

        flash('success', 'Caixa aberto.');
        redirect("restaurante/{$slug}/caixa");
    }

    public function movimento(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $caixa = Database::fetch(
            "SELECT * FROM caixa WHERE restaurante_id = :rid AND status = 'aberto' LIMIT 1",
            ['rid' => $rid]
        );
        if (!$caixa) {
            flash('error', 'Abra o caixa primeiro.');
            redirect("restaurante/{$slug}/caixa");
        }

        $tipo = $this->input('tipo', 'sangria');
        Database::insert('fluxo_caixa', [
            'restaurante_id' => $rid,
            'caixa_id' => $caixa['id'],
            'tipo' => in_array($tipo, ['sangria', 'suprimento', 'receita', 'despesa'], true) ? $tipo : 'sangria',
            'categoria' => $this->input('categoria') ?: $tipo,
            'descricao' => trim((string) $this->input('descricao', ucfirst((string) $tipo))),
            'valor' => (float) $this->input('valor', 0),
            'forma_pagamento' => $this->input('forma_pagamento', 'dinheiro'),
            'usuario_id' => Auth::id(),
        ]);

        flash('success', 'Movimento registrado.');
        redirect("restaurante/{$slug}/caixa");
    }

    public function fechar(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $caixa = Database::fetch(
            "SELECT * FROM caixa WHERE restaurante_id = :rid AND status = 'aberto' LIMIT 1",
            ['rid' => $rid]
        );
        if (!$caixa) {
            flash('error', 'Nenhum caixa aberto.');
            redirect("restaurante/{$slug}/caixa");
        }

        $sum = Database::fetch(
            "SELECT
                COALESCE(SUM(CASE WHEN tipo IN ('receita','suprimento') THEN valor ELSE 0 END),0) AS entradas,
                COALESCE(SUM(CASE WHEN tipo IN ('despesa','sangria') THEN valor ELSE 0 END),0) AS saidas
             FROM fluxo_caixa WHERE caixa_id = :cid",
            ['cid' => $caixa['id']]
        );

        $esperado = (float) $caixa['valor_abertura'] + (float) $sum['entradas'] - (float) $sum['saidas'];
        // abertura já pode estar no suprimento — evitar duplicar se houve lançamento de abertura
        $esperado = (float) $sum['entradas'] - (float) $sum['saidas'];
        $informado = (float) $this->input('valor_fechamento', $esperado);
        $diferenca = $informado - $esperado;

        Database::update('caixa', [
            'status' => 'fechado',
            'valor_fechamento' => $informado,
            'valor_esperado' => $esperado,
            'diferenca' => $diferenca,
            'fechado_em' => now(),
            'observacoes' => $this->input('observacoes'),
        ], 'id = :id', ['id' => $caixa['id']]);

        flash('success', 'Caixa fechado. Diferença: ' . money($diferenca));
        redirect("restaurante/{$slug}/caixa");
    }
}
