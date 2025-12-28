<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    /**
     * Cada ruta pot tenir:
     * - pattern regex
     * - handler: callable o [Controller::class, 'method']
     * - paramNames: noms dels {param}
     * - middleware: array de classes Middleware
     *
     * @var array<string, array<int, array{pattern:string, handler:callable|array, paramNames:array<int,string>, middleware:array<int,string>}>>
     */
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->add('GET', $path, $handler, $middleware);
    }

    public function post(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->add('POST', $path, $handler, $middleware);
    }

    private function add(string $method, string $path, callable|array $handler, array $middleware): void
    {
        $paramNames = [];

        // Convertim /posts/{slug} a una regex i capturem els noms de paràmetre.
        $pattern = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', function ($m) use (&$paramNames) {
            $paramNames[] = $m[1];
            return '([^\/]+)'; // captura qualsevol segment (fins a /)
        }, $path);

        $pattern = '#^' . $pattern . '$#';

        $this->routes[$method][] = [
            'pattern' => $pattern,
            'handler' => $handler,
            'paramNames' => $paramNames,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        // Normalitzem basePath si estàs a /projecte (XAMPP).
        $basePath = $this->detectBasePath();
        if ($basePath !== '' && str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath)) ?: '/';
        }

        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route) {
            if (preg_match($route['pattern'], $path, $matches)) {
                array_shift($matches);

                $params = [];
                foreach ($route['paramNames'] as $i => $name) {
                    $params[$name] = $matches[$i] ?? null;
                }

                // 1) Executem middlewares abans del handler
                foreach ($route['middleware'] as $mwClass) {
                    $mw = new $mwClass();
                    $mw->handle();
                }

                // 2) Finalment executem el controlador/handler
                $this->invokeHandler($route['handler'], $params);
                return;
            }
        }

        (new \App\Controllers\ErrorController())->notFound();

    }

    private function invokeHandler(callable|array $handler, array $params): void
    {
        if (is_callable($handler)) {
            $handler($params);
            return;
        }

        [$class, $method] = $handler;

        $controller = new $class();
        // Passem params si el mètode els accepta; per simplicitat, sempre els passem.
        $controller->$method($params);
    }

    private function detectBasePath(): string
    {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $base = str_replace('\\', '/', dirname($scriptName));

        if (str_ends_with($base, '/public')) {
            $base = substr($base, 0, -strlen('/public'));
            if ($base === '') $base = '/';
        }

        return $base === '/' ? '' : $base;
    }
}
