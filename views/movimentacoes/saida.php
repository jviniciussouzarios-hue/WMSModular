<div class="card" style="max-width:600px;">
    <div class="card-header">
        <div class="card-title">↑ Saída FEFO (First Expired, First Out)</div>
    </div>
    <div class="card-body">
        <form method="POST" action="/WMSModular/?page=movimentacoes&action=processar_saida">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
            <div class="form-group">
                <label class="form-label" for="produto_id">Produto *</label>
                <select id="produto_id" name="produto_id" class="form-control" required>
                    <option value="">Selecione o produto</option>
                    <?php foreach ($produtos as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="quantidade">Quantidade *</label>
                <input type="number" id="quantidade" name="quantidade" class="form-control" min="1" required placeholder="Quantas unidades sairão">
            </div>

            <div class="form-group">
                <label class="form-label" for="observacao">Observação</label>
                <textarea id="observacao" name="observacao" class="form-control" placeholder="Destino, motivo, etc."></textarea>
            </div>

            <p style="font-size:12px; color:var(--text-muted); margin-bottom:16px;">
                ℹ️ O sistema consumirá automaticamente dos lotes <strong>mais próximos do vencimento</strong> primeiro (FEFO).
            </p>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Processar Saída</button>
                <a href="/WMSModular/?page=movimentacoes" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
