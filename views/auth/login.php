<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — WMSModular</title>
    <meta name="description" content="WMSModular — Sistema de Gestão de Armazém">
    <link rel="stylesheet" href="/WMSModular/public/css/app.css?v=<?= time() ?>">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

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
    }
    #loginCanvas canvas { display:block; width:100%; height:100%; }

    /* Toggle de tema — canto superior direito */
    #loginThemeWrapper {
        position: fixed;
        top: 32px; right: 32px;
        z-index: 30;
        transform: scale(0.95);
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

    /* NEW THEME TOGGLE */
    .theme-toggle {
      font-size: 10px;
      --toggle-width: 5.625em;
      --toggle-height: 2.5em;
      --radius-pill: 100em;
      --sun-diameter: 2.125em;
      --sun-offset: calc((var(--toggle-height) - var(--sun-diameter)) / 2);
      --bg-toggle-light: #3d7eae;
      --bg-toggle-dark: #1d1f2c;
      --color-sun: #ecca2f;
      --color-moon: #c4c9d1;
      --color-crater: #959db1;
      --color-star: #fff;
      --color-cloud-front: #f3fdff;
      --color-cloud-back: #aacadf;
      --shadow-primary: rgba(0, 0, 0, 0.25);
      --shadow-highlight: rgba(255, 255, 255, 0.94);
      --halo-color: rgba(255, 255, 255, 0.1);
      --transition-standard: 0.3s ease;
      background: none; border: none; outline: none; padding: 0; cursor: pointer; -webkit-tap-highlight-color: transparent; display: inline-block;
    }
    .theme-toggle__container { width: var(--toggle-width); height: var(--toggle-height); background-color: var(--bg-toggle-light); border-radius: var(--radius-pill); cursor: pointer; position: relative; transition: background-color var(--transition-standard); overflow: hidden; box-shadow: 0.06em 0.06em 0.125em var(--shadow-highlight); }
    [data-theme="dark"] .theme-toggle__container { background-color: var(--bg-toggle-dark); box-shadow: 0.06em 0.06em 0.125em rgba(255,255,255,0.05); }
    .theme-toggle__container::after { content: ""; position: absolute; inset: 0; box-shadow: 0em 0.05em 0.187em rgba(0, 0, 0, 0.5) inset; border-radius: var(--radius-pill); pointer-events: none; }
    .theme-toggle__sun { width: var(--sun-diameter); height: var(--sun-diameter); background-color: var(--color-sun); border-radius: 50%; position: absolute; top: var(--sun-offset); transform: translateX(var(--sun-offset)); box-shadow: 0.05em 0.125em 0.125em var(--shadow-primary), 0em 0.05em 0.125em var(--shadow-primary), 0.05em 0.05em 0.05em 0em rgba(254, 255, 239, 0.61) inset, 0em -0.05em 0.05em 0em #a1872a inset, 0 0 0 0.625em var(--halo-color), 0 0 0 1.25em var(--halo-color), 0 0 0 1.875em var(--halo-color); transition: transform var(--transition-standard); overflow: hidden; }
    [data-theme="dark"] .theme-toggle__container .theme-toggle__sun { transform: translateX(calc(var(--toggle-width) - var(--sun-diameter) - var(--sun-offset))); }
    .theme-toggle__moon-mask { position: relative; width: 100%; height: 100%; background-color: var(--color-moon); border-radius: inherit; transform: translateX(100%); transition: transform var(--transition-standard); box-shadow: 0.062em 0.062em 0.062em 0em rgba(254, 255, 239, 0.61) inset, 0em -0.062em 0.062em 0em #969696 inset; }
    [data-theme="dark"] .theme-toggle__container .theme-toggle__moon-mask { transform: translateX(0); }
    .theme-toggle__crater { position: absolute; background-color: var(--color-crater); border-radius: 50%; box-shadow: 0em 0.03em 0.06em var(--shadow-primary) inset; }
    .theme-toggle__crater:nth-of-type(1) { top: 0.75em; left: 0.3em; width: 0.75em; height: 0.75em; }
    .theme-toggle__crater:nth-of-type(2) { top: 0.9em; left: 1.375em; width: 0.375em; height: 0.375em; }
    .theme-toggle__crater:nth-of-type(3) { top: 0.3em; left: 0.8em; width: 0.25em; height: 0.25em; }
    .theme-toggle__stars { position: absolute; left: 0.3em; transform: translateY(-2em); transition: transform var(--transition-standard); width: 2.75em; color: var(--color-star); }
    [data-theme="dark"] .theme-toggle__container .theme-toggle__stars { transform: translateY(0.5em); }
    .theme-toggle__clouds { position: absolute; left: 0.3em; top: 2em; transform: translateY(0); width: 1.25em; height: 1.25em; background-color: var(--color-cloud-front); border-radius: 50%; box-shadow: 0.937em 0.312em var(--color-cloud-front), 1.437em 0.375em var(--color-cloud-front), 2.187em 0 var(--color-cloud-front), 2.937em 0.312em var(--color-cloud-front), 3.625em -0.062em var(--color-cloud-front), 4.5em -0.312em var(--color-cloud-front), 4.625em -1.75em 0 0.437em var(--color-cloud-front), -0.312em -0.312em var(--color-cloud-back), 0.5em -0.125em var(--color-cloud-back), 1.25em -0.062em var(--color-cloud-back), 2em -0.312em var(--color-cloud-back), 2.625em 0em var(--color-cloud-back), 3.375em -0.437em var(--color-cloud-back), 4em -0.625em var(--color-cloud-back), 4.125em -2.125em 0 0.437em var(--color-cloud-back); transition: transform var(--transition-standard); }
    [data-theme="dark"] .theme-toggle__container .theme-toggle__clouds { transform: translateY(3em); }
    .theme-toggle__container:hover .theme-toggle__sun { transform: translateX(calc(var(--sun-offset) + 0.187em)); }
    [data-theme="dark"] .theme-toggle__container:hover .theme-toggle__sun { transform: translateX(calc(var(--toggle-width) - var(--sun-diameter) - var(--sun-offset) - 0.187em)); }
    </style>
</head>
<body>


    <!-- Houdini Ring Particles (z:0) -->
    <div id="loginCanvas" aria-hidden="true"></div>

    <!-- Toggle de tema (z:30) -->
    <div id="loginThemeWrapper">
        <button class="theme-toggle" id="theme-toggle-btn" role="switch" aria-checked="false" aria-label="Alternar tema">
          <div class="theme-toggle__container">
            <div class="theme-toggle__clouds"></div>
            <div class="theme-toggle__stars">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 144 55" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M135.831 3.00688C135.055 3.85027 134.111 4.29946 133 4.35447C134.111 4.40947 135.055 4.85867 135.831 5.71123C136.607 6.55462 136.996 7.56303 136.996 8.72727C136.996 7.95722 137.172 7.25134 137.525 6.59129C137.886 5.93124 138.372 5.39954 138.98 5.00535C139.598 4.60199 140.268 4.39114 141 4.35447C139.88 4.2903 138.936 3.85027 138.16 3.00688C137.384 2.16348 136.996 1.16425 136.996 0C136.996 1.16425 136.607 2.16348 135.831 3.00688ZM31 23.3545C32.1114 23.2995 33.0551 22.8503 33.8313 22.0069C34.6075 21.1635 34.9956 20.1642 34.9956 19C34.9956 20.1642 35.3837 21.1635 36.1599 22.0069C36.9361 22.8503 37.8798 23.2903 39 23.3545C38.2679 23.3911 37.5976 23.602 36.9802 24.0053C36.3716 24.3995 35.8864 24.9312 35.5248 25.5913C35.172 26.2513 34.9956 26.9572 34.9956 27.7273C34.9956 26.563 34.6075 25.5546 33.8313 24.7112C33.0551 23.8587 32.1114 23.4095 31 23.3545ZM0 36.3545C1.11136 36.2995 2.05513 35.8503 2.83131 35.0069C3.6075 34.1635 3.99559 33.1642 3.99559 32C3.99559 33.1642 4.38368 34.1635 5.15987 35.0069C5.93605 35.8503 6.87982 36.2903 8 36.3545C7.26792 36.3911 6.59757 36.602 5.98015 37.0053C5.37155 37.3995 4.88644 37.9312 4.52481 38.5913C4.172 39.2513 3.99559 39.9572 3.99559 40.7273C3.99559 39.563 3.6075 38.5546 2.83131 37.7112C2.05513 36.8587 1.11136 36.4095 0 36.3545ZM56.8313 24.0069C56.0551 24.8503 55.1114 25.2995 54 25.3545C55.1114 25.4095 56.0551 25.8587 56.8313 26.7112C57.6075 27.5546 57.9956 28.563 57.9956 29.7273C57.9956 28.9572 58.172 28.2513 58.5248 27.5913C58.8864 26.9312 59.3716 26.3995 59.9802 26.0053C60.5976 25.602 61.2679 25.3911 62 25.3545C60.8798 25.2903 59.9361 24.8503 59.1599 24.0069C58.3837 23.1635 57.9956 22.1642 57.9956 21C57.9956 22.1642 57.6075 23.1635 56.8313 24.0069ZM81 25.3545C82.1114 25.2995 83.0551 24.8503 83.8313 24.0069C84.6075 23.1635 84.9956 22.1642 84.9956 21C84.9956 22.1642 85.3837 23.1635 86.1599 24.0069C86.9361 24.8503 87.8798 25.2903 89 25.3545C88.2679 25.3911 87.5976 25.602 86.9802 26.0053C86.3716 26.3995 85.8864 26.9312 85.5248 27.5913C85.172 28.2513 84.9956 28.9572 84.9956 29.7273C84.9956 28.563 84.6075 27.5546 83.8313 26.7112C83.0551 25.8587 82.1114 25.4095 81 25.3545ZM136 36.3545C137.111 36.2995 138.055 35.8503 138.831 35.0069C139.607 34.1635 139.996 33.1642 139.996 32C139.996 33.1642 140.384 34.1635 141.16 35.0069C141.936 35.8503 142.88 36.2903 144 36.3545C143.268 36.3911 142.598 36.602 141.98 37.0053C141.372 37.3995 140.886 37.9312 140.525 38.5913C140.172 39.2513 139.996 39.9572 139.996 40.7273C139.996 39.563 139.607 38.5546 138.831 37.7112C138.055 36.8587 137.111 36.4095 136 36.3545ZM101.831 49.0069C101.055 49.8503 100.111 50.2995 99 50.3545C100.111 50.4095 101.055 50.8587 101.831 51.7112C102.607 52.5546 102.996 53.563 102.996 54.7273C102.996 53.9572 103.172 53.2513 103.525 52.5913C103.886 51.9312 104.372 51.3995 104.98 51.0053C105.598 50.602 106.268 50.3911 107 50.3545C105.88 50.2903 104.936 49.8503 104.16 49.0069C103.384 48.1635 102.996 47.1642 102.996 46C102.996 47.1642 102.607 48.1635 101.831 49.0069Z" fill="currentColor"></path>
              </svg>
            </div>
            <div class="theme-toggle__sun">
              <div class="theme-toggle__moon-mask">
                <div class="theme-toggle__crater"></div>
                <div class="theme-toggle__crater"></div>
                <div class="theme-toggle__crater"></div>
              </div>
            </div>
          </div>
        </button>
    </div>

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
        const KEY = 'wms_theme';
        const isDarkMode = (localStorage.getItem(KEY) || 'dark') === 'dark';
        if (isDarkMode) document.documentElement.setAttribute('data-theme', 'dark');
        
        document.querySelectorAll('.theme-toggle').forEach(btn => {
            btn.setAttribute('aria-checked', isDarkMode.toString());
            btn.addEventListener('click', () => {
                const cur = document.documentElement.getAttribute('data-theme') || 'dark';
                const nxt = cur === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-theme', nxt);
                localStorage.setItem(KEY, nxt);
                
                document.querySelectorAll('.theme-toggle').forEach(b => {
                    b.setAttribute('aria-checked', (nxt === 'dark').toString());
                    b.setAttribute('aria-label', nxt === 'dark' ? 'Alternar para tema claro' : 'Alternar para tema escuro');
                });
            });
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
    (function(){
        // --- CONFIG ---
        const CONFIG = {
          cursor: { radius: 0.065, strength: 3, dragFactor: 0.015 },
          halo: {
            outerOscFrequency: 2.6, outerOscAmplitude: 0.76,
            radiusBase: 2.4, radiusAmplitude: 0.5, shapeAmplitude: 0.75,
            rimWidth: 1.8, outerStartOffset: 0.4, outerEndOffset: 2.2,
            scaleX: 1.3, scaleY: 1
          },
          particles: {
            baseSize: 0.016, activeSize: 0.044,
            blobScaleX: 1, blobScaleY: 0.6,
            rotationSpeed: 0.1, rotationJitter: 0.2,
            cursorFollowStrength: 1, oscillationFactor: 1,
            colorBase: '#0000ff', colorOne: '#4285f5',
            colorTwo: '#eb4236', colorThree: '#faba03'
          },
          background: { color: 'transparent' }
        };

        const vertexShader = `
          uniform float uTime;
          uniform vec2 uMouse;
          uniform float uOuterOscFrequency;
          uniform float uOuterOscAmplitude;
          uniform float uHaloRadiusBase;
          uniform float uHaloRadiusAmplitude;
          uniform float uHaloShapeAmplitude;
          uniform float uHaloRimWidth;
          uniform float uHaloOuterStartOffset;
          uniform float uHaloOuterEndOffset;
          uniform float uHaloScaleX;
          uniform float uHaloScaleY;
          uniform float uParticleBaseSize;
          uniform float uParticleActiveSize;
          uniform float uBlobScaleX;
          uniform float uBlobScaleY;
          uniform float uParticleRotationSpeed;
          uniform float uParticleRotationJitter;
          uniform float uParticleOscillationFactor;
          varying vec2 vUv;
          varying float vSize;
          varying vec2 vPos;
          attribute vec3 aOffset;
          attribute float aRandom;

          float hash(vec2 p) {
            return fract(sin(dot(p, vec2(12.9898, 78.233))) * 43758.5453);
          }
          float noise(vec2 p) {
            vec2 i = floor(p);
            vec2 f = fract(p);
            f = f * f * (3.0 - 2.0 * f);
            float a = hash(i);
            float b = hash(i + vec2(1.0, 0.0));
            float c = hash(i + vec2(0.0, 1.0));
            float d = hash(i + vec2(1.0, 1.0));
            return mix(mix(a, b, f.x), mix(c, d, f.x), f.y);
          }

          void main() {
            vUv = uv;
            vec3 pos = aOffset;
            float driftSpeed = uTime * 0.15;
            float dx = sin(driftSpeed + pos.y * 0.5) + sin(driftSpeed * 0.5 + pos.y * 2.0);
            float dy = cos(driftSpeed + pos.x * 0.5) + cos(driftSpeed * 0.5 + pos.x * 2.0);
            pos.x += dx * 0.25;
            pos.y += dy * 0.25;

            vec2 relToMouse = pos.xy - uMouse;
            vec2 haloScale = max(vec2(uHaloScaleX, uHaloScaleY), vec2(0.0001));
            float distFromMouse = length(relToMouse / haloScale);
            vec2 dirToMouse = normalize(relToMouse + vec2(0.0001, 0.0));
            float shapeFactor = noise(dirToMouse * 2.0 + vec2(0.0, uTime * 0.1));
            float breathCycle = sin(uTime * 0.8);
            float baseRadius = uHaloRadiusBase + breathCycle * uHaloRadiusAmplitude;
            float currentRadius = baseRadius + (shapeFactor * uHaloShapeAmplitude);
            float dist = distFromMouse;
            float rimInfluence = smoothstep(uHaloRimWidth, 0.0, abs(dist - currentRadius));
            vec2 pushDir = normalize(relToMouse + vec2(0.0001, 0.0));
            float pushAmt = (breathCycle * 0.5 + 0.5) * 0.5;
            pos.xy += pushDir * pushAmt * rimInfluence;
            pos.z += rimInfluence * 0.3 * sin(uTime);

            float outerInfluence = smoothstep(baseRadius + uHaloOuterStartOffset, baseRadius + uHaloOuterEndOffset, dist);
            float outerOsc = sin(uTime * uOuterOscFrequency + pos.x * 0.6 + pos.y * 0.6);
            pos.xy += normalize(relToMouse + vec2(0.0001, 0.0)) * outerOsc * uOuterOscAmplitude * outerInfluence;

            float bSize = uParticleBaseSize + (sin(uTime + pos.x) * 0.003);
            float currentScale = bSize + (rimInfluence * uParticleActiveSize);
            float stretch = rimInfluence * 0.02;
            vec3 transformed = position;
            transformed.x *= (currentScale + stretch) * uBlobScaleX;
            transformed.y *= currentScale * uBlobScaleY;
            vSize = rimInfluence;
            vPos = pos.xy;

            float dirLen = max(length(relToMouse), 0.0001);
            vec2 dir = relToMouse / dirLen;
            float oscPhase = aRandom * 6.28318530718;
            float osc = 0.5 + 0.5 * sin(uTime * (0.25 + uParticleOscillationFactor * 0.35) + oscPhase);
            float speedScale = mix(0.55, 1.35, osc) * (0.8 + uParticleOscillationFactor * 0.2);
            float jitterScale = mix(0.7, 1.45, osc) * (0.85 + uParticleOscillationFactor * 0.15);
            float jitter = sin(uTime * uParticleRotationSpeed * speedScale + pos.x * 0.35 + pos.y * 0.35) * (uParticleRotationJitter * jitterScale);
            vec2 perp = vec2(-dir.y, dir.x);
            vec2 jitteredDir = normalize(dir + perp * jitter);
            mat2 rot = mat2(jitteredDir.x, jitteredDir.y, -jitteredDir.y, jitteredDir.x);
            transformed.xy = rot * transformed.xy;

            gl_Position = projectionMatrix * modelViewMatrix * vec4(pos + transformed, 1.0);
          }
        `;

        const fragmentShader = `
          uniform float uTime;
          uniform vec3 uParticleColorBase;
          uniform vec3 uParticleColorOne;
          uniform vec3 uParticleColorTwo;
          uniform vec3 uParticleColorThree;
          varying vec2 vUv;
          varying float vSize;
          varying vec2 vPos;

          void main() {
            vec2 center = vec2(0.5);
            vec2 pos = abs(vUv - center) * 2.0;
            float d = pow(pow(pos.x, 2.6) + pow(pos.y, 2.6), 1.0 / 2.6);
            float alpha = 1.0 - smoothstep(0.8, 1.0, d);
            if (alpha < 0.01) discard;

            vec3 black = uParticleColorBase;
            vec3 cBlue = uParticleColorOne;
            vec3 cRed = uParticleColorTwo;
            vec3 cYellow = uParticleColorThree;
            float t = uTime * 1.2;
            float p1 = sin(vPos.x * 0.8 + t);
            float p2 = sin(vPos.y * 0.8 + t * 0.8 + p1);
            vec3 activeColor = mix(cBlue, cRed, p1 * 0.5 + 0.5);
            activeColor = mix(activeColor, cYellow, p2 * 0.5 + 0.5);
            vec3 finalColor = mix(black, activeColor, smoothstep(0.1, 0.8, vSize));
            float finalAlpha = alpha * mix(0.4, 0.95, vSize);
            gl_FragColor = vec4(finalColor, finalAlpha);
          }
        `;

        const container = document.getElementById('loginCanvas');
        var scene = new THREE.Scene();
        scene.background = null; // Transparent to keep the original CSS background

        var camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 100);
        camera.position.z = 3.6; // Igual ao do MBEspelho ajustado

        var renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        container.appendChild(renderer.domElement);

        var countX = 100;
        var countY = 55;
        var count = countX * countY;

        var geo = new THREE.PlaneGeometry(1, 1);

        var uniforms = {
          uTime: { value: 0 },
          uMouse: { value: new THREE.Vector2(0, 0) },
          uOuterOscFrequency: { value: CONFIG.halo.outerOscFrequency },
          uOuterOscAmplitude: { value: CONFIG.halo.outerOscAmplitude },
          uHaloRadiusBase: { value: CONFIG.halo.radiusBase },
          uHaloRadiusAmplitude: { value: CONFIG.halo.radiusAmplitude },
          uHaloShapeAmplitude: { value: CONFIG.halo.shapeAmplitude },
          uHaloRimWidth: { value: CONFIG.halo.rimWidth },
          uHaloOuterStartOffset: { value: CONFIG.halo.outerStartOffset },
          uHaloOuterEndOffset: { value: CONFIG.halo.outerEndOffset },
          uHaloScaleX: { value: CONFIG.halo.scaleX },
          uHaloScaleY: { value: CONFIG.halo.scaleY },
          uParticleBaseSize: { value: CONFIG.particles.baseSize },
          uParticleActiveSize: { value: CONFIG.particles.activeSize },
          uBlobScaleX: { value: CONFIG.particles.blobScaleX },
          uBlobScaleY: { value: CONFIG.particles.blobScaleY },
          uParticleRotationSpeed: { value: CONFIG.particles.rotationSpeed },
          uParticleRotationJitter: { value: CONFIG.particles.rotationJitter },
          uParticleOscillationFactor: { value: CONFIG.particles.oscillationFactor },
          uParticleColorBase: { value: new THREE.Color(CONFIG.particles.colorBase) },
          uParticleColorOne: { value: new THREE.Color(CONFIG.particles.colorOne) },
          uParticleColorTwo: { value: new THREE.Color(CONFIG.particles.colorTwo) },
          uParticleColorThree: { value: new THREE.Color(CONFIG.particles.colorThree) },
        };

        var mat = new THREE.ShaderMaterial({
          uniforms: uniforms,
          vertexShader: vertexShader,
          fragmentShader: fragmentShader,
          transparent: true,
          depthWrite: false
        });

        var offsets = new Float32Array(count * 3);
        var randoms = new Float32Array(count);
        var gridWidth = 40;
        var gridHeight = 22;
        var jitterAmt = 0.25;

        var idx = 0;
        for (var y = 0; y < countY; y++) {
          for (var x = 0; x < countX; x++) {
            var u = x / (countX - 1);
            var v = y / (countY - 1);
            offsets[idx * 3]     = (u - 0.5) * gridWidth  + (Math.random() - 0.5) * jitterAmt;
            offsets[idx * 3 + 1] = (v - 0.5) * gridHeight + (Math.random() - 0.5) * jitterAmt;
            offsets[idx * 3 + 2] = 0;
            randoms[idx] = Math.random();
            idx++;
          }
        }

        geo.setAttribute('aOffset', new THREE.InstancedBufferAttribute(offsets, 3));
        geo.setAttribute('aRandom', new THREE.InstancedBufferAttribute(randoms, 1));

        var mesh = new THREE.InstancedMesh(geo, mat, count);
        scene.add(mesh);

        var hovering = true;
        var mouseTarget = { x: 0, y: 0 };
        var mouseCurrent = new THREE.Vector2(0, 0);

        function getViewportSize() {
          var vFov = (camera.fov * Math.PI) / 180;
          var h = 2 * Math.tan(vFov / 2) * camera.position.z;
          return { width: h * camera.aspect, height: h };
        }

        window.addEventListener('pointermove', function(e) {
          hovering = true;
          var ndcX = (e.clientX / window.innerWidth) * 2 - 1;
          var ndcY = -(e.clientY / window.innerHeight) * 2 + 1;
          var vp = getViewportSize();
          var t = performance.now() / 1000;
          var jr = Math.min(vp.width, vp.height) * CONFIG.cursor.radius;
          var jx = (Math.sin(t * 0.35) + Math.sin(t * 0.77 + 1.2)) * 0.5;
          var jy = (Math.cos(t * 0.31) + Math.sin(t * 0.63 + 2.4)) * 0.5;
          mouseTarget.x = ((ndcX * vp.width) / 2 + jx * jr * CONFIG.cursor.strength) * CONFIG.particles.cursorFollowStrength;
          mouseTarget.y = ((ndcY * vp.height) / 2 + jy * jr * CONFIG.cursor.strength) * CONFIG.particles.cursorFollowStrength;
        });

        document.body.addEventListener('mouseleave', function() { hovering = false; });
        document.body.addEventListener('mouseenter', function() { hovering = true; });

        window.addEventListener('resize', function() {
          camera.aspect = window.innerWidth / window.innerHeight;
          camera.updateProjectionMatrix();
          renderer.setSize(window.innerWidth, window.innerHeight);
        });

        var clock = new THREE.Clock();
        function animate() {
          requestAnimationFrame(animate);
          uniforms.uTime.value = clock.getElapsedTime();

          if (hovering) {
            mouseCurrent.x += (mouseTarget.x - mouseCurrent.x) * CONFIG.cursor.dragFactor;
            mouseCurrent.y += (mouseTarget.y - mouseCurrent.y) * CONFIG.cursor.dragFactor;
          }
          uniforms.uMouse.value.copy(mouseCurrent);

          renderer.render(scene, camera);
        }

        animate();

        // Theme sync for base particle color
        const syncTheme = () => {
          const isLight = document.documentElement.getAttribute('data-theme') === 'light';
          // Para o WMSModular, light mode = azul bem claro, dark = bem escuro
          uniforms.uParticleColorBase.value.set(isLight ? '#0000ff' : '#0000ff');
        };
        const observer = new MutationObserver(syncTheme);
        observer.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
        syncTheme();
    }());
    </script>

</body>
</html>
