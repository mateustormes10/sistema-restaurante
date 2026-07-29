<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;

class FuncionarioController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $funcionarios = Database::fetchAll(
            'SELECT f.*, u.email, u.papel FROM funcionarios f
             LEFT JOIN usuarios u ON u.id = f.usuario_id
             WHERE f.restaurante_id = :rid ORDER BY f.nome ASC',
            ['rid' => $rid]
        );
        $usuarios = Database::fetchAll(
            "SELECT * FROM usuarios WHERE restaurante_id = :rid AND papel != 'cliente' ORDER BY nome",
            ['rid' => $rid]
        );
        $escalas = Database::fetchAll(
            'SELECT e.*, f.nome AS funcionario_nome FROM escalas e
             INNER JOIN funcionarios f ON f.id = e.funcionario_id
             WHERE e.restaurante_id = :rid AND e.data >= CURDATE()
             ORDER BY e.data ASC, e.hora_entrada ASC LIMIT 40',
            ['rid' => $rid]
        );

        $this->view('tenant.funcionarios.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'funcionarios' => $funcionarios,
            'usuarios' => $usuarios,
            'escalas' => $escalas,
            'pageTitle' => 'Funcionários',
        ], 'app');
    }

    public function store(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $criarUsuario = (bool) $this->input('criar_usuario');
        $usuarioId = $this->input('usuario_id') ?: null;

        if ($criarUsuario && $this->input('email') && $this->input('senha')) {
            $usuarioId = Database::insert('usuarios', [
                'restaurante_id' => $rid,
                'nome' => trim((string) $this->input('nome')),
                'email' => trim((string) $this->input('email')),
                'senha' => password_hash((string) $this->input('senha'), PASSWORD_BCRYPT),
                'telefone' => $this->input('telefone') ?: null,
                'papel' => $this->input('papel', 'garcom'),
                'ativo' => 1,
            ]);
        }

        Database::insert('funcionarios', [
            'restaurante_id' => $rid,
            'usuario_id' => $usuarioId,
            'nome' => trim((string) $this->input('nome')),
            'cpf' => $this->input('cpf') ?: null,
            'cargo' => $this->input('cargo') ?: $this->input('papel'),
            'telefone' => $this->input('telefone') ?: null,
            'email' => $this->input('email') ?: null,
            'data_admissao' => $this->input('data_admissao') ?: null,
            'salario' => $this->input('salario') !== null && $this->input('salario') !== '' ? (float) $this->input('salario') : null,
            'ativo' => 1,
        ]);

        flash('success', 'Funcionário cadastrado.');
        redirect("restaurante/{$slug}/funcionarios");
    }

    public function escalaStore(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        Database::insert('escalas', [
            'restaurante_id' => $rid,
            'funcionario_id' => (int) $this->input('funcionario_id'),
            'data' => $this->input('data', date('Y-m-d')),
            'turno' => $this->input('turno', 'integral'),
            'hora_entrada' => $this->input('hora_entrada') ?: null,
            'hora_saida' => $this->input('hora_saida') ?: null,
            'tipo' => $this->input('tipo', 'trabalho'),
            'observacoes' => $this->input('observacoes'),
        ]);
        flash('success', 'Escala adicionada.');
        redirect("restaurante/{$slug}/funcionarios");
    }
}
