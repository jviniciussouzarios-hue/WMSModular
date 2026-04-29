-- ============================================================
-- WMSModular :: Migration — Histórico de Custo por Produto
-- Armazena evolução mensal de custo unitário e saldo
-- ============================================================

-- Tabela de histórico de custo
CREATE TABLE IF NOT EXISTS `historico_custo_paintflow` (
  `id`             INT(11)          NOT NULL AUTO_INCREMENT,
  `produto_id`     INT(11)          NOT NULL,
  `periodo`        DATE             NOT NULL COMMENT 'Primeiro dia do mês de referência',
  `saldo`          DECIMAL(15,4)    NOT NULL DEFAULT 0.0000,
  `custo_unitario` DECIMAL(14,6)    NOT NULL DEFAULT 0.000000,
  `valor_total`    DECIMAL(18,2)    NOT NULL DEFAULT 0.00
                   COMMENT 'saldo * custo_unitario — calculado na importação',
  `origem`         VARCHAR(60)      DEFAULT 'KARDEX_ALMOX',
  `criado_em`      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY  `uk_produto_periodo` (`produto_id`, `periodo`),
  KEY `idx_hist_produto`  (`produto_id`),
  KEY `idx_hist_periodo`  (`periodo`),
  CONSTRAINT `fk_hist_produto_paintflow`
    FOREIGN KEY (`produto_id`) REFERENCES `produtos_paintflow` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  COMMENT='Histórico mensal de custo unitário e saldo por produto';

-- Coluna DT.Ult.Saida nos lotes (data da última saída do Kardex)
ALTER TABLE `lotes_paintflow`
  ADD COLUMN IF NOT EXISTS `dt_ultima_saida` DATE DEFAULT NULL
    COMMENT 'Data da última saída registrada no Kardex'
  AFTER `data_entrada`;

SELECT 'Migration historico_custo_paintflow concluida!' AS status;
