<div class="action-bar">
    <div class="search-box">
        <input type="text" id="tableSearch" placeholder="Buscar usuário..." class="form-control">
    </div>
    <a href="/WMSModular/?page=usuarios&action=create" class="btn btn-primary">+ Novo Usuário</a>
</div>

<div class="card">
    <div class="card-body no-padding">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Login</th>
                        <th>Nome Completo</th>
                        <th>Nível</th>
                        <th>Criado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($usuarios)): ?>
                    <tr><td colspan="6" style="text-align:center; padding:30px; color:var(--text-muted);">Nenhum usuário encontrado</td></tr>
                    <?php else: foreach ($usuarios as $u): ?>
                    <tr>
                        <td class="mono"><?= $u['id'] ?></td>
                        <td class="text-primary"><?= htmlspecialchars($u['login']) ?></td>
                        <td><?= htmlspecialchars($u['nome_completo']) ?></td>
                        <td>
                            <span class="badge-status <?= $u['nivel'] === 'master' ? 'info' : 'neutral' ?>">
                                <?= ucfirst($u['nivel']) ?>
                            </span>
                        </td>
                        <td class="mono"><?= date('d/m/Y', strtotime($u['criado_em'])) ?></td>
                        <td>
                            <a href="/WMSModular/?page=usuarios&action=edit&id=<?= $u['id'] ?>" class="btn btn-secondary btn-sm">✏️</a>
                            <?php if ($u['id'] != $_SESSION['user_id']): ?>
                            <a href="/WMSModular/?page=usuarios&action=delete&id=<?= $u['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Desativar este usuário?">🗑️</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
