<?php
/**
 * Model :: Movimentacao
 */
require_once __DIR__ . '/../core/Model.php';

class Movimentacao extends Model {
    protected string $table = 'movimentacoes_paintflow';

    public function getComDetalhes(int $limit = 50): array {
        return $this->query(
            "SELECT m.*, l.cod_lote, l.validade, p.nome AS produto_nome, p.sku, p.unidade,
                    u.nome_completo AS usuario_nome
             FROM {$this->table} m
             INNER JOIN lotes_paintflow l ON l.id = m.lote_id
             INNER JOIN produtos_paintflow p ON p.id = l.produto_id
             INNER JOIN usuarios_paintflow u ON u.id = m.usuario_id
             ORDER BY m.criado_em DESC
             LIMIT ?",
            [$limit]
        );
    }

    public function getConsumoMensal(int $meses = 12): array {
        return $this->query(
            "SELECT DATE_FORMAT(criado_em, '%Y-%m') AS mes,
                    SUM(CASE WHEN tipo = 'E' THEN quantidade ELSE 0 END) AS entradas,
                    SUM(CASE WHEN tipo = 'S' THEN quantidade ELSE 0 END) AS saidas
             FROM {$this->table}
             WHERE criado_em >= DATE_SUB(CURDATE(), INTERVAL ? MONTH)
             GROUP BY mes
             ORDER BY mes ASC",
            [$meses]
        );
    }
    public function getConsumoFiltrado(string $de, string $ate, string $drill = 'auto'): array {
        $diferenca = (strtotime($ate) - strtotime($de)) / (60 * 60 * 24);
        
        if ($drill === 'year') {
            $formato = '%Y';
        } elseif ($drill === 'month') {
            $formato = '%Y-%m';
        } elseif ($drill === 'day') {
            $formato = '%Y-%m-%d';
        } else {
            $formato = $diferenca > 90 ? '%Y-%m' : '%Y-%m-%d';
        }
        
        return $this->query(
            "SELECT DATE_FORMAT(criado_em, '{$formato}') AS mes,
                    SUM(CASE WHEN tipo = 'E' THEN quantidade ELSE 0 END) AS entradas,
                    SUM(CASE WHEN tipo = 'S' THEN quantidade ELSE 0 END) AS saidas
             FROM {$this->table}
             WHERE DATE(criado_em) >= ? AND DATE(criado_em) <= ?
             GROUP BY mes
             ORDER BY mes ASC",
            [$de, $ate]
        );
    }
}
