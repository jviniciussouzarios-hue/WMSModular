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
        <div class="table-wrapper" style="overflow-x:auto;">
            <table class="data-table" style="min-width:1100px;">
                <thead>
                    <tr>
                        <th>Cód. Lote</th>
                        <th>Produto</th>
                        <th>Categoria</th>
                        <th>Qtd Atual</th>
                        <th>Empenho/Reserva</th>
                        <th>Validade</th>
                        <th>Shelf Life</th>
                        <th>Valor Total</th>
                        <th>Localização</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($lotes)): ?>
                    <tr><td colspan="11" style="text-align:center; padding:30px; color:var(--text-muted);">
                        <div class="empty-state">
                            <div class="empty-icon">🏷️</div>
                            <p>Nenhum lote cadastrado</p>
                            <a href="/WMSModular/?page=lotes&action=create" class="btn btn-primary btn-sm">Cadastrar lote</a>
                        </div>
                    </td></tr>
                    <?php else: foreach ($lotes as $l):
                        $isSentinela = strpos($l['validade'] ?? '', '2099') === 0
                                    || strpos($l['validade'] ?? '', '2090') === 0;
                        $dias = (int)$l['dias_restantes'];

                        if ($isSentinela) { $shelfClass = 'info'; $shelfText = '—'; }
                        elseif ($dias < 0) { $shelfClass = 'danger'; $shelfText = 'Vencido'; }
                        elseif ($dias <= 30) { $shelfClass = 'warning'; $shelfText = $dias . 'd'; }
                        elseif ($dias <= 90) { $shelfClass = 'info'; $shelfText = $dias . 'd'; }
                        else { $shelfClass = 'ok'; $shelfText = $dias . 'd'; }

                        // Status do lote
                        $statusLabels = [
                            'liberado'   => ['label' => 'Liberado',   'class' => 'ok'],
                            'bloqueado'  => ['label' => 'Bloqueado',  'class' => 'danger'],
                            'quarentena' => ['label' => 'Quarentena', 'class' => 'warning'],
                            'vencido'    => ['label' => 'Vencido',    'class' => 'danger'],
                        ];
                        $st = $statusLabels[$l['status_saldo'] ?? 'liberado'] ?? $statusLabels['liberado'];

                        // Empenho/Reserva
                        $empenho = (int)($l['qtd_empenho'] ?? 0);
                        $reserva = (int)($l['qtd_reserva'] ?? 0);

                        // Localização formatada
                        $locStr = '—';
                        if (!empty($l['loc_filial'])) {
                            $locParts = [$l['loc_filial'], $l['loc_armazem']];
                            if (!empty($l['loc_rua'])) $locParts[] = $l['loc_rua'];
                            if (!empty($l['loc_posicao'])) $locParts[] = $l['loc_posicao'];
                            $locStr = implode(' / ', $locParts);
                        }
                    ?>
                    <tr>
                        <td class="mono text-primary"><?= htmlspecialchars($l['cod_lote']) ?></td>
                        <td><?= htmlspecialchars($l['produto_nome']) ?></td>
                        <td><?= htmlspecialchars($l['categoria'] ?? '—') ?></td>
                        <td class="mono"><?= number_format($l['qtd_atual'], 0, ',', '.') ?> <?= $l['unidade'] ?></td>
                        <td class="mono">
                            <?php if ($empenho > 0 || $reserva > 0): ?>
                                <?php if ($empenho > 0): ?><span style="color:var(--warning);" title="Empenhado">🔒<?= $empenho ?></span> <?php endif; ?>
                                <?php if ($reserva > 0): ?><span style="color:var(--info);" title="Reservado">📌<?= $reserva ?></span><?php endif; ?>
                            <?php else: ?>
                                <span style="color:var(--text-muted);">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="mono"><?= $isSentinela ? '<span style="color:var(--text-muted)">—</span>' : date('d/m/Y', strtotime($l['validade'])) ?></td>
                        <td><?= $isSentinela ? '<span style="color:var(--text-muted)">—</span>' : '<span class="badge-status ' . $shelfClass . '">' . $shelfText . '</span>' ?></td>
                        <td class="mono">R$ <?= number_format($l['valor_total_lote'], 2, ',', '.') ?></td>
                        <td style="max-width:140px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="<?= htmlspecialchars($locStr) ?>">
                            <?= htmlspecialchars($locStr) ?>
                        </td>
                        <td><span class="badge-status <?= $st['class'] ?>"><?= $st['label'] ?></span></td>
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

<?php if (($totalPages ?? 1) > 1): ?>
<nav class="pagination" aria-label="Paginação de lotes">
    <?php
        $basePage = '?page=lotes';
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
