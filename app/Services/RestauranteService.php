<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Restaurante;
use App\Models\Plano;

class RestauranteService
{
    public function cadastrar(array $data): array
    {
        $restModel = new Restaurante();
        $baseSlug = slugify($data['nome_fantasia'] ?: $data['nome']);
        $slug = $baseSlug;
        $i = 1;
        while ($restModel->slugExists($slug)) {
            $slug = $baseSlug . '-' . $i++;
        }

        $planoId = (int) ($data['plano_id'] ?? 1);
        $plano = (new Plano())->find($planoId);
        if (!$plano) {
            $planoId = 1;
        }

        Database::beginTransaction();
        try {
            $restauranteId = $restModel->create([
                'plano_id' => $planoId,
                'nome' => $data['nome'],
                'nome_fantasia' => $data['nome_fantasia'] ?? $data['nome'],
                'razao_social' => $data['razao_social'] ?? null,
                'slug' => $slug,
                'cpf_cnpj' => $data['cpf_cnpj'] ?? null,
                'telefone' => $data['telefone'] ?? null,
                'whatsapp' => $data['whatsapp'] ?? null,
                'email' => $data['email'],
                'cep' => $data['cep'] ?? null,
                'cidade' => $data['cidade'] ?? null,
                'estado' => $data['estado'] ?? null,
                'endereco' => $data['endereco'] ?? null,
                'numero' => $data['numero'] ?? null,
                'complemento' => $data['complemento'] ?? null,
                'logo' => $data['logo'] ?? null,
                'foto_fachada' => $data['foto_fachada'] ?? null,
                'ativo' => 1,
            ]);

            Database::insert('assinaturas', [
                'restaurante_id' => $restauranteId,
                'plano_id' => $planoId,
                'status' => 'trial',
                'inicia_em' => date('Y-m-d'),
                'termina_em' => date('Y-m-d', strtotime('+30 days')),
                'valor' => 0,
                'ciclo' => 'mensal',
            ]);

            $userId = Database::insert('usuarios', [
                'restaurante_id' => $restauranteId,
                'nome' => $data['nome'],
                'email' => $data['email'],
                'senha' => password_hash($data['senha'], PASSWORD_BCRYPT),
                'telefone' => $data['telefone'] ?? null,
                'papel' => 'administrador',
                'ativo' => 1,
            ]);

            $cardapioId = Database::insert('cardapios', [
                'restaurante_id' => $restauranteId,
                'nome' => 'Cardápio Principal',
                'ativo' => 1,
            ]);

            $cats = ['Entradas', 'Pratos', 'Massas', 'Carnes', 'Peixes', 'Lanches', 'Bebidas', 'Sobremesas', 'Combos'];
            foreach ($cats as $ordem => $nome) {
                Database::insert('categorias', [
                    'restaurante_id' => $restauranteId,
                    'cardapio_id' => $cardapioId,
                    'nome' => $nome,
                    'slug' => slugify($nome),
                    'ordem' => $ordem + 1,
                    'ativo' => 1,
                ]);
            }

            Database::insert('configuracoes', [
                'restaurante_id' => $restauranteId,
                'chave' => 'setup_completo',
                'valor' => '0',
            ]);

            Database::commit();

            return [
                'restaurante_id' => $restauranteId,
                'usuario_id' => $userId,
                'slug' => $slug,
            ];
        } catch (\Throwable $e) {
            Database::rollBack();
            throw $e;
        }
    }

    public function handleUpload(array $file, string $subdir): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $allowed, true)) {
            return null;
        }
        $ext = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'gif',
        };
        $dir = BASE_PATH . '/public/uploads/' . $subdir;
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = bin2hex(random_bytes(8)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
            return null;
        }
        return 'uploads/' . $subdir . '/' . $name;
    }
}
