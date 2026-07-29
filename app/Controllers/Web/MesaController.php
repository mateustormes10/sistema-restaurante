<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Mesa;
use App\Services\PedidoService;

class MesaController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $mesas = (new Mesa($rid))->all('pos_y ASC, pos_x ASC, numero ASC');
        $contagem = (new Mesa($rid))->contagemPorStatus();

        $this->view('tenant.mesas.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'mesas' => $mesas,
            'contagem' => $contagem,
            'pageTitle' => 'Mesas',
        ], 'app');
    }

    public function store(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $numero = trim((string) $this->input('numero'));
        if ($numero === '') {
            flash('error', 'Informe o número da mesa.');
            redirect("restaurante/{$slug}/mesas");
        }

        (new Mesa($rid))->create([
            'numero' => $numero,
            'capacidade' => (int) $this->input('capacidade', 4),
            'area' => $this->input('area', 'interna'),
            'status' => 'livre',
            'vip' => $this->input('area') === 'vip' ? 1 : 0,
            'pos_x' => (int) $this->input('pos_x', 40),
            'pos_y' => (int) $this->input('pos_y', 40),
            'qr_token' => bin2hex(random_bytes(16)),
            'ativo' => 1,
        ]);

        flash('success', 'Mesa criada.');
        redirect("restaurante/{$slug}/mesas");
    }

    public function updateStatus(string $slug, string $id): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $status = (string) $this->input('status');
        $allowed = ['livre', 'reservada', 'ocupada', 'limpando', 'bloqueada'];
        if (!in_array($status, $allowed, true)) {
            json_response(['error' => 'Status inválido'], 422);
        }
        (new Mesa($rid))->update((int) $id, ['status' => $status]);
        if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            json_response(['ok' => true, 'status' => $status]);
        }
        flash('success', 'Status atualizado.');
        redirect("restaurante/{$slug}/mesas");
    }

    public function updatePosition(string $slug, string $id): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input)) {
            $input = $_POST;
        }
        (new Mesa($rid))->updatePosition(
            (int) $id,
            (int) ($input['pos_x'] ?? 0),
            (int) ($input['pos_y'] ?? 0)
        );
        json_response(['ok' => true]);
    }

    public function abrir(string $slug, string $id): void
    {
        Csrf::checkRequest();
        try {
            $comanda = (new PedidoService())->abrirComanda((int) $id);
            flash('success', 'Comanda ' . $comanda['codigo'] . ' aberta.');
            redirect("restaurante/{$slug}/comandas/" . $comanda['id']);
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
            redirect("restaurante/{$slug}/mesas");
        }
    }
}
