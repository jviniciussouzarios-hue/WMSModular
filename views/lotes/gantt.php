<?php /** @var array $dadosGantt */ ?>

<div class="card">
    <div class="card-header">
        <div class="card-title">📅 Gantt de Perecibilidade — Shelf Life</div>
        <a href="/WMSModular/?page=lotes" class="btn btn-secondary btn-sm">← Voltar aos Lotes</a>
    </div>
    <div class="card-body">
        <?php if (empty($dadosGantt)): ?>
            <div class="empty-state">
                <div class="empty-icon">📅</div>
                <p>Cadastre lotes com data de validade para visualizar o Gantt</p>
            </div>
        <?php else: ?>
        <div class="gantt-container" id="ganttWrap">
            <canvas id="ganttCanvas"></canvas>
            <div class="gantt-tooltip" id="ganttTooltip"></div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($dadosGantt)): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const data = <?= json_encode($dadosGantt) ?>;
    const canvas = document.getElementById('ganttCanvas');
    const tooltip = document.getElementById('ganttTooltip');
    const wrap = document.getElementById('ganttWrap');
    const ctx = canvas.getContext('2d');

    const rowH = 36;
    const labelW = 220;
    const padTop = 50;
    const padRight = 40;
    const dpr = 2;

    // Time range: from today - 30d to max validade + 30d
    const today = new Date();
    const minDate = new Date(today);
    minDate.setDate(minDate.getDate() - 30);
    let maxDate = new Date(today);
    data.forEach(d => {
        const v = new Date(d.validade);
        if (v > maxDate) maxDate = v;
    });
    maxDate.setDate(maxDate.getDate() + 30);

    const totalDays = Math.ceil((maxDate - minDate) / 86400000);
    const cw = labelW + totalDays * 4 + padRight;
    const ch = padTop + data.length * rowH + 20;

    canvas.width = cw * dpr;
    canvas.height = ch * dpr;
    canvas.style.width = cw + 'px';
    canvas.style.height = ch + 'px';
    ctx.scale(dpr, dpr);

    function dayX(dateStr) {
        const d = new Date(dateStr);
        const diff = (d - minDate) / 86400000;
        return labelW + diff * 4;
    }

    function getBarColor(dias) {
        if (dias < 0) return '#ef4444';
        if (dias <= 15) return '#f97316';
        if (dias <= 30) return '#f59e0b';
        if (dias <= 90) return '#06b6d4';
        return '#10b981';
    }

    // Draw
    ctx.fillStyle = '#111827';
    ctx.fillRect(0, 0, cw, ch);

    // Header months
    ctx.fillStyle = '#64748b';
    ctx.font = '10px Inter';
    ctx.textAlign = 'center';
    let cursor = new Date(minDate);
    while (cursor <= maxDate) {
        const x = dayX(cursor.toISOString().split('T')[0]);
        if (cursor.getDate() === 1 || cursor.getDate() === 15) {
            ctx.fillText(cursor.toLocaleDateString('pt-BR', { day: '2-digit', month: 'short' }), x, 20);
            ctx.strokeStyle = 'rgba(30,58,95,0.3)';
            ctx.beginPath();
            ctx.moveTo(x, padTop);
            ctx.lineTo(x, ch);
            ctx.stroke();
        }
        cursor.setDate(cursor.getDate() + 1);
    }

    // Today line
    const todayX = dayX(today.toISOString().split('T')[0]);
    ctx.strokeStyle = '#3b82f6';
    ctx.lineWidth = 2;
    ctx.setLineDash([4, 4]);
    ctx.beginPath();
    ctx.moveTo(todayX, padTop - 10);
    ctx.lineTo(todayX, ch);
    ctx.stroke();
    ctx.setLineDash([]);
    ctx.fillStyle = '#3b82f6';
    ctx.font = 'bold 9px Inter';
    ctx.fillText('HOJE', todayX, padTop - 14);

    // Rows
    const bars = [];
    data.forEach((d, i) => {
        const y = padTop + i * rowH;

        // Zebra
        if (i % 2 === 0) {
            ctx.fillStyle = 'rgba(30,58,95,0.08)';
            ctx.fillRect(0, y, cw, rowH);
        }

        // Label
        ctx.fillStyle = '#f1f5f9';
        ctx.font = '11px Inter';
        ctx.textAlign = 'left';
        const label = d.produto_nome.length > 28 ? d.produto_nome.substring(0, 28) + '…' : d.produto_nome;
        ctx.fillText(label, 8, y + rowH / 2 + 4);

        // Bar
        const x1 = dayX(d.data_entrada);
        const x2 = dayX(d.validade);
        const barW = Math.max(x2 - x1, 6);
        const barY = y + 8;
        const barH = rowH - 16;
        const color = getBarColor(d.dias_restantes);

        ctx.fillStyle = color;
        ctx.globalAlpha = 0.85;
        ctx.beginPath();
        ctx.roundRect(x1, barY, barW, barH, 4);
        ctx.fill();
        ctx.globalAlpha = 1;

        // Lot code on bar
        if (barW > 50) {
            ctx.fillStyle = '#fff';
            ctx.font = 'bold 9px JetBrains Mono';
            ctx.textAlign = 'left';
            ctx.fillText(d.cod_lote, x1 + 6, barY + barH / 2 + 3);
        }

        bars.push({ x: x1, y: barY, w: barW, h: barH, data: d });
    });

    // Tooltip
    canvas.addEventListener('mousemove', (e) => {
        const rect = canvas.getBoundingClientRect();
        const mx = (e.clientX - rect.left);
        const my = (e.clientY - rect.top);

        const hit = bars.find(b => mx >= b.x && mx <= b.x + b.w && my >= b.y && my <= b.y + b.h);
        if (hit) {
            const d = hit.data;
            const valor = (d.qtd_atual * d.valor_compra).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
            tooltip.innerHTML = `
                <div class="tt-title">${d.produto_nome}</div>
                <div class="tt-row">Lote: <span class="tt-value">${d.cod_lote}</span></div>
                <div class="tt-row">Validade: <span class="tt-value">${new Date(d.validade+'T00:00:00').toLocaleDateString('pt-BR')}</span></div>
                <div class="tt-row">Shelf Life: <span class="tt-value">${d.dias_restantes}d restantes</span></div>
                <div class="tt-row">Qtd: <span class="tt-value">${d.qtd_atual}</span></div>
                <div class="tt-row">Valor: <span class="tt-value">${valor}</span></div>
            `;
            tooltip.style.left = (e.clientX - wrap.getBoundingClientRect().left + 12) + 'px';
            tooltip.style.top = (e.clientY - wrap.getBoundingClientRect().top - 20) + 'px';
            tooltip.classList.add('visible');
        } else {
            tooltip.classList.remove('visible');
        }
    });

    canvas.addEventListener('mouseleave', () => tooltip.classList.remove('visible'));
});
</script>
<?php endif; ?>
