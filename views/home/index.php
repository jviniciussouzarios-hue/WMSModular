<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início — WMSModular</title>
    <meta name="description" content="WMSModular — Selecione a área de trabalho">
    <link rel="stylesheet" href="/WMSModular/public/css/app.css">

    <style>
    /* ── Reset desta página ── */
    html, body {
        margin: 0; padding: 0;
        min-height: 100vh;
        background: #060a13;
        font-family: 'Inter', system-ui, sans-serif;
        color: #f1f5f9;
        overflow-x: hidden;
    }

    [data-theme="light"] body {
        background: #f0f4ff;
        color: #0f172a;
    }

    /* ── Houdini PaintWorklet (Antigravity Mesh) ── */

    /* @property MUST be top-level (not inside @supports) */
    @property --animation-tick { syntax: '<number>'; inherits: false; initial-value: 0; }
    @property --ring-radius { syntax: '<number>'; inherits: false; initial-value: 100; }
    @property --ring-x { syntax: '<number>'; inherits: false; initial-value: 50; }
    @property --ring-y { syntax: '<number>'; inherits: false; initial-value: 50; }
    @property --ring-interactive { syntax: '<number>'; inherits: false; initial-value: 0; }

    @keyframes ripple { 0% { --animation-tick: 0; } 100% { --animation-tick: 1; } }
    @keyframes ring   { 0% { --ring-radius: 150; } 100% { --ring-radius: 250; } }

    #welcome {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        pointer-events: none;
        display: block;

        /* Worklet params */
        --ring-radius: 100;
        --ring-thickness: 600;
        --particle-count: 80;
        --particle-rows: 25;
        --particle-size: 2.5;
        --particle-color: #3b82f6;
        --particle-min-alpha: 0.1;
        --particle-max-alpha: 1.0;
        --seed: 200;

        background-image: paint(ring-particles);
        animation: ripple 6s linear infinite, ring 6s ease-in-out infinite alternate;
        transition: --ring-x 3s ease, --ring-y 3s ease;
    }

    [data-theme="light"] #welcome {
        --particle-color: #2563eb;
    }

    /* ── Topbar ── */
    #homeTopbar {
        position: fixed;
        top: 0; left: 0; right: 0;
        height: 58px;
        z-index: 20;           /* ACIMA do canvas */
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 24px;
        background: rgba(6, 10, 19, 0.72);
        border-bottom: 1px solid rgba(59, 130, 246, 0.15);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
    }
    [data-theme="light"] #homeTopbar {
        background: rgba(240,244,255,0.82);
        border-bottom-color: rgba(37,99,235,0.12);
    }

    .top-brand {
        display: flex; align-items: center; gap: 10px;
        font-size: 15px; font-weight: 600;
        color: #94a3b8;
    }
    .top-brand strong { color: #3b82f6; }
    [data-theme="light"] .top-brand { color: #374151; }

    .top-logo-icon {
        width: 30px; height: 30px;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        border-radius: 7px;
        display: flex; align-items: center; justify-content: center;
        font-size: 15px; font-weight: 900; color: #fff;
        flex-shrink: 0;
    }

    .top-actions {
        display: flex; align-items: center; gap: 8px;
    }

    #themeBtn {
        width: 36px; height: 36px;
        border-radius: 8px;
        background: rgba(30,41,59,0.7);
        border: 1px solid rgba(59,130,246,0.2);
        color: #94a3b8;
        cursor: pointer;
        font-size: 16px;
        display: flex; align-items: center; justify-content: center;
        transition: all 0.2s;
    }
    #themeBtn:hover { background: rgba(59,130,246,0.15); color: #f1f5f9; }
    [data-theme="light"] #themeBtn { background: rgba(255,255,255,0.7); color: #374151; }

    .top-logout {
        display: flex; align-items: center; gap: 5px;
        padding: 7px 14px;
        border-radius: 8px;
        background: rgba(30,41,59,0.7);
        border: 1px solid rgba(59,130,246,0.15);
        color: #94a3b8;
        font-size: 13px; font-weight: 500;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s;
    }
    .top-logout:hover {
        background: rgba(239,68,68,0.12);
        border-color: rgba(239,68,68,0.3);
        color: #ef4444;
    }

    /* ── Centro da página ── */
    #homeMain {
        position: relative;
        z-index: 10;          /* ACIMA do canvas (0) */
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 80px 20px 60px;
        gap: 0;
    }

    /* ── Saudação ── */
    .greeting-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 6px;
        flex-wrap: wrap;
        justify-content: center;
        text-align: center;
    }

    .greeting-wave {
        font-size: 32px;
        display: inline-block;
        animation: wave 2.5s ease-in-out infinite;
        transform-origin: 70% 70%;
    }
    @keyframes wave {
        0%,100% { transform: rotate(0deg); }
        20%      { transform: rotate(20deg); }
        40%      { transform: rotate(-8deg); }
        60%      { transform: rotate(16deg); }
        80%      { transform: rotate(-4deg); }
    }

    .greeting-text { text-align: center; }
    .greeting-text p {
        margin: 0;
        font-size: clamp(14px, 2vw, 18px);
        color: #94a3b8;
        font-weight: 400;
    }
    [data-theme="light"] .greeting-text p { color: #4b5563; }

    .greeting-name {
        display: block;
        font-size: clamp(22px, 3.5vw, 34px);
        font-weight: 800;
        letter-spacing: -0.5px;
        background: linear-gradient(135deg, #f1f5f9 0%, #3b82f6 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1.15;
    }
    [data-theme="light"] .greeting-name {
        background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);
        -webkit-background-clip: text;
        background-clip: text;
    }

    .greeting-badge {
        padding: 4px 12px;
        background: rgba(59,130,246,0.12);
        border: 1px solid rgba(59,130,246,0.25);
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        color: #3b82f6;
        letter-spacing: 1.5px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .greeting-sub {
        font-size: 13px;
        color: #64748b;
        margin: 0 0 36px;
        text-align: center;
    }
    [data-theme="light"] .greeting-sub { color: #6b7280; }

    /* ── Flash ── */
    .hflash {
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
        font-weight: 500;
        animation: flashIn 0.4s ease;
        max-width: 600px;
        width: 100%;
        text-align: center;
    }
    @keyframes flashIn { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }
    .hflash.success { background: rgba(16,185,129,0.12); color: #10b981; border: 1px solid rgba(16,185,129,0.25); }
    .hflash.danger  { background: rgba(239,68,68,0.12);  color: #ef4444; border: 1px solid rgba(239,68,68,0.25); }

    /* ── Grid de áreas ── */
    #areasGrid {
        display: grid;
        grid-template-columns: repeat(2, minmax(280px, 340px));
        gap: 18px;
        width: 100%;
        max-width: 720px;
    }
    @media (max-width: 680px) {
        #areasGrid { grid-template-columns: 1fr; max-width: 360px; }
    }

    /* ── Card ── */
    .acard {
        position: relative;
        background: rgba(17, 24, 39, 0.85);
        border: 1px solid rgba(30, 58, 95, 0.7);
        border-radius: 18px;
        padding: 26px 22px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        text-decoration: none;
        color: inherit;
        cursor: pointer;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        /* Animação de entrada */
        opacity: 0;
        transform: translateY(20px);
        animation: cardIn 0.5s ease forwards;
    }
    .acard:nth-child(1) { animation-delay: 0.05s; }
    .acard:nth-child(2) { animation-delay: 0.15s; }
    .acard:nth-child(3) { animation-delay: 0.25s; }
    .acard:nth-child(4) { animation-delay: 0.35s; }
    @keyframes cardIn {
        to { opacity: 1; transform: translateY(0); }
    }

    [data-theme="light"] .acard {
        background: rgba(255,255,255,0.88);
        border-color: rgba(199,217,240,0.9);
        backdrop-filter: blur(6px);
    }

    /* Barra colorida no topo */
    .acard::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: var(--c, #3b82f6);
        border-radius: 18px 18px 0 0;
        opacity: 0.8;
        transition: opacity 0.2s;
    }

    /* Glow de fundo */
    .acard::after {
        content: '';
        position: absolute;
        top: -40%; right: -20%;
        width: 180px; height: 180px;
        background: radial-gradient(circle, var(--c, #3b82f6), transparent 70%);
        opacity: 0.07;
        border-radius: 50%;
        transition: opacity 0.3s;
        pointer-events: none;
    }

    .acard:hover:not(.locked)::after { opacity: 0.18; }

    .acard:hover:not(.locked) {
        transform: translateY(-5px);
        border-color: var(--c, #3b82f6);
        box-shadow: 0 16px 48px rgba(0,0,0,0.35),
                    0 0 24px rgba(59,130,246,0.1);
    }

    .acard.locked {
        opacity: 0.48;
        cursor: not-allowed;
    }
    .acard.locked:hover { transform: none; }

    /* Ícone */
    .acard-icon {
        width: 52px; height: 52px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 24px;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.08);
        flex-shrink: 0;
        transition: transform 0.3s;
    }
    [data-theme="light"] .acard-icon {
        background: rgba(0,0,0,0.04);
        border-color: rgba(0,0,0,0.06);
    }
    .acard:hover:not(.locked) .acard-icon { transform: scale(1.1) rotate(-4deg); }

    /* Título e descrição */
    .acard-title {
        font-size: 18px;
        font-weight: 700;
        color: #f1f5f9;
        margin: 0;
        letter-spacing: -0.3px;
    }
    [data-theme="light"] .acard-title { color: #0f172a; }

    .acard-desc {
        font-size: 12px;
        color: #64748b;
        margin: 0;
        line-height: 1.5;
    }
    [data-theme="light"] .acard-desc { color: #6b7280; }

    /* Badge */
    .acard-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        width: fit-content;
    }
    .acard-badge.active {
        background: rgba(16,185,129,0.12);
        color: #10b981;
        border: 1px solid rgba(16,185,129,0.25);
    }
    .acard-badge.locked {
        background: rgba(100,116,139,0.12);
        color: #64748b;
        border: 1px solid rgba(100,116,139,0.2);
    }

    /* Contador de módulos */
    .acard-modules {
        position: absolute;
        bottom: 14px; right: 16px;
        font-size: 10px;
        color: #475569;
        font-family: 'JetBrains Mono', monospace;
    }
    [data-theme="light"] .acard-modules { color: #9ca3af; }

    /* ── Watermark ── */
    #homeWm {
        position: fixed;
        bottom: 16px; right: 20px;
        z-index: 20;
        font-size: 12px;
        font-weight: 700;
        color: #94a3b8;
        opacity: 0.7;
        user-select: none;
        pointer-events: none;
        letter-spacing: 0.3px;
        text-shadow: 0 1px 4px rgba(0,0,0,0.5);
    }
    [data-theme="light"] #homeWm { color: #374151; opacity: 0.5; text-shadow: none; }

    /* ── Toast ── */
    .htst {
        position: fixed;
        bottom: 24px; left: 50%;
        transform: translateX(-50%) translateY(16px);
        padding: 11px 22px;
        border-radius: 10px;
        font-size: 13px; font-weight: 500;
        z-index: 9999;
        opacity: 0;
        pointer-events: none;
        transition: all 0.3s ease;
        white-space: nowrap;
        background: #1e293b;
        color: #f1f5f9;
        border: 1px solid #334155;
        box-shadow: 0 8px 32px rgba(0,0,0,0.4);
    }
    .htst.show { opacity: 1; transform: translateX(-50%) translateY(0); }
    </style>
</head>
<body>

    <!-- ░░ Houdini Mesh — sempre atrás (z-index:0) ░░ -->
    <div id="welcome" aria-hidden="true"></div>

    <!-- ░░ TOPBAR (z-index:20) ░░ -->
    <header id="homeTopbar">
        <div class="top-brand">
            <div class="top-logo-icon">W</div>
            WMS<strong>Modular</strong>
        </div>
        <div class="top-actions">
            <button id="themeBtn" title="Alternar tema" aria-label="Tema">
                <span id="themeIcon">🌙</span>
            </button>
            <a href="/WMSModular/?page=auth&action=logout"
               class="top-logout"
               onclick="return confirm('Sair do sistema?')">
                ⏻ Sair
            </a>
        </div>
    </header>

    <!-- ░░ CONTEÚDO PRINCIPAL (z-index:10) ░░ -->
    <main id="homeMain">

        <!-- Saudação -->
        <div class="greeting-wrap">
            <span class="greeting-wave">👋</span>
            <div class="greeting-text">
                <p>Bem-vindo de volta,</p>
                <span class="greeting-name"><?= htmlspecialchars($userNome) ?></span>
            </div>
            <span class="greeting-badge"><?= htmlspecialchars(strtoupper($userNivel)) ?></span>
        </div>

        <p class="greeting-sub">Selecione a área de trabalho para começar</p>

        <!-- Flash -->
        <?php if (isset($_SESSION['flash'])): ?>
            <div class="hflash <?= $_SESSION['flash']['type'] ?>">
                <?= htmlspecialchars($_SESSION['flash']['message']) ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <!-- Grid de Áreas -->
        <div id="areasGrid">
            <?php foreach ($areas as $areaId => $area):
                $canEnter  = (bool)$area['has_access'];   // true = unlocked + tem nível
                $href      = $canEnter ? $area['first_page'] : null;
                $tag       = $canEnter ? 'a' : 'div';
                $badgeClass= $canEnter ? 'active' : 'locked';
                $badgeTxt  = $canEnter ? '✓ Acessar →' : '🔒 ' . htmlspecialchars($area['badge']);
                $cardClass = 'acard' . (!$canEnter ? ' locked' : '');
                $colorVar  = 'style="--c:' . htmlspecialchars($area['color']) . '"';
                $alertMsg  = 'toast(\'⌛ ' . addslashes($area['name']) . ' está em desenvolvimento\')';
            ?>
            <<?= $tag
                ?> class="<?= $cardClass ?>" <?= $colorVar ?>
                <?= $href  ? 'href="' . htmlspecialchars($href) . '"' : '' ?>
                <?= !$canEnter ? 'role="button" tabindex="0" onclick="' . $alertMsg . '"' : '' ?>
                id="area-<?= htmlspecialchars($areaId) ?>"
                aria-label="<?= htmlspecialchars($area['name']) ?>"
            >
                <div class="acard-icon"><?= $area['icon'] ?></div>

                <div>
                    <h2 class="acard-title"><?= htmlspecialchars($area['name']) ?></h2>
                    <p  class="acard-desc"><?= htmlspecialchars($area['description']) ?></p>
                </div>

                <span class="acard-badge <?= $badgeClass ?>"><?= $badgeTxt ?></span>

                <span class="acard-modules"><?= count($area['items']) ?> módulos</span>
            </<?= $tag ?>>
            <?php endforeach; ?>
        </div>

    </main>

    <!-- ░░ WATERMARK ░░ -->
    <div id="homeWm">© JRios <?= date('Y') ?></div>

    <!-- ░░ SCRIPTS ░░ -->
    <script>
    (function () {

        /* ── Tema ───────────────────────────────────────────── */
        const KEY = 'wms_theme';
        function applyTheme(t) {
            document.documentElement.setAttribute('data-theme', t);
            localStorage.setItem(KEY, t);
            document.getElementById('themeIcon').textContent = t === 'dark' ? '🌙' : '☀️';
        }
        applyTheme(localStorage.getItem(KEY) || 'dark');
        document.getElementById('themeBtn').addEventListener('click', function () {
            var cur = document.documentElement.getAttribute('data-theme');
            applyTheme(cur === 'dark' ? 'light' : 'dark');
        });

        /* ── Floating Balls (Houdini PaintWorklet) ──────────── */
        if ('paintWorklet' in CSS) {
            CSS.paintWorklet.addModule('/WMSModular/public/js/ringparticles.js');
            
            var isInteractive = false;
            var $welcome = document.getElementById('welcome');
            
            document.addEventListener('pointermove', function(e) {
                if (!isInteractive) { $welcome.classList.add('interactive'); isInteractive = true; }
                $welcome.style.setProperty('--ring-x', (e.clientX / window.innerWidth) * 100);
                $welcome.style.setProperty('--ring-y', (e.clientY / window.innerHeight) * 100);
                $welcome.style.setProperty('--ring-interactive', 1);
            });
            
            document.addEventListener('pointerleave', function(e) {
                $welcome.classList.remove('interactive'); isInteractive = false;
                $welcome.style.setProperty('--ring-x', 50);
                $welcome.style.setProperty('--ring-y', 50);
                $welcome.style.setProperty('--ring-interactive', 0);
            });
        }

        /* ── Flash auto-hide ────────────────────────────────── */
        document.addEventListener('DOMContentLoaded', function () {
            var flash = document.querySelector('.hflash');
            if (flash) {
                setTimeout(function () {
                    flash.style.opacity = '0';
                    flash.style.transition = 'opacity 0.3s';
                    setTimeout(function () { flash.remove(); }, 350);
                }, 4000);
            }
        });

        /* ── Toast ──────────────────────────────────────────── */
        window.toast = function (msg) {
            var el = document.createElement('div');
            el.className = 'htst';
            el.textContent = msg;
            document.body.appendChild(el);
            requestAnimationFrame(function () {
                requestAnimationFrame(function () { el.classList.add('show'); });
            });
            setTimeout(function () {
                el.classList.remove('show');
                setTimeout(function () { el.remove(); }, 350);
            }, 3200);
        };

    }());
    </script>

</body>
</html>
