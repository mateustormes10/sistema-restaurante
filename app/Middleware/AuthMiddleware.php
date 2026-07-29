<?php

namespace App\Middleware;

use App\Core\Auth;

class AuthMiddleware
{
    public function handle(array $params): void
    {
        if (Auth::guest()) {
            $slug = $params['slug'] ?? ($_SESSION['restaurante']['slug'] ?? null);
            flash('error', 'Faça login para continuar.');
            if ($slug) {
                redirect('restaurante/' . $slug . '/login');
            }
            redirect('login');
        }

        // Ensure user belongs to current tenant (unless super admin)
        if (!empty($params['slug']) && !Auth::isSuperAdmin()) {
            $user = Auth::user();
            $restaurante = $_SESSION['restaurante'] ?? null;
            if ($restaurante && (int) $user['restaurante_id'] !== (int) $restaurante['id']) {
                Auth::logout();
                flash('error', 'Acesso negado a este restaurante.');
                redirect('restaurante/' . $params['slug'] . '/login');
            }
        }
    }
}
