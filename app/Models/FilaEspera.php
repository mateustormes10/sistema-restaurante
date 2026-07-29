<?php

namespace App\Models;

use App\Core\Model;

class FilaEspera extends Model
{
    protected string $table = 'fila_espera';

    public function ativos(): array
    {
        return $this->where(
            "status IN ('aguardando','chamado')",
            [],
            'created_at ASC'
        );
    }
}
