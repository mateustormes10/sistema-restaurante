<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Models\Cliente;
use App\Models\Mesa;
use App\Models\Reserva;

class ReservaController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $data = $this->input('data', date('Y-m-d'));
        $reservas = (new Reserva($rid))->doDia($data);
        $mesas = (new Mesa($rid))->where('ativo = 1', [], 'numero ASC');
        $clientes = (new Cliente($rid))->all('nome ASC');

        $this->view('tenant.reservas.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'reservas' => $reservas,
            'mesas' => $mesas,
            'clientes' => $clientes,
            'dataFiltro' => $data,
            'pageTitle' => 'Reservas',
        ], 'app');
    }

    public function store(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $nome = trim((string) $this->input('nome_cliente'));
        if ($nome === '') {
            flash('error', 'Informe o nome do cliente.');
            redirect("restaurante/{$slug}/reservas");
        }

        $id = (new Reserva($rid))->create([
            'cliente_id' => $this->input('cliente_id') ?: null,
            'mesa_id' => $this->input('mesa_id') ?: null,
            'nome_cliente' => $nome,
            'telefone' => $this->input('telefone') ?: null,
            'quantidade_pessoas' => (int) $this->input('quantidade_pessoas', 2),
            'data_reserva' => $this->input('data_reserva', date('Y-m-d')),
            'hora_reserva' => $this->input('hora_reserva', '19:00'),
            'area' => $this->input('area') ?: null,
            'aniversario' => $this->input('aniversario') ? 1 : 0,
            'observacoes' => $this->input('observacoes') ?: null,
            'status' => 'agendada',
        ]);

        if ($this->input('mesa_id')) {
            (new Mesa($rid))->update((int) $this->input('mesa_id'), ['status' => 'reservada']);
        }

        // Stub confirmação WhatsApp/Email/SMS
        Database::insert('notificacoes', [
            'restaurante_id' => $rid,
            'usuario_id' => Auth::id(),
            'titulo' => 'Reserva criada',
            'mensagem' => "Reserva #{$id} para {$nome} — confirmação automática (WhatsApp/Email/SMS) enfileirada.",
            'tipo' => 'reserva',
        ]);

        flash('success', 'Reserva agendada. Confirmação automática registrada (stub).');
        redirect("restaurante/{$slug}/reservas?data=" . urlencode((string) $this->input('data_reserva', date('Y-m-d'))));
    }

    public function updateStatus(string $slug, string $id): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $status = (string) $this->input('status');
        $allowed = ['agendada', 'confirmada', 'em_espera', 'cancelada', 'finalizada'];
        if (!in_array($status, $allowed, true)) {
            flash('error', 'Status inválido.');
            redirect("restaurante/{$slug}/reservas");
        }

        $model = new Reserva($rid);
        $reserva = $model->find((int) $id);
        if (!$reserva) {
            flash('error', 'Reserva não encontrada.');
            redirect("restaurante/{$slug}/reservas");
        }

        $extra = ['status' => $status];
        if ($status === 'confirmada') {
            $extra['confirmacao_enviada'] = 1;
        }
        $model->update((int) $id, $extra);

        if (in_array($status, ['cancelada', 'finalizada'], true) && $reserva['mesa_id']) {
            (new Mesa($rid))->update((int) $reserva['mesa_id'], ['status' => 'livre']);
        }

        flash('success', 'Status da reserva atualizado.');
        redirect("restaurante/{$slug}/reservas?data=" . urlencode($reserva['data_reserva']));
    }
}
