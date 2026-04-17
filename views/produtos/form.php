<?php
$isEdit = !empty($produto);
$action = $isEdit ? '/WMSModular/?page=produtos&action=update' : '/WMSModular/?page=produtos&action=store';
?>

<div class="card" style="max-width:700px;">
    <div class="card-header">
        <div class="card-title"><?= $isEdit ? '✏️ Editar Produto' : '📦 Novo Produto' ?></div>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= $action ?>">
            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?= $produto['id'] ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="ean13">Código EAN (Scanner)</label>
                    <input type="text" id="ean13" name="ean13" class="form-control" placeholder="Escaneie ou digite o EAN"
                           value="<?= htmlspecialchars($produto['ean13'] ?? '') ?>" autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label" for="sku">SKU</label>
                    <input type="text" id="sku" name="sku" class="form-control" placeholder="Código interno"
                           value="<?= htmlspecialchars($produto['sku'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="nome">Nome do Produto *</label>
                <input type="text" id="nome" name="nome" class="form-control" placeholder="Ex: Tinta Acrílica Branca 18L" required
                       value="<?= htmlspecialchars($produto['nome'] ?? '') ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="categoria">Categoria</label>
                    <input type="text" id="categoria" name="categoria" class="form-control" placeholder="Ex: Esmalte, Látex, Verniz"
                           value="<?= htmlspecialchars($produto['categoria'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="unidade">Unidade</label>
                    <select id="unidade" name="unidade" class="form-control">
                        <?php foreach(['Un','L','Kg','Cx','Gl','Bal','Pc','Mt'] as $u): ?>
                        <option value="<?= $u ?>" <?= ($produto['unidade'] ?? 'Un') === $u ? 'selected' : '' ?>><?= $u ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="estoque_min">Estoque Mínimo (Reorder Point)</label>
                    <input type="number" id="estoque_min" name="estoque_min" class="form-control" min="0"
                           value="<?= $produto['estoque_min'] ?? 0 ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="valor_referencia">Valor Referência (R$)</label>
                    <input type="number" id="valor_referencia" name="valor_referencia" class="form-control" step="0.01" min="0"
                           value="<?= $produto['valor_referencia'] ?? '0.00' ?>">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Salvar Alterações' : 'Cadastrar Produto' ?></button>
                <a href="/WMSModular/?page=produtos" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
