<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Pedido;

class KdsController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $pedidos = (new Pedido($rid))->listarComDetalhes(['recebido', 'aceito', 'preparando', 'pronto']);

        $this->view('tenant.kds.index', [
            'layout' => 'kds',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'pedidos' => $pedidos,
            'pageTitle' => 'Cozinha (KDS)',
        ], 'kds');
    }

    public function poll(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $pedidos = (new Pedido($rid))->listarComDetalhes(['recebido', 'aceito', 'preparando', 'pronto']);
        json_response(['pedidos' => $pedidos, 'server_time' => now()]);
    }
}
