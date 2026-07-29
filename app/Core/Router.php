<?php

namespace App\Core;

final class Router
{
    private array $routes = [];
    private array $groupStack = [];

    public function get(string $uri, array|callable $action, array $middleware = []): self
    {
        return $this->add('GET', $uri, $action, $middleware);
    }

    public function post(string $uri, array|callable $action, array $middleware = []): self
    {
        return $this->add('POST', $uri, $action, $middleware);
    }

    public function put(string $uri, array|callable $action, array $middleware = []): self
    {
        return $this->add('PUT', $uri, $action, $middleware);
    }

    public function patch(string $uri, array|callable $action, array $middleware = []): self
    {
        return $this->add('PATCH', $uri, $action, $middleware);
    }

    public function delete(string $uri, array|callable $action, array $middleware = []): self
    {
        return $this->add('DELETE', $uri, $action, $middleware);
    }

    public function group(array $options, callable $callback): void
    {
        $this->groupStack[] = $options;
        $callback($this);
        array_pop($this->groupStack);
    }

    private function add(string $method, string $uri, array|callable $action, array $middleware = []): self
    {
        $prefix = '';
        $groupMiddleware = [];

        foreach ($this->groupStack as $group) {
            $prefix .= $group['prefix'] ?? '';
            $groupMiddleware = array_merge($groupMiddleware, $group['middleware'] ?? []);
        }

        $uri = '/' . trim($prefix . '/' . trim($uri, '/'), '/');
        if ($uri !== '/') {
            $uri = rtrim($uri, '/');
        }

        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'action' => $action,
            'middleware' => array_merge($groupMiddleware, $middleware),
        ];

        return $this;
    }

    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);
        if ($method === 'POST' && !empty($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }

        $uri = '/' . trim(parse_url($uri, PHP_URL_PATH) ?? '/', '/');
        if ($uri !== '/') {
            $uri = rtrim($uri, '/');
        }

        // Remove o base path da APP_URL (ex.: /restaurante) e /public se ainda aparecer
        $basePath = rtrim((string) (parse_url((string) config('app.url', ''), PHP_URL_PATH) ?: ''), '/');
        foreach (array_unique(array_filter([$basePath . '/public', $basePath, '/public'])) as $prefix) {
            if ($prefix !== '' && ($uri === $prefix || str_starts_with($uri, $prefix . '/'))) {
                $uri = substr($uri, strlen($prefix)) ?: '/';
                $uri = '/' . trim($uri, '/');
                if ($uri !== '/') {
                    $uri = rtrim($uri, '/') ?: '/';
                }
                break;
            }
        }

        // Fallback: strip SCRIPT_NAME dirname (ex.: /restaurante/public)
        $scriptName = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        $scriptName = str_replace('\\', '/', $scriptName);
        if ($scriptName !== '/' && $scriptName !== '' && str_starts_with($uri, $scriptName)) {
            $uri = substr($uri, strlen($scriptName)) ?: '/';
            $uri = '/' . trim($uri, '/');
            if ($uri !== '/') {
                $uri = rtrim($uri, '/') ?: '/';
            }
        }

        foreach ($this->routes as $route) {
            $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $route['uri']);
            $pattern = '#^' . $pattern . '$#';

            if ($route['method'] !== $method) {
                continue;
            }

            if (!preg_match($pattern, $uri, $matches)) {
                continue;
            }

            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

            foreach ($route['middleware'] as $mw) {
                $this->runMiddleware($mw, $params);
            }

            $this->runAction($route['action'], $params);
            return;
        }

        http_response_code(404);
        if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') || str_starts_with($uri, '/api')) {
            json_response(['error' => 'Rota não encontrada.'], 404);
        }

        View::render('errors.404', ['layout' => 'guest'], 'guest');
    }

    private function runMiddleware(string|array $middleware, array $params): void
    {
        if (is_string($middleware)) {
            $class = $middleware;
            $args = [];
        } else {
            $class = $middleware[0];
            $args = array_slice($middleware, 1);
        }

        if (!class_exists($class)) {
            $class = 'App\\Middleware\\' . $class;
        }

        $instance = new $class(...$args);
        $instance->handle($params);
    }

    private function runAction(array|callable $action, array $params): void
    {
        if (is_callable($action) && !is_array($action)) {
            $action(...array_values($params));
            return;
        }

        [$controller, $method] = $action;
        if (!class_exists($controller)) {
            throw new \RuntimeException("Controller não encontrado: {$controller}");
        }

        $instance = new $controller();
        if (!method_exists($instance, $method)) {
            throw new \RuntimeException("Método {$method} não existe em {$controller}");
        }

        $instance->{$method}(...array_values($params));
    }
}
