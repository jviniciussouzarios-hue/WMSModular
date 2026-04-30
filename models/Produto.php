<?php
/**
 * Model :: Produto
 */
require_once __DIR__ . '/../core/Model.php';

class Produto extends Model {
    protected string $table = 'produtos_paintflow';

    public function getAtivos(): array {
        return $this->findAll('ativo = 1', [], 'nome ASC');
    }

    public function findByEan(string $ean): ?array {
        return $this->queryOne("SELECT * FROM {$this->table} WHERE ean13 = ? AND ativo = 1", [$ean]);
    }

    public function buscar(string $termo): array {
        $like = "%{$termo}%";
        return $this->query(
            "SELECT * FROM {$this->table} WHERE ativo = 1 AND (nome LIKE ? OR sku LIKE ? OR ean13 LIKE ?) ORDER BY nome ASC",
            [$like, $like, $like]
        );
    }

    /**
     * Retorna estoque atual consolidado por produto (soma de lotes ativos)
     * Exclui produtos com saldo zero e datas sentinela
     */
    public function getEstoqueConsolidado(): array {
        return $this->query("
            SELECT p.*,
                   IFNULL(SUM(l.qtd_atual), 0)              AS estoque_atual,
                   IFNULL(SUM(l.qtd_atual * l.valor_compra), 0) AS valor_estoque,
                   MIN(CASE WHEN l.validade < '2090-01-01' THEN l.validade ELSE NULL END) AS proxima_validade
            FROM produtos_paintflow p
            INNER JOIN lotes_paintflow l ON l.produto_id = p.id AND l.ativo = 1 AND l.qtd_atual > 0
            WHERE p.ativo = 1
            GROUP BY p.id
            HAVING estoque_atual > 0
            ORDER BY p.nome ASC
        ");
    }

    /**
     * Estoque consolidado com paginação (LIMIT/OFFSET)
     */
    public function getEstoqueConsolidadoPaginated(int $limit, int $offset): array {
        return $this->query("
            SELECT p.*,
                   IFNULL(SUM(l.qtd_atual), 0)              AS estoque_atual,
                   IFNULL(SUM(l.qtd_atual * l.valor_compra), 0) AS valor_estoque,
                   MIN(CASE WHEN l.validade < '2090-01-01' THEN l.validade ELSE NULL END) AS proxima_validade
            FROM produtos_paintflow p
            INNER JOIN lotes_paintflow l ON l.produto_id = p.id AND l.ativo = 1 AND l.qtd_atual > 0
            WHERE p.ativo = 1
            GROUP BY p.id
            HAVING estoque_atual > 0
            ORDER BY p.nome ASC
            LIMIT ? OFFSET ?
        ", [$limit, $offset]);
    }

    /**
     * Conta o total de produtos com estoque consolidado > 0
     */
    public function countEstoqueConsolidado(): int {
        $row = $this->queryOne("
            SELECT COUNT(*) AS total FROM (
                SELECT p.id
                FROM produtos_paintflow p
                INNER JOIN lotes_paintflow l ON l.produto_id = p.id AND l.ativo = 1 AND l.qtd_atual > 0
                WHERE p.ativo = 1
                GROUP BY p.id
                HAVING SUM(l.qtd_atual) > 0
            ) sub
        ");
        return (int)($row['total'] ?? 0);
    }

    /**
     * Itens em ruptura: estoque abaixo do mínimo configurado (> 0)
     * Exclui produtos com estoque_min = 0 (sem mínimo definido)
     */
    public function getRuptura(): array {
        return $this->query("
            SELECT p.*, IFNULL(SUM(l.qtd_atual), 0) AS estoque_atual
            FROM produtos_paintflow p
            LEFT JOIN lotes_paintflow l ON l.produto_id = p.id AND l.ativo = 1 AND l.qtd_atual > 0
            WHERE p.ativo = 1 AND p.estoque_min > 0
            GROUP BY p.id
            HAVING estoque_atual < p.estoque_min
            ORDER BY estoque_atual ASC
            LIMIT 100
        ");
    }

    /**
     * Validação de EAN (8, 13 ou 14 dígitos)
     */
    public static function validarEan(?string $ean): bool {
        if (empty($ean)) return true; // EAN é opcional
        return (bool) preg_match('/^\d{8}$|^\d{13}$|^\d{14}$/', $ean);
    }
}
