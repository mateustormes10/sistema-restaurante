<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\RoleGate;

class RoleGateMiddleware
{
    public function handle(array $params): void
    {
        if (Auth::guest()) {
            return;
        }

        $slug = $params['slug'] ?? ($_SESSION['restaurante']['slug'] ?? '');
        $module = $params['module'] ?? null;

        if (!$module) {
            $uri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
            $module = RoleGate::moduleFromPath($uri);
        }

        if (!$module || $module === 'login') {
            return;
        }

        // Sub-rotas: pedidos/novo → pedidos
        $base = explode('/', $module)[0];
        RoleGate::assertCan($base, $slug);
    }
}
