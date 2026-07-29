<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Models\BairroEntrega;
use App\Models\Entrega;
use App\Models\Entregador;
use App\Models\Pedido;

class DeliveryController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $entregadores = (new Entregador($rid))->where('ativo = 1', [], 'nome ASC');
        $bairros = (new BairroEntrega($rid))->where('ativo = 1', [], 'nome ASC');
        $entregas = (new Entrega($rid))->listarAtivas();
        $pedidosDelivery = (new Pedido($rid))->listarComDetalhes(
            ['recebido', 'aceito', 'preparando', 'pronto', 'saiu_entrega'],
            'delivery'
        );

        $this->view('tenant.delivery.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'entregadores' => $entregadores,
            'bairros' => $bairros,
            'entregas' => $entregas,
            'pedidos' => $pedidosDelivery,
            'pageTitle' => 'Delivery',
        ], 'app');
    }

    public function storeEntregador(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        (new Entregador($rid))->create([
            'nome' => trim((string) $this->input('nome')),
            'telefone' => $this->input('telefone') ?: null,
            'veiculo' => $this->input('veiculo') ?: null,
            'placa' => $this->input('placa') ?: null,
            'ativo' => 1,
        ]);
        flash('success', 'Entregador cadastrado.');
        redirect("restaurante/{$slug}/delivery");
    }

    public function storeBairro(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        (new BairroEntrega($rid))->create([
            'nome' => trim((string) $this->input('nome')),
            'taxa' => (float) $this->input('taxa', 0),
            'tempo_estimado_min' => (int) $this->input('tempo_estimado_min', 40),
            'ativo' => 1,
        ]);
        flash('success', 'Bairro adicionado.');
        redirect("restaurante/{$slug}/delivery");
    }

    public function criarEntrega(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $pedidoId = (int) $this->input('pedido_id');
        $pedido = (new Pedido($rid))->find($pedidoId);
        if (!$pedido) {
            flash('error', 'Pedido não encontrado.');
            redirect("restaurante/{$slug}/delivery");
        }

        $entregaId = (new Entrega($rid))->create([
            'pedido_id' => $pedidoId,
            'entregador_id' => $this->input('entregador_id') ?: null,
            'endereco' => $this->input('endereco') ?: ($pedido['endereco_entrega'] ?: 'Endereço não informado'),
            'taxa' => (float) $this->input('taxa', $pedido['taxa_entrega']),
            'status' => 'pendente',
            'tempo_estimado_min' => (int) $this->input('tempo_estimado_min', 40),
        ]);

        if ($this->input('entregador_id')) {
            Database::update('pedidos', [
                'entregador_id' => $this->input('entregador_id'),
                'status' => 'saiu_entrega',
            ], 'id = :id AND restaurante_id = :rid', ['id' => $pedidoId, 'rid' => $rid]);
            Database::update('entregas', [
                'status' => 'a_caminho',
                'saida_em' => now(),
            ], 'id = :id', ['id' => $entregaId]);
        }

        flash('success', 'Entrega criada.');
        redirect("restaurante/{$slug}/delivery");
    }

    public function updateEntrega(string $slug, string $id): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $status = (string) $this->input('status');
        $allowed = ['pendente', 'a_caminho', 'entregue', 'cancelada'];
        if (!in_array($status, $allowed, true)) {
            flash('error', 'Status inválido.');
            redirect("restaurante/{$slug}/delivery");
        }

        $model = new Entrega($rid);
        $entrega = $model->find((int) $id);
        if (!$entrega) {
            flash('error', 'Entrega não encontrada.');
            redirect("restaurante/{$slug}/delivery");
        }

        $data = ['status' => $status];
        if ($status === 'a_caminho' && empty($entrega['saida_em'])) {
            $data['saida_em'] = now();
            Database::update('pedidos', ['status' => 'saiu_entrega'], 'id = :id', ['id' => $entrega['pedido_id']]);
        }
        if ($status === 'entregue') {
            $data['entregue_em'] = now();
            Database::update('pedidos', ['status' => 'entregue', 'entregue_em' => now()], 'id = :id', ['id' => $entrega['pedido_id']]);
        }

        $model->update((int) $id, $data);
        flash('success', 'Status da entrega atualizado.');
        redirect("restaurante/{$slug}/delivery");
    }
}
