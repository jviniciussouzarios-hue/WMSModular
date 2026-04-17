-- ============================================================
-- WMSModular :: Seed de Dados de Teste
-- Execute para popular o sistema com dados realistas
-- ============================================================

-- Limpar dados existentes (na ordem correta pelas FKs)
DELETE FROM movimentacoes_paintflow;
DELETE FROM lotes_paintflow;
DELETE FROM produtos_paintflow;
DELETE FROM alertas_paintflow;

-- ============================================================
-- PRODUTOS (20 itens em 5 categorias)
-- ============================================================
INSERT INTO produtos_paintflow (id, ean13, nome, sku, categoria, unidade, estoque_min, valor_referencia) VALUES
(1,  '7891000100103', 'Leite Integral UHT 1L',        'LAT-001', 'Laticínios',    'Un',  50,  5.49),
(2,  '7891000100110', 'Queijo Mussarela Fatiado 200g', 'LAT-002', 'Laticínios',    'Un',  30,  12.90),
(3,  '7891000100127', 'Iogurte Natural 170g',          'LAT-003', 'Laticínios',    'Un',  40,  3.99),
(4,  '7891000100134', 'Manteiga sem Sal 200g',         'LAT-004', 'Laticínios',    'Un',  20,  14.50),
(5,  '7891000200100', 'Arroz Tipo 1 5Kg',              'GRA-001', 'Grãos',         'Un',  30,  24.90),
(6,  '7891000200117', 'Feijão Carioca 1Kg',            'GRA-002', 'Grãos',         'Un',  40,  8.49),
(7,  '7891000200124', 'Macarrão Espaguete 500g',       'GRA-003', 'Grãos',         'Un',  25,  4.29),
(8,  '7891000200131', 'Farinha de Trigo 1Kg',          'GRA-004', 'Grãos',         'Un',  20,  5.79),
(9,  '7891000300109', 'Coca-Cola 2L',                  'BEB-001', 'Bebidas',       'Un',  60,  9.99),
(10, '7891000300116', 'Suco de Laranja 1L',            'BEB-002', 'Bebidas',       'Un',  35,  7.49),
(11, '7891000300123', 'Água Mineral 1.5L',             'BEB-003', 'Bebidas',       'Un',  80,  2.99),
(12, '7891000300130', 'Cerveja Pilsen 350ml',          'BEB-004', 'Bebidas',       'Un',  50,  3.49),
(13, '7891000400108', 'Detergente Líquido 500ml',      'LIM-001', 'Limpeza',       'Un',  30,  2.49),
(14, '7891000400115', 'Desinfetante Pinho 2L',         'LIM-002', 'Limpeza',       'Un',  15,  8.99),
(15, '7891000400122', 'Sabão em Pó 1Kg',              'LIM-003', 'Limpeza',       'Un',  20,  12.49),
(16, '7891000400139', 'Amaciante 2L',                  'LIM-004', 'Limpeza',       'Un',  18,  11.90),
(17, '7891000500107', 'Picanha Bovina Kg',             'CAR-001', 'Carnes',        'Kg',  10,  79.90),
(18, '7891000500114', 'Peito de Frango Kg',            'CAR-002', 'Carnes',        'Kg',  25,  18.90),
(19, '7891000500121', 'Linguiça Toscana 1Kg',          'CAR-003', 'Carnes',        'Kg',  15,  22.50),
(20, '7891000500138', 'Costela Suína Kg',              'CAR-004', 'Carnes',        'Kg',  12,  34.90);

-- ============================================================
-- LOTES (45 lotes com datas variadas)
-- ============================================================
INSERT INTO lotes_paintflow (id, produto_id, cod_lote, validade, valor_compra, qtd_atual, fornecedor, data_entrada) VALUES
-- Laticínios (validade curta)
(1,  1,  'LT-2026-001', DATE_ADD(CURDATE(), INTERVAL 5 DAY),   4.20,  120, 'Distribuidora Piracanjuba', DATE_SUB(CURDATE(), INTERVAL 25 DAY)),
(2,  1,  'LT-2026-002', DATE_ADD(CURDATE(), INTERVAL 18 DAY),  4.35,  80,  'Distribuidora Piracanjuba', DATE_SUB(CURDATE(), INTERVAL 10 DAY)),
(3,  2,  'QJ-2026-001', DATE_ADD(CURDATE(), INTERVAL 3 DAY),   9.50,  45,  'Frios Capital Ltda',        DATE_SUB(CURDATE(), INTERVAL 27 DAY)),
(4,  2,  'QJ-2026-002', DATE_ADD(CURDATE(), INTERVAL 22 DAY),  9.80,  60,  'Frios Capital Ltda',        DATE_SUB(CURDATE(), INTERVAL 8 DAY)),
(5,  3,  'IO-2026-001', DATE_SUB(CURDATE(), INTERVAL 2 DAY),   2.80,  30,  'Danone Brasil',             DATE_SUB(CURDATE(), INTERVAL 32 DAY)),
(6,  3,  'IO-2026-002', DATE_ADD(CURDATE(), INTERVAL 12 DAY),  2.95,  90,  'Danone Brasil',             DATE_SUB(CURDATE(), INTERVAL 5 DAY)),
(7,  4,  'MT-2026-001', DATE_ADD(CURDATE(), INTERVAL 45 DAY),  11.20, 35,  'Vigor Alimentos',           DATE_SUB(CURDATE(), INTERVAL 15 DAY)),

-- Grãos (validade longa)
(8,  5,  'AR-2026-001', DATE_ADD(CURDATE(), INTERVAL 180 DAY), 18.50, 100, 'Cerealista União',          DATE_SUB(CURDATE(), INTERVAL 60 DAY)),
(9,  5,  'AR-2026-002', DATE_ADD(CURDATE(), INTERVAL 240 DAY), 19.00, 80,  'Cerealista União',          DATE_SUB(CURDATE(), INTERVAL 20 DAY)),
(10, 6,  'FJ-2026-001', DATE_ADD(CURDATE(), INTERVAL 150 DAY), 6.30,  70,  'Camil Alimentos',           DATE_SUB(CURDATE(), INTERVAL 45 DAY)),
(11, 6,  'FJ-2026-002', DATE_ADD(CURDATE(), INTERVAL 200 DAY), 6.50,  55,  'Camil Alimentos',           DATE_SUB(CURDATE(), INTERVAL 15 DAY)),
(12, 7,  'MC-2026-001', DATE_ADD(CURDATE(), INTERVAL 270 DAY), 3.10,  90,  'Adria Alimentos',           DATE_SUB(CURDATE(), INTERVAL 30 DAY)),
(13, 8,  'FT-2026-001', DATE_ADD(CURDATE(), INTERVAL 300 DAY), 3.90,  50,  'Dona Benta',                DATE_SUB(CURDATE(), INTERVAL 40 DAY)),
(14, 8,  'FT-2026-002', DATE_ADD(CURDATE(), INTERVAL 360 DAY), 4.10,  40,  'Dona Benta',                DATE_SUB(CURDATE(), INTERVAL 10 DAY)),

-- Bebidas (validade média)
(15, 9,  'CC-2026-001', DATE_ADD(CURDATE(), INTERVAL 90 DAY),  7.50,  150, 'Coca-Cola FEMSA',           DATE_SUB(CURDATE(), INTERVAL 30 DAY)),
(16, 9,  'CC-2026-002', DATE_ADD(CURDATE(), INTERVAL 120 DAY), 7.50,  100, 'Coca-Cola FEMSA',           DATE_SUB(CURDATE(), INTERVAL 5 DAY)),
(17, 10, 'SL-2026-001', DATE_ADD(CURDATE(), INTERVAL 60 DAY),  5.40,  70,  'Natural One',               DATE_SUB(CURDATE(), INTERVAL 20 DAY)),
(18, 10, 'SL-2026-002', DATE_ADD(CURDATE(), INTERVAL 45 DAY),  5.20,  40,  'Natural One',               DATE_SUB(CURDATE(), INTERVAL 35 DAY)),
(19, 11, 'AM-2026-001', DATE_ADD(CURDATE(), INTERVAL 365 DAY), 1.80,  200, 'Crystal Água',              DATE_SUB(CURDATE(), INTERVAL 10 DAY)),
(20, 12, 'CV-2026-001', DATE_ADD(CURDATE(), INTERVAL 180 DAY), 2.30,  120, 'Ambev',                     DATE_SUB(CURDATE(), INTERVAL 15 DAY)),
(21, 12, 'CV-2026-002', DATE_ADD(CURDATE(), INTERVAL 150 DAY), 2.20,  80,  'Ambev',                     DATE_SUB(CURDATE(), INTERVAL 40 DAY)),

-- Limpeza (validade longa)
(22, 13, 'DT-2026-001', DATE_ADD(CURDATE(), INTERVAL 540 DAY), 1.60,  80,  'Ypê Indústria',             DATE_SUB(CURDATE(), INTERVAL 50 DAY)),
(23, 13, 'DT-2026-002', DATE_ADD(CURDATE(), INTERVAL 600 DAY), 1.65,  60,  'Ypê Indústria',             DATE_SUB(CURDATE(), INTERVAL 10 DAY)),
(24, 14, 'DS-2026-001', DATE_ADD(CURDATE(), INTERVAL 365 DAY), 6.20,  40,  'Pinho Sol',                 DATE_SUB(CURDATE(), INTERVAL 25 DAY)),
(25, 15, 'SP-2026-001', DATE_ADD(CURDATE(), INTERVAL 420 DAY), 8.90,  55,  'OMO Unilever',              DATE_SUB(CURDATE(), INTERVAL 35 DAY)),
(26, 16, 'AM-2026-002', DATE_ADD(CURDATE(), INTERVAL 480 DAY), 8.20,  30,  'Comfort Unilever',          DATE_SUB(CURDATE(), INTERVAL 18 DAY)),

-- Carnes (validade curta — congeladas)
(27, 17, 'PC-2026-001', DATE_ADD(CURDATE(), INTERVAL 8 DAY),   62.00, 25,  'JBS Frigoríficos',          DATE_SUB(CURDATE(), INTERVAL 7 DAY)),
(28, 17, 'PC-2026-002', DATE_ADD(CURDATE(), INTERVAL 25 DAY),  64.50, 15,  'JBS Frigoríficos',          DATE_SUB(CURDATE(), INTERVAL 2 DAY)),
(29, 18, 'PF-2026-001', DATE_ADD(CURDATE(), INTERVAL 15 DAY),  13.50, 60,  'Seara Alimentos',           DATE_SUB(CURDATE(), INTERVAL 12 DAY)),
(30, 18, 'PF-2026-002', DATE_ADD(CURDATE(), INTERVAL 30 DAY),  14.00, 40,  'Seara Alimentos',           DATE_SUB(CURDATE(), INTERVAL 3 DAY)),
(31, 19, 'LG-2026-001', DATE_SUB(CURDATE(), INTERVAL 1 DAY),   16.80, 20,  'Sadia',                     DATE_SUB(CURDATE(), INTERVAL 22 DAY)),
(32, 19, 'LG-2026-002', DATE_ADD(CURDATE(), INTERVAL 20 DAY),  17.50, 35,  'Sadia',                     DATE_SUB(CURDATE(), INTERVAL 6 DAY)),
(33, 20, 'CS-2026-001', DATE_ADD(CURDATE(), INTERVAL 10 DAY),  26.00, 18,  'Marfrig',                   DATE_SUB(CURDATE(), INTERVAL 14 DAY)),

-- Lotes extras (validade variada)
(34, 1,  'LT-2026-003', DATE_ADD(CURDATE(), INTERVAL 35 DAY),  4.40,  60,  'Distribuidora Piracanjuba', DATE_SUB(CURDATE(), INTERVAL 3 DAY)),
(35, 3,  'IO-2026-003', DATE_ADD(CURDATE(), INTERVAL 28 DAY),  3.00,  45,  'Danone Brasil',             DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
(36, 9,  'CC-2026-003', DATE_ADD(CURDATE(), INTERVAL 150 DAY), 7.60,  75,  'Coca-Cola FEMSA',           CURDATE()),
(37, 17, 'PC-2026-003', DATE_ADD(CURDATE(), INTERVAL 40 DAY),  63.50, 20,  'JBS Frigoríficos',          CURDATE()),
(38, 5,  'AR-2026-003', DATE_ADD(CURDATE(), INTERVAL 300 DAY), 19.50, 50,  'Cerealista União',          DATE_SUB(CURDATE(), INTERVAL 2 DAY)),
(39, 11, 'AM-2026-003', DATE_ADD(CURDATE(), INTERVAL 400 DAY), 1.85,  150, 'Crystal Água',              DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
(40, 18, 'PF-2026-003', DATE_ADD(CURDATE(), INTERVAL 45 DAY),  14.20, 30,  'Seara Alimentos',           CURDATE());

-- ============================================================
-- MOVIMENTAÇÕES (espalhadas nos últimos 6 meses)
-- ============================================================
INSERT INTO movimentacoes_paintflow (lote_id, tipo, quantidade, observacao, usuario_id, criado_em) VALUES
-- 6 meses atrás
(8,  'E', 100, 'Entrada lote Arroz', 1, DATE_SUB(NOW(), INTERVAL 60 DAY)),
(10, 'E', 70,  'Entrada lote Feijão', 1, DATE_SUB(NOW(), INTERVAL 45 DAY)),
(22, 'E', 80,  'Entrada lote Detergente', 1, DATE_SUB(NOW(), INTERVAL 50 DAY)),
(25, 'E', 55,  'Entrada lote Sabão em Pó', 1, DATE_SUB(NOW(), INTERVAL 35 DAY)),
(21, 'E', 80,  'Entrada lote Cerveja', 1, DATE_SUB(NOW(), INTERVAL 40 DAY)),

-- 5 meses atrás
(12, 'E', 90,  'Entrada lote Macarrão', 1, DATE_SUB(NOW(), INTERVAL 30 DAY)),
(13, 'E', 50,  'Entrada lote Farinha', 1, DATE_SUB(NOW(), INTERVAL 40 DAY)),
(15, 'E', 150, 'Entrada lote Coca-Cola', 1, DATE_SUB(NOW(), INTERVAL 30 DAY)),
(8,  'S', 20,  'Saída para loja Central', 1, DATE_SUB(NOW(), INTERVAL 38 DAY)),
(10, 'S', 15,  'Saída para loja Oeste', 1, DATE_SUB(NOW(), INTERVAL 35 DAY)),

-- 4 meses atrás
(1,  'E', 120, 'Entrada lote Leite', 1, DATE_SUB(NOW(), INTERVAL 25 DAY)),
(3,  'E', 45,  'Entrada lote Queijo', 1, DATE_SUB(NOW(), INTERVAL 27 DAY)),
(5,  'E', 30,  'Entrada lote Iogurte', 1, DATE_SUB(NOW(), INTERVAL 32 DAY)),
(15, 'S', 30,  'Saída para restaurante', 1, DATE_SUB(NOW(), INTERVAL 22 DAY)),
(22, 'S', 15,  'Saída para filial Norte', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(24, 'E', 40,  'Entrada lote Desinfetante', 1, DATE_SUB(NOW(), INTERVAL 25 DAY)),

-- 3 meses atrás
(17, 'E', 70,  'Entrada lote Suco', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(20, 'E', 120, 'Entrada lote Cerveja novo', 1, DATE_SUB(NOW(), INTERVAL 15 DAY)),
(7,  'E', 35,  'Entrada lote Manteiga', 1, DATE_SUB(NOW(), INTERVAL 15 DAY)),
(27, 'E', 25,  'Entrada lote Picanha', 1, DATE_SUB(NOW(), INTERVAL 7 DAY)),
(10, 'S', 10,  'Saída para loja Centro', 1, DATE_SUB(NOW(), INTERVAL 18 DAY)),
(8,  'S', 15,  'Saída para atacado', 1, DATE_SUB(NOW(), INTERVAL 12 DAY)),

-- 2 meses atrás
(29, 'E', 60,  'Entrada lote Peito de Frango', 1, DATE_SUB(NOW(), INTERVAL 12 DAY)),
(31, 'E', 20,  'Entrada lote Linguiça', 1, DATE_SUB(NOW(), INTERVAL 22 DAY)),
(2,  'E', 80,  'Entrada lote Leite novo', 1, DATE_SUB(NOW(), INTERVAL 10 DAY)),
(4,  'E', 60,  'Entrada lote Queijo novo', 1, DATE_SUB(NOW(), INTERVAL 8 DAY)),
(6,  'E', 90,  'Entrada lote Iogurte novo', 1, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(15, 'S', 25,  'Saída para evento', 1, DATE_SUB(NOW(), INTERVAL 6 DAY)),
(20, 'S', 20,  'Saída para bar parceiro', 1, DATE_SUB(NOW(), INTERVAL 8 DAY)),

-- 1 mês atrás
(9,  'E', 80,  'Entrada lote Arroz novo', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(11, 'E', 55,  'Entrada lote Feijão novo', 1, DATE_SUB(NOW(), INTERVAL 15 DAY)),
(14, 'E', 40,  'Entrada lote Farinha novo', 1, DATE_SUB(NOW(), INTERVAL 10 DAY)),
(16, 'E', 100, 'Entrada lote Coca-Cola novo', 1, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(23, 'E', 60,  'Entrada lote Detergente novo', 1, DATE_SUB(NOW(), INTERVAL 10 DAY)),
(26, 'E', 30,  'Entrada lote Amaciante', 1, DATE_SUB(NOW(), INTERVAL 18 DAY)),
(8,  'S', 30,  'Saída grande para supermercado', 1, DATE_SUB(NOW(), INTERVAL 5 DAY)),

-- Últimos dias
(18, 'E', 40,  'Entrada lote Suco novo', 1, DATE_SUB(NOW(), INTERVAL 35 DAY)),
(19, 'E', 200, 'Entrada Água Mineral', 1, DATE_SUB(NOW(), INTERVAL 10 DAY)),
(28, 'E', 15,  'Entrada lote Picanha novo', 1, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(30, 'E', 40,  'Entrada lote Frango novo', 1, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(32, 'E', 35,  'Entrada lote Linguiça nova', 1, DATE_SUB(NOW(), INTERVAL 6 DAY)),
(33, 'E', 18,  'Entrada lote Costela', 1, DATE_SUB(NOW(), INTERVAL 14 DAY)),
(34, 'E', 60,  'Entrada lote Leite fresco', 1, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(35, 'E', 45,  'Entrada lote Iogurte fresco', 1, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(36, 'E', 75,  'Entrada lote Coca-Cola extra', 1, NOW()),
(37, 'E', 20,  'Entrada lote Picanha premium', 1, NOW()),
(38, 'E', 50,  'Entrada lote Arroz premium', 1, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(39, 'E', 150, 'Entrada Água Mineral caixa', 1, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(40, 'E', 30,  'Entrada lote Frango extra', 1, NOW()),

-- Saídas recentes
(1,  'S', 40,  'Saída para loja principal', 1, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(3,  'S', 15,  'Saída para padaria', 1, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(15, 'S', 50,  'Saída grande para evento', 1, NOW()),
(17, 'S', 20,  'Saída lote Suco', 1, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(27, 'S', 5,   'Saída churrasqueiro', 1, NOW()),
(29, 'S', 15,  'Saída restaurante', 1, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(20, 'S', 15,  'Saída bar', 1, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(12, 'S', 20,  'Saída mercadinho', 1, DATE_SUB(NOW(), INTERVAL 4 DAY)),
(6,  'S', 25,  'Saída padaria centro', 1, NOW()),
(22, 'S', 10,  'Saída filial sul', 1, DATE_SUB(NOW(), INTERVAL 2 DAY));

-- ============================================================
-- ALERTAS
-- ============================================================
INSERT INTO alertas_paintflow (tipo, referencia_id, mensagem, lido) VALUES
('vencimento', 5,  'Lote IO-2026-001 (Iogurte Natural) VENCIDO há 2 dias', 0),
('vencimento', 31, 'Lote LG-2026-001 (Linguiça Toscana) VENCIDO há 1 dia', 0),
('vencimento', 3,  'Lote QJ-2026-001 (Queijo Mussarela) vence em 3 dias', 0),
('vencimento', 1,  'Lote LT-2026-001 (Leite Integral) vence em 5 dias', 0),
('vencimento', 27, 'Lote PC-2026-001 (Picanha Bovina) vence em 8 dias', 0),
('ruptura',    4,  'Manteiga sem Sal abaixo do estoque mínimo', 0),
('critico',    33, 'Lote CS-2026-001 (Costela Suína) vence em 10 dias — estoque alto', 0);
