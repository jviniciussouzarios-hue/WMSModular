<div class="card" style="max-width:600px;">
    <div class="card-header">
        <div class="card-title">↓ Entrada Manual em Lote Existente</div>
    </div>
    <div class="card-body">
        <form method="POST" action="/WMSModular/?page=movimentacoes&action=processar_entrada">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
            <div class="form-group">
                <label class="form-label" for="lote_id">Lote *</label>
                <select id="lote_id" name="lote_id" class="form-control" required>
                    <option value="">Selecione o lote</option>
                    <?php foreach ($lotes as $l): ?>
                    <option value="<?= $l['id'] ?>">
                        <?= htmlspecialchars($l['produto_nome']) ?> — Lote <?= htmlspecialchars($l['cod_lote']) ?> (Val: <?= date('d/m/Y', strtotime($l['validade'])) ?>, Saldo: <?= $l['qtd_atual'] ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="quantidade">Quantidade a Adicionar *</label>
                <input type="number" id="quantidade" name="quantidade" class="form-control" min="1" required placeholder="Quantas unidades entram">
            </div>

            <div class="form-group">
                <label class="form-label" for="observacao">Observação</label>
                <textarea id="observacao" name="observacao" class="form-control" placeholder="Nota fiscal, fornecedor, motivo"></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">Registrar Entrada</button>
                <a href="/WMSModular/?page=movimentacoes" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
