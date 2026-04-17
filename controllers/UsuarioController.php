<?php
/**
 * Controller :: Usuario
 */
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController extends Controller {

    public function index(): void {
        $this->requireMaster();
        $model = new Usuario();
        $usuarios = $model->getAtivos();
        $this->render('usuarios/index', [
            'usuarios'  => $usuarios,
            'pageTitle' => 'Usuários',
        ]);
    }

    public function create(): void {
        $this->requireMaster();
        $this->render('usuarios/form', [
            'usuario'   => null,
            'pageTitle' => 'Novo Usuário',
        ]);
    }

    public function store(): void {
        $this->requireMaster();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=usuarios');
            return;
        }

        $model = new Usuario();
        $login = trim($_POST['login'] ?? '');

        // Verifica duplicidade
        if ($model->findByLogin($login)) {
            $this->flash('danger', 'Login já existe no sistema.');
            $this->redirect('/WMSModular/?page=usuarios&action=create');
            return;
        }

        $id = $model->insert([
            'login'          => $login,
            'senha_hash'     => $model->hashPassword($_POST['senha']),
            'nome_completo'  => trim($_POST['nome_completo']),
            'nivel'          => $_POST['nivel'] ?? 'operador',
        ]);

        $this->audit('create', 'usuario', $id, "Novo usuário: {$login}");
        $this->flash('success', 'Usuário criado com sucesso!');
        $this->redirect('/WMSModular/?page=usuarios');
    }

    public function edit(): void {
        $this->requireMaster();
        $id = (int)($_GET['id'] ?? 0);
        $model = new Usuario();
        $usuario = $model->findById($id);

        if (!$usuario) {
            $this->flash('danger', 'Usuário não encontrado.');
            $this->redirect('/WMSModular/?page=usuarios');
            return;
        }

        $this->render('usuarios/form', [
            'usuario'   => $usuario,
            'pageTitle' => 'Editar Usuário',
        ]);
    }

    public function update(): void {
        $this->requireMaster();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=usuarios');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $model = new Usuario();
        $data = [
            'nome_completo' => trim($_POST['nome_completo']),
            'nivel'         => $_POST['nivel'] ?? 'operador',
        ];

        // Só atualiza senha se preenchida
        if (!empty($_POST['senha'])) {
            $data['senha_hash'] = $model->hashPassword($_POST['senha']);
        }

        $model->update($id, $data);
        $this->audit('update', 'usuario', $id);
        $this->flash('success', 'Usuário atualizado!');
        $this->redirect('/WMSModular/?page=usuarios');
    }

    public function delete(): void {
        $this->requireMaster();
        $id = (int)($_GET['id'] ?? 0);

        if ($id === (int)$_SESSION['user_id']) {
            $this->flash('danger', 'Você não pode excluir a si mesmo.');
            $this->redirect('/WMSModular/?page=usuarios');
            return;
        }

        $model = new Usuario();
        $model->softDelete($id);
        $this->audit('delete', 'usuario', $id);
        $this->flash('success', 'Usuário desativado.');
        $this->redirect('/WMSModular/?page=usuarios');
    }
}
