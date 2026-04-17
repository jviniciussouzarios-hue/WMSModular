<?php
/**
 * Controller :: Movimentacao
 */
require_once __DIR__ . '/../models/Movimentacao.php';
require_once __DIR__ . '/../models/Lote.php';
require_once __DIR__ . '/../models/Produto.php';

class MovimentacaoController extends Controller {

    public function index(): void {
        $this->requireAuth();
        $model = new Movimentacao();
        $movimentacoes = $model->getComDetalhes(100);
        $this->render('movimentacoes/index', [
            'movimentacoes' => $movimentacoes,
            'pageTitle'     => 'Movimentações',
        ]);
    }

    /** Tela de saída FEFO */
    public function saida(): void {
        $this->requireAuth();
        $prodModel = new Produto();
        $this->render('movimentacoes/saida', [
            'produtos'  => $prodModel->getAtivos(),
            'pageTitle' => 'Saída FEFO',
        ]);
    }

    /** Processa saída FEFO */
    public function processar_saida(): void {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=movimentacoes');
            return;
        }

        $produtoId = (int)($_POST['produto_id'] ?? 0);
        $qtd       = (int)($_POST['quantidade'] ?? 0);
        $obs       = trim($_POST['observacao'] ?? '');

        if ($produtoId <= 0 || $qtd <= 0) {
            $this->flash('danger', 'Produto e quantidade são obrigatórios.');
            $this->redirect('/WMSModular/?page=movimentacoes&action=saida');
            return;
        }

        $loteModel = new Lote();
        $resultado = $loteModel->saidaFEFO($produtoId, $qtd, $_SESSION['user_id'], $obs);

        if ($resultado['restante'] > 0) {
            $this->flash('warning', "Saída parcial: faltam {$resultado['restante']} unidades no estoque.");
        } else {
            $this->flash('success', 'Saída FEFO realizada com sucesso! ' . count($resultado['movimentacoes']) . ' lote(s) consumido(s).');
        }

        $this->audit('saida_fefo', 'movimentacao', $produtoId, json_encode($resultado));
        $this->redirect('/WMSModular/?page=movimentacoes');
    }

    /** Tela de entrada manual (acrescentar em lote existente) */
    public function entrada(): void {
        $this->requireAuth();
        $loteModel = new Lote();
        $lotes = $loteModel->getComProduto();
        $this->render('movimentacoes/entrada', [
            'lotes'     => $lotes,
            'pageTitle' => 'Entrada Manual',
        ]);
    }

    /** Processa entrada manual */
    public function processar_entrada(): void {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/WMSModular/?page=movimentacoes');
            return;
        }

        $loteId = (int)($_POST['lote_id'] ?? 0);
        $qtd    = (int)($_POST['quantidade'] ?? 0);
        $obs    = trim($_POST['observacao'] ?? '');

        $loteModel = new Lote();
        $lote = $loteModel->findById($loteId);

        if (!$lote || $qtd <= 0) {
            $this->flash('danger', 'Lote e quantidade são obrigatórios.');
            $this->redirect('/WMSModular/?page=movimentacoes&action=entrada');
            return;
        }

        // Incrementa saldo
        $loteModel->update($loteId, ['qtd_atual' => $lote['qtd_atual'] + $qtd]);

        // Registra movimentação
        $movModel = new Movimentacao();
        $movModel->insert([
            'lote_id'    => $loteId,
            'tipo'       => 'E',
            'quantidade' => $qtd,
            'observacao' => $obs,
            'usuario_id' => $_SESSION['user_id'],
        ]);

        $this->audit('entrada', 'movimentacao', $loteId, "Qtd: {$qtd}");
        $this->flash('success', "Entrada de {$qtd} unidades registrada!");
        $this->redirect('/WMSModular/?page=movimentacoes');
    }
}
