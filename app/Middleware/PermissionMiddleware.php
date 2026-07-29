<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\RoleGate;

class PermissionMiddleware
{
    private array $roles;

    public function __construct(string ...$roles)
    {
        $this->roles = $roles;
    }

    public function handle(array $params): void
    {
        if (Auth::isSuperAdmin()) {
            return;
        }

        if (!Auth::hasRole($this->roles)) {
            http_response_code(403);
            if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
                json_response(['error' => 'Sem permissão.'], 403);
            }
            flash('error', 'Você não tem permissão para acessar esta área.');
            $slug = $params['slug'] ?? ($_SESSION['restaurante']['slug'] ?? '');
            redirect($slug ? RoleGate::homePath($slug) : '/');
        }
    }
}
