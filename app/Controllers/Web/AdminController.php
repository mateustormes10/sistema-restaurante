<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;

class AdminController extends Controller
{
    private function guard(): void
    {
        if (!Auth::isSuperAdmin()) {
            flash('error', 'Acesso restrito.');
            redirect('login');
        }
    }

    public function index(): void
    {
        $this->guard();

        $restaurantes = Database::fetchAll(
            'SELECT r.*, p.nome AS plano_nome,
                    (SELECT status FROM assinaturas a WHERE a.restaurante_id = r.id ORDER BY a.id DESC LIMIT 1) AS assinatura_status
             FROM restaurantes r
             LEFT JOIN planos_saas p ON p.id = r.plano_id
             ORDER BY r.created_at DESC'
        );

        $planos = Database::fetchAll('SELECT * FROM planos_saas ORDER BY preco_mensal ASC');
        $assinaturas = Database::fetchAll(
            'SELECT a.*, r.nome AS restaurante_nome, p.nome AS plano_nome
             FROM assinaturas a
             INNER JOIN restaurantes r ON r.id = a.restaurante_id
             INNER JOIN planos_saas p ON p.id = a.plano_id
             ORDER BY a.id DESC LIMIT 30'
        );
        $logs = Database::fetchAll('SELECT * FROM logs ORDER BY id DESC LIMIT 40');
        $cupons = Database::fetchAll('SELECT * FROM cupons WHERE restaurante_id IS NULL ORDER BY id DESC');

        $totais = [
            'restaurantes' => count($restaurantes),
            'ativos' => count(array_filter($restaurantes, fn ($r) => (int) $r['ativo'] === 1)),
            'planos' => count($planos),
            'assinaturas_ativas' => Database::fetch(
                "SELECT COUNT(*) AS t FROM assinaturas WHERE status IN ('trial','ativa')"
            )['t'] ?? 0,
        ];

        $this->view('admin.index', [
            'layout' => 'admin',
            'user' => Auth::user(),
            'restaurantes' => $restaurantes,
            'planos' => $planos,
            'assinaturas' => $assinaturas,
            'logs' => $logs,
            'cupons' => $cupons,
            'totais' => $totais,
            'pageTitle' => 'Painel SaaS',
        ], 'admin');
    }

    public function toggleRestaurante(string $id): void
    {
        $this->guard();
        Csrf::checkRequest();
        $r = Database::fetch('SELECT * FROM restaurantes WHERE id = :id', ['id' => $id]);
        if (!$r) {
            flash('error', 'Não encontrado.');
            redirect('admin');
        }
        Database::update('restaurantes', [
            'ativo' => (int) $r['ativo'] ? 0 : 1,
            'bloqueado' => (int) $r['ativo'] ? 1 : 0,
        ], 'id = :id', ['id' => $id]);

        Database::insert('auditoria', [
            'restaurante_id' => $id,
            'usuario_id' => Auth::id(),
            'acao' => (int) $r['ativo'] ? 'bloquear_restaurante' : 'ativar_restaurante',
            'tabela' => 'restaurantes',
            'registro_id' => (int) $id,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        flash('success', 'Status atualizado.');
        redirect('admin');
    }

    public function deleteRestaurante(string $id): void
    {
        $this->guard();
        Csrf::checkRequest();
        $r = Database::fetch('SELECT * FROM restaurantes WHERE id = :id', ['id' => $id]);
        if (!$r) {
            flash('error', 'Não encontrado.');
            redirect('admin');
        }
        // Soft delete: bloquear e marcar inativo
        Database::update('restaurantes', [
            'ativo' => 0,
            'bloqueado' => 1,
            'slug' => $r['slug'] . '-deleted-' . time(),
        ], 'id = :id', ['id' => $id]);

        Database::insert('auditoria', [
            'restaurante_id' => $id,
            'usuario_id' => Auth::id(),
            'acao' => 'excluir_restaurante_soft',
            'tabela' => 'restaurantes',
            'registro_id' => (int) $id,
            'dados_antes' => json_encode(['slug' => $r['slug']]),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        flash('success', 'Restaurante excluído (soft delete).');
        redirect('admin');
    }

    public function notifyGlobal(): void
    {
        $this->guard();
        Csrf::checkRequest();
        $titulo = trim((string) $this->input('titulo'));
        $mensagem = trim((string) $this->input('mensagem'));
        $restaurantes = Database::fetchAll('SELECT id FROM restaurantes WHERE ativo = 1');
        foreach ($restaurantes as $r) {
            Database::insert('notificacoes', [
                'restaurante_id' => $r['id'],
                'usuario_id' => null,
                'titulo' => $titulo,
                'mensagem' => $mensagem,
                'tipo' => 'global',
            ]);
        }
        flash('success', 'Notificação global enviada para ' . count($restaurantes) . ' restaurantes.');
        redirect('admin');
    }

    public function cupomStore(): void
    {
        $this->guard();
        Csrf::checkRequest();
        Database::insert('cupons', [
            'restaurante_id' => null,
            'codigo' => strtoupper(trim((string) $this->input('codigo'))),
            'tipo' => $this->input('tipo', 'percentual'),
            'valor' => (float) $this->input('valor', 0),
            'uso_maximo' => $this->input('uso_maximo') !== '' ? (int) $this->input('uso_maximo') : null,
            'valido_ate' => $this->input('valido_ate') ?: null,
            'ativo' => 1,
        ]);
        flash('success', 'Cupom SaaS criado.');
        redirect('admin');
    }

    public function planoUpdate(string $id): void
    {
        $this->guard();
        Csrf::checkRequest();
        Database::update('planos_saas', [
            'preco_mensal' => (float) $this->input('preco_mensal'),
            'preco_anual' => (float) $this->input('preco_anual'),
            'ativo' => $this->input('ativo') ? 1 : 0,
        ], 'id = :id', ['id' => $id]);
        flash('success', 'Plano atualizado.');
        redirect('admin');
    }
}
