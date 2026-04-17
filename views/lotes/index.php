<div class="action-bar">
    <div class="search-box">
        <input type="text" id="tableSearch" placeholder="Buscar lote..." class="form-control">
    </div>
    <div style="display:flex; gap:8px;">
        <a href="/WMSModular/?page=lotes&action=gantt" class="btn btn-secondary">📅 Gantt Validade</a>
        <a href="/WMSModular/?page=lotes&action=create" class="btn btn-primary">+ Novo Lote</a>
    </div>
</div>

<div class="card">
    <div class="card-body no-padding">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Cód. Lote</th>
                        <th>Produto</th>
                        <th>Categoria</th>
                        <th>Qtd Atual</th>
                        <th>Validade</th>
                        <th>Shelf Life</th>
                        <th>Valor Unit.</th>
                        <th>Valor Total</th>
                        <th>Fornecedor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($lotes)): ?>
                    <tr><td colspan="10" style="text-align:center; padding:30px; color:var(--text-muted);">
                        <div class="empty-state">
                            <div class="empty-icon">🏷️</div>
                            <p>Nenhum lote cadastrado</p>
                            <a href="/WMSModular/?page=lotes&action=create" class="btn btn-primary btn-sm">Cadastrar lote</a>
                        </div>
                    </td></tr>
                    <?php else: foreach ($lotes as $l):
                        $dias = (int)$l['dias_restantes'];
                        if ($dias < 0) { $statusClass = 'danger'; $statusText = 'Vencido'; }
                        elseif ($dias <= 30) { $statusClass = 'warning'; $statusText = $dias . 'd'; }
                        elseif ($dias <= 90) { $statusClass = 'info'; $statusText = $dias . 'd'; }
                        else { $statusClass = 'ok'; $statusText = $dias . 'd'; }
                    ?>
                    <tr>
                        <td class="mono text-primary"><?= htmlspecialchars($l['cod_lote']) ?></td>
                        <td><?= htmlspecialchars($l['produto_nome']) ?></td>
                        <td><?= htmlspecialchars($l['categoria'] ?? '—') ?></td>
                        <td class="mono"><?= number_format($l['qtd_atual'], 0, ',', '.') ?> <?= $l['unidade'] ?></td>
                        <td><?= date('d/m/Y', strtotime($l['validade'])) ?></td>
                        <td><span class="badge-status <?= $statusClass ?>"><?= $statusText ?></span></td>
                        <td class="mono">R$ <?= number_format($l['valor_compra'], 2, ',', '.') ?></td>
                        <td class="mono">R$ <?= number_format($l['valor_total_lote'], 2, ',', '.') ?></td>
                        <td><?= htmlspecialchars($l['fornecedor'] ?? '—') ?></td>
                        <td>
                            <a href="/WMSModular/?page=lotes&action=edit&id=<?= $l['id'] ?>" class="btn btn-secondary btn-sm">✏️</a>
                            <a href="/WMSModular/?page=lotes&action=delete&id=<?= $l['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Remover este lote?">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
