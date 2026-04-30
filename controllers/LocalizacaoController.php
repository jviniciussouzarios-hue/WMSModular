<?php
/**
 * Controller :: Localizacao
 * CRUD de endereços de armazém
 */
require_once __DIR__ . '/../models/Localizacao.php';

class LocalizacaoController extends Controller {

    public function index(): void {
        $this->requireAuth();

        $page   = max(1, (int)($_GET['pg'] ?? 1));
        $limit  = 100;
        $offset = ($page - 1) * $limit;

        $model        = new Localizacao();
        $localizacoes = $model->getAtivasPaginated($limit, $offset);
        $total        = $model->countAtivas();
        $totalPages   = (int) ceil($total / $limit);

        $this->render('localizacoes/index', [
            'localizacoes' => $localizacoes,
            'page'         => $page,
            'totalPages'   => $totalPages,
            'total'        => $total,
            'pageTitle'    => 'Localizações',
        ]);
    }

    public function create(): void {
        $this->requireAuth();
        $this->render('localizacoes/form', [
            'localizacao' => null,
            'pageTitle'   => 'Nova Localização',
        ]);
    }

    public function store(): void {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=localizacoes');
            return;
        }

        $model = new Localizacao();
        $id = $model->insert([
            'filial'     => trim($_POST['filial']),
            'armazem'    => trim($_POST['armazem']),
            'tipo'       => $_POST['tipo'] ?? 'chao',
            'rua'        => trim($_POST['rua'] ?? ''),
            'prateleira' => trim($_POST['prateleira'] ?? ''),
            'posicao'    => trim($_POST['posicao'] ?? ''),
            'capacidade' => !empty($_POST['capacidade']) ? (int)$_POST['capacidade'] : null,
        ]);

        $this->audit('create', 'localizacao', $id, json_encode($_POST));
        $this->flash('success', 'Localização cadastrada com sucesso!');
        $this->redirect('/WMSModular/?page=localizacoes');
    }

    public function edit(): void {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $model = new Localizacao();
        $localizacao = $model->findById($id);

        if (!$localizacao) {
            $this->flash('danger', 'Localização não encontrada.');
            $this->redirect('/WMSModular/?page=localizacoes');
            return;
        }

        $this->render('localizacoes/form', [
            'localizacao' => $localizacao,
            'pageTitle'   => 'Editar Localização',
        ]);
    }

    public function update(): void {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=localizacoes');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $model = new Localizacao();
        $model->update($id, [
            'filial'     => trim($_POST['filial']),
            'armazem'    => trim($_POST['armazem']),
            'tipo'       => $_POST['tipo'] ?? 'chao',
            'rua'        => trim($_POST['rua'] ?? ''),
            'prateleira' => trim($_POST['prateleira'] ?? ''),
            'posicao'    => trim($_POST['posicao'] ?? ''),
            'capacidade' => !empty($_POST['capacidade']) ? (int)$_POST['capacidade'] : null,
        ]);

        $this->audit('update', 'localizacao', $id, json_encode($_POST));
        $this->flash('success', 'Localização atualizada!');
        $this->redirect('/WMSModular/?page=localizacoes');
    }

    public function delete(): void {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $model = new Localizacao();
        $model->softDelete($id);
        $this->audit('delete', 'localizacao', $id);
        $this->flash('success', 'Localização removida.');
        $this->redirect('/WMSModular/?page=localizacoes');
    }
}
