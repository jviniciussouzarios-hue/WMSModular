<?php
/**
 * Model :: Lote (Coração FEFO)
 */
require_once __DIR__ . '/../core/Model.php';

class Lote extends Model {
    protected string $table = 'lotes_paintflow';

    /** Status labels */
    public const STATUS_LABELS = [
        'liberado'    => ['label' => 'Liberado',    'class' => 'ok'],
        'bloqueado'   => ['label' => 'Bloqueado',   'class' => 'danger'],
        'quarentena'  => ['label' => 'Quarentena',  'class' => 'warning'],
        'vencido'     => ['label' => 'Vencido',     'class' => 'danger'],
    ];

    /**
     * Lotes ativos de um produto, ordenados FEFO (First Expired, First Out)
     * Filtra apenas lotes LIBERADOS com saldo disponível
     */
    public function getByProdutoFEFO(int $produtoId): array {
        return $this->query(
            "SELECT l.*, p.nome AS produto_nome, p.unidade,
                    DATEDIFF(l.validade, CURDATE()) AS dias_restantes,
                    (l.qtd_atual - l.qtd_empenho - l.qtd_reserva) AS saldo_disponivel
             FROM {$this->table} l
             INNER JOIN produtos_paintflow p ON p.id = l.produto_id
             WHERE l.produto_id = ? AND l.ativo = 1 AND l.qtd_atual > 0
               AND l.status_saldo = 'liberado'
             ORDER BY l.validade ASC",
            [$produtoId]
        );
    }

    /**
     * Todos os lotes com informações enriquecidas + localização
     * Filtra: ativo=1 E qtd_atual > 0 (sem estoque zerado)
     */
    public function getComProduto(string $where = 'l.ativo = 1 AND l.qtd_atual > 0', array $params = []): array {
        return $this->query(
            "SELECT l.*, p.nome AS produto_nome, p.sku, p.unidade, p.categoria,
                    DATEDIFF(l.validade, CURDATE()) AS dias_restantes,
                    (l.qtd_atual * l.valor_compra) AS valor_total_lote,
                    (l.qtd_atual - l.qtd_empenho - l.qtd_reserva) AS saldo_disponivel,
                    loc.filial AS loc_filial, loc.armazem AS loc_armazem,
                    loc.tipo AS loc_tipo, loc.rua AS loc_rua,
                    loc.prateleira AS loc_prateleira, loc.posicao AS loc_posicao
             FROM {$this->table} l
             INNER JOIN produtos_paintflow p ON p.id = l.produto_id
             LEFT JOIN localizacoes_paintflow loc ON loc.id = l.localizacao_id
             WHERE {$where}
             ORDER BY l.validade ASC
             LIMIT 500",
            $params
        );
    }

    /**
     * Lotes com paginação (LIMIT/OFFSET)
     */
    public function getComProdutoPaginated(int $limit, int $offset): array {
        return $this->query(
            "SELECT l.*, p.nome AS produto_nome, p.sku, p.unidade, p.categoria,
                    DATEDIFF(l.validade, CURDATE()) AS dias_restantes,
                    (l.qtd_atual * l.valor_compra) AS valor_total_lote,
                    (l.qtd_atual - l.qtd_empenho - l.qtd_reserva) AS saldo_disponivel,
                    loc.filial AS loc_filial, loc.armazem AS loc_armazem,
                    loc.tipo AS loc_tipo, loc.rua AS loc_rua,
                    loc.prateleira AS loc_prateleira, loc.posicao AS loc_posicao
             FROM {$this->table} l
             INNER JOIN produtos_paintflow p ON p.id = l.produto_id
             LEFT JOIN localizacoes_paintflow loc ON loc.id = l.localizacao_id
             WHERE l.ativo = 1 AND l.qtd_atual > 0
             ORDER BY l.validade ASC
             LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    /**
     * Conta total de lotes ativos com saldo > 0
     */
    public function countAtivos(): int {
        return (int) $this->scalar(
            "SELECT COUNT(*) FROM {$this->table} WHERE ativo = 1 AND qtd_atual > 0"
        );
    }

    /**
     * Lotes vencendo nos próximos N dias
     * Ignora datas sentinela (validade >= 2090-01-01 = sem validade real)
     */
    public function getVencendoEm(int $dias = 30): array {
        return $this->query(
            "SELECT l.*, p.nome AS produto_nome, p.sku, p.unidade,
                    DATEDIFF(l.validade, CURDATE()) AS dias_restantes,
                    (l.qtd_atual * l.valor_compra) AS valor_total_lote
             FROM {$this->table} l
             INNER JOIN produtos_paintflow p ON p.id = l.produto_id
             WHERE l.ativo = 1 AND l.qtd_atual > 0
               AND l.validade < '2090-01-01'
               AND l.validade BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
             ORDER BY l.validade ASC",
            [$dias]
        );
    }

    /**
     * Lotes vencendo em intervalo flexível — para filtro do dashboard/Gantt
     * Períodos: semana=7, mes=30, trimestre=90, semestre=180, ano=365
     * Ignora datas sentinela (>= 2090-01-01)
     */
    public function getVencendoEmRange(int $diasAte, int $diasDe = 0): array {
        return $this->query(
            "SELECT l.*, p.nome AS produto_nome, p.sku, p.unidade, p.categoria,
                    DATEDIFF(l.validade, CURDATE()) AS dias_restantes,
                    (l.qtd_atual * l.valor_compra) AS valor_total_lote
             FROM {$this->table} l
             INNER JOIN produtos_paintflow p ON p.id = l.produto_id
             WHERE l.ativo = 1 AND l.qtd_atual > 0
               AND l.validade < '2090-01-01'
               AND l.validade BETWEEN
                   DATE_ADD(CURDATE(), INTERVAL ? DAY)
                   AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
             ORDER BY l.validade ASC",
            [$diasDe, $diasAte]
        );
    }

    /**
     * Lotes já vencidos (exclui datas sentinela 2099)
     */
    public function getVencidos(): array {
        return $this->query(
            "SELECT l.*, p.nome AS produto_nome, p.sku, p.unidade,
                    DATEDIFF(l.validade, CURDATE()) AS dias_restantes,
                    (l.qtd_atual * l.valor_compra) AS valor_total_lote
             FROM {$this->table} l
             INNER JOIN produtos_paintflow p ON p.id = l.produto_id
             WHERE l.ativo = 1 AND l.qtd_atual > 0
               AND l.validade < CURDATE()
               AND l.validade < '2090-01-01'
             ORDER BY l.validade ASC"
        );
    }

    /**
     * Executa saída FEFO: consome do lote mais próximo do vencimento
     * Apenas lotes LIBERADOS, usando saldo disponível (sem empenho/reserva)
     * Retorna array de movimentações realizadas
     */
    public function saidaFEFO(int $produtoId, int $qtdTotal, int $usuarioId, string $obs = ''): array {
        $lotes = $this->getByProdutoFEFO($produtoId);
        $movimentacoes = [];
        $restante = $qtdTotal;

        foreach ($lotes as $lote) {
            if ($restante <= 0) break;

            $disponivel = $lote['saldo_disponivel'];
            if ($disponivel <= 0) continue;

            $consumir = min($restante, $disponivel);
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
     * Saldo disponível de um lote (qtd_atual - empenho - reserva)
     */
    public function getSaldoDisponivel(int $loteId): int {
        $lote = $this->findById($loteId);
        if (!$lote) return 0;
        return max(0, $lote['qtd_atual'] - $lote['qtd_empenho'] - $lote['qtd_reserva']);
    }

    /**
     * Dados para o Gantt — com filtro de período e exclusão de datas sentinela
     * $diasAte: 7 (semana), 30 (mês), 90 (trim), 180 (sem), 365 (ano)
     * $incluirVencidos: inclui os já vencidos no período
     */
    public function getDadosGantt(int $diasAte = 30, bool $incluirVencidos = false): array {
        $vencidosCond = $incluirVencidos
            ? 'AND l.validade >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)'
            : 'AND l.validade >= CURDATE()';

        return $this->query(
            "SELECT l.id, l.cod_lote, l.validade, l.data_entrada, l.qtd_atual, l.valor_compra,
                    l.status_saldo, l.qtd_empenho, l.qtd_reserva,
                    p.nome AS produto_nome, p.sku, p.categoria,
                    DATEDIFF(l.validade, CURDATE()) AS dias_restantes,
                    DATEDIFF(l.validade, l.data_entrada) AS shelf_life_total,
                    (l.qtd_atual * l.valor_compra) AS valor_total_lote
             FROM {$this->table} l
             INNER JOIN produtos_paintflow p ON p.id = l.produto_id
             WHERE l.ativo = 1 AND l.qtd_atual > 0
               AND l.validade < '2090-01-01'
               {$vencidosCond}
               AND l.validade <= DATE_ADD(CURDATE(), INTERVAL ? DAY)
             ORDER BY l.validade ASC
             LIMIT 500",
            [$diasAte]
        );
    }
}
