<?php
/** @var float $valorEstoque */
/** @var float $valorRisco */
/** @var array $ruptura */
/** @var int $qtdItens */
/** @var array $porCategoria */
/** @var array $topProdutos */
/** @var array $consumoMensal */
/** @var array $produtosRuptura */
/** @var array $lotesVencendo */
/** @var array $lotesVencidos */
/** @var array $ultimasMov */
/** @var array $movResumo */
/** @var string $filtro_de */
/** @var string $filtro_ate */
$hoje = date('Y-m-d');
$isHoje = ($filtro_de === $hoje && $filtro_ate === $hoje);
?>

<!-- DATE FILTER BAR -->
<div class="filter-bar" id="dashFilterBar">
    <div class="filter-bar-left">
        <span class="filter-bar-label">📅 Período</span>
        <form method="GET" action="/WMSModular/" class="filter-form" id="filterForm">
            <input type="hidden" name="page" value="dashboard">
            <input type="hidden" name="drill_level" id="drill_level" value="<?= htmlspecialchars($drill_level ?? 'auto') ?>">
            <div class="filter-dates">
                <div class="filter-field">
                    <label for="filtro_de">De</label>
                    <input type="date" id="filtro_de" name="de" value="<?= $filtro_de ?>" class="form-control form-control-sm" max="<?= $hoje ?>">
                </div>
                <div class="filter-field">
                    <label for="filtro_ate">Até</label>
                    <input type="date" id="filtro_ate" name="ate" value="<?= $filtro_ate ?>" class="form-control form-control-sm" max="<?= $hoje ?>">
                </div>
                <button type="submit" class="btn btn-primary btn-sm" id="btnFiltrar">
                    🔍 Filtrar
                </button>
                <button type="button" class="btn btn-secondary btn-sm" id="btnFiltrarHoje2">
                    Hoje
                </button>
            </div>
        </form>
    </div>
    <div class="filter-bar-right">
        <div class="filter-presets">
            <button type="button" class="btn btn-sm filter-preset <?= $isHoje ? 'active' : '' ?>" data-range="hoje" id="btnHoje">Hoje</button>
            <button type="button" class="btn btn-sm filter-preset <?= ($filtro_de === date('Y-m-d', strtotime('-6 days')) && $filtro_ate === $hoje) ? 'active' : '' ?>" data-range="7d" id="btn7d">7 dias</button>
            <button type="button" class="btn btn-sm filter-preset <?= ($filtro_de === date('Y-m-d', strtotime('-29 days')) && $filtro_ate === $hoje) ? 'active' : '' ?>" data-range="30d" id="btn30d">30 dias</button>
            <button type="button" class="btn btn-sm filter-preset <?= ($filtro_de === date('Y-m-d', strtotime('-89 days')) && $filtro_ate === $hoje) ? 'active' : '' ?>" data-range="90d" id="btn90d">90 dias</button>
            <button type="button" class="btn btn-sm filter-preset" data-range="all" id="btnTudo">Tudo</button>
        </div>
    </div>
</div>

<!-- KPI CARDS -->
<div class="kpi-grid">
    <div class="kpi-card accent">
        <div class="kpi-icon">💰</div>
        <div class="kpi-info">
            <div class="kpi-label">Valor em Estoque</div>
            <div class="kpi-value" data-countup="<?= $valorEstoque ?>" data-currency="true">R$ 0,00</div>
            <div class="kpi-sub"><?= number_format($qtdItens, 0, ',', '.') ?> itens em <?= count($topProdutos) ?> SKUs</div>
        </div>
    </div>

    <div class="kpi-card danger">
        <div class="kpi-icon">⚠️</div>
        <div class="kpi-info">
            <div class="kpi-label">Valor em Risco</div>
            <div class="kpi-value" data-countup="<?= $valorRisco ?>" data-currency="true">R$ 0,00</div>
            <div class="kpi-sub">Vencendo em até 30 dias</div>
        </div>
    </div>

    <div class="kpi-card warning">
        <div class="kpi-icon">📉</div>
        <div class="kpi-info">
            <div class="kpi-label">Ruptura de Estoque</div>
            <div class="kpi-value"><?= number_format($ruptura['pct'], 2, ',', '.') ?>%</div>
            <div class="kpi-sub"><?= $ruptura['ruptura'] ?> de <?= $ruptura['total'] ?> produtos</div>
        </div>
    </div>

    <div class="kpi-card success">
        <div class="kpi-icon">📦</div>
        <div class="kpi-info">
            <div class="kpi-label">Total em Estoque</div>
            <div class="kpi-value" data-countup="<?= $qtdItens ?>"><?= number_format($qtdItens, 0, ',', '.') ?></div>
            <div class="kpi-sub">Unidades disponíveis</div>
        </div>
    </div>
</div>

<!-- MOVEMENT SUMMARY STRIP (filtered) -->
<div class="mov-summary-strip">
    <div class="mov-summary-item">
        <span class="mov-summary-icon entrada">↓</span>
        <div class="mov-summary-info">
            <span class="mov-summary-value"><?= number_format($movResumo['total_entradas'] ?? 0, 0, ',', '.') ?></span>
            <span class="mov-summary-label">Entradas (<?= (int)($movResumo['count_entradas'] ?? 0) ?> mov)</span>
        </div>
    </div>
    <div class="mov-summary-item">
        <span class="mov-summary-icon saida">↑</span>
        <div class="mov-summary-info">
            <span class="mov-summary-value"><?= number_format($movResumo['total_saidas'] ?? 0, 0, ',', '.') ?></span>
            <span class="mov-summary-label">Saídas (<?= (int)($movResumo['count_saidas'] ?? 0) ?> mov)</span>
        </div>
    </div>
    <div class="mov-summary-item">
        <span class="mov-summary-icon total">⇄</span>
        <div class="mov-summary-info">
            <span class="mov-summary-value"><?= (int)($movResumo['total_mov'] ?? 0) ?></span>
            <span class="mov-summary-label">Total de Movimentações</span>
        </div>
    </div>
    <div class="mov-summary-item">
        <span class="mov-summary-icon saldo"><?= (($movResumo['total_entradas'] ?? 0) - ($movResumo['total_saidas'] ?? 0)) >= 0 ? '▲' : '▼' ?></span>
        <div class="mov-summary-info">
            <span class="mov-summary-value <?= (($movResumo['total_entradas'] ?? 0) - ($movResumo['total_saidas'] ?? 0)) >= 0 ? 'positive' : 'negative' ?>">
                <?= number_format(abs(($movResumo['total_entradas'] ?? 0) - ($movResumo['total_saidas'] ?? 0)), 0, ',', '.') ?>
            </span>
            <span class="mov-summary-label">Saldo do Período</span>
        </div>
    </div>
</div>

<!-- DASHBOARD GRID -->
<div class="dashboard-grid">

    <!-- CONSUMO MENSAL (Chart) -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">📊 Movimentação ao Longo do Tempo</div>
            <div class="card-header-legend">
                <div style="display:inline-flex; gap: 4px; margin-right: 16px;">
                    <button type="button" class="btn btn-sm btn-secondary" onclick="doDrill('up')" title="Drill Up (Agrupar mais)" style="padding: 2px 6px;">
                        <span class="material-symbols-outlined" style="font-size:16px;">arrow_upward</span>
                    </button>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="doDrill('down')" title="Drill Down (Detalhar mais)" style="padding: 2px 6px;">
                        <span class="material-symbols-outlined" style="font-size:16px;">arrow_downward</span>
                    </button>
                </div>
                <span class="legend-dot" style="background:#3b82f6;"></span> Entradas
                <span class="legend-dot" style="background:#ef4444; margin-left:12px;"></span> Saídas
            </div>
        </div>
        <div class="card-body">
            <div class="chart-container" style="height:260px;">
                <canvas id="chartConsumo"></canvas>
            </div>
        </div>
    </div>

    <!-- DONUT POR CATEGORIA -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">🎯 Valor por Categoria</div>
        </div>
        <div class="card-body">
            <?php if (empty($porCategoria)): ?>
                <div class="empty-state">
                    <div class="empty-icon">📊</div>
                    <p>Cadastre produtos para ver o gráfico</p>
                </div>
            <?php else: ?>
            <div class="donut-container">
                <div class="donut-canvas-wrap">
                    <canvas id="chartDonut"></canvas>
                </div>
                <div class="donut-legend" id="donutLegend"></div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- TOP PRODUTOS (Full width) -->
    <div class="card full-width">
        <div class="card-header">
            <div class="card-title">🏆 Detalhamento por SKU</div>
            <span class="badge-status info"><?= count($topProdutos) ?> produtos</span>
        </div>
        <div class="card-body no-padding">
            <div class="table-wrapper" style="max-height:360px; overflow-y:auto;">
                <table class="data-table" id="tblProdutos">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Produto</th>
                            <th>Categoria</th>
                            <th>Estoque</th>
                            <th>Mínimo</th>
                            <th>Próx. Validade</th>
                            <th>Valor Estoque</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($topProdutos)): ?>
                        <tr><td colspan="8" style="text-align:center; padding:20px; color:var(--text-muted);">Nenhum produto cadastrado</td></tr>
                        <?php else: foreach ($topProdutos as $p): 
                            $estAtual = (int)($p['estoque_atual'] ?? 0);
                            $estMin   = (int)($p['estoque_min'] ?? 0);
                            $validade = $p['proxima_validade'] ?? null;
                            $diasVal  = $validade ? (int)((strtotime($validade) - strtotime('today')) / 86400) : null;
                            
                            if ($estAtual <= 0)           $status = 'danger';
                            elseif ($estAtual <= $estMin)  $status = 'warning';
                            elseif ($diasVal !== null && $diasVal <= 7) $status = 'warning';
                            else                           $status = 'ok';
                        ?>
                        <tr>
                            <td class="mono"><?= htmlspecialchars($p['sku'] ?? '—') ?></td>
                            <td class="text-primary"><?= htmlspecialchars($p['nome']) ?></td>
                            <td><?= htmlspecialchars($p['categoria'] ?? '—') ?></td>
                            <td class="mono"><?= number_format($estAtual, 0, ',', '.') ?> <?= $p['unidade'] ?? '' ?></td>
                            <td class="mono"><?= number_format($estMin, 0, ',', '.') ?></td>
                            <td class="mono"><?= $validade ? date('d/m/Y', strtotime($validade)) : '—' ?></td>
                            <td class="mono">R$ <?= number_format($p['valor_estoque'], 2, ',', '.') ?></td>
                            <td>
                                <?php if ($status === 'danger'): ?>
                                    <span class="badge-status danger">Zerado</span>
                                <?php elseif ($status === 'warning'): ?>
                                    <span class="badge-status warning">Atenção</span>
                                <?php else: ?>
                                    <span class="badge-status ok">Normal</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ÚLTIMAS MOVIMENTAÇÕES (filtered) -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">🔄 Movimentações do Período</div>
            <span class="badge-status info"><?= count($ultimasMov) ?> registros</span>
        </div>
        <div class="card-body no-padding">
            <div class="table-wrapper" style="max-height:340px; overflow-y:auto;">
                <table class="data-table" id="tblMovimentacoes">
                    <thead>
                        <tr>
                            <th>Data/Hora</th>
                            <th>Tipo</th>
                            <th>Produto</th>
                            <th>Lote</th>
                            <th>Qtd</th>
                            <th>Operador</th>
                            <th>Obs</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($ultimasMov)): ?>
                        <tr><td colspan="7" style="text-align:center; padding:24px; color:var(--text-muted);">
                            Nenhuma movimentação neste período
                        </td></tr>
                        <?php else: foreach ($ultimasMov as $m): ?>
                        <tr>
                            <td class="mono"><?= date('d/m H:i', strtotime($m['criado_em'])) ?></td>
                            <td>
                                <?php if ($m['tipo'] === 'E'): ?>
                                    <span class="badge-status ok">↓ Entrada</span>
                                <?php else: ?>
                                    <span class="badge-status danger">↑ Saída</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-primary"><?= htmlspecialchars($m['produto_nome']) ?></td>
                            <td class="mono"><?= htmlspecialchars($m['cod_lote']) ?></td>
                            <td class="mono"><?= number_format($m['quantidade'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($m['usuario_nome']) ?></td>
                            <td style="max-width:160px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="<?= htmlspecialchars($m['observacao'] ?? '') ?>"><?= htmlspecialchars($m['observacao'] ?? '—') ?></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- RUPTURA + VENCENDO -->
    <div class="card">
        <div class="card-header" style="flex-wrap:wrap;gap:10px">
            <div class="card-title">🚨 Alertas Operacionais</div>
            <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap">
                <!-- Filtros de período de alerta -->
                <?php
                $alertaPeriodo ??= 'mes';
                $alertaPeriodos = [
                    'semana'    => ['label'=>'7d',  'full'=>'Próxima semana', 'key'=>'semana'],
                    'mes'       => ['label'=>'30d', 'full'=>'Próximo mês',    'key'=>'mes'],
                    'trimestre' => ['label'=>'90d', 'full'=>'Trimestre',      'key'=>'trimestre'],
                    'semestre'  => ['label'=>'180d','full'=>'Semestre',       'key'=>'semestre'],
                    'ano'       => ['label'=>'365d','full'=>'1 Ano',          'key'=>'ano'],
                ];
                $alertasVenc ??= [];
                $mapKeyToVencKey = [
                    'semana'    => 'semana',
                    'mes'       => 'mes',
                    'trimestre' => 'trimestre',
                    'semestre'  => 'semestre',
                    'ano'       => 'ano',
                ];
                foreach ($alertaPeriodos as $key => $opt):
                    $ativo  = ($alertaPeriodo === $key) ? ' active' : '';
                    $count  = (int)($alertasVenc[$mapKeyToVencKey[$key]] ?? 0);
                    $url    = "/WMSModular/?page=dashboard&alerta_periodo={$key}&de={$filtro_de}&ate={$filtro_ate}";
                ?>
                <a href="<?= $url ?>"
                   class="gantt-filter-btn<?= $ativo ?>"
                   title="<?= $opt['full'] ?>">
                   <?= $opt['label'] ?>
                   <?php if ($count > 0): ?>
                   <span style="background:<?= $ativo ? 'rgba(255,255,255,0.3)' : 'var(--danger)' ?>;color:#fff;border-radius:9px;padding:1px 6px;font-size:10px;margin-left:2px"><?= $count ?></span>
                   <?php endif; ?>
                </a>
                <?php endforeach; ?>

                <!-- Chips de resumo -->
                <?php if (!empty($alertasVenc['vencidos'])): ?>
                <span class="badge-status danger" style="font-size:11px">
                    ⛔ <?= $alertasVenc['vencidos'] ?> vencidos
                </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Mini resumo de contagens -->
        <div style="display:flex;gap:0;border-bottom:1px solid var(--border);">
            <?php
            $chips = [
                ['label'=>'Vencidos',    'val'=>$alertasVenc['vencidos']   ?? 0, 'color'=>'#ef4444'],
                ['label'=>'Próx. semana','val'=>$alertasVenc['semana']     ?? 0, 'color'=>'#f97316'],
                ['label'=>'Próx. mês',   'val'=>$alertasVenc['mes']        ?? 0, 'color'=>'#f59e0b'],
                ['label'=>'Trimestre',   'val'=>$alertasVenc['trimestre']  ?? 0, 'color'=>'#06b6d4'],
                ['label'=>'Semestre',    'val'=>$alertasVenc['semestre']   ?? 0, 'color'=>'#8b5cf6'],
                ['label'=>'1 Ano',       'val'=>$alertasVenc['ano']        ?? 0, 'color'=>'#10b981'],
            ];
            foreach ($chips as $chip): ?>
            <div style="flex:1;text-align:center;padding:8px 4px;border-right:1px solid var(--border);">
                <div style="font-size:17px;font-weight:700;color:<?= $chip['val'] > 0 ? $chip['color'] : 'var(--text-muted)' ?>"><?= $chip['val'] ?></div>
                <div style="font-size:10px;color:var(--text-muted)"><?= $chip['label'] ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="card-body no-padding">
            <div class="table-wrapper" style="max-height:300px; overflow-y:auto;">
                <table class="data-table" id="tblAlertas">
                    <thead>
                        <tr>
                            <th>Tipo</th>
                            <th>SKU / Produto</th>
                            <th>Lote — Validade</th>
                            <th>Qtd / Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $totalAlertas = count($produtosRuptura) + count($lotesVencendo) + count($lotesVencidos);
                        if ($totalAlertas === 0): ?>
                        <tr><td colspan="4" style="text-align:center;padding:24px;color:var(--success);">
                            ✅ Nenhum alerta no período selecionado
                        </td></tr>
                        <?php else: ?>

                        <?php foreach ($lotesVencidos as $v): ?>
                        <tr>
                            <td><span class="badge-status danger">⛔ Vencido</span></td>
                            <td class="text-primary">
                                <span class="mono" style="font-size:11px;color:var(--text-muted)"><?= htmlspecialchars($v['sku'] ?? '') ?></span><br>
                                <?= htmlspecialchars($v['produto_nome']) ?>
                            </td>
                            <td class="mono"><?= htmlspecialchars($v['cod_lote']) ?> — <?= date('d/m/Y', strtotime($v['validade'])) ?></td>
                            <td class="mono"><?= number_format($v['qtd_atual'],0,',','.') ?> <?= $v['unidade'] ?><br>
                                <span style="color:var(--danger)">R$ <?= number_format($v['valor_total_lote'],2,',','.') ?></span></td>
                        </tr>
                        <?php endforeach; ?>

                        <?php foreach ($lotesVencendo as $l): ?>
                        <tr>
                            <td>
                                <?php if ($l['dias_restantes'] <= 7): ?>
                                    <span class="badge-status danger">🔴 <?= $l['dias_restantes'] ?>d</span>
                                <?php elseif ($l['dias_restantes'] <= 30): ?>
                                    <span class="badge-status warning">🟡 <?= $l['dias_restantes'] ?>d</span>
                                <?php else: ?>
                                    <span class="badge-status info">🔵 <?= $l['dias_restantes'] ?>d</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-primary">
                                <span class="mono" style="font-size:11px;color:var(--text-muted)"><?= htmlspecialchars($l['sku'] ?? '') ?></span><br>
                                <?= htmlspecialchars($l['produto_nome']) ?>
                            </td>
                            <td class="mono"><?= htmlspecialchars($l['cod_lote']) ?> — <?= date('d/m/Y', strtotime($l['validade'])) ?></td>
                            <td class="mono"><?= number_format($l['qtd_atual'],0,',','.') ?> <?= $l['unidade'] ?><br>
                                R$ <?= number_format($l['valor_total_lote'],2,',','.') ?></td>
                        </tr>
                        <?php endforeach; ?>

                        <?php foreach ($produtosRuptura as $r): ?>
                        <tr>
                            <td>
                                <?php if ($r['estoque_atual'] == 0): ?>
                                    <span class="badge-status danger">📭 Zerado</span>
                                <?php else: ?>
                                    <span class="badge-status warning">⚡ Ruptura</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-primary"><?= htmlspecialchars($r['nome']) ?></td>
                            <td>Estoque: <?= $r['estoque_atual'] ?> / Mín: <?= $r['estoque_min'] ?></td>
                            <td><span class="badge-status warning">Repor</span></td>
                        </tr>
                        <?php endforeach; ?>

                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>


<!-- CHART INIT -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Consumo Mensal
    const consumo = <?= json_encode($consumoMensal) ?>;
    const meses = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
    const labels = consumo.map(c => {
        const parts = c.mes.split('-');
        if (parts.length === 3) {
            // Formato DD/MM para agrupamento diário
            return parts[2] + '/' + parts[1];
        } else if (parts.length === 2) {
            // Formato MMM/YY para agrupamento mensal
            const m = parseInt(parts[1]);
            const y = parts[0].slice(2);
            return (meses[m - 1] || parts[1]) + '/' + y;
        } else {
            // Formato YYYY para agrupamento anual
            return parts[0];
        }
    });

    if (document.getElementById('chartConsumo')) {
        new BarChart('chartConsumo', consumo, {
            labels: labels.length ? labels : ['—'],
            values: consumo.map(c => parseInt(c.entradas) || 0),
            values2: consumo.map(c => parseInt(c.saidas) || 0),
            barColor: '#3b82f6',
            barColor2: '#ef4444',
        });
    }

    // Donut Categoria
    const cats = <?= json_encode($porCategoria) ?>;
    const cores = ['#3b82f6','#8b5cf6','#ef4444','#f59e0b','#10b981','#06b6d4','#ec4899','#f97316'];
    if (cats.length > 0 && document.getElementById('chartDonut')) {
        const total = cats.reduce((s, c) => s + parseFloat(c.valor), 0);
        const donutData = cats.map((c, i) => ({
            label: c.categoria || 'Sem categoria',
            value: parseFloat(c.valor),
            color: cores[i % cores.length]
        }));

        let cText = '';
        if (total >= 1000000) {
            cText = 'R$ ' + FMT.numero((total / 1000000).toFixed(1)) + 'M';
        } else if (total >= 1000) {
            cText = 'R$ ' + FMT.numero((total / 1000).toFixed(0)) + 'K';
        } else {
            cText = FMT.moeda(total);
        }

        new DonutChart('chartDonut', donutData, {
            centerText: cText,
            centerSub: 'Valor Total'
        });

        // Legend
        const legend = document.getElementById('donutLegend');
        if (legend) {
            donutData.forEach(d => {
                const pct = ((d.value / total) * 100).toFixed(1);
                legend.innerHTML += `
                    <div class="donut-legend-item">
                        <span class="donut-legend-dot" style="background:${d.color}"></span>
                        ${d.label}
                        <span class="donut-legend-value">${pct}%</span>
                    </div>`;
            });
        }
    }

    // ===== Date Filter Presets =====
    const form = document.getElementById('filterForm');
    const inputDe = document.getElementById('filtro_de');
    const inputAte = document.getElementById('filtro_ate');

    function setRange(days) {
        const hoje = new Date();
        const de = new Date();
        if (days === 'hoje') {
            // Just today
        } else if (days === 'all') {
            de.setFullYear(de.getFullYear() - 2);
        } else {
            de.setDate(de.getDate() - (days - 1));
        }
        
        const localHoje = new Date(hoje.getTime() - (hoje.getTimezoneOffset() * 60000)).toISOString().slice(0, 10);
        const localDe = new Date(de.getTime() - (de.getTimezoneOffset() * 60000)).toISOString().slice(0, 10);
        
        inputDe.value = localDe;
        inputAte.value = localHoje;
        form.submit();
    }

    document.querySelectorAll('.filter-preset').forEach(btn => {
        btn.addEventListener('click', () => {
            const range = btn.dataset.range;
            if (range === 'hoje') setRange('hoje');
            else if (range === '7d') setRange(7);
            else if (range === '30d') setRange(30);
            else if (range === '90d') setRange(90);
            else if (range === 'all') setRange('all');
        });
    });

    const btnFiltrarHoje2 = document.getElementById('btnFiltrarHoje2');
    if (btnFiltrarHoje2) {
        btnFiltrarHoje2.addEventListener('click', () => setRange('hoje'));
    }

    // ===== Drill Logic =====
    let actualLevel = '<?= $drill_level ?? 'auto' ?>';
    if (actualLevel === 'auto') {
        const diffDays = (new Date(inputAte.value) - new Date(inputDe.value)) / (1000 * 60 * 60 * 24);
        actualLevel = diffDays > 90 ? 'month' : 'day';
    }

    window.doDrill = function(direction) {
        let newLevel = actualLevel;
        if (direction === 'up') {
            if (actualLevel === 'day') newLevel = 'month';
            else if (actualLevel === 'month') newLevel = 'year';
        } else if (direction === 'down') {
            if (actualLevel === 'year') newLevel = 'month';
            else if (actualLevel === 'month') newLevel = 'day';
        }
        
        if (newLevel !== actualLevel) {
            const inputDrill = document.getElementById('drill_level');
            if (inputDrill) {
                inputDrill.value = newLevel;
                document.getElementById('filterForm').submit();
            }
        }
    };
});
</script>
