<?php
/**
 * Controller :: Auth (Login / Logout) — com CSRF e Rate Limiting
 */
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../core/SecurityHelper.php';

class AuthController extends Controller {

    public function index(): void {
        $this->renderPartial('auth/login');
    }

    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=login');
            return;
        }

        // ── Validar CSRF ──────────────────────────────────────────
        $this->validateCsrf();

        // ── Rate limiting por IP ──────────────────────────────────
        $rateLimitKey = 'login_' . ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');

        if (SecurityHelper::isRateLimited($rateLimitKey)) {
            $remaining = SecurityHelper::getRateLimitSecondsRemaining($rateLimitKey);
            $minutes   = ceil($remaining / 60);
            $this->flash('danger', "Muitas tentativas. Tente novamente em {$minutes} minuto(s).");
            $this->redirect('/WMSModular/?page=login');
            return;
        }

        // ── Validação básica ──────────────────────────────────────
        $login    = trim($_POST['login'] ?? '');
        $password = $_POST['senha'] ?? '';

        if (empty($login) || empty($password)) {
            $this->flash('danger', 'Preencha todos os campos.');
            $this->redirect('/WMSModular/?page=login');
            return;
        }

        // ── Autenticação ──────────────────────────────────────────
        $userModel = new Usuario();
        $user = $userModel->findByLogin($login);

        if (!$user || !$userModel->verifyPassword($password, $user['senha_hash'])) {
            SecurityHelper::recordFailedAttempt($rateLimitKey);
            $this->flash('danger', 'Usuário ou senha inválidos.');
            $this->redirect('/WMSModular/?page=login');
            return;
        }

        // ── Login bem-sucedido ────────────────────────────────────
        SecurityHelper::clearRateLimit($rateLimitKey);
        session_regenerate_id(true); // previne session fixation

        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_nome']  = $user['nome_completo'];
        $_SESSION['user_login'] = $user['login'];
        $_SESSION['user_nivel'] = $user['nivel'];

        // Regenerar CSRF após login
        unset($_SESSION['csrf_token']);
        SecurityHelper::generateCsrfToken();

        $this->audit('login', 'usuario', $user['id'], 'Login realizado com sucesso');
        $this->flash('success', 'Bem-vindo, ' . $user['nome_completo'] . '!');
        $this->redirect('/WMSModular/?page=home');
    }

    public function logout(): void {
        if (isset($_SESSION['user_id'])) {
            $this->audit('logout', 'usuario', $_SESSION['user_id'], 'Logout realizado');
        }
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        header('Location: /WMSModular/?page=login');
        exit;
    }
}
