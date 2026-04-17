<?php
/**
 * Controller :: Auth (Login / Logout)
 */
require_once __DIR__ . '/../models/Usuario.php';

class AuthController extends Controller {

    public function index(): void {
        $this->renderPartial('auth/login');
    }

    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=login');
            return;
        }

        $login    = trim($_POST['login'] ?? '');
        $password = $_POST['senha'] ?? '';

        if (empty($login) || empty($password)) {
            $this->flash('danger', 'Preencha todos os campos.');
            $this->redirect('/WMSModular/?page=login');
            return;
        }

        $userModel = new Usuario();
        $user = $userModel->findByLogin($login);

        if (!$user || !$userModel->verifyPassword($password, $user['senha_hash'])) {
            $this->flash('danger', 'Usuário ou senha inválidos.');
            $this->redirect('/WMSModular/?page=login');
            return;
        }

        // Sessão autenticada
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_nome']  = $user['nome_completo'];
        $_SESSION['user_login'] = $user['login'];
        $_SESSION['user_nivel'] = $user['nivel'];

        $this->audit('login', 'usuario', $user['id'], 'Login realizado com sucesso');
        $this->flash('success', 'Bem-vindo, ' . $user['nome_completo'] . '!');
        $this->redirect('/WMSModular/?page=dashboard');
    }

    public function logout(): void {
        if (isset($_SESSION['user_id'])) {
            $this->audit('logout', 'usuario', $_SESSION['user_id'], 'Logout realizado');
        }
        session_destroy();
        header('Location: /WMSModular/?page=login');
        exit;
    }
}
