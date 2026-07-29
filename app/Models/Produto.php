<?php

namespace App\Models;

use App\Core\Model;

class Produto extends Model
{
    protected string $table = 'produtos';

    public function disponiveis(): array
    {
        return $this->where('disponivel = 1 AND esgotado = 0', [], 'nome ASC');
    }

    public function porCategoria(): array
    {
        $produtos = $this->where('disponivel = 1', [], 'nome ASC');
        $grouped = [];
        foreach ($produtos as $p) {
            $cat = $p['categoria_id'] ?? 0;
            $grouped[$cat][] = $p;
        }
        return $grouped;
    }
}
