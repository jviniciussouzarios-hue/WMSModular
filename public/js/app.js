/**
 * WMSModular :: App.js
 * Navegação, modais, utilidades
 */

// ========= Formatadores =========
const FMT = {
    moeda(valor) {
        return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(valor || 0);
    },
    numero(valor) {
        return new Intl.NumberFormat('pt-BR').format(valor || 0);
    },
    pct(valor) {
        return (valor || 0).toFixed(2).replace('.', ',') + '%';
    },
    data(str) {
        if (!str) return '—';
        const d = new Date(str + 'T00:00:00');
        return d.toLocaleDateString('pt-BR');
    },
    diasLabel(dias) {
        if (dias < 0) return `Vencido há ${Math.abs(dias)}d`;
        if (dias === 0) return 'Vence hoje!';
        return `${dias}d restantes`;
    }
};

// ========= Flash auto-hide =========
document.addEventListener('DOMContentLoaded', () => {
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
        const target = parseFloat(el.dataset.countup);
        const isCurrency = el.dataset.currency === 'true';
        const duration = 1200;
        const start = performance.now();

        function step(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3); // ease-out cubic
            const current = target * eased;

            if (isCurrency) {
                el.textContent = FMT.moeda(current);
            } else {
                el.textContent = FMT.numero(Math.round(current));
            }

            if (progress < 1) requestAnimationFrame(step);
        }

        requestAnimationFrame(step);
    });

    // Sidebar active state — rely on server-rendered classes;
    // only reinforce by comparing full href to avoid partial matches
    const currentUrl = window.location.pathname + window.location.search;
    document.querySelectorAll('.nav-item').forEach(item => {
        const href = item.getAttribute('href') || '';
        if (href === currentUrl) {
            item.classList.add('active');
        }
    });

    // Sidebar toggle (mobile)
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => sidebar.classList.toggle('open'));
    }

    // Table search filter
    const searchInput = document.getElementById('tableSearch');
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            const term = searchInput.value.toLowerCase();
            document.querySelectorAll('.data-table tbody tr').forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(term) ? '' : 'none';
            });
        });
    }

    // Confirm delete
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', (e) => {
            if (!confirm(el.dataset.confirm || 'Tem certeza que deseja excluir?')) {
                e.preventDefault();
            }
        });
    });

    // EAN scanner auto-detect
    const eanInput = document.getElementById('ean13');
    if (eanInput) {
        let buffer = '';
        let timeout;
        eanInput.addEventListener('keypress', (e) => {
            clearTimeout(timeout);
            buffer += e.key;
            timeout = setTimeout(() => {
                if (buffer.length >= 8 && /^\d+$/.test(buffer)) {
                    eanInput.value = buffer;
                    eanInput.dispatchEvent(new Event('change'));
                    // Auto-search
                    fetch(`/WMSModular/?page=api&action=buscar_produto&q=${buffer}`)
                        .then(r => r.json())
                        .then(data => {
                            if (data.length > 0 && data[0].nome) {
                                const nomeInput = document.getElementById('nome');
                                if (nomeInput && !nomeInput.value) nomeInput.value = data[0].nome;
                            }
                        });
                }
                buffer = '';
            }, 100);
        });
    }
});

// ========= AJAX Helper =========
async function apiGet(action, params = {}) {
    const qs = new URLSearchParams({ page: 'api', action, ...params });
    const resp = await fetch(`/WMSModular/?${qs}`);
    return resp.json();
}
