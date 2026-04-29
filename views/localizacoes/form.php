<?php
$isEdit = !empty($localizacao);
$action = $isEdit ? '/WMSModular/?page=localizacoes&action=update' : '/WMSModular/?page=localizacoes&action=store';
?>

<div class="card" style="max-width:700px;">
    <div class="card-header">
        <div class="card-title"><?= $isEdit ? '✏️ Editar Localização' : '📍 Nova Localização' ?></div>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= $action ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?= $localizacao['id'] ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="filial">Filial *</label>
                    <input type="text" id="filial" name="filial" class="form-control" required
                           value="<?= htmlspecialchars($localizacao['filial'] ?? '') ?>" placeholder="Ex: SP01, RJ01, CD-Principal">
                </div>
                <div class="form-group">
                    <label class="form-label" for="armazem">Armazém *</label>
                    <input type="text" id="armazem" name="armazem" class="form-control" required
                           value="<?= htmlspecialchars($localizacao['armazem'] ?? '') ?>" placeholder="Ex: ARM-A, Galpão 1, Câmara Fria">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="tipo">Tipo de Área *</label>
                    <select id="tipo" name="tipo" class="form-control" required>
                        <option value="chao"     <?= ($localizacao['tipo'] ?? 'chao') === 'chao'     ? 'selected' : '' ?>>🏗️ Chão</option>
                        <option value="aereo"    <?= ($localizacao['tipo'] ?? '') === 'aereo'    ? 'selected' : '' ?>>✈️ Aéreo (Porta-Pallet)</option>
                        <option value="mezanino" <?= ($localizacao['tipo'] ?? '') === 'mezanino' ? 'selected' : '' ?>>🔼 Mezanino</option>
                        <option value="doca"     <?= ($localizacao['tipo'] ?? '') === 'doca'     ? 'selected' : '' ?>>🚛 Doca</option>
                        <option value="externo"  <?= ($localizacao['tipo'] ?? '') === 'externo'  ? 'selected' : '' ?>>🌐 Externo</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="capacidade">Capacidade (unidades)</label>
                    <input type="number" id="capacidade" name="capacidade" class="form-control" min="0"
                           value="<?= $localizacao['capacidade'] ?? '' ?>" placeholder="Ilimitada se vazio">
                </div>
            </div>

            <div class="form-row" style="grid-template-columns: 1fr 1fr 1fr;">
                <div class="form-group">
                    <label class="form-label" for="rua">Rua / Corredor</label>
                    <input type="text" id="rua" name="rua" class="form-control"
                           value="<?= htmlspecialchars($localizacao['rua'] ?? '') ?>" placeholder="Ex: Rua 01, A">
                </div>
                <div class="form-group">
                    <label class="form-label" for="prateleira">Prateleira / Nível</label>
                    <input type="text" id="prateleira" name="prateleira" class="form-control"
                           value="<?= htmlspecialchars($localizacao['prateleira'] ?? '') ?>" placeholder="Ex: Prat. A, Nível 2">
                </div>
                <div class="form-group">
                    <label class="form-label" for="posicao">Posição</label>
                    <input type="text" id="posicao" name="posicao" class="form-control"
                           value="<?= htmlspecialchars($localizacao['posicao'] ?? '') ?>" placeholder="Ex: Pos. 3, Slot 12">
                </div>
            </div>

            <?php if ($isEdit): ?>
            <div class="form-info" style="padding: 12px 16px; background: var(--bg-elevated); border-radius: var(--radius-sm); margin-bottom: 16px; font-size: 12px; color: var(--text-muted);">
                📌 Endereço completo: <strong style="color: var(--text-primary);"><?= htmlspecialchars(\Localizacao::formatarEndereco($localizacao)) ?></strong>
            </div>
            <?php endif; ?>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Salvar Alterações' : 'Cadastrar Localização' ?></button>
                <a href="/WMSModular/?page=localizacoes" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
