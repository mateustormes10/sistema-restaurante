<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Entrega extends Model
{
    protected string $table = 'entregas';

    public function listarAtivas(): array
    {
        return Database::fetchAll(
            'SELECT e.*, p.codigo AS pedido_codigo, p.total AS pedido_total, d.nome AS entregador_nome
             FROM entregas e
             INNER JOIN pedidos p ON p.id = e.pedido_id
             LEFT JOIN entregadores d ON d.id = e.entregador_id
             WHERE e.restaurante_id = :rid AND e.status != \'entregue\'
             ORDER BY e.created_at DESC',
            ['rid' => $this->restauranteId]
        );
    }
}
