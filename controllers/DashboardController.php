<?php
/**
 * Controller :: Dashboard
 */
require_once __DIR__ . '/../models/Dashboard.php';
require_once __DIR__ . '/../models/Movimentacao.php';
require_once __DIR__ . '/../models/Produto.php';
require_once __DIR__ . '/../models/Lote.php';

class DashboardController extends Controller {

    public function index(): void {
        $this->requireAuth();

        // Date filters
        $hoje = date('Y-m-d');
        $de   = $_GET['de'] ?? $hoje;
        $ate  = $_GET['ate'] ?? $hoje;

        // Sanitize dates
        $de  = preg_match('/^\d{4}-\d{2}-\d{2}$/', $de)  ? $de  : $hoje;
        $ate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $ate) ? $ate : $hoje;

        $dash = new DashboardModel();
        $movModel = new Movimentacao();
        $prodModel = new Produto();
        $loteModel = new Lote();

        $data = [
            'valorEstoque'   => $dash->getValorTotalEstoque(),
            'valorRisco'     => $dash->getValorEmRisco(),
            'ruptura'        => $dash->getTaxaRuptura(),
            'qtdItens'       => $dash->getQtdTotalItens(),
            'porCategoria'   => $dash->getEstoquePorCategoria(),
            'topProdutos'    => $dash->getTopProdutos(15),
            'alertasCount'   => $dash->getAlertasCount(),
            'ultimasMov'     => $dash->getUltimasMovimentacoes(15, $de, $ate),
            'movResumo'      => $dash->getMovResumo($de, $ate),
            'consumoMensal'  => $movModel->getConsumoMensal(12),
            'produtosRuptura'=> $prodModel->getRuptura(),
            'lotesVencendo'  => $loteModel->getVencendoEm(30),
            'lotesVencidos'  => $loteModel->getVencidos(),
            'pageTitle'      => 'Dashboard',
            'filtro_de'      => $de,
            'filtro_ate'     => $ate,
        ];

        $this->render('dashboard/index', $data);
    }
}
