<?php
/**
 * Controller :: Lote — com CSRF, validação de datas e audit sanitizado
 */
require_once __DIR__ . '/../models/Lote.php';
require_once __DIR__ . '/../models/Produto.php';
require_once __DIR__ . '/../models/Localizacao.php';
require_once __DIR__ . '/../core/SecurityHelper.php';

class LoteController extends Controller {

    public function index(): void {
        $this->requireAuth();

        $page   = max(1, (int)($_GET['pg'] ?? 1));
        $limit  = 100;
        $offset = ($page - 1) * $limit;

        $model      = new Lote();
        $lotes      = $model->getComProdutoPaginated($limit, $offset);
        $total      = $model->countAtivos();
        $totalPages = (int) ceil($total / $limit);

        $this->render('lotes/index', [
            'lotes'      => $lotes,
            'page'       => $page,
            'totalPages' => $totalPages,
            'total'      => $total,
            'pageTitle'  => 'Lotes',
        ]);
    }

    public function create(): void {
        $this->requireAuth();
        $prodModel = new Produto();
        $locModel  = new Localizacao();
        $this->render('lotes/form', [
            'lote'         => null,
            'produtos'     => $prodModel->getAtivos(),
            'localizacoes' => $locModel->getParaSelect(),
            'pageTitle'    => 'Novo Lote',
        ]);
    }

    public function store(): void {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=lotes');
            return;
        }

        $this->validateCsrf();

        // ── Validação de datas ──────────────────────────────────
        try {
            $validade    = SecurityHelper::validateDate($_POST['validade'] ?? '', 'Data de validade');
            $dataEntrada = SecurityHelper::validateDate(
                $_POST['data_entrada'] ?: date('Y-m-d'),
                'Data de entrada'
            );
        } catch (InvalidArgumentException $e) {
            $this->flash('danger', $e->getMessage());
            $this->redirect('/WMSModular/?page=lotes&action=create');
            return;
        }

        $loteModel = new Lote();
        $qtd = (int)($_POST['qtd_atual'] ?? 0);

        $data = [
            'produto_id'   => (int)$_POST['produto_id'],
            'cod_lote'     => trim($_POST['cod_lote']),
            'validade'     => $validade,
            'valor_compra' => (float)($_POST['valor_compra'] ?? 0),
            'qtd_atual'    => $qtd,
            'fornecedor'   => trim($_POST['fornecedor'] ?? ''),
            'data_entrada' => $dataEntrada,
        ];

        if (!empty($_POST['localizacao_id'])) {
            $data['localizacao_id'] = (int)$_POST['localizacao_id'];
        }

        $loteId = $loteModel->insert($data);

        // Registra movimentação de entrada
        $stmt = $this->db->prepare(
            "INSERT INTO movimentacoes_paintflow (lote_id, tipo, quantidade, observacao, usuario_id) VALUES (?, 'E', ?, ?, ?)"
        );
        $stmt->execute([$loteId, $qtd, 'Entrada inicial do lote', $_SESSION['user_id']]);

        $this->audit('create', 'lote', $loteId, SecurityHelper::sanitizeForAudit($_POST));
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
            'lote'         => $lote,
            'produtos'     => $prodModel->getAtivos(),
            'localizacoes' => $locModel->getParaSelect(),
            'pageTitle'    => 'Editar Lote',
        ]);
    }

    public function update(): void {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=lotes');
            return;
        }

        $this->validateCsrf();

        // ── Validação de data ───────────────────────────────────
        try {
            $validade = SecurityHelper::validateDate($_POST['validade'] ?? '', 'Data de validade');
        } catch (InvalidArgumentException $e) {
            $this->flash('danger', $e->getMessage());
            $id = (int)($_POST['id'] ?? 0);
            $this->redirect("/WMSModular/?page=lotes&action=edit&id={$id}");
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $model = new Lote();

        // Whitelist de status_saldo
        $statusValidos = ['liberado', 'bloqueado', 'quarentena', 'vencido'];
        $statusSaldo   = $_POST['status_saldo'] ?? 'liberado';
        if (!in_array($statusSaldo, $statusValidos, true)) {
            $statusSaldo = 'liberado';
        }

        $data = [
            'cod_lote'      => trim($_POST['cod_lote']),
            'validade'      => $validade,
            'valor_compra'  => (float)($_POST['valor_compra'] ?? 0),
            'fornecedor'    => trim($_POST['fornecedor'] ?? ''),
            'localizacao_id'=> !empty($_POST['localizacao_id']) ? (int)$_POST['localizacao_id'] : null,
            'status_saldo'  => $statusSaldo,
            'tipo_bloqueio' => trim($_POST['tipo_bloqueio'] ?? '') ?: null,
        ];

        $model->update($id, $data);

        $this->audit('update', 'lote', $id, SecurityHelper::sanitizeForAudit($_POST));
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

    /** Gantt de perecibilidade com filtro de período */
    public function gantt(): void {
        $this->requireAuth();

        // Períodos válidos → dias
        $map = [
            'semana'    =>  7,
            'mes'       =>  30,
            'trimestre' =>  90,
            'semestre'  => 180,
            'ano'       => 365,
        ];
        $periodo  = $_GET['periodo'] ?? 'mes';
        $diasAte  = $map[$periodo] ?? 30;
        $incVenc  = isset($_GET['vencidos']) && $_GET['vencidos'] === '1';

        $model = new Lote();
        $this->render('lotes/gantt', [
            'dadosGantt'     => $model->getDadosGantt($diasAte, $incVenc),
            'periodoAtivo'   => $periodo,
            'incluirVencidos'=> $incVenc,
            'pageTitle'      => 'Gantt de Perecibilidade',
        ]);
    }
}
