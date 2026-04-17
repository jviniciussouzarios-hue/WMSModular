<?php
/**
 * Controller :: API (JSON endpoints para AJAX)
 */
require_once __DIR__ . '/../models/Dashboard.php';
require_once __DIR__ . '/../models/Produto.php';
require_once __DIR__ . '/../models/Lote.php';
require_once __DIR__ . '/../models/Movimentacao.php';

class ApiController extends Controller {

    public function index(): void {
        $this->json(['status' => 'ok', 'version' => '1.0', 'app' => 'WMSModular']);
    }

    /** GET /api?action=dashboard_kpis */
    public function dashboard_kpis(): void {
        $this->requireAuth();
        $dash = new DashboardModel();
        $this->json([
            'valorEstoque' => $dash->getValorTotalEstoque(),
            'valorRisco'   => $dash->getValorEmRisco(),
            'ruptura'      => $dash->getTaxaRuptura(),
            'qtdItens'     => $dash->getQtdTotalItens(),
            'porCategoria' => $dash->getEstoquePorCategoria(),
        ]);
    }

    /** GET /api?action=consumo_mensal */
    public function consumo_mensal(): void {
        $this->requireAuth();
        $mov = new Movimentacao();
        $this->json($mov->getConsumoMensal(12));
    }

    /** GET /api?action=buscar_produto&q=term */
    public function buscar_produto(): void {
        $this->requireAuth();
        $q = trim($_GET['q'] ?? '');
        $model = new Produto();
        $this->json($model->buscar($q));
    }

    /** GET /api?action=lotes_produto&produto_id=X */
    public function lotes_produto(): void {
        $this->requireAuth();
        $produtoId = (int)($_GET['produto_id'] ?? 0);
        $model = new Lote();
        $this->json($model->getByProdutoFEFO($produtoId));
    }

    /** GET /api?action=gantt_data */
    public function gantt_data(): void {
        $this->requireAuth();
        $model = new Lote();
        $this->json($model->getDadosGantt());
    }
}
