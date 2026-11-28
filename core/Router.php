<?php 
    declare(strict_types = 1);

    class Router {
        private array $routes = [];

        public function get(string $uri, callable $handler): void {
            $this->routes['GET'][$uri] = $handler;
        }
        public function post(string $uri, callable $handler): void {
            $this->routes['POST'][$uri] = $handler;
        }
        public function dispatch(string $uri, string $method): void {
            if (isset($this->routes[$method][$uri])) {
                $handler = $this->routes[$method][$uri];
                $handler();
            } else {
                http_response_code(404);
            }
        }
    }
?>