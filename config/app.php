<?php

return [
    'name' => env('APP_NAME', 'MeuNegocio Restaurantes'),
    'url' => rtrim(env('APP_URL', 'http://localhost/restaurante/public'), '/'),
    'env' => env('APP_ENV', 'local'),
    'debug' => filter_var(env('APP_DEBUG', true), FILTER_VALIDATE_BOOLEAN),
    'key' => env('APP_KEY', 'secret'),
    'timezone' => 'America/Sao_Paulo',
    'locale' => 'pt_BR',
];
