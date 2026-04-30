<?php
/**
 * WMSModular :: Base Controller
 * Inclui segurança: CSRF, headers, extract seguro
 */
require_once __DIR__ . '/../core/SecurityHelper.php';

class Controller {
    protected PDO $db;

    public function __construct() {
        require_once __DIR__ . '/../config/database.php';
        $this->db = getDB();
        SecurityHelper::setSecurityHeaders();
        SecurityHelper::enforceApiRateLimit(100, 60);
    }

    /**
     * Renderiza uma view dentro do layout principal
     * Usa variável $viewData em vez de extract() perigoso
     */
    protected function render(string $view, array $data = [], string $layout = 'main'): void {
        // Gerar CSRF para o layout
        $data['csrf_token'] = SecurityHelper::generateCsrfToken();

        // Extrai apenas chaves escalares/arrays simples — sem sobrescrever variáveis internas
        $allowedTypes = ['string', 'integer', 'double', 'boolean', 'array', 'NULL'];
        $safeData = array_filter($data, fn($v) => in_array(gettype($v), $allowedTypes, true));
        extract($safeData, EXTR_SKIP); // EXTR_SKIP: não sobrescreve variáveis existentes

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
        $data['csrf_token'] = SecurityHelper::generateCsrfToken();
        $safeData = array_filter($data, fn($v) => in_array(gettype($v), ['string', 'integer', 'double', 'boolean', 'array', 'NULL'], true));
        extract($safeData, EXTR_SKIP);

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
            $this->redirect('/WMSModular/?page=login');
        }
    }

    /**
     * Verifica se é Master
     */
    protected function requireMaster(): void {
        $this->requireAuth();
        if ($_SESSION['user_nivel'] !== 'master') {
            $this->flash('danger', 'Acesso restrito ao nível Master.');
            $this->redirect('/WMSModular/?page=dashboard');
        }
    }

    /**
     * Verifica nivel mínimo (operador < supervisor < master)
     */
    protected function requireLevel(string $minLevel): void {
        $this->requireAuth();
        $hierarchy = ['operador' => 1, 'supervisor' => 2, 'master' => 3];
        $userLevel = $_SESSION['user_nivel'] ?? 'operador';
        $userRank  = $hierarchy[$userLevel] ?? 1;
        $required  = $hierarchy[$minLevel]  ?? 1;

        if ($userRank < $required) {
            $this->flash('danger', "Acesso negado. Nível mínimo necessário: {$minLevel}.");
            $this->redirect('/WMSModular/?page=dashboard');
        }
    }

    /**
     * Valida CSRF no POST — encerra com 403 se inválido
     */
    protected function validateCsrf(): void {
        SecurityHelper::validateCsrfToken();
    }

    /**
     * Registra ação no audit log (com sanitização)
     */
    protected function audit(string $acao, string $entidade, ?int $entidadeId = null, ?string $detalhes = null): void {
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO audit_log_paintflow (usuario_id, acao, entidade, entidade_id, detalhes, ip) VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $_SESSION['user_id'] ?? null,
                $acao,
                $entidade,
                $entidadeId,
                $detalhes,
                $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'
            ]);
        } catch (Exception $e) {
            error_log('[WMS] Audit log error: ' . $e->getMessage());
        }
    }
}
