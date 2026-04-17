<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — WMSModular</title>
    <meta name="description" content="Sistema de Gestão de Armazém Modular — PaintFlow">
    <link rel="stylesheet" href="/WMSModular/public/css/app.css">
</head>
<body>
<div class="login-page">
    <div class="login-card">
        <div class="login-brand">
            <div class="brand-icon">W</div>
            <h2>WMS<span>Modular</span></h2>
            <p>Sistema de Gestão de Armazém</p>
        </div>

        <?php if (isset($_SESSION['flash'])): ?>
            <div class="flash-message <?= $_SESSION['flash']['type'] ?>">
                <?= htmlspecialchars($_SESSION['flash']['message']) ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <form class="login-form" method="POST" action="/WMSModular/?page=auth&action=login">
            <div class="form-group">
                <label class="form-label" for="login">Usuário</label>
                <input type="text" id="login" name="login" class="form-control" placeholder="Digite seu login" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label" for="senha">Senha</label>
                <input type="password" id="senha" name="senha" class="form-control" placeholder="Digite sua senha" required>
            </div>
            <button type="submit" name="login_submit" class="btn btn-primary">Entrar</button>
        </form>
    </div>
</div>
<script src="/WMSModular/public/js/app.js"></script>
</body>
</html>
