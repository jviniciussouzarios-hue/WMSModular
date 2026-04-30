<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — WMSModular</title>
    <meta name="description" content="WMSModular — Sistema de Gestão de Armazém">
    <link rel="stylesheet" href="/WMSModular/public/css/app.css?v=<?= time() ?>">

    <style>
    html, body {
        margin: 0; padding: 0;
        min-height: 100vh;
        background: var(--bg-deep, #0f172a);
        font-family: 'Inter', system-ui, sans-serif;
        overflow: hidden;
    }
    [data-theme="light"] body { background: var(--bg-deep, #dde3ef); }

    /* Houdini Ring Particles Canvas */
    @property --animation-tick { syntax: '<number>'; inherits: false; initial-value: 0; }
    @property --ring-radius    { syntax: '<number>'; inherits: false; initial-value: 100; }
    @property --ring-x         { syntax: '<number>'; inherits: false; initial-value: 50; }
    @property --ring-y         { syntax: '<number>'; inherits: false; initial-value: 50; }
    @property --ring-interactive { syntax: '<number>'; inherits: false; initial-value: 0; }

    @keyframes ripple { 0% { --animation-tick: 0; } 100% { --animation-tick: 1; } }
    @keyframes ring   { 0% { --ring-radius: 120; } 100% { --ring-radius: 260; } }

    #loginCanvas {
        position: fixed;
        inset: 0;
        width: 100%; height: 100%;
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
    [data-theme="light"] #loginCanvas {
        --particle-color: #2563eb;
        --particle-max-alpha: 0.7;
    }

    /* Toggle de tema — canto superior direito */
    #loginThemeBtn {
        position: fixed;
        top: 18px; right: 18px;
        z-index: 30;
        width: 38px; height: 38px;
        border-radius: 10px;
        background: rgba(17,24,39,0.75);
        border: 1px solid rgba(59,130,246,0.2);
        color: #94a3b8;
        font-size: 17px;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: all 0.2s;
        backdrop-filter: blur(8px);
    }
    #loginThemeBtn:hover {
        background: rgba(59,130,246,0.15);
        color: #f1f5f9;
        border-color: rgba(59,130,246,0.4);
    }
    [data-theme="light"] #loginThemeBtn {
        background: rgba(255,255,255,0.75);
        color: #374151;
        border-color: rgba(37,99,235,0.15);
    }

    /* Centraliza o card */
    #loginCenter {
        position: relative;
        z-index: 10;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    /* Card */
    #loginCard {
        background: var(--neu-surface);
        border-radius: 22px;
        padding: 44px 38px;
        width: 100%;
        max-width: 400px;
        box-shadow: var(--neu-raised);
        animation: cardFadeIn 0.5s cubic-bezier(0.4,0,0.2,1) both;
    }
    [data-theme="light"] #loginCard {
        background: var(--neu-surface);
        box-shadow: var(--neu-raised);
    }
    @keyframes cardFadeIn {
        from { opacity: 0; transform: translateY(18px) scale(0.97); }
        to   { opacity: 1; transform: translateY(0)    scale(1);    }
    }

    /* Brand */
    .login-brand { text-align: center; margin-bottom: 34px; }
    .login-brand-icon {
        width: 62px; height: 62px;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        border-radius: 16px;
        display: inline-flex;
        align-items: center; justify-content: center;
        font-size: 28px; font-weight: 900; color: #fff;
        margin-bottom: 14px;
        box-shadow: 0 8px 30px rgba(59,130,246,0.35);
        animation: pulse 3s ease-in-out infinite alternate;
    }
    @keyframes pulse {
        from { box-shadow: 0 8px 30px rgba(59,130,246,0.35); }
        to   { box-shadow: 0 8px 44px rgba(139,92,246,0.5); }
    }
    .login-brand h1 {
        font-size: 22px; font-weight: 800;
        color: #f1f5f9;
        margin: 0 0 5px;
        letter-spacing: -0.4px;
    }
    [data-theme="light"] .login-brand h1 { color: #0f172a; }
    .login-brand h1 span { color: #3b82f6; }
    .login-brand p { font-size: 12px; color: #64748b; margin: 0; }

    /* Flash */
    .login-flash {
        padding: 10px 16px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 13px;
        font-weight: 500;
        animation: flashIn 0.3s ease;
    }
    @keyframes flashIn { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:translateY(0); } }
    .login-flash.success { background: rgba(16,185,129,0.12); color: #10b981; border: 1px solid rgba(16,185,129,0.2); }
    .login-flash.danger  { background: rgba(239,68,68,0.12);  color: #ef4444; border: 1px solid rgba(239,68,68,0.2); }
    .login-flash.warning { background: rgba(245,158,11,0.12); color: #f59e0b; border: 1px solid rgba(245,158,11,0.2); }

    /* Form */
    .lbl {
        display: block;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: #64748b;
        margin-bottom: 6px;
    }
    [data-theme="light"] .lbl { color: #6b7280; }

    .lgroup { margin-bottom: 16px; }

    .linput {
        width: 100%;
        padding: 11px 14px;
        background: var(--bg-input);
        border: none;
        box-shadow: var(--neu-inset);
        border-radius: 10px;
        color: var(--text-primary);
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition: var(--transition-fast);
        box-sizing: border-box;
    }
    .linput:focus {
        box-shadow: var(--neu-inset), var(--shadow-glow);
    }
    .linput::placeholder { color: var(--text-muted); }

    .pw-wrap { position: relative; }
    .pw-wrap .linput { padding-right: 42px; }
    .pw-eye {
        position: absolute;
        right: 12px; top: 50%;
        transform: translateY(-50%);
        background: none; border: none;
        cursor: pointer;
        font-size: 15px;
        color: #475569;
        padding: 4px;
        line-height: 1;
        transition: color 0.15s;
    }
    .pw-eye:hover { color: #94a3b8; }

    .lbtn {
        width: 100%;
        padding: 12px;
        background: var(--neu-surface);
        box-shadow: var(--neu-raised-sm);
        border: none;
        border-radius: 10px;
        color: var(--accent);
        font-family: inherit;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        margin-top: 6px;
        transition: var(--transition-fast);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .lbtn:hover { 
        transform: translateY(-2px); 
        box-shadow: var(--neu-raised); 
    }
    .lbtn:active {
        transform: translateY(1px);
        box-shadow: var(--neu-inset);
    }
    .lbtn:disabled { opacity: 0.65; cursor: not-allowed; transform: none; }

    .lspinner {
        display: none;
        width: 16px; height: 16px;
        border: 2px solid rgba(255,255,255,0.3);
        border-top-color: #fff;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
    }
    .lbtn.loading .lspinner { display: block; }
    .lbtn.loading .lbl-txt  { opacity: 0.7; }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* Footer do card */
    .lfooter {
        display: flex;
        justify-content: space-between;
        margin-top: 22px;
        padding-top: 14px;
        border-top: 1px solid rgba(30,58,95,0.5);
        font-size: 11px;
        color: #475569;
    }
    [data-theme="light"] .lfooter { border-top-color: #e5e7eb; color: #9ca3af; }
    .lfooter .lver {
        background: rgba(30,41,59,0.7);
        padding: 2px 8px;
        border-radius: 10px;
        font-family: monospace;
        font-size: 10px;
        letter-spacing: 0.3px;
    }
    [data-theme="light"] .lfooter .lver { background: #f1f5f9; }

    /* Watermark */
    #loginWm {
        position: fixed;
        bottom: 14px; right: 18px;
        z-index: 30;
        font-size: 11px;
        font-weight: 700;
        color: #94a3b8;
        opacity: 0.6;
        user-select: none;
        pointer-events: none;
        text-shadow: 0 1px 3px rgba(0,0,0,0.6);
    }
    [data-theme="light"] #loginWm { color: #374151; opacity: 0.45; text-shadow: none; }
    </style>
</head>
<body>


    <!-- Houdini Ring Particles (z:0) -->
    <div id="loginCanvas" aria-hidden="true"></div>

    <!-- Toggle de tema (z:30) -->
    <button id="loginThemeBtn" aria-label="Alternar tema">
        <span id="loginThemeIcon">🌙</span>
    </button>

    <!-- Centro do login (z:10) -->
    <div id="loginCenter">
        <div id="loginCard">

            <!-- Brand -->
            <div class="login-brand">
                <div class="login-brand-icon">W</div>
                <h1>WMS<span>Modular</span></h1>
                <p>Sistema de Gestão de Armazém</p>
            </div>

            <!-- Flash -->
            <?php if (isset($_SESSION['flash'])): ?>
                <div class="login-flash <?= htmlspecialchars($_SESSION['flash']['type']) ?>">
                    <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>

            <!-- Formulário -->
            <form id="loginForm" method="POST"
                  action="/WMSModular/?page=auth&action=login" novalidate>
                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars($csrf_token ?? '') ?>">

                <div class="lgroup">
                    <label class="lbl" for="login">Usuário</label>
                    <input class="linput" type="text" id="login" name="login"
                           placeholder="Digite seu login"
                           required autofocus
                           autocomplete="username" maxlength="50">
                </div>

                <div class="lgroup">
                    <label class="lbl" for="senha">Senha</label>
                    <div class="pw-wrap">
                        <input class="linput" type="password" id="senha" name="senha"
                               placeholder="Digite sua senha"
                               required autocomplete="current-password" maxlength="128">
                        <button type="button" class="pw-eye" id="pwEye"
                                aria-label="Mostrar/ocultar senha">👁</button>
                    </div>
                </div>

                <button type="submit" class="lbtn" id="loginBtn">
                    <span class="lbl-txt">Entrar</span>
                    <span class="lspinner"></span>
                </button>

                <div class="lfooter">
                    <span>WMSModular © <?= date('Y') ?></span>
                    <span class="lver">v2.0</span>
                </div>
            </form>

        </div>
    </div>

    <!-- Watermark -->
    <div id="loginWm">© JRios</div>

    <script>
    (function () {

        /* ── Tema ──────────────────────────────────────────── */
        var KEY = 'wms_theme';
        function applyTheme(t) {
            document.documentElement.setAttribute('data-theme', t);
            localStorage.setItem(KEY, t);
            document.getElementById('loginThemeIcon').textContent = t === 'dark' ? '🌙' : '☀️';
        }
        applyTheme(localStorage.getItem(KEY) || 'dark');
        document.getElementById('loginThemeBtn').addEventListener('click', function () {
            var cur = document.documentElement.getAttribute('data-theme');
            applyTheme(cur === 'dark' ? 'light' : 'dark');
        });

        /* ── Mostrar/ocultar senha ───────────────────────── */
        var eye  = document.getElementById('pwEye');
        var pwd  = document.getElementById('senha');
        if (eye && pwd) {
            eye.addEventListener('click', function () {
                pwd.type = pwd.type === 'password' ? 'text' : 'password';
                eye.textContent = pwd.type === 'password' ? '👁' : '🙈';
            });
        }

        /* ── Loading no submit ───────────────────────────── */
        document.getElementById('loginForm')?.addEventListener('submit', function () {
            var btn = document.getElementById('loginBtn');
            if (btn) { btn.classList.add('loading'); btn.disabled = true; }
        });

        /* ── Flash auto-hide ─────────────────────────────── */
        document.addEventListener('DOMContentLoaded', function () {
            var fl = document.querySelector('.login-flash');
            if (fl) {
                setTimeout(function () {
                    fl.style.opacity    = '0';
                    fl.style.transition = 'opacity 0.3s';
                    setTimeout(function () { fl.remove(); }, 350);
                }, 4500);
            }
        });

    }());
    </script>

    <!-- Houdini Ring Particles Worklet -->
    <script>
    (function() {
        if ('paintWorklet' in CSS) {
            CSS.paintWorklet.addModule('/WMSModular/public/js/ringparticles.js');

            var $canvas = document.getElementById('loginCanvas');
            document.addEventListener('pointermove', function(e) {
                $canvas.style.setProperty('--ring-x', (e.clientX / window.innerWidth)  * 100);
                $canvas.style.setProperty('--ring-y', (e.clientY / window.innerHeight) * 100);
                $canvas.style.setProperty('--ring-interactive', 1);
            });
            document.addEventListener('pointerleave', function() {
                $canvas.style.setProperty('--ring-x', 50);
                $canvas.style.setProperty('--ring-y', 50);
                $canvas.style.setProperty('--ring-interactive', 0);
            });
        }
    }());
    </script>

</body>
</html>
