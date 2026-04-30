/**
 * WMSModular :: Floating Balls (Antigravity Houdini Ripple)
 * Canvas animation — Malha invisível que se revela e pulsa como uma gota ao redor do mouse.
 * Abordagem procedural (O(1) memória) para altíssima performance.
 */
class FloatingBalls {
    constructor(canvasId = 'floatingBallsCanvas', options = {}) {
        this.canvas = document.getElementById(canvasId);
        if (!this.canvas) return;
        this.ctx = this.canvas.getContext('2d');
        
        this.mouse = { x: -1000, y: -1000 };
        this.targetMouse = { x: -1000, y: -1000 };
        this.resizeTimeout = null;

        // Configurações focadas na "bolha" de malha
        this.config = Object.assign({
            spacing: 18,           // Densidade da malha (distância entre pontos)
            maxRadius: 280,        // Tamanho do raio da bolha ao redor do mouse
            maxSize: 4.0,          // Tamanho máximo da bolinha no pico da onda
            colorsDark:  ['#3b82f6', '#8b5cf6', '#ec4899', '#6366f1', '#a855f7'],
            colorsLight: ['#2563eb', '#7c3aed', '#db2777', '#4f46e5', '#9333ea'],
            rippleSpeed: 0.004,    // Velocidade da pulsação com o mouse parado
            rippleFreq: 0.045      // Quantidade de "ondas" concêntricas
        }, options);

        this.setupCanvas();
        this.setupEventListeners();
        requestAnimationFrame((t) => this.animate(t));
    }

    isLightMode() {
        return document.documentElement.getAttribute('data-theme') === 'light';
    }

    getColors() {
        return this.isLightMode() ? this.config.colorsLight : this.config.colorsDark;
    }

    setupCanvas() {
        const resize = () => {
            this.canvas.width  = window.innerWidth;
            this.canvas.height = window.innerHeight;
        };
        resize();
        window.addEventListener('resize', () => {
            clearTimeout(this.resizeTimeout);
            this.resizeTimeout = setTimeout(resize, 200);
        });
    }

    setupEventListeners() {
        const updateMouse = (e) => {
            this.targetMouse.x = e.clientX || (e.touches && e.touches[0].clientX);
            this.targetMouse.y = e.clientY || (e.touches && e.touches[0].clientY);
        };

        document.addEventListener('mousemove', updateMouse);
        document.addEventListener('touchmove', updateMouse, { passive: true });
        
        // Esconde a bolha se o mouse sair da janela
        document.addEventListener('mouseleave', () => {
            this.targetMouse.x = -1000;
        });
    }

    // Hash pseudo-aleatório rápido para manter a cor do ponto consistente na grade
    getGridColor(ix, iy, colors) {
        const seed = ix * 1337 + iy * 31337;
        const rand = Math.abs(Math.sin(seed) * 43758.5453) % 1;
        return colors[Math.floor(rand * colors.length)];
    }

    animate(time) {
        const ctx = this.ctx;
        ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);

        // Suavização do movimento do mouse
        if (this.targetMouse.x !== -1000) {
            if (this.mouse.x === -1000) {
                this.mouse.x = this.targetMouse.x;
                this.mouse.y = this.targetMouse.y;
            } else {
                this.mouse.x += (this.targetMouse.x - this.mouse.x) * 0.06;
                this.mouse.y += (this.targetMouse.y - this.mouse.y) * 0.06;
            }
        } else {
            this.mouse.x = -1000;
        }

        // Se o mouse estiver fora, não desenha nada (tela limpa)
        if (this.mouse.x !== -1000) {
            const { spacing, maxRadius, maxSize, rippleSpeed, rippleFreq } = this.config;
            const colors = this.getColors();
            const isLight = this.isLightMode();
            
            // Define o grid apenas na área ao redor do mouse (Bounding Box)
            const startX = Math.floor((this.mouse.x - maxRadius) / spacing) * spacing;
            const startY = Math.floor((this.mouse.y - maxRadius) / spacing) * spacing;
            const endX = Math.ceil((this.mouse.x + maxRadius) / spacing) * spacing;
            const endY = Math.ceil((this.mouse.y + maxRadius) / spacing) * spacing;

            for (let x = startX; x <= endX; x += spacing) {
                for (let y = startY; y <= endY; y += spacing) {
                    
                    const dx = x - this.mouse.x;
                    const dy = y - this.mouse.y;
                    const dist = Math.sqrt(dx * dx + dy * dy);

                    // Corta pontos fora do raio circular
                    if (dist > maxRadius) continue;

                    // Distância normalizada (0 no mouse, 1 na borda)
                    const nd = dist / maxRadius;

                    // Envelope: Centro muito pequeno -> Aumenta -> Cai rapidamente na borda (gota d'água)
                    let env = 0;
                    if (nd < 0.75) {
                        env = 0.1 + 0.9 * Math.pow(nd / 0.75, 1.8);
                    } else {
                        env = (1 - nd) / 0.25;
                    }

                    // Onda concêntrica (pulsação animada ao longo do tempo)
                    const phase = dist * rippleFreq - time * rippleSpeed;
                    const pulse = 0.5 + 0.5 * Math.sin(phase); // Varia de 0 a 1 suavemente

                    // Tamanho e opacidade finais do ponto
                    const size = maxSize * env * (0.4 + 0.6 * pulse);
                    const alpha = env * (0.3 + 0.7 * pulse);

                    // Pula renderização de pontos praticamente invisíveis para ganhar performance
                    if (size < 0.2 || alpha < 0.02) continue;

                    // Efeito 3D Tilt: Pontos mais fortes são levemente empurrados para longe do centro
                    const pushAngle = Math.atan2(dy, dx);
                    const pushForce = env * pulse * 8; // Desloca até 8px
                    
                    const drawX = x + Math.cos(pushAngle) * pushForce;
                    const drawY = y + Math.sin(pushAngle) * pushForce;

                    // Cor do ponto (consistente com base na sua posição x,y na malha)
                    const color = this.getGridColor(x / spacing, y / spacing, colors);

                    // Renderização estritamente flat (sem sombras) para evitar artefatos em Light Mode
                    ctx.globalAlpha = isLight ? alpha * 0.8 : alpha;
                    ctx.fillStyle = color;
                    
                    ctx.beginPath();
                    ctx.arc(drawX, drawY, size, 0, Math.PI * 2);
                    ctx.fill();
                }
            }
            
            ctx.globalAlpha = 1;
        }

        requestAnimationFrame((t) => this.animate(t));
    }
}
