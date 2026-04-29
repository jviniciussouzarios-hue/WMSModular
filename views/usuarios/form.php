<?php
$isEdit = !empty($usuario);
$action = $isEdit ? '/WMSModular/?page=usuarios&action=update' : '/WMSModular/?page=usuarios&action=store';
?>

<div class="card" style="max-width:550px;">
    <div class="card-header">
        <div class="card-title"><?= $isEdit ? '✏️ Editar Usuário' : '👤 Novo Usuário' ?></div>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= $action ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label class="form-label" for="nome_completo">Nome Completo *</label>
                <input type="text" id="nome_completo" name="nome_completo" class="form-control" required
                       value="<?= htmlspecialchars($usuario['nome_completo'] ?? '') ?>">
            </div>

            <?php if (!$isEdit): ?>
            <div class="form-group">
                <label class="form-label" for="login">Login *</label>
                <input type="text" id="login" name="login" class="form-control" required
                       value="" placeholder="Nome de acesso único">
            </div>
            <?php endif; ?>

            <div class="form-group">
                <label class="form-label" for="senha"><?= $isEdit ? 'Nova Senha (deixe vazio para manter)' : 'Senha *' ?></label>
                <input type="password" id="senha" name="senha" class="form-control" <?= $isEdit ? '' : 'required' ?>
                       placeholder="Mínimo 6 caracteres">
            </div>

            <div class="form-group">
                <label class="form-label" for="nivel">Nível de Acesso</label>
                <select id="nivel" name="nivel" class="form-control">
                    <option value="operador" <?= ($usuario['nivel'] ?? 'operador') === 'operador' ? 'selected' : '' ?>>Operador</option>
                    <option value="master" <?= ($usuario['nivel'] ?? '') === 'master' ? 'selected' : '' ?>>Master</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Salvar' : 'Criar Usuário' ?></button>
                <a href="/WMSModular/?page=usuarios" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
