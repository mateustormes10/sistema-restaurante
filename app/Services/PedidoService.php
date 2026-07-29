<?php

namespace App\Services;

use App\Core\Auth;
use App\Core\Database;
use App\Models\Comanda;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Produto;

class PedidoService
{
    public function abrirComanda(int $mesaId, ?int $clienteId = null): array
    {
        $mesaModel = new Mesa();
        $mesa = $mesaModel->find($mesaId);
        if (!$mesa) {
            throw new \RuntimeException('Mesa não encontrada.');
        }

        $comandaModel = new Comanda();
        $existente = $comandaModel->abertaNaMesa($mesaId);
        if ($existente) {
            return $existente;
        }

        $id = $comandaModel->create([
            'mesa_id' => $mesaId,
            'cliente_id' => $clienteId,
            'garcom_id' => Auth::id(),
            'codigo' => $comandaModel->proximoCodigo(),
            'status' => 'aberta',
            'aberta_em' => now(),
        ]);

        $mesaModel->update($mesaId, [
            'status' => 'ocupada',
            'garcom_id' => Auth::id(),
        ]);

        return $comandaModel->find($id);
    }

    public function criarPedido(array $data, array $itens): array
    {
        if (empty($itens)) {
            throw new \InvalidArgumentException('Pedido sem itens.');
        }

        $produtoModel = new Produto();
        $subtotal = 0;
        $itensNorm = [];

        foreach ($itens as $item) {
            $produto = $produtoModel->find((int) $item['produto_id']);
            if (!$produto || !(int) $produto['disponivel'] || (int) $produto['esgotado']) {
                throw new \RuntimeException('Produto indisponível: ' . ($produto['nome'] ?? $item['produto_id']));
            }
            $qty = (float) ($item['quantidade'] ?? 1);
            $preco = (float) $produto['preco_venda'];
            $total = $qty * $preco;
            $subtotal += $total;
            $itensNorm[] = [
                'produto_id' => (int) $produto['id'],
                'nome_produto' => $produto['nome'],
                'quantidade' => $qty,
                'preco_unitario' => $preco,
                'desconto' => 0,
                'total' => $total,
                'observacoes' => $item['observacoes'] ?? null,
                'status' => 'pendente',
            ];
        }

        $desconto = (float) ($data['desconto'] ?? 0);
        $taxaServico = (float) ($data['taxa_servico'] ?? 0);
        $taxaEntrega = (float) ($data['taxa_entrega'] ?? 0);
        $total = max(0, $subtotal - $desconto + $taxaServico + $taxaEntrega);

        $pedidoModel = new Pedido();
        $codigo = $this->proximoCodigoPedido();

        Database::beginTransaction();
        try {
            $pedidoId = $pedidoModel->create([
                'comanda_id' => $data['comanda_id'] ?? null,
                'mesa_id' => $data['mesa_id'] ?? null,
                'cliente_id' => $data['cliente_id'] ?? null,
                'garcom_id' => Auth::id(),
                'codigo' => $codigo,
                'tipo' => $data['tipo'] ?? 'salao',
                'status' => 'recebido',
                'prioridade' => (int) ($data['prioridade'] ?? 0),
                'subtotal' => $subtotal,
                'desconto' => $desconto,
                'taxa_entrega' => $taxaEntrega,
                'taxa_servico' => $taxaServico,
                'total' => $total,
                'observacoes' => $data['observacoes'] ?? null,
                'endereco_entrega' => $data['endereco_entrega'] ?? null,
            ]);

            foreach ($itensNorm as $item) {
                $item['pedido_id'] = $pedidoId;
                Database::insert('itens_pedido', $item);
            }

            if (!empty($data['comanda_id'])) {
                $this->recalcularComanda((int) $data['comanda_id']);
                Database::update('comandas', ['status' => 'em_preparo'], 'id = :id', ['id' => $data['comanda_id']]);
            }

            if (!empty($data['mesa_id'])) {
                (new Mesa())->update((int) $data['mesa_id'], ['status' => 'ocupada']);
            }

            Database::commit();
            return $pedidoModel->comItens($pedidoId);
        } catch (\Throwable $e) {
            Database::rollBack();
            throw $e;
        }
    }

    public function atualizarStatus(int $pedidoId, string $status): array
    {
        $allowed = ['recebido', 'aceito', 'preparando', 'pronto', 'saiu_entrega', 'entregue', 'cancelado'];
        if (!in_array($status, $allowed, true)) {
            throw new \InvalidArgumentException('Status inválido.');
        }

        $pedidoModel = new Pedido();
        $pedido = $pedidoModel->find($pedidoId);
        if (!$pedido) {
            throw new \RuntimeException('Pedido não encontrado.');
        }

        $extra = ['status' => $status];
        if ($status === 'preparando' && empty($pedido['iniciado_em'])) {
            $extra['iniciado_em'] = now();
        }
        if ($status === 'pronto') {
            $extra['pronto_em'] = now();
        }
        if ($status === 'entregue') {
            $extra['entregue_em'] = now();
        }

        $pedidoModel->update($pedidoId, $extra);

        $itemStatus = match ($status) {
            'preparando' => 'preparando',
            'pronto' => 'pronto',
            'entregue' => 'entregue',
            'cancelado' => 'cancelado',
            default => null,
        };
        if ($itemStatus) {
            Database::query(
                'UPDATE itens_pedido SET status = :st WHERE pedido_id = :id',
                ['st' => $itemStatus, 'id' => $pedidoId]
            );
        }

        // Notify garçom when ready
        if ($status === 'pronto' && $pedido['garcom_id']) {
            Database::insert('notificacoes', [
                'restaurante_id' => $pedido['restaurante_id'],
                'usuario_id' => $pedido['garcom_id'],
                'titulo' => 'Pedido pronto',
                'mensagem' => 'Pedido ' . $pedido['codigo'] . ' está pronto para servir.',
                'tipo' => 'kds',
                'link' => null,
            ]);
        }

        return $pedidoModel->comItens($pedidoId);
    }

    public function recalcularComanda(int $comandaId): void
    {
        $sum = Database::fetch(
            "SELECT COALESCE(SUM(total),0) AS total FROM pedidos
             WHERE comanda_id = :id AND status != 'cancelado'",
            ['id' => $comandaId]
        );
        $comanda = Database::fetch('SELECT * FROM comandas WHERE id = :id', ['id' => $comandaId]);
        $subtotal = (float) ($sum['total'] ?? 0);
        $total = $subtotal - (float) $comanda['desconto'] + (float) $comanda['taxa_servico'];
        Database::update('comandas', [
            'subtotal' => $subtotal,
            'total' => max(0, $total),
        ], 'id = :id', ['id' => $comandaId]);
    }

    public function fecharComanda(int $comandaId): array
    {
        $comandaModel = new Comanda();
        $comanda = $comandaModel->find($comandaId);
        if (!$comanda) {
            throw new \RuntimeException('Comanda não encontrada.');
        }

        $this->recalcularComanda($comandaId);
        $comandaModel->update($comandaId, [
            'status' => 'fechada',
            'fechada_em' => now(),
        ]);

        if ($comanda['mesa_id']) {
            (new Mesa())->update((int) $comanda['mesa_id'], [
                'status' => 'limpando',
                'garcom_id' => null,
            ]);
        }

        return $comandaModel->find($comandaId);
    }

    /**
     * Divide conta por número de pessoas (rateio igual).
     * @return array{pessoas:int,valor_por_pessoa:float,total:float}
     */
    public function dividirPorPessoas(int $comandaId, int $pessoas): array
    {
        if ($pessoas < 1) {
            throw new \InvalidArgumentException('Informe ao menos 1 pessoa.');
        }
        $this->recalcularComanda($comandaId);
        $comanda = (new Comanda())->find($comandaId);
        if (!$comanda) {
            throw new \RuntimeException('Comanda não encontrada.');
        }
        $total = (float) $comanda['total'];
        return [
            'pessoas' => $pessoas,
            'total' => $total,
            'valor_por_pessoa' => round($total / $pessoas, 2),
        ];
    }

    /**
     * Atribui itens a pessoas (pessoa_split) e retorna totais por pessoa.
     * @param array<int,string> $mapa item_id => pessoa
     */
    public function dividirPorItens(int $comandaId, array $mapa): array
    {
        $itens = Database::fetchAll(
            'SELECT ip.* FROM itens_pedido ip
             INNER JOIN pedidos p ON p.id = ip.pedido_id
             WHERE p.comanda_id = :cid AND p.status != \'cancelado\'',
            ['cid' => $comandaId]
        );

        $porPessoa = [];
        foreach ($itens as $item) {
            $pessoa = $mapa[(int) $item['id']] ?? ($item['pessoa_split'] ?: 'Sem nome');
            Database::update('itens_pedido', ['pessoa_split' => $pessoa], 'id = :id', ['id' => $item['id']]);
            $porPessoa[$pessoa] = ($porPessoa[$pessoa] ?? 0) + (float) $item['total'];
        }

        return [
            'totais' => $porPessoa,
            'total_geral' => array_sum($porPessoa),
        ];
    }

    /** Stub de impressão térmica por setor */
    public function imprimirSetor(int $pedidoId, string $setor = 'cozinha'): array
    {
        $pedido = (new Pedido())->comItens($pedidoId);
        if (!$pedido) {
            throw new \RuntimeException('Pedido não encontrado.');
        }
        $payload = [
            'setor' => $setor,
            'pedido' => $pedido['codigo'],
            'itens' => array_map(fn ($i) => $i['quantidade'] . 'x ' . $i['nome_produto'], $pedido['itens']),
            'impresso_em' => now(),
            'driver' => 'thermal_stub',
        ];
        Database::insert('logs', [
            'restaurante_id' => $pedido['restaurante_id'],
            'nivel' => 'info',
            'canal' => 'impressora',
            'mensagem' => "Impressão {$setor} — pedido {$pedido['codigo']}",
            'contexto' => json_encode($payload, JSON_UNESCAPED_UNICODE),
        ]);
        return $payload;
    }

    private function proximoCodigoPedido(): string
    {
        $rid = $_SESSION['restaurante']['id'] ?? 0;
        $count = Database::fetch(
            'SELECT COUNT(*) AS total FROM pedidos WHERE restaurante_id = :rid AND DATE(created_at) = CURDATE()',
            ['rid' => $rid]
        );
        $n = ((int) ($count['total'] ?? 0)) + 1;
        return 'P' . date('ymd') . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }
}
