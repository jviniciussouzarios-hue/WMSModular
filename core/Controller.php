<?php
/**
 * WMSModular :: Base Controller
 */
class Controller {
    protected PDO $db;

    public function __construct() {
        require_once __DIR__ . '/../config/database.php';
        $this->db = getDB();
    }

    /**
     * Renderiza uma view dentro do layout principal
     */
    protected function render(string $view, array $data = [], string $layout = 'main'): void {
        extract($data);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        
        ob_start();
        if (file_exists($viewFile)) {
            require $viewFile;
        }
        $content = ob_get_clean();

        $layoutFile = __DIR__ . '/../views/layouts/' . $layout . '.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    /**
     * Renderiza view sem layout (para login, etc)
     */
    protected function renderPartial(string $view, array $data = []): void {
        extract($data);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        }
    }

    /**
     * Retorna JSON (para endpoints AJAX)
     */
    protected function json(mixed $data, int $code = 200): void {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Redireciona
     */
    protected function redirect(string $url): void {
        header('Location: ' . $url);
        exit;
    }

    /**
     * Flash message na sessão
     */
    protected function flash(string $type, string $message): void {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /**
     * Verifica se o usuário está logado
     */
    protected function requireAuth(): void {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/WMSModular/login');
        }
    }

    /**
     * Verifica se é Master
     */
    protected function requireMaster(): void {
        $this->requireAuth();
        if ($_SESSION['user_nivel'] !== 'master') {
            $this->flash('danger', 'Acesso restrito ao nível Master.');
            $this->redirect('/WMSModular/dashboard');
        }
    }

    /**
     * Registra ação no audit log
     */
    protected function audit(string $acao, string $entidade, ?int $entidadeId = null, ?string $detalhes = null): void {
        $stmt = $this->db->prepare("INSERT INTO audit_log_paintflow (usuario_id, acao, entidade, entidade_id, detalhes, ip) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['user_id'] ?? null,
            $acao,
            $entidade,
            $entidadeId,
            $detalhes,
            $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'
        ]);
    }
}
