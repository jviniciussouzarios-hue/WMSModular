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

        // Filtro de data do período principal
        $hoje = date('Y-m-d');
        $de   = $_GET['de']  ?? $hoje;
        $ate  = $_GET['ate'] ?? $hoje;
        $de  = preg_match('/^\d{4}-\d{2}-\d{2}$/', $de)  ? $de  : $hoje;
        $ate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $ate) ? $ate : $hoje;
        $drillLevel = $_GET['drill_level'] ?? 'auto';

        // Filtro de alerta de vencimento
        $alertaMap = [
            'semana'    =>  7,
            'mes'       =>  30,
            'trimestre' =>  90,
            'semestre'  => 180,
            'ano'       => 365,
        ];
        $alertaPeriodo = $_GET['alerta_periodo'] ?? 'mes';
        $alertaDias    = $alertaMap[$alertaPeriodo] ?? 30;

        $dash      = new DashboardModel();
        $movModel  = new Movimentacao();
        $prodModel = new Produto();
        $loteModel = new Lote();

        $data = [
            'valorEstoque'    => $dash->getValorTotalEstoque(),
            'valorRisco'      => $dash->getValorEmRisco(),
            'ruptura'         => $dash->getTaxaRuptura(),
            'qtdItens'        => $dash->getQtdTotalItens(),
            'porCategoria'    => $dash->getEstoquePorCategoria(),
            'topProdutos'     => $dash->getTopProdutos(15),
            'alertasCount'    => $dash->getAlertasCount(),
            'alertasVenc'     => $dash->getAlertasVencimento(),
            'ultimasMov'      => $dash->getUltimasMovimentacoes(15, $de, $ate),
            'movResumo'       => $dash->getMovResumo($de, $ate),
            'consumoMensal'   => $movModel->getConsumoFiltrado($de, $ate, $drillLevel),
            'produtosRuptura' => $prodModel->getRuptura(),
            'lotesVencendo'   => $loteModel->getVencendoEmRange($alertaDias),
            'lotesVencidos'   => $loteModel->getVencidos(),
            'pageTitle'       => 'Dashboard',
            'filtro_de'       => $de,
            'filtro_ate'      => $ate,
            'alerta_periodo'  => $alertaPeriodo,
            'drill_level'     => $drillLevel,
        ];

        $this->render('dashboard/index', $data);
    }
}
