<?php
/**
 * Controller :: Usuario — com CSRF e whitelist de nivel
 */
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController extends Controller {

    /** Niveis de usuário permitidos no sistema */
    private const NIVEIS_PERMITIDOS = ['operador', 'supervisor', 'master'];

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
            'usuario'        => null,
            'pageTitle'      => 'Novo Usuário',
            'niveis'         => self::NIVEIS_PERMITIDOS,
        ]);
    }

    public function store(): void {
        $this->requireMaster();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=usuarios');
            return;
        }

        $this->validateCsrf();

        $model = new Usuario();
        $login = trim($_POST['login'] ?? '');

        // Whitelist de nivel — previne privilege escalation
        $nivel = $_POST['nivel'] ?? 'operador';
        if (!in_array($nivel, self::NIVEIS_PERMITIDOS, true)) {
            $this->flash('danger', 'Nível de usuário inválido.');
            $this->redirect('/WMSModular/?page=usuarios&action=create');
            return;
        }

        if ($model->findByLogin($login)) {
            $this->flash('danger', 'Login já existe no sistema.');
            $this->redirect('/WMSModular/?page=usuarios&action=create');
            return;
        }

        $id = $model->insert([
            'login'         => $login,
            'senha_hash'    => $model->hashPassword($_POST['senha']),
            'nome_completo' => trim($_POST['nome_completo']),
            'nivel'         => $nivel,
        ]);

        $this->audit('create', 'usuario', $id, "Novo usuário: {$login} | Nível: {$nivel}");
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
            'niveis'    => self::NIVEIS_PERMITIDOS,
        ]);
    }

    public function update(): void {
        $this->requireMaster();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=usuarios');
            return;
        }

        $this->validateCsrf();

        $id    = (int)($_POST['id'] ?? 0);
        $nivel = $_POST['nivel'] ?? 'operador';

        // Whitelist de nivel
        if (!in_array($nivel, self::NIVEIS_PERMITIDOS, true)) {
            $this->flash('danger', 'Nível de usuário inválido.');
            $this->redirect("/WMSModular/?page=usuarios&action=edit&id={$id}");
            return;
        }

        $model = new Usuario();
        $data = [
            'nome_completo' => trim($_POST['nome_completo']),
            'nivel'         => $nivel,
        ];

        if (!empty($_POST['senha'])) {
            $data['senha_hash'] = $model->hashPassword($_POST['senha']);
        }

        $model->update($id, $data);
        $this->audit('update', 'usuario', $id, "Nível atualizado para: {$nivel}");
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
