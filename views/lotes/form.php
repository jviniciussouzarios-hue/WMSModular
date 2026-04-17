<?php
$isEdit = !empty($lote);
$action = $isEdit ? '/WMSModular/?page=lotes&action=update' : '/WMSModular/?page=lotes&action=store';
?>

<div class="card" style="max-width:700px;">
    <div class="card-header">
        <div class="card-title"><?= $isEdit ? '✏️ Editar Lote' : '🏷️ Novo Lote (Entrada)' ?></div>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= $action ?>">
            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?= $lote['id'] ?>">
            <?php endif; ?>

            <?php if (!$isEdit): ?>
            <div class="form-group">
                <label class="form-label" for="produto_id">Produto *</label>
                <select id="produto_id" name="produto_id" class="form-control" required>
                    <option value="">Selecione o produto</option>
                    <?php foreach ($produtos as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nome']) ?> (<?= $p['sku'] ?: $p['ean13'] ?: 'ID '.$p['id'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="cod_lote">Código do Lote *</label>
                    <input type="text" id="cod_lote" name="cod_lote" class="form-control" required
                           value="<?= htmlspecialchars($lote['cod_lote'] ?? '') ?>" placeholder="Ex: LOT-2026-001">
                </div>
                <div class="form-group">
                    <label class="form-label" for="fornecedor">Fornecedor</label>
                    <input type="text" id="fornecedor" name="fornecedor" class="form-control"
                           value="<?= htmlspecialchars($lote['fornecedor'] ?? '') ?>" placeholder="Nome do fornecedor">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="validade">Data de Validade *</label>
                    <input type="date" id="validade" name="validade" class="form-control" required
                           value="<?= $lote['validade'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="data_entrada">Data de Entrada</label>
                    <input type="date" id="data_entrada" name="data_entrada" class="form-control"
                           value="<?= $lote['data_entrada'] ?? date('Y-m-d') ?>">
                </div>
            </div>

            <div class="form-row">
                <?php if (!$isEdit): ?>
                <div class="form-group">
                    <label class="form-label" for="qtd_atual">Quantidade Inicial *</label>
                    <input type="number" id="qtd_atual" name="qtd_atual" class="form-control" min="1" required
                           value="<?= $lote['qtd_atual'] ?? '' ?>" placeholder="0">
                </div>
                <?php endif; ?>
                <div class="form-group">
                    <label class="form-label" for="valor_compra">Valor de Compra (R$ unit.)</label>
                    <input type="number" id="valor_compra" name="valor_compra" class="form-control" step="0.01" min="0"
                           value="<?= $lote['valor_compra'] ?? '0.00' ?>">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Salvar Alterações' : 'Cadastrar Lote + Entrada' ?></button>
                <a href="/WMSModular/?page=lotes" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
