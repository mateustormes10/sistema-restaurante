<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Database;

/** Webhooks / integrações futuras (stubs) */
class WebhookController extends Controller
{
    public function pagamento(string $gateway): void
    {
        $allowed = ['asaas', 'mercadopago', 'stripe', 'pagseguro'];
        if (!in_array($gateway, $allowed, true)) {
            $this->json(['error' => 'Gateway não suportado'], 404);
        }

        $payload = json_decode(file_get_contents('php://input'), true) ?? [];
        Database::insert('logs', [
            'restaurante_id' => null,
            'nivel' => 'info',
            'canal' => 'webhook_' . $gateway,
            'mensagem' => 'Webhook recebido (stub)',
            'contexto' => json_encode($payload, JSON_UNESCAPED_UNICODE),
        ]);

        $this->json(['ok' => true, 'gateway' => $gateway, 'handled' => 'stub']);
    }
}
