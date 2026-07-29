<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Models\Cliente;

class MarketingController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $campanhas = Database::fetchAll(
            'SELECT * FROM campanhas WHERE restaurante_id = :rid ORDER BY created_at DESC LIMIT 50',
            ['rid' => $rid]
        );
        $clientesCount = Database::fetch(
            'SELECT COUNT(*) AS t FROM clientes WHERE restaurante_id = :rid',
            ['rid' => $rid]
        );

        $this->view('tenant.marketing.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'campanhas' => $campanhas,
            'clientes_count' => (int) ($clientesCount['t'] ?? 0),
            'pageTitle' => 'Marketing',
        ], 'app');
    }

    public function store(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];
        $canal = $this->input('canal', 'whatsapp');
        if (!in_array($canal, ['whatsapp', 'email', 'sms'], true)) {
            $canal = 'whatsapp';
        }

        $enviarAgora = (bool) $this->input('enviar_agora');
        $id = Database::insert('campanhas', [
            'restaurante_id' => $rid,
            'titulo' => trim((string) $this->input('titulo')),
            'canal' => $canal,
            'mensagem' => trim((string) $this->input('mensagem')),
            'status' => $enviarAgora ? 'enviada' : ($this->input('agendada_para') ? 'agendada' : 'rascunho'),
            'agendada_para' => $this->input('agendada_para') ?: null,
            'enviada_em' => $enviarAgora ? now() : null,
        ]);

        if ($enviarAgora) {
            $clientes = (new Cliente($rid))->all('id ASC');
            $enviados = 0;
            foreach ($clientes as $c) {
                $dest = match ($canal) {
                    'email' => $c['email'] ?? null,
                    'sms' => $c['telefone'] ?? null,
                    default => $c['whatsapp'] ?? $c['telefone'] ?? null,
                };
                if (!$dest) {
                    continue;
                }
                Database::insert('logs', [
                    'restaurante_id' => $rid,
                    'nivel' => 'info',
                    'canal' => 'marketing_' . $canal,
                    'mensagem' => "Campanha #{$id} → {$dest}",
                    'contexto' => json_encode([
                        'cliente_id' => $c['id'],
                        'titulo' => $this->input('titulo'),
                        'stub' => true,
                    ], JSON_UNESCAPED_UNICODE),
                ]);
                $enviados++;
            }
            flash('success', "Campanha enfileirada (stub {$canal}): {$enviados} destinatários.");
        } else {
            flash('success', 'Campanha salva.');
        }

        redirect("restaurante/{$slug}/marketing");
    }
}
