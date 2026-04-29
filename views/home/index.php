<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início — WMSModular</title>
    <meta name="description" content="WMSModular — Selecione a área de trabalho">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,300,0,0" />

    <style>
    /* ════════════════════════════════════════════════════════
       Neuromorphic UI — WMSModular Home
       Paleta WMS: Azul/Índigo em vez de Roxo
    ════════════════════════════════════════════════════════ */

    /* ── Tokens de Cor ── */
    :root {
        /* Dark mode (padrão) */
        --neu-bg:          #0f172a;
        --neu-surface:     #1e293b;
        --neu-surface-2:   #0d1829;
        --neu-shadow-drk:  #060d1a;
        --neu-shadow-lgt:  #2d3f58;
        --neu-primary:     #3b82f6;
        --neu-primary-dk:  #2563eb;
        --neu-primary-end: #6366f1;
        --neu-text:        #e2e8f0;
        --neu-text-muted:  #64748b;
        --neu-border:      rgba(59,130,246,0.12);
        --transition-fast: 150ms;
        --transition-norm: 300ms;
    }

    [data-theme="light"] {
        --neu-bg:          #dde3ef;
        --neu-surface:     #e8edf7;
        --neu-surface-2:   #c8d0e0;
        --neu-shadow-drk:  #b3bace;
        --neu-shadow-lgt:  #ffffff;
        --neu-text:        #1e293b;
        --neu-text-muted:  #64748b;
        --neu-border:      rgba(37,99,235,0.10);
    }

    /* ── Base ── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html, body {
        min-height: 100vh;
        background: var(--neu-bg);
        font-family: 'Inter', system-ui, sans-serif;
        color: var(--neu-text);
        overflow-x: hidden;
        transition: background 0.4s ease, color 0.4s ease;
    }

    /* ── Classes Neuromorphic ── */
    .neu-raised {
        background: var(--neu-surface);
        box-shadow:
            6px 6px 14px var(--neu-shadow-drk),
            -6px -6px 14px var(--neu-shadow-lgt);
    }
    .neu-raised-sm {
        background: var(--neu-surface);
        box-shadow:
            3px 3px 8px var(--neu-shadow-drk),
            -3px -3px 8px var(--neu-shadow-lgt);
    }
    .neu-inset {
        background: var(--neu-surface-2);
        box-shadow:
            inset 3px 3px 8px var(--neu-shadow-drk),
            inset -3px -3px 8px var(--neu-shadow-lgt);
    }
    .neu-btn {
        transition: transform var(--transition-fast), box-shadow var(--transition-fast);
        cursor: pointer;
        border: none;
        outline: none;
        font-family: inherit;
    }
    .neu-btn:hover { transform: translateY(-2px); }
    .neu-btn:active {
        transform: translateY(1px);
        box-shadow:
            inset 2px 2px 5px var(--neu-shadow-drk),
            inset -2px -2px 5px var(--neu-shadow-lgt);
    }

    /* ── Houdini PaintWorklet ── */
    @property --animation-tick { syntax: '<number>'; inherits: false; initial-value: 0; }
    @property --ring-radius    { syntax: '<number>'; inherits: false; initial-value: 100; }
    @property --ring-x         { syntax: '<number>'; inherits: false; initial-value: 50; }
    @property --ring-y         { syntax: '<number>'; inherits: false; initial-value: 50; }
    @property --ring-interactive { syntax: '<number>'; inherits: false; initial-value: 0; }

    @keyframes ripple { 0% { --animation-tick: 0; } 100% { --animation-tick: 1; } }
    @keyframes ring   { 0% { --ring-radius: 120; } 100% { --ring-radius: 260; } }

    #welcome-canvas {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        pointer-events: none;
        display: block;
        --ring-radius: 100;
        --ring-thickness: 500;
        --particle-count: 80;
        --particle-rows: 25;
        --particle-size: 2.5;
        --particle-color: #3b82f6;
        --particle-min-alpha: 0.08;
        --particle-max-alpha: 0.9;
        --seed: 42;
        background-image: paint(ring-particles);
        animation: ripple 6s linear infinite, ring 7s ease-in-out infinite alternate;
        transition: --ring-x 2s ease, --ring-y 2s ease;
    }
    [data-theme="light"] #welcome-canvas {
        --particle-color: #2563eb;
        --particle-max-alpha: 0.7;
    }

    /* ── Topbar Neuromorphic ── */
    #homeTopbar {
        position: fixed;
        top: 0; left: 0; right: 0;
        height: 60px;
        z-index: 30;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 28px;
        background: var(--neu-surface);
        box-shadow:
            0 4px 12px var(--neu-shadow-drk),
            0 1px 0 var(--neu-border);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }

    .top-brand {
        display: flex;
        align-items: center;
        gap: 11px;
        font-size: 15px;
        font-weight: 600;
        color: var(--neu-text-muted);
        letter-spacing: -0.2px;
    }
    .top-brand strong { color: var(--neu-primary); }

    .top-logo-icon {
        width: 32px; height: 32px;
        background: linear-gradient(135deg, var(--neu-primary), var(--neu-primary-end));
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 15px; font-weight: 900; color: #fff;
        flex-shrink: 0;
        box-shadow:
            3px 3px 8px var(--neu-shadow-drk),
            -1px -1px 4px var(--neu-shadow-lgt);
    }

    .top-actions { display: flex; align-items: center; gap: 8px; }

    #themeBtn {
        width: 38px; height: 38px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        font-size: 17px;
        display: flex; align-items: center; justify-content: center;
        transition: all 0.2s;
    }
    #themeBtn:hover { transform: scale(1.08); }

    .top-logout {
        display: flex; align-items: center; gap: 6px;
        padding: 7px 16px;
        border-radius: 10px;
        font-size: 13px; font-weight: 500;
        text-decoration: none;
        color: var(--neu-text-muted);
        transition: all 0.2s;
    }
    .top-logout:hover {
        color: #ef4444;
        transform: translateY(-1px);
    }

    /* ── Conteúdo Principal ── */
    #homeMain {
        position: relative;
        z-index: 10;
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
        gap: 14px;
        margin-bottom: 8px;
        flex-wrap: wrap;
        justify-content: center;
        text-align: center;
    }

    .greeting-wave {
        font-size: 30px;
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
        font-size: clamp(13px, 1.8vw, 16px);
        color: var(--neu-text-muted);
        font-weight: 400;
    }

    .greeting-name {
        display: block;
        font-size: clamp(22px, 3.5vw, 34px);
        font-weight: 700;
        letter-spacing: -0.5px;
        background: linear-gradient(135deg, var(--neu-text) 0%, var(--neu-primary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1.15;
    }

    .greeting-badge {
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        color: var(--neu-primary);
        letter-spacing: 1.5px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .greeting-sub {
        font-size: 13px;
        color: var(--neu-text-muted);
        margin: 0 0 40px;
        text-align: center;
    }

    /* ── Flash ── */
    .hflash {
        padding: 12px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 13px;
        font-weight: 500;
        animation: flashIn 0.4s ease;
        max-width: 600px;
        width: 100%;
        text-align: center;
    }
    @keyframes flashIn { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }
    .hflash.success { background: rgba(16,185,129,0.1); color: #10b981; border: 1px solid rgba(16,185,129,0.2); }
    .hflash.danger  { background: rgba(239,68,68,0.1);  color: #ef4444; border: 1px solid rgba(239,68,68,0.2); }

    /* ── Grid de Áreas ── */
    #areasGrid {
        display: grid;
        grid-template-columns: repeat(2, minmax(280px, 340px));
        gap: 22px;
        width: 100%;
        max-width: 730px;
    }
    @media (max-width: 680px) {
        #areasGrid { grid-template-columns: 1fr; max-width: 360px; }
    }

    /* ── Card Neuromorphic ── */
    .acard {
        position: relative;
        border-radius: 22px;
        padding: 26px 22px 22px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        text-decoration: none;
        color: inherit;
        cursor: pointer;
        overflow: hidden;
        /* Raised default */
        background: var(--neu-surface);
        box-shadow:
            8px 8px 18px var(--neu-shadow-drk),
            -8px -8px 18px var(--neu-shadow-lgt);
        /* Entrada */
        opacity: 0;
        transform: translateY(22px);
        animation: cardIn 0.5s ease forwards;
        transition:
            transform var(--transition-norm) ease,
            box-shadow var(--transition-norm) ease;
    }
    .acard:nth-child(1) { animation-delay: 0.05s; }
    .acard:nth-child(2) { animation-delay: 0.15s; }
    .acard:nth-child(3) { animation-delay: 0.25s; }
    .acard:nth-child(4) { animation-delay: 0.35s; }
    @keyframes cardIn { to { opacity: 1; transform: translateY(0); } }

    /* Barra colorida no topo (accent) */
    .acard::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: var(--c, var(--neu-primary));
        border-radius: 22px 22px 0 0;
        opacity: 0.7;
        transition: opacity 0.2s;
    }

    /* Glow interno sutil */
    .acard::after {
        content: '';
        position: absolute;
        top: -50%; right: -20%;
        width: 200px; height: 200px;
        background: radial-gradient(circle, var(--c, var(--neu-primary)), transparent 70%);
        opacity: 0.04;
        border-radius: 50%;
        transition: opacity 0.3s;
        pointer-events: none;
    }

    .acard:hover:not(.locked) {
        transform: translateY(-6px);
        box-shadow:
            12px 12px 24px var(--neu-shadow-drk),
            -12px -12px 24px var(--neu-shadow-lgt);
    }
    .acard:hover:not(.locked)::before { opacity: 1; }
    .acard:hover:not(.locked)::after  { opacity: 0.10; }

    .acard:active:not(.locked) {
        transform: translateY(0px);
        box-shadow:
            inset 4px 4px 10px var(--neu-shadow-drk),
            inset -4px -4px 10px var(--neu-shadow-lgt);
    }

    .acard.locked {
        opacity: 0.45;
        cursor: not-allowed;
    }
    .acard.locked:hover { transform: none; }

    /* Ícone */
    .acard-icon {
        width: 52px; height: 52px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
        transition: transform 0.3s;
        /* Inset sutil no ícone */
        box-shadow:
            inset 3px 3px 6px var(--neu-shadow-drk),
            inset -2px -2px 5px var(--neu-shadow-lgt);
        background: var(--neu-surface-2);
    }
    .acard:hover:not(.locked) .acard-icon {
        transform: scale(1.1) rotate(-4deg);
    }

    /* Título e desc */
    .acard-title {
        font-size: 17px;
        font-weight: 700;
        color: var(--neu-text);
        margin: 0;
        letter-spacing: -0.3px;
    }
    .acard-desc {
        font-size: 12px;
        color: var(--neu-text-muted);
        margin: 0;
        line-height: 1.55;
    }

    /* Badge */
    .acard-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        width: fit-content;
    }
    .acard-badge.active {
        background: rgba(16,185,129,0.08);
        color: #10b981;
        box-shadow:
            inset 1px 1px 3px rgba(0,0,0,0.15),
            inset -1px -1px 3px rgba(255,255,255,0.05);
    }
    .acard-badge.locked {
        background: rgba(100,116,139,0.08);
        color: var(--neu-text-muted);
        box-shadow:
            inset 1px 1px 3px rgba(0,0,0,0.1),
            inset -1px -1px 3px rgba(255,255,255,0.04);
    }

    /* Contador */
    .acard-modules {
        position: absolute;
        bottom: 14px; right: 16px;
        font-size: 10px;
        color: var(--neu-text-muted);
        font-variant-numeric: tabular-nums;
        opacity: 0.6;
    }

    /* ── Watermark ── */
    #homeWm {
        position: fixed;
        bottom: 16px; right: 20px;
        z-index: 20;
        font-size: 11px;
        font-weight: 700;
        color: var(--neu-text-muted);
        opacity: 0.5;
        user-select: none;
        pointer-events: none;
        letter-spacing: 0.3px;
    }

    /* ── Toast ── */
    .htst {
        position: fixed;
        bottom: 24px; left: 50%;
        transform: translateX(-50%) translateY(16px);
        padding: 11px 22px;
        border-radius: 12px;
        font-size: 13px; font-weight: 500;
        z-index: 9999;
        opacity: 0;
        pointer-events: none;
        transition: all 0.3s ease;
        white-space: nowrap;
        color: var(--neu-text);
        box-shadow:
            6px 6px 14px var(--neu-shadow-drk),
            -4px -4px 10px var(--neu-shadow-lgt);
        background: var(--neu-surface);
    }
    .htst.show { opacity: 1; transform: translateX(-50%) translateY(0); }

    /* ── Scrollbar discreta ── */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: var(--neu-bg); }
    ::-webkit-scrollbar-thumb { background: var(--neu-shadow-drk); border-radius: 3px; }

    /* ── Animação Shimmer de entrada ── */
    @keyframes shimmer-move {
        from { transform: translateX(-100%); }
        to   { transform: translateX(100%); }
    }
    </style>
</head>
<body>

    <!-- ░░ Houdini Ring Particles ░░ -->
    <div id="welcome-canvas" aria-hidden="true"></div>

    <!-- ░░ TOPBAR ░░ -->
    <header id="homeTopbar">
        <div class="top-brand">
            <div class="top-logo-icon">W</div>
            WMS<strong>Modular</strong>
        </div>
        <div class="top-actions">
            <button id="themeBtn" class="neu-raised-sm neu-btn" title="Alternar tema" aria-label="Tema" style="color:var(--neu-text-muted);">
                <span id="themeIcon" class="material-symbols-outlined">dark_mode</span>
            </button>
            <a href="/WMSModular/?page=auth&action=logout"
               class="top-logout neu-raised-sm"
               onclick="return confirm('Sair do sistema?')">
                <span class="material-symbols-outlined">logout</span> Sair
            </a>
        </div>
    </header>

    <!-- ░░ CONTEÚDO PRINCIPAL ░░ -->
    <main id="homeMain">

        <!-- Saudação -->
        <div class="greeting-wrap">
            <span class="greeting-wave"><span class="material-symbols-outlined">waving_hand</span></span>
            <div class="greeting-text">
                <p>Bem-vindo de volta,</p>
                <span class="greeting-name"><?= htmlspecialchars($userNome) ?></span>
            </div>
            <span class="greeting-badge neu-inset"><?= htmlspecialchars(strtoupper($userNivel)) ?></span>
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
                $canEnter  = (bool)$area['has_access'];
                $href      = $canEnter ? $area['first_page'] : null;
                $tag       = $canEnter ? 'a' : 'div';
                $badgeClass= $canEnter ? 'active' : 'locked';
                $badgeTxt  = $canEnter ? '<span class="material-symbols-outlined">check_circle</span> Acessar' : '<span class="material-symbols-outlined">lock</span> ' . htmlspecialchars($area['badge']);
                $cardClass = 'acard' . (!$canEnter ? ' locked' : '');
                $colorVar  = 'style="--c:' . htmlspecialchars($area['color']) . '"';
                $alertMsg  = 'toast(\'' . addslashes($area['name']) . ' está em desenvolvimento\')';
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

        /* ── Tema ── */
        const KEY = 'wms_theme';

        function applyTheme(t) {
            document.documentElement.setAttribute('data-theme', t);
            localStorage.setItem(KEY, t);
            var icon = document.getElementById('themeIcon');
            if (icon) {
                icon.textContent = t === 'dark' ? 'dark_mode' : 'light_mode';
            }
        }
        applyTheme(localStorage.getItem(KEY) || 'dark');

        document.getElementById('themeBtn').addEventListener('click', function () {
            var cur = document.documentElement.getAttribute('data-theme');
            applyTheme(cur === 'dark' ? 'light' : 'dark');
        });

        /* ── Houdini PaintWorklet ── */
        if ('paintWorklet' in CSS) {
            CSS.paintWorklet.addModule('/WMSModular/public/js/ringparticles.js');

            var isInteractive = false;
            var $canvas = document.getElementById('welcome-canvas');

            document.addEventListener('pointermove', function (e) {
                if (!isInteractive) { isInteractive = true; }
                $canvas.style.setProperty('--ring-x', (e.clientX / window.innerWidth)  * 100);
                $canvas.style.setProperty('--ring-y', (e.clientY / window.innerHeight) * 100);
                $canvas.style.setProperty('--ring-interactive', 1);
            });

            document.addEventListener('pointerleave', function () {
                isInteractive = false;
                $canvas.style.setProperty('--ring-x', 50);
                $canvas.style.setProperty('--ring-y', 50);
                $canvas.style.setProperty('--ring-interactive', 0);
            });
        }

        /* ── Flash auto-hide ── */
        document.addEventListener('DOMContentLoaded', function () {
            var flash = document.querySelector('.hflash');
            if (flash) {
                setTimeout(function () {
                    flash.style.transition = 'opacity 0.35s';
                    flash.style.opacity = '0';
                    setTimeout(function () { flash.remove(); }, 380);
                }, 4000);
            }
        });

        /* ── Toast ── */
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
