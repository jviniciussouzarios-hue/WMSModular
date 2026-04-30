/**
 * WMSModular :: Charts.js
 * Gráficos Canvas nativos (sem dependências externas)
 * Corrigido: reset de transform antes de cada draw para evitar acúmulo de scale
 */

class BarChart {
    constructor(canvasId, data, options = {}) {
        this.canvas = document.getElementById(canvasId);
        if (!this.canvas) return;
        this.ctx = this.canvas.getContext('2d');
        this.data = data;
        this.options = {
            barColor: options.barColor || '#3b82f6',
            barColor2: options.barColor2 || '#ef4444',
            lineColor: options.lineColor || '#f59e0b',
            showLine: options.showLine || false,
            labels: options.labels || [],
            values: options.values || [],
            values2: options.values2 || [],
            ...options
        };
        this.padding = { top: 24, right: 24, bottom: 44, left: 64 };
        this.dpr = window.devicePixelRatio || 1;
        this.setupCanvas();
        this.animate();
    }

    setupCanvas() {
        const rect = this.canvas.parentElement.getBoundingClientRect();
        const w = rect.width;
        const h = rect.height || 260;
        this.canvas.width = w * this.dpr;
        this.canvas.height = h * this.dpr;
        this.canvas.style.width = w + 'px';
        this.canvas.style.height = h + 'px';
        this.logicalW = w;
        this.logicalH = h;
    }

    animate() {
        const duration = 800;
        const start = performance.now();
        const draw = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            this.draw(eased);
            if (progress < 1) requestAnimationFrame(draw);
        };
        requestAnimationFrame(draw);
    }

    draw(progress = 1) {
        const c = this.ctx;
        const cw = this.logicalW;
        const ch = this.logicalH;

        // Reset transform and apply DPR scale
        c.setTransform(1, 0, 0, 1, 0, 0);
        c.scale(this.dpr, this.dpr);
        c.clearRect(0, 0, cw, ch);

        const p = this.padding;
        const chartW = cw - p.left - p.right;
        const chartH = ch - p.top - p.bottom;
        const vals = this.options.values;
        const vals2 = this.options.values2;
        const labels = this.options.labels;

        if (!vals.length) return;

        const max = Math.max(...vals, ...vals2, 1) * 1.15;
        const barCount = vals.length;
        const groupWidth = chartW / barCount;
        const hasDual = vals2.length > 0 && vals2.some(v => v > 0);
        const barWidth = hasDual ? Math.min(groupWidth * 0.32, 40) : Math.min(groupWidth * 0.55, 50);
        const gap = hasDual
            ? (groupWidth - barWidth * 2 - 6) / 2
            : (groupWidth - barWidth) / 2;

        // Grid lines
        c.strokeStyle = 'rgba(30, 58, 95, 0.3)';
        c.lineWidth = 0.5;
        const gridSteps = 4;
        for (let i = 0; i <= gridSteps; i++) {
            const y = p.top + (chartH / gridSteps) * i;
            c.beginPath();
            c.moveTo(p.left, y);
            c.lineTo(p.left + chartW, y);
            c.stroke();

            // Y labels
            const val = max - (max / gridSteps) * i;
            c.fillStyle = '#64748b';
            c.font = '11px Inter, sans-serif';
            c.textAlign = 'right';
            c.textBaseline = 'middle';
            c.fillText(this.formatYLabel(val), p.left - 10, y);
        }

        // Baseline
        c.strokeStyle = 'rgba(30, 58, 95, 0.5)';
        c.lineWidth = 1;
        c.beginPath();
        c.moveTo(p.left, p.top + chartH);
        c.lineTo(p.left + chartW, p.top + chartH);
        c.stroke();

        // Bars
        vals.forEach((val, i) => {
            const barH = (val / max) * chartH * progress;
            const x = p.left + i * groupWidth + gap;
            const y = p.top + chartH - barH;

            // Primary bar gradient
            const grad = c.createLinearGradient(x, y, x, p.top + chartH);
            grad.addColorStop(0, this.options.barColor);
            grad.addColorStop(1, this.hexToRGBA(this.options.barColor, 0.2));
            c.fillStyle = grad;

            this.roundRect(c, x, y, barWidth, barH, 4);
            c.fill();

            // Primary Data Label
            if (progress > 0.8 && val > 0) {
                c.fillStyle = '#f1f5f9';
                c.font = '600 11px Inter, sans-serif';
                c.textAlign = 'center';
                c.textBaseline = 'bottom';
                c.globalAlpha = (progress - 0.8) * 5;
                c.fillText(this.formatYLabel(val), x + barWidth / 2, y - 4);
                c.globalAlpha = 1;
            }

            // Second bar (if exists)
            if (hasDual && vals2[i] !== undefined && vals2[i] > 0) {
                const barH2 = (vals2[i] / max) * chartH * progress;
                const x2 = x + barWidth + 6;
                const y2 = p.top + chartH - barH2;
                const grad2 = c.createLinearGradient(x2, y2, x2, p.top + chartH);
                grad2.addColorStop(0, this.options.barColor2);
                grad2.addColorStop(1, this.hexToRGBA(this.options.barColor2, 0.2));
                c.fillStyle = grad2;
                this.roundRect(c, x2, y2, barWidth, barH2, 4);
                c.fill();

                // Secondary Data Label
                if (progress > 0.8) {
                    c.fillStyle = '#f1f5f9';
                    c.font = '600 11px Inter, sans-serif';
                    c.textAlign = 'center';
                    c.textBaseline = 'bottom';
                    c.globalAlpha = (progress - 0.8) * 5;
                    c.fillText(this.formatYLabel(vals2[i]), x2 + barWidth / 2, y2 - 4);
                    c.globalAlpha = 1;
                }
            }

            // X labels - Evitar overlap
            const minLabelWidth = 45;
            const labelSkip = Math.max(1, Math.ceil(minLabelWidth / groupWidth));
            
            if (i % labelSkip === 0 || i === vals.length - 1) {
                c.fillStyle = '#94a3b8';
                c.font = '11px Inter, sans-serif';
                c.textAlign = 'center';
                c.textBaseline = 'top';
                const labelX = hasDual
                    ? p.left + i * groupWidth + gap + barWidth + 3
                    : p.left + i * groupWidth + groupWidth / 2;
                c.fillText(labels[i] || '', labelX, p.top + chartH + 8);
            }
        });

        // Line overlay
        if (this.options.showLine && vals.length > 1) {
            c.strokeStyle = this.options.lineColor;
            c.lineWidth = 2;
            c.lineJoin = 'round';
            c.lineCap = 'round';
            c.beginPath();
            vals.forEach((val, i) => {
                const x = p.left + i * groupWidth + groupWidth / 2;
                const y = p.top + chartH - (val / max) * chartH * progress;
                if (i === 0) c.moveTo(x, y);
                else c.lineTo(x, y);
            });
            c.stroke();

            // Dots
            vals.forEach((val, i) => {
                const x = p.left + i * groupWidth + groupWidth / 2;
                const y = p.top + chartH - (val / max) * chartH * progress;
                c.fillStyle = this.options.lineColor;
                c.beginPath();
                c.arc(x, y, 4, 0, Math.PI * 2);
                c.fill();
                c.fillStyle = '#111827';
                c.beginPath();
                c.arc(x, y, 2, 0, Math.PI * 2);
                c.fill();
            });
        }
    }

    roundRect(ctx, x, y, w, h, r) {
        if (h <= 0) return;
        r = Math.min(r, h / 2, w / 2);
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.lineTo(x + w - r, y);
        ctx.quadraticCurveTo(x + w, y, x + w, y + r);
        ctx.lineTo(x + w, y + h);
        ctx.lineTo(x, y + h);
        ctx.lineTo(x, y + r);
        ctx.quadraticCurveTo(x, y, x + r, y);
        ctx.closePath();
    }

    formatYLabel(val) {
        if (val >= 1000000) return (val / 1000000).toFixed(1) + 'M';
        if (val >= 1000) return (val / 1000).toFixed(0) + 'K';
        return Math.round(val).toString();
    }

    hexToRGBA(hex, alpha) {
        const r = parseInt(hex.slice(1, 3), 16);
        const g = parseInt(hex.slice(3, 5), 16);
        const b = parseInt(hex.slice(5, 7), 16);
        return `rgba(${r},${g},${b},${alpha})`;
    }
}

class DonutChart {
    constructor(canvasId, data, options = {}) {
        this.canvas = document.getElementById(canvasId);
        if (!this.canvas) return;
        this.ctx = this.canvas.getContext('2d');
        this.data = data; // [{label, value, color}]
        this.options = options;
        this.dpr = window.devicePixelRatio || 1;
        this.setupCanvas();
        this.animate();
    }

    setupCanvas() {
        const wrap = this.canvas.parentElement;
        const size = Math.min(wrap.offsetWidth, wrap.offsetHeight) || 160;
        this.canvas.width = size * this.dpr;
        this.canvas.height = size * this.dpr;
        this.canvas.style.width = size + 'px';
        this.canvas.style.height = size + 'px';
        this.logicalSize = size;
    }

    animate() {
        const duration = 1000;
        const start = performance.now();
        const draw = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            this.draw(eased);
            if (progress < 1) requestAnimationFrame(draw);
        };
        requestAnimationFrame(draw);
    }

    draw(progress = 1) {
        const c = this.ctx;
        const size = this.logicalSize;

        // Reset transform and apply DPR scale
        c.setTransform(1, 0, 0, 1, 0, 0);
        c.scale(this.dpr, this.dpr);
        c.clearRect(0, 0, size, size);

        const cx = size / 2;
        const cy = size / 2;
        const radius = (size / 2) - 8;
        const inner = radius * 0.60;
        const total = this.data.reduce((s, d) => s + d.value, 0) || 1;
        const gap = 0.02; // Small gap between slices

        // Minimum angle for tiny slices (at least 2% visible)
        const minAngle = Math.PI * 2 * 0.02;

        // Calculate angles with minimum enforcement
        let rawAngles = this.data.map(item => (item.value / total) * Math.PI * 2);
        let totalRaw = rawAngles.reduce((s, a) => s + a, 0);
        let angles = rawAngles.map(a => {
            if (a > 0 && a < minAngle) return minAngle;
            return a;
        });
        // Normalize so they still sum to 2π
        let totalAdj = angles.reduce((s, a) => s + a, 0);
        if (totalAdj > 0) {
            const scale = (Math.PI * 2) / totalAdj;
            angles = angles.map(a => a * scale);
        }

        let startAngle = -Math.PI / 2;

        this.data.forEach((item, idx) => {
            const sliceAngle = angles[idx] * progress;
            if (sliceAngle < 0.001) return;

            const actualStart = startAngle + gap / 2;
            const actualEnd = startAngle + sliceAngle - gap / 2;

            // Offset small slices outward for visual emphasis
            const pct = item.value / total;
            const explode = (pct < 0.05 && pct > 0) ? 4 : 0;
            const midAngle = (actualStart + actualEnd) / 2;
            const offsetX = explode * Math.cos(midAngle);
            const offsetY = explode * Math.sin(midAngle);

            c.beginPath();
            c.arc(cx + offsetX, cy + offsetY, radius, actualStart, actualEnd);
            c.arc(cx + offsetX, cy + offsetY, inner, actualEnd, actualStart, true);
            c.closePath();
            c.fillStyle = item.color;
            c.fill();

            startAngle += sliceAngle;
        });

        // Inner shadow for depth
        const innerGrad = c.createRadialGradient(cx, cy, inner - 4, cx, cy, inner + 4);
        innerGrad.addColorStop(0, 'rgba(17, 24, 39, 0)');
        innerGrad.addColorStop(1, 'rgba(0, 0, 0, 0.15)');
        c.beginPath();
        c.arc(cx, cy, inner + 4, 0, Math.PI * 2);
        c.arc(cx, cy, inner - 4, 0, Math.PI * 2, true);
        c.closePath();
        c.fillStyle = innerGrad;
        c.fill();

        // Inner circle (donut hole) — detect theme from card background
        const isDark = document.documentElement.getAttribute('data-theme') !== 'light';
        const holeFill = isDark ? '#1a2540' : '#e8edf7';
        c.beginPath();
        c.arc(cx, cy, inner, 0, Math.PI * 2);
        c.fillStyle = holeFill;
        c.fill();

        // Center text
        if (progress > 0.5) {
            const textAlpha = Math.min((progress - 0.5) * 2, 1);
            c.globalAlpha = textAlpha;

            const cText = this.options.centerText || '';
            let fSize = Math.round(size * 0.12);
            if (cText.length > 8) fSize = Math.round(size * 0.105);
            if (cText.length > 10) fSize = Math.round(size * 0.085);

            c.fillStyle = isDark ? '#f1f5f9' : '#1e293b';
            c.font = `bold ${fSize}px Inter, sans-serif`;
            c.textAlign = 'center';
            c.textBaseline = 'middle';
            c.fillText(cText, cx, cy - 6);

            c.font = `${Math.round(size * 0.07)}px Inter, sans-serif`;
            c.fillStyle = '#64748b';
            c.fillText(this.options.centerSub || '', cx, cy + 14);

            c.globalAlpha = 1;
        }
    }
}
