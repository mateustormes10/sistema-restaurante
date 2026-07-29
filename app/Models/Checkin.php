<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Checkin extends Model
{
    protected string $table = 'checkins';

    public function hoje(): array
    {
        return Database::fetchAll(
            'SELECT ch.*, m.numero AS mesa_numero, c.nome AS cliente_nome, u.nome AS garcom_nome,
                    TIMESTAMPDIFF(MINUTE, ch.horario_chegada, NOW()) AS minutos_espera
             FROM checkins ch
             LEFT JOIN mesas m ON m.id = ch.mesa_id
             LEFT JOIN clientes c ON c.id = ch.cliente_id
             LEFT JOIN usuarios u ON u.id = ch.garcom_id
             WHERE ch.restaurante_id = :rid AND DATE(ch.horario_chegada) = CURDATE()
             ORDER BY ch.horario_chegada DESC',
            ['rid' => $this->restauranteId]
        );
    }
}
