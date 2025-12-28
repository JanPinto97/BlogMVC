<?php
declare(strict_types=1);

namespace App\Core;

final class App
{
    public function run(): void
    {
        $router = new Router();

        $routes = require dirname(__DIR__, 2) . '/config/routes.php';
        $routes($router);

        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';

        $router->dispatch($method, $uri);
    }
}
