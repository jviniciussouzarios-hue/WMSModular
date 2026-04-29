<?php
/** @var array  $dadosGantt
 *  @var string $periodoAtivo
 *  @var bool   $incluirVencidos
 */
$periodoAtivo    ??= 'mes';
$incluirVencidos ??= false;
$base = '/WMSModular/?page=lotes&action=gantt';
?>

<div class="card" style="margin-bottom:0">
    <div class="card-header" style="flex-wrap:wrap;gap:12px">
        <div class="card-title">📅 Gantt de Perecibilidade — Shelf Life</div>
        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">

            <!-- Filtros de período -->
            <div class="gantt-filter-group" id="periodoGroup">
                <?php
                $periodos = [
                    'semana'    => ['label' => '7 dias',     'icon' => '📅'],
                    'mes'       => ['label' => '1 mês',      'icon' => '📆'],
                    'trimestre' => ['label' => 'Trimestre',  'icon' => '🗓️'],
                    'semestre'  => ['label' => 'Semestre',   'icon' => '📊'],
                    'ano'       => ['label' => '1 Ano',      'icon' => '🗂️'],
                ];
                foreach ($periodos as $key => $opt):
                    $active = ($periodoAtivo === $key) ? ' active' : '';
                    $vParam = $incluirVencidos ? '&vencidos=1' : '';
                ?>
                <a href="<?= $base ?>&periodo=<?= $key ?><?= $vParam ?>"
                   class="gantt-filter-btn<?= $active ?>"
                   title="Mostrar próximos <?= $opt['label'] ?>">
                   <?= $opt['icon'] ?> <?= $opt['label'] ?>
                </a>
                <?php endforeach; ?>
            </div>

            <!-- Toggle incluir vencidos -->
            <?php
            $vencParam   = $incluirVencidos ? '' : '&vencidos=1';
            $vencLabel   = $incluirVencidos ? 'Ocultar vencidos' : 'Incluir vencidos';
            $vencClass   = $incluirVencidos ? ' btn-danger' : ' btn-secondary';
            ?>
            <a href="<?= $base ?>&periodo=<?= $periodoAtivo ?><?= $vencParam ?>"
               class="btn btn-sm<?= $vencClass ?>" style="white-space:nowrap">
                ⚠️ <?= $vencLabel ?>
            </a>

            <a href="/WMSModular/?page=lotes" class="btn btn-secondary btn-sm">← Lotes</a>
        </div>
    </div>

    <!-- Legenda -->
    <div class="gantt-legend">
        <span class="gantt-leg-item"><span class="gantt-leg-dot" style="background:#ef4444"></span>Vencido</span>
        <span class="gantt-leg-item"><span class="gantt-leg-dot" style="background:#f97316"></span>≤ 15d</span>
        <span class="gantt-leg-item"><span class="gantt-leg-dot" style="background:#f59e0b"></span>≤ 30d</span>
        <span class="gantt-leg-item"><span class="gantt-leg-dot" style="background:#06b6d4"></span>≤ 90d</span>
        <span class="gantt-leg-item"><span class="gantt-leg-dot" style="background:#10b981"></span>&gt; 90d</span>
        <span class="gantt-leg-sep">|</span>
        <span class="gantt-leg-info">
            <?= count($dadosGantt) ?> lotes com validade real encontrados
        </span>
    </div>

    <div class="card-body" style="padding:0">
        <?php if (empty($dadosGantt)): ?>
            <div class="empty-state" style="padding:60px 0">
                <div class="empty-icon">📅</div>
                <p>Nenhum lote com validade no período selecionado.</p>
                <a href="<?= $base ?>&periodo=ano&vencidos=1" class="btn btn-primary btn-sm" style="margin-top:16px">
                    Ampliar para 1 ano
                </a>
            </div>
        <?php else: ?>
        <div class="gantt-container" id="ganttWrap">
            <canvas id="ganttCanvas"></canvas>
            <div class="gantt-tooltip" id="ganttTooltip"></div>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
/* ── Filtros ── */
.gantt-filter-group {
    display: flex;
    gap: 4px;
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 3px;
}
.gantt-filter-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 500;
    color: var(--text-secondary);
    text-decoration: none;
    transition: all 0.18s ease;
    white-space: nowrap;
}
.gantt-filter-btn:hover { background: var(--bg-surface); color: var(--text-primary); }
.gantt-filter-btn.active {
    background: var(--primary);
    color: #fff;
    box-shadow: 0 2px 8px rgba(59,130,246,0.35);
}

/* ── Legenda ── */
.gantt-legend {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 8px 20px;
    border-bottom: 1px solid var(--border);
    font-size: 12px;
    color: var(--text-secondary);
    flex-wrap: wrap;
}
.gantt-leg-item { display:flex; align-items:center; gap:6px; }
.gantt-leg-dot  { width:10px; height:10px; border-radius:50%; flex-shrink:0; }
.gantt-leg-sep  { color: var(--border); font-size:16px; }
.gantt-leg-info { color: var(--text-muted); font-size:11px; }

/* ── Canvas container ── */
.gantt-container {
    position: relative;
    overflow: auto;
    max-height: 75vh;
    background: var(--bg-base);
}
.gantt-tooltip {
    position: absolute;
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 12px;
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.15s;
    z-index: 100;
    min-width: 200px;
    box-shadow: var(--shadow-lg);
}
.gantt-tooltip.visible { opacity: 1; }
.tt-title { font-weight: 700; margin-bottom: 6px; color: var(--text-primary); font-size:13px; }
.tt-row   { display:flex; justify-content:space-between; gap:12px; color:var(--text-secondary); margin-top:2px; }
.tt-value { color: var(--text-primary); font-weight:600; }
</style>

<?php if (!empty($dadosGantt)): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const data = <?= json_encode($dadosGantt) ?>;
    const canvas  = document.getElementById('ganttCanvas');
    const tooltip = document.getElementById('ganttTooltip');
    const wrap    = document.getElementById('ganttWrap');
    const ctx     = canvas.getContext('2d');
    const isDark  = document.documentElement.getAttribute('data-theme') !== 'light';

    const rowH    = 38;
    const labelW  = 240;
    const padTop  = 50;
    const padRight= 40;
    const pxPerDay= 5;   // pixels por dia
    const dpr     = Math.min(window.devicePixelRatio || 1, 2);

    // Cores do tema
    const C = {
        bg:      isDark ? '#0f172a' : '#f8fafc',
        grid:    isDark ? 'rgba(148,163,184,0.08)' : 'rgba(100,116,139,0.12)',
        label:   isDark ? '#e2e8f0' : '#1e293b',
        labelSub:isDark ? '#64748b' : '#94a3b8',
        today:   '#3b82f6',
        zebra:   isDark ? 'rgba(30,58,95,0.10)' : 'rgba(59,130,246,0.04)',
    };

    function getBarColor(dias) {
        if (dias < 0)   return '#ef4444';
        if (dias <= 15) return '#f97316';
        if (dias <= 30) return '#f59e0b';
        if (dias <= 90) return '#06b6d4';
        return '#10b981';
    }

    // Calcular range de datas
    const today = new Date();
    today.setHours(0,0,0,0);

    let minDate = new Date(today);
    minDate.setDate(minDate.getDate() - 15);

    let maxDate = new Date(today);
    data.forEach(d => {
        if (d.validade) {
            const v = new Date(d.validade + 'T00:00:00');
            if (v > maxDate) maxDate = v;
        }
    });
    maxDate.setDate(maxDate.getDate() + 15);

    const totalDays = Math.ceil((maxDate - minDate) / 86400000);
    const cw = labelW + totalDays * pxPerDay + padRight;
    const ch = padTop + data.length * rowH + 20;

    canvas.width  = cw * dpr;
    canvas.height = ch * dpr;
    canvas.style.width  = cw + 'px';
    canvas.style.height = ch + 'px';
    ctx.scale(dpr, dpr);

    function dayX(dateStr) {
        if (!dateStr) return labelW;
        const d = new Date(dateStr + 'T00:00:00');
        const diff = (d - minDate) / 86400000;
        return labelW + diff * pxPerDay;
    }

    // Background
    ctx.fillStyle = C.bg;
    ctx.fillRect(0, 0, cw, ch);

    // Grid de meses
    ctx.font = '10px Inter, sans-serif';
    ctx.textAlign = 'center';
    let cursor = new Date(minDate);
    cursor.setDate(1);
    while (cursor <= maxDate) {
        const x = dayX(cursor.toISOString().split('T')[0]);
        ctx.fillStyle = C.labelSub;
        ctx.fillText(
            cursor.toLocaleDateString('pt-BR', { month: 'short', year: '2-digit' }),
            x, 16
        );
        ctx.strokeStyle = C.grid;
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(x, padTop - 10);
        ctx.lineTo(x, ch);
        ctx.stroke();

        // Quinzenas
        const mid = new Date(cursor.getFullYear(), cursor.getMonth(), 15);
        if (mid <= maxDate) {
            const xm = dayX(mid.toISOString().split('T')[0]);
            ctx.strokeStyle = isDark ? 'rgba(148,163,184,0.04)' : 'rgba(100,116,139,0.06)';
            ctx.beginPath();
            ctx.moveTo(xm, padTop);
            ctx.lineTo(xm, ch);
            ctx.stroke();
        }

        cursor.setMonth(cursor.getMonth() + 1);
    }

    // Linha HOJE
    const todayX = dayX(today.toISOString().split('T')[0]);
    ctx.strokeStyle = C.today;
    ctx.lineWidth = 2;
    ctx.setLineDash([5, 4]);
    ctx.beginPath();
    ctx.moveTo(todayX, padTop - 12);
    ctx.lineTo(todayX, ch);
    ctx.stroke();
    ctx.setLineDash([]);
    ctx.fillStyle = C.today;
    ctx.font = 'bold 9px Inter, sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText('HOJE', todayX, padTop - 16);

    // Linhas de dados
    const bars = [];
    data.forEach((d, i) => {
        const y = padTop + i * rowH;

        // Zebra
        if (i % 2 === 0) {
            ctx.fillStyle = C.zebra;
            ctx.fillRect(0, y, cw, rowH);
        }

        // Label produto
        ctx.fillStyle = C.label;
        ctx.font = '11px Inter, sans-serif';
        ctx.textAlign = 'left';
        const label = d.produto_nome.length > 32 ? d.produto_nome.substring(0, 32) + '…' : d.produto_nome;
        ctx.fillText(label, 8, y + rowH / 2 + 4);

        // SKU sub-label
        ctx.fillStyle = C.labelSub;
        ctx.font = '9px JetBrains Mono, monospace';
        ctx.fillText(d.sku || '', 8, y + rowH - 6);

        // Barra
        const entrada = d.data_entrada && d.data_entrada !== '0000-00-00'
            ? d.data_entrada
            : today.toISOString().split('T')[0];

        const x1    = dayX(entrada);
        const x2    = dayX(d.validade);
        const barW  = Math.max(x2 - x1, 8);
        const barY  = y + 7;
        const barH  = rowH - 14;
        const color = getBarColor(parseInt(d.dias_restantes));

        // Barra preenchida
        ctx.globalAlpha = 0.82;
        ctx.fillStyle = color;
        ctx.beginPath();
        if (ctx.roundRect) {
            ctx.roundRect(x1, barY, barW, barH, 4);
        } else {
            ctx.rect(x1, barY, barW, barH);
        }
        ctx.fill();
        ctx.globalAlpha = 1;

        // Borda
        ctx.strokeStyle = color;
        ctx.lineWidth   = 1;
        ctx.globalAlpha = 0.5;
        ctx.stroke();
        ctx.globalAlpha = 1;

        // Código do lote na barra
        if (barW > 60) {
            ctx.fillStyle = '#fff';
            ctx.font = 'bold 9px JetBrains Mono, monospace';
            ctx.textAlign = 'left';
            // Abreviar KAR- prefix
            const lotLabel = d.cod_lote.replace('KAR-', '').substring(0, 20);
            ctx.fillText(lotLabel, x1 + 5, barY + barH / 2 + 3);
        }

        // Dias restantes badge
        const dRestLabel = d.dias_restantes < 0
            ? `${Math.abs(d.dias_restantes)}d vencido`
            : `${d.dias_restantes}d`;
        const badgeX = x2 + 5;
        if (badgeX < cw - padRight) {
            ctx.fillStyle = color;
            ctx.font = 'bold 9px Inter, sans-serif';
            ctx.textAlign = 'left';
            ctx.fillText(dRestLabel, badgeX, barY + barH / 2 + 3);
        }

        bars.push({ x: x1, y: barY, w: barW, h: barH, data: d });
    });

    // Tooltip
    canvas.addEventListener('mousemove', (e) => {
        const rect = canvas.getBoundingClientRect();
        const mx = e.clientX - rect.left;
        const my = e.clientY - rect.top;
        const hit = bars.find(b => mx >= b.x && mx <= b.x + b.w && my >= b.y && my <= b.y + b.h);
        if (hit) {
            const d = hit.data;
            const fmt = (n) => new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(n || 0);
            const fmtD = (s) => s && s !== '0000-00-00' ? new Date(s + 'T00:00:00').toLocaleDateString('pt-BR') : '—';
            const diasLabel = d.dias_restantes < 0
                ? `<span style="color:#ef4444">Vencido há ${Math.abs(d.dias_restantes)}d</span>`
                : `<span style="color:#10b981">${d.dias_restantes}d restantes</span>`;
            tooltip.innerHTML = `
                <div class="tt-title">${d.produto_nome}</div>
                <div class="tt-row"><span>SKU</span><span class="tt-value">${d.sku || '—'}</span></div>
                <div class="tt-row"><span>Lote</span><span class="tt-value">${d.cod_lote}</span></div>
                <div class="tt-row"><span>Validade</span><span class="tt-value">${fmtD(d.validade)}</span></div>
                <div class="tt-row"><span>Shelf Life</span><span class="tt-value">${diasLabel}</span></div>
                <div class="tt-row"><span>Saldo</span><span class="tt-value">${parseInt(d.qtd_atual).toLocaleString('pt-BR')} un</span></div>
                <div class="tt-row"><span>Valor</span><span class="tt-value">${fmt(d.qtd_atual * d.valor_compra)}</span></div>
                <div class="tt-row"><span>Status</span><span class="tt-value">${d.status_saldo}</span></div>
            `;
            const wRect = wrap.getBoundingClientRect();
            let tx = e.clientX - wRect.left + 14;
            let ty = e.clientY - wRect.top - 20;
            // Evitar sair pela direita
            if (tx + 230 > wrap.clientWidth) tx = e.clientX - wRect.left - 240;
            tooltip.style.left = tx + 'px';
            tooltip.style.top  = ty + 'px';
            tooltip.classList.add('visible');
        } else {
            tooltip.classList.remove('visible');
        }
    });
    canvas.addEventListener('mouseleave', () => tooltip.classList.remove('visible'));
});
</script>
<?php endif; ?>
