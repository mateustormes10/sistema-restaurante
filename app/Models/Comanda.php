<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Comanda extends Model
{
    protected string $table = 'comandas';

    public function abertaNaMesa(int $mesaId): ?array
    {
        return $this->firstWhere(
            "mesa_id = :mesa AND status IN ('aberta','em_preparo','entregue')",
            ['mesa' => $mesaId]
        );
    }

    public function proximoCodigo(): string
    {
        $count = Database::fetch(
            'SELECT COUNT(*) AS total FROM comandas WHERE restaurante_id = :rid AND DATE(created_at) = CURDATE()',
            ['rid' => $this->restauranteId]
        );
        $n = ((int) ($count['total'] ?? 0)) + 1;
        return 'C' . date('ymd') . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }
}
