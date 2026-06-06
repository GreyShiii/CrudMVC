<?php
class Router {
    private string $basePath;
    private $routes = [];

    public function __construct ($basePath = '') {
        $this->basePath = $basePath;
    }

    private function addRoute(string $method, string $path, callable $handler) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $this->basePath . $path,
            'handler' => $handler
        ];
    }

    private function abort ($code = 404) {
        http_response_code($code);
       require __DIR__ . "/../app/views/errors/{$code}.php";
       exit(); 
    }

    public function get(string $path, callable $handler):static {
        $this->addRoute('GET', $path, $handler);
        return $this;
    }

    public function post(string $path, callable $handler): static {
        $this->addRoute('POST', $path, $handler);
        return $this;
    }

    public function dispatch(string $method, string $uri) {
        $path = parse_url($uri, PHP_URL_PATH);

        foreach($this->routes as $route) {
            if ($route['method'] === strtoupper($method) && $route['path'] === $path) {
                call_user_func($route['handler']);
                return;
            }
        }
        $this->abort(404);
    }
}
?>