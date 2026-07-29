<?php

use App\Controllers\Api\ApiController;
use App\Controllers\Api\WebhookController;

/** @var \App\Core\Router $router */

$router->group(['prefix' => '/api/v1'], function ($router) {
    $router->post('/auth/login', [ApiController::class, 'login']);
    $router->get('/mesas', [ApiController::class, 'mesas']);
    $router->get('/pedidos', [ApiController::class, 'pedidos']);
    $router->post('/pedidos', [ApiController::class, 'criarPedido']);
    $router->patch('/pedidos/{id}/status', [ApiController::class, 'atualizarStatusPedido']);
    $router->get('/cardapio', [ApiController::class, 'cardapio']);

    // Integrações futuras
    $router->post('/webhooks/{gateway}', [WebhookController::class, 'pagamento']);
});
