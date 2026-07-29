<?php

namespace App\Core;

use App\Core\Database;

final class Auth
{
    public static function attempt(string $email, string $password, ?int $restauranteId = null): bool
    {
        $sql = 'SELECT * FROM usuarios WHERE email = :email AND ativo = 1';
        $params = ['email' => $email];

        if ($restauranteId !== null) {
            $sql .= ' AND (restaurante_id = :rid OR (papel = :sa AND restaurante_id IS NULL))';
            $params['rid'] = $restauranteId;
            $params['sa'] = 'super_admin';
        }

        $sql .= ' LIMIT 1';
        $user = Database::fetch($sql, $params);

        if (!$user || !password_verify($password, $user['senha'])) {
            self::recordFailedAttempt($email);
            return false;
        }

        unset($user['senha']);
        $_SESSION['user'] = $user;
        $_SESSION['login_at'] = time();
        self::clearFailedAttempts($email);

        Database::update('usuarios', ['ultimo_acesso' => now()], 'id = :id', ['id' => $user['id']]);

        return true;
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function guest(): bool
    {
        return !self::check();
    }

    public static function logout(): void
    {
        unset($_SESSION['user'], $_SESSION['login_at'], $_SESSION['restaurante']);
    }

    public static function hasRole(string|array $roles): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }
        $roles = (array) $roles;
        return in_array($user['papel'], $roles, true);
    }

    public static function isSuperAdmin(): bool
    {
        return self::hasRole('super_admin');
    }

    private static function recordFailedAttempt(string $email): void
    {
        $key = 'login_fail_' . md5($email);
        $_SESSION[$key] = ($_SESSION[$key] ?? 0) + 1;
        $_SESSION[$key . '_at'] = time();
    }

    private static function clearFailedAttempts(string $email): void
    {
        $key = 'login_fail_' . md5($email);
        unset($_SESSION[$key], $_SESSION[$key . '_at']);
    }

    public static function tooManyAttempts(string $email): bool
    {
        $key = 'login_fail_' . md5($email);
        $attempts = $_SESSION[$key] ?? 0;
        $at = $_SESSION[$key . '_at'] ?? 0;
        $max = config('auth.max_login_attempts', 5);
        $lock = config('auth.lockout_minutes', 15) * 60;

        if ($attempts >= $max && (time() - $at) < $lock) {
            return true;
        }
        if ((time() - $at) >= $lock) {
            self::clearFailedAttempts($email);
        }
        return false;
    }
}
