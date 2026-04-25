<?php

class Router {
    private $routes = [];

    // Rutas que NO requieren sesión
    private $publicRoutes = ['login', 'login_post'];

    public function add(string $route, callable $handler): void {
        $this->routes[$route] = $handler;
    }

    public function dispatch(string $defaultRoute): void {
        $requestRoute = $_GET['action'] ?? $defaultRoute;
        $requestRoute = trim($requestRoute, '/');
        if ($requestRoute === '') $requestRoute = $defaultRoute;

        // Si la ruta no es pública y no hay sesión → redirigir al login
        if (!in_array($requestRoute, $this->publicRoutes) && empty($_SESSION['usuario'])) {
            header("Location: index.php?action=login&error=sin_sesion");
            exit();
        }

        if (isset($this->routes[$requestRoute])) {
            call_user_func($this->routes[$requestRoute]);
            return;
        }

        http_response_code(404);
        echo "<h1>404 Not Found</h1>";
        echo "<p>No se encontró la ruta: <strong>$requestRoute</strong></p>";
    }
}
?>
