<?php 
    declare(strict_types = 1);

    class Router {
        private array $routes = [];

        public function get(string $uri, callable $handler, ?string $middleware = null): void {
            $this->routes['GET'][$uri] = [
                'handler' => $handler,
                'middleware' => $middleware
            ];
       
        }
        public function post(string $uri, callable $handler, ?string $middleware = null): void {
            $this->routes['POST'][$uri] = [
                'handler' => $handler,
                'middleware' => $middleware
            ];
        }
        public function dispatch(string $uri, string $method): void {
            $route = $this->routes[$method][$uri] ?? null;
            
            if (isset($route)) {  
                $handler = $this->routes[$method][$uri]['handler'];
                $middleware = $this->routes[$method][$uri]['middleware'];
                if ($middleware === 'auth') {
                    $auth = new AuthMiddleware();
                    $auth->handle();
                } else if ($middleware === 'guest') {
                    $guest = new GuestMiddleware;
                    $guest->handle();
                }
                $handler();
            } else {
                http_response_code(404);
            }
        }
    }
?>