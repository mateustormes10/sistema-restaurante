<?php

namespace App\Middleware;

use App\Core\Database;
use App\Core\View;

class TenantMiddleware
{
    public function handle(array $params): void
    {
        $slug = $params['slug'] ?? null;
        if (!$slug) {
            http_response_code(404);
            View::render('errors.restaurante_nao_encontrado', ['layout' => 'guest'], 'guest');
            exit;
        }

        $restaurante = Database::fetch(
            'SELECT * FROM restaurantes WHERE slug = :slug AND ativo = 1 LIMIT 1',
            ['slug' => $slug]
        );

        if (!$restaurante) {
            http_response_code(404);
            View::render('errors.restaurante_nao_encontrado', [
                'slug' => $slug,
                'layout' => 'guest',
            ], 'guest');
            exit;
        }

        $_SESSION['restaurante'] = $restaurante;
        $GLOBALS['restaurante'] = $restaurante;
    }
}
