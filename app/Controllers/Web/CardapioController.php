<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Categoria;
use App\Models\Mesa;
use App\Models\Produto;
use App\Services\PedidoService;
use App\Services\RestauranteService;

class CardapioController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $categorias = (new Categoria($rid))->ativas();
        $produtos = (new Produto($rid))->all('nome ASC');

        $this->view('tenant.cardapio.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'categorias' => $categorias,
            'produtos' => $produtos,
            'pageTitle' => 'Cardápio',
        ], 'app');
    }

    public function storeProduto(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $imagem = null;
        if (!empty($_FILES['imagem']['name'])) {
            $imagem = (new RestauranteService())->handleUpload($_FILES['imagem'], $rid . '/produtos');
        }

        (new Produto($rid))->create([
            'categoria_id' => $this->input('categoria_id') ?: null,
            'nome' => trim((string) $this->input('nome')),
            'descricao' => $this->input('descricao'),
            'preco_custo' => (float) $this->input('preco_custo', 0),
            'preco_venda' => (float) $this->input('preco_venda', 0),
            'tempo_preparo_min' => (int) $this->input('tempo_preparo_min', 15),
            'tipo' => $this->input('tipo', 'prato'),
            'imagem' => $imagem,
            'disponivel' => 1,
            'esgotado' => 0,
        ]);

        flash('success', 'Produto cadastrado.');
        redirect("restaurante/{$slug}/cardapio");
    }

    public function toggleDisponivel(string $slug, string $id): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $produto = (new Produto($rid))->find((int) $id);
        if ($produto) {
            (new Produto($rid))->update((int) $id, [
                'esgotado' => (int) $produto['esgotado'] ? 0 : 1,
            ]);
        }
        flash('success', 'Disponibilidade atualizada.');
        redirect("restaurante/{$slug}/cardapio");
    }

    /** Cardápio público via QR da mesa */
    public function publicoMesa(string $slug, string $token): void
    {
        $mesa = (new Mesa())->findByQr($token);
        if (!$mesa || $mesa['slug'] !== $slug) {
            $this->view('errors.restaurante_nao_encontrado', ['layout' => 'guest'], 'guest');
            return;
        }

        $_SESSION['restaurante'] = [
            'id' => $mesa['restaurante_id'],
            'slug' => $mesa['slug'],
            'nome' => $mesa['restaurante_nome'],
        ];

        $rid = (int) $mesa['restaurante_id'];
        $categorias = (new Categoria($rid))->ativas();
        $produtos = (new Produto($rid))->disponiveis();
        $porCat = [];
        foreach ($produtos as $p) {
            $porCat[$p['categoria_id']][] = $p;
        }

        $this->view('tenant.cardapio.publico', [
            'layout' => 'guest',
            'slug' => $slug,
            'mesa' => $mesa,
            'categorias' => $categorias,
            'porCat' => $porCat,
            'restaurante' => $_SESSION['restaurante'],
        ], 'guest');
    }

    public function pedidoPublico(string $slug, string $token): void
    {
        Csrf::checkRequest();
        $mesa = (new Mesa())->findByQr($token);
        if (!$mesa || $mesa['slug'] !== $slug) {
            json_response(['error' => 'Mesa inválida'], 404);
        }

        $_SESSION['restaurante'] = [
            'id' => $mesa['restaurante_id'],
            'slug' => $mesa['slug'],
            'nome' => $mesa['restaurante_nome'],
        ];

        $service = new PedidoService();
        $comanda = $service->abrirComanda((int) $mesa['id']);

        $itens = [];
        $produtoIds = $_POST['produto_id'] ?? [];
        $qtds = $_POST['quantidade'] ?? [];
        foreach ($produtoIds as $i => $pid) {
            if ((int) ($qtds[$i] ?? 0) > 0) {
                $itens[] = [
                    'produto_id' => (int) $pid,
                    'quantidade' => (float) $qtds[$i],
                ];
            }
        }

        try {
            $pedido = $service->criarPedido([
                'mesa_id' => $mesa['id'],
                'comanda_id' => $comanda['id'],
                'tipo' => 'salao',
                'observacoes' => $this->input('observacoes'),
            ], $itens);
            flash('success', 'Pedido enviado! Código: ' . $pedido['codigo']);
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        redirect("r/{$slug}/mesa/{$token}");
    }
}
