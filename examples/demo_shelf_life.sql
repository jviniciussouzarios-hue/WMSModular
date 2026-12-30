-- Optional fictional shelf-life scenarios. Run ONLY in a new demo database.
-- The Kardex importer intentionally uses a sentinel when expiry is unavailable.
-- All affected rows must belong to the generated DEMO-* products and KAR-DEMO-* lots.
UPDATE produtos_paintflow
SET nome = CASE sku
    WHEN 'DEMO-001' THEN 'Cafe torrado (demo)'
    WHEN 'DEMO-002' THEN 'Leite UHT (demo)'
    WHEN 'DEMO-003' THEN 'Caixa de transporte (demo)'
    WHEN 'DEMO-004' THEN 'Sabonete liquido (demo)'
    WHEN 'DEMO-005' THEN 'Biscoito integral (demo)'
    WHEN 'DEMO-006' THEN 'Detergente (demo)'
    WHEN 'DEMO-007' THEN 'Embalagem de papel (demo)'
    WHEN 'DEMO-008' THEN 'Iogurte (demo)'
    ELSE nome END,
    estoque_min = CASE WHEN sku IN ('DEMO-004','DEMO-008') THEN 50 ELSE 20 END
WHERE sku IN ('DEMO-001','DEMO-002','DEMO-003','DEMO-004','DEMO-005','DEMO-006','DEMO-007','DEMO-008');

UPDATE lotes_paintflow l
JOIN produtos_paintflow p ON p.id = l.produto_id
SET l.validade = CASE
    WHEN p.sku = 'DEMO-008' THEN DATE_SUB(CURRENT_DATE, INTERVAL 4 DAY)
    WHEN p.sku = 'DEMO-001' THEN DATE_ADD(CURRENT_DATE, INTERVAL 6 DAY)
    WHEN p.sku = 'DEMO-002' THEN DATE_ADD(CURRENT_DATE, INTERVAL 16 DAY)
    WHEN p.sku = 'DEMO-004' THEN DATE_ADD(CURRENT_DATE, INTERVAL 25 DAY)
    WHEN p.sku = 'DEMO-005' THEN DATE_ADD(CURRENT_DATE, INTERVAL 70 DAY)
    WHEN p.sku = 'DEMO-006' THEN DATE_ADD(CURRENT_DATE, INTERVAL 120 DAY)
    ELSE '2099-12-31' END
WHERE p.sku IN ('DEMO-001','DEMO-002','DEMO-003','DEMO-004','DEMO-005','DEMO-006','DEMO-007','DEMO-008')
  AND l.cod_lote LIKE 'KAR-DEMO-%';
