<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Pedido extends Model
{
    protected string $table = 'pedidos';

    public function comItens(int $id): ?array
    {
        $pedido = $this->find($id);
        if (!$pedido) {
            return null;
        }
        $pedido['itens'] = Database::fetchAll(
            'SELECT * FROM itens_pedido WHERE pedido_id = :id ORDER BY id',
            ['id' => $id]
        );
        return $pedido;
    }

    public function listarComDetalhes(array $statuses = [], ?string $tipo = null): array
    {
        $sql = 'SELECT p.*, m.numero AS mesa_numero, u.nome AS garcom_nome, c.nome AS cliente_nome
                FROM pedidos p
                LEFT JOIN mesas m ON m.id = p.mesa_id
                LEFT JOIN usuarios u ON u.id = p.garcom_id
                LEFT JOIN clientes c ON c.id = p.cliente_id
                WHERE p.restaurante_id = :rid';
        $params = ['rid' => $this->restauranteId];

        if ($statuses) {
            $in = [];
            foreach ($statuses as $i => $st) {
                $key = "st{$i}";
                $in[] = ':' . $key;
                $params[$key] = $st;
            }
            $sql .= ' AND p.status IN (' . implode(',', $in) . ')';
        }
        if ($tipo) {
            $sql .= ' AND p.tipo = :tipo';
            $params['tipo'] = $tipo;
        }
        $sql .= ' ORDER BY p.prioridade DESC, p.created_at ASC';
        $pedidos = Database::fetchAll($sql, $params);

        foreach ($pedidos as &$p) {
            $p['itens'] = Database::fetchAll(
                'SELECT * FROM itens_pedido WHERE pedido_id = :id',
                ['id' => $p['id']]
            );
        }
        return $pedidos;
    }

    public function metricasHoje(): array
    {
        $rid = $this->restauranteId;
        $hoje = date('Y-m-d');

        $pedidosHoje = Database::fetch(
            "SELECT COUNT(*) AS total, COALESCE(SUM(total),0) AS receita
             FROM pedidos WHERE restaurante_id = :rid AND DATE(created_at) = :hoje
             AND status != 'cancelado'",
            ['rid' => $rid, 'hoje' => $hoje]
        );

        $emPreparo = Database::fetch(
            "SELECT COUNT(*) AS total FROM pedidos
             WHERE restaurante_id = :rid AND status IN ('recebido','aceito','preparando')",
            ['rid' => $rid]
        );

        $entregues = Database::fetch(
            "SELECT COUNT(*) AS total FROM pedidos
             WHERE restaurante_id = :rid AND status = 'entregue' AND DATE(created_at) = :hoje",
            ['rid' => $rid, 'hoje' => $hoje]
        );

        $porTipo = Database::fetchAll(
            "SELECT tipo, COUNT(*) AS total FROM pedidos
             WHERE restaurante_id = :rid AND DATE(created_at) = :hoje GROUP BY tipo",
            ['rid' => $rid, 'hoje' => $hoje]
        );

        $mes = date('Y-m');
        $receitaMes = Database::fetch(
            "SELECT COALESCE(SUM(total),0) AS total FROM pedidos
             WHERE restaurante_id = :rid AND DATE_FORMAT(created_at,'%Y-%m') = :mes
             AND status != 'cancelado'",
            ['rid' => $rid, 'mes' => $mes]
        );

        $ticket = ((int) ($pedidosHoje['total'] ?? 0)) > 0
            ? ((float) $pedidosHoje['receita'] / (int) $pedidosHoje['total'])
            : 0;

        $tipos = ['delivery' => 0, 'balcao' => 0, 'retirada' => 0, 'salao' => 0];
        foreach ($porTipo as $row) {
            $tipos[$row['tipo']] = (int) $row['total'];
        }

        return [
            'pedidos_hoje' => (int) ($pedidosHoje['total'] ?? 0),
            'receita_diaria' => (float) ($pedidosHoje['receita'] ?? 0),
            'em_preparo' => (int) ($emPreparo['total'] ?? 0),
            'entregues' => (int) ($entregues['total'] ?? 0),
            'ticket_medio' => $ticket,
            'receita_mensal' => (float) ($receitaMes['total'] ?? 0),
            'por_tipo' => $tipos,
        ];
    }
}
