<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Restaurante extends Model
{
    protected string $table = 'restaurantes';

    protected function hasTenantColumn(): bool
    {
        return false;
    }

    public function findBySlug(string $slug): ?array
    {
        return Database::fetch(
            'SELECT * FROM restaurantes WHERE slug = :slug LIMIT 1',
            ['slug' => $slug]
        );
    }

    public function slugExists(string $slug, ?int $exceptId = null): bool
    {
        $sql = 'SELECT id FROM restaurantes WHERE slug = :slug';
        $params = ['slug' => $slug];
        if ($exceptId) {
            $sql .= ' AND id != :id';
            $params['id'] = $exceptId;
        }
        return Database::fetch($sql . ' LIMIT 1', $params) !== null;
    }
}
