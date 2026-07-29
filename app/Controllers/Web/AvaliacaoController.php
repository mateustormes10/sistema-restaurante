<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Models\Cliente;

class AvaliacaoController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $avaliacoes = Database::fetchAll(
            'SELECT a.*, c.nome AS cliente_nome, p.codigo AS pedido_codigo
             FROM avaliacoes a
             LEFT JOIN clientes c ON c.id = a.cliente_id
             LEFT JOIN pedidos p ON p.id = a.pedido_id
             WHERE a.restaurante_id = :rid
             ORDER BY a.created_at DESC LIMIT 100',
            ['rid' => $rid]
        );

        $media = Database::fetch(
            'SELECT
                AVG(nota_geral) AS geral,
                AVG(nota_atendimento) AS atendimento,
                AVG(nota_comida) AS comida,
                AVG(nota_ambiente) AS ambiente,
                AVG(nota_tempo) AS tempo,
                AVG(nota_limpeza) AS limpeza,
                COUNT(*) AS total
             FROM avaliacoes WHERE restaurante_id = :rid',
            ['rid' => $rid]
        );

        $clientes = (new Cliente($rid))->all('nome ASC');
        $pedidos = Database::fetchAll(
            "SELECT id, codigo FROM pedidos WHERE restaurante_id = :rid AND status = 'entregue' ORDER BY id DESC LIMIT 50",
            ['rid' => $rid]
        );

        $this->view('tenant.avaliacoes.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'avaliacoes' => $avaliacoes,
            'media' => $media,
            'clientes' => $clientes,
            'pedidos' => $pedidos,
            'pageTitle' => 'Avaliações',
        ], 'app');
    }

    public function store(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $notas = [
            'nota_atendimento' => (int) $this->input('nota_atendimento', 5),
            'nota_comida' => (int) $this->input('nota_comida', 5),
            'nota_ambiente' => (int) $this->input('nota_ambiente', 5),
            'nota_tempo' => (int) $this->input('nota_tempo', 5),
            'nota_limpeza' => (int) $this->input('nota_limpeza', 5),
        ];
        $geral = array_sum($notas) / 5;

        Database::insert('avaliacoes', array_merge($notas, [
            'restaurante_id' => $rid,
            'cliente_id' => $this->input('cliente_id') ?: null,
            'pedido_id' => $this->input('pedido_id') ?: null,
            'nota_geral' => round($geral, 1),
            'comentario' => $this->input('comentario') ?: null,
        ]));

        flash('success', 'Avaliação registrada.');
        redirect("restaurante/{$slug}/avaliacoes");
    }

    public function responder(string $slug, string $id): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        Database::update('avaliacoes', [
            'resposta' => trim((string) $this->input('resposta')),
            'respondido_em' => now(),
        ], 'id = :id AND restaurante_id = :rid', ['id' => $id, 'rid' => $rid]);
        flash('success', 'Resposta publicada.');
        redirect("restaurante/{$slug}/avaliacoes");
    }
}
