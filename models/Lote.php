<?php
/**
 * Model :: Lote (Coração FEFO)
 */
require_once __DIR__ . '/../core/Model.php';

class Lote extends Model {
    protected string $table = 'lotes_paintflow';

    /**
     * Lotes ativos de um produto, ordenados FEFO (First Expired, First Out)
     */
    public function getByProdutoFEFO(int $produtoId): array {
        return $this->query(
            "SELECT l.*, p.nome AS produto_nome, p.unidade,
                    DATEDIFF(l.validade, CURDATE()) AS dias_restantes
             FROM {$this->table} l
             INNER JOIN produtos_paintflow p ON p.id = l.produto_id
             WHERE l.produto_id = ? AND l.ativo = 1 AND l.qtd_atual > 0
             ORDER BY l.validade ASC",
            [$produtoId]
        );
    }

    /**
     * Todos os lotes com informações enriquecidas
     */
    public function getComProduto(string $where = 'l.ativo = 1', array $params = []): array {
        return $this->query(
            "SELECT l.*, p.nome AS produto_nome, p.sku, p.unidade, p.categoria,
                    DATEDIFF(l.validade, CURDATE()) AS dias_restantes,
                    (l.qtd_atual * l.valor_compra) AS valor_total_lote
             FROM {$this->table} l
             INNER JOIN produtos_paintflow p ON p.id = l.produto_id
             WHERE {$where}
             ORDER BY l.validade ASC",
            $params
        );
    }

    /**
     * Lotes vencendo nos próximos N dias
     */
    public function getVencendoEm(int $dias = 30): array {
        return $this->query(
            "SELECT l.*, p.nome AS produto_nome, p.sku, p.unidade,
                    DATEDIFF(l.validade, CURDATE()) AS dias_restantes,
                    (l.qtd_atual * l.valor_compra) AS valor_total_lote
             FROM {$this->table} l
             INNER JOIN produtos_paintflow p ON p.id = l.produto_id
             WHERE l.ativo = 1 AND l.qtd_atual > 0
               AND l.validade BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
             ORDER BY l.validade ASC",
            [$dias]
        );
    }

    /**
     * Lotes já vencidos
     */
    public function getVencidos(): array {
        return $this->query(
            "SELECT l.*, p.nome AS produto_nome, p.sku, p.unidade,
                    DATEDIFF(l.validade, CURDATE()) AS dias_restantes,
                    (l.qtd_atual * l.valor_compra) AS valor_total_lote
             FROM {$this->table} l
             INNER JOIN produtos_paintflow p ON p.id = l.produto_id
             WHERE l.ativo = 1 AND l.qtd_atual > 0 AND l.validade < CURDATE()
             ORDER BY l.validade ASC"
        );
    }

    /**
     * Executa saída FEFO: consome do lote mais próximo do vencimento
     * Retorna array de movimentações realizadas
     */
    public function saidaFEFO(int $produtoId, int $qtdTotal, int $usuarioId, string $obs = ''): array {
        $lotes = $this->getByProdutoFEFO($produtoId);
        $movimentacoes = [];
        $restante = $qtdTotal;

        foreach ($lotes as $lote) {
            if ($restante <= 0) break;

            $consumir = min($restante, $lote['qtd_atual']);
            $novoSaldo = $lote['qtd_atual'] - $consumir;

            // Atualiza saldo do lote
            $this->update($lote['id'], ['qtd_atual' => $novoSaldo]);

            // Registra movimentação
            $stmt = $this->db->prepare(
                "INSERT INTO movimentacoes_paintflow (lote_id, tipo, quantidade, observacao, usuario_id) VALUES (?, 'S', ?, ?, ?)"
            );
            $stmt->execute([$lote['id'], $consumir, $obs, $usuarioId]);

            $movimentacoes[] = [
                'lote_id'    => $lote['id'],
                'cod_lote'   => $lote['cod_lote'],
                'validade'   => $lote['validade'],
                'consumido'  => $consumir,
                'saldo'      => $novoSaldo,
            ];

            $restante -= $consumir;
        }

        return ['movimentacoes' => $movimentacoes, 'restante' => $restante];
    }

    /**
     * Dados para o Gantt de perecibilidade
     */
    public function getDadosGantt(): array {
        return $this->query(
            "SELECT l.id, l.cod_lote, l.validade, l.data_entrada, l.qtd_atual, l.valor_compra,
                    p.nome AS produto_nome, p.categoria,
                    DATEDIFF(l.validade, CURDATE()) AS dias_restantes,
                    DATEDIFF(l.validade, l.data_entrada) AS shelf_life_total,
                    (l.qtd_atual * l.valor_compra) AS valor_total_lote
             FROM {$this->table} l
             INNER JOIN produtos_paintflow p ON p.id = l.produto_id
             WHERE l.ativo = 1 AND l.qtd_atual > 0
             ORDER BY l.validade ASC
             LIMIT 100"
        );
    }
}
