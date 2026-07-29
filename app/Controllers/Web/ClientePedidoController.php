<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\RoleGate;
use App\Models\Produto;
use App\Services\PedidoService;

/** Área do cliente final: pedir e acompanhar pedidos */
class ClientePedidoController extends Controller
{
    public function pedir(string $slug): void
    {
        RoleGate::assertCan('pedir', $slug);
        $rid = (int) $_SESSION['restaurante']['id'];
        $produtos = (new Produto($rid))->disponiveis();
        $categorias = Database::fetchAll(
            'SELECT * FROM categorias WHERE restaurante_id = :rid AND ativo = 1 ORDER BY ordem',
            ['rid' => $rid]
        );
        [$title, $desc] = RoleGate::pageMeta('pedir');

        $this->view('tenant.cliente.pedir', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'produtos' => $produtos,
            'categorias' => $categorias,
            'pageTitle' => $title,
            'pageDescription' => $desc,
            'pageModule' => 'pedir',
        ], 'app');
    }

    public function storePedido(string $slug): void
    {
        RoleGate::assertCan('pedir', $slug);
        Csrf::checkRequest();

        $itens = [];
        foreach ($_POST['produto_id'] ?? [] as $i => $pid) {
            $q = (float) ($_POST['quantidade'][$i] ?? 0);
            if ((int) $pid > 0 && $q > 0) {
                $itens[] = ['produto_id' => (int) $pid, 'quantidade' => $q];
            }
        }

        if (!$itens) {
            flash('error', 'Selecione ao menos um item.');
            redirect("restaurante/{$slug}/pedir");
        }

        $rid = (int) $_SESSION['restaurante']['id'];
        $user = Auth::user();
        $cliente = Database::fetch(
            'SELECT id FROM clientes WHERE restaurante_id = :rid AND email = :email LIMIT 1',
            ['rid' => $rid, 'email' => $user['email']]
        );
        if (!$cliente) {
            $cid = Database::insert('clientes', [
                'restaurante_id' => $rid,
                'nome' => $user['nome'],
                'email' => $user['email'],
                'telefone' => $user['telefone'] ?? null,
            ]);
            $cliente = ['id' => $cid];
        }

        try {
            $pedido = (new PedidoService())->criarPedido([
                'tipo' => 'balcao',
                'cliente_id' => $cliente['id'],
                'observacoes' => $this->input('observacoes'),
            ], $itens);
            flash('success', 'Pedido enviado! Código ' . $pedido['codigo']);
            redirect("restaurante/{$slug}/meus-pedidos");
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
            redirect("restaurante/{$slug}/pedir");
        }
    }

    public function meusPedidos(string $slug): void
    {
        RoleGate::assertCan('meus-pedidos', $slug);
        $rid = (int) $_SESSION['restaurante']['id'];
        $email = Auth::user()['email'];
        $cliente = Database::fetch(
            'SELECT id FROM clientes WHERE restaurante_id = :rid AND email = :email LIMIT 1',
            ['rid' => $rid, 'email' => $email]
        );

        $pedidos = [];
        if ($cliente) {
            $pedidos = Database::fetchAll(
                'SELECT * FROM pedidos WHERE restaurante_id = :rid AND cliente_id = :cid ORDER BY created_at DESC LIMIT 40',
                ['rid' => $rid, 'cid' => $cliente['id']]
            );
        }

        [$title, $desc] = RoleGate::pageMeta('meus-pedidos');
        $this->view('tenant.cliente.meus_pedidos', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'pedidos' => $pedidos,
            'pageTitle' => $title,
            'pageDescription' => $desc,
            'pageModule' => 'meus-pedidos',
        ], 'app');
    }
}
