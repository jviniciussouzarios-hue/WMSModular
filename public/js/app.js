/**
 * WMSModular :: App.js
 * Utilitários, dark/light mode, sidebar toggle, logout
 */

// ========= Dark / Light Mode =========
const ThemeManager = {
    KEY: 'wms_theme',

    init() {
        const saved = localStorage.getItem(this.KEY) || 'dark';
        this.apply(saved, false);

        // Bind both sidebar and topbar theme toggles
        const btn = document.getElementById('themeToggle');
        const btn2 = document.getElementById('topbarThemeToggle');
        if (btn) btn.addEventListener('click', () => this.toggle());
        if (btn2) btn2.addEventListener('click', () => this.toggle());
    },

    apply(theme, save = true) {
        document.documentElement.setAttribute('data-theme', theme);
        if (save) localStorage.setItem(this.KEY, theme);
    },

    toggle() {
        const cur = document.documentElement.getAttribute('data-theme') || 'dark';
        this.apply(cur === 'dark' ? 'light' : 'dark');
    },
};

// ========= Toast =========
function showToast(message, type = 'info', duration = 3500) {
    document.querySelector('.wms-toast')?.remove();
    const t = document.createElement('div');
    t.className = `wms-toast wms-toast-${type}`;
    t.setAttribute('role', 'alert');
    t.textContent = message;
    document.body.appendChild(t);
    requestAnimationFrame(() => t.classList.add('visible'));
    setTimeout(() => {
        t.classList.remove('visible');
        setTimeout(() => t.remove(), 350);
    }, duration);
}

// ========= Formatadores =========
const FMT = {
    moeda(v)  { return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(v || 0); },
    numero(v) { return new Intl.NumberFormat('pt-BR').format(v || 0); },
    pct(v)    { return (v || 0).toFixed(2).replace('.', ',') + '%'; },
    data(str) {
        if (!str) return '—';
        return new Date(str + 'T00:00:00').toLocaleDateString('pt-BR');
    },
    diasLabel(dias) {
        if (dias < 0)   return `Vencido há ${Math.abs(dias)}d`;
        if (dias === 0) return 'Vence hoje!';
        return `${dias}d restantes`;
    },
};

// ========= Sidebar Toggle =========
const SidebarManager = {
    STORAGE_KEY: 'wms_sidebar',
    isMobile: () => window.innerWidth <= 900,

    init() {
        const btn = document.getElementById('sidebarToggle');
        if (!btn) return;

        // Restaurar estado salvo (desktop only)
        if (!this.isMobile()) {
            const saved = localStorage.getItem(this.STORAGE_KEY);
            if (saved === 'collapsed') this.setCollapsed(true, false);
        }

        btn.addEventListener('click', () => {
            if (this.isMobile()) {
                this.toggleMobile();
            } else {
                this.toggleDesktop();
            }
        });

        // Fechar overlay no mobile ao redimensionar para desktop
        window.addEventListener('resize', () => {
            if (!this.isMobile()) {
                document.body.classList.remove('sidebar-open');
                document.getElementById('sidebarOverlay')?.remove();
            }
        });

        // Criar overlay element fixo no DOM para mobile
        const overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        overlay.id = 'sidebarOverlay';
        overlay.addEventListener('click', () => this.closeMobile());
        document.body.appendChild(overlay);
    },

    /* Desktop: colapsa/expande via body class */
    toggleDesktop() {
        const collapsed = document.body.classList.toggle('sidebar-collapsed');
        localStorage.setItem(this.STORAGE_KEY, collapsed ? 'collapsed' : 'open');
        document.getElementById('sidebarToggle')
            ?.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
    },

    setCollapsed(collapsed, save = true) {
        document.body.classList.toggle('sidebar-collapsed', collapsed);
        if (save) localStorage.setItem(this.STORAGE_KEY, collapsed ? 'collapsed' : 'open');
    },

    /* Mobile: slide overlay */
    toggleMobile() {
        const isOpen = document.body.classList.contains('sidebar-open');
        if (isOpen) {
            this.closeMobile();
        } else {
            document.body.classList.add('sidebar-open');
            document.getElementById('sidebarToggle')?.setAttribute('aria-expanded', 'true');
        }
    },

    closeMobile() {
        document.body.classList.remove('sidebar-open');
        document.getElementById('sidebarToggle')?.setAttribute('aria-expanded', 'false');
    },
};

// ========= Logout com confirm =========
function initLogout() {
    // Logout na topbar (dashboard)
    const logoutBtn = document.getElementById('btnLogout');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (confirm('Tem certeza que deseja sair do sistema?')) {
                window.location.href = logoutBtn.href;
            }
        });
    }

    // Logout na home
    const logoutHome = document.getElementById('btnLogoutHome');
    if (logoutHome) {
        logoutHome.addEventListener('click', (e) => {
            e.preventDefault();
            if (confirm('Tem certeza que deseja sair do sistema?')) {
                window.location.href = logoutHome.href;
            }
        });
    }

    // Logout no sidebar (se existir)
    const logoutSide = document.getElementById('global-logout');
    if (logoutSide) {
        logoutSide.addEventListener('click', (e) => {
            e.preventDefault();
            if (confirm('Tem certeza que deseja sair do sistema?')) {
                window.location.href = logoutSide.href;
            }
        });
    }
}

// ========= DOMContentLoaded =========
document.addEventListener('DOMContentLoaded', () => {

    ThemeManager.init();
    SidebarManager.init();
    initLogout();

    // Flash auto-hide
    const flash = document.querySelector('.flash-message');
    if (flash) {
        setTimeout(() => {
            flash.style.opacity = '0';
            flash.style.transform = 'translateY(-8px)';
            setTimeout(() => flash.remove(), 300);
        }, 4000);
    }

    // KPI count-up animation
    document.querySelectorAll('[data-countup]').forEach(el => {
        const target     = parseFloat(el.dataset.countup);
        const isCurrency = el.dataset.currency === 'true';
        const duration   = 1200;
        const start      = performance.now();
        function step(now) {
            const p = Math.min((now - start) / duration, 1);
            const e = 1 - Math.pow(1 - p, 3);
            el.textContent = isCurrency ? FMT.moeda(target * e) : FMT.numero(Math.round(target * e));
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    });

    // Table search filter
    const searchInput = document.getElementById('tableSearch');
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            const term = searchInput.value.toLowerCase();
            document.querySelectorAll('.data-table tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
        });
    }

    // Confirm delete (data-confirm attribute)
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', (e) => {
            if (!confirm(el.dataset.confirm || 'Confirma a exclusão?')) e.preventDefault();
        });
    });

    // Button click feedback (visual sync)
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('click', function() {
            this.classList.add('btn-clicked');
            setTimeout(() => this.classList.remove('btn-clicked'), 400);
        });
    });

    // EAN scanner auto-detect
    const eanInput = document.getElementById('ean13');
    if (eanInput) {
        let buffer = '', timeout;
        eanInput.addEventListener('keypress', (e) => {
            clearTimeout(timeout);
            buffer += e.key;
            timeout = setTimeout(() => {
                if (buffer.length >= 8 && /^\d+$/.test(buffer)) {
                    eanInput.value = buffer;
                    eanInput.dispatchEvent(new Event('change'));
                    fetch(`/WMSModular/?page=api&action=buscar_produto&q=${buffer}`)
                        .then(r => r.json())
                        .then(data => {
                            if (data.length > 0 && data[0].nome) {
                                const ni = document.getElementById('nome');
                                if (ni && !ni.value) ni.value = data[0].nome;
                            }
                        });
                }
                buffer = '';
            }, 100);
        });
    }

    // CSRF token automático em fetch
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    if (csrfMeta) {
        const orig = window.fetch;
        window.fetch = (url, opts = {}) => {
            if (!opts.headers) opts.headers = {};
            opts.headers['X-CSRF-TOKEN'] = csrfMeta.content;
            return orig(url, opts);
        };
    }
});

// ========= AJAX Helper =========
async function apiGet(action, params = {}) {
    const qs = new URLSearchParams({ page: 'api', action, ...params });
    const resp = await fetch(`/WMSModular/?${qs}`);
    return resp.json();
}
