<?php
namespace Src;

class Router {
    private $routes = [];

    public function add($method, $path, $callback) {
        $this->routes[] = compact('method', 'path', 'callback');
    }

    public function run() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = strtok($_SERVER['REQUEST_URI'], '?');

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod && preg_match("#^{$route['path']}$#", $requestUri, $matches)) {
                return call_user_func($route['callback'], $matches);
            }
        }

        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Not Found']);
    }
}