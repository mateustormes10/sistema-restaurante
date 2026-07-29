<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;

class FornecedorController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $fornecedores = Database::fetchAll(
            'SELECT * FROM fornecedores WHERE restaurante_id = :rid ORDER BY nome ASC',
            ['rid' => $rid]
        );

        $this->view('tenant.fornecedores.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'fornecedores' => $fornecedores,
            'pageTitle' => 'Fornecedores',
        ], 'app');
    }

    public function store(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        Database::insert('fornecedores', [
            'restaurante_id' => $rid,
            'nome' => trim((string) $this->input('nome')),
            'empresa' => $this->input('empresa') ?: null,
            'telefone' => $this->input('telefone') ?: null,
            'whatsapp' => $this->input('whatsapp') ?: null,
            'email' => $this->input('email') ?: null,
            'site' => $this->input('site') ?: null,
            'endereco' => $this->input('endereco') ?: null,
            'cidade' => $this->input('cidade') ?: null,
            'estado' => $this->input('estado') ?: null,
            'ativo' => 1,
        ]);
        flash('success', 'Fornecedor cadastrado.');
        redirect("restaurante/{$slug}/fornecedores");
    }
}
