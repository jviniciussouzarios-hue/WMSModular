<div class="action-bar">
    <div class="search-box">
        <input type="text" id="tableSearch" placeholder="Buscar movimentação..." class="form-control">
    </div>
    <div style="display:flex; gap:8px;">
        <a href="/WMSModular/?page=movimentacoes&action=entrada" class="btn btn-success">↓ Entrada Manual</a>
        <a href="/WMSModular/?page=movimentacoes&action=saida" class="btn btn-primary">↑ Saída FEFO</a>
    </div>
</div>

<div class="card">
    <div class="card-body no-padding">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Data/Hora</th>
                        <th>Tipo</th>
                        <th>Produto</th>
                        <th>Lote</th>
                        <th>Qtd</th>
                        <th>Validade</th>
                        <th>Operador</th>
                        <th>Observação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($movimentacoes)): ?>
                    <tr><td colspan="8" style="text-align:center; padding:30px; color:var(--text-muted);">
                        <div class="empty-state">
                            <div class="empty-icon">🔄</div>
                            <p>Nenhuma movimentação registrada</p>
                        </div>
                    </td></tr>
                    <?php else: foreach ($movimentacoes as $m): ?>
                    <tr>
                        <td class="mono"><?= date('d/m/Y H:i', strtotime($m['criado_em'])) ?></td>
                        <td>
                            <?php if ($m['tipo'] === 'E'): ?>
                                <span class="badge-status ok">Entrada</span>
                            <?php else: ?>
                                <span class="badge-status danger">Saída</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-primary"><?= htmlspecialchars($m['produto_nome']) ?></td>
                        <td class="mono"><?= htmlspecialchars($m['cod_lote']) ?></td>
                        <td class="mono"><?= number_format($m['quantidade'], 0, ',', '.') ?> <?= $m['unidade'] ?? '' ?></td>
                        <td><?= date('d/m/Y', strtotime($m['validade'])) ?></td>
                        <td><?= htmlspecialchars($m['usuario_nome']) ?></td>
                        <td><?= htmlspecialchars($m['observacao'] ?? '—') ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
