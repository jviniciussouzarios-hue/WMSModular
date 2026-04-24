<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$userNome    = $_SESSION['user_nome'] ?? 'Usuário';
$userNivel   = $_SESSION['user_nivel'] ?? 'operador';
$initials    = strtoupper(substr($userNome, 0, 2));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'WMSModular') ?> — WMSModular</title>
    <meta name="description" content="WMSModular — Sistema de Gestão de Armazém Enterprise">
    <link rel="stylesheet" href="/WMSModular/public/css/app.css">
</head>
<body>
<div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">W</div>
            <h1>WMS<span>Modular</span></h1>
        </div>

        <div class="sidebar-section">Principal</div>
        <nav class="sidebar-nav">
            <a href="/WMSModular/?page=dashboard" class="nav-item <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                <span class="nav-icon">📊</span> Dashboard
            </a>

            <div class="sidebar-section" style="padding-left:0; margin-top:12px;">Operações</div>

            <a href="/WMSModular/?page=produtos" class="nav-item <?= $currentPage === 'produtos' ? 'active' : '' ?>">
                <span class="nav-icon">📦</span> Produtos
            </a>
            <a href="/WMSModular/?page=lotes" class="nav-item <?= ($currentPage === 'lotes' && ($_GET['action'] ?? '') !== 'gantt') ? 'active' : '' ?>">
                <span class="nav-icon">🏷️</span> Lotes
            </a>
            <a href="/WMSModular/?page=movimentacoes" class="nav-item <?= $currentPage === 'movimentacoes' ? 'active' : '' ?>">
                <span class="nav-icon">🔄</span> Movimentações
            </a>
            <a href="/WMSModular/?page=lotes&action=gantt" class="nav-item <?= ($currentPage === 'lotes' && ($_GET['action'] ?? '') === 'gantt') ? 'active' : '' ?>">
                <span class="nav-icon">📅</span> Gantt Validade
            </a>
            <a href="/WMSModular/?page=localizacoes" class="nav-item <?= $currentPage === 'localizacoes' ? 'active' : '' ?>">
                <span class="nav-icon">📍</span> Localizações
            </a>

            <?php if ($userNivel === 'master'): ?>
            <div class="sidebar-section" style="padding-left:0; margin-top:12px;">Administração</div>
            <a href="/WMSModular/?page=usuarios" class="nav-item <?= $currentPage === 'usuarios' ? 'active' : '' ?>">
                <span class="nav-icon">👤</span> Usuários
            </a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="avatar"><?= $initials ?></div>
                <div class="user-info">
                    <div class="user-name"><?= htmlspecialchars($userNome) ?></div>
                    <div class="user-role"><?= $userNivel ?></div>
                </div>
            </div>
        </div>
    </aside>

    <!-- TOPBAR -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="topbar-btn" id="sidebarToggle" style="display:none;">☰</button>
            <h2 class="topbar-title"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></h2>
        </div>
        <div class="topbar-right">
            <span class="topbar-breadcrumb"><?= date('d/m/Y H:i') ?></span>
            <a href="/WMSModular/?page=auth&action=logout" class="topbar-btn" title="Sair">⏻</a>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <?php if (isset($_SESSION['flash'])): ?>
            <div class="flash-message <?= $_SESSION['flash']['type'] ?>">
                <?= htmlspecialchars($_SESSION['flash']['message']) ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <?= $content ?>
    </main>
</div>

<script src="/WMSModular/public/js/app.js"></script>
<script src="/WMSModular/public/js/charts.js"></script>
</body>
</html>
