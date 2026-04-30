<?php
/**
 * Controller :: Produto — com CSRF e audit sanitizado
 */
require_once __DIR__ . '/../models/Produto.php';
require_once __DIR__ . '/../core/SecurityHelper.php';

class ProdutoController extends Controller {

    public function index(): void {
        $this->requireAuth();

        $page   = max(1, (int)($_GET['pg'] ?? 1));
        $limit  = 100;
        $offset = ($page - 1) * $limit;

        $model     = new Produto();
        $produtos  = $model->getEstoqueConsolidadoPaginated($limit, $offset);
        $total     = $model->countEstoqueConsolidado();
        $totalPages = (int) ceil($total / $limit);

        $this->render('produtos/index', [
            'produtos'   => $produtos,
            'page'       => $page,
            'totalPages' => $totalPages,
            'total'      => $total,
            'pageTitle'  => 'Produtos',
        ]);
    }

    public function create(): void {
        $this->requireAuth();
        $this->render('produtos/form', [
            'produto'   => null,
            'pageTitle' => 'Novo Produto',
        ]);
    }

    public function store(): void {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=produtos');
            return;
        }

        $this->validateCsrf();

        $ean = trim($_POST['ean13'] ?? '');
        if (!Produto::validarEan($ean ?: null)) {
            $this->flash('danger', 'Código EAN inválido. Use 8, 13 ou 14 dígitos numéricos.');
            $this->redirect('/WMSModular/?page=produtos&action=create');
            return;
        }

        $model = new Produto();
        $id = $model->insert([
            'ean13'               => $ean ?: null,
            'ident_export'        => trim($_POST['ident_export'] ?? '') ?: null,
            'nome'                => trim($_POST['nome']),
            'sku'                 => trim($_POST['sku'] ?? ''),
            'categoria'           => trim($_POST['categoria'] ?? ''),
            'unidade'             => trim($_POST['unidade'] ?? 'Un'),
            'unidade_2'           => trim($_POST['unidade_2'] ?? '') ?: null,
            'fator_conversao_um2' => !empty($_POST['fator_conversao_um2']) ? (float)$_POST['fator_conversao_um2'] : null,
            'estoque_min'         => (int)($_POST['estoque_min'] ?? 0),
            'valor_referencia'    => (float)($_POST['valor_referencia'] ?? 0),
        ]);

        // Audit sanitizado — sem campos sensíveis
        $this->audit('create', 'produto', $id, SecurityHelper::sanitizeForAudit($_POST));
        $this->flash('success', 'Produto cadastrado com sucesso!');
        $this->redirect('/WMSModular/?page=produtos');
    }

    public function edit(): void {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $model = new Produto();
        $produto = $model->findById($id);

        if (!$produto) {
            $this->flash('danger', 'Produto não encontrado.');
            $this->redirect('/WMSModular/?page=produtos');
            return;
        }

        $this->render('produtos/form', [
            'produto'   => $produto,
            'pageTitle' => 'Editar Produto',
        ]);
    }

    public function update(): void {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=produtos');
            return;
        }

        $this->validateCsrf();

        $id  = (int)($_POST['id'] ?? 0);
        $ean = trim($_POST['ean13'] ?? '');

        if (!Produto::validarEan($ean ?: null)) {
            $this->flash('danger', 'Código EAN inválido.');
            $this->redirect("/WMSModular/?page=produtos&action=edit&id={$id}");
            return;
        }

        $model = new Produto();
        $model->update($id, [
            'ean13'               => $ean ?: null,
            'ident_export'        => trim($_POST['ident_export'] ?? '') ?: null,
            'nome'                => trim($_POST['nome']),
            'sku'                 => trim($_POST['sku'] ?? ''),
            'categoria'           => trim($_POST['categoria'] ?? ''),
            'unidade'             => trim($_POST['unidade'] ?? 'Un'),
            'unidade_2'           => trim($_POST['unidade_2'] ?? '') ?: null,
            'fator_conversao_um2' => !empty($_POST['fator_conversao_um2']) ? (float)$_POST['fator_conversao_um2'] : null,
            'estoque_min'         => (int)($_POST['estoque_min'] ?? 0),
            'valor_referencia'    => (float)($_POST['valor_referencia'] ?? 0),
        ]);

        $this->audit('update', 'produto', $id, SecurityHelper::sanitizeForAudit($_POST));
        $this->flash('success', 'Produto atualizado com sucesso!');
        $this->redirect('/WMSModular/?page=produtos');
    }

    public function delete(): void {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $model = new Produto();
        $model->softDelete($id);
        $this->audit('delete', 'produto', $id);
        $this->flash('success', 'Produto removido.');
        $this->redirect('/WMSModular/?page=produtos');
    }

    /** AJAX: busca produto por EAN */
    public function buscarEan(): void {
        $ean = trim($_GET['ean'] ?? '');
        $model = new Produto();
        $produto = $model->findByEan($ean);
        $this->json($produto ?: ['error' => 'Produto não encontrado']);
    }
}
