<?php

declare(strict_types=1);

namespace App\Core;

use Closure;

/**
 * Matches the address in the browser to a controller method.
 *
 *   $router->get('/books/{id}', [BookController::class, 'show']);
 *
 * The {id} part is passed to show() as $id.
 */
class Router
{
    private array $routes = [];

    public function get(string $path, array|Closure $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, array|Closure $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        // Remove the folder the site lives in, like /hall-of-books/public
        $base = rtrim((string) config('app.base_path', ''), '/');
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }
        $path = '/' . trim($path, '/');

        foreach ($this->routes[$method] ?? [] as $route => $handler) {
            // Turn /books/{id} into a pattern that can match /books/12
            $pattern = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $route) . '$#';

            if (preg_match($pattern, $path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->run($handler, $params);
                return;
            }
        }

        http_response_code(404);
        view('errors/404');
    }

    private function run(array|Closure $handler, array $params): void
    {
        if ($handler instanceof Closure) {
            $handler(...$params);
            return;
        }

        [$class, $method] = $handler;
        (new $class())->$method(...$params);
    }
}
