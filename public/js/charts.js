/**
 * WMSModular :: Charts.js
 * Gráficos Canvas nativos (sem dependências externas)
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
        this.padding = { top: 20, right: 20, bottom: 40, left: 60 };
        this.animate();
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
        const w = this.canvas.width = this.canvas.offsetWidth * 2;
        const h = this.canvas.height = this.canvas.offsetHeight * 2;
        c.scale(2, 2);
        const cw = w / 2;
        const ch = h / 2;

        c.clearRect(0, 0, cw, ch);

        const p = this.padding;
        const chartW = cw - p.left - p.right;
        const chartH = ch - p.top - p.bottom;
        const vals = this.options.values;
        const vals2 = this.options.values2;
        const labels = this.options.labels;
        const max = Math.max(...vals, ...vals2, 1) * 1.15;
        const barCount = vals.length;
        const groupWidth = chartW / barCount;
        const barWidth = vals2.length > 0 ? groupWidth * 0.35 : groupWidth * 0.55;
        const gap = (groupWidth - (vals2.length > 0 ? barWidth * 2 + 4 : barWidth)) / 2;

        // Grid lines
        c.strokeStyle = 'rgba(30, 58, 95, 0.3)';
        c.lineWidth = 0.5;
        for (let i = 0; i <= 4; i++) {
            const y = p.top + (chartH / 4) * i;
            c.beginPath();
            c.moveTo(p.left, y);
            c.lineTo(p.left + chartW, y);
            c.stroke();

            // Y labels
            const val = max - (max / 4) * i;
            c.fillStyle = '#64748b';
            c.font = '10px Inter';
            c.textAlign = 'right';
            c.fillText(this.formatYLabel(val), p.left - 8, y + 3);
        }

        // Bars
        vals.forEach((val, i) => {
            const barH = (val / max) * chartH * progress;
            const x = p.left + i * groupWidth + gap;
            const y = p.top + chartH - barH;

            // Gradient
            const grad = c.createLinearGradient(x, y, x, p.top + chartH);
            grad.addColorStop(0, this.options.barColor);
            grad.addColorStop(1, this.hexToRGBA(this.options.barColor, 0.3));
            c.fillStyle = grad;
            c.beginPath();
            c.roundRect(x, y, barWidth, barH, [3, 3, 0, 0]);
            c.fill();

            // Second bar (if exists)
            if (vals2[i] !== undefined) {
                const barH2 = (vals2[i] / max) * chartH * progress;
                const x2 = x + barWidth + 4;
                const y2 = p.top + chartH - barH2;
                const grad2 = c.createLinearGradient(x2, y2, x2, p.top + chartH);
                grad2.addColorStop(0, this.options.barColor2);
                grad2.addColorStop(1, this.hexToRGBA(this.options.barColor2, 0.3));
                c.fillStyle = grad2;
                c.beginPath();
                c.roundRect(x2, y2, barWidth, barH2, [3, 3, 0, 0]);
                c.fill();
            }

            // X labels
            c.fillStyle = '#64748b';
            c.font = '10px Inter';
            c.textAlign = 'center';
            c.fillText(labels[i] || '', p.left + i * groupWidth + groupWidth / 2, ch - p.bottom + 16);
        });

        // Line overlay
        if (this.options.showLine && vals.length > 1) {
            c.strokeStyle = this.options.lineColor;
            c.lineWidth = 2;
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
                c.arc(x, y, 3, 0, Math.PI * 2);
                c.fill();
            });
        }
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
        this.animate();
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
        const w = this.canvas.width = this.canvas.offsetWidth * 2;
        const h = this.canvas.height = this.canvas.offsetHeight * 2;
        c.scale(2, 2);
        const cw = w / 2;
        const ch = h / 2;

        c.clearRect(0, 0, cw, ch);

        const cx = cw / 2;
        const cy = ch / 2;
        const radius = Math.min(cw, ch) / 2 - 10;
        const inner = radius * 0.62;
        const total = this.data.reduce((s, d) => s + d.value, 0) || 1;

        let startAngle = -Math.PI / 2;

        this.data.forEach((item) => {
            const sliceAngle = (item.value / total) * Math.PI * 2 * progress;
            c.beginPath();
            c.moveTo(cx, cy);
            c.arc(cx, cy, radius, startAngle, startAngle + sliceAngle);
            c.closePath();
            c.fillStyle = item.color;
            c.fill();
            startAngle += sliceAngle;
        });

        // Inner circle (donut hole)
        c.beginPath();
        c.arc(cx, cy, inner, 0, Math.PI * 2);
        c.fillStyle = '#111827';
        c.fill();

        // Center text
        c.fillStyle = '#f1f5f9';
        c.font = 'bold 16px Inter';
        c.textAlign = 'center';
        c.textBaseline = 'middle';
        c.fillText(this.options.centerText || '', cx, cy - 6);
        c.font = '10px Inter';
        c.fillStyle = '#64748b';
        c.fillText(this.options.centerSub || '', cx, cy + 12);
    }
}
