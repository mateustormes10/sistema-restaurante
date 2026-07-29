<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Cliente extends Model
{
    protected string $table = 'clientes';

    public function search(?string $q = null): array
    {
        if ($q === null || trim($q) === '') {
            return $this->all('nome ASC');
        }
        $term = '%' . trim($q) . '%';
        return $this->where(
            '(nome LIKE :q OR telefone LIKE :q2 OR email LIKE :q3 OR cpf LIKE :q4)',
            ['q' => $term, 'q2' => $term, 'q3' => $term, 'q4' => $term],
            'nome ASC'
        );
    }

    public function historicoPedidos(int $clienteId): array
    {
        return Database::fetchAll(
            'SELECT * FROM pedidos WHERE restaurante_id = :rid AND cliente_id = :cid ORDER BY created_at DESC LIMIT 50',
            ['rid' => $this->restauranteId, 'cid' => $clienteId]
        );
    }

    public function recalcularTotais(int $clienteId): void
    {
        $sum = Database::fetch(
            "SELECT COALESCE(SUM(total),0) AS total, MAX(created_at) AS ultima
             FROM pedidos WHERE cliente_id = :cid AND restaurante_id = :rid AND status != 'cancelado'",
            ['cid' => $clienteId, 'rid' => $this->restauranteId]
        );
        $this->update($clienteId, [
            'total_gasto' => (float) ($sum['total'] ?? 0),
            'ultima_visita' => $sum['ultima'] ?? null,
        ]);
    }
}
