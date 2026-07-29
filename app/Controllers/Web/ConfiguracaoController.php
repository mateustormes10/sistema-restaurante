<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Database;
use App\Services\RestauranteService;

class ConfiguracaoController extends Controller
{
    public function index(string $slug): void
    {
        $rid = (int) $_SESSION['restaurante']['id'];
        $configs = Database::fetchAll('SELECT * FROM configuracoes WHERE restaurante_id = :rid', ['rid' => $rid]);
        $map = [];
        foreach ($configs as $c) {
            $map[$c['chave']] = $c['valor'];
        }

        $this->view('tenant.configuracoes.index', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'configs' => $map,
            'pageTitle' => 'Configurações',
        ], 'app');
    }

    public function update(string $slug): void
    {
        Csrf::checkRequest();
        $rid = (int) $_SESSION['restaurante']['id'];

        $data = [
            'nome' => trim((string) $this->input('nome')),
            'nome_fantasia' => $this->input('nome_fantasia'),
            'telefone' => $this->input('telefone'),
            'whatsapp' => $this->input('whatsapp'),
            'tema' => $this->input('tema', 'light'),
            'cor_primaria' => $this->input('cor_primaria', '#0d9488'),
            'horario_abertura' => $this->input('horario_abertura') ?: null,
            'horario_fechamento' => $this->input('horario_fechamento') ?: null,
            'taxa_servico' => (float) $this->input('taxa_servico', 10),
        ];

        if (!empty($_FILES['logo']['name'])) {
            $logo = (new RestauranteService())->handleUpload($_FILES['logo'], $rid . '/logos');
            if ($logo) {
                $data['logo'] = $logo;
            }
        }

        Database::update('restaurantes', $data, 'id = :id', ['id' => $rid]);
        $_SESSION['restaurante'] = array_merge($_SESSION['restaurante'], $data);

        $keys = ['imprimir_cozinha', 'imprimir_bar', 'imprimir_caixa', 'raio_entrega_km'];
        foreach ($keys as $key) {
            $val = (string) $this->input($key, '0');
            $exists = Database::fetch(
                'SELECT id FROM configuracoes WHERE restaurante_id = :rid AND chave = :chave',
                ['rid' => $rid, 'chave' => $key]
            );
            if ($exists) {
                Database::update('configuracoes', ['valor' => $val], 'id = :id', ['id' => $exists['id']]);
            } else {
                Database::insert('configuracoes', [
                    'restaurante_id' => $rid,
                    'chave' => $key,
                    'valor' => $val,
                ]);
            }
        }

        flash('success', 'Configurações salvas.');
        redirect("restaurante/{$slug}/configuracoes");
    }
}
