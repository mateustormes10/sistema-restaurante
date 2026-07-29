<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Cliente;
use App\Services\RestauranteService;

class ClienteController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $q = trim((string) $this->input('q', ''));
        $clientes = (new Cliente($rid))->search($q ?: null);

        $this->view('tenant.clientes.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'clientes' => $clientes,
            'q' => $q,
            'pageTitle' => 'Clientes',
        ], 'app');
    }

    public function store(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $nome = trim((string) $this->input('nome'));
        if ($nome === '') {
            flash('error', 'Informe o nome do cliente.');
            redirect("restaurante/{$slug}/clientes");
        }

        $foto = null;
        if (!empty($_FILES['foto']['name'])) {
            $foto = (new RestauranteService())->handleUpload($_FILES['foto'], $rid . '/clientes');
        }

        (new Cliente($rid))->create([
            'foto' => $foto,
            'nome' => $nome,
            'cpf' => $this->input('cpf') ?: null,
            'nascimento' => $this->input('nascimento') ?: null,
            'telefone' => $this->input('telefone') ?: null,
            'whatsapp' => $this->input('whatsapp') ?: null,
            'email' => $this->input('email') ?: null,
            'endereco' => $this->input('endereco') ?: null,
            'cidade' => $this->input('cidade') ?: null,
            'estado' => $this->input('estado') ?: null,
            'cep' => $this->input('cep') ?: null,
            'observacoes' => $this->input('observacoes') ?: null,
            'alergias' => $this->input('alergias') ?: null,
            'preferencias' => $this->input('preferencias') ?: null,
        ]);

        flash('success', 'Cliente cadastrado.');
        redirect("restaurante/{$slug}/clientes");
    }

    public function show(string $slug, string $id): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $model = new Cliente($rid);
        $cliente = $model->find((int) $id);
        if (!$cliente) {
            flash('error', 'Cliente não encontrado.');
            redirect("restaurante/{$slug}/clientes");
        }
        $model->recalcularTotais((int) $id);
        $cliente = $model->find((int) $id);
        $pedidos = $model->historicoPedidos((int) $id);

        $this->view('tenant.clientes.show', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'cliente' => $cliente,
            'pedidos' => $pedidos,
            'pageTitle' => 'Cliente',
        ], 'app');
    }

    public function update(string $slug, string $id): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $model = new Cliente($rid);
        if (!$model->find((int) $id)) {
            flash('error', 'Cliente não encontrado.');
            redirect("restaurante/{$slug}/clientes");
        }

        $data = [
            'nome' => trim((string) $this->input('nome')),
            'cpf' => $this->input('cpf') ?: null,
            'nascimento' => $this->input('nascimento') ?: null,
            'telefone' => $this->input('telefone') ?: null,
            'whatsapp' => $this->input('whatsapp') ?: null,
            'email' => $this->input('email') ?: null,
            'endereco' => $this->input('endereco') ?: null,
            'cidade' => $this->input('cidade') ?: null,
            'estado' => $this->input('estado') ?: null,
            'cep' => $this->input('cep') ?: null,
            'observacoes' => $this->input('observacoes') ?: null,
            'alergias' => $this->input('alergias') ?: null,
            'preferencias' => $this->input('preferencias') ?: null,
        ];

        if (!empty($_FILES['foto']['name'])) {
            $foto = (new RestauranteService())->handleUpload($_FILES['foto'], $rid . '/clientes');
            if ($foto) {
                $data['foto'] = $foto;
            }
        }

        $model->update((int) $id, $data);
        flash('success', 'Cliente atualizado.');
        redirect("restaurante/{$slug}/clientes/{$id}");
    }

    public function destroy(string $slug, string $id): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        (new Cliente($rid))->delete((int) $id);
        flash('success', 'Cliente removido.');
        redirect("restaurante/{$slug}/clientes");
    }
}
