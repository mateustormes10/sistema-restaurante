<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Models\Produto;

class EstoqueController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $produtos = Database::fetchAll(
            'SELECT * FROM produtos WHERE restaurante_id = :rid ORDER BY nome ASC',
            ['rid' => $rid]
        );
        $lotes = Database::fetchAll(
            'SELECT e.*, p.nome AS produto_nome FROM estoque e
             LEFT JOIN produtos p ON p.id = e.produto_id
             WHERE e.restaurante_id = :rid ORDER BY e.validade ASC LIMIT 50',
            ['rid' => $rid]
        );
        $movs = Database::fetchAll(
            'SELECT m.*, p.nome AS produto_nome, u.nome AS usuario_nome
             FROM movimentacoes_estoque m
             LEFT JOIN produtos p ON p.id = m.produto_id
             LEFT JOIN usuarios u ON u.id = m.usuario_id
             WHERE m.restaurante_id = :rid ORDER BY m.created_at DESC LIMIT 30',
            ['rid' => $rid]
        );
        $alertas = array_filter($produtos, fn ($p) => (float) $p['estoque_atual'] <= (float) $p['estoque_minimo'] || (int) $p['esgotado']);
        $vencendo = array_filter($lotes, fn ($l) => $l['validade'] && $l['validade'] <= date('Y-m-d', strtotime('+7 days')));

        $fichas = Database::fetchAll(
            'SELECT ft.*, p.nome AS produto_nome FROM fichas_tecnicas ft
             INNER JOIN produtos p ON p.id = ft.produto_id
             WHERE ft.restaurante_id = :rid',
            ['rid' => $rid]
        );

        $this->view('tenant.estoque.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'produtos' => $produtos,
            'lotes' => $lotes,
            'movs' => $movs,
            'alertas' => $alertas,
            'vencendo' => $vencendo,
            'fichas' => $fichas,
            'pageTitle' => 'Estoque',
        ], 'app');
    }

    public function movimentar(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $produtoId = (int) $this->input('produto_id');
        $tipo = (string) $this->input('tipo', 'entrada');
        $qty = (float) $this->input('quantidade', 0);
        if ($qty <= 0 || !$produtoId) {
            flash('error', 'Informe produto e quantidade.');
            redirect("restaurante/{$slug}/estoque");
        }

        $produto = (new Produto($rid))->find($produtoId);
        if (!$produto) {
            flash('error', 'Produto não encontrado.');
            redirect("restaurante/{$slug}/estoque");
        }

        $atual = (float) $produto['estoque_atual'];
        $novo = match ($tipo) {
            'saida', 'baixa_pedido' => $atual - $qty,
            'ajuste' => $qty,
            default => $atual + $qty,
        };

        Database::beginTransaction();
        try {
            Database::insert('movimentacoes_estoque', [
                'restaurante_id' => $rid,
                'produto_id' => $produtoId,
                'tipo' => in_array($tipo, ['entrada', 'saida', 'ajuste', 'baixa_pedido', 'inventario'], true) ? $tipo : 'entrada',
                'quantidade' => $qty,
                'custo_unitario' => (float) $produto['preco_custo'],
                'observacoes' => $this->input('observacoes'),
                'usuario_id' => Auth::id(),
            ]);

            if ($tipo === 'entrada' && $this->input('lote')) {
                Database::insert('estoque', [
                    'restaurante_id' => $rid,
                    'produto_id' => $produtoId,
                    'lote' => $this->input('lote'),
                    'quantidade' => $qty,
                    'validade' => $this->input('validade') ?: null,
                ]);
            }

            (new Produto($rid))->update($produtoId, [
                'estoque_atual' => max(0, $novo),
                'esgotado' => $novo <= 0 ? 1 : 0,
            ]);

            Database::commit();
            flash('success', 'Movimentação registrada.');
        } catch (\Throwable $e) {
            Database::rollBack();
            flash('error', $e->getMessage());
        }
        redirect("restaurante/{$slug}/estoque");
    }

    public function fichaStore(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $produtoId = (int) $this->input('produto_id');
        $custo = (float) $this->input('custo_total', 0);
        $produto = (new Produto($rid))->find($produtoId);
        if (!$produto) {
            flash('error', 'Produto inválido.');
            redirect("restaurante/{$slug}/estoque");
        }
        $lucro = (float) $produto['preco_venda'] - $custo;

        $exists = Database::fetch('SELECT id FROM fichas_tecnicas WHERE produto_id = :p', ['p' => $produtoId]);
        if ($exists) {
            Database::update('fichas_tecnicas', [
                'modo_preparo' => $this->input('modo_preparo'),
                'tempo_preparo_min' => (int) $this->input('tempo_preparo_min', 15),
                'rendimento' => $this->input('rendimento'),
                'custo_total' => $custo,
                'lucro' => $lucro,
            ], 'id = :id', ['id' => $exists['id']]);
        } else {
            Database::insert('fichas_tecnicas', [
                'restaurante_id' => $rid,
                'produto_id' => $produtoId,
                'modo_preparo' => $this->input('modo_preparo'),
                'tempo_preparo_min' => (int) $this->input('tempo_preparo_min', 15),
                'rendimento' => $this->input('rendimento'),
                'custo_total' => $custo,
                'lucro' => $lucro,
            ]);
        }
        flash('success', 'Ficha técnica salva.');
        redirect("restaurante/{$slug}/estoque");
    }
}
