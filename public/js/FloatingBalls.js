/**
 * WMSModular :: Floating Balls
 * Canvas animation — sempre visível, efeito antigravidade no hover
 * v2.1 — corrigido renderização em light mode (sem borda/halo)
 */
class FloatingBalls {
    constructor(canvasId = 'floatingBallsCanvas', options = {}) {
        this.canvas = document.getElementById(canvasId);
        if (!this.canvas) return;
        this.ctx = this.canvas.getContext('2d');
        this.balls = [];
        this.mouse = { x: window.innerWidth / 2, y: window.innerHeight / 2 };
        this.lastFrameTime = 0;
        this.targetFPS = 60;

        this.config = Object.assign({
            ballCount:   28,
            ballSizeMin: 5,
            ballSizeMax: 16,
            colorsDark:  ['#38bdf8', '#3b82f6', '#8b5cf6', '#ec4899', '#06b6d4', '#a78bfa', '#34d399'],
            colorsLight: ['#1d6eb5', '#2563eb', '#7c3aed', '#db2777', '#0e7490', '#6d28d9', '#059669'],
            speed:       1.0,
            attraction:  0.035,
            repelRadius: 150,
            minAlpha:    0.55,
            maxAlpha:    0.9,
            connectDist: 180,
        }, options);

        this.setupCanvas();
        this.setupEventListeners();
        this.createBalls();
        this.animate();
    }

    /* ── Detecta tema atual ─────────────────────────────────── */
    isLightMode() {
        return document.documentElement.getAttribute('data-theme') === 'light';
    }

    getColors() {
        return this.isLightMode() ? this.config.colorsLight : this.config.colorsDark;
    }

    /* ── Converte hex → rgba string ─────────────────────────── */
    static hexToRgba(hex, alpha) {
        const r = parseInt(hex.slice(1, 3), 16);
        const g = parseInt(hex.slice(3, 5), 16);
        const b = parseInt(hex.slice(5, 7), 16);
        return `rgba(${r},${g},${b},${alpha})`;
    }

    setupCanvas() {
        const resize = () => {
            this.canvas.width  = window.innerWidth;
            this.canvas.height = window.innerHeight;
        };
        resize();
        window.addEventListener('resize', resize);
    }

    setupEventListeners() {
        document.addEventListener('mousemove', (e) => {
            this.mouse.x = e.clientX;
            this.mouse.y = e.clientY;
        });
        document.addEventListener('touchmove', (e) => {
            const t = e.touches[0];
            this.mouse.x = t.clientX;
            this.mouse.y = t.clientY;
        }, { passive: true });

        // Quando o tema muda, atualizar as cores das bolas
        const observer = new MutationObserver(() => this.recolorBalls());
        observer.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
    }

    createBalls() {
        const colors = this.getColors();
        for (let i = 0; i < this.config.ballCount; i++) {
            const radius = this.config.ballSizeMin +
                Math.random() * (this.config.ballSizeMax - this.config.ballSizeMin);
            this.balls.push({
                x:           Math.random() * this.canvas.width,
                y:           Math.random() * this.canvas.height,
                vx:          (Math.random() - 0.5) * this.config.speed * 2,
                vy:          (Math.random() - 0.5) * this.config.speed * 2,
                radius:      radius,
                color:       colors[Math.floor(Math.random() * colors.length)],
                alpha:       this.config.minAlpha + Math.random() * (this.config.maxAlpha - this.config.minAlpha),
                targetAlpha: this.config.minAlpha + Math.random() * (this.config.maxAlpha - this.config.minAlpha),
                pulseOffset: Math.random() * Math.PI * 2,
                pulseSpeed:  0.0008 + Math.random() * 0.001,
            });
        }
    }

    recolorBalls() {
        const colors = this.getColors();
        this.balls.forEach(ball => {
            ball.color = colors[Math.floor(Math.random() * colors.length)];
        });
    }

    updateBalls(time) {
        const { attraction, repelRadius, speed, minAlpha, maxAlpha } = this.config;

        this.balls.forEach((ball) => {
            const dx   = this.mouse.x - ball.x;
            const dy   = this.mouse.y - ball.y;
            const dist = Math.sqrt(dx * dx + dy * dy);

            if (dist < repelRadius && dist > 0) {
                const force = (repelRadius - dist) / repelRadius;
                ball.vx -= (dx / dist) * force * attraction * 4;
                ball.vy -= (dy / dist) * force * attraction * 4;
                ball.targetAlpha = maxAlpha;
            } else if (dist < repelRadius * 3 && dist > 0) {
                ball.vx += (dx / dist) * attraction * 0.2;
                ball.vy += (dy / dist) * attraction * 0.2;
                ball.targetAlpha = minAlpha + (maxAlpha - minAlpha) * 0.7;
            } else {
                ball.targetAlpha = minAlpha + Math.abs(Math.sin(time * ball.pulseSpeed + ball.pulseOffset)) * (maxAlpha - minAlpha);
            }

            ball.alpha += (ball.targetAlpha - ball.alpha) * 0.06;

            ball.vx *= 0.975;
            ball.vy *= 0.975;

            const minV = 0.25;
            if (Math.abs(ball.vx) < minV) ball.vx += (Math.random() - 0.5) * 0.3;
            if (Math.abs(ball.vy) < minV) ball.vy += (Math.random() - 0.5) * 0.3;

            const maxV = speed * 5;
            const curV = Math.hypot(ball.vx, ball.vy);
            if (curV > maxV) {
                ball.vx = (ball.vx / curV) * maxV;
                ball.vy = (ball.vy / curV) * maxV;
            }

            ball.x += ball.vx;
            ball.y += ball.vy;

            if (ball.x - ball.radius < 0)                  { ball.vx =  Math.abs(ball.vx); ball.x = ball.radius; }
            if (ball.x + ball.radius > this.canvas.width)   { ball.vx = -Math.abs(ball.vx); ball.x = this.canvas.width  - ball.radius; }
            if (ball.y - ball.radius < 0)                   { ball.vy =  Math.abs(ball.vy); ball.y = ball.radius; }
            if (ball.y + ball.radius > this.canvas.height)  { ball.vy = -Math.abs(ball.vy); ball.y = this.canvas.height - ball.radius; }
        });
    }

    drawBalls() {
        const ctx      = this.ctx;
        const light    = this.isLightMode();

        ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);

        // ── Conexões entre bolas próximas ────────────────────
        for (let i = 0; i < this.balls.length; i++) {
            for (let j = i + 1; j < this.balls.length; j++) {
                const a = this.balls[i], b = this.balls[j];
                const dist = Math.hypot(a.x - b.x, a.y - b.y);
                if (dist < this.config.connectDist) {
                    const lineAlpha = (1 - dist / this.config.connectDist) *
                                      (light ? 0.18 : 0.22) *
                                      Math.min(a.alpha, b.alpha);
                    ctx.save();
                    ctx.globalAlpha = lineAlpha;
                    ctx.strokeStyle = a.color;
                    ctx.lineWidth   = light ? 0.8 : 1;
                    ctx.beginPath();
                    ctx.moveTo(a.x, a.y);
                    ctx.lineTo(b.x, b.y);
                    ctx.stroke();
                    ctx.restore();
                }
            }
        }

        // ── Bolas ────────────────────────────────────────────
        this.balls.forEach((ball) => {
            ctx.save();

            const hex = ball.color;

            if (!light) {
                // DARK MODE: glow externo com gradiente
                // Halo exterior — usa rgba para evitar artefato
                ctx.globalAlpha = ball.alpha * 0.3;
                const glow = ctx.createRadialGradient(ball.x, ball.y, 0, ball.x, ball.y, ball.radius * 3);
                glow.addColorStop(0,   FloatingBalls.hexToRgba(hex, 1));
                glow.addColorStop(0.5, FloatingBalls.hexToRgba(hex, 0.3));
                glow.addColorStop(1,   FloatingBalls.hexToRgba(hex, 0));
                ctx.fillStyle = glow;
                ctx.beginPath();
                ctx.arc(ball.x, ball.y, ball.radius * 3, 0, Math.PI * 2);
                ctx.fill();

                // Glow médio
                ctx.globalAlpha = ball.alpha * 0.55;
                const mid = ctx.createRadialGradient(ball.x, ball.y, 0, ball.x, ball.y, ball.radius * 1.8);
                mid.addColorStop(0,   FloatingBalls.hexToRgba(hex, 1));
                mid.addColorStop(1,   FloatingBalls.hexToRgba(hex, 0));
                ctx.fillStyle = mid;
                ctx.beginPath();
                ctx.arc(ball.x, ball.y, ball.radius * 1.8, 0, Math.PI * 2);
                ctx.fill();
            } else {
                // LIGHT MODE: sombra suave — sem gradiente transparente que cria borda
                ctx.shadowColor  = hex;
                ctx.shadowBlur   = ball.radius * 2.5;
                ctx.globalAlpha  = ball.alpha * 0.5;
            }

            // Núcleo sólido
            ctx.globalAlpha = ball.alpha * (light ? 0.75 : 1);
            ctx.shadowBlur  = light ? ball.radius * 1.5 : 0;
            ctx.shadowColor = light ? hex : 'transparent';
            ctx.fillStyle   = hex;
            ctx.beginPath();
            ctx.arc(ball.x, ball.y, ball.radius, 0, Math.PI * 2);
            ctx.fill();

            // Reflexo interno (especular) — só no dark
            if (!light) {
                ctx.globalAlpha = ball.alpha * 0.5;
                ctx.fillStyle   = 'rgba(255,255,255,0.8)';
                ctx.beginPath();
                ctx.arc(
                    ball.x - ball.radius * 0.3,
                    ball.y - ball.radius * 0.3,
                    ball.radius * 0.3,
                    0, Math.PI * 2
                );
                ctx.fill();
            }

            ctx.restore();
        });
    }

    animate(time = 0) {
        const delta        = time - this.lastFrameTime;
        const frameDuration = 1000 / this.targetFPS;

        if (delta >= frameDuration) {
            this.updateBalls(time);
            this.drawBalls();
            this.lastFrameTime = time;
        }

        requestAnimationFrame((t) => this.animate(t));
    }
}
