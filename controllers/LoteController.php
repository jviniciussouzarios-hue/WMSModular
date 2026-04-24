<?php
/**
 * Controller :: Lote
 */
require_once __DIR__ . '/../models/Lote.php';
require_once __DIR__ . '/../models/Produto.php';
require_once __DIR__ . '/../models/Localizacao.php';

class LoteController extends Controller {

    public function index(): void {
        $this->requireAuth();
        $model = new Lote();
        $lotes = $model->getComProduto();
        $this->render('lotes/index', [
            'lotes'     => $lotes,
            'pageTitle' => 'Lotes',
        ]);
    }

    public function create(): void {
        $this->requireAuth();
        $prodModel = new Produto();
        $locModel  = new Localizacao();
        $this->render('lotes/form', [
            'lote'          => null,
            'produtos'      => $prodModel->getAtivos(),
            'localizacoes'  => $locModel->getParaSelect(),
            'pageTitle'     => 'Novo Lote',
        ]);
    }

    public function store(): void {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=lotes');
            return;
        }

        $loteModel = new Lote();
        $qtd = (int)($_POST['qtd_atual'] ?? 0);

        $data = [
            'produto_id'     => (int)$_POST['produto_id'],
            'cod_lote'       => trim($_POST['cod_lote']),
            'validade'       => $_POST['validade'],
            'valor_compra'   => (float)($_POST['valor_compra'] ?? 0),
            'qtd_atual'      => $qtd,
            'fornecedor'     => trim($_POST['fornecedor'] ?? ''),
            'data_entrada'   => $_POST['data_entrada'] ?? date('Y-m-d'),
        ];

        // Localização (opcional)
        if (!empty($_POST['localizacao_id'])) {
            $data['localizacao_id'] = (int)$_POST['localizacao_id'];
        }

        $loteId = $loteModel->insert($data);

        // Registra movimentação de entrada
        $stmt = $this->db->prepare(
            "INSERT INTO movimentacoes_paintflow (lote_id, tipo, quantidade, observacao, usuario_id) VALUES (?, 'E', ?, ?, ?)"
        );
        $stmt->execute([$loteId, $qtd, 'Entrada inicial do lote', $_SESSION['user_id']]);

        $this->audit('create', 'lote', $loteId, json_encode($_POST));
        $this->flash('success', 'Lote cadastrado com entrada registrada!');
        $this->redirect('/WMSModular/?page=lotes');
    }

    public function edit(): void {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $model = new Lote();
        $lote = $model->findById($id);

        if (!$lote) {
            $this->flash('danger', 'Lote não encontrado.');
            $this->redirect('/WMSModular/?page=lotes');
            return;
        }

        $prodModel = new Produto();
        $locModel  = new Localizacao();
        $this->render('lotes/form', [
            'lote'          => $lote,
            'produtos'      => $prodModel->getAtivos(),
            'localizacoes'  => $locModel->getParaSelect(),
            'pageTitle'     => 'Editar Lote',
        ]);
    }

    public function update(): void {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=lotes');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $model = new Lote();

        $data = [
            'cod_lote'       => trim($_POST['cod_lote']),
            'validade'       => $_POST['validade'],
            'valor_compra'   => (float)($_POST['valor_compra'] ?? 0),
            'fornecedor'     => trim($_POST['fornecedor'] ?? ''),
            'localizacao_id' => !empty($_POST['localizacao_id']) ? (int)$_POST['localizacao_id'] : null,
            'status_saldo'   => $_POST['status_saldo'] ?? 'liberado',
            'tipo_bloqueio'  => trim($_POST['tipo_bloqueio'] ?? '') ?: null,
        ];

        $model->update($id, $data);

        $this->audit('update', 'lote', $id, json_encode($_POST));
        $this->flash('success', 'Lote atualizado!');
        $this->redirect('/WMSModular/?page=lotes');
    }

    public function delete(): void {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $model = new Lote();
        $model->softDelete($id);
        $this->audit('delete', 'lote', $id);
        $this->flash('success', 'Lote removido.');
        $this->redirect('/WMSModular/?page=lotes');
    }

    /** Gantt de perecibilidade */
    public function gantt(): void {
        $this->requireAuth();
        $model = new Lote();
        $this->render('lotes/gantt', [
            'dadosGantt' => $model->getDadosGantt(),
            'pageTitle'  => 'Gantt de Perecibilidade',
        ]);
    }
}
