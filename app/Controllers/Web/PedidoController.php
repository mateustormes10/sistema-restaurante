<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Models\Comanda;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Produto;
use App\Services\PedidoService;

class PedidoController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $status = $this->input('status');
        $tipo = $this->input('tipo');
        $statuses = $status ? [$status] : [];
        $pedidos = (new Pedido($rid))->listarComDetalhes($statuses, $tipo ?: null);

        $this->view('tenant.pedidos.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'pedidos' => $pedidos,
            'filtro_status' => $status,
            'filtro_tipo' => $tipo,
            'pageTitle' => 'Pedidos',
        ], 'app');
    }

    public function create(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $mesas = (new Mesa($rid))->where("status IN ('livre','ocupada')", [], 'numero ASC');
        $produtos = (new Produto($rid))->disponiveis();
        $comandas = (new Comanda($rid))->where("status IN ('aberta','em_preparo')", [], 'id DESC');

        $this->view('tenant.pedidos.create', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'mesas' => $mesas,
            'produtos' => $produtos,
            'comandas' => $comandas,
            'pageTitle' => 'Novo Pedido',
        ], 'app');
    }

    public function store(string $slug): void
    {
        Csrf::checkRequest();
        $itens = [];
        $produtoIds = $_POST['produto_id'] ?? [];
        $qtds = $_POST['quantidade'] ?? [];
        $obs = $_POST['item_obs'] ?? [];

        foreach ($produtoIds as $i => $pid) {
            if ((int) $pid <= 0) {
                continue;
            }
            $itens[] = [
                'produto_id' => (int) $pid,
                'quantidade' => (float) ($qtds[$i] ?? 1),
                'observacoes' => $obs[$i] ?? null,
            ];
        }

        try {
            $pedido = (new PedidoService())->criarPedido([
                'mesa_id' => $this->input('mesa_id') ?: null,
                'comanda_id' => $this->input('comanda_id') ?: null,
                'tipo' => $this->input('tipo', 'salao'),
                'desconto' => (float) $this->input('desconto', 0),
                'taxa_servico' => (float) $this->input('taxa_servico', 0),
                'taxa_entrega' => (float) $this->input('taxa_entrega', 0),
                'observacoes' => $this->input('observacoes'),
                'endereco_entrega' => $this->input('endereco_entrega'),
            ], $itens);

            flash('success', 'Pedido ' . $pedido['codigo'] . ' criado.');
            redirect("restaurante/{$slug}/pedidos");
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
            redirect("restaurante/{$slug}/pedidos/novo");
        }
    }

    public function updateStatus(string $slug, string $id): void
    {
        Csrf::checkRequest();
        $status = (string) ($this->input('status') ?? '');
        if ($status === '' && ($json = json_decode(file_get_contents('php://input'), true))) {
            $status = (string) ($json['status'] ?? '');
        }
        try {
            $pedido = (new PedidoService())->atualizarStatus((int) $id, $status);
            if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') || !empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                json_response(['ok' => true, 'pedido' => $pedido]);
            }
            flash('success', 'Status atualizado.');
            redirect("restaurante/{$slug}/pedidos");
        } catch (\Throwable $e) {
            if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
                json_response(['error' => $e->getMessage()], 422);
            }
            flash('error', $e->getMessage());
            redirect("restaurante/{$slug}/pedidos");
        }
    }

    public function showComanda(string $slug, string $id): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $comanda = (new Comanda($rid))->find((int) $id);
        if (!$comanda) {
            flash('error', 'Comanda não encontrada.');
            redirect("restaurante/{$slug}/mesas");
        }
        $pedidos = (new Pedido($rid))->where('comanda_id = :cid', ['cid' => $id]);
        foreach ($pedidos as &$p) {
            $p['itens'] = Database::fetchAll('SELECT * FROM itens_pedido WHERE pedido_id = :id', ['id' => $p['id']]);
        }
        $produtos = (new Produto($rid))->disponiveis();

        $todosItens = [];
        foreach ($pedidos as $p) {
            foreach ($p['itens'] as $item) {
                $todosItens[] = $item;
            }
        }

        $split = null;
        if (!empty($_SESSION['_split'][$id])) {
            $split = $_SESSION['_split'][$id];
            unset($_SESSION['_split'][$id]);
        }

        $this->view('tenant.comandas.show', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'comanda' => $comanda,
            'pedidos' => $pedidos,
            'produtos' => $produtos,
            'todosItens' => $todosItens,
            'split' => $split,
            'pageTitle' => 'Comanda ' . $comanda['codigo'],
        ], 'app');
    }

    public function dividirComanda(string $slug, string $id): void
    {
        Csrf::checkRequest();
        $modo = (string) $this->input('modo', 'pessoas');
        try {
            $service = new PedidoService();
            if ($modo === 'itens') {
                $mapa = [];
                foreach ($_POST['item_id'] ?? [] as $i => $itemId) {
                    $mapa[(int) $itemId] = trim((string) ($_POST['pessoa'][$i] ?? 'Pessoa'));
                }
                $_SESSION['_split'][$id] = $service->dividirPorItens((int) $id, $mapa);
            } else {
                $_SESSION['_split'][$id] = $service->dividirPorPessoas((int) $id, (int) $this->input('pessoas', 2));
            }
            flash('success', 'Divisão calculada.');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        redirect("restaurante/{$slug}/comandas/{$id}");
    }

    public function imprimirPedido(string $slug, string $id): void
    {
        Csrf::checkRequest();
        try {
            $result = (new PedidoService())->imprimirSetor((int) $id, (string) $this->input('setor', 'cozinha'));
            flash('success', 'Enviado à impressora ' . $result['setor'] . ' (stub).');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        redirect("restaurante/{$slug}/pedidos");
    }

    public function fecharComanda(string $slug, string $id): void
    {
        Csrf::checkRequest();
        try {
            (new PedidoService())->fecharComanda((int) $id);
            flash('success', 'Comanda fechada.');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        redirect("restaurante/{$slug}/mesas");
    }
}
