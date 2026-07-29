<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Reserva extends Model
{
    protected string $table = 'reservas';

    public function doDia(?string $data = null): array
    {
        $data = $data ?: date('Y-m-d');
        return Database::fetchAll(
            'SELECT r.*, m.numero AS mesa_numero, c.nome AS cliente_cadastro
             FROM reservas r
             LEFT JOIN mesas m ON m.id = r.mesa_id
             LEFT JOIN clientes c ON c.id = r.cliente_id
             WHERE r.restaurante_id = :rid AND r.data_reserva = :data
             ORDER BY r.hora_reserva ASC',
            ['rid' => $this->restauranteId, 'data' => $data]
        );
    }
}
