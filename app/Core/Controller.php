<?php

namespace App\Core;

abstract class Controller
{
    protected function view(string $name, array $data = [], ?string $layout = null): void
    {
        if ($layout !== null) {
            $data['layout'] = $layout;
        }
        View::render($name, $data, $layout);
    }

    protected function json(mixed $data, int $status = 200): never
    {
        json_response($data, $status);
    }

    protected function validateCsrf(): void
    {
        Csrf::checkRequest();
    }

    protected function input(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function all(): array
    {
        return array_merge($_GET, $_POST);
    }

    protected function storeOld(array $data): void
    {
        $_SESSION['_old'] = $data;
    }

    protected function clearOld(): void
    {
        unset($_SESSION['_old']);
    }
}
