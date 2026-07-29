<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Mesa extends Model
{
    protected string $table = 'mesas';

    public function findByQr(string $token): ?array
    {
        return Database::fetch(
            'SELECT m.*, r.slug, r.nome AS restaurante_nome FROM mesas m
             INNER JOIN restaurantes r ON r.id = m.restaurante_id
             WHERE m.qr_token = :token AND m.ativo = 1 LIMIT 1',
            ['token' => $token]
        );
    }

    public function contagemPorStatus(): array
    {
        $rows = Database::fetchAll(
            'SELECT status, COUNT(*) AS total FROM mesas
             WHERE restaurante_id = :rid AND ativo = 1 GROUP BY status',
            ['rid' => $this->restauranteId]
        );
        $out = ['livre' => 0, 'reservada' => 0, 'ocupada' => 0, 'limpando' => 0, 'bloqueada' => 0];
        foreach ($rows as $row) {
            $out[$row['status']] = (int) $row['total'];
        }
        return $out;
    }

    public function updatePosition(int $id, int $x, int $y): int
    {
        return $this->update($id, ['pos_x' => $x, 'pos_y' => $y]);
    }
}
