<?php
/**
 * Model :: Localizacao
 * Gerenciamento de endereços de armazém (Filial/Armazém/Tipo/Rua/Prateleira/Posição)
 */
require_once __DIR__ . '/../core/Model.php';

class Localizacao extends Model {
    protected string $table = 'localizacoes_paintflow';

    /** Labels dos tipos */
    public const TIPOS = [
        'chao'     => '🏗️ Chão',
        'aereo'    => '✈️ Aéreo',
        'mezanino' => '🔼 Mezanino',
        'doca'     => '🚛 Doca',
        'externo'  => '🌐 Externo',
    ];

    /**
     * Todas localizações ativas com contagem de lotes ocupando
     */
    public function getAtivas(): array {
        return $this->query(
            "SELECT loc.*,
                    IFNULL(ocp.qtd_lotes, 0) AS qtd_lotes,
                    IFNULL(ocp.qtd_total, 0) AS qtd_total
             FROM {$this->table} loc
             LEFT JOIN (
                 SELECT localizacao_id,
                        COUNT(*) AS qtd_lotes,
                        SUM(qtd_atual) AS qtd_total
                 FROM lotes_paintflow
                 WHERE ativo = 1 AND qtd_atual > 0 AND localizacao_id IS NOT NULL
                 GROUP BY localizacao_id
             ) ocp ON ocp.localizacao_id = loc.id
             WHERE loc.ativo = 1
             ORDER BY loc.filial, loc.armazem, loc.tipo, loc.rua, loc.prateleira, loc.posicao"
        );
    }

    /**
     * Localizações ativas com paginação (LIMIT/OFFSET)
     */
    public function getAtivasPaginated(int $limit, int $offset): array {
        return $this->query(
            "SELECT loc.*,
                    IFNULL(ocp.qtd_lotes, 0) AS qtd_lotes,
                    IFNULL(ocp.qtd_total, 0) AS qtd_total
             FROM {$this->table} loc
             LEFT JOIN (
                 SELECT localizacao_id,
                        COUNT(*) AS qtd_lotes,
                        SUM(qtd_atual) AS qtd_total
                 FROM lotes_paintflow
                 WHERE ativo = 1 AND qtd_atual > 0 AND localizacao_id IS NOT NULL
                 GROUP BY localizacao_id
             ) ocp ON ocp.localizacao_id = loc.id
             WHERE loc.ativo = 1
             ORDER BY loc.filial, loc.armazem, loc.tipo, loc.rua, loc.prateleira, loc.posicao
             LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    /**
     * Conta total de localizações ativas
     */
    public function countAtivas(): int {
        return $this->count('ativo = 1');
    }

    /**
     * Todas localizações ativas para select/dropdown
     */
    public function getParaSelect(): array {
        $locs = $this->findAll('ativo = 1', [], 'filial, armazem, tipo, rua, prateleira, posicao');
        return array_map(function ($loc) {
            $loc['endereco_formatado'] = self::formatarEndereco($loc);
            return $loc;
        }, $locs);
    }

    /**
     * Localizações com capacidade livre
     */
    public function getDisponiveis(): array {
        return $this->query(
            "SELECT loc.*,
                    IFNULL(ocp.qtd_total, 0) AS qtd_total,
                    (IFNULL(loc.capacidade, 999999) - IFNULL(ocp.qtd_total, 0)) AS capacidade_livre
             FROM {$this->table} loc
             LEFT JOIN (
                 SELECT localizacao_id, SUM(qtd_atual) AS qtd_total
                 FROM lotes_paintflow
                 WHERE ativo = 1 AND qtd_atual > 0 AND localizacao_id IS NOT NULL
                 GROUP BY localizacao_id
             ) ocp ON ocp.localizacao_id = loc.id
             WHERE loc.ativo = 1
             HAVING capacidade_livre > 0
             ORDER BY loc.filial, loc.armazem, loc.rua"
        );
    }

    /**
     * Filiais distintas cadastradas
     */
    public function getFiliais(): array {
        return $this->query(
            "SELECT DISTINCT filial FROM {$this->table} WHERE ativo = 1 ORDER BY filial"
        );
    }

    /**
     * Lotes alocados numa localização
     */
    public function getOcupacao(int $locId): array {
        return $this->query(
            "SELECT l.*, p.nome AS produto_nome, p.sku, p.unidade,
                    DATEDIFF(l.validade, CURDATE()) AS dias_restantes,
                    (l.qtd_atual * l.valor_compra) AS valor_total_lote
             FROM lotes_paintflow l
             INNER JOIN produtos_paintflow p ON p.id = l.produto_id
             WHERE l.localizacao_id = ? AND l.ativo = 1 AND l.qtd_atual > 0
             ORDER BY l.validade ASC",
            [$locId]
        );
    }

    /**
     * Busca por texto (filial, armazém, rua)
     */
    public function buscar(string $termo): array {
        $like = "%{$termo}%";
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE ativo = 1 AND (filial LIKE ? OR armazem LIKE ? OR rua LIKE ? OR posicao LIKE ?)
             ORDER BY filial, armazem, rua",
            [$like, $like, $like, $like]
        );
    }

    /**
     * Formata endereço completo legível
     */
    public static function formatarEndereco(array $loc): string {
        $partes = [$loc['filial'], $loc['armazem']];

        $tipo = self::TIPOS[$loc['tipo']] ?? $loc['tipo'];
        $partes[] = $tipo;

        if (!empty($loc['rua'])) $partes[] = $loc['rua'];
        if (!empty($loc['prateleira'])) $partes[] = $loc['prateleira'];
        if (!empty($loc['posicao'])) $partes[] = $loc['posicao'];

        return implode(' / ', $partes);
    }

    /**
     * Formata endereço curto (sem emojis, para tabelas)
     */
    public static function formatarEnderecoCurto(array $loc): string {
        $partes = [$loc['filial'], $loc['armazem']];
        if (!empty($loc['rua'])) $partes[] = $loc['rua'];
        if (!empty($loc['posicao'])) $partes[] = $loc['posicao'];
        return implode(' / ', $partes);
    }
}
