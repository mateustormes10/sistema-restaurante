<?php

namespace App\Core;

final class View
{
    public static function render(string $name, array $data = [], ?string $layout = null): void
    {
        $path = BASE_PATH . '/app/Views/' . str_replace('.', '/', $name) . '.php';
        if (!is_file($path)) {
            throw new \RuntimeException("View não encontrada: {$name}");
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $path;
        $content = ob_get_clean();

        if ($layout === null && isset($data['layout'])) {
            $layout = $data['layout'];
        }

        if ($layout) {
            $layoutPath = BASE_PATH . '/app/Views/layouts/' . $layout . '.php';
            if (is_file($layoutPath)) {
                require $layoutPath;
                return;
            }
        }

        echo $content;
    }

    public static function partial(string $name, array $data = []): void
    {
        $path = BASE_PATH . '/app/Views/' . str_replace('.', '/', $name) . '.php';
        if (!is_file($path)) {
            return;
        }
        extract($data, EXTR_SKIP);
        require $path;
    }
}
