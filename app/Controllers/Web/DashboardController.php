<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\Mesa;
use App\Models\Pedido;

class DashboardController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $metricas = (new Pedido($rid))->metricasHoje();
        $mesas = (new Mesa($rid))->contagemPorStatus();

        $reservasHoje = Database::fetch(
            "SELECT COUNT(*) AS total FROM reservas
             WHERE restaurante_id = :rid AND data_reserva = CURDATE()
             AND status IN ('agendada','confirmada')",
            ['rid' => $rid]
        );

        $checkins = Database::fetch(
            "SELECT COUNT(*) AS total FROM checkins
             WHERE restaurante_id = :rid AND DATE(horario_chegada) = CURDATE()",
            ['rid' => $rid]
        );

        $produtosFalta = Database::fetch(
            "SELECT COUNT(*) AS total FROM produtos
             WHERE restaurante_id = :rid AND (esgotado = 1 OR estoque_atual <= estoque_minimo)",
            ['rid' => $rid]
        );

        $funcionarios = Database::fetch(
            "SELECT COUNT(*) AS total FROM usuarios
             WHERE restaurante_id = :rid AND ativo = 1 AND papel != 'cliente'",
            ['rid' => $rid]
        );

        $notificacoes = Database::fetchAll(
            'SELECT * FROM notificacoes WHERE restaurante_id = :rid AND (usuario_id = :uid OR usuario_id IS NULL)
             ORDER BY created_at DESC LIMIT 8',
            ['rid' => $rid, 'uid' => Auth::id()]
        );

        $pedidosRecentes = Database::fetchAll(
            "SELECT p.*, m.numero AS mesa_numero FROM pedidos p
             LEFT JOIN mesas m ON m.id = p.mesa_id
             WHERE p.restaurante_id = :rid ORDER BY p.created_at DESC LIMIT 8",
            ['rid' => $rid]
        );

        $this->view('tenant.dashboard', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'metricas' => $metricas,
            'mesas' => $mesas,
            'reservas_hoje' => (int) ($reservasHoje['total'] ?? 0),
            'checkins' => (int) ($checkins['total'] ?? 0),
            'produtos_falta' => (int) ($produtosFalta['total'] ?? 0),
            'funcionarios' => (int) ($funcionarios['total'] ?? 0),
            'notificacoes' => $notificacoes,
            'pedidos_recentes' => $pedidosRecentes,
            'pageTitle' => 'Dashboard',
        ], 'app');
    }
}
