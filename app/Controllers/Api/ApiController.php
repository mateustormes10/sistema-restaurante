<?php

namespace App\Controllers\Api;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\Categoria;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Produto;
use App\Models\Restaurante;
use App\Services\PedidoService;

class ApiController extends Controller
{
    public function login(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $email = trim((string) ($input['email'] ?? ''));
        $password = (string) ($input['password'] ?? $input['senha'] ?? '');
        $slug = $input['slug'] ?? null;

        $restauranteId = null;
        if ($slug) {
            $r = (new Restaurante())->findBySlug($slug);
            if (!$r) {
                $this->json(['error' => 'Restaurante não encontrado'], 404);
            }
            $restauranteId = (int) $r['id'];
        }

        if (!Auth::attempt($email, $password, $restauranteId)) {
            $this->json(['error' => 'Credenciais inválidas'], 401);
        }

        $user = Auth::user();
        $token = base64_encode(json_encode([
            'uid' => $user['id'],
            'rid' => $user['restaurante_id'],
            'exp' => time() + 86400,
            'sig' => hash_hmac('sha256', $user['id'] . '|' . $user['restaurante_id'], config('auth.jwt_secret')),
        ]));

        $this->json([
            'token' => $token,
            'user' => $user,
            'restaurante' => $_SESSION['restaurante'] ?? null,
        ]);
    }

    private function requireApiAuth(): array
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (!preg_match('/Bearer\s+(\S+)/', $header, $m)) {
            $this->json(['error' => 'Token ausente'], 401);
        }
        $payload = json_decode(base64_decode($m[1]), true);
        if (!$payload || ($payload['exp'] ?? 0) < time()) {
            $this->json(['error' => 'Token expirado'], 401);
        }
        $sig = hash_hmac('sha256', $payload['uid'] . '|' . $payload['rid'], config('auth.jwt_secret'));
        if (!hash_equals($sig, $payload['sig'] ?? '')) {
            $this->json(['error' => 'Token inválido'], 401);
        }
        $user = Database::fetch('SELECT id, restaurante_id, nome, email, papel FROM usuarios WHERE id = :id AND ativo = 1', [
            'id' => $payload['uid'],
        ]);
        if (!$user) {
            $this->json(['error' => 'Usuário inválido'], 401);
        }
        $_SESSION['user'] = $user;
        if ($user['restaurante_id']) {
            $_SESSION['restaurante'] = Database::fetch('SELECT * FROM restaurantes WHERE id = :id', ['id' => $user['restaurante_id']]);
        }
        return $user;
    }

    public function mesas(): void
    {
        $user = $this->requireApiAuth();
        $mesas = (new Mesa((int) $user['restaurante_id']))->all('numero ASC');
        $this->json(['data' => $mesas]);
    }

    public function pedidos(): void
    {
        $user = $this->requireApiAuth();
        $pedidos = (new Pedido((int) $user['restaurante_id']))->listarComDetalhes();
        $this->json(['data' => $pedidos]);
    }

    public function criarPedido(): void
    {
        $user = $this->requireApiAuth();
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        try {
            $pedido = (new PedidoService())->criarPedido($input, $input['itens'] ?? []);
            $this->json(['data' => $pedido], 201);
        } catch (\Throwable $e) {
            $this->json(['error' => $e->getMessage()], 422);
        }
    }

    public function cardapio(): void
    {
        $user = $this->requireApiAuth();
        $rid = (int) $user['restaurante_id'];
        $this->json([
            'categorias' => (new Categoria($rid))->ativas(),
            'produtos' => (new Produto($rid))->disponiveis(),
        ]);
    }

    public function atualizarStatusPedido(string $id): void
    {
        $this->requireApiAuth();
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        try {
            $pedido = (new PedidoService())->atualizarStatus((int) $id, (string) ($input['status'] ?? ''));
            $this->json(['data' => $pedido]);
        } catch (\Throwable $e) {
            $this->json(['error' => $e->getMessage()], 422);
        }
    }
}
