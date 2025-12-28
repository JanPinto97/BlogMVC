<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Middleware;
use App\Utils\Session;
use App\Utils\Helpers;

final class AuthMiddleware extends Middleware
{
    public function handle(): void
    {
        // Si no hi ha user a sessió, fora
        if (!Session::get('user')) {
            Helpers::redirect('/login');
        }
    }
}
