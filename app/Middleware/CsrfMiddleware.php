<?php

namespace App\Middleware;

use App\Core\Csrf;

class CsrfMiddleware
{
    public function handle(array $params): void
    {
        Csrf::checkRequest();
    }
}
