<?php
declare(strict_types=1);
final class Router
{
    public function __construct(private array $routes, private array $controllers) {}
    public function dispatch(string $method, string $path): void
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method || $route['path'] !== $path) { continue; }
            $controller = $this->controllers[$route['controller']] ?? null;
            if ($controller !== null && is_callable([$controller, $route['action']])) {
                $controller->{$route['action']}();
                return;
            }
        }
        http_response_code(404);
        $this->controllers['ErrorController']->notFound();
    }
}
