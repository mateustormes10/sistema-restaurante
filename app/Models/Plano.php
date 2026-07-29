<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Plano extends Model
{
    protected string $table = 'planos_saas';

    protected function hasTenantColumn(): bool
    {
        return false;
    }

    public function ativos(): array
    {
        return Database::fetchAll('SELECT * FROM planos_saas WHERE ativo = 1 ORDER BY preco_mensal ASC');
    }
}
