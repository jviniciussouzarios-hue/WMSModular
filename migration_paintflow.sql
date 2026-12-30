-- ============================================================
-- WMSModular :: Migration PaintFlow v1.0
-- Executado automaticamente pelo config/database.php
-- Usa banco existente: invphp
-- ============================================================

-- 1. Usuarios
CREATE TABLE IF NOT EXISTS `usuarios_paintflow` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `login` VARCHAR(50) NOT NULL,
  `senha_hash` VARCHAR(255) NOT NULL,
  `nome_completo` VARCHAR(150) NOT NULL,
  `nivel` ENUM('master','operador') NOT NULL DEFAULT 'operador',
  `ativo` TINYINT(1) NOT NULL DEFAULT 1,
  `criado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_login_paintflow` (`login`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Produtos
CREATE TABLE IF NOT EXISTS `produtos_paintflow` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `ean13` VARCHAR(14) DEFAULT NULL,
  `nome` VARCHAR(200) NOT NULL,
  `sku` VARCHAR(50) DEFAULT NULL,
  `categoria` VARCHAR(100) DEFAULT NULL,
  `unidade` VARCHAR(20) NOT NULL DEFAULT 'Un',
  `estoque_min` INT(11) NOT NULL DEFAULT 0,
  `valor_referencia` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `ativo` TINYINT(1) NOT NULL DEFAULT 1,
  `criado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_ean_paintflow` (`ean13`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Lotes (Coração FEFO)
CREATE TABLE IF NOT EXISTS `lotes_paintflow` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `produto_id` INT(11) NOT NULL,
  `cod_lote` VARCHAR(50) NOT NULL,
  `validade` DATE NOT NULL,
  `valor_compra` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `qtd_atual` INT(11) NOT NULL DEFAULT 0,
  `fornecedor` VARCHAR(150) DEFAULT NULL,
  `data_entrada` DATE NOT NULL,
  `ativo` TINYINT(1) NOT NULL DEFAULT 1,
  `criado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_produto_paintflow` (`produto_id`),
  KEY `idx_validade_paintflow` (`validade`),
  CONSTRAINT `fk_lote_produto_paintflow` FOREIGN KEY (`produto_id`) REFERENCES `produtos_paintflow` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Movimentacoes (Audit Trail)
CREATE TABLE IF NOT EXISTS `movimentacoes_paintflow` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `lote_id` INT(11) NOT NULL,
  `tipo` ENUM('E','S') NOT NULL COMMENT 'E=Entrada, S=Saida',
  `quantidade` INT(11) NOT NULL,
  `observacao` TEXT DEFAULT NULL,
  `usuario_id` INT(11) NOT NULL,
  `criado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_lote_paintflow` (`lote_id`),
  KEY `idx_usuario_mov_paintflow` (`usuario_id`),
  CONSTRAINT `fk_mov_lote_paintflow` FOREIGN KEY (`lote_id`) REFERENCES `lotes_paintflow` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_mov_user_paintflow` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios_paintflow` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Alertas
CREATE TABLE IF NOT EXISTS `alertas_paintflow` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `tipo` ENUM('vencimento','ruptura','critico') NOT NULL,
  `referencia_id` INT(11) DEFAULT NULL,
  `mensagem` TEXT NOT NULL,
  `lido` TINYINT(1) NOT NULL DEFAULT 0,
  `criado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tipo_paintflow` (`tipo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Fechamentos de Inventario
CREATE TABLE IF NOT EXISTS `fechamentos_paintflow` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `data_fechamento` DATE NOT NULL,
  `valor_total_estoque` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `qtd_itens` INT(11) NOT NULL DEFAULT 0,
  `valor_em_risco` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `usuario_id` INT(11) NOT NULL,
  `criado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_data_paintflow` (`data_fechamento`),
  CONSTRAINT `fk_fech_user_paintflow` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios_paintflow` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Audit Log (Imutavel)
CREATE TABLE IF NOT EXISTS `audit_log_paintflow` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` INT(11) DEFAULT NULL,
  `acao` VARCHAR(50) NOT NULL,
  `entidade` VARCHAR(50) NOT NULL,
  `entidade_id` INT(11) DEFAULT NULL,
  `detalhes` TEXT DEFAULT NULL,
  `ip` VARCHAR(45) DEFAULT NULL,
  `criado_em` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_entidade_paintflow` (`entidade`, `entidade_id`),
  KEY `idx_usuario_audit_paintflow` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- SEED: identidade reservada, desativada até configuração via CLI.
-- Execute: php scripts/create_admin.php
-- A identidade 1 é mantida para referências do importador e auditoria.
-- ============================================================
INSERT IGNORE INTO `usuarios_paintflow` (`id`, `login`, `senha_hash`, `nome_completo`, `nivel`, `ativo`)
VALUES (1, 'admin', 'DISABLED_UNTIL_SETUP', 'Administrador Master', 'master', 0);

-- ============================================================
-- 8. Localizações de Armazém (Endereços configuráveis)
-- ============================================================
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
  UNIQUE KEY `uk_endereco` (`filial`, `armazem`, `tipo`, `rua`, `prateleira`, `posicao`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 9. Evolução: Campos Kardex em Lotes
-- ============================================================
-- Localização + Empenho/Reserva + Status/Bloqueio
ALTER TABLE `lotes_paintflow`
  ADD COLUMN IF NOT EXISTS `localizacao_id` INT(11) DEFAULT NULL AFTER `ativo`,
  ADD COLUMN IF NOT EXISTS `qtd_empenho` INT(11) NOT NULL DEFAULT 0 AFTER `qtd_atual`,
  ADD COLUMN IF NOT EXISTS `qtd_reserva` INT(11) NOT NULL DEFAULT 0 AFTER `qtd_empenho`,
  ADD COLUMN IF NOT EXISTS `status_saldo` ENUM('liberado','bloqueado','quarentena','vencido') NOT NULL DEFAULT 'liberado' AFTER `ativo`,
  ADD COLUMN IF NOT EXISTS `tipo_bloqueio` VARCHAR(100) DEFAULT NULL AFTER `status_saldo`;

-- ============================================================
-- 10. Evolução: Campos Kardex em Produtos
-- ============================================================
-- Ident Export + 2a Unidade de Medida + Inventário
ALTER TABLE `produtos_paintflow`
  ADD COLUMN IF NOT EXISTS `ident_export` VARCHAR(80) DEFAULT NULL AFTER `ean13`,
  ADD COLUMN IF NOT EXISTS `unidade_2` VARCHAR(20) DEFAULT NULL AFTER `unidade`,
  ADD COLUMN IF NOT EXISTS `fator_conversao_um2` DECIMAL(10,4) DEFAULT NULL AFTER `unidade_2`,
  ADD COLUMN IF NOT EXISTS `dt_ultimo_inventario` DATE DEFAULT NULL AFTER `ativo`,
  ADD COLUMN IF NOT EXISTS `dt_bloqueio_inventario` DATE DEFAULT NULL AFTER `dt_ultimo_inventario`;
