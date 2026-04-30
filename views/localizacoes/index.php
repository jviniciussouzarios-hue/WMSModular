<div class="action-bar">
    <div class="search-box">
        <input type="text" id="tableSearch" placeholder="Buscar localização..." class="form-control">
    </div>
    <a href="/WMSModular/?page=localizacoes&action=create" class="btn btn-primary">+ Nova Localização</a>
</div>

<div class="card">
    <div class="card-body no-padding">
        <div class="table-wrapper">
            <table class="data-table" id="localizacoesTable">
                <thead>
                    <tr>
                        <th>Filial</th>
                        <th>Armazém</th>
                        <th>Tipo</th>
                        <th>Rua</th>
                        <th>Prateleira</th>
                        <th>Posição</th>
                        <th>Capacidade</th>
                        <th>Ocupação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($localizacoes)): ?>
                    <tr><td colspan="9" style="text-align:center; padding:30px; color:var(--text-muted);">
                        <div class="empty-state">
                            <div class="empty-icon">📍</div>
                            <p>Nenhuma localização cadastrada</p>
                            <a href="/WMSModular/?page=localizacoes&action=create" class="btn btn-primary btn-sm">Cadastrar localização</a>
                        </div>
                    </td></tr>
                    <?php else: foreach ($localizacoes as $loc):
                        $tipos = [
                            'chao'     => ['label' => 'Chão',     'class' => 'ok',      'icon' => '🏗️'],
                            'aereo'    => ['label' => 'Aéreo',    'class' => 'info',    'icon' => '✈️'],
                            'mezanino' => ['label' => 'Mezanino', 'class' => 'warning', 'icon' => '🔼'],
                            'doca'     => ['label' => 'Doca',     'class' => 'neutral', 'icon' => '🚛'],
                            'externo'  => ['label' => 'Externo',  'class' => 'neutral', 'icon' => '🌐'],
                        ];
                        $tipo = $tipos[$loc['tipo']] ?? ['label' => $loc['tipo'], 'class' => 'neutral', 'icon' => '📦'];
                        $ocupacao = (int)($loc['qtd_lotes'] ?? 0);
                        $qtdTotal = (int)($loc['qtd_total'] ?? 0);
                        $cap = $loc['capacidade'] ? (int)$loc['capacidade'] : null;
                        $pctOcupacao = ($cap && $cap > 0) ? round(($qtdTotal / $cap) * 100) : null;
                    ?>
                    <tr>
                        <td class="text-primary"><?= htmlspecialchars($loc['filial']) ?></td>
                        <td><?= htmlspecialchars($loc['armazem']) ?></td>
                        <td><span class="badge-status <?= $tipo['class'] ?>"><?= $tipo['icon'] ?> <?= $tipo['label'] ?></span></td>
                        <td class="mono"><?= htmlspecialchars($loc['rua'] ?: '—') ?></td>
                        <td class="mono"><?= htmlspecialchars($loc['prateleira'] ?: '—') ?></td>
                        <td class="mono"><?= htmlspecialchars($loc['posicao'] ?: '—') ?></td>
                        <td class="mono"><?= $cap !== null ? number_format($cap, 0, ',', '.') : '∞' ?></td>
                        <td>
                            <?php if ($ocupacao > 0): ?>
                                <span class="mono"><?= $ocupacao ?> lotes (<?= number_format($qtdTotal, 0, ',', '.') ?> un)</span>
                                <?php if ($pctOcupacao !== null): ?>
                                    <div class="ocupacao-bar" title="<?= $pctOcupacao ?>% ocupado">
                                        <div class="ocupacao-fill <?= $pctOcupacao >= 90 ? 'danger' : ($pctOcupacao >= 70 ? 'warning' : 'ok') ?>" style="width:<?= min($pctOcupacao, 100) ?>%"></div>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <span style="color:var(--text-muted);">Vazio</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="/WMSModular/?page=localizacoes&action=edit&id=<?= $loc['id'] ?>" class="btn btn-secondary btn-sm" title="Editar">✏️</a>
                            <a href="/WMSModular/?page=localizacoes&action=delete&id=<?= $loc['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Remover esta localização?" title="Excluir">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (($totalPages ?? 1) > 1): ?>
<nav class="pagination" aria-label="Paginação de localizações">
    <?php
        $basePage = '?page=localizacoes';
        $currentPage = $page ?? 1;
    ?>
    <?php if ($currentPage > 1): ?>
        <a href="<?= $basePage ?>&pg=<?= $currentPage - 1 ?>" class="pagination-link" title="Página anterior">
            <span class="material-symbols-outlined" style="font-size:16px;">chevron_left</span>
        </a>
    <?php endif; ?>

    <?php
        $start = max(1, $currentPage - 3);
        $end   = min($totalPages, $currentPage + 3);
        if ($start > 1): ?>
            <a href="<?= $basePage ?>&pg=1" class="pagination-link">1</a>
            <?php if ($start > 2): ?><span class="pagination-ellipsis">…</span><?php endif; ?>
    <?php endif; ?>

    <?php for ($i = $start; $i <= $end; $i++): ?>
        <?php if ($i === $currentPage): ?>
            <span class="pagination-link active"><?= $i ?></span>
        <?php else: ?>
            <a href="<?= $basePage ?>&pg=<?= $i ?>" class="pagination-link"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if ($end < $totalPages): ?>
        <?php if ($end < $totalPages - 1): ?><span class="pagination-ellipsis">…</span><?php endif; ?>
        <a href="<?= $basePage ?>&pg=<?= $totalPages ?>" class="pagination-link"><?= $totalPages ?></a>
    <?php endif; ?>

    <?php if ($currentPage < $totalPages): ?>
        <a href="<?= $basePage ?>&pg=<?= $currentPage + 1 ?>" class="pagination-link" title="Próxima página">
            <span class="material-symbols-outlined" style="font-size:16px;">chevron_right</span>
        </a>
    <?php endif; ?>

    <span class="pagination-info"><?= number_format($total ?? 0, 0, ',', '.') ?> registros</span>
</nav>
<?php endif; ?>
