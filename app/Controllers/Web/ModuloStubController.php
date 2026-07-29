<?php

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;

/** Stubs Fase 4 — módulos ainda não implementados */
class ModuloStubController extends Controller
{
    public function show(string $slug): void
    {
        $path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '', '/');
        $parts = explode('/', $path);
        $modulo = end($parts) ?: '';

        $titulos = [
            'fidelidade' => 'Fidelidade',
            'avaliacoes' => 'Avaliações',
            'marketing' => 'Marketing',
            'relatorios' => 'Relatórios',
        ];

        $this->view('tenant.stub', [
            'layout' => 'app',
            'slug' => $slug,
            'restaurante' => $_SESSION['restaurante'],
            'user' => Auth::user(),
            'pageTitle' => $titulos[$modulo] ?? ucfirst($modulo),
            'modulo' => $modulo,
            'fase' => 4,
        ], 'app');
    }
}
