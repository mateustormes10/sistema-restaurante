<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\RoleGate;
use App\Models\Plano;
use App\Models\Restaurante;
use App\Services\RestauranteService;

class AuthController extends Controller
{
    public function showRegister(): void
    {
        $planos = (new Plano())->ativos();
        $this->view('auth.register', [
            'planos' => $planos,
            'pageTitle' => 'Criar Restaurante',
            'layout' => 'landing',
        ], 'landing');
    }

    public function register(): void
    {
        Csrf::checkRequest();
        $data = $this->all();
        $this->storeOld($data);

        $required = ['nome', 'email', 'senha', 'telefone'];
        foreach ($required as $field) {
            if (empty(trim((string) ($data[$field] ?? '')))) {
                flash('error', 'Preencha todos os campos obrigatórios.');
                redirect('criar-restaurante');
            }
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            flash('error', 'E-mail inválido.');
            redirect('criar-restaurante');
        }

        if (strlen($data['senha']) < 6) {
            flash('error', 'A senha deve ter no mínimo 6 caracteres.');
            redirect('criar-restaurante');
        }

        $exists = Database::fetch(
            'SELECT id FROM restaurantes WHERE email = :email LIMIT 1',
            ['email' => $data['email']]
        );
        if ($exists) {
            flash('error', 'Já existe um restaurante com este e-mail.');
            redirect('criar-restaurante');
        }

        $service = new RestauranteService();
        if (!empty($_FILES['logo']['name'])) {
            $data['logo'] = $service->handleUpload($_FILES['logo'], 'logos');
        }
        if (!empty($_FILES['foto_fachada']['name'])) {
            $data['foto_fachada'] = $service->handleUpload($_FILES['foto_fachada'], 'fachadas');
        }

        try {
            $result = $service->cadastrar($data);
            $this->clearOld();
            Auth::attempt($data['email'], $data['senha'], $result['restaurante_id']);
            flash('success', 'Restaurante criado com sucesso! Bem-vindo.');
            redirect('restaurante/' . $result['slug'] . '/dashboard');
        } catch (\Throwable $e) {
            flash('error', config('app.debug') ? $e->getMessage() : 'Erro ao cadastrar. Tente novamente.');
            redirect('criar-restaurante');
        }
    }

    public function showLogin(?string $slug = null): void
    {
        $restaurante = null;
        if ($slug) {
            $restaurante = (new Restaurante())->findBySlug($slug);
            if (!$restaurante) {
                $this->view('errors.restaurante_nao_encontrado', ['slug' => $slug, 'layout' => 'guest'], 'guest');
                return;
            }
            $_SESSION['restaurante'] = $restaurante;
        }

        $this->view('auth.login', [
            'restaurante' => $restaurante,
            'slug' => $slug,
            'pageTitle' => 'Login',
            'layout' => $slug ? 'guest' : 'landing',
        ], $slug ? 'guest' : 'landing');
    }

    public function login(?string $slug = null): void
    {
        Csrf::checkRequest();
        $email = trim((string) $this->input('email'));
        $password = (string) $this->input('senha');

        if (Auth::tooManyAttempts($email)) {
            flash('error', 'Muitas tentativas. Aguarde alguns minutos.');
            redirect($slug ? "restaurante/{$slug}/login" : 'login');
        }

        $restauranteId = null;
        if ($slug) {
            $restaurante = (new Restaurante())->findBySlug($slug);
            if (!$restaurante) {
                flash('error', 'Restaurante não encontrado.');
                redirect('login');
            }
            $restauranteId = (int) $restaurante['id'];
            $_SESSION['restaurante'] = $restaurante;
        }

        if (!Auth::attempt($email, $password, $restauranteId)) {
            flash('error', 'E-mail ou senha inválidos.');
            redirect($slug ? "restaurante/{$slug}/login" : 'login');
        }

        $user = Auth::user();
        if ($user['papel'] === 'super_admin') {
            flash('success', 'Bem-vindo, Super Admin.');
            redirect('admin');
        }

        if (!$slug && $user['restaurante_id']) {
            $rest = Database::fetch('SELECT slug FROM restaurantes WHERE id = :id', ['id' => $user['restaurante_id']]);
            $slug = $rest['slug'] ?? null;
        }

        flash('success', 'Login realizado com sucesso.');
        redirect($slug ? RoleGate::homePath($slug) : '/');
    }

    public function logout(): void
    {
        $slug = $_SESSION['restaurante']['slug'] ?? null;
        Auth::logout();
        flash('success', 'Você saiu do sistema.');
        redirect($slug ? "restaurante/{$slug}/login" : 'login');
    }

    public function showForgot(): void
    {
        $this->view('auth.forgot', [
            'pageTitle' => 'Recuperar senha',
            'layout' => 'landing',
        ], 'landing');
    }

    public function forgot(): void
    {
        Csrf::checkRequest();
        $email = trim((string) $this->input('email'));
        $token = bin2hex(random_bytes(32));
        Database::insert('password_resets', [
            'email' => $email,
            'token' => hash('sha256', $token),
        ]);
        // Stub: em produção enviaria e-mail com o token
        flash('success', 'Se o e-mail existir, enviaremos instruções de recuperação. (Modo demo: token gerado)');
        redirect('recuperar-senha');
    }
}
