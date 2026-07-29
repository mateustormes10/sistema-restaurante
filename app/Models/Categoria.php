<?php

namespace App\Models;

use App\Core\Model;

class Categoria extends Model
{
    protected string $table = 'categorias';

    public function ativas(): array
    {
        return $this->where('ativo = 1', [], 'ordem ASC, nome ASC');
    }
}
