<?php

class Router
{
    private array $routes = [
        'login'        => ['controller' => 'AuthController',        'default' => 'login',   'auth' => false],
        'logout'       => ['controller' => 'AuthController',        'default' => 'logout',  'auth' => true],
        'dashboard'    => ['controller' => 'DashboardController',   'default' => 'index',   'auth' => true],
        'products'     => ['controller' => 'ProductController',     'default' => 'index',   'auth' => true],
        'transactions' => ['controller' => 'TransactionController', 'default' => 'index',   'auth' => true],
        'fines'        => ['controller' => 'FineController',        'default' => 'index',   'auth' => true],
        'maintenance'  => ['controller' => 'MaintenanceController', 'default' => 'index',   'auth' => true],
    ];

    public function dispatch(): void
    {
        $page = $_GET['page'] ?? (Auth::check() ? 'dashboard' : 'login');
        $action = $_GET['action'] ?? null;

        if (!isset($this->routes[$page])) {
            http_response_code(404);
            echo '<h1>404 - Halaman tidak ditemukan</h1>';
            return;
        }

        $route = $this->routes[$page];
        if ($route['auth']) {
            Auth::requireLogin();
        }

        $controllerName = $route['controller'];
        $method = $action ?: $route['default'];

        $controller = new $controllerName();
        if (!method_exists($controller, $method)) {
            http_response_code(404);
            echo '<h1>404 - Aksi tidak ditemukan</h1>';
            return;
        }

        $controller->$method();
    }
}
