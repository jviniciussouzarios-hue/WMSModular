<?php
/**
 * Model :: Dashboard (queries agregadas para KPIs)
 */
require_once __DIR__ . '/../core/Model.php';

class DashboardModel extends Model {
    protected string $table = 'produtos_paintflow';

    /** Valor total do estoque (soma de qtd * valor_compra de todos os lotes ativos) */
    public function getValorTotalEstoque(): float {
        return (float) $this->scalar(
            "SELECT IFNULL(SUM(qtd_atual * valor_compra), 0) FROM lotes_paintflow WHERE ativo = 1 AND qtd_atual > 0"
        );
    }

    /** Valor em risco: lotes vencendo em menos de 30 dias (exclui validade sentinela 2099) */
    public function getValorEmRisco(): float {
        return (float) $this->scalar(
            "SELECT IFNULL(SUM(qtd_atual * valor_compra), 0) FROM lotes_paintflow 
             WHERE ativo = 1 AND qtd_atual > 0
               AND validade < '2090-01-01'
               AND validade BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)"
        );
    }

    /** Taxa de ruptura: % de produtos com estoque <= estoque_min */
    public function getTaxaRuptura(): array {
        $total = (int) $this->scalar("SELECT COUNT(*) FROM produtos_paintflow WHERE ativo = 1");
        $emRuptura = (int) $this->scalar(
            "SELECT COUNT(*) FROM (
                SELECT p.id, p.estoque_min, IFNULL(SUM(l.qtd_atual), 0) AS est_atual
                FROM produtos_paintflow p
                LEFT JOIN lotes_paintflow l ON l.produto_id = p.id AND l.ativo = 1 AND l.qtd_atual > 0
                WHERE p.ativo = 1
                GROUP BY p.id, p.estoque_min
                HAVING est_atual <= p.estoque_min
            ) sub"
        );
        $pct = $total > 0 ? round(($emRuptura / $total) * 100, 2) : 0;
        return ['total' => $total, 'ruptura' => $emRuptura, 'pct' => $pct];
    }

    /** Quantidade total de itens em estoque */
    public function getQtdTotalItens(): int {
        return (int) $this->scalar(
            "SELECT IFNULL(SUM(qtd_atual), 0) FROM lotes_paintflow WHERE ativo = 1"
        );
    }

    /** Produtos com estoque agrupados por categoria */
    public function getEstoquePorCategoria(): array {
        return $this->query(
            "SELECT p.categoria, 
                    IFNULL(SUM(l.qtd_atual * l.valor_compra), 0) AS valor,
                    IFNULL(SUM(l.qtd_atual), 0) AS qtd
             FROM produtos_paintflow p
             LEFT JOIN lotes_paintflow l ON l.produto_id = p.id AND l.ativo = 1 AND l.qtd_atual > 0
             WHERE p.ativo = 1 AND p.categoria IS NOT NULL
             GROUP BY p.categoria
             ORDER BY valor DESC"
        );
    }

    /** Top produtos por valor de estoque */
    public function getTopProdutos(int $limit = 15): array {
        return $this->query(
            "SELECT p.id, p.nome, p.sku, p.categoria, p.unidade, p.estoque_min,
                    IFNULL(SUM(l.qtd_atual), 0) AS estoque_atual,
                    IFNULL(SUM(l.qtd_atual * l.valor_compra), 0) AS valor_estoque,
                    MIN(CASE WHEN l.validade < '2090-01-01' THEN l.validade ELSE NULL END) AS proxima_validade
             FROM produtos_paintflow p
             LEFT JOIN lotes_paintflow l ON l.produto_id = p.id AND l.ativo = 1 AND l.qtd_atual > 0
             WHERE p.ativo = 1
             GROUP BY p.id
             ORDER BY valor_estoque DESC
             LIMIT ?",
            [$limit]
        );
    }

    /** Contagem de alertas não lidos */
    public function getAlertasCount(): int {
        return (int) $this->scalar("SELECT COUNT(*) FROM alertas_paintflow WHERE lido = 0");
    }

    /**
     * Contagem de lotes vencendo por período (exclui datas sentinela)
     * Retorna array com contagens para cada período
     */
    public function getAlertasVencimento(): array {
        $row = $this->queryOne(
            "SELECT
                SUM(CASE WHEN validade BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)   THEN 1 ELSE 0 END) AS semana,
                SUM(CASE WHEN validade BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)  THEN 1 ELSE 0 END) AS mes,
                SUM(CASE WHEN validade BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 90 DAY)  THEN 1 ELSE 0 END) AS trimestre,
                SUM(CASE WHEN validade BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 180 DAY) THEN 1 ELSE 0 END) AS semestre,
                SUM(CASE WHEN validade BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 365 DAY) THEN 1 ELSE 0 END) AS ano,
                SUM(CASE WHEN validade < CURDATE() THEN 1 ELSE 0 END) AS vencidos
             FROM lotes_paintflow
             WHERE ativo = 1 AND qtd_atual > 0 AND validade < '2090-01-01'"
        );
        return $row ?: ['semana'=>0,'mes'=>0,'trimestre'=>0,'semestre'=>0,'ano'=>0,'vencidos'=>0];
    }

    /** Últimas movimentações — com filtro de data */
    public function getUltimasMovimentacoes(int $limit = 15, ?string $de = null, ?string $ate = null): array {
        $where = '';
        $params = [];
        if ($de && $ate) {
            $where = "AND DATE(m.criado_em) BETWEEN ? AND ?";
            $params[] = $de;
            $params[] = $ate;
        }
        $params[] = $limit;

        return $this->query(
            "SELECT m.*, l.cod_lote, p.nome AS produto_nome, p.sku, p.unidade, u.nome_completo AS usuario_nome
             FROM movimentacoes_paintflow m
             INNER JOIN lotes_paintflow l ON l.id = m.lote_id
             INNER JOIN produtos_paintflow p ON p.id = l.produto_id
             INNER JOIN usuarios_paintflow u ON u.id = m.usuario_id
             WHERE 1=1 {$where}
             ORDER BY m.criado_em DESC LIMIT ?",
            $params
        );
    }

    /** Resumo de movimentações por período */
    public function getMovResumo(string $de, string $ate): array {
        $row = $this->queryOne(
            "SELECT 
                COUNT(*) AS total_mov,
                SUM(CASE WHEN tipo = 'E' THEN quantidade ELSE 0 END) AS total_entradas,
                SUM(CASE WHEN tipo = 'S' THEN quantidade ELSE 0 END) AS total_saidas,
                SUM(CASE WHEN tipo = 'E' THEN 1 ELSE 0 END) AS count_entradas,
                SUM(CASE WHEN tipo = 'S' THEN 1 ELSE 0 END) AS count_saidas
             FROM movimentacoes_paintflow
             WHERE DATE(criado_em) BETWEEN ? AND ?",
            [$de, $ate]
        );
        return $row ?: ['total_mov' => 0, 'total_entradas' => 0, 'total_saidas' => 0, 'count_entradas' => 0, 'count_saidas' => 0];
    }
}
