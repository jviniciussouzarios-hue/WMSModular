<?php
/**
 * WMSModular :: Layout Principal
 */
$areasConfig  = require __DIR__ . '/../../config/areas.php';
$currentPage  = $_GET['page']   ?? 'dashboard';
$currentAction= $_GET['action'] ?? 'index';
$userNome     = $_SESSION['user_nome']  ?? 'Usuário';
$userNivel    = $_SESSION['user_nivel'] ?? 'operador';
$initials     = strtoupper(substr($userNome, 0, 2));
$csrfToken    = $csrf_token ?? SecurityHelper::generateCsrfToken();

$hierarchy = ['operador' => 1, 'supervisor' => 2, 'master' => 3];
$userRank  = $hierarchy[$userNivel] ?? 1;

// Descobrir área ativa pela página atual
$activeAreaId = 'estoque';
$activeArea   = $areasConfig['areas']['estoque'];
foreach ($areasConfig['areas'] as $areaId => $area) {
    foreach ($area['items'] as $item) {
        if ($item['page'] === $currentPage) {
            $activeAreaId = $areaId;
            $activeArea   = $area;
            break 2;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'WMSModular') ?> — WMSModular</title>
    <meta name="description" content="WMSModular — Sistema de Gestão de Armazém Enterprise">
    <meta name="csrf-token" content="<?= htmlspecialchars($csrfToken) ?>">
    <link rel="stylesheet" href="/WMSModular/public/css/app.css?v=<?= time() ?>">
</head>
<body>

    <!-- SIDEBAR (position:fixed — fora do fluxo do grid) -->
    <aside class="sidebar" id="sidebar" role="navigation" aria-label="Menu principal">

        <!-- Brand + Theme Toggle -->
        <div class="sidebar-brand">
            <div class="brand-icon">W</div>
            <h1>WMS<span>Modular</span></h1>
            <div class="sidebar-brand-actions">
                <button class="theme-toggle" id="themeToggle"
                        title="Alternar tema" aria-label="Alternar tema">
                    <span class="material-symbols-outlined theme-icon-dark">dark_mode</span>
                    <span class="material-symbols-outlined theme-icon-light">light_mode</span>
                </button>
            </div>
        </div>

        <!-- Área Atual -->
        <div class="current-area-indicator"
             style="--area-color: <?= htmlspecialchars($activeArea['color']) ?>">
            <div class="current-area-icon"><?= $activeArea['icon'] ?></div>
            <div class="current-area-info">
                <div class="current-area-name"><?= htmlspecialchars($activeArea['name']) ?></div>
                <div class="current-area-description"><?= htmlspecialchars($activeArea['description']) ?></div>
            </div>
        </div>

        <!-- Submenu da Área -->
        <div class="submenu-container">
            <nav class="submenu-items" aria-label="Itens da área">
                <?php foreach ($activeArea['items'] as $item):
                    $isActive = ($currentPage === $item['page'] && $currentAction === $item['action']);
                    $href = "/WMSModular/?page={$item['page']}&action={$item['action']}";
                ?>
                <a href="<?= htmlspecialchars($href) ?>"
                   class="submenu-item <?= $isActive ? 'active' : '' ?>"
                   id="<?= htmlspecialchars($item['id']) ?>"
                   aria-current="<?= $isActive ? 'page' : 'false' ?>">
                    <span class="submenu-item-icon"><?= $item['icon'] ?></span>
                    <span class="submenu-item-label"><?= htmlspecialchars($item['label']) ?></span>
                </a>
                <?php endforeach; ?>
            </nav>
        </div>

        <!-- Navegação Global (sem logout aqui) -->
        <div class="global-menu-section">
            <p class="sidebar-section-label">Navegação</p>
            <nav aria-label="Menu global">
                <a href="/WMSModular/?page=home"
                   class="global-item <?= ($currentPage === 'home') ? 'active' : '' ?>"
                   id="global-home">
                    <span class="nav-icon"><span class="material-symbols-outlined">home</span></span> Tela Inicial
                </a>
                <?php if ($userRank >= 3): ?>
                <a href="/WMSModular/?page=usuarios&action=index"
                   class="global-item <?= ($currentPage === 'usuarios') ? 'active' : '' ?>"
                   id="global-usuarios">
                    <span class="nav-icon"><span class="material-symbols-outlined">group</span></span> Usuários
                </a>
                <?php endif; ?>
            </nav>
        </div>

        <!-- Usuário + Watermark -->
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="avatar"><?= $initials ?></div>
                <div class="user-info">
                    <div class="user-name"><?= htmlspecialchars($userNome) ?></div>
                    <div class="user-role"><?= htmlspecialchars(strtoupper($userNivel)) ?></div>
                </div>
            </div>
            <div class="wms-watermark">© JRios</div>
        </div>

    </aside>

    <!-- ÁREA PRINCIPAL (margin-left = largura da sidebar, se ajusta ao colapsar) -->
    <div class="app-layout" id="appLayout">

        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="topbar-btn" id="sidebarToggle" aria-label="Menu" aria-expanded="true"><span class="material-symbols-outlined">menu</span></button>
                <h2 class="topbar-title"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></h2>
            </div>
            <div class="topbar-right">
                <span class="topbar-breadcrumb"><?= date('d/m/Y H:i') ?></span>
                <!-- Logout: ID para JS listener, sem onclick inline -->
                <a href="/WMSModular/?page=auth&action=logout"
                   class="topbar-btn text-danger"
                   id="btnLogout"
                   title="Sair do sistema"><span class="material-symbols-outlined">logout</span></a>
            </div>
        </header>

        <!-- CONTEÚDO -->
        <main class="main-content" id="mainContent">
            <?php if (isset($_SESSION['flash'])): ?>
                <div class="flash-message <?= $_SESSION['flash']['type'] ?>">
                    <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>
            <?= $content ?>
        </main>

    </div><!-- /.app-layout -->

<script>
window.WMS_CONFIG = {
    userNivel:     <?= json_encode($userNivel) ?>,
    activeArea:    <?= json_encode($activeAreaId) ?>,
    currentPage:   <?= json_encode($currentPage) ?>,
    currentAction: <?= json_encode($currentAction) ?>,
    csrfToken:     <?= json_encode($csrfToken) ?>,
};
</script>

<script src="/WMSModular/public/js/app.js"></script>
<script src="/WMSModular/public/js/charts.js"></script>
</body>
</html>
