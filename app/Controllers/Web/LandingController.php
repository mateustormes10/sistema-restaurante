<?php

namespace App\Controllers\Web;

use App\Core\Controller;
use App\Models\Plano;

class LandingController extends Controller
{
    public function index(): void
    {
        $planos = (new Plano())->ativos();
        $this->view('landing.index', [
            'planos' => $planos,
            'layout' => 'landing',
        ], 'landing');
    }
}
