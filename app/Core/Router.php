<?php

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function dispatch(string $uri): void
    {
        $path = trim(parse_url($uri, PHP_URL_PATH), '/');

        
        if (str_starts_with($path, 'vite-gourmand/public')) {
            $path = trim(substr($path, strlen('vite-gourmand/public')), '/');
        }

        if (!array_key_exists($path, $this->routes)) {
            http_response_code(404);
            echo "404 - Page introuvable";
            return;
        }

        $controllerName = $this->routes[$path]['controller'];
        $action = $this->routes[$path]['action'];

        require_once dirname(__DIR__) . "/Controllers/{$controllerName}.php";

        $controller = new $controllerName();
        $controller->$action();
    }
}
