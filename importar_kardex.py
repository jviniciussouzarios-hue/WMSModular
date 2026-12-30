#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
WMSModular :: Importador KARDEX ALMOX.xlsx  v2.0
================================================
Estrutura real do arquivo (linha 1 = headers):

  [0]  Filial            [1]  Produto (SKU)    [2]  Armazem
  [3]  Saldo Atual       [4]  Sld.Atu.         [5]  C Unitario
  [6]  Sld.Atu.2a M      [7]  Cus.Uni.2a M     (mês -1)
  [8]  Sld.Atu.3a M      [9]  Cus.Uni.3a M     (mês -2)
  [10] Sld.Atu.4a M      [11] Cus.Uni.4a M     (mês -3)
  [12] Sld.Atu.5a M      [13] Cus.Uni.5a M     (mês -4)
  [14] Empenho           [16] DT.Ult.Saida
  [17] Qtd. Reserva      [18] Endereco
  [29] Status Sld        [35] Tipo Armazem
  [46] Ident.Export      [47] Tp.Bloqueio
  [50] Dt Movimento

Novidades v2.0:
  - Captura histórico mensal de custo (2a M a 5a M)
  - Gera INSERT em historico_custo_paintflow
  - Usa DT.Ult.Saida para registrar movimentação de saída
  - Atualiza dt_ultima_saida em lotes_paintflow

Uso:
  python importar_kardex.py "KARDEX ALMOX.xlsx"
"""

import argparse, sys, os, re
from datetime import datetime, date
from dateutil.relativedelta import relativedelta
from pathlib import Path

sys.stdout.reconfigure(encoding='utf-8')

try:
    import openpyxl
except ImportError:
    print("ERRO: pip install openpyxl")
    sys.exit(1)

try:
    from dateutil.relativedelta import relativedelta
    HAS_DATEUTIL = True
except ImportError:
    HAS_DATEUTIL = False
    print("AVISO: pip install python-dateutil  (usado para calculo de meses)")

INPUT_FILE  = "KARDEX ALMOX.xlsx"
OUTPUT_FILE = "import_kardex_real.sql"

# Data-base do relatório (mês atual do Kardex = mes em que o arquivo foi gerado)
# 2a M = mês -1, 3a M = mês -2, etc.
# Assume que o arquivo foi gerado em Abril/2026
DATA_RELATORIO = date(2026, 4, 1)   # ajuste se necessário

def mes_offset(base: date, meses_atras: int) -> date:
    """Retorna o primeiro dia do mês N meses antes."""
    if HAS_DATEUTIL:
        return (base - relativedelta(months=meses_atras)).replace(day=1)
    # fallback manual
    m = base.month - meses_atras
    y = base.year
    while m <= 0:
        m += 12
        y -= 1
    return date(y, m, 1)

# Períodos históricos
PERIODOS = {
    0: mes_offset(DATA_RELATORIO, 0),   # Mês atual    (1a M / Saldo Atual)
    1: mes_offset(DATA_RELATORIO, 1),   # Mês -1       (2a M)
    2: mes_offset(DATA_RELATORIO, 2),   # Mês -2       (3a M)
    3: mes_offset(DATA_RELATORIO, 3),   # Mês -3       (4a M)
    4: mes_offset(DATA_RELATORIO, 4),   # Mês -4       (5a M)
}

# Índices das colunas no Excel
# (saldo_idx, custo_idx, offset_meses)
HISTORICO_COLS = [
    (3,  5,  0),   # Saldo Atual  + C Unitario   → mês atual
    (6,  7,  1),   # Sld.Atu.2a M + Cus.Uni.2a M → mês -1
    (8,  9,  2),   # Sld.Atu.3a M + Cus.Uni.3a M → mês -2
    (10, 11, 3),   # Sld.Atu.4a M + Cus.Uni.4a M → mês -3
    (12, 13, 4),   # Sld.Atu.5a M + Cus.Uni.5a M → mês -4
]

# ── Helpers ──────────────────────────────────────────────────
def esc(v):
    if v is None or str(v).strip() in ('', 'None', 'nan', 'NaT'):
        return 'NULL'
    s = str(v).strip().replace("\\", "\\\\").replace("'", "\\'")
    return f"'{s}'"

def esc_num(v, d=6):
    try:
        n = float(str(v).replace(',', '.'))
        return f"{n:.{d}f}"
    except:
        return '0.000000'

def esc_num2(v):
    return esc_num(v, 2)

def esc_int(v):
    try:
        return str(max(int(float(str(v).replace(',', '.'))), 0))
    except:
        return '0'

def esc_date(v):
    if v is None:
        return 'NULL'
    if isinstance(v, (datetime, date)):
        return f"'{v.strftime('%Y-%m-%d')}'"
    s = str(v).strip()
    if re.match(r'^\s*/\s*/\s*$', s) or s in ('', 'None', 'NaT'):
        return 'NULL'
    for fmt in ('%Y-%m-%d %H:%M:%S', '%d/%m/%Y', '%Y-%m-%d', '%d.%m.%Y'):
        try:
            return f"'{datetime.strptime(s, fmt).strftime('%Y-%m-%d')}'"
        except:
            pass
    return 'NULL'

def cell(row, idx):
    if idx >= len(row) or row[idx] is None:
        return None
    s = str(row[idx]).strip()
    if re.match(r'^\s*/\s*/\s*$', s) or s in ('', 'None', 'nan', ':  :'):
        return None
    return s

def to_status(v):
    s = str(v).lower() if v else ''
    if any(x in s for x in ['bloq', 'blq', 'block']): return 'bloqueado'
    if any(x in s for x in ['quaren', 'insp']):        return 'quarentena'
    if any(x in s for x in ['venc', 'exp']):           return 'vencido'
    return 'liberado'

# ── Leitura ──────────────────────────────────────────────────
def ler(caminho):
    print(f"Lendo: {caminho}")
    wb = openpyxl.load_workbook(caminho, read_only=True, data_only=True)
    ws = wb[wb.sheetnames[0]]
    rows = list(ws.iter_rows(values_only=True))
    wb.close()
    print(f"  {len(rows)} linhas  |  {len(rows[0]) if rows else 0} colunas")
    print(f"  Periodos historicos:")
    for offset, periodo in PERIODOS.items():
        label = "Atual" if offset == 0 else f"{offset+1}a M (-{offset} mes)"
        print(f"    [{offset}] {label:<30} => {periodo.strftime('%Y-%m')}")
    return rows

# ── Processamento ─────────────────────────────────────────────
def processar(rows):
    produtos     = {}   # sku -> dict
    lotes        = []
    localizacoes = {}   # (filial, armazem, posicao) -> dict
    historico    = {}   # (sku, periodo) -> {saldo, custo}
    saidas       = []   # {sku, dt_ultima_saida, cod_lote}
    ignorados    = 0

    for ri, row in enumerate(rows[1:], start=2):
        sku = cell(row, 1)
        if not sku:
            ignorados += 1
            continue

        filial   = cell(row, 0)  or '1'
        armazem  = cell(row, 2)  or 'ARM-A'
        posicao  = cell(row, 18)
        categ    = cell(row, 35)
        qtd      = cell(row, 3)  or '0'
        custo    = cell(row, 5)  or '0'
        empenho  = cell(row, 14) or '0'
        reserva  = cell(row, 17) or '0'
        status   = cell(row, 29)
        blq      = cell(row, 47)
        ident    = cell(row, 46)
        dt_ent   = row[50] if 50 < len(row) else None
        dt_saida = row[16] if 16 < len(row) else None  # DT.Ult.Saida

        # Ignorar linha sem saldo E sem empenho E sem reserva
        if esc_int(qtd) == '0' and esc_int(empenho) == '0' and esc_int(reserva) == '0':
            ignorados += 1
            continue

        # ── Produto ──────────────────────────────────────────
        if sku not in produtos:
            produtos[sku] = {
                'sku': sku, 'nome': sku,
                'categoria': categ, 'ident': ident, 'custo': custo,
            }
        else:
            if ident and not produtos[sku]['ident']:
                produtos[sku]['ident'] = ident
            if categ and not produtos[sku]['categoria']:
                produtos[sku]['categoria'] = categ

        # ── Localização ──────────────────────────────────────
        chave = (filial, armazem, posicao)
        if chave not in localizacoes:
            localizacoes[chave] = {'filial': filial, 'armazem': armazem, 'posicao': posicao}

        # ── Lote ─────────────────────────────────────────────
        cod_lote = f"KAR-{sku[:20]}-R{ri}"
        dt_saida_val = esc_date(dt_saida)

        lotes.append({
            'sku': sku, 'cod_lote': cod_lote,
            'dt_entrada': dt_ent, 'dt_ultima_saida': dt_saida,
            'qtd': qtd, 'empenho': empenho, 'reserva': reserva,
            'custo': custo, 'status': to_status(status), 'bloqueio': blq,
            'loc': chave,
        })

        # ── Histórico mensal ─────────────────────────────────
        for (saldo_idx, custo_idx, offset) in HISTORICO_COLS:
            saldo_h = cell(row, saldo_idx)
            custo_h = cell(row, custo_idx)
            if saldo_h is None and custo_h is None:
                continue
            saldo_f = float(saldo_h.replace(',', '.')) if saldo_h else 0.0
            custo_f = float(custo_h.replace(',', '.')) if custo_h else 0.0
            if saldo_f == 0.0 and custo_f == 0.0:
                continue
            periodo = PERIODOS[offset]
            chave_h = (sku, periodo)
            if chave_h not in historico:
                historico[chave_h] = {'saldo': saldo_f, 'custo': custo_f}
            else:
                # Acumular saldo se o mesmo SKU aparecer em múltiplos armazéns
                historico[chave_h]['saldo'] += saldo_f
                # Custo = média ponderada
                h = historico[chave_h]
                total_saldo = h['saldo']
                if total_saldo > 0:
                    h['custo'] = custo_f  # usa custo mais recente (simplificado)

        # ── Última saída ─────────────────────────────────────
        dt_saida_parsed = esc_date(dt_saida)
        if dt_saida_parsed != 'NULL':
            saidas.append({'sku': sku, 'cod_lote': cod_lote, 'dt': dt_saida})

    print(f"\nResultado:")
    print(f"  Ignorados:         {ignorados}")
    print(f"  Produtos:          {len(produtos)}")
    print(f"  Localizacoes:      {len(localizacoes)}")
    print(f"  Lotes:             {len(lotes)}")
    print(f"  Historico mensal:  {len(historico)} registros")
    print(f"  Ultimas saidas:    {len(saidas)} registros")
    return produtos, localizacoes, lotes, historico, saidas

# ── Geração SQL ───────────────────────────────────────────────
def gerar_sql(produtos, localizacoes, lotes, historico, saidas):
    agora = datetime.now().strftime('%Y-%m-%d %H:%M:%S')
    W = open(OUTPUT_FILE, 'w', encoding='utf-8')
    def w(s): W.write(s + '\n')

    w(f"""-- ============================================================
-- WMSModular :: Import Real — KARDEX ALMOX  v2.0
-- Gerado: {agora}
-- Produtos: {len(produtos)} | Lotes: {len(lotes)}
-- Historico mensal: {len(historico)} | Ultimas saidas: {len(saidas)}
-- ============================================================
SET NAMES utf8mb4;
SET foreign_key_checks = 0;
SET sql_mode = '';
""")

    # ── TRANSACAO 1: Produtos + Localizações ─────────────────
    w("START TRANSACTION; -- Passo 1: Produtos e Localizacoes\n")

    for i in range(0, len(produtos), 500):
        bloco = list(produtos.values())[i:i+500]
        w("INSERT INTO `produtos_paintflow`")
        w("  (`sku`,`nome`,`ean13`,`categoria`,`unidade`,`unidade_2`,`fator_conversao_um2`,")
        w("   `ident_export`,`estoque_min`,`valor_referencia`,`ativo`,`criado_em`)")
        w("VALUES")
        vals = []
        for p in bloco:
            vals.append(
                f"  ({esc(p['sku'])}, {esc(p['nome'])}, NULL, "
                f"{esc(p['categoria'])}, 'UN', NULL, NULL, "
                f"{esc(p['ident'])}, 0, {esc_num2(p['custo'])}, 1, NOW())"
            )
        w(",\n".join(vals))
        w("ON DUPLICATE KEY UPDATE")
        w("  `categoria`    = IF(VALUES(`categoria`) IS NOT NULL, VALUES(`categoria`), `categoria`),")
        w("  `ident_export` = IF(VALUES(`ident_export`) IS NOT NULL, VALUES(`ident_export`), `ident_export`);")
        w("")

    for i in range(0, len(localizacoes), 200):
        bloco = list(localizacoes.values())[i:i+200]
        w("INSERT IGNORE INTO `localizacoes_paintflow`")
        w("  (`filial`,`armazem`,`tipo`,`rua`,`prateleira`,`posicao`,`ativo`,`criado_em`)")
        w("VALUES")
        vals = []
        for loc in bloco:
            vals.append(
                f"  ({esc(loc['filial'])}, {esc(loc['armazem'])}, "
                f"'chao', NULL, NULL, {esc(loc['posicao'])}, 1, NOW())"
            )
        w(",\n".join(vals) + ";")
        w("")

    w("COMMIT; -- Passo 1 OK\n")

    # ── TRANSACAO 2: Lotes ───────────────────────────────────
    w("START TRANSACTION; -- Passo 2: Lotes\n")

    for i in range(0, len(lotes), 200):
        bloco = lotes[i:i+200]
        w("INSERT IGNORE INTO `lotes_paintflow`")
        w("  (`produto_id`,`cod_lote`,`validade`,`data_entrada`,`dt_ultima_saida`,")
        w("   `qtd_atual`,`qtd_empenho`,`qtd_reserva`,")
        w("   `valor_compra`,`fornecedor`,`status_saldo`,`tipo_bloqueio`,")
        w("   `localizacao_id`,`ativo`,`criado_em`)")
        w("VALUES")
        vals = []
        for lt in bloco:
            loc = lt['loc']
            pc  = f"AND posicao={esc(loc[2])}" if loc[2] else "AND posicao IS NULL"
            loc_sub = (
                f"(SELECT id FROM localizacoes_paintflow "
                f"WHERE filial={esc(loc[0])} AND armazem={esc(loc[1])} {pc} LIMIT 1)"
            )
            dt_e = esc_date(lt['dt_entrada'])
            dt_s = esc_date(lt['dt_ultima_saida'])
            if dt_e == 'NULL':
                dt_e = f"'{datetime.today().strftime('%Y-%m-%d')}'"
            vals.append(
                f"  ((SELECT id FROM produtos_paintflow WHERE sku={esc(lt['sku'])} LIMIT 1),\n"
                f"   {esc(lt['cod_lote'])}, '2099-12-31', {dt_e}, {dt_s},\n"
                f"   {esc_int(lt['qtd'])}, {esc_int(lt['empenho'])}, {esc_int(lt['reserva'])},\n"
                f"   {esc_num2(lt['custo'])}, NULL, '{lt['status']}', {esc(lt['bloqueio'])},\n"
                f"   {loc_sub}, 1, NOW())"
            )
        w(",\n".join(vals) + ";")
        w("")

    # Movimentação de abertura
    w("""INSERT IGNORE INTO `movimentacoes_paintflow`
  (`lote_id`,`tipo`,`quantidade`,`observacao`,`usuario_id`,`criado_em`)
SELECT l.id, 'E', l.qtd_atual,
       'Saldo abertura KARDEX ALMOX',
       1, NOW()
FROM   lotes_paintflow l
WHERE  l.criado_em >= DATE_SUB(NOW(), INTERVAL 10 MINUTE)
  AND  l.qtd_atual > 0
  AND  NOT EXISTS (
         SELECT 1 FROM movimentacoes_paintflow m
         WHERE m.lote_id = l.id AND m.observacao LIKE 'Saldo abertura%'
       );
""")

    # Movimentações de SAÍDA (DT.Ult.Saida)
    if saidas:
        w("-- Saidas historicas (DT.Ult.Saida do Kardex)")
        for i in range(0, len(saidas), 200):
            bloco = saidas[i:i+200]
            w("INSERT IGNORE INTO `movimentacoes_paintflow`")
            w("  (`lote_id`,`tipo`,`quantidade`,`observacao`,`usuario_id`,`criado_em`)")
            w("VALUES")
            vals = []
            for s in bloco:
                dt = esc_date(s['dt'])
                if dt == 'NULL':
                    continue
                vals.append(
                    f"  ((SELECT id FROM lotes_paintflow WHERE cod_lote={esc(s['cod_lote'])} LIMIT 1),\n"
                    f"   'S', 0, 'Ultima saida registrada no Kardex ALMOX', 1, {dt})"
                )
            if vals:
                w(",\n".join(vals) + ";")
                w("")

    w("COMMIT; -- Passo 2 OK\n")

    # ── TRANSACAO 3: Histórico de Custo ──────────────────────
    w("START TRANSACTION; -- Passo 3: Historico mensal de custo\n")

    hist_list = list(historico.items())
    for i in range(0, len(hist_list), 500):
        bloco = hist_list[i:i+500]
        w("INSERT INTO `historico_custo_paintflow`")
        w("  (`produto_id`,`periodo`,`saldo`,`custo_unitario`,`valor_total`,`origem`,`criado_em`)")
        w("VALUES")
        vals = []
        for (sku, periodo), h in bloco:
            saldo   = h['saldo']
            custo   = h['custo']
            vtotal  = round(saldo * custo, 2)
            vals.append(
                f"  ((SELECT id FROM produtos_paintflow WHERE sku={esc(sku)} LIMIT 1),\n"
                f"   '{periodo.strftime('%Y-%m-%d')}', {saldo:.4f}, {custo:.6f},\n"
                f"   {vtotal:.2f}, 'KARDEX_ALMOX', NOW())"
            )
        w(",\n".join(vals))
        w("ON DUPLICATE KEY UPDATE")
        w("  `saldo`          = VALUES(`saldo`),")
        w("  `custo_unitario` = VALUES(`custo_unitario`),")
        w("  `valor_total`    = VALUES(`valor_total`);")
        w("")

    w("COMMIT; -- Passo 3 OK\n")
    w("SET foreign_key_checks = 1;\n")

    # ── Validação ─────────────────────────────────────────────
    w("""-- ============================================================
-- VALIDACAO FINAL
-- ============================================================
SELECT
  (SELECT COUNT(*) FROM produtos_paintflow)                   AS produtos,
  (SELECT COUNT(*) FROM lotes_paintflow WHERE qtd_atual > 0)  AS lotes_com_saldo,
  (SELECT COALESCE(SUM(qtd_atual),0) FROM lotes_paintflow)    AS saldo_total_un,
  (SELECT COALESCE(ROUND(SUM(qtd_atual*valor_compra),2),0)
   FROM lotes_paintflow)                                      AS valor_total_R$,
  (SELECT COUNT(*) FROM historico_custo_paintflow)            AS registros_historico,
  (SELECT COUNT(DISTINCT periodo) FROM historico_custo_paintflow) AS meses_historico;

-- Historico de custo: resumo por periodo
SELECT
  periodo,
  COUNT(DISTINCT produto_id)         AS produtos,
  ROUND(SUM(saldo), 0)               AS saldo_total,
  ROUND(SUM(valor_total), 2)         AS valor_total_R$
FROM historico_custo_paintflow
GROUP BY periodo
ORDER BY periodo DESC;
""")

    W.close()
    sz = os.path.getsize(OUTPUT_FILE)
    print(f"\nSQL gerado: {OUTPUT_FILE}  ({sz:,} bytes)")

# ── Main ─────────────────────────────────────────────────────
def main():
    global INPUT_FILE, OUTPUT_FILE, DATA_RELATORIO, PERIODOS
    parser = argparse.ArgumentParser(description="Converte um Kardex em SQL para o WMSModular.")
    parser.add_argument("input", nargs="?", default=INPUT_FILE)
    parser.add_argument("--output", default=OUTPUT_FILE,
                        help="Caminho do SQL gerado")
    parser.add_argument("--report-date", type=date.fromisoformat, default=DATA_RELATORIO,
                        help="Data de referencia do relatorio (AAAA-MM-DD)")
    args = parser.parse_args()
    INPUT_FILE, OUTPUT_FILE, DATA_RELATORIO = args.input, args.output, args.report_date
    if Path(INPUT_FILE).resolve() == Path(OUTPUT_FILE).resolve():
        parser.error("O arquivo de entrada e a saida devem ser diferentes.")
    PERIODOS = {offset: mes_offset(DATA_RELATORIO, offset) for offset in range(5)}
    print("=" * 60)
    print("  WMSModular :: Importador KARDEX ALMOX  v2.0")
    print("=" * 60)
    if not Path(INPUT_FILE).exists():
        print(f"\nARQUIVO NAO ENCONTRADO: {INPUT_FILE}")
        sys.exit(1)
    rows = ler(INPUT_FILE)
    prods, locs, lotes, historico, saidas = processar(rows)
    if not prods:
        print("\nERRO: Nenhum produto extraido.")
        sys.exit(1)
    gerar_sql(prods, locs, lotes, historico, saidas)
    print("\n" + "=" * 60)
    print("  Importar no banco:")
    print(f'  mysql -u USUARIO -p BANCO < "{OUTPUT_FILE}"')
    print("=" * 60)

if __name__ == "__main__":
    main()
