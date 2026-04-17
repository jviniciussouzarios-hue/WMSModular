<?php
/**
 * WMSModular :: Router
 * Roteador simples baseado em ?page=xxx&action=yyy
 */
class Router {
    private array $routes = [];

    public function register(string $page, string $controllerClass): void {
        $this->routes[$page] = $controllerClass;
    }

    public function dispatch(): void {
        session_start();

        $page   = $_GET['page']   ?? 'dashboard';
        $action = $_GET['action'] ?? 'index';
        $action = preg_replace('/[^a-zA-Z0-9_]/', '', $action); // sanitize

        // Páginas públicas (sem auth)
        $publicPages = ['login', 'auth'];

        // Se não logado e não é página pública → login
        if (!isset($_SESSION['user_id']) && !in_array($page, $publicPages)) {
            header('Location: /WMSModular/?page=login');
            exit;
        }

        // Se logado e tentou acessar login → dashboard
        if (isset($_SESSION['user_id']) && $page === 'login') {
            header('Location: /WMSModular/?page=dashboard');
            exit;
        }

        if (isset($this->routes[$page])) {
            $controllerClass = $this->routes[$page];
            $controllerFile  = __DIR__ . '/../controllers/' . $controllerClass . '.php';

            if (file_exists($controllerFile)) {
                require_once __DIR__ . '/Controller.php';
                require_once __DIR__ . '/Model.php';
                require_once $controllerFile;

                $controller = new $controllerClass();
                if (method_exists($controller, $action)) {
                    $controller->$action();
                } else {
                    $controller->index();
                }
                return;
            }
        }

        // 404 fallback
        http_response_code(404);
        echo '<h1>Página não encontrada</h1>';
    }
}
