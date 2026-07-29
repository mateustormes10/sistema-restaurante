<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Usuario extends Model
{
    protected string $table = 'usuarios';

    public function findByEmail(string $email, ?int $restauranteId = null): ?array
    {
        if ($restauranteId !== null) {
            return Database::fetch(
                'SELECT * FROM usuarios WHERE email = :email AND restaurante_id = :rid LIMIT 1',
                ['email' => $email, 'rid' => $restauranteId]
            );
        }
        return Database::fetch(
            'SELECT * FROM usuarios WHERE email = :email LIMIT 1',
            ['email' => $email]
        );
    }
}
