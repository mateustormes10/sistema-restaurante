<?php

use App\Controllers\Web\AdminController;
use App\Controllers\Web\AuthController;
use App\Controllers\Web\AvaliacaoController;
use App\Controllers\Web\CaixaController;
use App\Controllers\Web\CardapioController;
use App\Controllers\Web\CheckinController;
use App\Controllers\Web\ClienteController;
use App\Controllers\Web\ClientePedidoController;
use App\Controllers\Web\ConfiguracaoController;
use App\Controllers\Web\DashboardController;
use App\Controllers\Web\DeliveryController;
use App\Controllers\Web\EstoqueController;
use App\Controllers\Web\FidelidadeController;
use App\Controllers\Web\FinanceiroController;
use App\Controllers\Web\FornecedorController;
use App\Controllers\Web\FuncionarioController;
use App\Controllers\Web\KdsController;
use App\Controllers\Web\LandingController;
use App\Controllers\Web\MarketingController;
use App\Controllers\Web\MesaController;
use App\Controllers\Web\PedidoController;
use App\Controllers\Web\RelatorioController;
use App\Controllers\Web\ReservaController;
use App\Core\RoleGate;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Middleware\RoleGateMiddleware;
use App\Middleware\TenantMiddleware;

/** @var \App\Core\Router $router */

$router->get('/', [LandingController::class, 'index']);
$router->get('/criar-restaurante', [AuthController::class, 'showRegister']);
$router->post('/criar-restaurante', [AuthController::class, 'register'], [CsrfMiddleware::class]);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login'], [CsrfMiddleware::class]);
$router->post('/logout', [AuthController::class, 'logout'], [CsrfMiddleware::class]);
$router->get('/recuperar-senha', [AuthController::class, 'showForgot']);
$router->post('/recuperar-senha', [AuthController::class, 'forgot'], [CsrfMiddleware::class]);

$router->get('/admin', [AdminController::class, 'index'], [AuthMiddleware::class]);
$router->post('/admin/restaurantes/{id}/toggle', [AdminController::class, 'toggleRestaurante'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/restaurantes/{id}/delete', [AdminController::class, 'deleteRestaurante'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/notificacao-global', [AdminController::class, 'notifyGlobal'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/cupons', [AdminController::class, 'cupomStore'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/admin/planos/{id}', [AdminController::class, 'planoUpdate'], [AuthMiddleware::class, CsrfMiddleware::class]);

$router->get('/r/{slug}/mesa/{token}', [CardapioController::class, 'publicoMesa']);
$router->post('/r/{slug}/mesa/{token}', [CardapioController::class, 'pedidoPublico'], [CsrfMiddleware::class]);

$router->group(['prefix' => '/restaurante/{slug}', 'middleware' => [TenantMiddleware::class]], function ($router) {
    $router->get('/', function (string $slug) {
        redirect(RoleGate::homePath($slug));
    }, [AuthMiddleware::class]);
    $router->get('/login', [AuthController::class, 'showLogin']);
    $router->post('/login', [AuthController::class, 'login'], [CsrfMiddleware::class]);

    $router->group(['middleware' => [AuthMiddleware::class, RoleGateMiddleware::class]], function ($router) {
        $router->get('/dashboard', [DashboardController::class, 'index']);

        $router->get('/mesas', [MesaController::class, 'index']);
        $router->post('/mesas', [MesaController::class, 'store'], [CsrfMiddleware::class]);
        $router->post('/mesas/{id}/status', [MesaController::class, 'updateStatus'], [CsrfMiddleware::class]);
        $router->post('/mesas/{id}/posicao', [MesaController::class, 'updatePosition'], [CsrfMiddleware::class]);
        $router->post('/mesas/{id}/abrir', [MesaController::class, 'abrir'], [CsrfMiddleware::class]);

        $router->get('/pedidos', [PedidoController::class, 'index']);
        $router->get('/pedidos/novo', [PedidoController::class, 'create']);
        $router->post('/pedidos', [PedidoController::class, 'store'], [CsrfMiddleware::class]);
        $router->post('/pedidos/{id}/status', [PedidoController::class, 'updateStatus'], [CsrfMiddleware::class]);
        $router->post('/pedidos/{id}/imprimir', [PedidoController::class, 'imprimirPedido'], [CsrfMiddleware::class]);
        $router->get('/comandas/{id}', [PedidoController::class, 'showComanda']);
        $router->post('/comandas/{id}/fechar', [PedidoController::class, 'fecharComanda'], [CsrfMiddleware::class]);
        $router->post('/comandas/{id}/dividir', [PedidoController::class, 'dividirComanda'], [CsrfMiddleware::class]);

        $router->get('/cardapio', [CardapioController::class, 'index']);
        $router->post('/cardapio/produtos', [CardapioController::class, 'storeProduto'], [CsrfMiddleware::class]);
        $router->post('/cardapio/produtos/{id}/toggle', [CardapioController::class, 'toggleDisponivel'], [CsrfMiddleware::class]);

        $router->get('/kds', [KdsController::class, 'index']);
        $router->get('/kds/poll', [KdsController::class, 'poll']);

        $router->get('/clientes', [ClienteController::class, 'index']);
        $router->post('/clientes', [ClienteController::class, 'store'], [CsrfMiddleware::class]);
        $router->get('/clientes/{id}', [ClienteController::class, 'show']);
        $router->post('/clientes/{id}', [ClienteController::class, 'update'], [CsrfMiddleware::class]);
        $router->put('/clientes/{id}', [ClienteController::class, 'update'], [CsrfMiddleware::class]);
        $router->post('/clientes/{id}/delete', [ClienteController::class, 'destroy'], [CsrfMiddleware::class]);

        $router->get('/reservas', [ReservaController::class, 'index']);
        $router->post('/reservas', [ReservaController::class, 'store'], [CsrfMiddleware::class]);
        $router->post('/reservas/{id}/status', [ReservaController::class, 'updateStatus'], [CsrfMiddleware::class]);

        $router->get('/checkins', [CheckinController::class, 'index']);
        $router->post('/checkins', [CheckinController::class, 'store'], [CsrfMiddleware::class]);
        $router->post('/checkins/fila', [CheckinController::class, 'filaStore'], [CsrfMiddleware::class]);
        $router->post('/checkins/fila/{id}/status', [CheckinController::class, 'filaStatus'], [CsrfMiddleware::class]);

        $router->get('/delivery', [DeliveryController::class, 'index']);
        $router->post('/delivery/entregadores', [DeliveryController::class, 'storeEntregador'], [CsrfMiddleware::class]);
        $router->post('/delivery/bairros', [DeliveryController::class, 'storeBairro'], [CsrfMiddleware::class]);
        $router->post('/delivery/entregas', [DeliveryController::class, 'criarEntrega'], [CsrfMiddleware::class]);
        $router->post('/delivery/entregas/{id}/status', [DeliveryController::class, 'updateEntrega'], [CsrfMiddleware::class]);

        $router->get('/pedir', [ClientePedidoController::class, 'pedir']);
        $router->post('/pedir', [ClientePedidoController::class, 'storePedido'], [CsrfMiddleware::class]);
        $router->get('/meus-pedidos', [ClientePedidoController::class, 'meusPedidos']);

        $router->get('/estoque', [EstoqueController::class, 'index']);
        $router->post('/estoque/movimentar', [EstoqueController::class, 'movimentar'], [CsrfMiddleware::class]);
        $router->post('/estoque/ficha', [EstoqueController::class, 'fichaStore'], [CsrfMiddleware::class]);

        $router->get('/fornecedores', [FornecedorController::class, 'index']);
        $router->post('/fornecedores', [FornecedorController::class, 'store'], [CsrfMiddleware::class]);

        $router->get('/financeiro', [FinanceiroController::class, 'index']);
        $router->post('/financeiro/fluxo', [FinanceiroController::class, 'storeFluxo'], [CsrfMiddleware::class]);
        $router->post('/financeiro/conta', [FinanceiroController::class, 'storeConta'], [CsrfMiddleware::class]);

        $router->get('/caixa', [CaixaController::class, 'index']);
        $router->post('/caixa/abrir', [CaixaController::class, 'abrir'], [CsrfMiddleware::class]);
        $router->post('/caixa/movimento', [CaixaController::class, 'movimento'], [CsrfMiddleware::class]);
        $router->post('/caixa/fechar', [CaixaController::class, 'fechar'], [CsrfMiddleware::class]);

        $router->get('/funcionarios', [FuncionarioController::class, 'index']);
        $router->post('/funcionarios', [FuncionarioController::class, 'store'], [CsrfMiddleware::class]);
        $router->post('/funcionarios/escalas', [FuncionarioController::class, 'escalaStore'], [CsrfMiddleware::class]);

        $router->get('/configuracoes', [ConfiguracaoController::class, 'index']);
        $router->post('/configuracoes', [ConfiguracaoController::class, 'update'], [CsrfMiddleware::class]);

        $router->get('/fidelidade', [FidelidadeController::class, 'index']);
        $router->post('/fidelidade/pontos', [FidelidadeController::class, 'credit'], [CsrfMiddleware::class]);
        $router->post('/fidelidade/cupons', [FidelidadeController::class, 'cupomStore'], [CsrfMiddleware::class]);
        $router->post('/fidelidade/cupons/{id}/toggle', [FidelidadeController::class, 'cupomToggle'], [CsrfMiddleware::class]);

        $router->get('/avaliacoes', [AvaliacaoController::class, 'index']);
        $router->post('/avaliacoes', [AvaliacaoController::class, 'store'], [CsrfMiddleware::class]);
        $router->post('/avaliacoes/{id}/responder', [AvaliacaoController::class, 'responder'], [CsrfMiddleware::class]);

        $router->get('/marketing', [MarketingController::class, 'index']);
        $router->post('/marketing', [MarketingController::class, 'store'], [CsrfMiddleware::class]);

        $router->get('/relatorios', [RelatorioController::class, 'index']);
        $router->get('/relatorios/export/{tipo}', [RelatorioController::class, 'export']);
    });
});
