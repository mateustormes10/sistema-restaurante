<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Checkin;
use App\Models\Cliente;
use App\Models\FilaEspera;
use App\Models\Mesa;
use App\Models\Reserva;

class CheckinController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $checkins = (new Checkin($rid))->hoje();
        $fila = (new FilaEspera($rid))->ativos();
        $reservas = (new Reserva($rid))->where(
            "data_reserva = CURDATE() AND status IN ('agendada','confirmada','em_espera')",
            [],
            'hora_reserva ASC'
        );
        $mesas = (new Mesa($rid))->where("status IN ('livre','reservada') AND ativo = 1", [], 'numero ASC');
        $clientes = (new Cliente($rid))->all('nome ASC');
        $garcons = \App\Core\Database::fetchAll(
            "SELECT id, nome FROM usuarios WHERE restaurante_id = :rid AND papel IN ('garcom','administrador','gerente') AND ativo = 1",
            ['rid' => $rid]
        );

        // Previsão simples: 15 min por grupo na fila
        $previsaoBase = 15;
        foreach ($fila as $i => &$f) {
            $f['previsao_calc'] = ($i + 1) * $previsaoBase;
        }
        unset($f);

        $this->view('tenant.checkins.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'checkins' => $checkins,
            'fila' => $fila,
            'reservas' => $reservas,
            'mesas' => $mesas,
            'clientes' => $clientes,
            'garcons' => $garcons,
            'pageTitle' => 'Check-in',
        ], 'app');
    }

    public function store(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $mesaId = $this->input('mesa_id') ?: null;
        $reservaId = $this->input('reserva_id') ?: null;

        (new Checkin($rid))->create([
            'reserva_id' => $reservaId,
            'cliente_id' => $this->input('cliente_id') ?: null,
            'mesa_id' => $mesaId,
            'garcom_id' => $this->input('garcom_id') ?: Auth::id(),
            'quantidade_pessoas' => (int) $this->input('quantidade_pessoas', 2),
            'horario_chegada' => now(),
            'tempo_espera_min' => (int) $this->input('tempo_espera_min', 0),
            'status' => 'atendido',
        ]);

        if ($mesaId) {
            (new Mesa($rid))->update((int) $mesaId, [
                'status' => 'ocupada',
                'garcom_id' => $this->input('garcom_id') ?: Auth::id(),
            ]);
        }

        if ($reservaId) {
            (new Reserva($rid))->update((int) $reservaId, ['status' => 'finalizada']);
        }

        flash('success', 'Check-in confirmado.');
        redirect("restaurante/{$slug}/checkins");
    }

    public function filaStore(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $ativos = (new FilaEspera($rid))->ativos();
        $previsao = (count($ativos) + 1) * 15;

        (new FilaEspera($rid))->create([
            'nome' => trim((string) $this->input('nome')),
            'telefone' => $this->input('telefone') ?: null,
            'quantidade_pessoas' => (int) $this->input('quantidade_pessoas', 2),
            'previsao_min' => $previsao,
            'status' => 'aguardando',
        ]);

        flash('success', "Adicionado à fila. Previsão ~{$previsao} min.");
        redirect("restaurante/{$slug}/checkins");
    }

    public function filaStatus(string $slug, string $id): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $status = (string) $this->input('status');
        if (!in_array($status, ['aguardando', 'chamado', 'atendido', 'cancelado'], true)) {
            flash('error', 'Status inválido.');
            redirect("restaurante/{$slug}/checkins");
        }
        (new FilaEspera($rid))->update((int) $id, ['status' => $status]);
        flash('success', 'Fila atualizada.');
        redirect("restaurante/{$slug}/checkins");
    }
}
