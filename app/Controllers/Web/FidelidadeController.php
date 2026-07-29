<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Models\Cliente;

class FidelidadeController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $movs = Database::fetchAll(
            'SELECT f.*, c.nome AS cliente_nome FROM fidelidade f
             INNER JOIN clientes c ON c.id = f.cliente_id
             WHERE f.restaurante_id = :rid ORDER BY f.created_at DESC LIMIT 50',
            ['rid' => $rid]
        );
        $cupons = Database::fetchAll(
            'SELECT * FROM cupons WHERE restaurante_id = :rid OR restaurante_id IS NULL ORDER BY id DESC',
            ['rid' => $rid]
        );
        $clientes = (new Cliente($rid))->all('nome ASC');
        $top = Database::fetchAll(
            'SELECT id, nome, pontos_fidelidade, total_gasto FROM clientes
             WHERE restaurante_id = :rid ORDER BY pontos_fidelidade DESC LIMIT 10',
            ['rid' => $rid]
        );
        $aniversariantes = Database::fetchAll(
            'SELECT id, nome, nascimento, telefone, whatsapp FROM clientes
             WHERE restaurante_id = :rid AND nascimento IS NOT NULL
               AND MONTH(nascimento) = MONTH(CURDATE())
             ORDER BY DAY(nascimento)',
            ['rid' => $rid]
        );

        $this->view('tenant.fidelidade.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'movs' => $movs,
            'cupons' => $cupons,
            'clientes' => $clientes,
            'top' => $top,
            'aniversariantes' => $aniversariantes,
            'pageTitle' => 'Fidelidade',
        ], 'app');
    }

    public function credit(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $clienteId = (int) $this->input('cliente_id');
        $pontos = (int) $this->input('pontos', 0);
        $cashback = (float) $this->input('cashback', 0);
        $movimento = $this->input('movimento', 'credito') === 'debito' ? 'debito' : 'credito';

        $cliente = (new Cliente($rid))->find($clienteId);
        if (!$cliente) {
            flash('error', 'Cliente não encontrado.');
            redirect("restaurante/{$slug}/fidelidade");
        }

        $delta = $movimento === 'credito' ? $pontos : -$pontos;
        $novo = max(0, (int) $cliente['pontos_fidelidade'] + $delta);

        Database::insert('fidelidade', [
            'restaurante_id' => $rid,
            'cliente_id' => $clienteId,
            'pontos' => abs($pontos),
            'cashback' => $cashback,
            'movimento' => $movimento,
            'descricao' => $this->input('descricao') ?: ucfirst($movimento) . ' de pontos',
            'pedido_id' => $this->input('pedido_id') ?: null,
        ]);

        (new Cliente($rid))->update($clienteId, ['pontos_fidelidade' => $novo]);
        flash('success', 'Pontos atualizados.');
        redirect("restaurante/{$slug}/fidelidade");
    }

    public function cupomStore(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $codigo = strtoupper(trim((string) $this->input('codigo')));
        if ($codigo === '') {
            flash('error', 'Informe o código do cupom.');
            redirect("restaurante/{$slug}/fidelidade");
        }

        Database::insert('cupons', [
            'restaurante_id' => $rid,
            'codigo' => $codigo,
            'tipo' => $this->input('tipo', 'percentual'),
            'valor' => (float) $this->input('valor', 0),
            'uso_maximo' => $this->input('uso_maximo') !== '' ? (int) $this->input('uso_maximo') : null,
            'valido_de' => $this->input('valido_de') ?: null,
            'valido_ate' => $this->input('valido_ate') ?: null,
            'ativo' => 1,
        ]);

        flash('success', 'Cupom criado.');
        redirect("restaurante/{$slug}/fidelidade");
    }

    public function cupomToggle(string $slug, string $id): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $c = Database::fetch('SELECT * FROM cupons WHERE id = :id AND restaurante_id = :rid', [
            'id' => $id, 'rid' => $rid,
        ]);
        if ($c) {
            Database::update('cupons', ['ativo' => (int) $c['ativo'] ? 0 : 1], 'id = :id', ['id' => $id]);
        }
        flash('success', 'Cupom atualizado.');
        redirect("restaurante/{$slug}/fidelidade");
    }
}
