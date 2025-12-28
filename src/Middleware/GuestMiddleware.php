<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Middleware;
use App\Utils\Session;
use App\Utils\Helpers;

final class GuestMiddleware extends Middleware
{
    public function handle(): void
    {
        // Si ja està loguejat, no té sentit entrar a login/register
        if (Session::get('user')) {
            Helpers::redirect('/');
        }
    }
}
