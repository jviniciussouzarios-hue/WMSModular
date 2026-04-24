-- ============================================================
-- WMSModular :: Migration Incremental — Kardex v2
-- Execute uma única vez para adicionar campos do Kardex
-- ============================================================

-- 1. Tabela de Localizações de Armazém
CREATE TABLE IF NOT EXISTS `localizacoes_paintflow` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `filial` VARCHAR(50) NOT NULL,
  `armazem` VARCHAR(50) NOT NULL,
  `tipo` ENUM('chao','aereo','mezanino','doca','externo') NOT NULL DEFAULT 'chao',
  `rua` VARCHAR(30) DEFAULT NULL,
  `prateleira` VARCHAR(30) DEFAULT NULL,
  `posicao` VARCHAR(30) DEFAULT NULL,
  `capacidade` INT(11) DEFAULT NULL COMMENT 'Capacidade máxima em unidades',
  `ativo` TINYINT(1) NOT NULL DEFAULT 1,
  `criado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_endereco_paintflow` (`filial`, `armazem`, `tipo`, `rua`, `prateleira`, `posicao`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Campos novos em Lotes (Kardex)
-- Usar procedure para evitar erro se coluna já existir
DELIMITER //
CREATE PROCEDURE _migration_kardex_v2_paintflow()
BEGIN
    -- Lotes: localizacao_id
    IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'lotes_paintflow' AND COLUMN_NAME = 'localizacao_id') THEN
        ALTER TABLE `lotes_paintflow` ADD COLUMN `localizacao_id` INT(11) DEFAULT NULL;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'lotes_paintflow' AND COLUMN_NAME = 'qtd_empenho') THEN
        ALTER TABLE `lotes_paintflow` ADD COLUMN `qtd_empenho` INT(11) NOT NULL DEFAULT 0;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'lotes_paintflow' AND COLUMN_NAME = 'qtd_reserva') THEN
        ALTER TABLE `lotes_paintflow` ADD COLUMN `qtd_reserva` INT(11) NOT NULL DEFAULT 0;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'lotes_paintflow' AND COLUMN_NAME = 'status_saldo') THEN
        ALTER TABLE `lotes_paintflow` ADD COLUMN `status_saldo` ENUM('liberado','bloqueado','quarentena','vencido') NOT NULL DEFAULT 'liberado';
    END IF;

    IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'lotes_paintflow' AND COLUMN_NAME = 'tipo_bloqueio') THEN
        ALTER TABLE `lotes_paintflow` ADD COLUMN `tipo_bloqueio` VARCHAR(100) DEFAULT NULL;
    END IF;

    -- Produtos: campos novos
    IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'produtos_paintflow' AND COLUMN_NAME = 'ident_export') THEN
        ALTER TABLE `produtos_paintflow` ADD COLUMN `ident_export` VARCHAR(80) DEFAULT NULL;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'produtos_paintflow' AND COLUMN_NAME = 'unidade_2') THEN
        ALTER TABLE `produtos_paintflow` ADD COLUMN `unidade_2` VARCHAR(20) DEFAULT NULL;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'produtos_paintflow' AND COLUMN_NAME = 'fator_conversao_um2') THEN
        ALTER TABLE `produtos_paintflow` ADD COLUMN `fator_conversao_um2` DECIMAL(10,4) DEFAULT NULL;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'produtos_paintflow' AND COLUMN_NAME = 'dt_ultimo_inventario') THEN
        ALTER TABLE `produtos_paintflow` ADD COLUMN `dt_ultimo_inventario` DATE DEFAULT NULL;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'produtos_paintflow' AND COLUMN_NAME = 'dt_bloqueio_inventario') THEN
        ALTER TABLE `produtos_paintflow` ADD COLUMN `dt_bloqueio_inventario` DATE DEFAULT NULL;
    END IF;
END //
DELIMITER ;

CALL _migration_kardex_v2_paintflow();
DROP PROCEDURE IF EXISTS _migration_kardex_v2_paintflow;

-- 3. Seed: Localizações de exemplo
INSERT IGNORE INTO `localizacoes_paintflow` (`filial`, `armazem`, `tipo`, `rua`, `prateleira`, `posicao`, `capacidade`) VALUES
('SP01', 'ARM-A', 'chao',     'Rua 01', 'Prat. A', 'Pos. 1', 500),
('SP01', 'ARM-A', 'chao',     'Rua 01', 'Prat. A', 'Pos. 2', 500),
('SP01', 'ARM-A', 'chao',     'Rua 01', 'Prat. B', 'Pos. 1', 300),
('SP01', 'ARM-A', 'chao',     'Rua 02', 'Prat. A', 'Pos. 1', 400),
('SP01', 'ARM-A', 'aereo',    'Rua 01', 'Nível 2', 'Pos. 1', 200),
('SP01', 'ARM-A', 'aereo',    'Rua 01', 'Nível 2', 'Pos. 2', 200),
('SP01', 'ARM-A', 'aereo',    'Rua 02', 'Nível 3', 'Pos. 1', 150),
('SP01', 'ARM-A', 'mezanino', 'Rua 01', NULL,       'Pos. 1', 600),
('SP01', 'ARM-B', 'chao',     'Rua 01', 'Prat. A', 'Pos. 1', 800),
('SP01', 'ARM-B', 'doca',     NULL,      NULL,       'Doca 1', NULL),
('SP01', 'ARM-B', 'doca',     NULL,      NULL,       'Doca 2', NULL),
('SP01', 'Câmara Fria', 'chao', 'Rua 01', 'Prat. A', 'Pos. 1', 100),
('SP01', 'Câmara Fria', 'chao', 'Rua 01', 'Prat. A', 'Pos. 2', 100),
('SP01', 'Câmara Fria', 'chao', 'Rua 01', 'Prat. B', 'Pos. 1', 80);

-- 4. Vincular alguns lotes a localizações de exemplo
UPDATE `lotes_paintflow` SET `localizacao_id` = 1 WHERE `id` IN (1, 2, 34);
UPDATE `lotes_paintflow` SET `localizacao_id` = 2 WHERE `id` IN (3, 4);
UPDATE `lotes_paintflow` SET `localizacao_id` = 3 WHERE `id` IN (5, 6, 35);
UPDATE `lotes_paintflow` SET `localizacao_id` = 4 WHERE `id` IN (8, 9, 38);
UPDATE `lotes_paintflow` SET `localizacao_id` = 5 WHERE `id` IN (10, 11);
UPDATE `lotes_paintflow` SET `localizacao_id` = 6 WHERE `id` IN (12, 13, 14);
UPDATE `lotes_paintflow` SET `localizacao_id` = 9 WHERE `id` IN (15, 16, 36);
UPDATE `lotes_paintflow` SET `localizacao_id` = 12 WHERE `id` IN (27, 28, 37);
UPDATE `lotes_paintflow` SET `localizacao_id` = 13 WHERE `id` IN (29, 30, 40);
UPDATE `lotes_paintflow` SET `localizacao_id` = 14 WHERE `id` IN (31, 32, 33);

SELECT 'Migration Kardex v2 concluída com sucesso!' AS status;
