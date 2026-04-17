<div class="action-bar">
    <div class="search-box">
        <input type="text" id="tableSearch" placeholder="Buscar produto..." class="form-control">
    </div>
    <a href="/WMSModular/?page=produtos&action=create" class="btn btn-primary">+ Novo Produto</a>
</div>

<div class="card">
    <div class="card-body no-padding">
        <div class="table-wrapper">
            <table class="data-table" id="produtosTable">
                <thead>
                    <tr>
                        <th>EAN</th>
                        <th>Nome</th>
                        <th>SKU</th>
                        <th>Categoria</th>
                        <th>Unidade</th>
                        <th>Estoque</th>
                        <th>Mínimo</th>
                        <th>Valor Estoque</th>
                        <th>Próx. Validade</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($produtos)): ?>
                    <tr><td colspan="10" style="text-align:center; padding:30px; color:var(--text-muted);">
                        <div class="empty-state">
                            <div class="empty-icon">📦</div>
                            <p>Nenhum produto cadastrado ainda</p>
                            <a href="/WMSModular/?page=produtos&action=create" class="btn btn-primary btn-sm">Cadastrar primeiro produto</a>
                        </div>
                    </td></tr>
                    <?php else: foreach ($produtos as $p):
                        $estoqueOk = $p['estoque_atual'] > $p['estoque_min'];
                        $statusClass = $p['estoque_atual'] == 0 ? 'danger' : ($estoqueOk ? 'ok' : 'warning');
                    ?>
                    <tr>
                        <td class="mono"><?= htmlspecialchars($p['ean13'] ?? '—') ?></td>
                        <td class="text-primary"><?= htmlspecialchars($p['nome']) ?></td>
                        <td class="mono"><?= htmlspecialchars($p['sku'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($p['categoria'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($p['unidade']) ?></td>
                        <td class="mono">
                            <span class="badge-status <?= $statusClass ?>">
                                <?= number_format($p['estoque_atual'], 0, ',', '.') ?>
                            </span>
                        </td>
                        <td class="mono"><?= number_format($p['estoque_min'], 0, ',', '.') ?></td>
                        <td class="mono">R$ <?= number_format($p['valor_estoque'], 2, ',', '.') ?></td>
                        <td><?= $p['proxima_validade'] ? date('d/m/Y', strtotime($p['proxima_validade'])) : '—' ?></td>
                        <td>
                            <a href="/WMSModular/?page=produtos&action=edit&id=<?= $p['id'] ?>" class="btn btn-secondary btn-sm" title="Editar">✏️</a>
                            <a href="/WMSModular/?page=produtos&action=delete&id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Tem certeza que deseja remover este produto?" title="Excluir">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
