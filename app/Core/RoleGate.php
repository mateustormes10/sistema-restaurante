<?php

namespace App\Core;

final class RoleGate
{
    public static function papel(): ?string
    {
        return Auth::user()['papel'] ?? null;
    }

    public static function homePath(string $slug): string
    {
        $papel = self::papel() ?? 'garcom';
        $homes = config('roles.homes', []);
        $home = $homes[$papel] ?? 'dashboard';

        if ($home === 'admin') {
            return 'admin';
        }

        return "restaurante/{$slug}/{$home}";
    }

    public static function allowedMenus(): array
    {
        if (Auth::isSuperAdmin()) {
            return config('roles.menus.administrador', []);
        }

        $papel = self::papel();
        $menus = config('roles.menus', []);
        return $menus[$papel] ?? [];
    }

    public static function can(string $module): bool
    {
        if (Auth::isSuperAdmin()) {
            return true;
        }
        return in_array($module, self::allowedMenus(), true);
    }

    public static function pageMeta(string $module): array
    {
        $labels = config('roles.labels', []);
        return $labels[$module] ?? [ucfirst($module), ''];
    }

    public static function assertCan(string $module, string $slug): void
    {
        if (self::can($module)) {
            return;
        }

        flash('error', 'Seu perfil não tem acesso a esta área.');

        $home = self::homePath($slug);
        $homeModule = self::moduleFromPath('/' . $home) ?? '';

        if ($homeModule === $module || ($homeModule && !self::can($homeModule))) {
            http_response_code(403);
            \App\Core\View::render('errors.403', [
                'layout' => 'guest',
                'message' => 'Seu perfil não tem permissão para acessar o sistema.',
            ], 'guest');
            exit;
        }

        redirect($home);
    }

    public static function moduleFromPath(string $path): ?string
    {
        $path = trim(parse_url($path, PHP_URL_PATH) ?: $path, '/');
        $parts = explode('/', $path);
        // restaurante/{slug}/{module}/...
        $idx = array_search('restaurante', $parts, true);
        if ($idx === false || !isset($parts[$idx + 2])) {
            return null;
        }

        $module = $parts[$idx + 2];
        $aliases = [
            'comandas' => 'pedidos',
        ];

        return $aliases[$module] ?? $module;
    }
}
